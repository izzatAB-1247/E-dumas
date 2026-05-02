<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\StafPenanganan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /* ─── DASHBOARD ────────────────────── */

    public function dashboard(): View
    {
        $stats = [
            'total'               => Pengaduan::count(),
            'menunggu_verifikasi' => Pengaduan::where('status', 'menunggu_verifikasi')->count(),
            'dalam_proses'        => Pengaduan::whereIn('status', ['dalam_proses', 'verifikasi_pimpinan', 'telaah', 'audit_investigasi'])->count(),
            'selesai'             => Pengaduan::where('status', 'selesai')->count(),
        ];

        $menungguVerifikasi = Pengaduan::where('status', 'menunggu_verifikasi')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $siapTelaah = Pengaduan::where('status', 'verifikasi_pimpinan')
            ->orderByDesc('tanggal_verifikasi_pimpinan')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'menungguVerifikasi', 'siapTelaah'));
    }

    /* ─── INDEX (list + search + filter) ── */

    public function index(Request $request): View
    {
        $query = Pengaduan::query()->orderByDesc('created_at');

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('no_kasus', 'LIKE', "%{$search}%")
                  ->orWhere('nama_pengadu', 'LIKE', "%{$search}%")
                  ->orWhere('daerah', 'LIKE', "%{$search}%")
                  ->orWhere('kasus', 'LIKE', "%{$search}%");
            });
        }

        $pengaduans = $query->paginate(10)->withQueryString();

        return view('admin.index', compact('pengaduans'));
    }

    /* ─── SHOW (detail) ────────────────── */

    public function show(int $id): View
    {
        $pengaduan = Pengaduan::findOrFail($id);
        return view('admin.show', compact('pengaduan'));
    }

    /* ─── EDIT FORM ────────────────────── */

    public function edit(int $id): View
    {
        $pengaduan = Pengaduan::findOrFail($id);
        return view('admin.edit', compact('pengaduan'));
    }

    /* ─── UPDATE ────────────────────── */

    public function update(Request $request, int $id): RedirectResponse
    {
        $pengaduan = Pengaduan::findOrFail($id);

        $validated = $request->validate([
            'nama_pengadu' => 'required|string|max:255',
            'ktp_pengadu' => 'required|string|max:20',
            'daerah' => 'nullable|string|max:255',
            'kasus' => 'required|string|max:255',
            'deskripsi_kasus' => 'required|string',
            'file_lampiran' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
        ]);

        if ($request->hasFile('file_lampiran')) {
            if ($pengaduan->file_lampiran && Storage::exists($pengaduan->file_lampiran)) {
                Storage::delete($pengaduan->file_lampiran);
            }
            $validated['file_lampiran'] = $request->file('file_lampiran')->store('lampiran', 'public');
        }

        $pengaduan->update($validated);

        return redirect()->route('admin.pengaduan.show', $pengaduan->id)
            ->with('success', 'Data pengaduan berhasil diperbarui.');
    }

    /* ─── DELETE ────────────────────── */

    public function destroy(int $id): RedirectResponse
    {
        $pengaduan = Pengaduan::findOrFail($id);
        $pengaduan->delete();

        return redirect()->route('admin.pengaduan.index')
            ->with('success', 'Pengaduan berhasil dihapus.');
    }

    /* ─── VERIFIKASI & KONFIRMASI (ADMIN) ──────── */

    public function verifikasi(Request $request, int $id): RedirectResponse
    {
        $pengaduan = Pengaduan::findOrFail($id);

        if ($pengaduan->status !== 'menunggu_verifikasi') {
            return redirect()->back()->with('error', 'Status pengaduan tidak cocok untuk verifikasi.');
        }

        if ($request->string('action') === 'reject') {
            $pengaduan->update([
                'status'             => 'ditolak',
                'catatan_verifikasi' => $request->string('catatan') ?: 'Pengaduan ditolak.',
                'tanggal_verifikasi' => now(),
            ]);
            return redirect()->back()->with('success', 'Pengaduan telah ditolak.');
        }

        $noProses = 'PROSES-' . date('Y') . '-' . str_pad($pengaduan->id, 5, '0', STR_PAD_LEFT);

        $pengaduan->update([
            'status'             => 'diverifikasi',
            'no_proses'          => $noProses,
            'catatan_verifikasi' => $request->string('catatan') ?: 'Pengaduan telah diverifikasi.',
            'tanggal_verifikasi' => now(),
        ]);

        return redirect()->back()->with('success', 'Pengaduan berhasil diverifikasi.');
    }

    /* ─── SET PRIORITAS ────────────────── */

    public function setPrioritas(Request $request, int $id): RedirectResponse
    {
        $pengaduan = Pengaduan::findOrFail($id);
        
        if ($pengaduan->status === 'ditolak_pimpinan') {
            \Log::warning("BLOCKED: Attempt to set prioritas on rejected pengaduan ID {$id}");
            return redirect()->back()->with('error', 'DITOLAK! Pengaduan ini telah ditolak oleh Pimpinan dan tidak dapat diubah prioritasnya.');
        }
        
        $pengaduan->update(['prioritas' => $request->string('prioritas')]);
        return redirect()->back()->with('success', 'Prioritas berhasil diperbarui.');
    }

    /* ─── SET STAF PENANGANAN (MULTIPLE) ────────────────── */

    public function setStaf(Request $request, int $id): RedirectResponse
    {
        $pengaduan = Pengaduan::findOrFail($id);
        
        if ($pengaduan->status === 'ditolak_pimpinan') {
            \Log::warning("BLOCKED: Attempt to set staf on rejected pengaduan ID {$id}");
            return redirect()->back()->with('error', 'DITOLAK! Pengaduan ini telah ditolak oleh Pimpinan dan tidak dapat ditugaskan staf.');
        }
        
        $request->validate([
            'staf_penanganan' => ['required', 'array', 'min:1'],
            'staf_penanganan.*' => ['required', 'string']
        ], [
            'staf_penanganan.required' => 'Pilih minimal 1 staf penanganan.',
            'staf_penanganan.min' => 'Pilih minimal 1 staf penanganan.'
        ]);

        $pengaduan->update(['staf_penanganan' => $request->input('staf_penanganan')]);
        
        $jumlahStaf = count($request->input('staf_penanganan'));
        return redirect()->back()->with('success', "{$jumlahStaf} staf penanganan berhasil ditugaskan.");
    }

    /* ─── PEMROSESAN ───────────────────── */

    public function pemrosesan(Request $request, int $id): RedirectResponse
    {
        $pengaduan = Pengaduan::findOrFail($id);

        if ($pengaduan->status === 'ditolak_pimpinan') {
            \Log::warning("BLOCKED: Attempt to start pemrosesan on rejected pengaduan ID {$id}");
            return redirect()->back()->with('error', 'DITOLAK! Pengaduan ini telah ditolak oleh Pimpinan dan tidak dapat diproses.');
        }

        if ($pengaduan->status !== 'diverifikasi') {
            return redirect()->back()->with('error', 'Status harus "Diverifikasi" untuk memulai pemrosesan.');
        }

        $noSuratTugas = 'ST-' . date('Y') . '-' . str_pad($pengaduan->id, 5, '0', STR_PAD_LEFT);

        $pengaduan->update([
            'status'             => 'dalam_proses',
            'no_surat_tugas'     => $noSuratTugas,
            'catatan_pemrosesan' => $request->string('catatan') ?: 'Sedang dalam pemrosesan.',
            'tanggal_pemrosesan' => now(),
        ]);

        return redirect()->back()->with('success', 'Pengaduan masuk tahap Pemrosesan.');
    }

    /* ─── TELAAH ───────────────────────── */

    public function telaah(Request $request, int $id): RedirectResponse
    {
        $pengaduan = Pengaduan::findOrFail($id);

        if ($pengaduan->status === 'ditolak_pimpinan') {
            \Log::warning("BLOCKED: Attempt to start telaah on rejected pengaduan ID {$id}");
            return redirect()->back()->with('error', 'DITOLAK! Pengaduan ini telah ditolak oleh Pimpinan dan tidak dapat masuk tahap Telaah.');
        }

        if ($pengaduan->status !== 'verifikasi_pimpinan') {
            return redirect()->back()->with('error', 'Status harus "Verifikasi Pimpinan" untuk memulai telaah.');
        }

        $noPk = 'PK-' . date('Y') . '-' . str_pad($pengaduan->id, 5, '0', STR_PAD_LEFT);

        $pengaduan->update([
            'status'         => 'telaah',
            'no_pk'          => $noPk,
            'catatan_telaah' => $request->string('catatan') ?: 'Sedang dalam telaah.',
            'tanggal_telaah' => now(),
        ]);

        return redirect()->back()->with('success', 'Pengaduan masuk tahap Telaah.');
    }

    /* ─── AUDIT INVESTIGASI (DENGAN MULTIPLE FILE UPLOAD) ────────────── */

    public function audit(Request $request, int $id): RedirectResponse
    {
        $pengaduan = Pengaduan::findOrFail($id);

        if ($pengaduan->status === 'ditolak_pimpinan') {
            \Log::warning("BLOCKED: Attempt to start audit on rejected pengaduan ID {$id}");
            return redirect()->back()->with('error', 'DITOLAK! Pengaduan ini telah ditolak oleh Pimpinan dan tidak dapat masuk tahap Audit.');
        }

        if ($pengaduan->status !== 'telaah') {
            return redirect()->back()->with('error', 'Status harus "Telaah" untuk audit.');
        }

        $request->validate([
            'file_audit.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx|max:10240',
        ]);

        $uploadedFiles = [];
        if ($request->hasFile('file_audit')) {
            foreach ($request->file('file_audit') as $file) {
                $path = $file->store('audit', 'public');
                $uploadedFiles[] = $path;
            }
        }

        $existingFiles = $pengaduan->file_audit ?? [];
        $allFiles = array_merge($existingFiles, $uploadedFiles);

        $pengaduan->update([
            'status'        => 'audit_investigasi',
            'tlhp'          => $request->string('tlhp'),
            'catatan_audit' => $request->string('catatan') ?: 'Sedang dalam audit investigasi.',
            'file_audit'    => $allFiles,
            'tanggal_audit' => now(),
        ]);

        $fileCount = count($uploadedFiles);
        $message = $fileCount > 0 
            ? "Pengaduan masuk tahap Audit Investigasi dengan {$fileCount} file terlampir."
            : 'Pengaduan masuk tahap Audit Investigasi.';

        return redirect()->back()->with('success', $message);
    }

    /* ─── DELETE FILE AUDIT ────────────── */

    public function deleteFileAudit(Request $request, int $id): RedirectResponse
    {
        $pengaduan = Pengaduan::findOrFail($id);
        $fileToDelete = $request->input('file');

        if (!$fileToDelete) {
            return redirect()->back()->with('error', 'File tidak ditemukan.');
        }

        $files = $pengaduan->file_audit ?? [];
        
        if (in_array($fileToDelete, $files)) {
            if (Storage::exists($fileToDelete)) {
                Storage::delete($fileToDelete);
            }

            $files = array_diff($files, [$fileToDelete]);
            $pengaduan->update(['file_audit' => array_values($files)]);

            return redirect()->back()->with('success', 'File berhasil dihapus.');
        }

        return redirect()->back()->with('error', 'File tidak ditemukan dalam database.');
    }

    /* ─── LAPORAN HASIL AUDIT ──────────── */

    public function laporan(Request $request, int $id): RedirectResponse
    {
        $pengaduan = Pengaduan::findOrFail($id);

        if ($pengaduan->status === 'ditolak_pimpinan') {
            \Log::warning("BLOCKED: Attempt to create laporan on rejected pengaduan ID {$id}");
            return redirect()->back()->with('error', 'DITOLAK! Pengaduan ini telah ditolak oleh Pimpinan dan tidak dapat dibuat laporannya.');
        }

        if ($pengaduan->status !== 'audit_investigasi') {
            return redirect()->back()->with('error', 'Status harus "Audit Investigasi" untuk laporan.');
        }

        $pengaduan->update([
            'status'              => 'laporan',
            'laporan_hasil_audit' => $request->string('laporan'),
            'tanggal_laporan'     => now(),
        ]);

        return redirect()->back()->with('success', 'Laporan Hasil Audit tersimpan.');
    }

    /* ─── SELESAIKAN KASUS ──────────── */
    
    public function selesaikan(Request $request, int $id): RedirectResponse
    {
        $pengaduan = Pengaduan::findOrFail($id);

        if ($pengaduan->status === 'ditolak_pimpinan') {
            \Log::warning("BLOCKED: Attempt to complete rejected pengaduan ID {$id}");
            return redirect()->back()->with('error', 'DITOLAK! Pengaduan ini telah ditolak oleh Pimpinan dan tidak dapat diselesaikan.');
        }

        if ($pengaduan->status !== 'laporan') {
            return redirect()->back()->with('error', 'Status harus "Laporan" untuk diselesaikan.');
        }

        $pengaduan->update([
            'status'           => 'selesai',
            'tanggal_selesai'  => now(),
        ]);

        return redirect()->back()->with('success', 'Kasus telah diselesaikan.');
    }

    /* ─── DOWNLOAD LAPORAN (.txt) ──────── */

    public function downloadLaporan(int $id): Response
    {
        $p = Pengaduan::findOrFail($id);

        $lines = [
            '============================================',
            '   LAPORAN HASIL AUDIT INVESTIGASI',
            '============================================',
            '',
            "No. Kasus         : {$p->no_kasus}",
            "No. Proses        : {$p->no_proses}",
            "No. Surat Tugas   : {$p->no_surat_tugas}",
            "No. PK            : {$p->no_pk}",
            "Nama Pengadu      : {$p->nama_pengadu}",
            "Daerah/Tempat     : {$p->daerah}",
            "Kasus             : {$p->kasus}",
            "Prioritas         : {$p->prioritas_label}",
            "Staf Penanganan   : {$p->staf_penanganan_text}",
            "Status            : {$p->status_label}",
            '',
            '--------------------------------------------',
            'Deskripsi Kasus:',
            $p->deskripsi_kasus,
            '',
            '--------------------------------------------',
            'Catatan Verifikasi Admin:',
            $p->catatan_verifikasi ?? '-',
            '',
            'Catatan Pemrosesan:',
            $p->catatan_pemrosesan ?? '-',
            '',
            'Catatan Verifikasi Pimpinan:',
            $p->catatan_verifikasi_pimpinan ?? '-',
            '',
            'Instruksi Pimpinan:',
            $p->instruksi_pimpinan ?? '-',
            '',
            'Catatan Telaah:',
            $p->catatan_telaah ?? '-',
            '',
            'TLHP:',
            $p->tlhp ?? '-',
            '',
            'Catatan Audit:',
            $p->catatan_audit ?? '-',
            '',
            '--------------------------------------------',
            'LAPORAN HASIL AUDIT INVESTIGASI:',
            $p->laporan_hasil_audit ?? '-',
            '',
        ];

        if ($p->file_audit && is_array($p->file_audit) && count($p->file_audit) > 0) {
            $lines[] = '--------------------------------------------';
            $lines[] = 'File Lampiran Audit:';
            foreach ($p->file_audit as $index => $file) {
                $lines[] = ($index + 1) . '. ' . basename($file);
            }
            $lines[] = '';
        }

        $lines[] = '============================================';
        $lines[] = 'Tanggal Cetak : ' . date('d-m-Y H:i');
        $lines[] = '============================================';

        $content = implode("\n", $lines);

        return response($content)
            ->header('Content-Type', 'text/plain; charset=UTF-8')
            ->header('Content-Disposition', "attachment; filename=Laporan_{$p->no_kasus}.txt");
    }

    /* ─── CETAK SURAT TUGAS ────────────── */

    public function cetakSuratTugas(int $id): View
    {
        $p = Pengaduan::findOrFail($id);
        return view('admin.surat_tugas', compact('p'));
    }

    /* ─── STAF PENANGANAN (STATISTIK & CHART) ──────── */

    public function stafPenanganan(Request $request): View
    {
        // Ambil semua staf dari database
        $allStaf = StafPenanganan::active()->orderBy('nama')->get();
        
        // Hitung statistik per staf
        $statsPerStaf = [];
        foreach ($allStaf as $staf) {
            $totalKasus = $staf->total_kasus;
            
            // Hanya tambahkan ke stats jika ada kasus
            if ($totalKasus > 0 || $request->input('show_empty')) {
                $statsPerStaf[] = [
                    'id' => $staf->id,
                    'nama' => $staf->nama,
                    'nip' => $staf->nip,
                    'jabatan' => $staf->jabatan,
                    'total' => $totalKasus,
                    'dalam_proses' => $staf->kasus_dalam_proses,
                    'selesai' => $staf->kasus_selesai,
                    'ditolak' => $staf->kasus_ditolak,
                ];
            }
        }
        
        // Hitung total keseluruhan
        $totalKasus = array_sum(array_column($statsPerStaf, 'total'));
        $kasusDalamProses = array_sum(array_column($statsPerStaf, 'dalam_proses'));
        $kasusSelesai = array_sum(array_column($statsPerStaf, 'selesai'));
        
        // Query untuk tabel pengaduan (dengan filter)
        $query = Pengaduan::query()->orderByDesc('created_at');
        
        if ($stafFilter = $request->input('staf')) {
            $query->whereJsonContains('staf_penanganan', $stafFilter);
        }
        
        if ($statusFilter = $request->input('status')) {
            $query->where('status', $statusFilter);
        }
        
        $query->whereNotNull('staf_penanganan');
        
        $pengaduans = $query->paginate(15)->withQueryString();
        
        return view('admin.staf_penanganan', compact(
            'statsPerStaf',
            'totalKasus',
            'kasusDalamProses',
            'kasusSelesai',
            'pengaduans',
            'allStaf'
        ));
    }

    /* ═══════════════════════════════════════════════════════════
       STAF MANAGEMENT METHODS
       ═══════════════════════════════════════════════════════════ */

    /* ─── CREATE STAF ────────────────────── */
    
    public function storeStaf(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:staf_penanganan,nama',
            'nip' => 'nullable|string|max:50',
            'jabatan' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'telepon' => 'nullable|string|max:20',
        ], [
            'nama.required' => 'Nama staf harus diisi.',
            'nama.unique' => 'Nama staf sudah terdaftar.',
            'email.email' => 'Format email tidak valid.',
        ]);

        StafPenanganan::create($validated);

        return redirect()->route('admin.staf-penanganan')
            ->with('success', 'Staf penanganan berhasil ditambahkan.');
    }

    /* ─── UPDATE STAF ────────────────────── */
    
    public function updateStaf(Request $request, int $id): RedirectResponse
    {
        $staf = StafPenanganan::findOrFail($id);
        
        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:staf_penanganan,nama,' . $id,
            'nip' => 'nullable|string|max:50',
            'jabatan' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'telepon' => 'nullable|string|max:20',
            'is_active' => 'boolean',
        ], [
            'nama.required' => 'Nama staf harus diisi.',
            'nama.unique' => 'Nama staf sudah terdaftar.',
            'email.email' => 'Format email tidak valid.',
        ]);

        // Jika nama berubah, update di semua pengaduan yang menggunakan staf ini
        if ($staf->nama !== $validated['nama']) {
            $oldNama = $staf->nama;
            $newNama = $validated['nama'];
            
            // Update di semua pengaduan
            $pengaduans = Pengaduan::whereJsonContains('staf_penanganan', $oldNama)->get();
            foreach ($pengaduans as $pengaduan) {
                $stafArray = $pengaduan->staf_penanganan;
                $key = array_search($oldNama, $stafArray);
                if ($key !== false) {
                    $stafArray[$key] = $newNama;
                    $pengaduan->update(['staf_penanganan' => $stafArray]);
                }
            }
        }

        $staf->update($validated);

        return redirect()->route('admin.staf-penanganan')
            ->with('success', 'Data staf berhasil diperbarui.');
    }

    /* ─── DELETE STAF ────────────────────── */
    
    public function destroyStaf(int $id): RedirectResponse
    {
        $staf = StafPenanganan::findOrFail($id);
        
        // Cek apakah staf masih menangani kasus
        $totalKasus = $staf->total_kasus;
        
        if ($totalKasus > 0) {
            return redirect()->route('admin.staf-penanganan')
                ->with('error', "Tidak dapat menghapus staf! Staf ini masih menangani {$totalKasus} kasus. Nonaktifkan staf terlebih dahulu atau selesaikan semua kasusnya.");
        }
        
        $staf->delete();

        return redirect()->route('admin.staf-penanganan')
            ->with('success', 'Staf penanganan berhasil dihapus.');
    }

    /* ─── TOGGLE ACTIVE STATUS ────────────────────── */
    
    public function toggleStafActive(int $id): RedirectResponse
    {
        $staf = StafPenanganan::findOrFail($id);
        
        $staf->update(['is_active' => !$staf->is_active]);
        
        $status = $staf->is_active ? 'diaktifkan' : 'dinonaktifkan';
        
        return redirect()->route('admin.staf-penanganan')
            ->with('success', "Staf berhasil {$status}.");
    }
}
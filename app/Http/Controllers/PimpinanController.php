<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PimpinanController extends Controller
{
    /* ─── DASHBOARD ────────────────────── */

    public function dashboard(): View
    {
        $stats = [
            'total'           => Pengaduan::count(),
            'menunggu_sahkan' => Pengaduan::where('status', 'dalam_proses')->count(),  // Menunggu verifikasi pimpinan
            'selesai'         => Pengaduan::where('status', 'selesai')->count(),
            'dalam_proses'    => Pengaduan::whereIn('status', [
                                    'verifikasi_pimpinan', 'telaah', 'audit_investigasi', 'laporan'
                                 ])->count(),
        ];

        return view('pimpinan.dashboard', compact('stats'));
    }

    /* ─── INDEX ────────────────────────── */

   public function index(Request $request): View
{
    // Mulai query tanpa filter
    $query = Pengaduan::query()->orderByDesc('created_at');

    // Filter status
    if ($status = $request->input('status')) {
        $query->where('status', $status);
    }

    $pengaduans = $query->paginate(10)->withQueryString();

    return view('pimpinan.index', compact('pengaduans'));
}

    /* ─── SHOW ─────────────────────────── */

    public function show(int $id): View
    {
        $pengaduan = Pengaduan::findOrFail($id);
        return view('pimpinan.show', compact('pengaduan'));
    }

    /* ─── INSTRUKSI ────────────────────── */

    public function instruksi(Request $request, int $id): RedirectResponse
    {
        $pengaduan = Pengaduan::findOrFail($id);

        $text = $request->string('instruksi');

        if ($text === '') {
            return redirect()->back()->with('error', 'Instruksi tidak boleh kosong.');
        }

        $pengaduan->update(['instruksi_pimpinan' => $text]);

        return redirect()->back()->with('success', 'Instruksi berhasil diberikan.');
    }

    /* ─── VERIFIKASI PIMPINAN (SEBELUM TELAAH) ──── */

    public function verifikasiPimpinan(Request $request, int $id): RedirectResponse
    {
        $pengaduan = Pengaduan::findOrFail($id);

        // Harus dari status "dalam_proses"
        if ($pengaduan->status !== 'dalam_proses') {
            return redirect()->back()->with('error', 'Status harus "Dalam Proses" untuk verifikasi pimpinan.');
        }

        // Validasi catatan wajib diisi saat tolak
        $catatan = $request->string('catatan');
        if ($request->string('action') === 'reject' && $catatan === '') {
            return redirect()->back()->with('error', 'Catatan wajib diisi saat menolak pengaduan.');
        }

        /* Tolak */
        if ($request->string('action') === 'reject') {
            $pengaduan->update([
                'status'                      => 'ditolak_pimpinan',
                'catatan_verifikasi_pimpinan' => $catatan,
                'tanggal_verifikasi_pimpinan' => now(),
                'tanggal_selesai'             => now(), // Tandai sebagai selesai (ditolak)
            ]);
            return redirect()->back()->with('error', 'Pengaduan telah ditolak oleh pimpinan dan tidak akan diproses lebih lanjut.');
        }

        /* Approve - LANJUT KE TELAAH (BUKAN SELESAI) */
        $pengaduan->update([
            'status'                      => 'verifikasi_pimpinan',
            'catatan_verifikasi_pimpinan' => $catatan ?: 'Diverifikasi oleh Pimpinan. Siap untuk tahap Telaah.',
            'tanggal_verifikasi_pimpinan' => now(),
        ]);

        return redirect()->back()->with('success', 'Pengaduan berhasil diverifikasi pimpinan dan siap masuk tahap Telaah.');
    }

    /* ─── DOWNLOAD LAPORAN ── */
    
    public function downloadLaporan(int $id): \Illuminate\Http\Response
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
            "Daerah/Tempat     : {$p->daerah}",           // BARU: tampilkan daerah
            "Kasus             : {$p->kasus}",
            "Prioritas         : {$p->prioritas_label}",
            "Status            : {$p->status_label}",
            '',
            '--------------------------------------------',
            'Deskripsi Kasus:',
            $p->deskripsi_kasus,
            '',
            '--------------------------------------------',
            'Instruksi Pimpinan:',
            $p->instruksi_pimpinan ?? '-',
            '',
            'Catatan Verifikasi Admin:',
            $p->catatan_verifikasi ?? '-',
            '',
            'Catatan Pemrosesan:',
            $p->catatan_pemrosesan ?? '-',
            '',
            'Catatan Verifikasi Pimpinan:',
            $p->catatan_verifikasi_pimpinan ?? '-',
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
            '============================================',
            'Tanggal Cetak : ' . date('d-m-Y H:i'),
            '============================================',
        ];

        $content = implode("\n", $lines);

        return response($content)
            ->header('Content-Type', 'text/plain; charset=UTF-8')
            ->header('Content-Disposition', "attachment; filename=Laporan_{$p->no_kasus}.txt");
    }
}
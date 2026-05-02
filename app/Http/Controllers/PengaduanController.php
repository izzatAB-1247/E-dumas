<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class PengaduanController extends Controller
{
    /* ─── FORM BUAT ────────────────────── */

    public function create(): View
    {
        return view('pengaduan.create');
    }

    /* ─── SIMPAN ───────────────────────── */

    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'nama_pengadu'    => ['required', 'string', 'max:255'],
            'ktp_pengadu'     => ['required', 'string', 'max:20'],
            'daerah'          => ['required', 'string', 'max:255'],  // BARU: validasi daerah
            'kasus'           => ['required', 'string', 'max:255'],
            'deskripsi_kasus' => ['required', 'string'],
            'file_lampiran'   => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        /* ── No. Kasus ── */
        $count   = Pengaduan::count() + 1;
        $noKasus = 'DUMAS-' . date('Y') . '-' . str_pad($count, 5, '0', STR_PAD_LEFT);

        /* ── Upload file ── */
        $filePath = null;
        if ($request->hasFile('file_lampiran')) {
            $filePath = $request->file('file_lampiran')->store('pengaduan_files', 'public');
        }

        Pengaduan::create([
            'no_kasus'        => $noKasus,
            'pengadu_id'      => Auth::check() ? Auth::id() : null,
            'nama_pengadu'    => $request->string('nama_pengadu'),
            'ktp_pengadu'     => $request->string('ktp_pengadu'),
            'daerah'          => $request->string('daerah'),  // BARU: simpan daerah
            'kasus'           => $request->string('kasus'),
            'deskripsi_kasus' => $request->string('deskripsi_kasus'),
            'file_lampiran'   => $filePath,
            'prioritas'       => 'sedang',
            'status'          => 'menunggu_verifikasi',
        ]);

        return redirect()->route('pengaduan.create')
            ->with('success', "Pengaduan berhasil dikirim! <strong>No. Kasus: {$noKasus}</strong> — simpan nomor ini untuk melacak status.");
    }

    /* ─── FORM LACAK ───────────────────── */

    public function trackForm(): View
    {
        return view('pengaduan.track');
    }

    /* ─── LACAK ────────────────────────── */

    public function track(Request $request): RedirectResponse|View
    {
        $noKasus = $request->string('no_kasus');

        if ($noKasus === '') {
            return redirect()->back()->with('error', 'Masukkan nomor kasus terlebih dahulu.');
        }

        $pengaduan = Pengaduan::where('no_kasus', $noKasus)->first();

        if (! $pengaduan) {
            return redirect()->back()->with('error', 'Nomor kasus tidak ditemukan. Periksa kembali.');
        }

        return view('pengaduan.track_result', compact('pengaduan'));
    }
}
<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\PimpinanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

/* ─── AUTH ROUTES ─────────────────────────────────────── */
Route::get('/login', [AuthController::class, 'loginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit')->middleware('guest');
Route::get('/register', [AuthController::class, 'registerForm'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/* ─── PUBLIC PENGADUAN ROUTES ─────────────────────────── */
Route::get('/pengaduan/create', [PengaduanController::class, 'create'])->name('pengaduan.create');
Route::post('/pengaduan/store', [PengaduanController::class, 'store'])->name('pengaduan.store');
Route::get('/pengaduan/track', [PengaduanController::class, 'trackForm'])->name('pengaduan.track.form');
Route::post('/pengaduan/track', [PengaduanController::class, 'track'])->name('pengaduan.track.submit');

/* ─── ADMIN ROUTES ────────────────────────────────────── */
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Pengaduan List & Detail
    Route::get('/pengaduan', [AdminController::class, 'index'])->name('pengaduan.index');
    Route::get('/pengaduan/{id}', [AdminController::class, 'show'])->name('pengaduan.show');
    
    // ✨ BARU: Edit & Update Pengaduan
    Route::get('/pengaduan/{id}/edit', [AdminController::class, 'edit'])->name('pengaduan.edit');
    Route::put('/pengaduan/{id}', [AdminController::class, 'update'])->name('pengaduan.update');
    
    // ✨ BARU: Delete Pengaduan
    Route::delete('/pengaduan/{id}', [AdminController::class, 'destroy'])->name('pengaduan.destroy');
    
    // Verifikasi Admin
    Route::post('/pengaduan/{id}/verifikasi', [AdminController::class, 'verifikasi'])->name('pengaduan.verifikasi');
    
    // Set Prioritas & Staf
    Route::post('/pengaduan/{id}/prioritas', [AdminController::class, 'setPrioritas'])->name('pengaduan.prioritas');
    Route::post('/pengaduan/{id}/set-staf', [AdminController::class, 'setStaf'])->name('pengaduan.set-staf');
    
    // Pemrosesan
    Route::post('/pengaduan/{id}/pemrosesan', [AdminController::class, 'pemrosesan'])->name('pengaduan.pemrosesan');
    
    // Telaah (hanya bisa setelah verifikasi pimpinan)
    Route::post('/pengaduan/{id}/telaah', [AdminController::class, 'telaah'])->name('pengaduan.telaah');
    
    // Audit Investigasi (✨ UPDATED: sekarang support multiple file upload)
    Route::post('/pengaduan/{id}/audit', [AdminController::class, 'audit'])->name('pengaduan.audit');
    
    // ✨ BARU: Delete File Audit Individual
    Route::delete('/pengaduan/{id}/file-audit', [AdminController::class, 'deleteFileAudit'])->name('pengaduan.delete-file-audit');
    
    // Laporan Hasil Audit
    Route::post('/pengaduan/{id}/laporan', [AdminController::class, 'laporan'])->name('pengaduan.laporan');
    
    // Selesaikan Kasus (setelah laporan, langsung selesai tanpa pengesahan)
    Route::post('/pengaduan/{id}/selesaikan', [AdminController::class, 'selesaikan'])->name('selesaikan');
    
    // Staf Penanganan Statistics
    Route::get('/staf-penanganan', [AdminController::class, 'stafPenanganan'])->name('staf-penanganan');
    
    // ✨ BARU: Staf Management Routes
    Route::post('/staf', [AdminController::class, 'storeStaf'])->name('staf.store');
    Route::put('/staf/{id}', [AdminController::class, 'updateStaf'])->name('staf.update');
    Route::delete('/staf/{id}', [AdminController::class, 'destroyStaf'])->name('staf.destroy');
    Route::post('/staf/{id}/toggle-active', [AdminController::class, 'toggleStafActive'])->name('staf.toggle-active');
    
    // Download & Cetak
    Route::get('/pengaduan/{id}/download-laporan', [AdminController::class, 'downloadLaporan'])->name('pengaduan.download.laporan');
    Route::get('/pengaduan/{id}/cetak-surat-tugas', [AdminController::class, 'cetakSuratTugas'])->name('surat.tugas');
});

/* ─── PIMPINAN ROUTES ─────────────────────────────────── */
Route::middleware(['auth', 'role:pimpinan'])->prefix('pimpinan')->name('pimpinan.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [PimpinanController::class, 'dashboard'])->name('dashboard');
    
    // Pengaduan List & Detail
    Route::get('/pengaduan', [PimpinanController::class, 'index'])->name('pengaduan.index');
    Route::get('/pengaduan/{id}', [PimpinanController::class, 'show'])->name('pengaduan.show');
    
    // Instruksi Pimpinan
    Route::post('/pengaduan/{id}/instruksi', [PimpinanController::class, 'instruksi'])->name('instruksi');
    
    // Verifikasi Pimpinan (sebelum telaah, bukan pengesahan di akhir)
    // Dipanggil saat status = 'dalam_proses'
    // Setelah approve → status = 'verifikasi_pimpinan' → LANJUT KE TELAAH
    Route::post('/pengaduan/{id}/verifikasi-pimpinan', [PimpinanController::class, 'verifikasiPimpinan'])->name('verifikasi-pimpinan');
    
    // Download Laporan
    Route::get('/pengaduan/{id}/download-laporan', [PimpinanController::class, 'downloadLaporan'])->name('download.laporan');
});

/* ════════════════════════════════════════════════════════
   CATATAN PERUBAHAN ROUTE:
   ════════════════════════════════════════════════════════
   
   ✅ ROUTE BARU YANG DITAMBAHKAN (FITUR EDIT & DELETE PENGADUAN):
   - admin.pengaduan.edit → Form edit pengaduan
   - admin.pengaduan.update → Update data pengaduan (PUT method)
   - admin.pengaduan.destroy → Hapus pengaduan (DELETE method)
   - admin.pengaduan.delete-file-audit → Hapus file audit individual (DELETE method)
   
   ✅ ROUTE BARU YANG DITAMBAHKAN (FITUR STAF MANAGEMENT):
   - admin.staf.store → Create staf baru (POST method)
   - admin.staf.update → Update data staf (PUT method)
   - admin.staf.destroy → Hapus staf (DELETE method)
   - admin.staf.toggle-active → Toggle status aktif/nonaktif staf (POST method)
   
   ✅ ROUTE YANG SUDAH ADA SEBELUMNYA:
   - admin.selesaikan → Selesaikan kasus dari status 'laporan'
   - pimpinan.verifikasi-pimpinan → Verifikasi pimpinan sebelum telaah
   - admin.pengaduan.set-staf → Set staf penanganan (multiple)
   - admin.staf-penanganan → Statistik staf penanganan
   
   ✅ ROUTE YANG DI-UPDATE:
   - admin.pengaduan.audit → Sekarang support multiple file upload
   
   ❌ ROUTE YANG DIHAPUS:
   - pimpinan.pengaduan.pengesahan → Tidak ada lagi pengesahan di akhir
   
   ⚠️ PERUBAHAN ALUR:
   LAMA: Laporan → Pengesahan Pimpinan → Selesai
   BARU: Laporan → Selesai (langsung)
   
   LAMA: Proses → Telaah
   BARU: Proses → Verifikasi Pimpinan → Telaah
   
   📝 FITUR TAMBAHAN BARU:
   1. Edit Pengaduan - Edit data dasar pengaduan
   2. Delete Pengaduan - Hapus pengaduan + auto delete semua file
   3. Multiple File Upload - Upload banyak file saat audit
   4. Delete File Audit - Hapus file audit individual
   5. Create Staf - Tambah staf penanganan baru
   6. Edit Staf - Update data staf + nama akan otomatis update di semua pengaduan
   7. Delete Staf - Hapus staf (hanya jika tidak ada kasus)
   8. Toggle Active - Aktifkan/nonaktifkan staf
   
   ════════════════════════════════════════════════════════ */
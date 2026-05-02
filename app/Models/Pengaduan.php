<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Pengaduan extends Model
{
    /** @use HasFactory<\Database\Factories\PengaduanFactory> */
    use HasFactory;

    /* ─── Fillable ──────────────────────── */
    protected $fillable = [
        'no_kasus',
        'pengadu_id',
        'nama_pengadu',
        'ktp_pengadu',
        'daerah',
        'kasus',
        'deskripsi_kasus',
        'file_lampiran',

        // status & prioritas
        'prioritas',
        'staf_penanganan',                     // BARU: staf yang menangani kasus (multiple)
        'status',

        // nomor proses
        'no_proses',
        'no_surat_tugas',
        'no_pk',

        // instruksi & catatan
        'instruksi_pimpinan',
        'catatan_verifikasi',              // catatan verifikasi admin
        'catatan_pemrosesan',
        'catatan_verifikasi_pimpinan',     // BARU: catatan verifikasi pimpinan (sebelum telaah)
        'catatan_telaah',
        'catatan_audit',

        // audit
        'tlhp',
        'laporan_hasil_audit',
        'file_audit',                      // BARU: multiple files untuk audit

        // timestamps per tahap
        'tanggal_verifikasi',              // tanggal verifikasi admin
        'tanggal_pemrosesan',
        'tanggal_verifikasi_pimpinan',     // BARU: tanggal verifikasi pimpinan
        'tanggal_telaah',
        'tanggal_audit',
        'tanggal_laporan',
        'tanggal_selesai',                 // BARU: tanggal selesai
    ];

    /* ─── Casts (Laravel 12 style) ──────── */
    protected function casts(): array
    {
        return [
            'staf_penanganan'             => 'array',      // BARU: cast sebagai array untuk multi-select
            'file_audit'                  => 'array',      // BARU: cast sebagai array untuk multiple files
            'tanggal_verifikasi'          => 'datetime',
            'tanggal_pemrosesan'          => 'datetime',
            'tanggal_verifikasi_pimpinan' => 'datetime',
            'tanggal_telaah'              => 'datetime',
            'tanggal_audit'               => 'datetime',
            'tanggal_laporan'             => 'datetime',
            'tanggal_selesai'             => 'datetime',
        ];
    }

    /* ─── Relations ─────────────────────── */

    public function pengadu(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'pengadu_id');
    }

    /* ─── Accessors ─────────────────────── */

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'diverifikasi'        => 'Telah Diverifikasi',
            'dalam_proses'        => 'Dalam Pemrosesan',
            'verifikasi_pimpinan' => 'Diverifikasi Pimpinan',   // BARU
            'ditolak_pimpinan'    => 'Ditolak Pimpinan',        // BARU
            'telaah'              => 'Dalam Telaah',
            'audit_investigasi'   => 'Audit Investigasi',
            'laporan'             => 'Laporan Selesai',
            'selesai'             => 'Selesai',
            'ditolak'             => 'Ditolak',
            default               => $this->status,
        };
    }

    public function getPrioritasLabelAttribute(): string
    {
        return match ($this->prioritas) {
            'rendah'        => 'Rendah',
            'sedang'        => 'Sedang',
            'tinggi'        => 'Tinggi',
            'sangat_tinggi' => 'Sangat Tinggi',
            default         => '-',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'menunggu_verifikasi' => '#f59e0b',
            'diverifikasi'        => '#3b82f6',
            'dalam_proses'        => '#8b5cf6',
            'verifikasi_pimpinan' => '#10b981',     // BARU
            'ditolak_pimpinan'    => '#ef4444',     // BARU
            'telaah'              => '#ec4899',
            'audit_investigasi'   => '#f97316',
            'laporan'             => '#06b6d4',
            'selesai'             => '#22c55e',
            'ditolak'             => '#ef4444',
            default               => '#6b7280',
        };
    }

    public function getPrioritasColorAttribute(): string
    {
        return match ($this->prioritas) {
            'rendah'        => '#22c55e',
            'sedang'        => '#f59e0b',
            'tinggi'        => '#f97316',
            'sangat_tinggi' => '#dc2626',
            default         => '#6b7280',
        };
    }

    /* ─── BARU: Accessor untuk mendapatkan staf sebagai string (untuk tampilan) ─── */
    
    public function getStafPenangananTextAttribute(): string
    {
        if (!$this->staf_penanganan || !is_array($this->staf_penanganan)) {
            return '-';
        }
        
        return implode(', ', $this->staf_penanganan);
    }

    /* ─── Statics ───────────────────────── */

    public static function alurStatus(): array
    {
        return [
            'menunggu_verifikasi' => 'Pengaduan Masuk',
            'diverifikasi'        => 'Verifikasi Admin',
            'dalam_proses'        => 'Pemrosesan',
            'verifikasi_pimpinan' => 'Verifikasi Pimpinan',    // BARU: Pindah ke sini
            'telaah'              => 'Telaah',
            'audit_investigasi'   => 'Audit Investigasi',
            'laporan'             => 'Laporan Hasil Audit',
            'selesai'             => 'Selesai',                 // Langsung selesai tanpa pengesahan
        ];
    }

    /* ─── UPDATED: Daftar Staf Penanganan dari Database ─────────── */
    
    public static function daftarStaf(): array
    {
        // Ambil staf dari database (hanya yang aktif)
        $stafFromDb = StafPenanganan::active()
            ->orderBy('nama')
            ->pluck('nama', 'nama')
            ->toArray();
        
        // Jika ada staf di database, gunakan itu
        if (!empty($stafFromDb)) {
            return $stafFromDb;
        }
        
        // Fallback ke data hardcoded jika database kosong (untuk backward compatibility)
        return [
            'Ir. DIDIK WAHYUDI, M.Si'   => 'Ir. DIDIK WAHYUDI, M.Si',
            'ANANTA YUNIARTO, SH, MSi'  => 'ANANTA YUNIARTO, SH, MSi',
            'AMIRUL FATONI, SE, MM'     => 'AMIRUL FATONI, SE, MM',
        ];
    }

    /* ─── Boot Method untuk Delete Files ─── */
    
    protected static function boot()
    {
        parent::boot();

        // Auto delete files when pengaduan is deleted
        static::deleting(function ($pengaduan) {
            // Delete file lampiran
            if ($pengaduan->file_lampiran && Storage::exists($pengaduan->file_lampiran)) {
                Storage::delete($pengaduan->file_lampiran);
            }

            // Delete file audit (multiple files)
            if ($pengaduan->file_audit && is_array($pengaduan->file_audit)) {
                foreach ($pengaduan->file_audit as $file) {
                    if (Storage::exists($file)) {
                        Storage::delete($file);
                    }
                }
            }
        });
    }
}
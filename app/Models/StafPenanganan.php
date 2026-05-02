<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StafPenanganan extends Model
{
    use HasFactory;

    protected $table = 'staf_penanganan';

    protected $fillable = [
        'nama',
        'nip',
        'jabatan',
        'email',
        'telepon',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get total kasus yang ditangani oleh staf ini
     */
    public function getTotalKasusAttribute(): int
    {
        return Pengaduan::whereJsonContains('staf_penanganan', $this->nama)->count();
    }

    /**
     * Get kasus dalam proses
     */
    public function getKasusDalamProsesAttribute(): int
    {
        return Pengaduan::whereJsonContains('staf_penanganan', $this->nama)
            ->whereIn('status', [
                'menunggu_verifikasi',
                'diverifikasi',
                'dalam_proses',
                'verifikasi_pimpinan',
                'telaah',
                'audit_investigasi',
                'laporan'
            ])
            ->count();
    }

    /**
     * Get kasus selesai
     */
    public function getKasusSelesaiAttribute(): int
    {
        return Pengaduan::whereJsonContains('staf_penanganan', $this->nama)
            ->where('status', 'selesai')
            ->count();
    }

    /**
     * Get kasus ditolak
     */
    public function getKasusDitolakAttribute(): int
    {
        return Pengaduan::whereJsonContains('staf_penanganan', $this->nama)
            ->whereIn('status', ['ditolak', 'ditolak_pimpinan'])
            ->count();
    }

    /**
     * Scope untuk hanya staf aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope untuk semua staf (termasuk non-aktif)
     */
    public function scopeAll($query)
    {
        return $query;
    }
}
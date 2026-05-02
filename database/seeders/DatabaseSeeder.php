<?php

namespace Database\Seeders;

use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        /* ─── Users ──────────────────────── */
        $admin = User::create([
            'name'     => 'Admin IRBAN',
            'email'    => 'admin@dumas.local',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
            'nip'      => '19900101-ADMIN',
        ]);

        $pimpinan = User::create([
            'name'     => 'Pimpinan IRBAN',
            'email'    => 'pimpinan@dumas.local',
            'password' => Hash::make('pimpinan123'),
            'role'     => 'pimpinan',
            'nip'      => '19850505-PIMP',
        ]);

        $pengadu = User::create([
            'name'     => 'Budi Santoso',
            'email'    => 'budi@example.com',
            'password' => Hash::make('pengadu123'),
            'role'     => 'pengadu',
        ]);

        /* ─── Sample Pengaduan ───────────── */

        // 1) Menunggu Verifikasi
        Pengaduan::create([
            'no_kasus'        => 'DUMAS-2025-00001',
            'pengadu_id'      => $pengadu->id,
            'nama_pengadu'    => 'Budi Santoso',
            'ktp_pengadu'     => '3578011234560001',
            'kasus'           => 'Pelayanan Publik Tidak Memuaskan',
            'deskripsi_kasus' => 'Saya mengadukan layanan publik di Kelurahan X yang tidak responsif terhadap keluhan masyarakat sejak bulan lalu. Petugas tidak merespons permintaan informasi dan tidak transparan.',
            'prioritas'       => 'tinggi',
            'status'          => 'menunggu_verifikasi',
        ]);

        // 2) Dalam Proses
        Pengaduan::create([
            'no_kasus'            => 'DUMAS-2025-00002',
            'pengadu_id'          => $pengadu->id,
            'nama_pengadu'        => 'Sari Dewi',
            'ktp_pengadu'         => '3578011234560002',
            'kasus'               => 'Dugaan Korupsi Dana Desa',
            'deskripsi_kasus'     => 'Terdapat dugaan penyalahgunaan dana desa sebesar Rp 200 juta pada tahun 2024. Masyarakat tidak mendapatkan laporan penggunaan dana yang transparan.',
            'prioritas'           => 'sangat_tinggi',
            'status'              => 'dalam_proses',
            'no_proses'           => 'PROSES-2025-00002',
            'no_surat_tugas'      => 'ST-2025-00002',
            'catatan_verifikasi'  => 'Pengaduan telah diverifikasi dan terbukti lengkap. Dokumen pendukung tersedia.',
            'catatan_pemrosesan'  => 'Sedang diproses oleh tim IRBAN. Surat tugas telah dikirimkan.',
            'tanggal_verifikasi'  => now()->subDays(10),
            'tanggal_pemrosesan'  => now()->subDays(5),
        ]);

        // 3) Audit Investigasi
        Pengaduan::create([
            'no_kasus'             => 'DUMAS-2025-00003',
            'pengadu_id'           => $pengadu->id,
            'nama_pengadu'         => 'Ahmad Rizky',
            'ktp_pengadu'          => '3578011234560003',
            'kasus'                => 'Pejabat Tidak Transparan',
            'deskripsi_kasus'      => 'Pejabat kelurahan tidak memberikan akses informasi anggaran desa kepada masyarakat. Permintaan resmi telah diajukan 3 kali tanpa respons.',
            'prioritas'            => 'sedang',
            'status'               => 'audit_investigasi',
            'no_proses'            => 'PROSES-2025-00003',
            'no_surat_tugas'       => 'ST-2025-00003',
            'no_pk'                => 'PK-2025-00003',
            'catatan_verifikasi'   => 'Diverifikasi dan valid. Identitas pengadu terverifikasi.',
            'catatan_pemrosesan'   => 'Diteruskan ke tahap telaah.',
            'catatan_telaah'       => 'Telaah selesai. Ditemukan indikasi ketidaktransparanan. Diteruskan ke audit.',
            'tlhp'                 => 'Hasil telaah menunjukkan pejabat kelurahan tidak memenuhi kewajiban keterbukaan informasi sesuai UU KIP.',
            'catatan_audit'        => 'Sedang dalam proses audit investigasi mendalam.',
            'tanggal_verifikasi'   => now()->subDays(20),
            'tanggal_pemrosesan'   => now()->subDays(18),
            'tanggal_telaah'       => now()->subDays(14),
            'tanggal_audit'        => now()->subDays(7),
        ]);

        // 4) Selesai & Disahkan
        Pengaduan::create([
            'no_kasus'             => 'DUMAS-2025-00004',
            'pengadu_id'           => $pengadu->id,
            'nama_pengadu'         => 'Ratna Sari',
            'ktp_pengadu'          => '3578011234560004',
            'kasus'                => 'Infrastruktur Jalan Rusak',
            'deskripsi_kasus'      => 'Jalan utama di RW 03 rusak parah dan membahayakan pengguna jalan, terutama di musim hujan. Genangan air mengakibatkan kecelakaan.',
            'prioritas'            => 'tinggi',
            'status'               => 'selesai',
            'no_proses'            => 'PROSES-2025-00004',
            'no_surat_tugas'       => 'ST-2025-00004',
            'no_pk'                => 'PK-2025-00004',
            'instruksi_pimpinan'   => 'Prioritaskan penanganan. Koordinasikan dengan Dinas PU untuk perbaikan segera.',
            'catatan_verifikasi'   => 'Valid dan lengkap. Bukti foto tersedia.',
            'catatan_pemrosesan'   => 'Diteruskan ke telaah.',
            'catatan_telaah'       => 'Telaah selesai. Kondisi jalan terbukti rusak parah.',
            'tlhp'                 => 'Hasil telaah menunjukkan infrastruktur memerlukan perbaikan segera dengan estimasi biaya Rp 500 juta.',
            'catatan_audit'        => 'Audit selesai. Rekomendasi perbaikan segera dengan anggaran dari APBD.',
            'laporan_hasil_audit'  => 'Laporan audit menunjukkan kebutuhan perbaikan jalan sepanjang 2 km senilai Rp 500 juta. Sumber dana: APBD Kabupaten. Penanggung jawab: Dinas PU. Timeline perbaikan: 3 bulan.',
            'pengesahan_status'    => 'disetujui',
            'catatan_pengesahan'   => 'Disetujui oleh Pimpinan. Rekomendasi diterima dan akan ditindaklanjuti.',
            'tanggal_verifikasi'   => now()->subDays(40),
            'tanggal_pemrosesan'   => now()->subDays(35),
            'tanggal_telaah'       => now()->subDays(28),
            'tanggal_audit'        => now()->subDays(20),
            'tanggal_laporan'      => now()->subDays(10),
            'tanggal_pengesahan'   => now()->subDays(5),
        ]);

        $this->command->info('✅  DUMAS Seeder berhasil!');
        $this->command->info('    Login Admin    : admin@dumas.local     / admin123');
        $this->command->info('    Login Pimpinan : pimpinan@dumas.local  / pimpinan123');
        $this->command->info('    Login Pengadu  : budi@example.com      / pengadu123');
    }
}

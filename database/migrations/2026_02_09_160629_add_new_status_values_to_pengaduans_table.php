<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ubah kolom status dari ENUM ke VARCHAR
        DB::statement("ALTER TABLE `pengaduans` MODIFY `status` VARCHAR(50) NOT NULL");
        
        // Atau jika tetap ingin ENUM, tambahkan nilai baru:
        // DB::statement("ALTER TABLE `pengaduans` MODIFY `status` ENUM(
        //     'menunggu_verifikasi',
        //     'diverifikasi',
        //     'dalam_proses',
        //     'disahkan_pimpinan',
        //     'ditolak_pimpinan',
        //     'telaah',
        //     'audit_investigasi',
        //     'laporan',
        //     'selesai',
        //     'ditolak'
        // ) NOT NULL");
    }

    public function down(): void
    {
        // Kembalikan ke bentuk semula jika perlu
        DB::statement("ALTER TABLE `pengaduans` MODIFY `status` VARCHAR(50) NOT NULL");
    }
};
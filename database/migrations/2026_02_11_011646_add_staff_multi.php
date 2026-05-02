<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pengaduans', function (Blueprint $table) {
            // Mengubah kolom 'staf_penanganan' menjadi text untuk menyimpan multiple staf
            // Jika belum ada kolom, buat baru. Jika sudah ada, ubah tipe datanya
            if (!Schema::hasColumn('pengaduans', 'staf_penanganan')) {
                $table->text('staf_penanganan')->after('prioritas')->nullable();
            } else {
                $table->text('staf_penanganan')->nullable()->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengaduans', function (Blueprint $table) {
            // Kembalikan ke string jika rollback
            $table->string('staf_penanganan')->nullable()->change();
        });
    }
};
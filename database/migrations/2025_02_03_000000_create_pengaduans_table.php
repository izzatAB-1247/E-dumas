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
        Schema::create('pengaduans', function (Blueprint $table) {
            $table->id();

            /* ─── Identitas ──────────────── */
            $table->string('no_kasus')->unique();
            $table->foreignId('pengadu_id')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null');
            $table->string('nama_pengadu');
            $table->string('ktp_pengadu');

            /* ─── Kasus ──────────────────── */
            $table->string('kasus');                          // judul
            $table->text('deskripsi_kasus');
            $table->string('file_lampiran')->nullable();     // path di storage

            /* ─── Status & Prioritas ─────── */
            $table->enum('prioritas', ['rendah', 'sedang', 'tinggi', 'sangat_tinggi'])
                  ->default('sedang');
            $table->enum('status', [
                'menunggu_verifikasi',
                'diverifikasi',
                'dalam_proses',
                'telaah',
                'audit_investigasi',
                'laporan',
                'selesai',
                'ditolak',
            ])->default('menunggu_verifikasi');

            /* ─── Nomor Proses ───────────── */
            $table->string('no_proses')->nullable();
            $table->string('no_surat_tugas')->nullable();
            $table->string('no_pk')->nullable();             // Proses Penverifikasi

            /* ─── Instruksi & Catatan ────── */
            $table->text('instruksi_pimpinan')->nullable();
            $table->text('catatan_verifikasi')->nullable();
            $table->text('catatan_pemrosesan')->nullable();
            $table->text('catatan_telaah')->nullable();
            $table->text('catatan_audit')->nullable();

            /* ─── Audit ──────────────────── */
            $table->text('tlhp')->nullable();
            $table->text('laporan_hasil_audit')->nullable();

            /* ─── Timestamps per tahap ───── */
            $table->timestamp('tanggal_verifikasi')->nullable();
            $table->timestamp('tanggal_pemrosesan')->nullable();
            $table->timestamp('tanggal_telaah')->nullable();
            $table->timestamp('tanggal_audit')->nullable();
            $table->timestamp('tanggal_laporan')->nullable();
            $table->timestamp('tanggal_pengesahan')->nullable();

            /* ─── Pengesahan ─────────────── */
            $table->enum('pengesahan_status', ['pending', 'disetujui', 'dikembalikan'])
                  ->nullable();
            $table->text('catatan_pengesahan')->nullable();

            /* ─── Laravel default ────────── */
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaduans');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel header laporan bulanan pengurus
        Schema::create('laporan_pengurus', function (Blueprint $table) {
            $table->id();
            $table->string('bulan'); // format 'Y-m' misal '2026-11'
            $table->string('judul')->nullable();
            $table->text('catatan_umum')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Tabel kendala dan solusi per paket kelas per laporan
        Schema::create('laporan_kendala', function (Blueprint $table) {
            $table->id();
            $table->foreignId('laporan_pengurus_id')->constrained('laporan_pengurus')->cascadeOnDelete();
            $table->foreignId('paket_kelas_id')->nullable()->constrained('paket_kelas')->nullOnDelete();
            $table->text('kendala');
            $table->text('solusi')->nullable();
            $table->integer('urutan')->default(1);
            $table->timestamps();
        });

        // Tabel rencana program kerja bulan depan
        Schema::create('laporan_program_kerja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('laporan_pengurus_id')->constrained('laporan_pengurus')->cascadeOnDelete();
            $table->string('nama_program');
            $table->text('deskripsi')->nullable();
            $table->string('target_bulan'); // format 'Y-m'
            $table->enum('status', ['rencana', 'berjalan', 'selesai', 'batal'])->default('rencana');
            $table->text('catatan_evaluasi')->nullable();
            $table->integer('urutan')->default(1);
            $table->timestamps();
        });

        //Tabel dokumentasi
        Schema::create('laporan_dokumentasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('laporan_pengurus_id')->constrained('laporan_pengurus')->cascadeOnDelete();
            $table->string('judul')->nullable(); // Judul kegiatan / agenda
            $table->text('url_foto')->nullable(); // Link Google Drive / URL gambar eksternal
            $table->string('file_foto')->nullable(); // Path upload lokal jika ada
            $table->text('keterangan')->nullable(); // Keterangan / caption foto
            $table->integer('urutan')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_program_kerja');
        Schema::dropIfExists('laporan_kendala');
        Schema::dropIfExists('laporan_pengurus');
        Schema::dropIfExists('laporan_dokumentasi');
    }
};

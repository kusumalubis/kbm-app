<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1. Master Tilawaty (Jilid 1 - 6)
        Schema::create('tilawaty', function (Blueprint $table) {
            $table->id();
            $table->integer('jilid')->unique(); // 1 sampai 6
            $table->string('judul');            // Tilawaty Jilid 1
            $table->integer('jumlah_halaman')->default(44);
            $table->string('slug')->unique();
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        // 2. Master Surat Al-Qur'an (114 Surat)
        Schema::create('surat_quran', function (Blueprint $table) {
            $table->id();
            $table->integer('nomor')->unique(); // 1 s/d 114
            $table->string('nama_latin');       // Al-Fatihah, Al-Baqarah
            $table->string('nama_arab');        // الفاتحة
            $table->string('arti_surat');       // Pembukaan, Sapi Betina
            $table->integer('jumlah_ayat');     // 7, 286, dst.
            $table->string('tipe_surat');       // makkiyah / madaniyah
            $table->timestamps();
        });

        // 3. Log Simakan Harian di KBM oleh Guru
        Schema::create('log_bacaan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('generus_id')->constrained('generus')->cascadeOnDelete();
            $table->foreignId('guru_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('tanggal');
            $table->enum('tipe_bacaan', ['TILAWATI', 'QURAN'])->default('TILAWATI');

            // Khusus Tilawaty
            $table->foreignId('tilawaty_id')->nullable()->constrained('tilawaty')->nullOnDelete();
            $table->integer('halaman_tilawaty')->nullable();

            // Khusus Al-Qur'an
            $table->foreignId('surat_quran_id')->nullable()->constrained('surat_quran')->nullOnDelete();
            $table->integer('ayat_awal')->nullable();
            $table->integer('ayat_akhir')->nullable();
            $table->integer('halaman_quran')->nullable(); // Opsional mushaf pojok (1-604)

            // Evaluasi Simakan Guru
            $table->enum('status_bacaan', ['LANJUT', 'ULANG', 'KHATAM_JILID'])->default('LANJUT');
            $table->enum('nilai_kelancaran', ['LANCAR', 'SEDANG', 'KURANG'])->default('LANCAR');
            $table->text('catatan_guru')->nullable(); // Catatan fashohah, makhraj, dsb.

            $table->timestamps();
        });

        // 4. Jurnal Penderesan Mandiri di Rumah oleh Orang Tua / Wali
        Schema::create('penderesan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('log_bacaan_id')->constrained('log_bacaan')->cascadeOnDelete();
            $table->foreignId('wali_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('tipe_bacaan', ['TILAWATI', 'QURAN'])->default('TILAWATI');

            // Detail yang dideres di rumah (bisa disesuaikan jika menambah halaman/ayat)
            $table->integer('halaman_dideres')->nullable();
            $table->integer('ayat_awal_dideres')->nullable();
            $table->integer('ayat_akhir_dideres')->nullable();

            $table->boolean('sudah_dideres')->default(true);
            $table->dateTime('waktu_nderes')->nullable();
            $table->text('catatan_wali')->nullable(); // Catatan orang tua

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penderesan');
        Schema::dropIfExists('log_bacaan');
        Schema::dropIfExists('surat_quran');
        Schema::dropIfExists('tilawaty');
    }
};


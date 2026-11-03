<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // 1. Master Jenjang Materi Generus
        Schema::create('tingkat_kelas', function (Blueprint $table) {
            $table->id();
            $table->string('kategori'); // PAUD, PAKET_A, PAKET_B, PRA_REMAJA, MUDA_MUDI
            $table->string('nama');     // Misal: Kelas 1 Semester 1, PAUD Semester 2
            $table->integer('urutan')->default(1);
            $table->timestamps();
        });

        // 2. Data Generus (Santri/Siswa)
        Schema::create('generus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wali_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('tingkat_kelas_id')->constrained('tingkat_kelas')->cascadeOnDelete();
            $table->foreignId('tingkat_kelas_awal_id')->nullable()->constrained('tingkat_kelas')->nullOnDelete();
            $table->string('nisn')->unique()->nullable();
            $table->string('nama_lengkap');
            $table->string('nama_panggilan')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->date('tanggal_lahir')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 3. Paket Kelas Belajar
        Schema::create('paket_kelas', function (Blueprint $table) {
            $table->id();
            $table->string('nama');           // Contoh: "Paket A1", "Paket A2", "Paket B"
            $table->string('tipe');           // PAKET_A, PAKET_B, PRA_REMAJA, dll
            $table->string('sesi')->default('Sore'); // Pagi, Sore, Malam (jadwal rutin sesi ngaji paket ini)
            $table->string('jam_belajar')->default('16.30 - 17.30');
            $table->string('tahun_ajaran');   // Contoh: "2026/2027"
            $table->enum('semester', ['GANJIL', 'GENAP'])->default('GANJIL'); // <-- Tambahan kolom ini
            $table->foreignId('guru_id')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_aktif')->default(true); // Memudahkan filter Paket Kelas semester berjalan
            $table->timestamps();
        });

        // 4. Anggota Paket Kelas (Pivot Paket Kelas & Generus)
        Schema::create('kelas_ajar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paket_kelas_id')->constrained('paket_kelas')->cascadeOnDelete();
            $table->foreignId('generus_id')->constrained('generus')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['paket_kelas_id', 'generus_id']); // Mencegah data ganda
        });

        // 5. Silabus / Materi Belajar per Tingkat Kelas
        Schema::create('materi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tingkat_kelas_id')->constrained('tingkat_kelas')->cascadeOnDelete();

            // Pilar utama PPG
            $table->enum('pilar', ['ALIM_FAQIH', 'AKHLAQUL_KARIMAH', 'KEMANDIRIAN'])->default('ALIM_FAQIH');

            // Sub kelompok: BACA_TULIS, HAFALAN_SURAT, HAFALAN_DOA, KEILMUAN, PRAKTIK, TATAKRAMA, KEMANDIRIAN
            $table->string('kategori_materi');

            $table->string('judul'); // Contoh: "Surat An-Nas", "Asmaul Husna 1-10", "Doa Bangun Tidur"
            $table->text('deskripsi')->nullable(); // Penjelasan / teks dalil / rincian target
            $table->text('teks_arab')->nullable(); // Opsional: untuk menyimpan lafadz doa / ayat arab
            $table->integer('urutan')->default(1);
            $table->timestamps();
        });

        // 6. Progres Belajar Generus (Lulus / Belum)
        Schema::create('progres_generus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('generus_id')->constrained('generus')->cascadeOnDelete();
            $table->foreignId('materi_id')->constrained('materi')->cascadeOnDelete();
            $table->boolean('is_lulus')->default(false);
            $table->foreignId('verifikator_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('catatan')->nullable();
            $table->timestamp('tgl_lulus')->nullable();
            $table->timestamps();

            $table->unique(['generus_id', 'materi_id']); // 1 generus punya 1 status per materi
        });

        // 7. Sesi Presensi oleh Guru
        Schema::create('kehadiran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paket_kelas_id')->constrained('paket_kelas')->cascadeOnDelete();
            $table->foreignId('guru_id')->constrained('users')->cascadeOnDelete();
            $table->date('tanggal');
            $table->time('jam_mulai')->nullable();
            $table->time('jam_selesai')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['paket_kelas_id', 'tanggal']); // 1 paket kelas memiliki 1 catatan presensi per tanggal
        });

        // 8. Detail Kehadiran Generus
        Schema::create('kehadiran_detail', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kehadiran_id')->constrained('kehadiran')->cascadeOnDelete();
            $table->foreignId('generus_id')->constrained('generus')->cascadeOnDelete();
            $table->enum('status', ['HADIR', 'IZIN', 'SAKIT', 'ALFA'])->default('HADIR');
            $table->string('komentar')->nullable();
            $table->timestamps();

            $table->unique(['kehadiran_id', 'generus_id']); // 1 generus hanya diabsen 1x per sesi
        });
    }

    public function down(): void {
        Schema::dropIfExists('kehadiran_detail');
        Schema::dropIfExists('kehadiran');
        Schema::dropIfExists('progres_generus');
        Schema::dropIfExists('materi');
        Schema::dropIfExists('kelas_ajar');
        Schema::dropIfExists('paket_kelas');
        Schema::dropIfExists('generus');
        Schema::dropIfExists('tingkat_kelas');
    }
};

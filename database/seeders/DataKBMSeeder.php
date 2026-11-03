<?php

namespace Database\Seeders;

use App\Models\Generus;
use App\Models\Materi;
use App\Models\PaketKelas;
use App\Models\TingkatKelas;
use App\Models\User;
use Illuminate\Database\Seeder;

class DataKBMSeeder extends Seeder
{
    public function run(): void
    {
        $ustadz = User::where('email', 'ustadz@sarsel.id')->first();
        $wali   = User::where('email', 'bapak@sarsel.id')->first();

        // Ambil data jenjang yang sudah dibuat oleh TingkatKelasSeeder
        $kelas1 = TingkatKelas::where('nama', 'Kelas 1 Semester 1')->first();
        $kelas2 = TingkatKelas::where('nama', 'Kelas 2 Semester 1')->first();
        $kelas3 = TingkatKelas::where('nama', 'Kelas 3 Semester 1')->first();

        // 1. Buat data Santri (Generus)
        $santri1 = Generus::firstOrCreate(
            ['nisn' => 'G001'],
            [
                'wali_id'               => $wali?->id,
                'tingkat_kelas_awal_id' => $kelas1->id,
                'tingkat_kelas_id'      => $kelas1->id,
                'nama_lengkap'          => 'Muhammad Zaid',
                'jenis_kelamin'         => 'L'
            ]
        );

        $santri2 = Generus::firstOrCreate(
            ['nisn' => 'G002'],
            [
                'wali_id'               => $wali?->id,
                'tingkat_kelas_awal_id' => $kelas1->id,
                'tingkat_kelas_id'      => $kelas2->id,
                'nama_lengkap'          => 'Aisyah Humaira',
                'jenis_kelamin'         => 'P'
            ]
        );

        $santri3 = Generus::firstOrCreate(
            ['nisn' => 'G003'],
            [
                'wali_id'               => null,
                'tingkat_kelas_awal_id' => $kelas2->id,
                'tingkat_kelas_id'      => $kelas3->id,
                'nama_lengkap'          => 'Umar Abdullah',
                'jenis_kelamin'         => 'L'
            ]
        );

        // 2. Buat Paket Kelas Presensi (Paket A1) yang mencakup santri lintas kelas
        $paketA1 = PaketKelas::firstOrCreate(
            [
                'nama'         => 'Paket A1 (Putra-Putri Campur)',
                'tahun_ajaran' => '2026/2027'
            ],
            [
                'tipe'    => 'PAKET_A',
                'sesi'    => 'Sore',
                'guru_id' => $ustadz?->id
            ]
        );

        // Daftarkan santri ke Paket Kelas Paket A1
        $paketA1->anggota()->syncWithoutDetaching([$santri1->id, $santri2->id, $santri3->id]);

        // 3. Buat contoh capaian progres lulus untuk Santri 2 (Aisyah Humaira) di semester sebelumnya (Kelas 1 Semester 1)
        if ($kelas1) {
            $materiKelas1 = Materi::where('tingkat_kelas_id', $kelas1->id)->take(4)->get();
            foreach ($materiKelas1 as $m) {
                \App\Models\ProgresGenerus::firstOrCreate(
                    [
                        'generus_id' => $santri2->id,
                        'materi_id'  => $m->id,
                    ],
                    [
                        'is_lulus'       => true,
                        'verifikator_id' => $ustadz?->id,
                        'catatan'        => 'Lulus evaluasi semester sebelumnya',
                        'tgl_lulus'      => now()->subMonths(6),
                    ]
                );
            }
        }

        // 4. Contoh Log Bacaan & Penderesan
        $tilawaty1 = \App\Models\Tilawaty::where('jilid', 1)->first();
        $suratBaqarah = \App\Models\SuratQuran::where('nomor', 2)->first();

        // Santri 2 (Aisyah Humaira) - Mode Tilawaty (Posisi Tilawaty Jilid 1 Hal 15)
        if ($tilawaty1) {
            $logAisyah = \App\Models\LogBacaan::firstOrCreate(
                [
                    'generus_id' => $santri2->id,
                    'tanggal'    => now()->subDay()->format('Y-m-d'),
                ],
                [
                    'guru_id'          => $ustadz?->id,
                    'tipe_bacaan'      => 'TILAWATI',
                    'tilawaty_id'      => $tilawaty1->id,
                    'halaman_tilawaty' => 15,
                    'status_bacaan'    => 'LANJUT',
                    'nilai_kelancaran' => 'LANCAR',
                    'catatan_guru'   => 'Alhamdulillah makhraj huruf hijaiyah sudah mulai rapi, lanjut hal 16.',
                ]
            );

            // Penderesan di rumah oleh wali santri
            \App\Models\Penderesan::firstOrCreate(
                ['log_bacaan_id' => $logAisyah->id],
                [
                    'wali_id'    => $wali?->id,
                    'tipe_bacaan'     => 'TILAWATI',
                    'halaman_dideres' => 15,
                    'sudah_dideres'   => true,
                    'waktu_nderes'    => now()->subDay()->setTime(19, 30),
                    'catatan_wali'    => 'Sudah diulang 3x bersama Umi bada Maghrib.',
                ]
            );
        }

        // Santri 3 (Umar Abdullah) - Mode Al-Qur'an (Surat Al-Baqarah Ayat 1-15)
        if ($suratBaqarah) {
            $logUmar = \App\Models\LogBacaan::firstOrCreate(
                [
                    'generus_id' => $santri3->id,
                    'tanggal'    => now()->format('Y-m-d'),
                ],
                [
                    'guru_id'          => $ustadz?->id,
                    'tipe_bacaan'      => 'QURAN',
                    'surat_quran_id'   => $suratBaqarah->id,
                    'ayat_awal'        => 1,
                    'ayat_akhir'       => 15,
                    'status_bacaan'    => 'LANJUT',
                    'nilai_kelancaran' => 'LANCAR',
                    'catatan_guru'   => 'Perhatikan ghunnah nun bertasydid dan mad wajib muttashil.',
                ]
            );
        }
    }
}

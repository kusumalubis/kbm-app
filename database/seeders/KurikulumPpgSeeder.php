<?php

namespace Database\Seeders;

use App\Models\Materi;
use App\Models\TingkatKelas;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class KurikulumPpgSeeder extends Seeder
{
    public function run(): void
    {
        $jsonPath = database_path('data/kurikulum_ppg.json');

        if (!File::exists($jsonPath)) {
            $this->command->error("File kurikulum_ppg.json tidak ditemukan di {$jsonPath}");
            return;
        }

        $jsonContent = File::get($jsonPath);
        $dataKurikulum = json_decode($jsonContent, true);

        foreach ($dataKurikulum as $namaKelas => $daftarMateri) {
            $tingkatKelas = TingkatKelas::where('nama', $namaKelas)->first();

            if (!$tingkatKelas) {
                continue;
            }

            foreach ($daftarMateri as $item) {
                Materi::updateOrCreate(
                    [
                        'tingkat_kelas_id' => $tingkatKelas->id,
                        'judul'            => $item['judul'],
                    ],
                    [
                        'pilar'           => $item['pilar'],
                        'kategori_materi' => $item['kategori_materi'],
                        'deskripsi'       => $item['deskripsi'],
                        'teks_arab'       => $item['teks_arab'],
                        'urutan'          => $item['urutan'],
                    ]
                );
            }
        }

        $this->command->info('Seluruh materi kurikulum PPG berserta teks Arab berhasil di-seed dari file JSON!');
    }
}

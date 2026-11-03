<?php

namespace Database\Seeders;

use App\Models\SuratQuran;
use App\Models\Tilawaty;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class BacaanSeeder extends Seeder
{
    public function run(): void
    {
        $json = File::get(database_path('data/surat_quran.json'));
        $surats = json_decode($json, true);

        foreach ($surats as $surat) {
            SuratQuran::updateOrCreate(
                ['nomor' => $surat['nomor']],
                $surat
            );
        }

        foreach (range(1, 6) as $vol) {
            Tilawaty::updateOrCreate(
                ['jilid' => $vol],
                [
                    'judul' => "Tilawaty Jilid {$vol}",
                    'jumlah_halaman' => 44,
                    'slug'  => Str::slug("tilawaty-jilid-{$vol}"),
                    'deskripsi' => "Buku panduan membaca Al-Qur'an, Tilawaty jilid {$vol}",
                ]
            );
        }

    }
}

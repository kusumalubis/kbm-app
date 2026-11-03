<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\TingkatKelas;
use Illuminate\Database\Seeder;

class TingkatKelasSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // PAUD
            ['kategori' => 'PAUD', 'nama' => 'PAUD Semester 1', 'urutan' => 1],
            ['kategori' => 'PAUD', 'nama' => 'PAUD Semester 2', 'urutan' => 2],

            // PAKET A (Kelas 1 - Kelas 3)
            ['kategori' => 'PAKET_A', 'nama' => 'Kelas 1 Semester 1', 'urutan' => 3],
            ['kategori' => 'PAKET_A', 'nama' => 'Kelas 1 Semester 2', 'urutan' => 4],
            ['kategori' => 'PAKET_A', 'nama' => 'Kelas 2 Semester 1', 'urutan' => 5],
            ['kategori' => 'PAKET_A', 'nama' => 'Kelas 2 Semester 2', 'urutan' => 6],
            ['kategori' => 'PAKET_A', 'nama' => 'Kelas 3 Semester 1', 'urutan' => 7],
            ['kategori' => 'PAKET_A', 'nama' => 'Kelas 3 Semester 2', 'urutan' => 8],

            // PAKET B (Kelas 4 - Kelas 6)
            ['kategori' => 'PAKET_B', 'nama' => 'Kelas 4 Semester 1', 'urutan' => 9],
            ['kategori' => 'PAKET_B', 'nama' => 'Kelas 4 Semester 2', 'urutan' => 10],
            ['kategori' => 'PAKET_B', 'nama' => 'Kelas 5 Semester 1', 'urutan' => 11],
            ['kategori' => 'PAKET_B', 'nama' => 'Kelas 5 Semester 2', 'urutan' => 12],
            ['kategori' => 'PAKET_B', 'nama' => 'Kelas 6 Semester 1', 'urutan' => 13],
            ['kategori' => 'PAKET_B', 'nama' => 'Kelas 6 Semester 2', 'urutan' => 14],

            // PRA REMAJA (SMP & SMA)
            ['kategori' => 'PRA_REMAJA', 'nama' => 'Pra Remaja (Tingkat SMP)', 'urutan' => 15],
            ['kategori' => 'PRA_REMAJA', 'nama' => 'Pra Remaja (Tingkat SMA)', 'urutan' => 16],

            // MUDA-MUDI
            ['kategori' => 'MUDA_MUDI', 'nama' => 'Muda-Mudi', 'urutan' => 17],
        ];

        foreach ($data as $item) {
            TingkatKelas::firstOrCreate(['nama' => $item['nama']], $item);
        }
    }
}

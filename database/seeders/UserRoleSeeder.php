<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserRoleSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Roles
        $roleAdmin    = Role::firstOrCreate(['name' => 'admin']);
        $roleGuru     = Role::firstOrCreate(['name' => 'guru']);
        $roleWali     = Role::firstOrCreate(['name' => 'wali']);
        $rolePengurus = Role::firstOrCreate(['name' => 'pengurus']);

        // 2. Akun Admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@sarsel.id'],
            ['nama' => 'Administrator', 'jenis_kelamin' => 'L', 'password' => Hash::make('s@rsel2026')]
        );
        $admin->assignRole($roleAdmin);

        $admin = User::firstOrCreate(
            ['email' => 'dicky@sarsel.id'],
            ['nama' => 'Dicky Iqbal Lubis', 'jenis_kelamin' => 'L', 'password' => Hash::make('s@rsel2026')]
        );
        $admin->assignRole($roleAdmin);

        // 3. Akun Guru (Ustadz)
        $gurus = [
                    [
                        'nama' => 'Idris Hafizh Arrasyid',
                        'email' => 'idris@sarsel.id',
                        'password' => Hash::make('srs2026'),
                        'jenis_kelamin' => 'L',
                    ],
                    [
                        'nama' => 'Putri Dwi Nurdianasari',
                        'email' => 'diana@sarsel.id',
                        'password' => Hash::make('srs2026'),
                        'jenis_kelamin' => 'P',
                    ],
                    [
                        'nama' => 'Risna',
                        'email' => 'risna@sarsel.id',
                        'password' => Hash::make('srs2026'),
                        'jenis_kelamin' => 'P',
                    ],
                    [
                        'nama' => 'Falah Akmal Qizazi',
                        'email' => 'falah@sarsel.id',
                        'password' => Hash::make('srs2026'),
                        'jenis_kelamin' => 'L',
                    ],
                    [
                        'nama' => 'Dicky Iqbal Lubis',
                        'email' => 'dicky@sarsel.id',
                        'password' => Hash::make('s@rsel2026'),
                        'jenis_kelamin' => 'L',
                    ],
                ];

        foreach ($gurus as $data) {
            $guru = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'nama' => $data['nama'],
                    'password' => $data['password'],
                    'jenis_kelamin' => $data['jenis_kelamin'],
                ]
            );

            $guru->assignRole($roleGuru);
        }

        // 4. Akun Pengurus
        $penguruses = [
                    [
                        'nama' => 'Falah Akmal Qizazi',
                        'email' => 'falah@sarsel.id',
                        'password' => Hash::make('srs2026'),
                        'jenis_kelamin' => 'L',
                    ],
                    [
                        'nama' => 'Saeful',
                        'email' => 'saeful@sarsel.id',
                        'password' => Hash::make('srs2026'),
                        'jenis_kelamin' => 'L',
                    ],
                    [
                        'nama' => 'Sunarto',
                        'email' => 'sunarto@sarsel.id',
                        'password' => Hash::make('srs2026'),
                        'jenis_kelamin' => 'L',
                    ],
                    [
                        'nama' => 'M Fauzi',
                        'email' => 'fauzi@sarsel.id',
                        'password' => Hash::make('srs2026'),
                        'jenis_kelamin' => 'L',
                    ],
                    [
                        'nama' => 'Dicky Iqbal Lubis',
                        'email' => 'dicky@sarsel.id',
                        'password' => Hash::make('s@rsel2026'),
                        'jenis_kelamin' => 'L',
                    ],
                ];

        foreach ($penguruses as $data) {
            $pengurus = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'nama' => $data['nama'],
                    'password' => $data['password'],
                    'jenis_kelamin' => $data['jenis_kelamin'],
                ]
            );

            $pengurus->assignRole($rolePengurus);
        }

    }
}

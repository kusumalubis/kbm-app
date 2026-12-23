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
            ['nama' => 'Administrator', 'username' => 'admin', 'jenis_kelamin' => 'L', 'password' => Hash::make('s@rsel2026')]
        );
        $admin->assignRole($roleAdmin);

        $admin = User::firstOrCreate(
            ['email' => 'dicky@sarsel.id'],
            ['nama' => 'Dicky Iqbal Lubis', 'username' => 'dicky92', 'jenis_kelamin' => 'L', 'password' => Hash::make('s@rsel2026')]
        );
        $admin->assignRole($roleAdmin);

        // 3. Akun Guru (Ustadz)
        $gurus = [
                    [
                        'nama' => 'Idris Hafizh Arrasyid',
                        'username' => 'idris68',
                        'email' => 'idris@sarsel.id',
                        'password' => Hash::make('srs2026'),
                        'jenis_kelamin' => 'L',
                    ],
                    [
                        'nama' => 'Putri Dwi Nurdianasari',
                        'username' => 'diana42',
                        'email' => 'diana@sarsel.id',
                        'password' => Hash::make('srs2026'),
                        'jenis_kelamin' => 'P',
                    ],
                    [
                        'nama' => 'Risna',
                        'username' => 'risna12',
                        'email' => 'risna@sarsel.id',
                        'password' => Hash::make('srs2026'),
                        'jenis_kelamin' => 'P',
                    ],
                    [
                        'nama' => 'Falah Akmal Qizazi',
                        'username' => 'falah60',
                        'email' => 'falah@sarsel.id',
                        'password' => Hash::make('srs2026'),
                        'jenis_kelamin' => 'L',
                    ],
                    [
                        'nama' => 'Dicky Iqbal Lubis',
                        'username' => 'dicky92',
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
                    'username' => $data['username'],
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
                        'username' => 'falah60',
                        'email' => 'falah@sarsel.id',
                        'password' => Hash::make('srs2026'),
                        'jenis_kelamin' => 'L',
                    ],
                    [
                        'nama' => 'Saeful',
                        'username' => 'saeful59',
                        'email' => 'saeful@sarsel.id',
                        'password' => Hash::make('srs2026'),
                        'jenis_kelamin' => 'L',
                    ],
                    [
                        'nama' => 'Sunarto',
                        'username' => 'sunarto37',
                        'email' => 'sunarto@sarsel.id',
                        'password' => Hash::make('srs2026'),
                        'jenis_kelamin' => 'L',
                    ],
                    [
                        'nama' => 'M Fauzi',
                        'username' => 'fauzi16',
                        'email' => 'fauzi@sarsel.id',
                        'password' => Hash::make('srs2026'),
                        'jenis_kelamin' => 'L',
                    ],
                    [
                        'nama' => 'Dicky Iqbal Lubis',
                        'username' => 'dicky92',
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
                    'username' => $data['username'],
                    'password' => $data['password'],
                    'jenis_kelamin' => $data['jenis_kelamin'],
                ]
            );

            $pengurus->assignRole($rolePengurus);
        }

    }
}

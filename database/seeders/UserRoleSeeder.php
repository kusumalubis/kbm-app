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
            ['nama' => 'Administrator', 'jenis_kelamin' => 'L', 'password' => Hash::make('12345')]
        );
        $admin->assignRole($roleAdmin);

        $admin = User::firstOrCreate(
            ['email' => 'dicky@sarsel.id'],
            ['nama' => 'Dicky', 'jenis_kelamin' => 'L', 'password' => Hash::make('12345')]
        );
        $admin->assignRole($roleAdmin);

        // 3. Akun Guru (Ustadz)
        $gurus = [
                    [
                        'nama' => 'Idris',
                        'email' => 'idris@sarsel.id',
                        'password' => Hash::make('12345'),
                        'jenis_kelamin' => 'L',
                    ],
                    [
                        'nama' => 'Diana',
                        'email' => 'diana@sarsel.id',
                        'password' => Hash::make('12345'),
                        'jenis_kelamin' => 'P',
                    ],
                    [
                        'nama' => 'Risna',
                        'email' => 'risna@sarsel.id',
                        'password' => Hash::make('12345'),
                        'jenis_kelamin' => 'P',
                    ],
                    [
                        'nama' => 'Falah',
                        'email' => 'falah@sarsel.id',
                        'password' => Hash::make('12345'),
                        'jenis_kelamin' => 'L',
                    ],
                    [
                        'nama' => 'Dicky',
                        'email' => 'dicky@sarsel.id',
                        'password' => Hash::make('12345'),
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
                        'nama' => 'Falah',
                        'email' => 'falah@sarsel.id',
                        'password' => Hash::make('12345'),
                        'jenis_kelamin' => 'L',
                    ],
                    [
                        'nama' => 'Saeful',
                        'email' => 'saeful@sarsel.id',
                        'password' => Hash::make('12345'),
                        'jenis_kelamin' => 'L',
                    ],
                    [
                        'nama' => 'Sunarto',
                        'email' => 'sunarto@sarsel.id',
                        'password' => Hash::make('12345'),
                        'jenis_kelamin' => 'L',
                    ],
                    [
                        'nama' => 'Fauzi',
                        'email' => 'fauzi@sarsel.id',
                        'password' => Hash::make('12345'),
                        'jenis_kelamin' => 'L',
                    ],
                    [
                        'nama' => 'Dicky',
                        'email' => 'dicky@sarsel.id',
                        'password' => Hash::make('12345'),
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


        // 5. Akun Wali Santri
        $walis = [
                    [
                        'nama' => 'Dana',
                        'email' => 'dana@sarsel.id',
                        'password' => Hash::make('12345'),
                        'jenis_kelamin' => 'L',
                    ],
                    [
                        'nama' => 'Ichsan',
                        'email' => 'ichsan@sarsel.id',
                        'password' => Hash::make('12345'),
                        'jenis_kelamin' => 'P',
                    ],
                    [
                        'nama' => 'Arif',
                        'email' => 'arif@sarsel.id',
                        'password' => Hash::make('12345'),
                        'jenis_kelamin' => 'P',
                    ],
                    [
                        'nama' => 'Aan',
                        'email' => 'aan@sarsel.id',
                        'password' => Hash::make('12345'),
                        'jenis_kelamin' => 'L',
                    ],
                    [
                        'nama' => 'Mailani',
                        'email' => 'mailani@sarsel.id',
                        'password' => Hash::make('12345'),
                        'jenis_kelamin' => 'P',
                    ],
                    [
                        'nama' => 'Diran',
                        'email' => 'diran@sarsel.id',
                        'password' => Hash::make('12345'),
                        'jenis_kelamin' => 'L',
                    ],
                    [
                        'nama' => 'Dwi',
                        'email' => 'dwi@sarsel.id',
                        'password' => Hash::make('12345'),
                        'jenis_kelamin' => 'L',
                    ],
                    [
                        'nama' => 'Tri',
                        'email' => 'tri@sarsel.id',
                        'password' => Hash::make('12345'),
                        'jenis_kelamin' => 'L',
                    ],
                ];

        foreach ($walis as $data) {
            $wali = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'nama' => $data['nama'],
                    'password' => $data['password'],
                    'jenis_kelamin' => $data['jenis_kelamin'],
                ]
            );

            $wali->assignRole($roleWali);
        }

    }
}

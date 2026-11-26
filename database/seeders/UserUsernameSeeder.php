<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserUsernameSeeder extends Seeder
{
    /**
     * Isi kolom username untuk seluruh user yang belum memiliki username.
     */
    public function run(): void
    {
        User::query()
            ->where(function ($query) {
                $query->whereNull('username')
                    ->orWhere('username', '');
            })
            ->orderBy('id')
            ->chunkById(100, function ($users) {
                foreach ($users as $user) {
                    $user->username = $this->generateUniqueUsername($user);
                    $user->save();
                }
            });
    }

    private function generateUniqueUsername(User $user): string
    {
        $prefix = strtolower(explode('@', (string) $user->email)[0]);
        $base = preg_replace('/[^a-z0-9._-]/', '', $prefix) ?: 'user';

        if (in_array($prefix, ['admin', 'pengurus'], true)) {
            $username = $prefix . 'kbm';

            $exists = User::where('username', $username)
                ->where('id', '!=', $user->id)
                ->exists();

            if (! $exists) {
                return $username;
            }
        }

        $attempts = 0;
        do {
            $attempts++;
            $suffix = $attempts <= 100
                ? (string) random_int(10, 99)
                : (string) random_int(100, 999);
            $username = $base . $suffix;
        } while (
            User::where('username', $username)
                ->where('id', '!=', $user->id)
                ->exists()
        );

        return $username;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use Notifiable, HasRoles;

    protected $fillable = [
        'nama',
        'nama_panggilan',
        'username',
        'email',
        'jenis_kelamin',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Menghasilkan kata sapaan: Ustadz, Ustadzah, Bapak, atau Ibu
    protected function sapaan(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->hasRole('guru')) {
                    return $this->jenis_kelamin === 'L' ? 'Ustadz' : 'Ustadzah';
                }

                if ($this->hasAnyRole(['wali', 'pengurus'])) {
                    return $this->jenis_kelamin === 'L' ? 'Bapak' : 'Ibu';
                }

                return ''; // Default untuk admin
            }
        );
    }

    // Menghasilkan nama bergelar: misal "Ustadz Ahmad" atau "Ibu Fatimah"
    protected function namaGelar(): Attribute
    {
        return Attribute::make(
            get: function () {
                $panggilan = $this->sapaan;
                return $panggilan ? "{$panggilan} {$this->nama}" : $this->nama;
            }
        );
    }

    /**
     * Fallback accessor & mutator agar pemanggilan $user->name tetap kompatibel
     */
    public function getNameAttribute(): ?string
    {
        return $this->attributes['nama'] ?? null;
    }

    public function setNameAttribute(?string $value): void
    {
        $this->attributes['nama'] = $value;
    }

    /**
     * Mendapatkan peran yang sedang aktif di session (hanya 1 peran aktif)
     */
    public function getActiveRole(): string
    {
        $sessionRole = session('active_role');

        // Admin dapat beralih ke peran manapun untuk preview/simulasi
        if ($this->hasRole('admin')) {
            if ($sessionRole && in_array($sessionRole, ['admin', 'pengurus', 'guru', 'wali'])) {
                return $sessionRole;
            }
            return 'admin';
        }

        // Jika peran di session valid sesuai role yang dimiliki user
        if ($sessionRole && $this->hasRole($sessionRole)) {
            return $sessionRole;
        }

        // Default: ambil peran pertama yang dimiliki user
        return $this->getRoleNames()->first() ?? 'user';
    }

    /**
     * Label peran aktif yang ramah dibaca
     */
    public function getActiveRoleLabel(): string
    {
        return match ($this->getActiveRole()) {
            'admin'    => 'Administrator',
            'pengurus' => 'Pengurus',
            'guru'     => 'Guru / Ustadz',
            'wali'     => 'Wali Generus',
            default    => ucfirst($this->getActiveRole()),
        };
    }

    /**
     * Cek apakah user memiliki banyak peran atau admin sehingga bisa switch role
     */
    public function canSwitchRole(): bool
    {
        return $this->hasRole('admin') || $this->roles()->count() > 1;
    }

    /**
     * Daftar peran yang bisa dipilih oleh user (hanya peran tunggal yang dimiliki)
     */
    public function getSwitchableRoles(): array
    {
        if ($this->hasRole('admin')) {
            return [
                'admin'    => 'Administrator',
                'pengurus' => 'Pengurus',
                'guru'     => 'Guru / Ustadz',
                'wali'     => 'Wali Generus',
            ];
        }

        $roles = [];
        $userRoles = $this->getRoleNames();

        if ($userRoles->contains('pengurus')) {
            $roles['pengurus'] = 'Pengurus';
        }
        if ($userRoles->contains('guru')) {
            $roles['guru'] = 'Guru / Ustadz';
        }
        if ($userRoles->contains('wali')) {
            $roles['wali'] = 'Wali Generus';
        }

        return $roles;
    }

    /**
     * Relasi ke Generus jika user berperan sebagai Wali Generus (seluruh anak)
     */
    public function anak()
    {
        return $this->hasMany(Generus::class, 'wali_id');
    }

    /**
     * Relasi ke Generus aktif jika user berperan sebagai Wali Generus
     */
    public function anakAktif()
    {
        return $this->hasMany(Generus::class, 'wali_id')->where('is_active', true);
    }

    /**
     * Relasi ke Paket Kelas jika user ditugaskan sebagai Guru Pengampu
     */
    public function paketKelasDiampu()
    {
        return $this->hasMany(PaketKelas::class, 'guru_id');
    }
}

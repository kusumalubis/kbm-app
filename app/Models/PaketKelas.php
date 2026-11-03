<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaketKelas extends Model
{
    protected $table = 'paket_kelas';
    protected $guarded = ['id'];

    // Relasi many-to-many ke generus
    public function anggota()
    {
        return $this->belongsToMany(Generus::class, 'kelas_ajar', 'paket_kelas_id', 'generus_id');
    }

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function riwayatKehadiran()
    {
        return $this->hasMany(Kehadiran::class, 'paket_kelas_id');
    }
}

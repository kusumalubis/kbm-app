<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TingkatKelas extends Model
{
    protected $table = 'tingkat_kelas';
    protected $guarded = ['id'];

    public function generus()
    {
        return $this->hasMany(Generus::class, 'tingkat_kelas_id');
    }

    public function materi()
    {
        return $this->hasMany(Materi::class, 'tingkat_kelas_id')->orderBy('urutan');
    }
}

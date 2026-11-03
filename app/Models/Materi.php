<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    // Tentukan nama tabel eksplisit di PostgreSQL
    protected $table = 'materi';

    protected $guarded = ['id'];

    public function tingkatKelas()
    {
        return $this->belongsTo(TingkatKelas::class, 'tingkat_kelas_id');
    }

    public function progres()
    {
        return $this->hasMany(ProgresGenerus::class, 'materi_id');
    }
}

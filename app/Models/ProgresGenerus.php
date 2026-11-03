<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgresGenerus extends Model
{
    // Tentukan nama tabel eksplisit
    protected $table = 'progres_generus';

    protected $guarded = ['id'];

    public function generus()
    {
        return $this->belongsTo(Generus::class, 'generus_id');
    }

    public function materi()
    {
        return $this->belongsTo(Materi::class, 'materi_id');
    }

    public function verifikator()
    {
        return $this->belongsTo(User::class, 'verifikator_id');
    }
}

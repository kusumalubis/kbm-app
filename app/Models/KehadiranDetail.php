<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KehadiranDetail extends Model
{
    protected $table = 'kehadiran_detail';
    protected $guarded = ['id'];

    public function kehadiran()
    {
        return $this->belongsTo(Kehadiran::class, 'kehadiran_id');
    }

    public function generus()
    {
        return $this->belongsTo(Generus::class, 'generus_id');
    }
}

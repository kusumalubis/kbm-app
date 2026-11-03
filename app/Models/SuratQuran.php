<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SuratQuran extends Model
{
    protected $table = 'surat_quran';
    protected $guarded = ['id'];

    public function logBacaan(): HasMany
    {
        return $this->hasMany(LogBacaan::class, 'surat_quran_id');
    }
}

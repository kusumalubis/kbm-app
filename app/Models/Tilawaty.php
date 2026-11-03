<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tilawaty extends Model
{
    protected $table = 'tilawaty';
    protected $guarded = ['id'];

    public function logBacaan(): HasMany
    {
        return $this->hasMany(LogBacaan::class, 'tilawaty_id');
    }
}

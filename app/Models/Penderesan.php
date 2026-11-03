<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penderesan extends Model
{
    protected $table = 'penderesan';
    protected $guarded = ['id'];

    protected $casts = [
        'waktu_nderes' => 'datetime',
        'sudah_dideres' => 'boolean',
    ];

    public function logBacaan(): BelongsTo
    {
        return $this->belongsTo(LogBacaan::class, 'log_bacaan_id');
    }

    public function orangTua(): BelongsTo
    {
        return $this->belongsTo(User::class, 'wali_id');
    }

    public function getRingkasanDeresAttribute(): string
    {
        if ($this->tipe_bacaan === 'QURAN') {
            if ($this->ayat_awal_dideres && $this->ayat_akhir_dideres) {
                return "Ayat {$this->ayat_awal_dideres}-{$this->ayat_akhir_dideres}";
            }
            return "Sesuai tugas KBM";
        }

        if ($this->halaman_dideres) {
            return "Halaman {$this->halaman_dideres}";
        }

        return "Sesuai halaman KBM";
    }
}

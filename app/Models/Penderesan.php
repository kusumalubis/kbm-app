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
        'pengulangan' => 'integer',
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
        $ulang = $this->pengulangan ? " ({$this->pengulangan}x)" : "";

        if ($this->tipe_bacaan === 'QURAN') {
            if ($this->ayat_awal_dideres && $this->ayat_akhir_dideres) {
                return "Ayat {$this->ayat_awal_dideres}-{$this->ayat_akhir_dideres}{$ulang}";
            }
            return "Sesuai tugas KBM{$ulang}";
        }

        if ($this->halaman_dideres) {
            return "Halaman {$this->halaman_dideres}{$ulang}";
        }

        return "Sesuai halaman KBM{$ulang}";
    }
}

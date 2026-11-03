<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class LogBacaan extends Model
{
    protected $table = 'log_bacaan';
    protected $guarded = ['id'];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function generus(): BelongsTo
    {
        return $this->belongsTo(Generus::class, 'generus_id');
    }

    public function guru(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function tilawaty(): BelongsTo
    {
        return $this->belongsTo(Tilawaty::class, 'tilawaty_id');
    }

    public function suratQuran(): BelongsTo
    {
        return $this->belongsTo(SuratQuran::class, 'surat_quran_id');
    }

    public function penderesan(): HasOne
    {
        return $this->hasOne(Penderesan::class, 'log_bacaan_id');
    }

    /**
     * Label ringkas bacaan untuk tampilan UI.
     */
    public function getRingkasanBacaanAttribute(): string
    {
        if ($this->tipe_bacaan === 'QURAN') {
            $surat = $this->suratQuran?->nama_latin ?? 'Al-Qur\'an';
            if ($this->ayat_awal && $this->ayat_akhir) {
                return "QS. {$surat} : Ayat {$this->ayat_awal}-{$this->ayat_akhir}";
            } elseif ($this->ayat_awal) {
                return "QS. {$surat} : Ayat {$this->ayat_awal}";
            }
            return "QS. {$surat}";
        }

        $jilid = $this->tilawaty?->jilid ?? 1;
        $halaman = $this->halaman_tilawaty ?? 1;
        return "Tilawaty Jilid {$jilid} : Hal. {$halaman}";
    }
}

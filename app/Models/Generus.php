<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Generus extends Model
{
    protected $table = 'generus';
    protected $guarded = ['id'];

    public function tingkatKelas()
    {
        return $this->belongsTo(TingkatKelas::class, 'tingkat_kelas_id');
    }

    public function tingkatKelasAwal()
    {
        return $this->belongsTo(TingkatKelas::class, 'tingkat_kelas_awal_id');
    }

    public function orangTua()
    {
        return $this->belongsTo(User::class, 'wali_id');
    }

    public function paketKelas()
    {
        return $this->belongsToMany(PaketKelas::class, 'kelas_ajar', 'generus_id', 'paket_kelas_id');
    }

    public function progres()
    {
        return $this->hasMany(ProgresGenerus::class, 'generus_id');
    }

    public function logBacaan()
    {
        return $this->hasMany(LogBacaan::class, 'generus_id')->orderBy('tanggal', 'desc')->orderBy('id', 'desc');
    }

    public function latestLogBacaan()
    {
        return $this->hasOne(LogBacaan::class, 'generus_id')->latestOfMany('id');
    }

    /**
     * Dapatkan ringkasan posisi bacaan terkini generus.
     */
    public function getPosisiBacaanAktifAttribute(): string
    {
        $latest = $this->latestLogBacaan;
        if (!$latest) {
            return 'Tilawaty Jilid 1 (Halaman 1)';
        }

        return $latest->ringkasan_bacaan;
    }

    /**
     * Dapatkan query TingkatKelas yang pernah atau sedang ditempuh generus.
     * Mulai dari tingkat_kelas_awal sampai tingkat_kelas saat ini.
     */
    public function getRiwayatTingkatKelasQuery()
    {
        $currentUrutan = $this->tingkatKelas?->urutan;
        $startUrutan = $this->tingkatKelasAwal?->urutan;

        // Fallback jika tingkat_kelas_awal belum tersimpan di database lama
        if (!$startUrutan && $this->exists) {
            $minProgresUrutan = TingkatKelas::whereHas('materi.progres', function ($q) {
                $q->where('generus_id', $this->id);
            })->min('urutan');

            $startUrutan = $minProgresUrutan ?: $currentUrutan;
        }

        if ($startUrutan && $currentUrutan) {
            $min = min($startUrutan, $currentUrutan);
            $max = max($startUrutan, $currentUrutan);

            return TingkatKelas::whereBetween('urutan', [$min, $max])->orderBy('urutan');
        }

        if ($currentUrutan) {
            return TingkatKelas::where('urutan', '<=', $currentUrutan)->orderBy('urutan');
        }

        return TingkatKelas::orderBy('urutan');
    }

    /**
     * Dapatkan koleksi TingkatKelas yang boleh dilihat untuk generus ini.
     */
    public function getRiwayatTingkatKelas()
    {
        return $this->getRiwayatTingkatKelasQuery()->withCount('materi')->get();
    }
}

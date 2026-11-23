<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class LaporanPengurus extends Model
{
    protected $table = 'laporan_pengurus';
    protected $guarded = ['id'];

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function kendala()
    {
        return $this->hasMany(LaporanKendala::class)->orderBy('paket_kelas_id')->orderBy('urutan');
    }

    public function programKerja()
    {
        return $this->hasMany(LaporanProgramKerja::class)->orderBy('urutan');
    }

    public function dokumentasi()
    {
        return $this->hasMany(LaporanDokumentasi::class)->orderBy('urutan');
    }

    /**
     * Label bulan terformat secara aman (misal: "November 2026")
     */
    public function getLabelBulanAttribute(): string
    {
        if (empty($this->bulan)) {
            return Carbon::now()->translatedFormat('F Y');
        }

        $parts = explode('-', (string) $this->bulan);
        if (count($parts) >= 2) {
            $year = (int) $parts[0];
            $month = (int) $parts[1];
            if ($year > 0 && $month > 0) {
                try {
                    return Carbon::createFromDate($year, $month, 1)->translatedFormat('F Y');
                } catch (\Throwable $e) {
                    // fallback
                }
            }
        }

        try {
            return Carbon::parse($this->bulan)->translatedFormat('F Y');
        } catch (\Throwable $e) {
            return (string) $this->bulan;
        }
    }
}

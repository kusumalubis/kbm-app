<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanKendala extends Model
{
    protected $table = 'laporan_kendala';
    protected $guarded = ['id'];

    public function laporan()
    {
        return $this->belongsTo(LaporanPengurus::class, 'laporan_pengurus_id');
    }

    public function paketKelas()
    {
        return $this->belongsTo(PaketKelas::class, 'paket_kelas_id');
    }
}

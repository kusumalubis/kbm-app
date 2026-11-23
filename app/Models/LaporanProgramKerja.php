<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanProgramKerja extends Model
{
    protected $table = 'laporan_program_kerja';
    protected $guarded = ['id'];

    public function laporan()
    {
        return $this->belongsTo(LaporanPengurus::class, 'laporan_pengurus_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kehadiran extends Model
{
    protected $table = 'kehadiran';
    protected $guarded = ['id'];

    public function paketKelas()
    {
        return $this->belongsTo(PaketKelas::class, 'paket_kelas_id');
    }

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function details()
    {
        return $this->hasMany(KehadiranDetail::class, 'kehadiran_id');
    }

    public function detail()
    {
        return $this->details();
    }

    /**
     * Cek apakah user berhak menghapus sesi presensi ini.
     */
    public function canBeDeletedBy(?User $user): bool
    {
        if (!$user) {
            return false;
        }

        if ($user->hasAnyRole(['admin', 'pengurus'])) {
            return true;
        }

        return (int) $this->guru_id === (int) $user->id
            || (int) $this->paketKelas?->guru_id === (int) $user->id;
    }

    /**
     * Sesi diambil dari Paket Kelas terkait
     */
    public function getSesiAttribute()
    {
        return $this->paketKelas?->sesi ?? 'Sore';
    }

    /**
     * Format jam mulai (HH:mm)
     */
    public function getJamMulaiFormattedAttribute(): ?string
    {
        return $this->jam_mulai ? substr($this->jam_mulai, 0, 5) : null;
    }

    /**
     * Format jam selesai (HH:mm)
     */
    public function getJamSelesaiFormattedAttribute(): ?string
    {
        return $this->jam_selesai ? substr($this->jam_selesai, 0, 5) : null;
    }

    /**
     * Format rentang realisasi jam belajar (misal: "16:30 - 17:30")
     */
    public function getFormatJamBelajarAttribute(): ?string
    {
        if (!$this->jam_mulai && !$this->jam_selesai) {
            return null;
        }

        $mulai = $this->jam_mulai_formatted ?? '-';
        $selesai = $this->jam_selesai_formatted ?? '-';

        return "{$mulai} - {$selesai}";
    }
}

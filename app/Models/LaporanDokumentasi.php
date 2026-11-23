<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanDokumentasi extends Model
{
    protected $table = 'laporan_dokumentasi';
    protected $guarded = ['id'];

    public function laporan()
    {
        return $this->belongsTo(LaporanPengurus::class, 'laporan_pengurus_id');
    }

    /**
     * Ekstrak Google Drive File ID dari berbagai bentuk URL Google Drive.
     */
    public static function extractGoogleDriveFileId(?string $url): ?string
    {
        if (empty($url)) {
            return null;
        }

        $url = trim($url);

        // Jangan ekstrak jika link berupa folder
        if (str_contains($url, '/folders/') || str_contains($url, 'id=folders')) {
            return null;
        }

        // Format 1: drive.google.com/file/d/FILE_ID/...
        if (preg_match('#/file/d/([a-zA-Z0-9_-]{20,})#', $url, $matches)) {
            return $matches[1];
        }

        // Format 2: drive.google.com/open?id=FILE_ID atau uc?id=FILE_ID atau thumbnail?id=FILE_ID
        if (preg_match('#[?&]id=([a-zA-Z0-9_-]{20,})#', $url, $matches)) {
            return $matches[1];
        }

        // Format 3: lh3.googleusercontent.com/d/FILE_ID
        if (preg_match('#googleusercontent\.com/d/([a-zA-Z0-9_-]{20,})#', $url, $matches)) {
            return $matches[1];
        }

        // Format 4: /d/FILE_ID/ umum
        if (preg_match('#/d/([a-zA-Z0-9_-]{25,})#', $url, $matches)) {
            return $matches[1];
        }

        return null;
    }

    /**
     * Dapatkan File ID Google Drive jika ada.
     */
    public function getGoogleDriveIdAttribute(): ?string
    {
        return self::extractGoogleDriveFileId($this->url_foto);
    }

    /**
     * Dapatkan URL foto yang siap ditampilkan.
     */
    public function getGambarUrlAttribute(): ?string
    {
        // 1. Jika ada upload file lokal
        if (!empty($this->file_foto)) {
            return asset('storage/' . $this->file_foto);
        }

        // 2. Jika ada link URL
        if (!empty($this->url_foto)) {
            $url = trim($this->url_foto);
            $fileId = self::extractGoogleDriveFileId($url);

            if ($fileId) {
                // Endpoint thumbnail Google Drive resmi (resolusi tinggi sz=w1200)
                // Memerlukan referrerpolicy="no-referrer" di tag <img>
                return "https://drive.google.com/thumbnail?id={$fileId}&sz=w1200";
            }

            return $url;
        }

        return null;
    }

    /**
     * Dapatkan URL alternatif untuk fallback.
     */
    public function getGambarFallbackUrlAttribute(): ?string
    {
        $fileId = $this->google_drive_id;
        if ($fileId) {
            return "https://lh3.googleusercontent.com/d/{$fileId}";
        }
        return null;
    }

    /**
     * URL proxy server jika Google CDN memblokir klien secara langsung.
     */
    public function getProxyUrlAttribute(): string
    {
        return route('pengurus.laporan.dokumentasi.gambar', $this);
    }
}


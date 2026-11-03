<?php

namespace App\Services;

use App\Models\Generus;
use App\Models\PaketKelas;
use App\Models\TingkatKelas;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use ZipArchive;

class ExcelGenerusImporter
{
    /**
     * Parse and import generus from XLSX, XLS, or CSV file.
     */
    public static function import(string $filePath, string $originalExtension): array
    {
        $rows = self::parseFile($filePath, $originalExtension);

        if (empty($rows)) {
            throw new Exception('File kosong atau tidak berisi baris data yang dapat dibaca.');
        }

        return self::processRows($rows);
    }

    /**
     * Parse and import generus directly from pasted raw text (TSV/CSV copied from Excel).
     */
    public static function importFromText(string $rawText): array
    {
        $rawText = trim($rawText);
        if (empty($rawText)) {
            throw new Exception('Teks data yang ditempelkan kosong.');
        }

        $lines = preg_split('/\r\n|\r|\n/', $rawText);
        $rows = [];

        // Deteksi delimiter: tab (\t), koma (,), atau titik koma (;)
        $firstLine = $lines[0] ?? '';
        $delimiter = "\t"; // Default copy-paste Excel adalah tab
        if (substr_count($firstLine, "\t") > 0) {
            $delimiter = "\t";
        } elseif (substr_count($firstLine, ';') > substr_count($firstLine, ',')) {
            $delimiter = ';';
        } elseif (substr_count($firstLine, ',') > 0) {
            $delimiter = ',';
        }

        foreach ($lines as $line) {
            if (trim($line) === '') {
                continue;
            }
            $row = str_getcsv($line, $delimiter);
            $rows[] = array_map(function ($val) {
                return trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $val));
            }, $row);
        }

        if (empty($rows)) {
            throw new Exception('Tidak ada baris data yang berhasil dibaca dari teks yang ditempelkan.');
        }

        return self::processRows($rows);
    }

    /**
     * Memproses baris-baris data ke database generus, relasi wali, jenjang, dan paket kelas.
     */
    public static function processRows(array $rows): array
    {
        $headerMap = self::detectHeaderColumns($rows[0]);
        $startIndex = $headerMap['has_header'] ? 1 : 0;

        $createdCount = 0;
        $updatedCount = 0;
        $skippedCount = 0;
        $errors       = [];

        $totalDataRows = count($rows) - $startIndex;

        // Siapkan cache lookup seluruh TingkatKelas
        $allTingkat = TingkatKelas::orderBy('urutan')->get();
        $tingkatNormalizedMap = [];
        foreach ($allTingkat as $tk) {
            $cleanKey = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $tk->nama));
            $tingkatNormalizedMap[$cleanKey] = $tk;
        }

        // Siapkan cache lookup PaketKelas
        $allPaketKelas = PaketKelas::all();

        // Pastikan role wali ada
        Role::firstOrCreate(['name' => 'wali']);

        for ($i = $startIndex; $i < count($rows); $i++) {
            $rowNum = $i + 1;
            $row = $rows[$i];

            // Cek jika seluruh sel kosong
            $allEmpty = true;
            foreach ($row as $cell) {
                if (trim((string) $cell) !== '') {
                    $allEmpty = false;
                    break;
                }
            }
            if ($allEmpty) {
                continue;
            }

            $nisn          = trim($row[$headerMap['nisn']] ?? '');
            $namaLengkap   = trim($row[$headerMap['nama_lengkap']] ?? '');
            $namaPanggilan = trim($row[$headerMap['nama_panggilan']] ?? '');
            $jkRaw         = strtoupper(trim($row[$headerMap['jenis_kelamin']] ?? 'L'));
            $tglLahirRaw   = trim($row[$headerMap['tanggal_lahir']] ?? '');
            $emailWaliRaw  = strtolower(trim($row[$headerMap['email_wali']] ?? ''));
            $tingkatRaw    = trim($row[$headerMap['tingkat_kelas']] ?? '');
            $paketKelasRaw = trim($row[$headerMap['paket_kelas']] ?? '');

            // Validasi nama lengkap
            if (empty($namaLengkap)) {
                $errors[] = "Baris {$rowNum}: Kolom nama_lengkap wajib diisi. Baris dilewati.";
                $skippedCount++;
                continue;
            }

            // Normalisasi jenis kelamin
            $jenisKelamin = 'L';
            if (str_starts_with($jkRaw, 'P') || str_starts_with($jkRaw, 'W')) {
                $jenisKelamin = 'P';
            }

            // Normalisasi tanggal lahir
            $tanggalLahir = self::parseDate($tglLahirRaw);

            // Cari atau cocokkan TingkatKelas
            $tingkatKelas = self::findTingkatKelas($tingkatRaw, $tingkatNormalizedMap, $allTingkat);
            if (!$tingkatKelas) {
                $tingkatKelas = $allTingkat->first();
            }

            // Hubungkan atau buat akun Wali Pengguna (User)
            $waliId = null;
            if (!empty($emailWaliRaw) && filter_var($emailWaliRaw, FILTER_VALIDATE_EMAIL)) {
                $waliUser = User::where('email', $emailWaliRaw)->first();
                if (!$waliUser) {
                    // Buat akun wali baru otomatis dengan password default '12345'
                    $username = explode('@', $emailWaliRaw)[0];
                    $waliNama = ucwords(str_replace(['.', '_', '-'], ' ', $username));
                    if (empty($waliNama)) {
                        $waliNama = "Wali dari {$namaLengkap}";
                    }

                    $waliUser = User::create([
                        'nama'           => $waliNama,
                        'email'          => $emailWaliRaw,
                        'password'       => Hash::make('12345'),
                        'jenis_kelamin'  => 'L',
                    ]);
                    $waliUser->assignRole('wali');
                } else {
                    // Pastikan user memiliki role wali
                    if (!$waliUser->hasRole('wali')) {
                        $waliUser->assignRole('wali');
                    }
                }
                $waliId = $waliUser->id;
            }

            try {
                // Cari apakah generus sudah ada (berdasarkan NISN jika ada, atau nama lengkap)
                $generus = null;
                if (!empty($nisn)) {
                    $generus = Generus::where('nisn', $nisn)->first();
                }
                if (!$generus) {
                    $generus = Generus::whereRaw('LOWER(nama_lengkap) = ?', [strtolower($namaLengkap)])->first();
                }

                $isNew = false;
                if (!$generus) {
                    $isNew = true;
                    $generus = new Generus();
                    $generus->tingkat_kelas_awal_id = $tingkatKelas->id;
                }

                $generus->nama_lengkap   = $namaLengkap;
                $generus->nama_panggilan = !empty($namaPanggilan) ? $namaPanggilan : null;
                $generus->nisn           = !empty($nisn) ? $nisn : null;
                $generus->jenis_kelamin  = $jenisKelamin;
                $generus->tanggal_lahir  = $tanggalLahir;
                $generus->tingkat_kelas_id = $tingkatKelas->id;
                if ($waliId) {
                    $generus->wali_id = $waliId;
                }
                $generus->is_active = true;
                $generus->save();

                // Hubungkan ke Paket Kelas jika diisi pada kolom paket_kelas
                if (!empty($paketKelasRaw)) {
                    $cleanPaket = strtolower(trim($paketKelasRaw));
                    $paket = $allPaketKelas->first(function ($p) use ($cleanPaket) {
                        return strtolower($p->nama) === $cleanPaket ||
                               str_contains(strtolower($p->nama), $cleanPaket);
                    });

                    if ($paket) {
                        $generus->paketKelas()->syncWithoutDetaching([$paket->id]);
                    }
                }

                if ($isNew) {
                    $createdCount++;
                } else {
                    $updatedCount++;
                }
            } catch (Exception $e) {
                $errors[] = "Baris {$rowNum} ({$namaLengkap}): " . $e->getMessage();
                $skippedCount++;
            }
        }

        return [
            'total_rows'    => $totalDataRows,
            'created_count' => $createdCount,
            'updated_count' => $updatedCount,
            'skipped_count' => $skippedCount,
            'errors'        => $errors,
        ];
    }

    /**
     * Parse file (XLSX, XLS, atau CSV).
     */
    public static function parseFile(string $filePath, string $extension): array
    {
        $ext = strtolower($extension);

        if ($ext === 'xlsx' || $ext === 'xls') {
            try {
                return self::parseXlsx($filePath);
            } catch (Exception $e) {
                $fallback = self::parseCsv($filePath);
                if (!empty($fallback)) {
                    return $fallback;
                }
                throw $e;
            }
        }

        return self::parseCsv($filePath);
    }

    /**
     * Parse OpenXML (.xlsx) menggunakan ZipArchive & SimpleXML tanpa dependensi eksternal.
     */
    public static function parseXlsx(string $filePath): array
    {
        if (!class_exists('ZipArchive')) {
            throw new Exception('Ekstensi PHP ZipArchive tidak aktif pada server. Silakan simpan dan upload dalam format CSV atau gunakan opsi tempel teks.');
        }

        $zip = new ZipArchive();
        $openResult = $zip->open($filePath);
        if ($openResult !== true) {
            throw new Exception('Gagal membuka file Excel (.xlsx). Pastikan file tidak terkunci atau rusak.');
        }

        // 1. Ekstrak shared strings jika ada
        $sharedStrings = [];
        $sharedStringsXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($sharedStringsXml === false) {
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $stat = $zip->statIndex($i);
                if (preg_match('/^xl\/sharedStrings\.xml$/i', $stat['name'])) {
                    $sharedStringsXml = $zip->getFromIndex($i);
                    break;
                }
            }
        }

        if ($sharedStringsXml !== false) {
            $cleanXml = preg_replace('/xmlns[^=]*="[^"]*"/i', '', $sharedStringsXml);
            $cleanXml = preg_replace('/<(\/)?([a-zA-Z0-9]+):/i', '<$1', $cleanXml);

            $xml = @simplexml_load_string($cleanXml);
            if ($xml !== false && isset($xml->si)) {
                foreach ($xml->si as $si) {
                    if (isset($si->t)) {
                        $sharedStrings[] = (string) $si->t;
                    } elseif (isset($si->r)) {
                        $text = '';
                        foreach ($si->r as $r) {
                            $text .= (string) ($r->t ?? '');
                        }
                        $sharedStrings[] = $text;
                    } else {
                        $sharedStrings[] = '';
                    }
                }
            }
        }

        // 2. Cari worksheet utama (sheet1.xml atau sheet pertama)
        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        if ($sheetXml === false) {
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $stat = $zip->statIndex($i);
                if (preg_match('/^xl\/worksheets\/sheet\d+\.xml$/i', $stat['name'])) {
                    $sheetXml = $zip->getFromIndex($i);
                    break;
                }
            }
        }

        $zip->close();

        if ($sheetXml === false) {
            throw new Exception('Lembar kerja (sheet) tidak ditemukan di dalam file Excel.');
        }

        $cleanSheetXml = preg_replace('/xmlns[^=]*="[^"]*"/i', '', $sheetXml);
        $cleanSheetXml = preg_replace('/<(\/)?([a-zA-Z0-9]+):/i', '<$1', $cleanSheetXml);

        $xml = @simplexml_load_string($cleanSheetXml);
        if ($xml === false || !isset($xml->sheetData)) {
            return [];
        }

        $rows = [];
        foreach ($xml->sheetData->row as $row) {
            $rowData = [];
            $sequentialIndex = 0;

            foreach ($row->c as $cell) {
                $ref = (string) ($cell['r'] ?? '');
                $colLetters = preg_replace('/[^A-Z]/i', '', $ref);

                if (!empty($colLetters)) {
                    $colIndex = self::colLetterToIndex($colLetters);
                } else {
                    $colIndex = $sequentialIndex;
                }
                $sequentialIndex = $colIndex + 1;

                $type = (string) ($cell['t'] ?? '');
                $val = '';

                if ($type === 's') {
                    $idx = (int) $cell->v;
                    $val = $sharedStrings[$idx] ?? '';
                } elseif ($type === 'inlineStr') {
                    if (isset($cell->is->t)) {
                        $val = (string) $cell->is->t;
                    } elseif (isset($cell->is->r)) {
                        $t = '';
                        foreach ($cell->is->r as $r) {
                            $t .= (string) ($r->t ?? '');
                        }
                        $val = $t;
                    }
                } elseif (isset($cell->v)) {
                    $val = (string) $cell->v;
                }

                $rowData[$colIndex] = trim($val);
            }

            if (!empty($rowData)) {
                $maxIndex = max(array_keys($rowData));
                $normalizedRow = [];
                for ($k = 0; $k <= $maxIndex; $k++) {
                    $normalizedRow[$k] = $rowData[$k] ?? '';
                }
                $rows[] = $normalizedRow;
            }
        }

        return $rows;
    }

    /**
     * Parse CSV dengan pendeteksian otomatis delimiter.
     */
    public static function parseCsv(string $filePath): array
    {
        $rows = [];
        $handle = @fopen($filePath, 'r');
        if ($handle === false) {
            return [];
        }

        $firstLine = fgets($handle);
        if ($firstLine === false) {
            fclose($handle);
            return [];
        }
        rewind($handle);

        $delimiter = ',';
        if (substr_count($firstLine, ';') > substr_count($firstLine, ',')) {
            $delimiter = ';';
        } elseif (substr_count($firstLine, "\t") > substr_count($firstLine, ',')) {
            $delimiter = "\t";
        }

        while (($data = fgetcsv($handle, 10000, $delimiter)) !== false) {
            $rows[] = array_map(function ($val) {
                return trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $val));
            }, $data);
        }
        fclose($handle);

        return $rows;
    }

    /**
     * Konversi kode huruf kolom Excel ke index integer (A -> 0, B -> 1).
     */
    private static function colLetterToIndex(string $col): int
    {
        $col = strtoupper($col);
        $len = strlen($col);
        $index = 0;
        for ($i = 0; $i < $len; $i++) {
            $index = $index * 26 + (ord($col[$i]) - ord('A') + 1);
        }
        return $index - 1;
    }

    /**
     * Deteksi nama kolom pada baris pertama untuk generus.
     */
    private static function detectHeaderColumns(array $firstRow): array
    {
        $normalizedHeaders = array_map(function ($val) {
            return strtolower(preg_replace('/[^a-zA-Z0-9]/', '', (string) $val));
        }, $firstRow);

        $colNisn          = null;
        $colNamaLengkap   = null;
        $colNamaPanggilan = null;
        $colJenisKelamin  = null;
        $colTanggalLahir  = null;
        $colEmailWali     = null;
        $colTingkatKelas  = null;
        $colPaketKelas    = null;

        foreach ($normalizedHeaders as $idx => $header) {
            if (in_array($header, ['nisn', 'nis', 'noinduk']) && $colNisn === null) {
                $colNisn = $idx;
            } elseif (in_array($header, ['namalengkap', 'nama', 'name', 'generus']) && $colNamaLengkap === null) {
                $colNamaLengkap = $idx;
            } elseif (in_array($header, ['namapanggilan', 'panggilan', 'nickname']) && $colNamaPanggilan === null) {
                $colNamaPanggilan = $idx;
            } elseif (in_array($header, ['jeniskelamin', 'jk', 'gender', 'kelamin']) && $colJenisKelamin === null) {
                $colJenisKelamin = $idx;
            } elseif (in_array($header, ['tanggallahir', 'tgllahir', 'tgl', 'birthdate', 'dob']) && $colTanggalLahir === null) {
                $colTanggalLahir = $idx;
            } elseif (in_array($header, ['emailwali', 'wali', 'emailortu', 'ortu', 'waliemail']) && $colEmailWali === null) {
                $colEmailWali = $idx;
            } elseif (in_array($header, ['tingkatkelas', 'tingkat', 'jenjang', 'kelas', 'tingkatkelasku']) && $colTingkatKelas === null) {
                $colTingkatKelas = $idx;
            } elseif (in_array($header, ['paketkelas', 'paket', 'rombel', 'kelaspaket']) && $colPaketKelas === null) {
                $colPaketKelas = $idx;
            }
        }

        $hasHeader = ($colNamaLengkap !== null || $colNisn !== null || $colTingkatKelas !== null);

        return [
            'has_header'     => $hasHeader,
            'nisn'           => $colNisn ?? 0,
            'nama_lengkap'   => $colNamaLengkap ?? 1,
            'nama_panggilan' => $colNamaPanggilan ?? 2,
            'jenis_kelamin'  => $colJenisKelamin ?? 3,
            'tanggal_lahir'  => $colTanggalLahir ?? 4,
            'email_wali'     => $colEmailWali ?? 5,
            'tingkat_kelas'  => $colTingkatKelas ?? 6,
            'paket_kelas'    => $colPaketKelas ?? 7,
        ];
    }

    /**
     * Parse tanggal dari format string (YYYY-MM-DD, DD/MM/YYYY) atau serial Excel.
     */
    public static function parseDate(?string $raw): ?string
    {
        $raw = trim((string) $raw);
        if (empty($raw)) {
            return null;
        }

        // Cek jika numeric serial number dari Excel (misal 39026)
        if (is_numeric($raw) && (float) $raw > 1000 && (float) $raw < 70000) {
            try {
                return Carbon::createFromTimestampUTC(((float) $raw - 25569) * 86400)->format('Y-m-d');
            } catch (Exception $e) {
                // Lanjut ke parse string biasa
            }
        }

        // Coba parse string tanggal
        try {
            // Normalisasi strip dan slash
            if (preg_match('/^(\d{1,2})[\/\-\.](\d{1,2})[\/\-\.](\d{4})$/', $raw, $m)) {
                // Format DD-MM-YYYY
                return sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1]);
            }

            return Carbon::parse($raw)->format('Y-m-d');
        } catch (Exception $e) {
            return null;
        }
    }

    /**
     * Mencocokkan nama TingkatKelas dengan toleransi variasi penulisan.
     */
    private static function findTingkatKelas(string $raw, array $normalizedMap, $allTingkat)
    {
        $clean = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $raw));
        if (empty($clean)) {
            return null;
        }

        // 1. Exact match pada key yang dinormalisasi
        if (isset($normalizedMap[$clean])) {
            return $normalizedMap[$clean];
        }

        // 2. Parsial match
        foreach ($normalizedMap as $key => $tk) {
            if (str_contains($key, $clean) || str_contains($clean, $key)) {
                return $tk;
            }
        }

        return null;
    }
}


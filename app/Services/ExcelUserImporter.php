<?php

namespace App\Services;

use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use ZipArchive;

class ExcelUserImporter
{
    /**
     * Parse and import users from XLSX, XLS, or CSV file.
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
     * Parse and import users directly from pasted raw text (TSV/CSV copied from Excel).
     */
    public static function importFromText(string $rawText): array
    {
        $rawText = trim($rawText);
        if (empty($rawText)) {
            throw new Exception('Teks data yang ditempelkan kosong.');
        }

        $lines = preg_split('/\r\n|\r|\n/', $rawText);
        $rows = [];

        // Deteksi delimiter dari baris pertama: tab (\t), koma (,), atau titik koma (;)
        $firstLine = $lines[0] ?? '';
        $delimiter = "\t"; // Default saat copy-paste dari Excel adalah TAB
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
     * Memproses baris-baris data ke database users & alokasi role.
     */
    public static function processRows(array $rows): array
    {
        // Tentukan mapping kolom dari baris header atau fallback
        $headerMap = self::detectHeaderColumns($rows[0]);
        $startIndex = $headerMap['has_header'] ? 1 : 0;

        $createdCount = 0;
        $updatedCount = 0;
        $skippedCount = 0;
        $errors       = [];

        $totalDataRows = count($rows) - $startIndex;

        for ($i = $startIndex; $i < count($rows); $i++) {
            $rowNum = $i + 1;
            $row = $rows[$i];

            // Cek jika seluruh sel baris kosong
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

            $nama          = trim($row[$headerMap['nama']] ?? '');
            $namaPanggilan = trim($row[$headerMap['nama_panggilan']] ?? '');
            $email         = strtolower(trim($row[$headerMap['email']] ?? ''));
            $password      = trim((string) ($row[$headerMap['password']] ?? ''));
            $jkRaw         = strtoupper(trim($row[$headerMap['jenis_kelamin']] ?? 'L'));
            $rolesRaw      = trim($row[$headerMap['roles']] ?? '');

            // Validasi nama & email
            if (empty($nama)) {
                $errors[] = "Baris {$rowNum}: Kolom nama wajib diisi. Baris dilewati.";
                $skippedCount++;
                continue;
            }

            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Baris {$rowNum} ({$nama}): Format email '{$email}' tidak valid. Baris dilewati.";
                $skippedCount++;
                continue;
            }

            // Normalisasi jenis kelamin
            $jenisKelamin = 'L';
            if (str_starts_with($jkRaw, 'P') || str_starts_with($jkRaw, 'W')) {
                $jenisKelamin = 'P';
            }

            // Normalisasi peran / roles
            $validRoles = self::parseRoles($rolesRaw);

            try {
                $user = User::where('email', $email)->first();
                $isNew = false;

                if (!$user) {
                    $isNew = true;
                    $user = new User();
                    $user->email = $email;
                    $user->password = Hash::make(!empty($password) ? $password : '12345');
                } else {
                    if (!empty($password)) {
                        $user->password = Hash::make($password);
                    }
                }

                $user->nama = $nama;
                $user->nama_panggilan = !empty($namaPanggilan) ? $namaPanggilan : null;
                $user->jenis_kelamin = $jenisKelamin;
                $user->save();

                // Jangan cabut role admin dari user yang sedang login saat ini
                if (auth()->check() && $user->id === auth()->id() && !in_array('admin', $validRoles)) {
                    $validRoles[] = 'admin';
                }

                // Sinkronkan roles
                if (!empty($validRoles)) {
                    foreach ($validRoles as $roleName) {
                        Role::firstOrCreate(['name' => $roleName]);
                    }
                    $user->syncRoles($validRoles);
                }

                if ($isNew) {
                    $createdCount++;
                } else {
                    $updatedCount++;
                }
            } catch (Exception $e) {
                $errors[] = "Baris {$rowNum} ({$email}): " . $e->getMessage();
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
                // Fallback coba baca sebagai teks CSV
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
            throw new Exception('Ekstensi PHP ZipArchive tidak aktif pada server. Silakan simpan dan upload dalam format CSV atau gunakan opsi tempel teks dari Excel.');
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
            // Bersihkan namespace agar SimpleXML mudah membaca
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

        // Bersihkan namespace dari worksheet xml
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
     * Parse CSV dengan pendeteksian otomatis delimiter (koma, titik koma, atau tab).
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
     * Konversi kode huruf kolom Excel ke index integer (A -> 0, B -> 1, Z -> 25, AA -> 26).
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
     * Deteksi nama kolom pada baris pertama.
     */
    private static function detectHeaderColumns(array $firstRow): array
    {
        $normalizedHeaders = array_map(function ($val) {
            return strtolower(preg_replace('/[^a-zA-Z0-9]/', '', (string) $val));
        }, $firstRow);

        $colNama          = null;
        $colNamaPanggilan = null;
        $colEmail         = null;
        $colPassword      = null;
        $colJenisKelamin  = null;
        $colRoles         = null;

        foreach ($normalizedHeaders as $idx => $header) {
            if (in_array($header, ['nama', 'namalengkap', 'name', 'fullname']) && $colNama === null) {
                $colNama = $idx;
            } elseif (in_array($header, ['namapanggilan', 'panggilan', 'nickname']) && $colNamaPanggilan === null) {
                $colNamaPanggilan = $idx;
            } elseif (in_array($header, ['email', 'surel', 'mail']) && $colEmail === null) {
                $colEmail = $idx;
            } elseif (in_array($header, ['password', 'pass', 'katasandi', 'sandi']) && $colPassword === null) {
                $colPassword = $idx;
            } elseif (in_array($header, ['jeniskelamin', 'jk', 'gender', 'kelamin']) && $colJenisKelamin === null) {
                $colJenisKelamin = $idx;
            } elseif (in_array($header, ['roles', 'role', 'peran', 'jabatan']) && $colRoles === null) {
                $colRoles = $idx;
            }
        }

        $hasHeader = ($colNama !== null || $colEmail !== null);

        return [
            'has_header'     => $hasHeader,
            'nama'           => $colNama ?? 0,
            'nama_panggilan' => $colNamaPanggilan ?? 1,
            'email'          => $colEmail ?? 2,
            'password'       => $colPassword ?? 3,
            'jenis_kelamin'  => $colJenisKelamin ?? 4,
            'roles'          => $colRoles ?? 5,
        ];
    }

    /**
     * Parsing roles string ke array nama role standar ('admin', 'guru', 'pengurus', 'wali').
     */
    public static function parseRoles(string $rolesRaw): array
    {
        if (empty($rolesRaw)) {
            return ['wali']; // Default
        }

        $parts = preg_split('/[,;\/|]+/', $rolesRaw);
        $roles = [];

        foreach ($parts as $part) {
            $clean = strtolower(trim($part));
            $cleanNoSpace = preg_replace('/[^a-z]/', '', $clean);

            if (in_array($cleanNoSpace, ['admin', 'administrator', 'operator'])) {
                $roles[] = 'admin';
            } elseif (in_array($cleanNoSpace, ['guru', 'ustadz', 'ustadzah', 'pengajar'])) {
                $roles[] = 'guru';
            } elseif (in_array($cleanNoSpace, ['pengurus', 'staff', 'manajemen'])) {
                $roles[] = 'pengurus';
            } elseif (in_array($cleanNoSpace, ['wali', 'walisantri', 'waligenerus', 'orangtua', 'ortu'])) {
                $roles[] = 'wali';
            }
        }

        $roles = array_unique($roles);

        return !empty($roles) ? array_values($roles) : ['wali'];
    }
}

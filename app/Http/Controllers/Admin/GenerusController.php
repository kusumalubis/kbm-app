<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Generus;
use App\Models\KehadiranDetail;
use App\Models\TingkatKelas;
use App\Models\User;
use App\Services\ExcelGenerusImporter;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GenerusController extends Controller
{
    /**
     * Tampilkan daftar seluruh generus dengan filter & pencarian.
     */
    public function index(Request $request)
    {
        $tingkatKelasList = TingkatKelas::orderBy('urutan')->get();

        $query = Generus::with(['tingkatKelas', 'orangTua']);

        // Filter Pencarian Nama / NISN / Nama Panggilan (Case-Insensitive)
        if ($request->filled('cari')) {
            $cari = trim($request->cari);
            $cariLower = '%' . mb_strtolower($cari, 'UTF-8') . '%';
            $query->where(function ($q) use ($cariLower) {
                $q->whereRaw('LOWER(nama_lengkap) LIKE ?', [$cariLower])
                  ->orWhereRaw('LOWER(COALESCE(nama_panggilan, \'\')) LIKE ?', [$cariLower])
                  ->orWhereRaw('LOWER(COALESCE(nisn, \'\')) LIKE ?', [$cariLower]);
            });
        }

        // Filter Tingkat Kelas
        if ($request->filled('tingkat_kelas_id')) {
            $query->where('tingkat_kelas_id', $request->tingkat_kelas_id);
        }

        // Filter Jenis Kelamin
        if ($request->filled('jenis_kelamin')) {
            $query->where('jenis_kelamin', $request->jenis_kelamin);
        }

        // Filter Status Aktif
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active == '1');
        }

        // Statistik sederhana untuk widget header
        $totalGenerus = Generus::count();
        $totalPutra   = Generus::where('jenis_kelamin', 'L')->count();
        $totalPutri   = Generus::where('jenis_kelamin', 'P')->count();
        $totalAktif   = Generus::where('is_active', true)->count();

        $generusList = $query->orderBy('nama_lengkap')->paginate(15)->withQueryString();

        return view('admin.generus.index', compact(
            'generusList',
            'tingkatKelasList',
            'totalGenerus',
            'totalPutra',
            'totalPutri',
            'totalAktif'
        ));
    }

    /**
     * Form tambah generus baru.
     */
    public function create()
    {
        $tingkatKelasList = TingkatKelas::orderBy('urutan')->get();
        $waliList = User::whereHas('roles', function ($q) {
            $q->where('name', 'wali');
        })->orderBy('nama')->get();

        return view('admin.generus.create', compact('tingkatKelasList', 'waliList'));
    }

    /**
     * Simpan data generus baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap'          => 'required|string|max:255',
            'nama_panggilan'        => 'nullable|string|max:100',
            'nisn'                  => 'nullable|string|max:50|unique:generus,nisn',
            'jenis_kelamin'         => 'required|in:L,P',
            'tanggal_lahir'         => 'nullable|date|before_or_equal:today',
            'tingkat_kelas_id'      => 'required|exists:tingkat_kelas,id',
            'tingkat_kelas_awal_id' => 'nullable|exists:tingkat_kelas,id',
            'wali_id'               => 'nullable|exists:users,id',
            'is_active'             => 'nullable|boolean',
        ], [
            'nama_lengkap.required'         => 'Nama lengkap generus wajib diisi.',
            'nama_panggilan.max'            => 'Nama panggilan maksimal 100 karakter.',
            'nisn.unique'                   => 'NISN ini sudah terdaftar untuk generus lain.',
            'jenis_kelamin.required'        => 'Jenis kelamin wajib dipilih.',
            'tanggal_lahir.date'            => 'Format tanggal lahir tidak valid.',
            'tanggal_lahir.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
            'tingkat_kelas_id.required'     => 'Jenjang tingkat kelas wajib dipilih.',
        ]);

        $validated['nama_lengkap'] = trim($validated['nama_lengkap']);
        $validated['nama_panggilan'] = !empty($validated['nama_panggilan']) ? trim($validated['nama_panggilan']) : null;
        $validated['tanggal_lahir'] = $validated['tanggal_lahir'] ?? null;
        $validated['is_active'] = $request->boolean('is_active', true);
        if (empty($validated['tingkat_kelas_awal_id'])) {
            $validated['tingkat_kelas_awal_id'] = $validated['tingkat_kelas_id'];
        }

        $generus = Generus::create($validated);

        return redirect()->route('admin.generus.index')
            ->with('success', "Data generus {$generus->nama_lengkap} berhasil ditambahkan!");
    }

    /**
     * Tampilkan detail informasi generus.
     */
    public function show(Generus $generus)
    {
        $generus->load(['tingkatKelas.materi', 'tingkatKelasAwal', 'orangTua', 'paketKelas.guru', 'progres.verifikator']);

        // Ambil daftar jenjang yang pernah dan sedang ditempuh generus saja
        $daftarTingkat = $generus->getRiwayatTingkatKelas();
        $daftarTingkatIds = $daftarTingkat->pluck('id')->toArray();

        $materiTingkatId = (int) request('tingkat_kelas_id', $generus->tingkat_kelas_id);
        if (!in_array($materiTingkatId, $daftarTingkatIds)) {
            $materiTingkatId = $generus->tingkat_kelas_id;
        }

        $tingkatKelasDipilih = TingkatKelas::with('materi')->find($materiTingkatId) ?? $generus->tingkatKelas;
        $materiList = $tingkatKelasDipilih ? $tingkatKelasDipilih->materi : collect();

        $materiIds = $materiList->pluck('id');
        $totalMateri = $materiList->count();
        $lulusCount  = $generus->progres->whereIn('materi_id', $materiIds)->where('is_lulus', true)->count();
        $persentase  = $totalMateri > 0 ? round(($lulusCount / $totalMateri) * 100) : 0;

        // Daftar seluruh tingkat kelas untuk dropdown promosi naik jenjang
        $tingkatKelasList = TingkatKelas::orderBy('urutan')->get();

        // Ringkasan kelulusan per jenjang yang valid untuk riwayat semester generus
        $riwayatJenjang = $daftarTingkat->map(function ($tk) use ($generus) {
            $mIds = $tk->materi()->pluck('id');
            $total = $tk->materi_count;
            $lulus = $generus->progres->whereIn('materi_id', $mIds)->where('is_lulus', true)->count();
            $persen = $total > 0 ? round(($lulus / $total) * 100) : 0;

            return (object) [
                'id'       => $tk->id,
                'nama'     => $tk->nama,
                'kategori' => $tk->kategori,
                'total'    => $total,
                'lulus'    => $lulus,
                'persen'   => $persen,
                'is_aktif' => $tk->id == $generus->tingkat_kelas_id,
            ];
        });

        return view('admin.generus.show', compact(
            'generus',
            'tingkatKelasDipilih',
            'totalMateri',
            'lulusCount',
            'persentase',
            'tingkatKelasList',
            'riwayatJenjang'
        ));
    }

    /**
     * Form ubah data generus.
     */
    public function edit(Generus $generus)
    {
        $tingkatKelasList = TingkatKelas::orderBy('urutan')->get();
        $waliList = User::whereHas('roles', function ($q) {
            $q->where('name', 'wali');
        })->orderBy('nama')->get();

        return view('admin.generus.edit', compact('generus', 'tingkatKelasList', 'waliList'));
    }

    /**
     * Perbarui data generus di database.
     */
    public function update(Request $request, Generus $generus)
    {
        $validated = $request->validate([
            'nama_lengkap'          => 'required|string|max:255',
            'nama_panggilan'        => 'nullable|string|max:100',
            'nisn'                  => 'nullable|string|max:50|unique:generus,nisn,' . $generus->id,
            'jenis_kelamin'         => 'required|in:L,P',
            'tanggal_lahir'         => 'nullable|date|before_or_equal:today',
            'tingkat_kelas_id'      => 'required|exists:tingkat_kelas,id',
            'tingkat_kelas_awal_id' => 'nullable|exists:tingkat_kelas,id',
            'wali_id'               => 'nullable|exists:users,id',
            'is_active'             => 'nullable|boolean',
        ], [
            'nama_lengkap.required'         => 'Nama lengkap generus wajib diisi.',
            'nama_panggilan.max'            => 'Nama panggilan maksimal 100 karakter.',
            'nisn.unique'                   => 'NISN ini sudah terdaftar untuk generus lain.',
            'jenis_kelamin.required'        => 'Jenis kelamin wajib dipilih.',
            'tanggal_lahir.date'            => 'Format tanggal lahir tidak valid.',
            'tanggal_lahir.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
            'tingkat_kelas_id.required'     => 'Jenjang tingkat kelas wajib dipilih.',
        ]);

        $validated['nama_lengkap'] = trim($validated['nama_lengkap']);
        $validated['nama_panggilan'] = !empty($validated['nama_panggilan']) ? trim($validated['nama_panggilan']) : null;
        $validated['tanggal_lahir'] = $validated['tanggal_lahir'] ?? null;
        $validated['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : false;
        if (empty($validated['tingkat_kelas_awal_id'])) {
            $validated['tingkat_kelas_awal_id'] = $generus->tingkat_kelas_awal_id ?? $validated['tingkat_kelas_id'];
        }

        $generus->update($validated);

        return redirect()->route('admin.generus.index')
            ->with('success', "Data generus {$generus->nama_lengkap} berhasil diperbarui!");
    }

    /**
     * Hapus data generus secara aman beserta relasinya.
     */
    public function destroy(Generus $generus)
    {
        $nama = $generus->nama_lengkap;

        DB::transaction(function () use ($generus) {
            $generus->paketKelas()->detach();
            $generus->progres()->delete();
            KehadiranDetail::where('generus_id', $generus->id)->delete();
            $generus->delete();
        });

        return redirect()->route('admin.generus.index')
            ->with('success', "Data generus {$nama} berhasil dihapus!");
    }

    /**
     * Naikkan/ubah tingkat kelas generus.
     */
    public function naikTingkat(Request $request, Generus $generus)
    {
        $validated = $request->validate([
            'tingkat_kelas_id' => 'required|exists:tingkat_kelas,id',
        ]);

        $generus->update(['tingkat_kelas_id' => $validated['tingkat_kelas_id']]);

        $kelasBaru = TingkatKelas::find($validated['tingkat_kelas_id']);

        return back()->with('success', "Jenjang materi untuk {$generus->nama_lengkap} berhasil diubah ke {$kelasBaru->nama}!");
    }

    /**
     * Import data generus dari file Excel / CSV atau tempel teks dari Excel.
     */
    public function import(Request $request)
    {
        // 1. Opsi A: Jika user mengimpor via Salin-Tempel (Copy & Paste) dari tabel Excel
        if ($request->filled('raw_data')) {
            try {
                $result = ExcelGenerusImporter::importFromText($request->raw_data);
                return self::handleImportResult($result);
            } catch (Exception $e) {
                return redirect()->route('admin.generus.index')
                    ->with('error', 'Gagal memproses data teks Excel: ' . $e->getMessage());
            }
        }

        // 2. Opsi B: Jika user mengupload berkas fisik (.xlsx, .xls, .csv)
        if (empty($_FILES) && empty($_POST) && $request->header('Content-Length') > 0) {
            $maxPost = ini_get('post_max_size');
            return redirect()->route('admin.generus.index')
                ->with('error', "Ukuran file melebihi batas konfigurasi server (post_max_size: {$maxPost}). Anda dapat menggunakan opsi 'Tempel Teks dari Excel' sebagai alternatif.");
        }

        if (!$request->hasFile('file_excel')) {
            if (isset($_FILES['file_excel']['error']) && $_FILES['file_excel']['error'] !== UPLOAD_ERR_OK) {
                return redirect()->route('admin.generus.index')
                    ->with('error', self::getUploadErrorMessage($_FILES['file_excel']['error']));
            }

            return redirect()->route('admin.generus.index')
                ->with('error', 'Silakan pilih berkas Excel / CSV yang akan diimpor, atau gunakan opsi tempel teks.');
        }

        $file = $request->file('file_excel');

        if (!$file->isValid()) {
            return redirect()->route('admin.generus.index')
                ->with('error', self::getUploadErrorMessage($file->getError()));
        }

        $ext = strtolower($file->getClientOriginalExtension());
        if (!in_array($ext, ['xlsx', 'xls', 'csv', 'txt'])) {
            return redirect()->route('admin.generus.index')
                ->with('error', "Format file '.{$ext}' tidak didukung. Mohon gunakan file .xlsx, .xls, atau .csv.");
        }

        try {
            $result = ExcelGenerusImporter::import(
                $file->getRealPath(),
                $ext
            );

            return self::handleImportResult($result);
        } catch (Exception $e) {
            return redirect()->route('admin.generus.index')
                ->with('error', 'Gagal memproses file Excel generus: ' . $e->getMessage());
        }
    }

    /**
     * Memformat respon hasil import untuk user.
     */
    private static function handleImportResult(array $result)
    {
        $msg = "Proses import generus selesai. Berhasil menambahkan {$result['created_count']} generus baru dan memperbarui {$result['updated_count']} generus.";
        if ($result['skipped_count'] > 0) {
            $msg .= " ({$result['skipped_count']} baris dilewati karena format tidak lengkap/tidak valid).";
        }

        if (!empty($result['errors'])) {
            return redirect()->route('admin.generus.index')
                ->with('success', $msg)
                ->with('import_errors', $result['errors']);
        }

        return redirect()->route('admin.generus.index')->with('success', $msg);
    }

    /**
     * Penjelasan human-friendly untuk kode error upload PHP.
     */
    private static function getUploadErrorMessage(int $errorCode): string
    {
        $maxUpload = ini_get('upload_max_filesize') ?: '2M';
        $tmpDir = ini_get('upload_tmp_dir') ?: sys_get_temp_dir();

        return match ($errorCode) {
            UPLOAD_ERR_INI_SIZE   => "Ukuran berkas melebihi batas upload_max_filesize di php.ini ({$maxUpload}). Anda dapat menggunakan opsi 'Tempel Teks dari Excel' sebagai alternatif tanpa upload file.",
            UPLOAD_ERR_FORM_SIZE  => "Ukuran berkas melebihi batas form HTML.",
            UPLOAD_ERR_PARTIAL    => "File hanya terunggah sebagian. Silakan coba unggah kembali atau gunakan tab 'Tempel Teks dari Excel'.",
            UPLOAD_ERR_NO_FILE    => "Tidak ada berkas yang dipilih untuk diunggah.",
            UPLOAD_ERR_NO_TMP_DIR => "Direktori penyimpanan sementara PHP ({$tmpDir}) tidak ditemukan pada server. Anda dapat langsung menggunakan tab 'Tempel Teks dari Excel' tanpa perlu mengupload file.",
            UPLOAD_ERR_CANT_WRITE => "PHP gagal menulis file ke folder temporary ({$tmpDir}). Silakan gunakan opsi tab 'Tempel Teks dari Excel'.",
            UPLOAD_ERR_EXTENSION  => "Upload file dihentikan oleh modul PHP server.",
            default               => "Upload gagal (Kode error PHP: {$errorCode}). Silakan gunakan opsi tab 'Tempel Teks dari Excel' sebagai solusi instan.",
        };
    }

    /**
     * Download template format Excel / CSV untuk import data generus.
     */
    public function downloadTemplate()
    {
        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="template_import_generus.csv"',
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputs($out, "\xEF\xBB\xBF");

            // Header kolom
            fputcsv($out, ['nisn', 'nama_lengkap', 'nama_panggilan', 'jenis_kelamin', 'tanggal_lahir', 'email_wali', 'tingkat_kelas', 'paket_kelas']);

            // Contoh data persis sesuai contoh pengguna
            fputcsv($out, ['G001', 'Abdul Rahman', 'Rahman', 'L', '2006-11-05', 'yusuf@sarsel.id', 'Muda-mudi', '']);
            fputcsv($out, ['G002', 'Adhitama Alfirdaus', 'Tama', 'P', '2016-09-15', 'ichsan@sarsel.id', 'Kelas 4 Semester 1', '']);
            fputcsv($out, ['G003', 'Adira', 'Adira', 'L', '', 'sarono@sarsel.id', 'Kelas 4 Semester 1', '']);
            fputcsv($out, ['G004', 'Ahmad Nasrulloh', 'Nasrul', 'L', '2013-07-07', 'tarno@sarsel.id', 'Pra Remaja (Tingkat SMP)', '']);
            fputcsv($out, ['G005', 'Aidan Majeed Sasongko', 'Aidan', 'L', '2021-08-26', 'rio@sarsel.id', 'PAUD Semester 2', '']);
            fputcsv($out, ['G006', 'Aisyah Oktaviani', 'Aisyah', 'L', '2019-10-11', 'jajang@sarsel.id', 'Kelas 1 Semester 1', '']);
            fputcsv($out, ['G007', 'Aji Akbar Al Mubarok', 'Aji', 'L', '2005-01-22', 'tarno@sarsel.id', 'Muda-mudi', '']);
            fputcsv($out, ['G008', 'Aliya Pramelia', 'Aliya', 'P', '2006-11-09', 'mailani@sarsel.id', 'Muda-mudi', '']);
            fputcsv($out, ['G009', 'Althaf Riyan Syafiqi', 'Althaf', 'L', '2020-09-16', 'royan@sarsel.id', 'PAUD Semester 2', '']);
            fputcsv($out, ['G010', 'Amar Fayyadh Sasongko', 'Amar', 'L', '2019-08-11', 'rio@sarsel.id', 'Kelas 1 Semester 1', '']);
            fputcsv($out, ['G011', 'Ananda Azka Ardianto', 'Azka', 'L', '2023-07-19', 'andi@sarsel.id', 'PAUD Semester 1', '']);
            fputcsv($out, ['G012', 'Anindya Adzkiya Ufaira', 'Adzkiya', 'P', '2020-11-21', 'andi@sarsel.id', 'PAUD Semester 2', '']);
            fputcsv($out, ['G013', 'Annisa', 'Nisa', 'P', '', 'mailani@sarsel.id', 'Muda-mudi', '']);

            fclose($out);
        }, 'template_import_generus.csv', $headers);
    }
}


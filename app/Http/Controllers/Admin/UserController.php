<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ExcelUserImporter;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    /**
     * Tampilkan daftar user beserta statistik dan filter pencarian.
     */
    public function index(Request $request)
    {
        $query = User::with('roles')->withCount(['anak', 'paketKelasDiampu']);

        // Filter Pencarian (Nama, Nama Panggilan, Email) - Case Insensitive
        if ($request->filled('cari')) {
            $cari = trim($request->cari);
            $cariLower = '%' . mb_strtolower($cari, 'UTF-8') . '%';
            $query->where(function ($q) use ($cariLower) {
                $q->whereRaw('LOWER(nama) LIKE ?', [$cariLower])
                  ->orWhereRaw('LOWER(COALESCE(nama_panggilan, \'\')) LIKE ?', [$cariLower])
                  ->orWhereRaw('LOWER(COALESCE(email, \'\')) LIKE ?', [$cariLower]);
            });
        }

        // Filter Role
        if ($request->filled('role')) {
            $roleFilter = trim($request->role);
            $query->whereHas('roles', function ($q) use ($roleFilter) {
                $q->where('name', $roleFilter);
            });
        }

        // Filter Jenis Kelamin
        if ($request->filled('jenis_kelamin')) {
            $query->where('jenis_kelamin', $request->jenis_kelamin);
        }

        // Statistik Pengguna
        $totalUsers    = User::count();
        $totalAdmin    = User::role('admin')->count();
        $totalGuru     = User::role('guru')->count();
        $totalWali     = User::role('wali')->count();
        $totalPengurus = User::role('pengurus')->count();

        $allRoles = Role::orderBy('name')->get();

        $userList = $query->orderBy('nama', 'asc')->paginate(15)->withQueryString();

        return view('admin.users.index', compact(
            'userList',
            'totalUsers',
            'totalAdmin',
            'totalGuru',
            'totalWali',
            'totalPengurus',
            'allRoles'
        ));
    }

    /**
     * Simpan user baru dan tetapkan role.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'           => 'required|string|max:255',
            'nama_panggilan' => 'nullable|string|max:100',
            'username'       => ['nullable', 'string', 'max:50', 'regex:/^[a-zA-Z0-9._-]+$/', 'unique:users,username'],
            'email'          => 'required|email|max:255|unique:users,email',
            'password'       => 'required|string|min:5',
            'jenis_kelamin'  => 'required|in:L,P',
            'roles'          => 'required|array|min:1',
            'roles.*'        => 'exists:roles,name',
        ], [
            'nama.required'     => 'Nama lengkap wajib diisi.',
            'username.regex'    => 'Username hanya boleh berisi huruf, angka, titik (.), garis bawah (_), atau tanda hubung (-).',
            'username.unique'   => 'Username ini sudah digunakan oleh pengguna lain.',
            'email.required'    => 'Alamat email wajib diisi.',
            'email.unique'      => 'Alamat email ini sudah terdaftar oleh pengguna lain.',
            'password.required' => 'Password wajib diisi minimal 5 karakter.',
            'password.min'      => 'Password minimal 5 karakter.',
            'roles.required'    => 'Pilih minimal satu peran (role) untuk pengguna ini.',
        ]);

        $user = User::create([
            'nama'           => trim($validated['nama']),
            'nama_panggilan' => !empty($validated['nama_panggilan']) ? trim($validated['nama_panggilan']) : null,
            'username'       => !empty($validated['username']) ? strtolower(trim($validated['username'])) : null,
            'email'          => strtolower(trim($validated['email'])),
            'password'       => Hash::make($validated['password']),
            'jenis_kelamin'  => $validated['jenis_kelamin'],
        ]);

        // Tetapkan roles
        $user->syncRoles($validated['roles']);

        return redirect()->route('admin.users.index')->with('success', "Pengguna baru '{$user->nama}' berhasil ditambahkan dengan peran: " . implode(', ', $validated['roles']) . '.');
    }

    /**
     * Perbarui data user dan sesuaikan alokasi role.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'nama'           => 'required|string|max:255',
            'nama_panggilan' => 'nullable|string|max:100',
            'username'       => ['nullable', 'string', 'max:50', 'regex:/^[a-zA-Z0-9._-]+$/', 'unique:users,username,' . $user->id],
            'email'          => 'required|email|max:255|unique:users,email,' . $user->id,
            'password'       => 'nullable|string|min:5',
            'jenis_kelamin'  => 'required|in:L,P',
            'roles'          => 'required|array|min:1',
            'roles.*'        => 'exists:roles,name',
        ], [
            'nama.required'   => 'Nama lengkap wajib diisi.',
            'username.regex'  => 'Username hanya boleh berisi huruf, angka, titik (.), garis bawah (_), atau tanda hubung (-).',
            'username.unique' => 'Username ini sudah digunakan oleh akun lain.',
            'email.required'  => 'Alamat email wajib diisi.',
            'email.unique'    => 'Alamat email ini sudah digunakan oleh akun lain.',
            'password.min'    => 'Password minimal 5 karakter.',
            'roles.required'  => 'Pilih minimal satu peran (role) untuk pengguna ini.',
        ]);

        $user->nama           = trim($validated['nama']);
        $user->nama_panggilan = !empty($validated['nama_panggilan']) ? trim($validated['nama_panggilan']) : null;
        $user->username       = !empty($validated['username']) ? strtolower(trim($validated['username'])) : null;
        $user->email          = strtolower(trim($validated['email']));
        $user->jenis_kelamin  = $validated['jenis_kelamin'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        $selectedRoles = $validated['roles'];

        // Proteksi: Jika user mengedit akunnya sendiri yang sedang login, pastikan role admin tidak terhapus
        if ($user->id === auth()->id() && !in_array('admin', $selectedRoles)) {
            $selectedRoles[] = 'admin';
        }

        $user->syncRoles($selectedRoles);

        return redirect()->route('admin.users.index')->with('success', "Data pengguna '{$user->nama}' dan perannya berhasil diperbarui.");
    }

    /**
     * Hapus akun user tertentu dengan pengecekan integritas relasi.
     */
    public function destroy(User $user)
    {
        // 1. Tidak boleh menghapus diri sendiri
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')->with('error', 'Anda tidak dapat menghapus akun Administrator yang sedang Anda gunakan saat ini.');
        }

        // 2. Cek apakah masih terdaftar sebagai wali dari generus aktif
        $jumlahAnak = $user->anak()->count();
        if ($jumlahAnak > 0) {
            return redirect()->route('admin.users.index')->with('error', "Pengguna '{$user->nama}' tidak dapat dihapus karena masih terdaftar sebagai wali dari {$jumlahAnak} generus. Silakan alihkan data orang tua/wali pada generus terkait terlebih dahulu.");
        }

        // 3. Lepas penugasan sebagai guru di paket kelas jika ada
        if ($user->paketKelasDiampu()->count() > 0) {
            $user->paketKelasDiampu()->update(['guru_id' => null]);
        }

        $nama = $user->nama;
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', "Pengguna '{$nama}' berhasil dihapus dari sistem.");
    }

    /**
     * Import data user & role dari berkas Excel (.xlsx, .xls) atau CSV, atau via tempel teks Excel.
     */
    public function import(Request $request)
    {
        // 1. Opsi A: Jika user mengimpor via Salin-Tempel (Copy & Paste) dari tabel Excel
        if ($request->filled('raw_data')) {
            try {
                $result = ExcelUserImporter::importFromText($request->raw_data);
                return self::handleImportResult($result);
            } catch (Exception $e) {
                return redirect()->route('admin.users.index')
                    ->with('error', 'Gagal memproses data teks Excel: ' . $e->getMessage());
            }
        }

        // 2. Opsi B: Jika user mengupload berkas fisik (.xlsx, .xls, .csv)
        // Periksa apakah request melebihi post_max_size PHP
        if (empty($_FILES) && empty($_POST) && $request->header('Content-Length') > 0) {
            $maxPost = ini_get('post_max_size');
            return redirect()->route('admin.users.index')
                ->with('error', "Ukuran file melebihi batas konfigurasi server (post_max_size: {$maxPost}). Anda dapat menggunakan opsi 'Tempel Teks' dari Excel sebagai alternatif.");
        }

        // Cek keberadaan file di $_FILES
        if (!$request->hasFile('file_excel')) {
            if (isset($_FILES['file_excel']['error']) && $_FILES['file_excel']['error'] !== UPLOAD_ERR_OK) {
                return redirect()->route('admin.users.index')
                    ->with('error', self::getUploadErrorMessage($_FILES['file_excel']['error']));
            }

            return redirect()->route('admin.users.index')
                ->with('error', 'Silakan pilih berkas Excel / CSV yang akan diimpor, atau gunakan opsi tempel teks.');
        }

        $file = $request->file('file_excel');

        // Periksa status validitas file upload PHP
        if (!$file->isValid()) {
            return redirect()->route('admin.users.index')
                ->with('error', self::getUploadErrorMessage($file->getError()));
        }

        // Validasi ekstensi file secara langsung
        $ext = strtolower($file->getClientOriginalExtension());
        if (!in_array($ext, ['xlsx', 'xls', 'csv', 'txt'])) {
            return redirect()->route('admin.users.index')
                ->with('error', "Format file '.{$ext}' tidak didukung. Mohon gunakan file berekstensi .xlsx, .xls, atau .csv.");
        }

        // Jalankan import berkas
        try {
            $result = ExcelUserImporter::import(
                $file->getRealPath(),
                $ext
            );

            return self::handleImportResult($result);
        } catch (Exception $e) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Gagal memproses file Excel: ' . $e->getMessage());
        }
    }

    /**
     * Memformat respon hasil import untuk user.
     */
    private static function handleImportResult(array $result)
    {
        $msg = "Proses import selesai. Berhasil menambahkan {$result['created_count']} pengguna baru dan memperbarui {$result['updated_count']} pengguna.";
        if ($result['skipped_count'] > 0) {
            $msg .= " ({$result['skipped_count']} baris dilewati karena format tidak lengkap/tidak valid).";
        }

        if (!empty($result['errors'])) {
            return redirect()->route('admin.users.index')
                ->with('success', $msg)
                ->with('import_errors', $result['errors']);
        }

        return redirect()->route('admin.users.index')->with('success', $msg);
    }

    /**
     * Penjelasan human-friendly untuk kode error upload PHP.
     */
    private static function getUploadErrorMessage(int $errorCode): string
    {
        $maxUpload = ini_get('upload_max_filesize') ?: '2M';
        $tmpDir = ini_get('upload_tmp_dir') ?: sys_get_temp_dir();

        return match ($errorCode) {
            UPLOAD_ERR_INI_SIZE   => "Ukuran berkas melebihi batas upload_max_filesize di php.ini ({$maxUpload}). Anda dapat menggunakan opsi 'Tempel Teks' dari Excel sebagai alternatif tanpa upload file.",
            UPLOAD_ERR_FORM_SIZE  => "Ukuran berkas melebihi batas form HTML.",
            UPLOAD_ERR_PARTIAL    => "File hanya terunggah sebagian. Silakan coba unggah kembali atau gunakan tab 'Tempel Teks dari Excel'.",
            UPLOAD_ERR_NO_FILE    => "Tidak ada berkas yang dipilih untuk diunggah.",
            UPLOAD_ERR_NO_TMP_DIR => "Direktori penyimpanan sementara PHP ({$tmpDir}) tidak ditemukan pada server. Anda dapat langsung menggunakan tab 'Tempel Teks dari Excel' tanpa perlu mengupload file.",
            UPLOAD_ERR_CANT_WRITE => "PHP gagal menulis file ke folder temporary ({$tmpDir}). Silakan periksa izin folder sementara disk server atau gunakan opsi tab 'Tempel Teks dari Excel'.",
            UPLOAD_ERR_EXTENSION  => "Upload file dihentikan oleh modul PHP server.",
            default               => "Upload gagal (Kode error PHP: {$errorCode}). Silakan gunakan opsi tab 'Tempel Teks dari Excel' sebagai solusi instan.",
        };
    }

    /**
     * Download template format Excel / CSV untuk import data users.
     */
    public function downloadTemplate()
    {
        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="template_import_users.csv"',
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            // Tulis Byte Order Mark (BOM) UTF-8 agar Microsoft Excel langsung membaca teks & karakter dengan tepat
            fputs($out, "\xEF\xBB\xBF");

            // Header kolom persis sesuai format
            fputcsv($out, ['nama', 'nama_panggilan', 'email', 'password', 'jenis_kelamin', 'roles']);

            // Contoh data persis sesuai contoh pengguna
            fputcsv($out, ['Dicky Iqbal Lubis', 'Dicky', 'dicky@sarsel.id', '12345', 'L', 'wali, pengurus, guru']);
            fputcsv($out, ['Saeful', 'Saeful', 'saeful@sarsel.id', '12345', 'L', 'wali, pengurus']);
            fputcsv($out, ['M Fauzi', 'Fauzi', 'fauzi@sarsel.id', '12345', 'L', 'wali, pengurus']);
            fputcsv($out, ['Sunarto', 'Narto', 'narto@sarsel.id', '12345', 'L', 'wali, pengurus']);
            fputcsv($out, ['Aan Hernawan', 'Aan', 'aan@sarsel.id', '12345', 'L', 'wali']);
            fputcsv($out, ['Abdul Rohim', 'Rohim', 'rohim@sarsel.id', '12345', 'L', 'wali']);
            fputcsv($out, ['Abdullah Muchsin', 'Muchsin', 'muchsin@sarsel.id', '12345', 'L', 'wali']);
            fputcsv($out, ['Achmad Rasman', 'Rasman', 'rasman@sarsel.id', '12345', 'L', 'wali']);
            fputcsv($out, ['Diana', 'Diana', 'diana@sarsel.id', '12345', 'P', 'guru']);

            fclose($out);
        }, 'template_import_users.csv', $headers);
    }
}


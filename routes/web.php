<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Guru\PresensiController;
use App\Http\Controllers\Guru\MateriController;
use App\Http\Controllers\Guru\MateriProgresController;
use App\Http\Controllers\Guru\LogBacaanController;
use App\Http\Controllers\Wali\PortalWaliController;
use App\Http\Controllers\Wali\PenderesanController;
use App\Http\Controllers\Admin\PaketKelasController;
use App\Http\Controllers\Admin\GenerusController;
use App\Http\Controllers\Admin\SantriController;
use App\Http\Controllers\Admin\MateriController as AdminMateriController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\LaporanPresensiController;
use App\Http\Controllers\LaporanPengurusController;
use App\Http\Controllers\RoleSwitchController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;

use Illuminate\Support\Facades\Route;

// --- GUEST ROUTE (Hanya bisa diakses jika belum login) ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

// --- AUTHENTICATED ROUTE (Wajib Login) ---
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard Bersama
    Route::get('/', function () {
        return redirect()->route('dashboard');
    });
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Switch Role untuk akun yang punya banyak peran
    Route::post('/switch-role', [RoleSwitchController::class, 'switchRole'])->name('role.switch');

    // Profil & Pengaturan Akun Saya (Ubah Data Diri & Password)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/anak/{generus}', [ProfileController::class, 'updateAnak'])->name('profile.anak.update');
    Route::get('/profil', function () {
        return redirect()->route('profile.edit');
    });

    // --- MENU GURU & PENGURUS ---
    Route::middleware('role:admin|guru|pengurus')->prefix('guru')->name('guru.')->group(function () {
        // Route Katalog Materi Silabus
        Route::get('/materi', [MateriController::class, 'index'])->name('materi.index');

        // Route Presensi yang sudah ada sebelumnya
        Route::get('/presensi', [PresensiController::class, 'index'])->name('presensi.index');
        Route::get('/presensi/{paketKelas}/input', [PresensiController::class, 'create'])->name('presensi.create');
        Route::post('/presensi/{paketKelas}/store', [PresensiController::class, 'store'])->name('presensi.store');
        Route::delete('/presensi/sesi/{kehadiran}', [PresensiController::class, 'destroy'])->name('presensi.destroy');
        Route::get('/presensi/{paketKelas}/rekap', [PresensiController::class, 'rekap'])->name('presensi.rekap'); // <-- Route Rekap
        Route::get('/presensi/{paketKelas}/bacaan', [LogBacaanController::class, 'paket'])->name('presensi.bacaan'); // <-- Route Log Bacaan per Paket Kelas

        // Route Checklist Materi
        Route::get('/progres', [MateriProgresController::class, 'index'])->name('progres.index');
        Route::get('/progres/kelas/{paketKelas}', [MateriProgresController::class, 'kelas'])->name('progres.kelas');
        Route::get('/progres/{generus}', [MateriProgresController::class, 'show'])->name('progres.show');
        Route::put('/progres/{generus}/{materi}', [MateriProgresController::class, 'updateStatus'])->name('progres.update');
        Route::patch('/progres/generus/{generus}/tingkat-kelas', [MateriProgresController::class, 'updateTingkatKelas'])->name('progres.updateTingkatKelas');

        // Route Simakan / Log Bacaan Generus (Tilawaty & Al-Qur'an)
        Route::get('/bacaan', [LogBacaanController::class, 'index'])->name('bacaan.index');
        Route::get('/bacaan/kelas/{paketKelas}', [LogBacaanController::class, 'paket'])->name('bacaan.kelas');
        Route::get('/bacaan/{generus}', [LogBacaanController::class, 'show'])->name('bacaan.show');
        Route::post('/bacaan/{generus}', [LogBacaanController::class, 'store'])->name('bacaan.store');
        Route::delete('/bacaan/log/{logBacaan}', [LogBacaanController::class, 'destroy'])->name('bacaan.destroy');
    });

    Route::middleware('role:admin|pengurus')->prefix('admin')->name('admin.')->group(function () {
        // Paket Kelas
        Route::get('/paket-kelas', [PaketKelasController::class, 'index'])->name('paket-kelas.index');
        Route::get('/paket-kelas/create', [PaketKelasController::class, 'create'])->name('paket-kelas.create');
        Route::post('/paket-kelas', [PaketKelasController::class, 'store'])->name('paket-kelas.store');
        Route::get('/paket-kelas/{paketKelas}/edit', [PaketKelasController::class, 'edit'])->name('paket-kelas.edit');
        Route::put('/paket-kelas/{paketKelas}', [PaketKelasController::class, 'update'])->name('paket-kelas.update');
        Route::delete('/paket-kelas/{paketKelas}', [PaketKelasController::class, 'destroy'])->name('paket-kelas.destroy');
        Route::get('/paket-kelas/{paketKelas}/kelola', [PaketKelasController::class, 'kelolaAnggota'])->name('paket-kelas.kelola');
        Route::post('/paket-kelas/{paketKelas}/simpan', [PaketKelasController::class, 'simpanAnggota'])->name('paket-kelas.simpan');
        Route::put('/paket-kelas/{paketKelas}/assign-guru', [PaketKelasController::class, 'assignGuru'])->name('paket-kelas.assign-guru');
        Route::post('/paket-kelas/{paketKelas}/tambah-generus', [PaketKelasController::class, 'tambahSantri'])->name('paket-kelas.tambah-generus');
        Route::delete('/paket-kelas/{paketKelas}/generus/{generus}', [PaketKelasController::class, 'keluarkanSantri'])->name('paket-kelas.keluarkan-generus');
        // Alias backward compatibility
        Route::post('/paket-kelas/{paketKelas}/tambah-santri', [PaketKelasController::class, 'tambahSantri'])->name('paket-kelas.tambah-santri');
        Route::delete('/paket-kelas/{paketKelas}/santri/{santri}', [PaketKelasController::class, 'keluarkanSantri'])->name('paket-kelas.keluarkan-santri');

        // Import & Template Generus
        Route::get('/generus/template', [GenerusController::class, 'downloadTemplate'])->name('generus.template');
        Route::post('/generus/import', [GenerusController::class, 'import'])->name('generus.import');

        // CRUD Generus
        Route::resource('generus', GenerusController::class)->parameters(['generus' => 'generus']);
        Route::put('/generus/{generus}/naik-tingkat', [GenerusController::class, 'naikTingkat'])->name('generus.naikTingkat');
        // Alias backward compatibility
        Route::resource('santri', GenerusController::class)->names('santri')->parameters(['santri' => 'generus']);
        Route::put('/santri/{generus}/naik-tingkat', [GenerusController::class, 'naikTingkat'])->name('santri.naikTingkat');

        // CRUD Materi Kurikulum
        Route::resource('materi', AdminMateriController::class);
    });

    // --- KHUSUS ADMINISTRATOR SISTEM ---
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        // Manajemen User, Hak Akses / Role, dan Import Excel
        Route::get('/users/template', [UserController::class, 'downloadTemplate'])->name('users.template');
        Route::post('/users/import', [UserController::class, 'import'])->name('users.import');
        Route::resource('users', UserController::class);
    });

    // --- REKAP & LAPORAN PRESENSI BULANAN ---
    Route::middleware('role:admin|pengurus|guru')->group(function () {
        Route::get('/laporan/presensi', [LaporanPresensiController::class, 'index'])->name('laporan.presensi.index');
        Route::get('/laporan/presensi/{paketKelas}', [LaporanPresensiController::class, 'detail'])->name('laporan.presensi.detail');
    });

    // --- LAPORAN PENGURUS ---
    Route::middleware('role:admin|pengurus')->prefix('pengurus')->name('pengurus.')->group(function () {
        Route::resource('laporan', LaporanPengurusController::class)->parameters(['laporan' => 'laporanPengurus']);
        Route::get('/laporan/{laporanPengurus}/preview', [LaporanPengurusController::class, 'preview'])->name('laporan.preview');
        Route::post('/laporan/program/{programKerja}/status', [LaporanPengurusController::class, 'updateProgramStatus'])->name('laporan.program.status');
        Route::get('/laporan/dokumentasi/{dokumentasi}/gambar', [LaporanPengurusController::class, 'imageProxy'])->name('laporan.dokumentasi.gambar');
    });


    // Group Khusus Wali Generus
    Route::middleware('role:admin|wali')->prefix('wali')->name('wali.')->group(function () {
        Route::get('/dashboard', [PortalWaliController::class, 'index'])->name('dashboard');
        Route::get('/anak/{generus}', [PortalWaliController::class, 'detail'])->name('detail');
        Route::get('/penderesan', [PenderesanController::class, 'index'])->name('penderesan.index');
        Route::post('/penderesan/{logBacaan}', [PenderesanController::class, 'konfirmasi'])->name('penderesan.konfirmasi');
    });
});

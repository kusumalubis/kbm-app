<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Generus;
use App\Models\PaketKelas;
use App\Models\TingkatKelas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaketKelasController extends Controller
{
    public function index(Request $request)
    {
        $tahunAjaran = $request->get('tahun_ajaran', '2026/2027');
        $semester    = $request->get('semester', 'GANJIL');

        $paketKelasList = PaketKelas::where('tahun_ajaran', $tahunAjaran)
            ->where('semester', $semester)
            ->with(['guru', 'anggota'])
            ->withCount('anggota')
            ->get();

        return view('admin.paket_kelas.index', compact('paketKelasList', 'tahunAjaran', 'semester'));
    }

    // Form Tambah Paket Kelas Baru
    public function create()
    {
        $guruList = User::whereHas('roles', function ($q) {
            $q->whereIn('name', ['guru', 'pengurus']);
        })->orderBy('nama')->get();

        return view('admin.paket_kelas.create', compact('guruList'));
    }

    // Simpan Paket Kelas Baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'         => 'required|string|max:100',
            'tipe'         => 'required|string',
            'sesi'         => 'required|in:Pagi,Sore,Malam',
            'jam_belajar'  => 'nullable|string|max:50',
            'tahun_ajaran' => 'required|string|max:20',
            'semester'     => 'required|in:GANJIL,GENAP',
            'guru_id'      => 'nullable|exists:users,id',
            'is_aktif'     => 'nullable|boolean',
        ]);

        if (empty($validated['jam_belajar'])) {
            $validated['jam_belajar'] = match($validated['sesi']) {
                'Malam' => '18.30 - 20.00',
                'Sore'  => '16.30 - 17.30',
                'Pagi'  => '05.30 - 06.30',
            };
        }

        $validated['is_aktif'] = $request->boolean('is_aktif', true);

        $paket = PaketKelas::create($validated);

        return redirect()->route('admin.paket-kelas.kelola', $paket->id)
            ->with('success', 'Paket Kelas berhasil dibuat! Silakan pilih generus yang masuk ke kelas ini.');
    }

    // Form Ubah Informasi Paket Kelas
    public function edit(PaketKelas $paketKelas)
    {
        $guruList = User::whereHas('roles', function ($q) {
            $q->whereIn('name', ['guru', 'pengurus']);
        })->orderBy('nama')->get();

        return view('admin.paket_kelas.edit', compact('paketKelas', 'guruList'));
    }

    // Perbarui Informasi Paket Kelas
    public function update(Request $request, PaketKelas $paketKelas)
    {
        $validated = $request->validate([
            'nama'         => 'required|string|max:100',
            'tipe'         => 'required|string',
            'sesi'         => 'required|in:Pagi,Sore,Malam',
            'jam_belajar'  => 'nullable|string|max:50',
            'tahun_ajaran' => 'required|string|max:20',
            'semester'     => 'required|in:GANJIL,GENAP',
            'guru_id'      => 'nullable|exists:users,id',
            'is_aktif'     => 'nullable|boolean',
        ]);

        if (empty($validated['jam_belajar'])) {
            $validated['jam_belajar'] = match($validated['sesi']) {
                'Malam' => '18.30 - 20.00',
                'Sore'  => '16.30 - 17.30',
                'Pagi'  => '05.30 - 06.30',
            };
        }

        $validated['is_aktif'] = $request->boolean('is_aktif', true);

        $paketKelas->update($validated);

        return redirect()->route('admin.paket-kelas.index', [
            'tahun_ajaran' => $paketKelas->tahun_ajaran,
            'semester'     => $paketKelas->semester,
        ])->with('success', "Informasi Paket Kelas '{$paketKelas->nama}' berhasil diperbarui!");
    }

    // Hapus Paket Kelas Beserta Relasi Anggotanya
    public function destroy(PaketKelas $paketKelas)
    {
        $nama = $paketKelas->nama;
        $tahun = $paketKelas->tahun_ajaran;
        $sem = $paketKelas->semester;

        DB::transaction(function () use ($paketKelas) {
            $paketKelas->anggota()->detach();
            foreach ($paketKelas->riwayatKehadiran as $kehadiran) {
                $kehadiran->details()->delete();
                $kehadiran->delete();
            }
            $paketKelas->delete();
        });

        return redirect()->route('admin.paket-kelas.index', [
            'tahun_ajaran' => $tahun,
            'semester'     => $sem,
        ])->with('success', "Paket Kelas '{$nama}' berhasil dihapus dari sistem!");
    }

    // Halaman Kelola Anggota Generus & Pengajar Paket Kelas
    public function kelolaAnggota(PaketKelas $paketKelas)
    {
        $paketKelas->load(['guru', 'anggota.tingkatKelas']);

        // 1. Anggota yang saat ini sudah terdaftar di Paket Kelas ini
        $anggotaList = $paketKelas->anggota()
            ->with('tingkatKelas')
            ->orderBy('nama_lengkap')
            ->get();

        $anggotaIds = $anggotaList->pluck('id')->toArray();

        // 2. Generus aktif yang BELUM masuk ke Paket Kelas ini
        $generusBelumMasuk = Generus::where('is_active', true)
            ->whereNotIn('id', $anggotaIds)
            ->with('tingkatKelas')
            ->orderBy('nama_lengkap')
            ->get();
        $santriBelumMasuk = $generusBelumMasuk;

        // 3. Daftar Ustadz / Guru Pengajar
        $guruList = User::whereHas('roles', function ($q) {
            $q->whereIn('name', ['guru', 'pengurus']);
        })->orderBy('nama')->get();

        // 4. Daftar Jenjang Kelas untuk filter generus
        $tingkatKelasList = TingkatKelas::orderBy('urutan')->get();

        return view('admin.paket_kelas.kelola', compact(
            'paketKelas',
            'anggotaList',
            'generusBelumMasuk',
            'santriBelumMasuk',
            'guruList',
            'tingkatKelasList'
        ));
    }

    // Assign / Perbarui Guru Pengajar
    public function assignGuru(Request $request, PaketKelas $paketKelas)
    {
        $validated = $request->validate([
            'guru_id' => 'nullable|exists:users,id',
        ]);

        $paketKelas->update(['guru_id' => $validated['guru_id']]);

        $guruNama = $paketKelas->guru ? ($paketKelas->guru->nama_gelar ?? $paketKelas->guru->nama) : 'Belum Ditentukan';

        return back()->with('success', "Guru pengajar untuk {$paketKelas->nama} berhasil diatur ke {$guruNama}!");
    }

    // Tambah Generus Terpilih ke Paket Kelas
    public function tambahSantri(Request $request, PaketKelas $paketKelas)
    {
        $ids = $request->input('generus_ids', $request->input('santri_ids', []));
        $request->merge(['generus_ids' => $ids]);

        $validated = $request->validate([
            'generus_ids'   => 'required|array|min:1',
            'generus_ids.*' => 'exists:generus,id',
        ], [
            'generus_ids.required' => 'Pilih minimal satu generus yang ingin ditambahkan.',
            'generus_ids.min'      => 'Pilih minimal satu generus yang ingin ditambahkan.',
        ]);

        $paketKelas->anggota()->syncWithoutDetaching($validated['generus_ids']);

        $count = count($validated['generus_ids']);

        return back()->with('success', "{$count} generus berhasil ditambahkan ke {$paketKelas->nama}!");
    }

    // Keluarkan Generus dari Paket Kelas
    public function keluarkanSantri(PaketKelas $paketKelas, Generus $generus)
    {
        $paketKelas->anggota()->detach($generus->id);

        return back()->with('success', "Generus {$generus->nama_lengkap} berhasil dikeluarkan dari {$paketKelas->nama}!");
    }

    // Simpan Seluruh Anggota (Bulk Sync)
    public function simpanAnggota(Request $request, PaketKelas $paketKelas)
    {
        $ids = $request->input('generus_ids', $request->input('santri_ids', []));
        $request->merge(['generus_ids' => $ids]);

        $validated = $request->validate([
            'guru_id'        => 'nullable|exists:users,id',
            'generus_ids'    => 'nullable|array',
            'generus_ids.*'  => 'exists:generus,id',
        ]);

        if ($request->has('guru_id')) {
            $paketKelas->update(['guru_id' => $validated['guru_id']]);
        }

        $paketKelas->anggota()->sync($validated['generus_ids'] ?? []);

        return back()->with('success', 'Daftar generus untuk ' . $paketKelas->nama . ' berhasil diperbarui!');
    }
}

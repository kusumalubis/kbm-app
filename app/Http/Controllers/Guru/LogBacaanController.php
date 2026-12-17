<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Generus;
use App\Models\LogBacaan;
use App\Models\PaketKelas;
use App\Models\Penderesan;
use App\Models\SuratQuran;
use App\Models\Tilawaty;
use Illuminate\Http\Request;

class LogBacaanController extends Controller
{
    /**
     * Tampilkan daftar Paket Kelas untuk Penyimakan Bacaan (persis konsep /guru/presensi)
     */
    public function index(Request $request)
    {
        $query = PaketKelas::withCount('anggota')->with('guru');

        // Jika bukan admin atau pengurus, hanya tampilkan paket kelas yang diampu guru tersebut
        if (!auth()->user()->hasAnyRole(['admin', 'pengurus'])) {
            $query->where('guru_id', auth()->id());
        }

        if ($request->filled('cari')) {
            $cari = trim($request->cari);
            $query->where(function ($q) use ($cari) {
                $q->where('nama', 'LIKE', "%{$cari}%")
                  ->orWhere('tipe', 'LIKE', "%{$cari}%")
                  ->orWhere('tahun_ajaran', 'LIKE', "%{$cari}%");
            });
        }

        $paketKelasList = $query->orderBy('nama')->get();

        return view('guru.bacaan.index', compact('paketKelasList'));
    }

    /**
     * Halaman pilih generus untuk log bacaan berdasarkan Paket Kelas terpilih.
     */
    public function paket(Request $request, PaketKelas $paketKelas)
    {
        // Otorisasi: guru hanya dapat mengakses paket kelas yang diampunya (kecuali admin/pengurus)
        if (!auth()->user()->hasAnyRole(['admin', 'pengurus']) && $paketKelas->guru_id !== auth()->id()) {
            abort(403, 'Anda tidak berhak mengakses data paket kelas ini.');
        }

        $paketKelas->load(['guru']);

        $query = $paketKelas->anggota()
            ->with([
                'tingkatKelas',
                'latestLogBacaan.tilawaty',
                'latestLogBacaan.suratQuran',
                'latestLogBacaan.penderesan',
            ]);

        if ($request->filled('cari')) {
            $cari = trim($request->cari);
            $cariLower = '%' . mb_strtolower($cari, 'UTF-8') . '%';
            $query->where(function ($q) use ($cariLower) {
                $q->whereRaw('LOWER(nama_lengkap) LIKE ?', [$cariLower])
                  ->orWhereRaw('LOWER(COALESCE(nama_panggilan, \'\')) LIKE ?', [$cariLower])
                  ->orWhereRaw('LOWER(COALESCE(nisn, \'\')) LIKE ?', [$cariLower]);
            });
        }

        $anggotaList = $query->orderBy('nama_lengkap')->get();

        return view('guru.bacaan.paket', compact('paketKelas', 'anggotaList'));
    }

    /**
     * Halaman lembar penyimakan generus (Form Tilawaty & Form Al-Qur'an terpisah).
     */
    public function show(Generus $generus)
    {
        $generus->load([
            'tingkatKelas',
            'orangTua',
            'latestLogBacaan.tilawaty',
            'latestLogBacaan.suratQuran',
            'latestLogBacaan.penderesan',
            'logBacaan.guru',
            'logBacaan.tilawaty',
            'logBacaan.suratQuran',
            'logBacaan.penderesan',
        ]);

        $daftarTilawaty = Tilawaty::orderBy('jilid')->get();
        $daftarSurat = SuratQuran::orderBy('nomor')->get();

        $latestLog = $generus->latestLogBacaan;

        // Default value pintar untuk input hari ini:
        // Jika kemarin 'LANJUT', auto-increment halaman / ayat berikutnya
        $defaultTipe = $latestLog?->tipe_bacaan ?? 'TILAWATI';

        $defaultTilawatyId = $latestLog?->tilawaty_id ?? ($daftarTilawaty->first()?->id ?? 1);
        $defaultHalamanTilawaty = 1;
        if ($latestLog && $latestLog->tipe_bacaan === 'TILAWATI') {
            $defaultTilawatyId = $latestLog->tilawaty_id;
            $defaultHalamanTilawaty = $latestLog->status_bacaan === 'LANJUT'
                ? min(44, ($latestLog->halaman_tilawaty ?? 1) + 1)
                : ($latestLog->halaman_tilawaty ?? 1);
        }

        $defaultSuratId = $latestLog?->surat_quran_id ?? ($daftarSurat->first()?->id ?? 1);
        $defaultAyatAwal = 1;
        $defaultAyatAkhir = 10;
        if ($latestLog && $latestLog->tipe_bacaan === 'QURAN') {
            $defaultSuratId = $latestLog->surat_quran_id;
            if ($latestLog->status_bacaan === 'LANJUT' && $latestLog->ayat_akhir) {
                $defaultAyatAwal = $latestLog->ayat_akhir + 1;
                $defaultAyatAkhir = $defaultAyatAwal + 9;
            } else {
                $defaultAyatAwal = $latestLog->ayat_awal ?? 1;
                $defaultAyatAkhir = $latestLog->ayat_akhir ?? 10;
            }
        }

        $riwayatBacaan = $generus->logBacaan;

        return view('guru.bacaan.show', compact(
            'generus',
            'daftarTilawaty',
            'daftarSurat',
            'latestLog',
            'defaultTipe',
            'defaultTilawatyId',
            'defaultHalamanTilawaty',
            'defaultSuratId',
            'defaultAyatAwal',
            'defaultAyatAkhir',
            'riwayatBacaan'
        ));
    }

    /**
     * Simpan hasil simakan baru oleh guru.
     */
    public function store(Request $request, Generus $generus)
    {
        $tipe = $request->input('tipe_bacaan', 'TILAWATI');

        if ($tipe === 'TILAWATI') {
            $validated = $request->validate([
                'tipe_bacaan'      => 'required|in:TILAWATI',
                'tanggal'          => 'required|date',
                'tilawaty_id'      => 'required|exists:tilawaty,id',
                'halaman_tilawaty' => 'required|integer|min:1|max:44',
                'status_bacaan'    => 'required|in:LANJUT,ULANG,KHATAM_JILID',
                'nilai_kelancaran' => 'required|in:LANCAR,SEDANG,KURANG',
                'catatan_guru'   => 'nullable|string|max:500',
            ], [
                'tilawaty_id.required'      => 'Jilid Tilawaty wajib dipilih.',
                'halaman_tilawaty.required' => 'Halaman Tilawaty wajib diisi.',
                'halaman_tilawaty.max'      => 'Halaman Tilawaty maksimal 44.',
            ]);
        } else {
            $validated = $request->validate([
                'tipe_bacaan'      => 'required|in:QURAN',
                'tanggal'          => 'required|date',
                'surat_quran_id'   => 'required|exists:surat_quran,id',
                'ayat_awal'        => 'required|integer|min:1',
                'ayat_akhir'       => 'required|integer|gte:ayat_awal',
                'halaman_quran'    => 'nullable|integer|min:1|max:604',
                'status_bacaan'    => 'required|in:LANJUT,ULANG,KHATAM_JILID',
                'nilai_kelancaran' => 'required|in:LANCAR,SEDANG,KURANG',
                'catatan_guru'   => 'nullable|string|max:500',
            ], [
                'surat_quran_id.required' => 'Surat Al-Qur\'an wajib dipilih.',
                'ayat_awal.required'      => 'Ayat awal wajib diisi.',
                'ayat_akhir.required'     => 'Ayat akhir wajib diisi.',
                'ayat_akhir.gte'          => 'Ayat akhir harus lebih besar atau sama dengan ayat awal.',
            ]);
        }

        $validated['generus_id'] = $generus->id;
        $validated['guru_id'] = auth()->id();

        $log = LogBacaan::create($validated);

        $isLanjut = ($validated['status_bacaan'] ?? '') === 'LANJUT';
        $halamanDeresDraft = $isLanjut && $log->halaman_tilawaty
            ? min(44, $log->halaman_tilawaty + 1)
            : $log->halaman_tilawaty;

        $ayatAwalDeresDraft = $log->ayat_awal;
        $ayatAkhirDeresDraft = $log->ayat_akhir;
        if ($isLanjut && $log->ayat_akhir) {
            $rentang = max(1, $log->ayat_akhir - ($log->ayat_awal ?? 1));
            $ayatAwalDeresDraft = $log->ayat_akhir + 1;
            $ayatAkhirDeresDraft = $ayatAwalDeresDraft + $rentang;
        }

        // Buat record draft penderesan rumah (menunggu konfirmasi orang tua)
        Penderesan::create([
            'log_bacaan_id'       => $log->id,
            'wali_id'             => $generus->wali_id,
            'tipe_bacaan'         => $tipe,
            'halaman_dideres'     => $halamanDeresDraft,
            'ayat_awal_dideres'   => $ayatAwalDeresDraft,
            'ayat_akhir_dideres'  => $ayatAkhirDeresDraft,
            'pengulangan'         => 1,
            'sudah_dideres'       => false,
            'catatan_wali'        => null,
        ]);

        if ($request->filled('from_paket')) {
            return redirect()->route('guru.presensi.bacaan', $request->from_paket)
                ->with('success', "Log penyimakan bacaan {$generus->nama_lengkap} berhasil disimpan!");
        }

        return redirect()->route('guru.bacaan.show', $generus->id)
            ->with('success', "Log penyimakan bacaan {$generus->nama_lengkap} berhasil disimpan!");
    }

    /**
     * Hapus log bacaan (jika salah input).
     */
    public function destroy(LogBacaan $logBacaan)
    {
        // Pastikan hanya guru pembuat log, admin, atau pengurus yang berhak menghapus
        if (!auth()->user()->hasAnyRole(['admin', 'pengurus']) && $logBacaan->guru_id !== auth()->id()) {
            abort(403, 'Anda hanya berhak menghapus catatan penyimakan yang Anda input sendiri.');
        }

        $generusId = $logBacaan->generus_id;
        $logBacaan->delete();

        if (request()->filled('from_paket')) {
            return redirect()->route('guru.presensi.bacaan', request('from_paket'))
                ->with('success', 'Catatan simakan berhasil dihapus.');
        }

        return redirect()->route('guru.bacaan.show', $generusId)
            ->with('success', 'Catatan simakan berhasil dihapus.');
    }
}


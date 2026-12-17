<?php

namespace App\Http\Controllers\Wali;

use App\Http\Controllers\Controller;
use App\Models\Generus;
use App\Models\LogBacaan;
use App\Models\Penderesan;
use Illuminate\Http\Request;

class PenderesanController extends Controller
{
    /**
     * Halaman Jurnal & Konfirmasi Penderesan untuk Orang Tua / Wali Generus.
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        // Ambil daftar anak aktif dari wali murid ini (atau seluruh generus aktif jika admin)
        if ($user->hasRole('admin')) {
            $anakList = Generus::where('is_active', true)
                ->with([
                    'tingkatKelas',
                    'latestLogBacaan.tilawaty',
                    'latestLogBacaan.suratQuran',
                    'latestLogBacaan.penderesan',
                ])->orderBy('nama_lengkap')->get();
        } else {
            $anakList = Generus::where('wali_id', $user->id)
                ->where('is_active', true)
                ->with([
                    'tingkatKelas',
                    'latestLogBacaan.tilawaty',
                    'latestLogBacaan.suratQuran',
                    'latestLogBacaan.penderesan',
                ])->orderBy('nama_lengkap')->get();
        }

        // Tentukan anak yang sedang aktif dilihat
        $anakDipilihId = $request->get('generus_id', $anakList->first()?->id);
        $anakDipilih = $anakList->firstWhere('id', $anakDipilihId) ?? $anakList->first();

        $latestLogBacaan = null;
        $riwayatBacaan = collect();
        $totalSimakan = 0;
        $totalDideres = 0;
        $totalBelumDideres = 0;

        if ($anakDipilih) {
            $anakDipilih->load([
                'tingkatKelas',
                'paketKelas',
                'latestLogBacaan.tilawaty',
                'latestLogBacaan.suratQuran',
                'latestLogBacaan.penderesan',
                'logBacaan.guru',
                'logBacaan.tilawaty',
                'logBacaan.suratQuran',
                'logBacaan.penderesan',
            ]);

            $latestLogBacaan = $anakDipilih->latestLogBacaan;
            $riwayatBacaan = $anakDipilih->logBacaan;

            $totalSimakan = $riwayatBacaan->count();
            $totalDideres = $riwayatBacaan->filter(fn($log) => $log->penderesan && $log->penderesan->sudah_dideres)->count();
            $totalBelumDideres = $totalSimakan - $totalDideres;
        }

        $generus = $anakDipilih;

        return view('wali.penderesan.index', compact(
            'anakList',
            'anakDipilih',
            'generus',
            'latestLogBacaan',
            'riwayatBacaan',
            'totalSimakan',
            'totalDideres',
            'totalBelumDideres'
        ));
    }

    /**
     * Simpan konfirmasi penderesan rumah oleh orang tua / wali murid.
     */
    public function konfirmasi(Request $request, LogBacaan $logBacaan)
    {
        $generus = $logBacaan->generus;

        // Pastikan hanya wali generus bersangkutan (atau admin) yang berhak konfirmasi
        if (!auth()->user()->hasRole('admin') && $generus->wali_id !== auth()->id()) {
            abort(403, 'Anda tidak berhak mengisi penderesan untuk generus ini.');
        }

        if ($logBacaan->tipe_bacaan === 'TILAWATI') {
            $validated = $request->validate([
                'halaman_dideres' => 'required|integer|min:1|max:44',
                'pengulangan'     => 'required|integer|min:1|max:99',
                'catatan_wali'    => 'nullable|string|max:500',
            ], [
                'halaman_dideres.required' => 'Halaman yang dideres wajib diisi.',
                'halaman_dideres.max'      => 'Halaman Tilawaty maksimal 44.',
                'pengulangan.required'     => 'Jumlah pengulangan wajib diisi.',
                'pengulangan.min'          => 'Jumlah pengulangan minimal 1 kali.',
            ]);
        } else {
            $validated = $request->validate([
                'ayat_awal_dideres'  => 'required|integer|min:1',
                'ayat_akhir_dideres' => 'required|integer|gte:ayat_awal_dideres',
                'pengulangan'        => 'required|integer|min:1|max:99',
                'catatan_wali'       => 'nullable|string|max:500',
            ], [
                'ayat_awal_dideres.required'  => 'Ayat awal yang dideres wajib diisi.',
                'ayat_akhir_dideres.required' => 'Ayat akhir yang dideres wajib diisi.',
                'ayat_akhir_dideres.gte'      => 'Ayat akhir harus lebih besar atau sama dengan ayat awal.',
                'pengulangan.required'        => 'Jumlah pengulangan wajib diisi.',
                'pengulangan.min'             => 'Jumlah pengulangan minimal 1 kali.',
            ]);
        }

        Penderesan::updateOrCreate(
            ['log_bacaan_id' => $logBacaan->id],
            [
                'wali_id'            => auth()->id(),
                'tipe_bacaan'        => $logBacaan->tipe_bacaan,
                'halaman_dideres'    => $validated['halaman_dideres'] ?? null,
                'ayat_awal_dideres'  => $validated['ayat_awal_dideres'] ?? null,
                'ayat_akhir_dideres' => $validated['ayat_akhir_dideres'] ?? null,
                'pengulangan'        => $validated['pengulangan'] ?? 1,
                'sudah_dideres'      => true,
                'waktu_nderes'       => now(),
                'catatan_wali'       => $validated['catatan_wali'] ?? null,
            ]
        );

        return back()->with('success', 'Konfirmasi penderesan di rumah berhasil disimpan. Alhamdulillah Jazaa Kumullahu khaira!');
    }
}


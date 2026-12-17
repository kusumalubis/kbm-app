<?php

namespace App\Http\Controllers\Wali;

use App\Http\Controllers\Controller;
use App\Models\Generus;
use App\Models\KehadiranDetail;
use App\Models\LogBacaan;
use App\Models\Materi;
use App\Models\Penderesan;
use App\Models\TingkatKelas;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PortalWaliController extends Controller
{
    // Dashboard Wali: Daftar anak-anaknya (atau seluruh generus jika admin)
    public function index()
    {
        $user = auth()->user();

        // Jika admin, tampilkan seluruh generus aktif agar admin dapat memantau portal orang tua
        if ($user->hasRole('admin')) {
            $anakList = Generus::where('is_active', true)
                ->with(['tingkatKelas.materi', 'progres', 'paketKelas'])
                ->orderBy('nama_lengkap')
                ->get();
        } else {
            // Ambil semua anak aktif yang terhubung ke akun wali ini
            $anakList = Generus::where('wali_id', $user->id)
                ->where('is_active', true)
                ->with(['tingkatKelas.materi', 'progres', 'paketKelas'])
                ->orderBy('nama_lengkap')
                ->get();
        }

        $now = Carbon::now();
        $startOfMonth = (clone $now)->startOfMonth()->toDateString();
        $endOfMonth   = (clone $now)->endOfMonth()->toDateString();
        $namaBulanIni = $now->translatedFormat('F Y');

        $generusIds = $anakList->pluck('id');

        // Ambil data kehadiran seluruh anak di bulan berjalan dalam satu kueri efisien
        $kehadiranBulanIni = KehadiranDetail::whereIn('generus_id', $generusIds)
            ->whereHas('kehadiran', function ($q) use ($startOfMonth, $endOfMonth, $now) {
                $q->where(function ($sub) use ($startOfMonth, $endOfMonth, $now) {
                    $sub->whereBetween('tanggal', [$startOfMonth, $endOfMonth])
                        ->orWhere(function ($ym) use ($now) {
                            $ym->whereYear('tanggal', $now->year)->whereMonth('tanggal', $now->month);
                        });
                });
            })
            ->get()
            ->groupBy('generus_id');

        $anakList = $anakList->map(function ($anak) use ($kehadiranBulanIni) {
            $details = $kehadiranBulanIni->get($anak->id, collect());
            $hadir = $details->filter(fn($d) => strtoupper(trim($d->status)) === 'HADIR')->count();
            $izin  = $details->filter(fn($d) => strtoupper(trim($d->status)) === 'IZIN')->count();
            $sakit = $details->filter(fn($d) => strtoupper(trim($d->status)) === 'SAKIT')->count();
            $alfa  = $details->filter(fn($d) => strtoupper(trim($d->status)) === 'ALFA')->count();
            $total = $hadir + $izin + $sakit + $alfa;

            $persentase = $total > 0 ? round(($hadir / $total) * 100) : 0;

            $anak->presensi_bulan_ini = (object) [
                'hadir'      => $hadir,
                'izin'       => $izin,
                'sakit'      => $sakit,
                'alfa'       => $alfa,
                'total'      => $total,
                'persentase' => $persentase,
            ];

            return $anak;
        });

        return view('wali.dashboard', compact('anakList', 'namaBulanIni'));
    }

    // Detail Monitoring Per Anak (Capaian Materi & Histori Absensi)
    public function detail(Request $request, Generus $generus)
    {
        // Pastikan hanya bisa melihat anak sendiri (kecuali admin) dan generus masih aktif
        if (!auth()->user()->hasRole('admin') && $generus->wali_id !== auth()->id()) {
            abort(403, 'Anda tidak berhak mengakses data generus ini.');
        }

        if (!$generus->is_active && !auth()->user()->hasRole('admin')) {
            abort(404, 'Data generus tidak aktif.');
        }

        $generus->load([
            'tingkatKelas',
            'tingkatKelasAwal',
            'progres.verifikator',
            'paketKelas',
            'latestLogBacaan.tilawaty',
            'latestLogBacaan.suratQuran',
            'latestLogBacaan.penderesan',
            'logBacaan.guru',
            'logBacaan.tilawaty',
            'logBacaan.suratQuran',
            'logBacaan.penderesan',
        ]);

        $latestLogBacaan = $generus->latestLogBacaan;
        $riwayatBacaan = $generus->logBacaan;

        // Ambil daftar jenjang yang pernah dan sedang ditempuh generus saja
        $daftarTingkat = $generus->getRiwayatTingkatKelas();
        $daftarTingkatIds = $daftarTingkat->pluck('id')->toArray();

        // 1. Data Materi & Capaian Silabus (dengan riwayat semester)
        $materiTingkatId = (int) $request->get('tingkat_kelas_id', $generus->tingkat_kelas_id);
        if (!in_array($materiTingkatId, $daftarTingkatIds)) {
            $materiTingkatId = $generus->tingkat_kelas_id;
        }

        $tingkatKelasDipilih = TingkatKelas::with('materi')->find($materiTingkatId) ?? $generus->tingkatKelas;
        $materiList = $tingkatKelasDipilih ? $tingkatKelasDipilih->materi : collect();
        $progresMap = $generus->progres->keyBy('materi_id');

        $materiIds = $materiList->pluck('id');
        $totalMateri = $materiList->count();
        $totalLulus  = $generus->progres->whereIn('materi_id', $materiIds)->where('is_lulus', true)->count();
        $persentaseMateri = $totalMateri > 0 ? round(($totalLulus / $totalMateri) * 100) : 0;

        // Daftar jenjang yang valid untuk riwayat capaian generus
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

        // 2. Filter Pemilihan Bulan Presensi
        // Default ke bulan saat ini (misal: '2026-10')
        $bulanDipilih = $request->get('bulan', date('Y-m'));

        // Buat daftar opsi 12 bulan terakhir dalam format Bahasa Indonesia
        $daftarPilihanBulan = [];
        $currentMonth = \Carbon\Carbon::now();
        for ($i = 0; $i < 12; $i++) {
            $date = (clone $currentMonth)->subMonths($i);
            $key = $date->format('Y-m');
            $label = $date->translatedFormat('F Y');
            if ($i === 0) {
                $label .= ' (Bulan Ini)';
            }
            $daftarPilihanBulan[$key] = $label;
        }

        // Query dasar presensi generus ini
        $baseQuery = KehadiranDetail::where('generus_id', $generus->id)
            ->whereHas('kehadiran', function ($q) use ($bulanDipilih) {
                if ($bulanDipilih !== 'SEMUA') {
                    $parts = explode('-', $bulanDipilih);
                    if (count($parts) === 2) {
                        $q->whereYear('tanggal', $parts[0])
                          ->whereMonth('tanggal', $parts[1]);
                    }
                }
            });

        // Hitung akumulasi kehadiran sesuai bulan yang difilter
        $totalHadir = (clone $baseQuery)->where('status', 'HADIR')->count();
        $totalIzin  = (clone $baseQuery)->where('status', 'IZIN')->count();
        $totalSakit = (clone $baseQuery)->where('status', 'SAKIT')->count();
        $totalAlfa  = (clone $baseQuery)->where('status', 'ALFA')->count();

        $totalSesi = $totalHadir + $totalIzin + $totalSakit + $totalAlfa;
        $persentaseKehadiran = $totalSesi > 0 ? round(($totalHadir / $totalSesi) * 100) : 0;

        // Label bulan yang sedang aktif
        if ($bulanDipilih === 'SEMUA') {
            $labelBulan = 'Semua Bulan';
        } else {
            $parts = explode('-', $bulanDipilih);
            $labelBulan = count($parts) === 2
                ? \Carbon\Carbon::createFromDate($parts[0], $parts[1], 1)->translatedFormat('F Y')
                : $bulanDipilih;
        }

        // 3. Data Histori Presensi dengan paginasi
        $historiKehadiran = (clone $baseQuery)
            ->with(['kehadiran.paketKelas', 'kehadiran.guru'])
            ->join('kehadiran', 'kehadiran_detail.kehadiran_id', '=', 'kehadiran.id')
            ->orderBy('kehadiran.tanggal', 'desc')
            ->orderBy('kehadiran_detail.id', 'desc')
            ->select('kehadiran_detail.*')
            ->paginate(15)
            ->withQueryString();

        return view('wali.detail', compact(
            'generus',
            'materiList',
            'progresMap',
            'totalMateri',
            'totalLulus',
            'persentaseMateri',
            'historiKehadiran',
            'totalHadir',
            'totalIzin',
            'totalSakit',
            'totalAlfa',
            'totalSesi',
            'persentaseKehadiran',
            'bulanDipilih',
            'daftarPilihanBulan',
            'labelBulan',
            'tingkatKelasDipilih',
            'riwayatJenjang',
            'latestLogBacaan',
            'riwayatBacaan'
        ));
    }

    /**
     * Konfirmasi penderesan bacaan di rumah oleh orang tua / wali murid.
     */
    public function konfirmasiPenderesan(Request $request, LogBacaan $logBacaan)
    {
        $generus = $logBacaan->generus;

        // Pastikan hanya wali generus bersangkutan (atau admin) yang bisa konfirmasi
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

        return back()->with('success', 'Konfirmasi penderesan di rumah berhasil disimpan.  Alhamdulillah Jazaa Kumullahu khaira!');
    }
}

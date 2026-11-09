<?php

namespace App\Http\Controllers;

use App\Models\Kehadiran;
use App\Models\KehadiranDetail;
use App\Models\PaketKelas;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanPresensiController extends Controller
{
    /**
     * Helper untuk membuat daftar pilihan bulan (12 bulan terakhir)
     */
    private function getDaftarPilihanBulan(): array
    {
        $daftarPilihanBulan = [];
        $currentMonth = Carbon::now();
        for ($i = 0; $i < 12; $i++) {
            $date = (clone $currentMonth)->subMonths($i);
            $key = $date->format('Y-m');
            $label = $date->translatedFormat('F Y');
            if ($i === 0) {
                $label .= ' (Bulan Ini)';
            }
            $daftarPilihanBulan[$key] = $label;
        }
        return $daftarPilihanBulan;
    }

    /**
     * Halaman Utama Rekap Presensi Bulanan Seluruh Paket Kelas
     */
    public function index(Request $request)
    {
        $bulanDipilih = $request->get('bulan', date('Y-m'));
        $daftarPilihanBulan = $this->getDaftarPilihanBulan();

        // Parse tahun dan bulan terpilih
        $parts = explode('-', $bulanDipilih);
        $year = isset($parts[0]) ? (int) $parts[0] : (int) date('Y');
        $month = isset($parts[1]) ? (int) $parts[1] : (int) date('m');
        $labelBulan = Carbon::createFromDate($year, $month, 1)->translatedFormat('F Y');

        $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth()->toDateString();
        $endDate   = Carbon::createFromDate($year, $month, 1)->endOfMonth()->toDateString();

        // 1. Ambil seluruh paket kelas beserta guru dan jumlah generus
        $paketKelasList = PaketKelas::with(['guru', 'anggota'])
            ->withCount('anggota')
            ->orderBy('nama')
            ->get();

        // 2. Query aggregate jumlah sesi per paket kelas di bulan terpilih
        $kehadiranByPaket = Kehadiran::where(function ($q) use ($year, $month, $startDate, $endDate) {
                $q->whereBetween('tanggal', [$startDate, $endDate])
                  ->orWhere(function ($sub) use ($year, $month) {
                      $sub->whereYear('tanggal', $year)->whereMonth('tanggal', $month);
                  });
            })
            ->select('paket_kelas_id', DB::raw('count(id) as total_sesi'))
            ->groupBy('paket_kelas_id')
            ->pluck('total_sesi', 'paket_kelas_id');

        // 3. Query aggregate detail kehadiran (Hadir, Izin, Sakit, Alfa) per paket di bulan terpilih
        $detailByPaket = DB::table('kehadiran_detail')
            ->join('kehadiran', 'kehadiran_detail.kehadiran_id', '=', 'kehadiran.id')
            ->where(function ($q) use ($year, $month, $startDate, $endDate) {
                $q->whereBetween('kehadiran.tanggal', [$startDate, $endDate])
                  ->orWhere(function ($sub) use ($year, $month) {
                      $sub->whereYear('kehadiran.tanggal', $year)->whereMonth('kehadiran.tanggal', $month);
                  });
            })
            ->select(
                'kehadiran.paket_kelas_id',
                DB::raw("COUNT(kehadiran_detail.id) as total_catatan"),
                DB::raw("SUM(CASE WHEN UPPER(TRIM(kehadiran_detail.status)) = 'HADIR' THEN 1 ELSE 0 END) as hadir"),
                DB::raw("SUM(CASE WHEN UPPER(TRIM(kehadiran_detail.status)) = 'IZIN' THEN 1 ELSE 0 END) as izin"),
                DB::raw("SUM(CASE WHEN UPPER(TRIM(kehadiran_detail.status)) = 'SAKIT' THEN 1 ELSE 0 END) as sakit"),
                DB::raw("SUM(CASE WHEN UPPER(TRIM(kehadiran_detail.status)) = 'ALFA' THEN 1 ELSE 0 END) as alfa")
            )
            ->groupBy('kehadiran.paket_kelas_id')
            ->get()
            ->keyBy('paket_kelas_id');

        // 4. Susun data rekap per paket
        $rekapPaket = $paketKelasList->map(function ($paket) use ($kehadiranByPaket, $detailByPaket) {
            $totalSesi = (int) ($kehadiranByPaket[$paket->id] ?? 0);
            $detail = $detailByPaket[$paket->id] ?? null;

            $totalCatatan = $detail ? (int) $detail->total_catatan : 0;
            $hadir = $detail ? (int) $detail->hadir : 0;
            $izin  = $detail ? (int) $detail->izin : 0;
            $sakit = $detail ? (int) $detail->sakit : 0;
            $alfa  = $detail ? (int) $detail->alfa : 0;

            $persentase = $totalCatatan > 0 ? round(($hadir / $totalCatatan) * 100) : 0;

            return (object) [
                'paket'         => $paket,
                'total_generus' => $paket->anggota_count,
                'total_santri'  => $paket->anggota_count,
                'total_sesi'    => $totalSesi,
                'total_catatan' => $totalCatatan,
                'hadir'         => $hadir,
                'izin'          => $izin,
                'sakit'         => $sakit,
                'alfa'          => $alfa,
                'persentase'    => $persentase,
            ];
        });

        // 5. Statistik Ringkasan KBM
        $totalSesiKbm    = $kehadiranByPaket->sum();
        $totalCatatanKbm = $detailByPaket->sum('total_catatan');
        $totalHadirKbm   = $detailByPaket->sum('hadir');
        $totalIzinKbm    = $detailByPaket->sum('izin');
        $totalSakitKbm   = $detailByPaket->sum('sakit');
        $totalAlfaKbm    = $detailByPaket->sum('alfa');
        $rataRataKbm     = $totalCatatanKbm > 0 ? round(($totalHadirKbm / $totalCatatanKbm) * 100) : 0;

        $paketAktif = $rekapPaket->filter(fn($p) => $p->total_sesi > 0);
        $paketTertinggi = $paketAktif->sortByDesc('persentase')->first();
        $paketTerendah  = $paketAktif->sortBy('persentase')->first();

        return view('laporan.presensi.index', compact(
            'bulanDipilih',
            'daftarPilihanBulan',
            'labelBulan',
            'rekapPaket',
            'totalSesiKbm',
            'totalCatatanKbm',
            'totalHadirKbm',
            'totalIzinKbm',
            'totalSakitKbm',
            'totalAlfaKbm',
            'rataRataKbm',
            'paketTertinggi',
            'paketTerendah'
        ));
    }

    /**
     * Halaman Detail Presensi Bulanan untuk Satu Paket Kelas
     */
    public function detail(Request $request, PaketKelas $paketKelas)
    {
        $bulanDipilih = $request->get('bulan', date('Y-m'));
        $daftarPilihanBulan = $this->getDaftarPilihanBulan();

        $parts = explode('-', $bulanDipilih);
        $year = isset($parts[0]) ? (int) $parts[0] : (int) date('Y');
        $month = isset($parts[1]) ? (int) $parts[1] : (int) date('m');
        $labelBulan = Carbon::createFromDate($year, $month, 1)->translatedFormat('F Y');

        $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth()->toDateString();
        $endDate   = Carbon::createFromDate($year, $month, 1)->endOfMonth()->toDateString();

        $paketKelas->load(['guru', 'anggota.tingkatKelas']);

        // 1. Ambil seluruh sesi pertemuan paket kelas ini di bulan terpilih
        $sesiPertemuan = Kehadiran::where('paket_kelas_id', $paketKelas->id)
            ->where(function ($q) use ($year, $month, $startDate, $endDate) {
                $q->whereBetween('tanggal', [$startDate, $endDate])
                  ->orWhere(function ($sub) use ($year, $month) {
                      $sub->whereYear('tanggal', $year)->whereMonth('tanggal', $month);
                  });
            })
            ->with(['details', 'guru'])
            ->orderBy('tanggal', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        $totalSesi = $sesiPertemuan->count();
        $kehadiranIds = $sesiPertemuan->pluck('id');

        // Ambil seluruh detail kehadiran untuk sesi-sesi ini dalam satu query efisien
        $allDetails = KehadiranDetail::whereIn('kehadiran_id', $kehadiranIds)->get();

        // 2. Hitung statistik kehadiran tiap generus di bulan terpilih
        $rekapGenerus = $paketKelas->anggota->map(function ($generus) use ($allDetails, $totalSesi) {
            $details = $allDetails->where('generus_id', $generus->id);

            $hadir = $details->filter(fn($d) => strtoupper(trim($d->status)) === 'HADIR')->count();
            $izin  = $details->filter(fn($d) => strtoupper(trim($d->status)) === 'IZIN')->count();
            $sakit = $details->filter(fn($d) => strtoupper(trim($d->status)) === 'SAKIT')->count();
            $alfa  = $details->filter(fn($d) => strtoupper(trim($d->status)) === 'ALFA')->count();

            $totalCatatanSantri = $hadir + $izin + $sakit + $alfa;
            // Persentase kehadiran generus terhadap total sesi KBM kelas di bulan ini
            $persentase = $totalSesi > 0 ? round(($hadir / $totalSesi) * 100) : 0;

            return (object) [
                'generus'       => $generus,
                'santri'        => $generus,
                'hadir'         => $hadir,
                'izin'          => $izin,
                'sakit'         => $sakit,
                'alfa'          => $alfa,
                'total_catatan' => $totalCatatanSantri,
                'persentase'    => $persentase,
            ];
        })->sortByDesc('persentase')->values();

        $rekapSantri = $rekapGenerus;

        // 3. Ringkasan seluruh paket kelas di bulan ini (sinkron dengan index & case-insensitive)
        $totalHadir   = $allDetails->filter(fn($d) => strtoupper(trim($d->status)) === 'HADIR')->count();
        $totalIzin    = $allDetails->filter(fn($d) => strtoupper(trim($d->status)) === 'IZIN')->count();
        $totalSakit   = $allDetails->filter(fn($d) => strtoupper(trim($d->status)) === 'SAKIT')->count();
        $totalAlfa    = $allDetails->filter(fn($d) => strtoupper(trim($d->status)) === 'ALFA')->count();
        $totalCatatan = $totalHadir + $totalIzin + $totalSakit + $totalAlfa;
        $persentasePaket = $totalCatatan > 0 ? round(($totalHadir / $totalCatatan) * 100) : 0;

        return view('laporan.presensi.detail', compact(
            'paketKelas',
            'bulanDipilih',
            'daftarPilihanBulan',
            'labelBulan',
            'sesiPertemuan',
            'totalSesi',
            'rekapGenerus',
            'rekapSantri',
            'totalCatatan',
            'totalHadir',
            'totalIzin',
            'totalSakit',
            'totalAlfa',
            'persentasePaket'
        ));
    }
}


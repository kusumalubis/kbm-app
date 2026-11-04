<?php

namespace App\Http\Controllers;

use App\Models\Generus;
use App\Models\Kehadiran;
use App\Models\LogBacaan;
use App\Models\PaketKelas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Tampilkan Dashboard Terpadu berbasis Peran Aktif & Mobile-First UX.
     */
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();
        $activeRole = $user->getActiveRole();
        $today = date('Y-m-d');

        // Format tanggal bahasa Indonesia tanpa ketergantungan OS locale
        $namaHari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'][date('w')];
        $namaBulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'][date('n')];
        $todayDateFormatted = "{$namaHari}, " . date('j') . " {$namaBulan} " . date('Y');

        $salam = $this->getSalamWaktu();

        $data = [
            'user'               => $user,
            'activeRole'         => $activeRole,
            'todayDate'          => $todayDateFormatted,
            'salam'              => $salam,
        ];

        // 1. Data untuk Peran ADMINISTRATOR & PENGURUS
        if (in_array($activeRole, ['admin', 'pengurus'])) {
            $data['totalGenerus']        = Generus::count();
            $data['totalGenerusL']       = Generus::where('jenis_kelamin', 'L')->count();
            $data['totalGenerusP']       = Generus::where('jenis_kelamin', 'P')->count();
            $data['totalPaketKelas']     = PaketKelas::where('is_aktif', true)->count();
            $data['totalGuru']           = User::role('guru')->count();
            $data['totalWali']           = User::role('wali')->count();

            // Status keterisian presensi hari ini
            $data['presensiHariIniCount'] = Kehadiran::where('tanggal', $today)->count();
            $data['paketKelasHariIni']    = PaketKelas::where('is_aktif', true)
                ->with(['guru'])
                ->withCount('anggota')
                ->get()
                ->map(function ($paket) use ($today) {
                    $kehadiran = Kehadiran::where('paket_kelas_id', $paket->id)
                        ->where('tanggal', $today)
                        ->first();
                    $paket->sudah_presensi_hari_ini = $kehadiran ? true : false;
                    $paket->jam_presensi = $kehadiran ? $kehadiran->format_jam_belajar : null;
                    return $paket;
                });

            // Aktivitas Presensi Terbaru
            $data['presensiTerbaru'] = Kehadiran::with(['paketKelas', 'guru'])
                ->orderBy('tanggal', 'desc')
                ->orderBy('id', 'desc')
                ->take(5)
                ->get();

            // Aktivitas Simakan Bacaan Terbaru
            $data['simakanTerbaru'] = LogBacaan::with(['generus', 'guru', 'tilawaty', 'suratQuran'])
                ->orderBy('tanggal', 'desc')
                ->orderBy('id', 'desc')
                ->take(5)
                ->get();
        }

        // 2. Data untuk Peran GURU / USTADZ
        if ($activeRole === 'guru' || ($activeRole === 'admin' && request('mode') === 'guru')) {
            $queryPaket = PaketKelas::where('is_aktif', true)->withCount('anggota')->with('guru');
            if ($activeRole === 'guru') {
                $queryPaket->where('guru_id', $user->id);
            }
            $myPaketKelas = $queryPaket->get();

            // Cek presensi hari ini
            $presensiHariIniIds = Kehadiran::whereIn('paket_kelas_id', $myPaketKelas->pluck('id'))
                ->where('tanggal', $today)
                ->pluck('paket_kelas_id')
                ->toArray();

            $myPaketKelas->map(function ($paket) use ($today) {
                $kehadiran = Kehadiran::where('paket_kelas_id', $paket->id)
                    ->where('tanggal', $today)
                    ->first();
                $paket->sudah_presensi_hari_ini = $kehadiran ? true : false;
                $paket->jam_presensi = $kehadiran ? $kehadiran->format_jam_belajar : null;
                return $paket;
            });

            $data['myPaketKelas']            = $myPaketKelas;
            $data['totalMuridBinaan']        = $myPaketKelas->sum('anggota_count');
            $data['presensiHariIniIds']      = $presensiHariIniIds;
            $data['kelasBelumPresensiCount'] = $myPaketKelas->whereNotIn('id', $presensiHariIniIds)->count();

            // Simakan bacaan yang dicatat oleh guru ini
            $data['myRecentBacaan'] = LogBacaan::where('guru_id', $user->id)
                ->with(['generus', 'tilawaty', 'suratQuran'])
                ->orderBy('tanggal', 'desc')
                ->orderBy('id', 'desc')
                ->take(5)
                ->get();
        }

        // 3. Data untuk Peran WALI GENERUS (Orang Tua)
        if ($activeRole === 'wali' || ($activeRole === 'admin' && request('mode') === 'wali')) {
            $anakQuery = Generus::with([
                'tingkatKelas.materi',
                'paketKelas',
                'latestLogBacaan.tilawaty',
                'latestLogBacaan.suratQuran',
                'latestLogBacaan.penderesan',
                'progres'
            ]);

            if ($activeRole === 'wali') {
                $anakQuery->where('wali_id', $user->id);
            }
            $anakList = $anakQuery->get();

            // Penderesan yang berstatus PENDING (menunggu konfirmasi orang tua / belum dideres di rumah)
            $pendingPenderesan = LogBacaan::whereIn('generus_id', $anakList->pluck('id'))
                ->whereDoesntHave('penderesan', function ($q) {
                    $q->where('sudah_dideres', true);
                })
                ->with(['generus', 'tilawaty', 'suratQuran'])
                ->orderBy('tanggal', 'desc')
                ->get();

            $data['anakList']               = $anakList;
            $data['pendingPenderesan']       = $pendingPenderesan;
            $data['pendingPenderesanCount']  = $pendingPenderesan->count();
        }

        return view('dashboard', $data);
    }

    /**
     * Dapatkan sapaan waktu bahasa Indonesia & Arab.
     */
    private function getSalamWaktu(): string
    {
        $jam = (int) date('H');
        if ($jam >= 3 && $jam < 11) {
            return 'Shabahul Khair / Selamat Pagi';
        } elseif ($jam >= 11 && $jam < 15) {
            return 'Thaba Naharuka / Selamat Siang';
        } elseif ($jam >= 15 && $jam < 18) {
            return 'Masa\'ul Khair / Selamat Sore';
        } else {
            return 'Thabat lailatuka / Selamat Malam';
        }
    }
}


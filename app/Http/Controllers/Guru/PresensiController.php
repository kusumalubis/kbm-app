<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Generus;
use App\Models\Kehadiran;
use App\Models\KehadiranDetail;
use App\Models\PaketKelas;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PresensiController extends Controller
{
    // 1. Tampilkan daftar Paket Kelas (Paket Kelas) yang diampu guru login atau semua jika admin
    public function index()
    {
        $query = PaketKelas::withCount('anggota')->with('guru');

        // Jika bukan admin atau pengurus, hanya tampilkan paket kelas yang diampu guru tersebut
        if (!auth()->user()->hasAnyRole(['admin', 'pengurus'])) {
            $query->where('guru_id', auth()->id());
        }

        $today = date('Y-m-d');
        $paketKelasList = $query->get()->map(function ($paket) use ($today) {
            $kehadiran = Kehadiran::where('paket_kelas_id', $paket->id)
                ->where('tanggal', $today)
                ->first();
            $paket->kehadiran_hari_ini = $kehadiran;
            $paket->sudah_presensi_hari_ini = $kehadiran ? true : false;
            return $paket;
        });

        return view('guru.presensi.index', compact('paketKelasList'));
    }

    // 2. Form input presensi harian per Paket Kelas (misal: Paket A1)
    public function create(Request $request, PaketKelas $paketKelas)
    {
        $rawTanggal = $request->get('tanggal', date('Y-m-d'));
        try {
            $tanggal = Carbon::parse($rawTanggal)->format('Y-m-d');
        } catch (\Exception $e) {
            $tanggal = date('Y-m-d');
        }
        $sesi    = $paketKelas->sesi ?? 'Sore';

        // Cek apakah sudah pernah ada presensi di tanggal tersebut (tahan variasi casting date/datetime/string)
        $kehadiranAda = Kehadiran::where('paket_kelas_id', $paketKelas->id)
            ->where(function ($q) use ($tanggal) {
                $q->whereDate('tanggal', $tanggal)
                  ->orWhere('tanggal', $tanggal)
                  ->orWhere('tanggal', 'like', $tanggal . '%');
            })
            ->with(['details', 'guru', 'paketKelas'])
            ->first();

        // Ambil generus anggota Paket Kelas (campuran jenjang/tingkat_kelas)
        $generusList = $paketKelas->anggota()
            ->with('tingkatKelas')
            ->orderBy('nama_lengkap')
            ->get();
        $santriList = $generusList;

        // Map status dan komentar jika sebelumnya sudah pernah dicatat
        $statusTersimpan = [];
        $komentarTersimpan = [];
        if ($kehadiranAda) {
            foreach ($kehadiranAda->details as $d) {
                $statusNormalized = strtoupper(trim($d->status));
                $statusTersimpan[$d->generus_id] = $statusNormalized;
                $komentarTersimpan[$d->generus_id] = $d->komentar ?? '';
            }
        }

        // Siapkan default jam_mulai dan jam_selesai (realisasi jam belajar)
        $defaultJamMulai = null;
        $defaultJamSelesai = null;

        if ($kehadiranAda && ($kehadiranAda->jam_mulai || $kehadiranAda->jam_selesai)) {
            $defaultJamMulai = $kehadiranAda->jam_mulai_formatted;
            $defaultJamSelesai = $kehadiranAda->jam_selesai_formatted;
        } elseif (!empty($paketKelas->jam_belajar)) {
            // Contoh jam_belajar di database: "16.30 - 17.30" atau "16:30 - 17:30"
            $parts = explode('-', $paketKelas->jam_belajar);
            if (count($parts) === 2) {
                $m = trim(str_replace('.', ':', $parts[0]));
                $s = trim(str_replace('.', ':', $parts[1]));
                $defaultJamMulai = strlen($m) === 4 ? '0' . $m : $m;
                $defaultJamSelesai = strlen($s) === 4 ? '0' . $s : $s;
            }
        }

        if (!$defaultJamMulai) {
            $defaultJamMulai = ($sesi === 'Malam') ? '18:30' : (($sesi === 'Sore') ? '16:30' : '05:30');
            $defaultJamSelesai = ($sesi === 'Malam') ? '20:00' : (($sesi === 'Sore') ? '17:30' : '06:30');
        }

        return view('guru.presensi.form', compact(
            'paketKelas',
            'generusList',
            'santriList',
            'tanggal',
            'sesi',
            'kehadiranAda',
            'statusTersimpan',
            'komentarTersimpan',
            'defaultJamMulai',
            'defaultJamSelesai'
        ));
    }

    // 3. Simpan atau perbarui data presensi
    public function store(Request $request, PaketKelas $paketKelas)
    {
        $validated = $request->validate([
            'tanggal'              => 'required|date',
            'jam_mulai'            => 'nullable|string',
            'jam_selesai'          => 'nullable|string',
            'catatan'              => 'nullable|string',
            'presensi'             => 'required|array',
            'presensi.*.generus_id'=> 'required|exists:generus,id',
            'presensi.*.status'    => 'required|in:HADIR,IZIN,SAKIT,ALFA',
            'presensi.*.komentar'  => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated, $paketKelas) {
            // Upsert header presensi (berdasarkan paket_kelas_id & tanggal)
            $kehadiran = Kehadiran::updateOrCreate(
                [
                    'paket_kelas_id' => $paketKelas->id,
                    'tanggal'        => $validated['tanggal'],
                ],
                [
                    'guru_id'     => $paketKelas->guru_id ?? auth()->id(),
                    'jam_mulai'   => !empty($validated['jam_mulai']) ? $validated['jam_mulai'] : null,
                    'jam_selesai' => !empty($validated['jam_selesai']) ? $validated['jam_selesai'] : null,
                    'catatan'     => $validated['catatan'] ?? null,
                ]
            );

            // Upsert detail presensi tiap generus
            foreach ($validated['presensi'] as $item) {
                KehadiranDetail::updateOrCreate(
                    [
                        'kehadiran_id' => $kehadiran->id,
                        'generus_id'   => $item['generus_id'],
                    ],
                    [
                        'status'   => strtoupper(trim($item['status'])),
                        'komentar' => $item['komentar'] ?? null,
                    ]
                );
            }
        });

        return redirect()->route('guru.presensi.index')->with('success', 'Presensi Paket Kelas berhasil disimpan!');
    }

    // Menampilkan riwayat sesi presensi dan kalkulasi statistik kehadiran per generus
    public function rekap(Request $request, PaketKelas $paketKelas)
    {
        $paketKelas->load(['anggota.tingkatKelas']);

        // 1. Hitung total seluruh sesi pertemuan di paket kelas ini
        $totalPertemuan = Kehadiran::where('paket_kelas_id', $paketKelas->id)->count();

        // 2. Tentukan jumlah baris per page untuk riwayat pertemuan (default: 10)
        $perPage = (int) $request->get('per_page', 10);
        if (!in_array($perPage, [10, 15, 20, 25, 50, 100])) {
            $perPage = 10;
        }

        // 3. Ambil riwayat pertemuan dengan paginasi sesuai per_page pilihan
        $riwayatPertemuan = Kehadiran::where('paket_kelas_id', $paketKelas->id)
            ->with(['details', 'guru', 'paketKelas'])
            ->orderBy('tanggal', 'desc')
            ->orderBy('id', 'desc')
            ->paginate($perPage)
            ->withQueryString();

        // 4. Hitung akumulasi kehadiran per generus (terhadap total seluruh pertemuan)
        $rekapGenerus = $paketKelas->anggota->map(function ($generus) use ($paketKelas, $totalPertemuan) {
            $details = KehadiranDetail::where('generus_id', $generus->id)
                ->whereHas('kehadiran', function ($q) use ($paketKelas) {
                    $q->where('paket_kelas_id', $paketKelas->id);
                })->get();

            $hadir = $details->filter(fn($d) => strtoupper(trim($d->status)) === 'HADIR')->count();
            $izin  = $details->filter(fn($d) => strtoupper(trim($d->status)) === 'IZIN')->count();
            $sakit = $details->filter(fn($d) => strtoupper(trim($d->status)) === 'SAKIT')->count();
            $alfa  = $details->filter(fn($d) => strtoupper(trim($d->status)) === 'ALFA')->count();

            $persentase = $totalPertemuan > 0 ? round(($hadir / $totalPertemuan) * 100) : 0;

            return (object) [
                'generus'     => $generus,
                'santri'      => $generus,
                'hadir'       => $hadir,
                'izin'        => $izin,
                'sakit'       => $sakit,
                'alfa'        => $alfa,
                'persentase'  => $persentase,
            ];
        });

        $rekapSantri = $rekapGenerus;

        // Untuk backward compatibility
        $sesiKehadiran = $riwayatPertemuan;

        return view('guru.presensi.rekap', compact(
            'paketKelas',
            'riwayatPertemuan',
            'sesiKehadiran',
            'totalPertemuan',
            'rekapGenerus',
            'rekapSantri',
            'perPage'
        ));
    }

    /**
     * Hapus sesi presensi pada tanggal tertentu (beserta seluruh detail kehadiran generusnya).
     */
    public function destroy(Request $request, Kehadiran $kehadiran)
    {
        $kehadiran->loadMissing('paketKelas');

        if (!$kehadiran->canBeDeletedBy(auth()->user())) {
            abort(403, 'Anda tidak berhak menghapus sesi presensi ini.');
        }

        $paketKelasId = $kehadiran->paket_kelas_id;
        $paketNama = $kehadiran->paketKelas?->nama ?? 'Paket Kelas';
        $tanggalCarbon = Carbon::parse($kehadiran->tanggal);
        $tanggalYmd = $tanggalCarbon->format('Y-m-d');
        $tanggalLabel = $tanggalCarbon->translatedFormat('l, d F Y');

        DB::transaction(function () use ($kehadiran) {
            $kehadiran->details()->delete();
            $kehadiran->delete();
        });

        $pesan = "Presensi {$paketNama} pada tanggal {$tanggalLabel} berhasil dihapus.";

        return match ($request->input('redirect_to')) {
            'form' => redirect()->route('guru.presensi.create', [
                'paketKelas' => $paketKelasId,
                'tanggal'    => $tanggalYmd,
            ])->with('success', $pesan),
            default => redirect()->route('guru.presensi.rekap', $paketKelasId)
                ->with('success', $pesan),
        };
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Kehadiran;
use App\Models\KehadiranDetail;
use App\Models\LaporanKendala;
use App\Models\LaporanPengurus;
use App\Models\LaporanProgramKerja;
use App\Models\Materi;
use App\Models\PaketKelas;
use App\Models\ProgresGenerus;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanPengurusController extends Controller
{
    /**
     * Helper: daftar pilihan bulan (12 bulan terakhir + 3 bulan ke depan)
     */
    private function getDaftarPilihanBulan(): array
    {
        $daftarPilihanBulan = [];
        $currentMonth = Carbon::now();

        // 3 bulan ke depan
        for ($i = 3; $i >= 1; $i--) {
            $date = (clone $currentMonth)->addMonths($i);
            $key = $date->format('Y-m');
            $label = $date->translatedFormat('F Y') . ' (mendatang)';
            $daftarPilihanBulan[$key] = $label;
        }

        // Bulan ini dan 12 bulan ke belakang
        for ($i = 0; $i < 13; $i++) {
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
     * Daftar laporan yang sudah dibuat
     */
    public function index(Request $request)
    {
        $bulanFilter = $request->get('bulan');

        $query = LaporanPengurus::with(['pembuat'])
            ->withCount(['kendala', 'programKerja', 'dokumentasi'])
            ->orderByDesc('bulan');

        if ($bulanFilter) {
            $query->where('bulan', $bulanFilter);
        }

        $laporanList = $query->paginate(15)->withQueryString();
        $daftarPilihanBulan = $this->getDaftarPilihanBulan();

        return view('laporan.pengurus.index', compact('laporanList', 'daftarPilihanBulan', 'bulanFilter'));
    }

    /**
     * Form buat laporan baru
     */
    public function create()
    {
        $daftarPilihanBulan = $this->getDaftarPilihanBulan();
        return view('laporan.pengurus.create', compact('daftarPilihanBulan'));
    }

    /**
     * Simpan laporan baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'bulan' => 'required|string|regex:/^\d{4}-\d{2}$/',
            'judul' => 'nullable|string|max:255',
            'catatan_umum' => 'nullable|string',
        ]);

        $laporan = LaporanPengurus::create([
            'bulan'        => $request->bulan,
            'judul'        => $request->judul,
            'catatan_umum' => $request->catatan_umum,
            'created_by'   => auth()->id(),
        ]);

        return redirect()->route('pengurus.laporan.edit', $laporan)
            ->with('success', 'Laporan berhasil dibuat. Silakan lengkapi kendala dan program kerja.');
    }

    /**
     * Form edit laporan
     */
    public function edit(LaporanPengurus $laporanPengurus)
    {
        if (empty($laporanPengurus->bulan)) {
            $laporanPengurus->bulan = date('Y-m');
            $laporanPengurus->save();
        }

        $laporanPengurus->load(['kendala.paketKelas', 'programKerja', 'dokumentasi']);
        $paketKelasList = PaketKelas::orderBy('nama')->get();
        $daftarPilihanBulan = $this->getDaftarPilihanBulan();
        $labelBulan = $laporanPengurus->label_bulan;

        return view('laporan.pengurus.edit', compact('laporanPengurus', 'paketKelasList', 'daftarPilihanBulan', 'labelBulan'));
    }

    /**
     * Update laporan
     */
    public function update(Request $request, LaporanPengurus $laporanPengurus)
    {
        $request->validate([
            'judul'        => 'nullable|string|max:255',
            'catatan_umum' => 'nullable|string',
            'kendala'      => 'nullable|array',
            'program'      => 'nullable|array',
        ]);

        // Update info dasar
        $laporanPengurus->update([
            'judul'        => $request->judul,
            'catatan_umum' => $request->catatan_umum,
        ]);

        // Sync kendala: hapus lama, buat baru
        $laporanPengurus->kendala()->delete();
        $kendalaInput = $request->input('kendala', []);
        if (is_array($kendalaInput)) {
            $urutan = 1;
            foreach ($kendalaInput as $item) {
                if (!is_array($item)) continue;
                $teksKendala = trim($item['kendala'] ?? '');
                if ($teksKendala === '') continue;

                LaporanKendala::create([
                    'laporan_pengurus_id' => $laporanPengurus->id,
                    'paket_kelas_id'      => !empty($item['paket_kelas_id']) ? (int) $item['paket_kelas_id'] : null,
                    'kendala'             => $teksKendala,
                    'solusi'              => trim($item['solusi'] ?? '') ?: null,
                    'urutan'              => $urutan++,
                ]);
            }
        }

        // Sync program kerja: hapus lama, buat baru
        $laporanPengurus->programKerja()->delete();
        $programInput = $request->input('program', []);
        if (is_array($programInput)) {
            $urutan = 1;
            foreach ($programInput as $item) {
                if (!is_array($item)) continue;
                $namaProgram = trim($item['nama_program'] ?? '');
                if ($namaProgram === '') continue;

                $targetBulan = $item['target_bulan'] ?? '';
                // Fallback jika target_bulan kosong
                if (!preg_match('/^\d{4}-\d{2}$/', $targetBulan)) {
                    $targetBulan = $laporanPengurus->bulan;
                }

                LaporanProgramKerja::create([
                    'laporan_pengurus_id' => $laporanPengurus->id,
                    'nama_program'        => $namaProgram,
                    'deskripsi'           => trim($item['deskripsi'] ?? '') ?: null,
                    'target_bulan'        => $targetBulan,
                    'status'              => in_array($item['status'] ?? '', ['rencana','berjalan','selesai','batal'])
                                                ? $item['status']
                                                : 'rencana',
                    'catatan_evaluasi'    => trim($item['catatan_evaluasi'] ?? '') ?: null,
                    'urutan'              => $urutan++,
                ]);
            }
        }

        // Sync dokumentasi foto agenda:
        $laporanPengurus->dokumentasi()->delete();
        $dokumentasiInput = $request->input('dokumentasi', []);
        if (is_array($dokumentasiInput)) {
            $urutan = 1;
            foreach ($dokumentasiInput as $idx => $item) {
                if (!is_array($item)) continue;
                $urlFoto = trim($item['url_foto'] ?? '');
                $judul   = trim($item['judul'] ?? '');
                $ket     = trim($item['keterangan'] ?? '');

                // Cek upload file lokal jika ada
                $filePath = null;
                if ($request->hasFile("dokumentasi.{$idx}.file")) {
                    $file = $request->file("dokumentasi.{$idx}.file");
                    if ($file->isValid()) {
                        $filePath = $file->store('laporan-dokumentasi', 'public');
                    }
                } elseif (!empty($item['existing_file'])) {
                    $filePath = $item['existing_file'];
                }

                // Simpan jika ada url_foto, file_foto, atau judul terisi
                if (empty($urlFoto) && empty($filePath) && empty($judul)) {
                    continue;
                }

                \App\Models\LaporanDokumentasi::create([
                    'laporan_pengurus_id' => $laporanPengurus->id,
                    'judul'               => $judul ?: 'Dokumentasi Kegiatan',
                    'url_foto'            => $urlFoto ?: null,
                    'file_foto'           => $filePath,
                    'keterangan'          => $ket ?: null,
                    'urutan'              => $urutan++,
                ]);
            }
        }

        return redirect()->route('pengurus.laporan.edit', $laporanPengurus)
            ->with('success', 'Laporan berhasil diperbarui.');
    }

    /**
     * Detail / Show laporan - diarahkan ke preview
     */
    public function show(LaporanPengurus $laporanPengurus)
    {
        return redirect()->route('pengurus.laporan.preview', $laporanPengurus);
    }

    /**
     * Hapus laporan
     */
    public function destroy(LaporanPengurus $laporanPengurus)
    {
        $laporanPengurus->kendala()->delete();
        $laporanPengurus->programKerja()->delete();
        $laporanPengurus->dokumentasi()->delete();
        $laporanPengurus->delete();

        return redirect()->route('pengurus.laporan.index')
            ->with('success', 'Laporan berhasil dihapus.');
    }

    /**
     * Preview / Presentasi Laporan (Slideshow)
     */
    public function preview(LaporanPengurus $laporanPengurus)
    {
        $laporanPengurus->load(['pembuat', 'kendala.paketKelas', 'programKerja', 'dokumentasi']);

        $labelBulan = $laporanPengurus->label_bulan;
        $bulanStr = (string) $laporanPengurus->bulan;
        $parts = explode('-', $bulanStr);
        $year  = (int) ($parts[0] ?? date('Y'));
        $month = (int) ($parts[1] ?? date('m'));
        if ($year <= 0) $year = (int) date('Y');
        if ($month <= 0) $month = (int) date('m');

        $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth()->toDateString();
        $endDate   = Carbon::createFromDate($year, $month, 1)->endOfMonth()->toDateString();

        // ---- KEHADIRAN PER PAKET ----
        $kehadiranByPaket = Kehadiran::whereBetween('tanggal', [$startDate, $endDate])
            ->select('paket_kelas_id', DB::raw('count(id) as total_sesi'))
            ->groupBy('paket_kelas_id')
            ->pluck('total_sesi', 'paket_kelas_id');

        $detailByPaket = DB::table('kehadiran_detail')
            ->join('kehadiran', 'kehadiran_detail.kehadiran_id', '=', 'kehadiran.id')
            ->whereBetween('kehadiran.tanggal', [$startDate, $endDate])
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

        // ---- PENCAPAIAN MATERI PER PAKET ----
        // Ambil semua generus per paket kelas
        $kelas_ajar = DB::table('kelas_ajar')
            ->select('paket_kelas_id', 'generus_id')
            ->get()
            ->groupBy('paket_kelas_id');

        // Ambil tingkat_kelas_id tiap generus
        $generusTingkat = DB::table('generus')
            ->select('id', 'tingkat_kelas_id')
            ->pluck('tingkat_kelas_id', 'id');

        // Total materi per tingkat kelas
        $materiPerTingkat = DB::table('materi')
            ->select('tingkat_kelas_id', DB::raw('count(id) as total'))
            ->groupBy('tingkat_kelas_id')
            ->pluck('total', 'tingkat_kelas_id');

        // Progres lulus per generus (jumlah materi is_lulus = true)
        $progresLulusPerGenerus = DB::table('progres_generus')
            ->where('is_lulus', true)
            ->select('generus_id', DB::raw('count(id) as total_lulus'))
            ->groupBy('generus_id')
            ->pluck('total_lulus', 'generus_id');

        // ---- SUSUN DATA PER PAKET KELAS ----
        $paketKelasList = PaketKelas::with(['guru', 'anggota'])
            ->withCount('anggota')
            ->orderBy('nama')
            ->get();

        $rekapPaket = $paketKelasList->map(function ($paket) use (
            $kehadiranByPaket, $detailByPaket,
            $kelas_ajar, $generusTingkat, $materiPerTingkat, $progresLulusPerGenerus
        ) {
            // Kehadiran
            $totalSesi      = (int) ($kehadiranByPaket[$paket->id] ?? 0);
            $detail         = $detailByPaket[$paket->id] ?? null;
            $totalCatatan   = $detail ? (int) $detail->total_catatan : 0;
            $hadir          = $detail ? (int) $detail->hadir : 0;
            $izin           = $detail ? (int) $detail->izin : 0;
            $sakit          = $detail ? (int) $detail->sakit : 0;
            $alfa           = $detail ? (int) $detail->alfa : 0;
            $izinSakit      = $izin + $sakit;

            $pctKehadiran   = $totalCatatan > 0 ? round(($hadir / $totalCatatan) * 100) : 0;
            $pctHadir       = $totalCatatan > 0 ? round(($hadir / $totalCatatan) * 100, 1) : 0;
            $pctIzinSakit   = $totalCatatan > 0 ? round(($izinSakit / $totalCatatan) * 100, 1) : 0;
            $pctAlfa        = $totalCatatan > 0 ? round(($alfa / $totalCatatan) * 100, 1) : 0;

            // Pencapaian Materi: rata-rata per generus
            $anggotaList = $kelas_ajar[$paket->id] ?? collect();
            $pctMateriPerGenerus = collect($anggotaList)->map(function ($row) use ($generusTingkat, $materiPerTingkat, $progresLulusPerGenerus) {
                $generusId   = $row->generus_id;
                $tingkatId   = $generusTingkat[$generusId] ?? null;
                $totalMateri = $tingkatId ? (int) ($materiPerTingkat[$tingkatId] ?? 0) : 0;
                $lulus       = (int) ($progresLulusPerGenerus[$generusId] ?? 0);
                return $totalMateri > 0 ? ($lulus / $totalMateri) * 100 : 0;
            });

            $pctMateri = $pctMateriPerGenerus->count() > 0
                ? round($pctMateriPerGenerus->avg())
                : 0;

            return (object) [
                'paket'           => $paket,
                'nama'            => $paket->nama,
                'guru'            => $paket->guru,
                'total_generus'   => $paket->anggota_count,
                'total_sesi'      => $totalSesi,
                'total_catatan'   => $totalCatatan,
                'hadir'           => $hadir,
                'izin'            => $izin,
                'sakit'           => $sakit,
                'alfa'            => $alfa,
                'izin_sakit'      => $izinSakit,
                'pct_kehadiran'   => $pctKehadiran,
                'pct_hadir'       => $pctHadir,
                'pct_izin_sakit'  => $pctIzinSakit,
                'pct_alfa'        => $pctAlfa,
                'pct_materi'      => $pctMateri,
            ];
        });

        // Rata-rata global
        $rataKehadiran = $rekapPaket->count() > 0 ? round($rekapPaket->avg('pct_kehadiran')) : 0;
        $rataMateri    = $rekapPaket->count() > 0 ? round($rekapPaket->avg('pct_materi')) : 0;

        // Total akumulasi global kehadiran
        $totalCatatanGlobal   = (int) $detailByPaket->sum('total_catatan');
        $totalHadirGlobal     = (int) $detailByPaket->sum('hadir');
        $totalIzinGlobal      = (int) $detailByPaket->sum('izin');
        $totalSakitGlobal     = (int) $detailByPaket->sum('sakit');
        $totalAlfaGlobal      = (int) $detailByPaket->sum('alfa');
        $totalIzinSakitGlobal = $totalIzinGlobal + $totalSakitGlobal;

        $pctHadirGlobal       = $totalCatatanGlobal > 0 ? round(($totalHadirGlobal / $totalCatatanGlobal) * 100, 1) : 0;
        $pctIzinSakitGlobal   = $totalCatatanGlobal > 0 ? round(($totalIzinSakitGlobal / $totalCatatanGlobal) * 100, 1) : 0;
        $pctAlfaGlobal        = $totalCatatanGlobal > 0 ? round(($totalAlfaGlobal / $totalCatatanGlobal) * 100, 1) : 0;

        // Kelompokkan kendala berdasarkan paket_kelas_id
        $laporanKendala = $laporanPengurus->kendala->groupBy('paket_kelas_id');

        $programKerja = $laporanPengurus->programKerja;
        $dokumentasi  = $laporanPengurus->dokumentasi;

        return view('laporan.pengurus.preview', compact(
            'laporanPengurus',
            'labelBulan',
            'rekapPaket',
            'rataKehadiran',
            'rataMateri',
            'laporanKendala',
            'programKerja',
            'dokumentasi',
            'totalCatatanGlobal',
            'totalHadirGlobal',
            'totalIzinSakitGlobal',
            'totalAlfaGlobal',
            'pctHadirGlobal',
            'pctIzinSakitGlobal',
            'pctAlfaGlobal'
        ));
    }

    /**
     * Update status program kerja (AJAX/POST)
     */
    public function updateProgramStatus(Request $request, LaporanProgramKerja $programKerja)
    {
        $request->validate([
            'status' => 'required|in:rencana,berjalan,selesai,batal',
            'catatan_evaluasi' => 'nullable|string',
        ]);

        $programKerja->update([
            'status'           => $request->status,
            'catatan_evaluasi' => $request->catatan_evaluasi,
        ]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'status' => $programKerja->status]);
        }

        return back()->with('success', 'Status program kerja berhasil diperbarui.');
    }

    /**
     * Proxy gambar untuk menampilkan foto Google Drive atau file lokal secara aman
     */
    public function imageProxy(\App\Models\LaporanDokumentasi $dokumentasi)
    {
        // 1. Jika ada file lokal
        if (!empty($dokumentasi->file_foto)) {
            $path = storage_path('app/public/' . $dokumentasi->file_foto);
            if (file_exists($path)) {
                return response()->file($path);
            }
        }

        // 2. Jika URL Google Drive
        $fileId = \App\Models\LaporanDokumentasi::extractGoogleDriveFileId($dokumentasi->url_foto);
        if ($fileId) {
            $targetUrl = "https://drive.google.com/thumbnail?id={$fileId}&sz=w1600";
            try {
                $response = \Illuminate\Support\Facades\Http::withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
                ])->timeout(8)->get($targetUrl);

                if ($response->successful()) {
                    return response($response->body(), 200, [
                        'Content-Type'  => $response->header('Content-Type') ?: 'image/jpeg',
                        'Cache-Control' => 'public, max-age=86400',
                    ]);
                }
            } catch (\Throwable $e) {
                // fallback redirect jika timeout
            }

            return redirect()->away($targetUrl);
        }

        // 3. URL umum
        if (!empty($dokumentasi->url_foto)) {
            return redirect()->away($dokumentasi->url_foto);
        }

        abort(404);
    }
}

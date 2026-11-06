<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Generus;
use App\Models\Materi;
use App\Models\PaketKelas;
use App\Models\ProgresGenerus;
use App\Models\TingkatKelas;
use Illuminate\Http\Request;

class MateriProgresController extends Controller
{
    /**
     * Tampilkan daftar Paket Kelas (persis seperti konsep /guru/presensi)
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

        return view('guru.progres.index', compact('paketKelasList'));
    }

    /**
     * Tampilkan daftar generus dalam suatu Paket Kelas untuk dipilih ceklis materinya
     */
    public function kelas(Request $request, PaketKelas $paketKelas)
    {
        // Otorisasi: guru hanya dapat mengakses paket kelas yang diampunya (kecuali admin/pengurus)
        if (!auth()->user()->hasAnyRole(['admin', 'pengurus']) && $paketKelas->guru_id !== auth()->id()) {
            abort(403, 'Anda tidak berhak mengakses data paket kelas ini.');
        }

        $paketKelas->load(['guru']);

        $query = $paketKelas->anggota()
            ->with([
                'tingkatKelas.materi',
                'progres',
                'latestLogBacaan.tilawaty',
                'latestLogBacaan.suratQuran'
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

        $anggotaList = $query->orderBy('nama_lengkap')->get()->map(function ($santri) {
            $tingkat = $santri->tingkatKelas;
            $totalMateri = $tingkat ? $tingkat->materi->count() : 0;
            $materiIds = $tingkat ? $tingkat->materi->pluck('id') : collect();
            $lulusCount = $santri->progres->whereIn('materi_id', $materiIds)->where('is_lulus', true)->count();
            $persen = $totalMateri > 0 ? round(($lulusCount / $totalMateri) * 100) : 0;

            $santri->total_materi = $totalMateri;
            $santri->lulus_materi = $lulusCount;
            $santri->persen_materi = $persen;

            return $santri;
        });

        return view('guru.progres.kelas', compact('paketKelas', 'anggotaList'));
    }

    /**
     * Tampilkan daftar materi sesuai tingkat kelas generus + status kelulusannya
     */
    public function show(Request $request, Generus $generus)
    {
        $generus->load(['tingkatKelas', 'tingkatKelasAwal', 'progres.verifikator', 'paketKelas']);

        // Dapatkan paket kelas asal (jika ada param from_paket atau relasi generus)
        $fromPaketId = $request->get('from_paket');
        $fromPaket = null;
        if ($fromPaketId) {
            $fromPaket = PaketKelas::find($fromPaketId);
        } elseif ($generus->paketKelas->isNotEmpty()) {
            $fromPaket = $generus->paketKelas->first();
        }

        // Ambil daftar jenjang yang pernah dan sedang ditempuh generus saja
        $daftarTingkat = $generus->getRiwayatTingkatKelas();
        $daftarTingkatIds = $daftarTingkat->pluck('id')->toArray();

        // Jenjang/Tingkat kelas yang sedang dilihat (default: tingkat kelas aktif anak)
        $tingkatKelasId = (int) $request->get('tingkat_kelas_id', $generus->tingkat_kelas_id);
        if (!in_array($tingkatKelasId, $daftarTingkatIds)) {
            $tingkatKelasId = $generus->tingkat_kelas_id;
        }

        $tingkatKelasDipilih = TingkatKelas::with('materi')->find($tingkatKelasId) ?? $generus->tingkatKelas;

        // Ambil materi untuk jenjang/tingkat kelas yang dipilih
        $materiList = $tingkatKelasDipilih ? $tingkatKelasDipilih->materi : collect();

        // Ambil seluruh riwayat progres anak
        $progresMap = $generus->progres->keyBy('materi_id');

        // Hitung kelulusan spesifik untuk jenjang yang sedang dilihat
        $materiIds = $materiList->pluck('id');
        $totalMateri = $materiList->count();
        $totalLulus = $generus->progres->whereIn('materi_id', $materiIds)->where('is_lulus', true)->count();
        $persentase = $totalMateri > 0 ? round(($totalLulus / $totalMateri) * 100) : 0;

        // Hitung ringkasan capaian per jenjang yang valid ditempuh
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

        return view('guru.progres.show', compact(
            'generus',
            'tingkatKelasDipilih',
            'materiList',
            'progresMap',
            'totalMateri',
            'totalLulus',
            'persentase',
            'riwayatJenjang',
            'fromPaket'
        ));
    }

    /**
     * Toggle/Simpan status kelulusan materi generus
     */
    public function updateStatus(Request $request, Generus $generus, Materi $materi)
    {
        $validated = $request->validate([
            'is_lulus' => 'required|boolean',
            'catatan'  => 'nullable|string',
        ]);

        ProgresGenerus::updateOrCreate(
            [
                'generus_id' => $generus->id,
                'materi_id'  => $materi->id,
            ],
            [
                'is_lulus'       => $validated['is_lulus'],
                'verifikator_id' => auth()->id(),
                'catatan'        => $validated['catatan'] ?? null,
                'tgl_lulus'      => $validated['is_lulus'] ? now() : null,
            ]
        );

        return back()->with('success', 'Status materi "' . $materi->judul . '" berhasil diperbarui!');
    }
}


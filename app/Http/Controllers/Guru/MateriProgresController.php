<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Generus;
use App\Models\Materi;
use App\Models\ProgresGenerus;
use App\Models\TingkatKelas;
use Illuminate\Http\Request;

class MateriProgresController extends Controller
{
    // Tampilkan daftar generus untuk dipilih
    public function index(Request $request)
    {
        $query = Generus::with('tingkatKelas');

        if ($request->filled('cari')) {
            $cari = trim($request->cari);
            $cariLower = '%' . mb_strtolower($cari, 'UTF-8') . '%';
            $query->where(function ($q) use ($cariLower) {
                $q->whereRaw('LOWER(nama_lengkap) LIKE ?', [$cariLower])
                  ->orWhereRaw('LOWER(COALESCE(nama_panggilan, \'\')) LIKE ?', [$cariLower])
                  ->orWhereRaw('LOWER(COALESCE(nisn, \'\')) LIKE ?', [$cariLower]);
            });
        }

        $generusList = $query->orderBy('nama_lengkap')->paginate(15);

        return view('guru.progres.index', compact('generusList'));
    }

    // Tampilkan daftar materi sesuai tingkat kelas generus + status kelulusannya (dengan riwayat semester yang pernah/sedang ditempuh)
    public function show(Request $request, Generus $generus)
    {
        $generus->load(['tingkatKelas', 'tingkatKelasAwal', 'progres.verifikator']);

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
            'riwayatJenjang'
        ));
    }

    // Toggle/Simpan status kelulusan materi generus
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

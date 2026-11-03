<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use App\Models\TingkatKelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MateriController extends Controller
{
    /**
     * Tampilkan katalog & daftar materi kurikulum silabus.
     */
    public function index(Request $request)
    {
        $tingkatKelasList = TingkatKelas::orderBy('urutan')->get();

        // Default ke kelas pertama jika tidak dipilih
        $tingkatKelasId = $request->get('tingkat_kelas_id', $tingkatKelasList->first()?->id);
        $pilarDipilih   = $request->get('pilar', 'SEMUA');
        $cari           = trim($request->get('cari', ''));

        $query = Materi::with('tingkatKelas');

        if ($tingkatKelasId && $tingkatKelasId !== 'SEMUA') {
            $query->where('tingkat_kelas_id', $tingkatKelasId);
        }

        if ($pilarDipilih !== 'SEMUA') {
            $query->where('pilar', $pilarDipilih);
        }

        if (!empty($cari)) {
            $cariLower = '%' . mb_strtolower($cari, 'UTF-8') . '%';
            $query->where(function ($q) use ($cariLower) {
                $q->whereRaw('LOWER(judul) LIKE ?', [$cariLower])
                  ->orWhereRaw('LOWER(COALESCE(deskripsi, \'\')) LIKE ?', [$cariLower])
                  ->orWhereRaw('LOWER(COALESCE(kategori_materi, \'\')) LIKE ?', [$cariLower]);
            });
        }

        $materiList = $query->orderBy('tingkat_kelas_id')
            ->orderBy('urutan')
            ->paginate(20)
            ->withQueryString();

        $tingkatKelasAktif = $tingkatKelasList->find($tingkatKelasId);

        // Statistik ringkasan materi
        $statsQuery = Materi::query();
        if ($tingkatKelasId && $tingkatKelasId !== 'SEMUA') {
            $statsQuery->where('tingkat_kelas_id', $tingkatKelasId);
        }
        $totalMateri = (clone $statsQuery)->count();
        $totalAlim   = (clone $statsQuery)->where('pilar', 'ALIM_FAQIH')->count();
        $totalAkhlaq = (clone $statsQuery)->where('pilar', 'AKHLAQUL_KARIMAH')->count();
        $totalMandiri= (clone $statsQuery)->where('pilar', 'KEMANDIRIAN')->count();

        return view('admin.materi.index', compact(
            'tingkatKelasList',
            'tingkatKelasAktif',
            'materiList',
            'tingkatKelasId',
            'pilarDipilih',
            'cari',
            'totalMateri',
            'totalAlim',
            'totalAkhlaq',
            'totalMandiri'
        ));
    }

    /**
     * Form tambah materi baru.
     */
    public function create(Request $request)
    {
        $tingkatKelasList = TingkatKelas::orderBy('urutan')->get();
        $selectedKelasId = $request->get('tingkat_kelas_id', $tingkatKelasList->first()?->id);

        // Cari urutan terbesar di kelas tersebut
        $nextUrutan = (Materi::where('tingkat_kelas_id', $selectedKelasId)->max('urutan') ?? 0) + 1;

        // Kategori umum untuk rekomendasi di datalist
        $kategoriUmum = [
            'BACA_TULIS',
            'HAFALAN_SURAT',
            'HAFALAN_DOA',
            'DALIL_ADAB',
            'TATA_KRAMA',
            'KEMANDIRIAN',
            'KITABAH',
            'FIQIH_IBADAH',
            'TAHSIN',
            'SYARAH_HADITS',
        ];

        return view('admin.materi.create', compact('tingkatKelasList', 'selectedKelasId', 'nextUrutan', 'kategoriUmum'));
    }

    /**
     * Simpan materi kurikulum baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tingkat_kelas_id' => 'required|exists:tingkat_kelas,id',
            'pilar'            => 'required|in:ALIM_FAQIH,AKHLAQUL_KARIMAH,KEMANDIRIAN',
            'kategori_materi'  => 'required|string|max:100',
            'judul'            => 'required|string|max:255',
            'deskripsi'        => 'nullable|string',
            'teks_arab'        => 'nullable|string',
            'urutan'           => 'nullable|integer|min:1',
        ], [
            'tingkat_kelas_id.required' => 'Jenjang tingkat kelas wajib dipilih.',
            'pilar.required'            => 'Pilar kurikulum wajib dipilih.',
            'kategori_materi.required'  => 'Kategori materi wajib diisi.',
            'judul.required'            => 'Judul materi wajib diisi.',
        ]);

        if (empty($validated['urutan'])) {
            $validated['urutan'] = (Materi::where('tingkat_kelas_id', $validated['tingkat_kelas_id'])->max('urutan') ?? 0) + 1;
        }

        // Format huruf kapital underscore untuk kategori_materi jika diinginkan
        $validated['kategori_materi'] = strtoupper(trim(str_replace(' ', '_', $validated['kategori_materi'])));

        $materi = Materi::create($validated);

        return redirect()->route('admin.materi.index', ['tingkat_kelas_id' => $materi->tingkat_kelas_id])
            ->with('success', "Materi '{$materi->judul}' berhasil ditambahkan ke silabus!");
    }

    /**
     * Form edit materi kurikulum.
     */
    public function edit(Materi $materi)
    {
        $tingkatKelasList = TingkatKelas::orderBy('urutan')->get();

        $kategoriUmum = [
            'BACA_TULIS',
            'HAFALAN_SURAT',
            'HAFALAN_DOA',
            'DALIL_ADAB',
            'TATA_KRAMA',
            'KEMANDIRIAN',
            'KITABAH',
            'FIQIH_IBADAH',
            'TAHSIN',
            'SYARAH_HADITS',
        ];

        return view('admin.materi.edit', compact('materi', 'tingkatKelasList', 'kategoriUmum'));
    }

    /**
     * Perbarui data materi kurikulum.
     */
    public function update(Request $request, Materi $materi)
    {
        $validated = $request->validate([
            'tingkat_kelas_id' => 'required|exists:tingkat_kelas,id',
            'pilar'            => 'required|in:ALIM_FAQIH,AKHLAQUL_KARIMAH,KEMANDIRIAN',
            'kategori_materi'  => 'required|string|max:100',
            'judul'            => 'required|string|max:255',
            'deskripsi'        => 'nullable|string',
            'teks_arab'        => 'nullable|string',
            'urutan'           => 'required|integer|min:1',
        ], [
            'tingkat_kelas_id.required' => 'Jenjang tingkat kelas wajib dipilih.',
            'pilar.required'            => 'Pilar kurikulum wajib dipilih.',
            'kategori_materi.required'  => 'Kategori materi wajib diisi.',
            'judul.required'            => 'Judul materi wajib diisi.',
        ]);

        $validated['kategori_materi'] = strtoupper(trim(str_replace(' ', '_', $validated['kategori_materi'])));

        $materi->update($validated);

        return redirect()->route('admin.materi.index', ['tingkat_kelas_id' => $materi->tingkat_kelas_id])
            ->with('success', "Materi '{$materi->judul}' berhasil diperbarui!");
    }

    /**
     * Hapus materi kurikulum dan riwayat progres terkait.
     */
    public function destroy(Materi $materi)
    {
        $judul = $materi->judul;
        $tingkatKelasId = $materi->tingkat_kelas_id;

        DB::transaction(function () use ($materi) {
            $materi->progres()->delete();
            $materi->delete();
        });

        return redirect()->route('admin.materi.index', ['tingkat_kelas_id' => $tingkatKelasId])
            ->with('success', "Materi '{$judul}' berhasil dihapus dari silabus!");
    }
}


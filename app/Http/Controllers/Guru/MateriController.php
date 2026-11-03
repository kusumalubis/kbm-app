<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use App\Models\TingkatKelas;
use Illuminate\Http\Request;

class MateriController extends Controller
{
    public function index(Request $request)
    {
        $tingkatKelasList = TingkatKelas::orderBy('urutan')->get();

        // Default ke kelas pertama jika tidak ada pilihan
        $tingkatKelasId = $request->get('tingkat_kelas_id', $tingkatKelasList->first()?->id);
        $pilarDipilih   = $request->get('pilar', 'SEMUA');

        $query = Materi::with('tingkatKelas')
            ->where('tingkat_kelas_id', $tingkatKelasId);

        if ($pilarDipilih !== 'SEMUA') {
            $query->where('pilar', $pilarDipilih);
        }

        $materiList = $query->orderBy('urutan')->get();

        $tingkatKelasAktif = $tingkatKelasList->find($tingkatKelasId);

        return view('guru.materi.index', compact(
            'tingkatKelasList',
            'tingkatKelasAktif',
            'materiList',
            'tingkatKelasId',
            'pilarDipilih'
        ));
    }
}

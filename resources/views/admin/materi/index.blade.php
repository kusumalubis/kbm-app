@extends('layouts.app')

@section('title', 'Manajemen Daftar Materi Kurikulum PPG')

@section('content')
<!-- Header Statistik Materi -->
<div class="row mb-4">
    <div class="col-sm-6 col-lg-3 mb-3 mb-lg-0">
        <div class="card card-border-shadow-primary h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-2 pb-1">
                    <div class="avatar me-2">
                        <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-book-content"></i></span>
                    </div>
                    <h4 class="ms-1 mb-0">{{ $totalMateri }}</h4>
                </div>
                <p class="mb-0 text-muted">Total Target Materi</p>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3 mb-3 mb-lg-0">
        <div class="card card-border-shadow-info h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-2 pb-1">
                    <div class="avatar me-2">
                        <span class="avatar-initial rounded bg-label-info"><i class="bx bx-book-reader"></i></span>
                    </div>
                    <h4 class="ms-1 mb-0">{{ $totalAlim }}</h4>
                </div>
                <p class="mb-0 text-muted">I. Alim - Faqih</p>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3 mb-3 mb-lg-0">
        <div class="card card-border-shadow-success h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-2 pb-1">
                    <div class="avatar me-2">
                        <span class="avatar-initial rounded bg-label-success"><i class="bx bx-heart"></i></span>
                    </div>
                    <h4 class="ms-1 mb-0">{{ $totalAkhlaq }}</h4>
                </div>
                <p class="mb-0 text-muted">II. Akhlaqul Karimah</p>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3 mb-3 mb-lg-0">
        <div class="card card-border-shadow-warning h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-2 pb-1">
                    <div class="avatar me-2">
                        <span class="avatar-initial rounded bg-label-warning"><i class="bx bx-run"></i></span>
                    </div>
                    <h4 class="ms-1 mb-0">{{ $totalMandiri }}</h4>
                </div>
                <p class="mb-0 text-muted">III. Kemandirian</p>
            </div>
        </div>
    </div>
</div>

<!-- Card Filter & Pencarian -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.materi.index') }}" class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-bold">Pilih Jenjang / Tingkat Kelas</label>
                <select name="tingkat_kelas_id" class="form-select" onchange="this.form.submit()">
                    <option value="SEMUA" {{ $tingkatKelasId == 'SEMUA' ? 'selected' : '' }}>-- Semua Jenjang Kelas --</option>
                    @foreach($tingkatKelasList as $kelas)
                        <option value="{{ $kelas->id }}" {{ $tingkatKelasId == $kelas->id ? 'selected' : '' }}>
                            {{ $kelas->nama }} ({{ $kelas->kategori }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label fw-bold">Pilar Kurikulum PPG</label>
                <select name="pilar" class="form-select" onchange="this.form.submit()">
                    <option value="SEMUA" {{ $pilarDipilih == 'SEMUA' ? 'selected' : '' }}>Semua Pilar</option>
                    <option value="ALIM_FAQIH" {{ $pilarDipilih == 'ALIM_FAQIH' ? 'selected' : '' }}>I. ALIM - FAQIH</option>
                    <option value="AKHLAQUL_KARIMAH" {{ $pilarDipilih == 'AKHLAQUL_KARIMAH' ? 'selected' : '' }}>II. AKHLAQUL KARIMAH</option>
                    <option value="KEMANDIRIAN" {{ $pilarDipilih == 'KEMANDIRIAN' ? 'selected' : '' }}>III. KEMANDIRIAN</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label fw-bold">Cari Judul / Kategori</label>
                <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="bx bx-search"></i></span>
                    <input type="text" name="cari" value="{{ $cari }}" class="form-control" placeholder="Kata kunci judul/materi...">
                </div>
            </div>

            <div class="col-md-2 d-flex align-items-end gap-1">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bx bx-filter-alt me-1"></i> Terapkan
                </button>
                @if(request()->hasAny(['cari', 'pilar', 'tingkat_kelas_id']))
                    <a href="{{ route('admin.materi.index') }}" class="btn btn-outline-secondary" title="Reset Filter">
                        <i class="bx bx-reset"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Card Tabel Materi -->
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom">
        <div>
            <h5 class="card-title mb-0">
                Silabus: <span class="text-primary">{{ $tingkatKelasAktif ? $tingkatKelasAktif->nama : 'Semua Jenjang' }}</span>
            </h5>
            <small class="text-muted">Daftar target capaian materi kurikulum PPG, doa, surat, dan hadits</small>
        </div>
        <a href="{{ route('admin.materi.create', ['tingkat_kelas_id' => $tingkatKelasId && $tingkatKelasId !== 'SEMUA' ? $tingkatKelasId : '']) }}" class="btn btn-primary">
            <i class="bx bx-plus me-1"></i> Tambah Materi
        </a>
    </div>

    <div class="table-responsive text-nowrap">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 5%">Urutan</th>
                    <th style="width: 15%">Jenjang / Pilar</th>
                    <th style="width: 15%">Kategori</th>
                    <th style="width: 30%">Judul / Target Capaian</th>
                    <th style="width: 25%">Teks Arab / Rincian</th>
                    <th style="width: 10%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($materiList as $item)
                <tr>
                    <td class="text-center fw-bold">{{ $item->urutan }}</td>
                    <td>
                        <span class="d-block small text-muted mb-1">{{ $item->tingkatKelas?->nama ?? '-' }}</span>
                        @if($item->pilar === 'ALIM_FAQIH')
                            <span class="badge bg-label-primary">Alim-Faqih</span>
                        @elseif($item->pilar === 'AKHLAQUL_KARIMAH')
                            <span class="badge bg-label-success">Akhlaqul Karimah</span>
                        @else
                            <span class="badge bg-label-warning">Kemandirian</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-label-secondary font-monospace">{{ str_replace('_', ' ', $item->kategori_materi) }}</span>
                    </td>
                    <td>
                        <strong class="text-wrap d-block mb-1">{{ $item->judul }}</strong>
                        @if($item->deskripsi)
                            <small class="text-muted text-wrap d-block" style="font-size: 0.85rem; white-space: pre-line;">
                                {!! $item->deskripsi ?? '-' !!}
                            </small>
                        @endif
                    </td>
                    <td>
                        @if($item->teks_arab)
                            <div class="arabic-text-preview text-wrap" style="max-height: 120px; overflow-y: auto;">
                                {{ $item->teks_arab }}
                            </div>
                        @else
                            <span class="text-muted fst-italic small">Tidak ada teks Arab</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="d-inline-flex gap-1">
                            <a href="{{ route('admin.materi.edit', $item->id) }}" class="btn btn-sm btn-action-icon btn-outline-warning" title="Edit Materi">
                                <i class="bx bx-edit-alt fs-5"></i>
                            </a>
                            <form action="{{ route('admin.materi.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus materi \'{{ $item->judul }}\'?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-action-icon btn-outline-danger" title="Hapus Materi">
                                    <i class="bx bx-trash-alt fs-5"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="bx bx-book-open fs-1 mb-2 d-block text-secondary"></i>
                        Tidak ada materi yang ditemukan untuk kriteria filter ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($materiList->hasPages())
    <div class="card-footer d-flex justify-content-between align-items-center py-3 border-top">
        <small class="text-muted">
            Menampilkan {{ $materiList->firstItem() }} sampai {{ $materiList->lastItem() }} dari {{ $materiList->total() }} materi
        </small>
        <div>
            {{ $materiList->links() }}
        </div>
    </div>
    @endif
</div>
@endsection


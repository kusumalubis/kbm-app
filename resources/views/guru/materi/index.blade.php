@extends('layouts.app')

@section('title', 'Katalog Silabus Kurikulum PPG')

@section('content')
<div class="row">
    <!-- Filter Kelas dan Pilar -->
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-body">
                <form method="GET" action="{{ route('guru.materi.index') }}" class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label fw-bold">Pilih Jenjang / Tingkat Kelas</label>
                        <select name="tingkat_kelas_id" class="form-select" onchange="this.form.submit()">
                            @foreach($tingkatKelasList as $kelas)
                                <option value="{{ $kelas->id }}" {{ $tingkatKelasId == $kelas->id ? 'selected' : '' }}>
                                    {{ $kelas->nama }} ({{ $kelas->kategori }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-5">
                        <label class="form-label fw-bold">Pilar Kurikulum PPG</label>
                        <select name="pilar" class="form-select" onchange="this.form.submit()">
                            <option value="SEMUA" {{ $pilarDipilih == 'SEMUA' ? 'selected' : '' }}>Semua Pilar</option>
                            <option value="ALIM_FAQIH" {{ $pilarDipilih == 'ALIM_FAQIH' ? 'selected' : '' }}>I. ALIM - FAQIH</option>
                            <option value="AKHLAQUL_KARIMAH" {{ $pilarDipilih == 'AKHLAQUL_KARIMAH' ? 'selected' : '' }}>II. AKHLAQUL KARIMAH</option>
                            <option value="KEMANDIRIAN" {{ $pilarDipilih == 'KEMANDIRIAN' ? 'selected' : '' }}>III. KEMANDIRIAN</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bx bx-filter-alt me-1"></i> Terapkan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Tabel Daftar Materi Silabus -->
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom">
                <h5 class="mb-0">
                    Silabus: <span class="text-primary">{{ $tingkatKelasAktif?->nama }}</span>
                </h5>
                <span class="badge bg-label-info">{{ $materiList->count() }} Target Materi</span>
            </div>

            <!-- Tampilan Desktop (Tabel) -->
            <div class="table-responsive text-nowrap d-none d-md-block">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 5%">No</th>
                            <th style="width: 15%">Pilar</th>
                            <th style="width: 15%">Kategori</th>
                            <th style="width: 35%">Judul / Target Capaian</th>
                            <th style="width: 30%">Rincian Materi</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @forelse($materiList as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @if($item->pilar === 'ALIM_FAQIH')
                                    <span class="badge bg-label-primary">Alim-Faqih</span>
                                @elseif($item->pilar === 'AKHLAQUL_KARIMAH')
                                    <span class="badge bg-label-success">Akhlaq</span>
                                @else
                                    <span class="badge bg-label-warning">Kemandirian</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-label-secondary">{{ str_replace('_', ' ', $item->kategori_materi) }}</span>
                            </td>
                            <td>
                                <strong class="text-wrap d-block mb-1">{{ $item->judul }}</strong>
                                @if($item->teks_arab)
                                    <div class="arabic-text-preview text-wrap my-2" style="max-height: 110px; overflow-y: auto;">
                                        {{ $item->teks_arab }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <span class="text-muted text-wrap d-block" style="font-size: 0.85rem;">
                                    {{ $item->deskripsi ?? '-' }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                Tidak ada materi yang ditemukan untuk kriteria filter ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Tampilan Mobile (Kartu Silabus) -->
            <div class="d-block d-md-none p-3 pt-2">
                @forelse($materiList as $index => $item)
                    <div class="mobile-item-card shadow-sm mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                @if($item->pilar === 'ALIM_FAQIH')
                                    <span class="badge bg-label-primary">Alim-Faqih</span>
                                @elseif($item->pilar === 'AKHLAQUL_KARIMAH')
                                    <span class="badge bg-label-success">Akhlaq</span>
                                @else
                                    <span class="badge bg-label-warning">Kemandirian</span>
                                @endif
                                <span class="badge bg-label-secondary ms-1">{{ str_replace('_', ' ', $item->kategori_materi) }}</span>
                            </div>
                            <small class="text-muted fw-bold">#{{ $index + 1 }}</small>
                        </div>

                        <h6 class="fw-bold mb-1 text-dark">{{ $item->judul }}</h6>

                        @if($item->teks_arab)
                            <div class="arabic-text-preview text-wrap my-2" style="font-size: 1.15rem; max-height: 120px; overflow-y: auto;">
                                {{ $item->teks_arab }}
                            </div>
                        @endif

                        @if($item->deskripsi)
                            <small class="text-muted d-block mt-2">{{ $item->deskripsi }}</small>
                        @endif
                    </div>
                @empty
                    <div class="text-center py-4 text-muted">
                        <i class="bx bx-book-open fs-2 mb-2 d-block"></i>
                        Tidak ada materi yang ditemukan untuk kriteria filter ini.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

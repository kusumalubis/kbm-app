@extends('layouts.app')

@section('title', 'Capaian Kurikulum - ' . $generus->nama_lengkap)

@section('content')
<div class="mb-3 d-flex justify-content-between align-items-center">
    @if(request('from_paket') || !empty($fromPaket))
        <a href="{{ route('guru.progres.kelas', request('from_paket') ?? $fromPaket->id) }}" class="btn btn-sm btn-secondary d-inline-flex align-items-center">
            <i class="bx bx-arrow-back me-1"></i> Kembali
        </a>
    @else
        <a href="{{ route('guru.progres.index') }}" class="btn btn-sm btn-secondary d-inline-flex align-items-center">
            <i class="bx bx-arrow-back me-1"></i> Kembali
        </a>
    @endif
    <div>
        <a href="{{ route('guru.bacaan.show', $generus->id) }}" class="btn btn-sm btn-primary">
            <i class="bx bx-book-reader me-1"></i> Simakan Bacaan ({{ $generus->posisi_bacaan_aktif }})
        </a>
    </div>
</div>

<!-- Header Info Generus & Pemilih Riwayat Semester -->
<div class="card mb-4 border-top border-primary border-3">
    <div class="card-body">
        <div class="row align-items-center g-3">
            <div class="col-md-6 col-12">
                <div class="d-flex align-items-center">
                    <div class="avatar avatar-md me-3">
                        <span class="avatar-initial rounded-circle {{ $generus->jenis_kelamin == 'L' ? 'bg-label-info' : 'bg-label-danger' }} fs-4">
                            {{ strtoupper(substr($generus->nama_lengkap, 0, 1)) }}
                        </span>
                    </div>
                    <div>
                        <h4 class="card-title mb-1 text-primary fw-bold">{{ $generus->nama_lengkap }}</h4>
                        <div class="text-muted small">
                            NISN: <strong>{{ $generus->nisn ?? '-' }}</strong> &bull;
                            Jenjang Aktif: <span class="badge bg-label-primary">{{ $generus->tingkatKelas->nama }}</span> &bull;
                            Bacaan: <a href="{{ route('guru.bacaan.show', $generus->id) }}" class="badge bg-label-info text-decoration-none" title="Buka Simakan"><i class="bx bx-book-reader me-1"></i>{{ $generus->posisi_bacaan_aktif }}</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-12">
                <!-- Dropdown Pemilih Semester / Riwayat Jenjang -->
                <form method="GET" action="{{ route('guru.progres.show', $generus->id) }}" class="row g-2 align-items-center justify-content-md-end">
                    @if(request('from_paket') || !empty($fromPaket))
                        <input type="hidden" name="from_paket" value="{{ request('from_paket') ?? $fromPaket->id }}">
                    @endif
                    <div class="col-12 col-sm-auto">
                        <label class="form-label mb-0 fw-semibold text-secondary">
                            <i class="bx bx-book-reader me-1"></i> Pilih Semester / Jenjang:
                        </label>
                    </div>
                    <div class="col-12 col-sm-auto" style="min-width: 240px; max-width: 100%;">
                        <select name="tingkat_kelas_id" class="form-select form-select-sm" onchange="this.form.submit()">
                            @foreach($riwayatJenjang as $rj)
                                <option value="{{ $rj->id }}" {{ $tingkatKelasDipilih->id == $rj->id ? 'selected' : '' }}>
                                    {{ $rj->nama }}
                                    @if($rj->is_aktif)
                                        (Sedang Ditempuh)
                                    @elseif($rj->persen >= 100)
                                        (Riwayat - Lulus 100%)
                                    @elseif($rj->lulus > 0)
                                        (Riwayat - {{ $rj->persen }}%)
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </div>
                </form>
            </div>
        </div>

        <hr class="my-3">

        <!-- Progress Bar & Status Jenjang Terpilih -->
        <div class="row align-items-center g-3">
            <div class="col-md-8 col-12">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <div>
                        <span class="fw-bold text-dark">Target Capaian: {{ $tingkatKelasDipilih->nama }}</span>
                        @if($tingkatKelasDipilih->id == $generus->tingkat_kelas_id)
                            <span class="badge bg-label-success ms-1"><i class="bx bx-check-circle me-1"></i>Semester Aktif</span>
                        @else
                            <span class="badge bg-label-warning ms-1"><i class="bx bx-history me-1"></i>Riwayat Semester Sebelumnya</span>
                        @endif
                    </div>
                    <span class="fw-bold {{ $persentase >= 100 ? 'text-success' : 'text-primary' }}">
                        {{ $totalLulus }} dari {{ $totalMateri }} Materi Selesai ({{ $persentase }}%)
                    </span>
                </div>
                <div class="progress" style="height: 10px;">
                    <div class="progress-bar {{ $persentase >= 100 ? 'bg-success' : ($persentase >= 50 ? 'bg-primary' : 'bg-warning') }}"
                         role="progressbar"
                         style="width: {{ $persentase }}%"
                         aria-valuenow="{{ $persentase }}"
                         aria-valuemin="0"
                         aria-valuemax="100">
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-12 text-md-end">
                <div class="d-inline-flex gap-2">
                    <div class="border rounded p-2 text-center bg-light" style="min-width: 85px;">
                        <small class="text-muted d-block" style="font-size: 0.7rem;">TARGET</small>
                        <h5 class="mb-0 fw-bold">{{ $totalMateri }}</h5>
                    </div>
                    <div class="border rounded p-2 text-center bg-light" style="min-width: 85px;">
                        <small class="text-success d-block fw-semibold" style="font-size: 0.7rem;">LULUS</small>
                        <h5 class="mb-0 fw-bold text-success">{{ $totalLulus }}</h5>
                    </div>
                    <div class="border rounded p-2 text-center bg-light" style="min-width: 85px;">
                        <small class="text-secondary d-block" style="font-size: 0.7rem;">BELUM</small>
                        <h5 class="mb-0 fw-bold text-secondary">{{ max(0, $totalMateri - $totalLulus) }}</h5>
                    </div>
                </div>
            </div>
        </div>

        @if($tingkatKelasDipilih->id != $generus->tingkat_kelas_id)
        <div class="alert alert-warning py-2 px-3 mt-3 mb-0 d-flex align-items-center" role="alert">
            <i class="bx bx-info-circle fs-5 me-2"></i>
            <small>
                Anda sedang membuka <strong>Arsip Riwayat Capaian Semester Lalu ({{ $tingkatKelasDipilih->nama }})</strong>.
                Seluruh penilaian dan tanggal kelulusan generus pada semester ini tetap tersimpan utuh dan dapat ditinjau kembali.
            </small>
        </div>
        @endif
    </div>
</div>

<!-- Nav Tabs Per Pilar PPG -->
<div class="nav-align-top mb-4">
    <ul class="nav nav-tabs nav-tabs-mobile-scroll" role="tablist">
        <li class="nav-item">
            <button type="button" class="nav-link active px-3" role="tab" data-bs-toggle="tab" data-bs-target="#tab-alim-faqih">
                <i class="tf-icons bx bx-book me-1"></i> I. ALIM - FAQIH
            </button>
        </li>
        <li class="nav-item">
            <button type="button" class="nav-link px-3" role="tab" data-bs-toggle="tab" data-bs-target="#tab-akhlaq">
                <i class="tf-icons bx bx-smile me-1"></i> II. AKHLAQUL KARIMAH
            </button>
        </li>
        <li class="nav-item">
            <button type="button" class="nav-link px-3" role="tab" data-bs-toggle="tab" data-bs-target="#tab-kemandirian">
                <i class="tf-icons bx bx-run me-1"></i> III. KEMANDIRIAN
            </button>
        </li>
    </ul>

    <div class="tab-content">
        @foreach(['ALIM_FAQIH' => 'tab-alim-faqih active', 'AKHLAQUL_KARIMAH' => 'tab-akhlaq', 'KEMANDIRIAN' => 'tab-kemandirian'] as $pilarKey => $tabId)
        <div class="tab-pane fade show {{ $tabId }}" id="{{ explode(' ', $tabId)[0] }}" role="tabpanel">
            @php
                $filteredMateri = $materiList->where('pilar', $pilarKey);
                $no = 1;
            @endphp

            <!-- Tampilan Desktop (Tabel) -->
            <div class="table-responsive d-none d-md-block">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 5%">No</th>
                            <th style="width: 20%">Kategori</th>
                            <th style="width: 40%">Target Materi Kurikulum</th>
                            <th style="width: 15%">Status</th>
                            <th style="width: 20%">Aksi Ustadz</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($filteredMateri as $materi)
                            @php
                                $prog = $progresMap[$materi->id] ?? null;
                                $isLulus = $prog ? $prog->is_lulus : false;
                            @endphp
                            <tr>
                                <td>{{ $no++ }}</td>
                                <td><span class="badge bg-label-info">{{ str_replace('_', ' ', $materi->kategori_materi) }}</span></td>
                                <td>
                                    <strong class="d-block">{{ $materi->judul }}</strong>
                                    @if($materi->teks_arab)
                                        <div class="arabic-text-preview text-wrap my-2" style="font-size: 1.25rem; max-height: 100px; overflow-y: auto;">
                                            {{ $materi->teks_arab }}
                                        </div>
                                    @endif
                                    <small class="text-muted d-block">{!! $materi->deskripsi !!}</small>
                                </td>
                                <td>
                                    @if($isLulus)
                                        <span class="badge bg-success"><i class="bx bx-check"></i> Lulus</span>
                                        <div class="text-muted" style="font-size: 0.75rem;">
                                            {{ \Carbon\Carbon::parse($prog->tgl_lulus)->format('d/m/Y') }}
                                        </div>
                                        @if($prog->verifikator)
                                            <div class="text-muted fst-italic" style="font-size: 0.7rem;">
                                                Oleh: {{ $prog->verifikator->nama_gelar ?? $prog->verifikator->nama }}
                                            </div>
                                        @endif
                                    @else
                                        <span class="badge bg-secondary">Belum Lulus</span>
                                    @endif
                                </td>
                                <td>
                                    <form action="{{ route('guru.progres.update', [$generus->id, $materi->id]) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        @if($isLulus)
                                            <input type="hidden" name="is_lulus" value="0">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Batalkan kelulusan materi ini">
                                                <i class="bx bx-x me-1"></i> Batal Lulus
                                            </button>
                                        @else
                                            <input type="hidden" name="is_lulus" value="1">
                                            <button type="submit" class="btn btn-sm btn-success" title="Tandai generus telah lulus materi ini">
                                                <i class="bx bx-check me-1"></i> Verifikasi Lulus
                                            </button>
                                        @endif
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    Belum ada target materi kurikulum untuk pilar ini pada jenjang <strong>{{ $tingkatKelasDipilih->nama }}</strong>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Tampilan Mobile (Kartu Ceklis Ramah Jari) -->
            <div class="d-block d-md-none">
                @php $noMob = 1; @endphp
                @forelse($filteredMateri as $materi)
                    @php
                        $prog = $progresMap[$materi->id] ?? null;
                        $isLulus = $prog ? $prog->is_lulus : false;
                    @endphp
                    <div class="mobile-item-card shadow-sm mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-label-info">{{ str_replace('_', ' ', $materi->kategori_materi) }}</span>
                            @if($isLulus)
                                <span class="badge bg-success"><i class="bx bx-check me-1"></i>Lulus</span>
                            @else
                                <span class="badge bg-secondary">Belum Lulus</span>
                            @endif
                        </div>

                        <h6 class="fw-bold mb-1 text-dark">{{ $noMob++ }}. {{ $materi->judul }}</h6>

                        @if($materi->teks_arab)
                            <div class="arabic-text-preview text-wrap my-2" style="font-size: 1.15rem; max-height: 120px; overflow-y: auto;">
                                {{ $materi->teks_arab }}
                            </div>
                        @endif

                        @if($materi->deskripsi)
                            <small class="text-muted d-block mb-2">{!! $materi->deskripsi !!}</small>
                        @endif

                        @if($isLulus)
                            <div class="p-2 bg-light rounded small mb-2">
                                <span class="text-muted">Tanggal Lulus: <strong>{{ \Carbon\Carbon::parse($prog->tgl_lulus)->translatedFormat('d M Y') }}</strong></span>
                                @if($prog->verifikator)
                                    <div class="text-muted fst-italic">Penguji: {{ $prog->verifikator->nama_gelar ?? $prog->verifikator->nama }}</div>
                                @endif
                            </div>
                        @endif

                        <!-- Tombol Aksi Sentuh Cepat -->
                        <form action="{{ route('guru.progres.update', [$generus->id, $materi->id]) }}" method="POST">
                            @csrf
                            @method('PUT')
                            @if($isLulus)
                                <input type="hidden" name="is_lulus" value="0">
                                <button type="submit" class="btn btn-outline-danger w-100 py-2 d-flex align-items-center justify-content-center">
                                    <i class="bx bx-x me-1 fs-5"></i> Batalkan Status Lulus
                                </button>
                            @else
                                <input type="hidden" name="is_lulus" value="1">
                                <button type="submit" class="btn btn-success w-100 py-2 d-flex align-items-center justify-content-center fw-semibold">
                                    <i class="bx bx-check me-1 fs-5"></i> Verifikasi Lulus
                                </button>
                            @endif
                        </form>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted">
                        <i class="bx bx-book-open fs-2 mb-2 d-block"></i>
                        Belum ada target materi kurikulum untuk pilar ini pada jenjang <strong>{{ $tingkatKelasDipilih->nama }}</strong>.
                    </div>
                @endforelse
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection

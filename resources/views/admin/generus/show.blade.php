@extends('layouts.app')

@php
    $item = $generus ?? $santri;
@endphp

@section('title', 'Detail Generus: ' . $item->nama_lengkap)

@section('content')
<div class="mb-3 d-flex justify-content-between align-items-center">
    <a href="{{ route('admin.generus.index') }}" class="btn btn-sm btn-secondary">
        <i class="bx bx-arrow-back me-1"></i> Kembali
    </a>
    <div>
        <a href="{{ route('admin.generus.edit', $item->id) }}" class="btn btn-sm btn-warning">
            <i class="bx bx-edit-alt me-1"></i> Ubah Data
        </a>
    </div>
</div>

<div class="row">
    <!-- Profil & Info Generus -->
    <div class="col-md-5 mb-4">
        <div class="card mb-4">
            <div class="card-body text-center">
                <div class="avatar avatar-xl mx-auto mb-3">
                    <span class="avatar-initial rounded-circle fs-2 {{ $item->jenis_kelamin == 'L' ? 'bg-label-info' : 'bg-label-danger' }}">
                        {{ strtoupper(substr($item->nama_lengkap, 0, 1)) }}
                    </span>
                </div>
                <h4 class="mb-1">{{ $item->nama_lengkap }}</h4>
                <p class="text-muted mb-2">NISN: <span class="font-monospace fw-bold">{{ $item->nisn ?? '-' }}</span></p>
                <div>
                    @if($item->is_active)
                        <span class="badge bg-label-success">Generus Aktif</span>
                    @else
                        <span class="badge bg-label-secondary">Non-Aktif</span>
                    @endif

                    @if($item->jenis_kelamin == 'L')
                        <span class="badge bg-label-info ms-1">Laki-laki (Putra)</span>
                    @else
                        <span class="badge bg-label-danger ms-1">Perempuan (Putri)</span>
                    @endif
                </div>
            </div>
            <div class="card-body border-top">
                <h6 class="fw-bold mb-3">Data Penempatan & Kontak</h6>
                <dl class="row mb-0">
                    <dt class="col-sm-5 text-muted">Jenjang Saat Ini:</dt>
                    <dd class="col-sm-7 fw-bold text-primary">{{ $item->tingkatKelas?->nama ?? '-' }} ({{ $item->tingkatKelas?->kategori ?? '-' }})</dd>

                    <dt class="col-sm-5 text-muted">Jenjang Awal Masuk:</dt>
                    <dd class="col-sm-7 fw-semibold text-secondary">{{ $item->tingkatKelasAwal?->nama ?? $item->tingkatKelas?->nama ?? '-' }}</dd>

                    <dt class="col-sm-5 text-muted">Posisi Bacaan:</dt>
                    <dd class="col-sm-7 fw-bold text-success">
                        <i class="bx bx-book-reader me-1"></i>{{ $item->posisi_bacaan_aktif }}
                    </dd>

                    <dt class="col-sm-5 text-muted">Orang Tua / Wali:</dt>
                    <dd class="col-sm-7">{{ $item->orangTua?->nama_gelar ?? $item->orangTua?->nama ?? 'Belum Ditautkan' }}</dd>

                    @if($item->orangTua)
                    <dt class="col-sm-5 text-muted">Email Wali:</dt>
                    <dd class="col-sm-7 font-monospace small">{{ $item->orangTua->email }}</dd>
                    @endif
                </dl>
            </div>
        </div>

        <!-- Form Naikkan Tingkat Kelas -->
        <div class="card">
            <div class="card-header border-bottom">
                <h6 class="card-title mb-0">Promosi / Naikkan Jenjang Materi</h6>
            </div>
            <div class="card-body pt-3">
                <form action="{{ route('admin.generus.naikTingkat', $item->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Jenjang Baru</label>
                        <select name="tingkat_kelas_id" class="form-select" required>
                            @foreach($tingkatKelasList as $kelas)
                                <option value="{{ $kelas->id }}" {{ $item->tingkat_kelas_id == $kelas->id ? 'selected' : '' }}>
                                    {{ $kelas->nama }} ({{ $kelas->kategori }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-outline-primary btn-sm w-100" onclick="return confirm('Apakah Anda yakin ingin memindahkan/menaikan jenjang materi generus ini?');">
                        <i class="bx bx-upvote me-1"></i> Perbarui Jenjang Materi
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Akademik, Paket Kelas, & Capaian Materi -->
    <div class="col-md-7 mb-4">
        <!-- Card Capaian Silabus -->
        <div class="card mb-4">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom">
                <div>
                    <h5 class="card-title mb-0">Capaian Materi Kurikulum PPG</h5>
                    <small class="text-muted">Target jenjang: <strong>{{ $tingkatKelasDipilih->nama }}</strong></small>
                </div>
                <div>
                    <form method="GET" action="{{ route('admin.generus.show', $item->id) }}" class="d-flex align-items-center gap-1">
                        <select name="tingkat_kelas_id" class="form-select form-select-sm" onchange="this.form.submit()" style="min-width: 200px;">
                            @foreach($riwayatJenjang as $rj)
                                <option value="{{ $rj->id }}" {{ $tingkatKelasDipilih->id == $rj->id ? 'selected' : '' }}>
                                    {{ $rj->nama }}
                                    @if($rj->is_aktif)
                                        (Aktif)
                                    @elseif($rj->persen >= 100)
                                        (Lulus 100%)
                                    @elseif($rj->lulus > 0)
                                        ({{ $rj->persen }}%)
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
            </div>
            <div class="card-body pt-3">
                @if($tingkatKelasDipilih->id != $item->tingkat_kelas_id)
                <div class="alert alert-warning py-1 px-2 small mb-2 d-flex align-items-center">
                    <i class="bx bx-history me-1"></i> Anda sedang melihat <strong>Riwayat Capaian Semester Lalu ({{ $tingkatKelasDipilih->nama }})</strong>
                </div>
                @endif

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Status Kelulusan Materi:</span>
                    <span class="fw-bold text-success">{{ $lulusCount }} dari {{ $totalMateri }} Materi Lulus ({{ $persentase }}%)</span>
                </div>
                <div class="progress mb-3" style="height: 12px;">
                    <div class="progress-bar {{ $persentase >= 100 ? 'bg-success' : 'bg-primary' }} progress-bar-striped progress-bar-animated" role="progressbar" style="width: {{ $persentase }}%;" aria-valuenow="{{ $persentase }}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>

                <!-- Ringkasan Riwayat Seluruh Jenjang -->
                <div class="p-2 bg-light rounded border mb-3">
                    <small class="fw-bold d-block text-secondary mb-1">Ikhtisar Kelulusan per Semester:</small>
                    <div class="row g-1">
                        @foreach($riwayatJenjang as $rj)
                        <div class="col-sm-6 col-12">
                            <div class="d-flex justify-content-between align-items-center p-1 px-2 border rounded bg-white" style="font-size: 0.75rem;">
                                <span class="text-truncate me-1" title="{{ $rj->nama }}">
                                    @if($rj->is_aktif)
                                        <i class="bx bx-chevron-right text-primary fw-bold"></i>
                                    @endif
                                    {{ $rj->nama }}
                                </span>
                                <span class="badge {{ $rj->persen >= 100 ? 'bg-label-success' : ($rj->is_aktif ? 'bg-label-primary' : 'bg-label-secondary') }}">
                                    {{ $rj->persen }}% ({{ $rj->lulus }}/{{ $rj->total }})
                                </span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('guru.progres.show', $item->id) }}?tingkat_kelas_id={{ $tingkatKelasDipilih->id }}" class="btn btn-sm btn-outline-primary">
                        <i class="bx bx-check-double me-1"></i> Buka Lembar Ceklis Materi
                    </a>
                </div>
            </div>
        </div>

        <!-- Card Paket Kelas / Rombel Presensi -->
        <div class="card">
            <div class="card-header border-bottom">
                <h5 class="card-title mb-0">Paket Kelas (Rombel) yang Diikuti</h5>
                <small class="text-muted">Sesi kelompok belajar mengajar presensi generus</small>
            </div>
            <div class="card-body pt-3">
                @if($item->paketKelas->isNotEmpty())
                    <div class="list-group list-group-flush">
                        @foreach($item->paketKelas as $paket)
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <div>
                                <h6 class="mb-0 fw-bold">{{ $paket->nama }}</h6>
                                <small class="text-muted">
                                    Tipe: {{ $paket->tipe }} | Sesi: {{ $paket->sesi }} | Periode: {{ $paket->tahun_ajaran }} ({{ $paket->semester }})
                                </small>
                            </div>
                            <span class="badge bg-label-info">
                                {{ $paket->guru?->nama_gelar ?? $paket->guru?->nama ?? 'Pengajar Belum Ditentukan' }}
                            </span>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4 text-muted">
                        <i class="bx bx-layer-minus fs-1 mb-2 d-block"></i>
                        Generus ini belum dimasukkan ke Paket Kelas presensi mana pun.
                        <div class="mt-2">
                            <a href="{{ route('admin.paket-kelas.index') }}" class="btn btn-sm btn-outline-primary">
                                Kelola di Paket Kelas
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection


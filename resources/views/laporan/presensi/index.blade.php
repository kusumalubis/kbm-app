@extends('layouts.app')

@section('title', 'Rekap Presensi Bulanan - ' . $labelBulan)

@section('content')
<!-- Header & Filter Bulan -->
<div class="row align-items-center mb-4 g-3">
    <div class="col-md-6 col-12">
        <h4 class="fw-bold mb-1">
            <span class="text-muted fw-light">Laporan /</span> Rekap Presensi Bulanan
        </h4>
        <p class="text-muted mb-0">
            Monitoring tingkat kehadiran generus per paket kelas pada periode <strong>{{ $labelBulan }}</strong>
        </p>
    </div>
    <div class="col-md-6 col-12">
        <div class="card shadow-none border bg-white">
            <div class="card-body p-2">
                <form method="GET" action="{{ route('laporan.presensi.index') }}" class="row g-2 align-items-center">
                    <div class="col-auto">
                        <label class="form-label mb-0 fw-semibold text-secondary">
                            <i class="bx bx-calendar me-1"></i> Pilih Bulan:
                        </label>
                    </div>
                    <div class="col">
                        <select name="bulan" class="form-select form-select-sm" onchange="this.form.submit()">
                            @foreach($daftarPilihanBulan as $val => $lbl)
                                <option value="{{ $val }}" {{ $bulanDipilih == $val ? 'selected' : '' }}>
                                    {{ $lbl }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-auto">
                        <noscript>
                            <button type="submit" class="btn btn-sm btn-primary">Tampilkan</button>
                        </noscript>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Kartu Statistik Rangkuman Eksekutif KBM -->
<div class="row mb-4 g-3">
    <!-- 1. Rata-rata Kehadiran Global -->
    <div class="col-lg-3 col-sm-6 col-12">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="avatar flex-shrink-0">
                        <span class="avatar-initial rounded bg-label-success">
                            <i class="bx bx-pie-chart-alt-2 fs-4"></i>
                        </span>
                    </div>
                    <span class="badge {{ $rataRataKbm >= 80 ? 'bg-label-success' : ($rataRataKbm >= 60 ? 'bg-label-warning' : 'bg-label-danger') }} rounded-pill">
                        Periode {{ $labelBulan }}
                    </span>
                </div>
                <div class="mt-3">
                    <span class="fw-semibold d-block text-muted">Rata-rata Kehadiran</span>
                    <h3 class="card-title mb-1 text-success">{{ $rataRataKbm }}%</h3>
                    <small class="text-muted">Total kehadiran seluruh paket</small>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Total Sesi Pertemuan -->
    <div class="col-lg-3 col-sm-6 col-12">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="avatar flex-shrink-0">
                        <span class="avatar-initial rounded bg-label-primary">
                            <i class="bx bx-calendar-event fs-4"></i>
                        </span>
                    </div>
                    <span class="badge bg-label-primary rounded-pill">Terlaksana</span>
                </div>
                <div class="mt-3">
                    <span class="fw-semibold d-block text-muted">Total Sesi KBM</span>
                    <h3 class="card-title mb-1 text-primary">{{ $totalSesiKbm }} Sesi</h3>
                    <small class="text-muted">Pertemuan ngaji di bulan ini</small>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. Rincian Absensi Total -->
    <div class="col-lg-3 col-sm-6 col-12">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="avatar flex-shrink-0">
                        <span class="avatar-initial rounded bg-label-info">
                            <i class="bx bx-user-check fs-4"></i>
                        </span>
                    </div>
                    <span class="badge bg-label-info rounded-pill">{{ $totalCatatanKbm }} Catatan</span>
                </div>
                <div class="mt-3">
                    <span class="fw-semibold d-block text-muted">Akumulasi Generus</span>
                    <div class="d-flex flex-wrap gap-2 mt-2">
                        <span class="badge bg-success" title="Total Hadir">{{ $totalHadirKbm }} Hadir</span>
                        <span class="badge bg-warning text-dark" title="Izin & Sakit">{{ $totalIzinKbm + $totalSakitKbm }} I/S</span>
                        <span class="badge bg-danger" title="Total Alfa">{{ $totalAlfaKbm }} Alfa</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. Paket Terbaik -->
    <div class="col-lg-3 col-sm-6 col-12">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="avatar flex-shrink-0">
                        <span class="avatar-initial rounded bg-label-warning">
                            <i class="bx bx-trophy fs-4"></i>
                        </span>
                    </div>
                    <span class="badge bg-label-warning rounded-pill">Terdisiplin</span>
                </div>
                <div class="mt-3">
                    <span class="fw-semibold d-block text-muted">Kehadiran Tertinggi</span>
                    @if($paketTertinggi && $paketTertinggi->total_sesi > 0)
                        <h5 class="card-title mb-0 text-truncate text-dark fw-bold" title="{{ $paketTertinggi->paket->nama }}">
                            {{ $paketTertinggi->paket->nama }}
                        </h5>
                        <small class="text-success fw-bold">{{ $paketTertinggi->persentase }}% Kehadiran</small>
                    @else
                        <h6 class="card-title mb-0 text-muted">-</h6>
                        <small class="text-muted">Belum ada sesi tercatat</small>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Komparasi Rekap Seluruh Paket Kelas -->
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom">
        <div>
            <h5 class="card-title mb-0">Persentase Kehadiran Tiap Paket Kelas</h5>
            <small class="text-muted">Data rekapitulasi kehadiran berdasarkan sesi KBM yang terlaksana pada periode <strong>{{ $labelBulan }}</strong></small>
        </div>
        <span class="badge bg-label-secondary">{{ $rekapPaket->count() }} Paket Kelas Terdaftar</span>
    </div>

    <!-- Tampilan Desktop (Tabel) -->
    <div class="table-responsive text-nowrap d-none d-md-block">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 5%">No</th>
                    <th>Nama Paket Kelas</th>
                    <th>Jadwal Sesi</th>
                    <th>Guru Pengampu</th>
                    <th class="text-center">Generus</th>
                    <th class="text-center">Pertemuan (Sesi)</th>
                    <th class="text-center">Rincian (H / I / S / A)</th>
                    <th style="width: 22%">Persentase Kehadiran</th>
                    <th style="width: 10%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rekapPaket as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <strong class="text-dark">{{ $item->paket->nama }}</strong>
                        <div class="small text-muted">
                            <span class="badge bg-label-secondary font-monospace">{{ $item->paket->tipe }}</span>
                            {{ $item->paket->tahun_ajaran }} ({{ $item->paket->semester }})
                        </div>
                    </td>
                    <td>
                        @if($item->paket->sesi == 'Malam')
                            <span class="badge bg-label-dark"><i class="bx bx-moon me-1"></i>Malam</span>
                        @elseif($item->paket->sesi == 'Sore')
                            <span class="badge bg-label-warning"><i class="bx bx-sun me-1"></i>Sore</span>
                        @else
                            <span class="badge bg-label-info"><i class="bx bx-sun me-1"></i>Pagi</span>
                        @endif
                    </td>
                    <td>
                        @if($item->paket->guru)
                            <span class="fw-semibold">{{ $item->paket->guru->nama_gelar ?? $item->paket->guru->nama }}</span>
                        @else
                            <span class="text-muted fst-italic">Belum di-assign</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <span class="badge bg-label-info">{{ $item->total_generus ?? $item->total_santri }} Generus</span>
                    </td>
                    <td class="text-center">
                        @if($item->total_sesi > 0)
                            <span class="badge bg-label-primary fs-6">{{ $item->total_sesi }} Kali</span>
                        @else
                            <span class="badge bg-label-secondary">0 Sesi</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($item->total_catatan > 0)
                            <div class="d-inline-flex gap-1">
                                <span class="badge bg-success" title="Hadir">{{ $item->hadir }}</span>
                                <span class="badge bg-info" title="Izin">{{ $item->izin }}</span>
                                <span class="badge bg-warning" title="Sakit">{{ $item->sakit }}</span>
                                <span class="badge bg-danger" title="Alfa">{{ $item->alfa }}</span>
                            </div>
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>
                    <td>
                        @if($item->total_sesi > 0)
                            <div class="d-flex align-items-center">
                                <div class="progress w-100 me-2" style="height: 10px;">
                                    <div class="progress-bar {{ $item->persentase >= 80 ? 'bg-success' : ($item->persentase >= 60 ? 'bg-warning' : 'bg-danger') }}"
                                         role="progressbar"
                                         style="width: {{ $item->persentase }}%"
                                         aria-valuenow="{{ $item->persentase }}"
                                         aria-valuemin="0"
                                         aria-valuemax="100">
                                    </div>
                                </div>
                                <span class="fw-bold {{ $item->persentase >= 80 ? 'text-success' : ($item->persentase >= 60 ? 'text-warning' : 'text-danger') }}" style="min-width: 45px;">
                                    {{ $item->persentase }}%
                                </span>
                            </div>
                        @else
                            <span class="badge bg-label-secondary">Belum ada data KBM</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <a href="{{ route('laporan.presensi.detail', ['paketKelas' => $item->paket->id, 'bulan' => $bulanDipilih]) }}"
                           class="btn btn-sm btn-outline-primary"
                           title="Lihat Detail Presensi Paket Ini">
                            <i class="bx bx-search-alt-2 me-1"></i> Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center py-5 text-muted">
                        <i class="bx bx-info-circle fs-1 mb-2 d-block text-secondary"></i>
                        Belum ada Paket Kelas yang terdaftar dalam sistem.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Tampilan Mobile (Kartu Rekapitulasi) -->
    <div class="d-block d-md-none p-3 pt-2">
        @forelse($rekapPaket as $index => $item)
            <div class="mobile-item-card shadow-sm mb-3">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <h6 class="fw-bold mb-1 text-primary">{{ $item->paket->nama }}</h6>
                        <small class="text-muted">{{ $item->paket->tahun_ajaran }} ({{ $item->paket->semester }})</small>
                    </div>
                    <span class="badge bg-label-info">{{ $item->total_generus ?? $item->total_santri }} Generus</span>
                </div>

                <div class="d-flex flex-wrap gap-1 mb-2">
                    <span class="badge bg-label-secondary font-monospace">{{ $item->paket->tipe }}</span>
                    @if($item->paket->sesi == 'Malam')
                        <span class="badge bg-label-dark"><i class="bx bx-moon me-1"></i>Malam</span>
                    @elseif($item->paket->sesi == 'Sore')
                        <span class="badge bg-label-warning"><i class="bx bx-sun me-1"></i>Sore</span>
                    @else
                        <span class="badge bg-label-info"><i class="bx bx-sun me-1"></i>Pagi</span>
                    @endif
                    <span class="badge bg-label-primary">{{ $item->total_sesi }} Sesi</span>
                </div>

                <div class="p-2 bg-light rounded mb-2">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <small class="text-muted">Kehadiran Kelas:</small>
                        <strong class="{{ $item->persentase >= 80 ? 'text-success' : ($item->persentase >= 60 ? 'text-warning' : 'text-danger') }}">
                            {{ $item->persentase }}%
                        </strong>
                    </div>
                    <div class="progress mb-2" style="height: 8px;">
                        <div class="progress-bar {{ $item->persentase >= 80 ? 'bg-success' : ($item->persentase >= 60 ? 'bg-warning' : 'bg-danger') }}"
                             style="width: {{ $item->persentase }}%;"></div>
                    </div>

                    @if($item->total_catatan > 0)
                        <div class="d-flex justify-content-between text-center pt-1 border-top small">
                            <span class="text-success fw-bold">{{ $item->hadir }} Hadir</span>
                            <span class="text-info">{{ $item->izin }} Izin</span>
                            <span class="text-warning text-dark">{{ $item->sakit }} Sakit</span>
                            <span class="text-danger">{{ $item->alfa }} Alfa</span>
                        </div>
                    @endif
                </div>

                <a href="{{ route('laporan.presensi.detail', ['paketKelas' => $item->paket->id, 'bulan' => $bulanDipilih]) }}"
                   class="btn btn-outline-primary btn-sm w-100 py-2 d-flex align-items-center justify-content-center fw-semibold">
                    <i class="bx bx-search-alt-2 me-1 fs-5"></i> Buka Rekap Detail Kelas
                </a>
            </div>
        @empty
            <div class="text-center py-4 text-muted">
                <i class="bx bx-info-circle fs-2 mb-2 d-block"></i>
                Belum ada Paket Kelas yang terdaftar dalam sistem.
            </div>
        @endforelse
    </div>

    <div class="card-footer bg-light py-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
        <small class="text-muted">
            <i class="bx bx-info-circle me-1"></i> Keterangan Persentase:
            <span class="text-success fw-bold ms-1">≥ 80% (Sangat Baik)</span> &bull;
            <span class="text-warning fw-bold ms-1">60% - 79% (Cukup)</span> &bull;
            <span class="text-danger fw-bold ms-1">&lt; 60% (Perlu Perhatian)</span>
        </small>
        <small class="text-muted">
            Dihitung dari rasio kehadiran generus terhadap seluruh sesi pertemuan yang terlaksana pada periode ini.
        </small>
    </div>
</div>
@endsection


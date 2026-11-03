@extends('layouts.app')

@section('title', 'Daftar Paket Kelas Presensi')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5 class="mb-0">Presensi Paket Kelas</h5>
                    <small class="text-muted">Kelola sesi presensi dan pantau kehadiran generus</small>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('laporan.presensi.index') }}" class="btn btn-sm btn-outline-primary">
                        <i class="bx bx-bar-chart-alt-2 me-1"></i> Rekap Presensi Bulanan
                    </a>
                </div>
            </div>
            <!-- Tampilan Desktop (Tabel) -->
            <div class="table-responsive text-nowrap d-none d-md-block">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Paket Kelas</th>
                            <th>Tipe Paket</th>
                            <th>Jadwal Rutin</th>
                            <th>Status Hari Ini</th>
                            <th>Jumlah Generus</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @forelse($paketKelasList as $index => $paket)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <strong>{{ $paket->nama }}</strong>
                                <small class="d-block text-muted">{{ $paket->tahun_ajaran }}</small>
                            </td>
                            <td>
                                <span class="badge bg-label-info">{{ $paket->tipe }}</span>
                            </td>
                            <td>
                                @if($paket->sesi == 'Malam')
                                    <span class="badge bg-label-dark"><i class="bx bx-moon me-1"></i>Malam</span>
                                @elseif($paket->sesi == 'Sore')
                                    <span class="badge bg-label-warning"><i class="bx bx-sun me-1"></i>Sore</span>
                                @else
                                    <span class="badge bg-label-info"><i class="bx bx-sun me-1"></i>Pagi</span>
                                @endif
                                <small class="d-block text-muted mt-1">{{ $paket->jam_belajar ?? 'Rutin' }}</small>
                            </td>
                            <td>
                                @if($paket->sudah_presensi_hari_ini)
                                    <span class="badge bg-label-success d-inline-flex align-items-center">
                                        <i class="bx bx-check-circle me-1"></i> Terisi
                                    </span>
                                    @if($paket->kehadiran_hari_ini?->format_jam_belajar)
                                        <small class="d-block text-muted" style="font-size: 0.72rem;">{{ $paket->kehadiran_hari_ini->format_jam_belajar }}</small>
                                    @endif
                                @else
                                    <span class="badge bg-label-danger d-inline-flex align-items-center">
                                        <i class="bx bx-time me-1"></i> Belum Diisi
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-label-success">{{ $paket->anggota_count }} Generus</span>
                            </td>
                            <td>
                                <div class="d-flex gap-1 flex-wrap">
                                    <a href="{{ route('guru.presensi.create', $paket->id) }}" class="btn btn-sm {{ $paket->sudah_presensi_hari_ini ? 'btn-outline-primary' : 'btn-primary' }}">
                                        <i class="bx bx-check-square me-1"></i> {{ $paket->sudah_presensi_hari_ini ? 'Edit Presensi' : 'Input Presensi' }}
                                    </a>
                                    <a href="{{ route('guru.presensi.bacaan', $paket->id) }}" class="btn btn-sm btn-info">
                                        <i class="bx bx-book-reader me-1"></i> Log Bacaan
                                    </a>
                                    <a href="{{ route('guru.presensi.rekap', $paket->id) }}" class="btn btn-sm btn-outline-info">
                                        <i class="bx bx-bar-chart-alt-2 me-1"></i> Rekap
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <p class="text-muted mb-0">Belum ada Paket Kelas yang ditugaskan kepada akun Anda.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Tampilan Mobile (Kartu Ramah Ponsel) -->
            <div class="d-block d-md-none p-3 pt-1">
                @forelse($paketKelasList as $index => $paket)
                    <div class="mobile-item-card shadow-sm mb-3">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h6 class="fw-bold mb-1 text-primary">{{ $paket->nama }}</h6>
                                <div class="small text-muted">{{ $paket->tahun_ajaran }}</div>
                            </div>
                            <span class="badge bg-label-success">{{ $paket->anggota_count }} Generus</span>
                        </div>

                        <div class="d-flex flex-wrap align-items-center gap-1 mb-3">
                            <span class="badge bg-label-info font-monospace">{{ $paket->tipe }}</span>
                            @if($paket->sesi == 'Malam')
                                <span class="badge bg-label-dark"><i class="bx bx-moon me-1"></i>Sesi Malam</span>
                            @elseif($paket->sesi == 'Sore')
                                <span class="badge bg-label-warning"><i class="bx bx-sun me-1"></i>Sesi Sore</span>
                            @else
                                <span class="badge bg-label-info"><i class="bx bx-sun me-1"></i>Sesi Pagi</span>
                            @endif

                            @if($paket->sudah_presensi_hari_ini)
                                <span class="badge bg-label-success ms-auto">
                                    <i class="bx bx-check-circle me-1"></i> Hari Ini: Terisi
                                </span>
                            @else
                                <span class="badge bg-label-danger ms-auto">
                                    <i class="bx bx-time me-1"></i> Hari Ini: Belum
                                </span>
                            @endif
                        </div>

                        <div class="d-grid gap-2">
                            <a href="{{ route('guru.presensi.create', $paket->id) }}" class="btn {{ $paket->sudah_presensi_hari_ini ? 'btn-outline-primary' : 'btn-primary' }} d-flex align-items-center justify-content-center py-2 fw-semibold">
                                <i class="bx bx-check-square me-2 fs-5"></i> {{ $paket->sudah_presensi_hari_ini ? 'Edit Presensi Hari Ini' : 'Input Presensi Hari Ini' }}
                            </a>
                            <div class="d-flex gap-2">
                                <a href="{{ route('guru.presensi.bacaan', $paket->id) }}" class="btn btn-info flex-fill d-flex align-items-center justify-content-center py-2 fw-semibold">
                                    <i class="bx bx-book-reader me-1 fs-5"></i> Log Bacaan
                                </a>
                                <a href="{{ route('guru.presensi.rekap', $paket->id) }}" class="btn btn-outline-secondary d-flex align-items-center justify-content-center px-3 py-2" title="Rekapitulasi">
                                    <i class="bx bx-bar-chart-alt-2 fs-5"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted">
                        <i class="bx bx-folder-open fs-2 mb-2 d-block"></i>
                        Belum ada Paket Kelas yang ditugaskan kepada akun Anda.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

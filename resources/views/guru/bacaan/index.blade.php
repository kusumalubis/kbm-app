@extends('layouts.app')

@section('title', 'Simakan Bacaan - Pilih Paket Kelas')
@section('hide_global_alert', true)

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="bx bx-book-reader text-info me-2"></i>Jurnal Penyimakan (Tilawaty & Al-Qur'an)
                    </h5>
                    <small class="text-muted">Pilih Paket Kelas untuk mencatat bacaan generus dan memantau penderesan di rumah</small>
                </div>
            </div>

            <!-- Filter Pencarian Paket Kelas -->
            <div class="card-body pb-2 pt-0">
                <form method="GET" action="{{ route('guru.bacaan.index') }}" class="row g-2 align-items-center">
                    <div class="col-12 col-md-5">
                        <div class="input-group input-group-merge">
                            <span class="input-group-text"><i class="bx bx-search"></i></span>
                            <input type="text" name="cari" class="form-control" placeholder="Cari nama kelas atau tipe paket..." value="{{ request('cari') }}">
                        </div>
                    </div>
                    <div class="col-12 col-md-auto d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-filter-alt me-1"></i> Filter
                        </button>
                        @if(request('cari'))
                            <a href="{{ route('guru.bacaan.index') }}" class="btn btn-outline-secondary">Reset</a>
                        @endif
                    </div>
                </form>
            </div>

            @if(session('success'))
                <div class="px-4">
                    <div class="alert alert-success alert-dismissible" role="alert">
                        <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            @endif

            <!-- Tampilan Desktop (Tabel) -->
            <div class="table-responsive text-nowrap d-none d-md-block">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr class="table-light">
                            <th style="width: 50px;">No</th>
                            <th>Nama Paket Kelas</th>
                            <th>Tipe Paket</th>
                            <th>Jadwal Rutin</th>
                            <th>Guru Pengampu</th>
                            <th>Jumlah Generus</th>
                            <th class="text-center" style="width: 180px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @forelse($paketKelasList as $index => $paket)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <strong class="text-dark d-block fs-6">{{ $paket->nama }}</strong>
                                <small class="text-muted">Periode {{ $paket->tahun_ajaran }} (Semester {{ $paket->semester }})</small>
                            </td>
                            <td>
                                <span class="badge bg-label-info font-monospace">{{ $paket->tipe }}</span>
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
                                <div class="d-flex align-items-center">
                                    <i class="bx bx-user-circle me-1 text-primary fs-5"></i>
                                    <span>{{ $paket->guru?->nama_gelar ?? $paket->guru?->nama ?? 'Belum Ditentukan' }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-label-success fs-7 px-2 py-1">
                                    <i class="bx bx-group me-1"></i>{{ $paket->anggota_count }} Santri
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('guru.bacaan.kelas', $paket->id) }}" class="btn btn-sm btn-info px-3 shadow-sm d-inline-flex align-items-center">
                                    <i class="bx bx-book-reader me-1"></i> Buka Simakan Santri
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bx bx-folder-open fs-1 text-muted d-block mb-2"></i>
                                <h6 class="mb-1">Belum Ada Paket Kelas Ditemukan</h6>
                                <p class="small mb-0">Belum ada paket kelas yang ditugaskan kepada akun Anda atau data pencarian tidak cocok.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Tampilan Mobile (Kartu Ramah Ponsel) -->
            <div class="d-block d-md-none p-3 pt-1">
                @forelse($paketKelasList as $index => $paket)
                    <div class="card border shadow-sm mb-3">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <h6 class="fw-bold mb-1 text-primary">{{ $paket->nama }}</h6>
                                    <div class="small text-muted">Periode {{ $paket->tahun_ajaran }} ({{ $paket->semester }})</div>
                                </div>
                                <span class="badge bg-label-success">
                                    <i class="bx bx-group me-1"></i>{{ $paket->anggota_count }} Santri
                                </span>
                            </div>

                            <div class="d-flex flex-wrap align-items-center gap-1 mb-2">
                                <span class="badge bg-label-info font-monospace">{{ $paket->tipe }}</span>
                                @if($paket->sesi == 'Malam')
                                    <span class="badge bg-label-dark"><i class="bx bx-moon me-1"></i>Sesi Malam</span>
                                @elseif($paket->sesi == 'Sore')
                                    <span class="badge bg-label-warning"><i class="bx bx-sun me-1"></i>Sesi Sore</span>
                                @else
                                    <span class="badge bg-label-info"><i class="bx bx-sun me-1"></i>Sesi Pagi</span>
                                @endif
                            </div>

                            <div class="small text-muted mb-3 d-flex align-items-center">
                                <i class="bx bx-user me-1 text-primary"></i>
                                <span>Pengampu: <strong>{{ $paket->guru?->nama_gelar ?? $paket->guru?->nama ?? 'Belum Ditentukan' }}</strong></span>
                            </div>

                            <a href="{{ route('guru.bacaan.kelas', $paket->id) }}" class="btn btn-info w-100 py-2 d-flex align-items-center justify-content-center fw-semibold shadow-xs">
                                <i class="bx bx-book-reader me-1 fs-5"></i>
                                Buka Simakan Santri
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 text-muted">
                        <i class="bx bx-folder-open fs-1 text-muted d-block mb-2"></i>
                        <h6 class="mb-1">Belum Ada Paket Kelas</h6>
                        <p class="small mb-0">Belum ada paket kelas yang ditugaskan kepada akun Anda.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Manajemen Daftar Generus')

@section('content')
@php
    $list = $generusList ?? $santriList;
    $total = $totalGenerus ?? $totalSantri ?? 0;
@endphp
<!-- Header Statistik -->
<div class="row mb-4 g-2">
    <div class="col-6 col-lg-3">
        <div class="card card-border-shadow-primary h-100">
            <div class="card-body p-3">
                <div class="d-flex align-items-center mb-1">
                    <div class="avatar avatar-sm me-2">
                        <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-group"></i></span>
                    </div>
                    <h4 class="mb-0">{{ $total }}</h4>
                </div>
                <p class="mb-0 text-muted small">Total Generus</p>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card card-border-shadow-info h-100">
            <div class="card-body p-3">
                <div class="d-flex align-items-center mb-1">
                    <div class="avatar avatar-sm me-2">
                        <span class="avatar-initial rounded bg-label-info"><i class="bx bx-male"></i></span>
                    </div>
                    <h4 class="mb-0">{{ $totalPutra }}</h4>
                </div>
                <p class="mb-0 text-muted small">Generus Putra (L)</p>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card card-border-shadow-danger h-100">
            <div class="card-body p-3">
                <div class="d-flex align-items-center mb-1">
                    <div class="avatar avatar-sm me-2">
                        <span class="avatar-initial rounded bg-label-danger"><i class="bx bx-female"></i></span>
                    </div>
                    <h4 class="mb-0">{{ $totalPutri }}</h4>
                </div>
                <p class="mb-0 text-muted small">Generus Putri (P)</p>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card card-border-shadow-success h-100">
            <div class="card-body p-3">
                <div class="d-flex align-items-center mb-1">
                    <div class="avatar avatar-sm me-2">
                        <span class="avatar-initial rounded bg-label-success"><i class="bx bx-check-circle"></i></span>
                    </div>
                    <h4 class="mb-0">{{ $totalAktif }}</h4>
                </div>
                <p class="mb-0 text-muted small">Status Aktif</p>
            </div>
        </div>
    </div>
</div>

<!-- Card Filter & Pencarian -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.generus.index') }}" class="row g-3">
            <div class="col-md-3">
                <label class="form-label fw-bold">Cari Nama / NISN</label>
                <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="bx bx-search"></i></span>
                    <input type="text" name="cari" value="{{ request('cari') }}" class="form-control" placeholder="Ketik nama atau NISN...">
                </div>
            </div>

            <div class="col-md-3">
                <label class="form-label fw-bold">Jenjang Tingkat Kelas</label>
                <select name="tingkat_kelas_id" class="form-select">
                    <option value="">-- Semua Tingkat Kelas --</option>
                    @foreach($tingkatKelasList as $kelas)
                        <option value="{{ $kelas->id }}" {{ request('tingkat_kelas_id') == $kelas->id ? 'selected' : '' }}>
                            {{ $kelas->nama }} ({{ $kelas->kategori }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label fw-bold">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-select">
                    <option value="">Semua</option>
                    <option value="L" {{ request('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki (L)</option>
                    <option value="P" {{ request('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan (P)</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label fw-bold">Status</label>
                <select name="is_active" class="form-select">
                    <option value="">Semua</option>
                    <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Non-Aktif</option>
                </select>
            </div>

            <div class="col-md-2 d-flex align-items-end gap-1">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bx bx-filter-alt me-1"></i> Filter
                </button>
                @if(request()->hasAny(['cari', 'tingkat_kelas_id', 'jenis_kelamin', 'is_active']))
                    <a href="{{ route('admin.generus.index') }}" class="btn btn-outline-secondary" title="Reset Filter">
                        <i class="bx bx-reset"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Card Data Generus -->
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom">
        <div>
            <h5 class="card-title mb-0">Daftar Data Generus</h5>
            <small class="text-muted">Kelola data generus, penempatan tingkat materi, dan tautan wali generus</small>
        </div>
        <a href="{{ route('admin.generus.create') }}" class="btn btn-primary">
            <i class="bx bx-user-plus me-1"></i> Tambah Generus
        </a>
    </div>

    <!-- Tampilan Desktop (Tabel) -->
    <div class="table-responsive text-nowrap d-none d-md-block">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 5%">No</th>
                    <th>NISN</th>
                    <th>Nama Lengkap</th>
                    <th>L/P</th>
                    <th>Jenjang Materi</th>
                    <th>Wali Generus</th>
                    <th>Status</th>
                    <th style="width: 15%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($list as $index => $item)
                <tr>
                    <td>{{ $list->firstItem() + $index }}</td>
                    <td>
                        <span class="badge bg-label-secondary font-monospace">{{ $item->nisn ?? '-' }}</span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-sm me-2">
                                <span class="avatar-initial rounded-circle {{ $item->jenis_kelamin == 'L' ? 'bg-label-info' : 'bg-label-danger' }}">
                                    {{ strtoupper(substr($item->nama_lengkap, 0, 1)) }}
                                </span>
                            </div>
                            <div>
                                <a href="{{ route('admin.generus.show', $item->id) }}" class="fw-bold text-dark text-decoration-none">
                                    {{ $item->nama_lengkap }}
                                </a>
                            </div>
                        </div>
                    </td>
                    <td>
                        @if($item->jenis_kelamin == 'L')
                            <span class="badge bg-label-info"><i class="bx bx-male me-1"></i>L</span>
                        @else
                            <span class="badge bg-label-danger"><i class="bx bx-female me-1"></i>P</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-label-primary">{{ $item->tingkatKelas?->nama ?? 'Belum Ditentukan' }}</span>
                    </td>
                    <td>
                        @if($item->orangTua)
                            <span class="text-dark">{{ $item->orangTua->nama_gelar ?? $item->orangTua->nama }}</span>
                        @else
                            <span class="text-muted fst-italic">Belum Ditautkan</span>
                        @endif
                    </td>
                    <td>
                        @if($item->is_active)
                            <span class="badge bg-label-success">Aktif</span>
                        @else
                            <span class="badge bg-label-secondary">Non-Aktif</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="d-inline-flex gap-1">
                            <a href="{{ route('admin.generus.show', $item->id) }}" class="btn btn-sm btn-action-icon btn-outline-info" title="Detail Generus">
                                <i class="bx bx-show fs-5"></i>
                            </a>
                            <a href="{{ route('admin.generus.edit', $item->id) }}" class="btn btn-sm btn-action-icon btn-outline-warning" title="Edit Data">
                                <i class="bx bx-edit-alt fs-5"></i>
                            </a>
                            <form action="{{ route('admin.generus.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus generus {{ $item->nama_lengkap }}? Seluruh riwayat presensi dan progres generus ini juga akan dihapus.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-action-icon btn-outline-danger" title="Hapus">
                                    <i class="bx bx-trash-alt fs-5"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-5 text-muted">
                        <i class="bx bx-user-x fs-1 mb-2 d-block text-secondary"></i>
                        Tidak ada data generus yang sesuai kriteria pencarian.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Tampilan Mobile (Kartu Generus) -->
    <div class="d-block d-md-none p-3 pt-2">
        @forelse($list as $index => $item)
            <div class="mobile-item-card shadow-sm mb-3">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-sm me-2">
                            <span class="avatar-initial rounded-circle {{ $item->jenis_kelamin == 'L' ? 'bg-label-info' : 'bg-label-danger' }}">
                                {{ strtoupper(substr($item->nama_lengkap, 0, 1)) }}
                            </span>
                        </div>
                        <div>
                            <a href="{{ route('admin.generus.show', $item->id) }}" class="fw-bold text-dark d-block">
                                {{ $item->nama_lengkap }}
                            </a>
                            <small class="text-muted">NISN: {{ $item->nisn ?? '-' }}</small>
                        </div>
                    </div>
                    @if($item->is_active)
                        <span class="badge bg-label-success">Aktif</span>
                    @else
                        <span class="badge bg-label-secondary">Non-Aktif</span>
                    @endif
                </div>

                <div class="p-2 bg-lighter rounded small mb-2">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Jenjang:</span>
                        <span class="badge bg-label-primary">{{ $item->tingkatKelas?->nama ?? '-' }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Wali Generus:</span>
                        <span class="text-dark fw-semibold">{{ $item->orangTua?->nama_gelar ?? $item->orangTua?->nama ?? 'Belum Ditautkan' }}</span>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('admin.generus.show', $item->id) }}" class="btn btn-outline-info btn-sm flex-fill py-2 text-center">
                        <i class="bx bx-show me-1"></i> Detail
                    </a>
                    <a href="{{ route('admin.generus.edit', $item->id) }}" class="btn btn-outline-warning btn-sm flex-fill py-2 text-center">
                        <i class="bx bx-edit-alt me-1"></i> Edit
                    </a>
                    <form action="{{ route('admin.generus.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus generus {{ $item->nama_lengkap }}?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm px-3 py-2" title="Hapus">
                            <i class="bx bx-trash-alt"></i>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="text-center py-4 text-muted">
                <i class="bx bx-user-x fs-2 mb-2 d-block"></i>
                Tidak ada data generus yang sesuai kriteria.
            </div>
        @endforelse
    </div>

    @if($list->hasPages())
    <div class="card-footer d-flex justify-content-between align-items-center py-3 border-top">
        <small class="text-muted">
            Menampilkan {{ $list->firstItem() }} sampai {{ $list->lastItem() }} dari {{ $list->total() }} generus
        </small>
        <div>
            {{ $list->links() }}
        </div>
    </div>
    @endif
</div>
@endsection

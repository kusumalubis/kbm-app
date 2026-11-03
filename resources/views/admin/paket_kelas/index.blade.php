@extends('layouts.app')

@section('title', 'Manajemen Paket Kelas')


@section('content')
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
    <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
    <i class="bx bx-error-circle me-1"></i> {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.paket-kelas.index') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-bold">Tahun Ajaran</label>
                <input type="text" name="tahun_ajaran" value="{{ $tahunAjaran }}" class="form-control" placeholder="Contoh: 2026/2027">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Semester</label>
                <select name="semester" class="form-select">
                    <option value="GANJIL" {{ $semester == 'GANJIL' ? 'selected' : '' }}>Ganjil</option>
                    <option value="GENAP" {{ $semester == 'GENAP' ? 'selected' : '' }}>Genap</option>
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bx bx-filter-alt me-1"></i> Tampilkan Paket Kelas
                </button>
            </div>
        </form>
    </div>
</div>


<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom">
        <div>
            <h5 class="card-title mb-0">Daftar Paket Kelas Periode {{ $tahunAjaran }} (Semester {{ $semester }})</h5>
            <small class="text-muted">Kelola paket kelas generus dan penugasan guru pengampu</small>
        </div>
        <a href="{{ route('admin.paket-kelas.create') }}" class="btn btn-primary">
            <i class="bx bx-plus me-1"></i> Kelas Baru
        </a>
    </div>

    <!-- Tampilan Desktop (Tabel) -->
    <div class="table-responsive text-nowrap d-none d-md-block">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th style="width: 5%">No</th>
                    <th>Nama Paket Kelas</th>
                    <th>Tipe Paket</th>
                    <th>Jadwal Sesi</th>
                    <th>Pengajar / Ustadz</th>
                    <th>Jumlah Generus</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($paketKelasList as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $item->nama }}</strong></td>
                    <td><span class="badge bg-label-primary">{{ $item->tipe }}</span></td>
                    <td>
                        <span class="badge {{ $item->sesi == 'Malam' ? 'bg-label-dark' : ($item->sesi == 'Sore' ? 'bg-label-warning' : 'bg-label-info') }}">
                            Sesi {{ $item->sesi ?? 'Sore' }}
                        </span>
                    </td>
                    <td>{{ $item->guru?->nama_gelar ?? 'Belum Ditentukan' }}</td>
                    <td><span class="badge bg-label-success">{{ $item->anggota_count }} Generus</span></td>
                    <td>
                        <div class="d-flex align-items-center gap-1">
                            <a href="{{ route('admin.paket-kelas.kelola', $item->id) }}" class="btn btn-sm btn-outline-primary" title="Atur Anggota Generus">
                                <i class="bx bx-user-plus me-1"></i> Anggota
                            </a>
                            <a href="{{ route('admin.paket-kelas.edit', $item->id) }}" class="btn btn-sm btn-outline-warning" title="Edit Paket Kelas">
                                <i class="bx bx-edit-alt me-1"></i> Edit
                            </a>
                            <form action="{{ route('admin.paket-kelas.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus Paket Kelas {{ $item->nama }}?\nPerhatian: Data presensi dan anggota yang terhubung dengan paket kelas ini akan ikut terhapus!');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Paket Kelas">
                                    <i class="bx bx-trash me-1"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">
                        Belum ada Paket Kelas pada periode ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Tampilan Mobile (Kartu Paket Kelas) -->
    <div class="d-block d-md-none p-3 pt-2">
        @forelse($paketKelasList as $index => $item)
            <div class="mobile-item-card shadow-sm mb-3">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <h6 class="fw-bold mb-1 text-primary">{{ $item->nama }}</h6>
                        <small class="text-muted">Pengampu: {{ $item->guru?->nama_gelar ?? 'Belum Ditentukan' }}</small>
                    </div>
                    <span class="badge bg-label-success">{{ $item->anggota_count }} Generus</span>
                </div>

                <div class="d-flex flex-wrap gap-1 mb-3">
                    <span class="badge bg-label-primary">{{ $item->tipe }}</span>
                    <span class="badge {{ $item->sesi == 'Malam' ? 'bg-label-dark' : ($item->sesi == 'Sore' ? 'bg-label-warning' : 'bg-label-info') }}">
                        Sesi {{ $item->sesi ?? 'Sore' }}
                    </span>
                </div>

                <div class="d-flex flex-column gap-2 mt-3 pt-2 border-top">
                    <a href="{{ route('admin.paket-kelas.kelola', $item->id) }}" class="btn btn-outline-primary w-100 py-2 d-flex align-items-center justify-content-center fw-semibold">
                        <i class="bx bx-user-plus me-1 fs-5"></i> Atur Anggota Generus
                    </a>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.paket-kelas.edit', $item->id) }}" class="btn btn-outline-warning flex-fill py-2 d-flex align-items-center justify-content-center fw-semibold">
                            <i class="bx bx-edit-alt me-1"></i> Edit
                        </a>
                        <form action="{{ route('admin.paket-kelas.destroy', $item->id) }}" method="POST" class="flex-fill" onsubmit="return confirm('Apakah Anda yakin ingin menghapus Paket Kelas {{ $item->nama }}?\nPerhatian: Data presensi dan anggota yang terhubung dengan paket kelas ini akan ikut terhapus!');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger w-100 py-2 d-flex align-items-center justify-content-center fw-semibold">
                                <i class="bx bx-trash me-1"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-4 text-muted">
                <i class="bx bx-layer fs-2 mb-2 d-block"></i>
                Belum ada Paket Kelas pada periode ini.
            </div>
        @endforelse
    </div>
</div>
@endsection

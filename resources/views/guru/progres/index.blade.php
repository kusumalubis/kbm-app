@extends('layouts.app')

@section('title', 'Ceklis Materi Generus')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h5 class="mb-0">Pilih Generus untuk Monitoring Capaian Materi</h5>
        <form method="GET" action="{{ route('guru.progres.index') }}" class="d-flex w-100 w-sm-auto">
            <input type="text" name="cari" class="form-control form-control-sm me-2" placeholder="Cari nama generus..." value="{{ request('cari') }}">
            <button type="submit" class="btn btn-sm btn-primary text-nowrap">Cari</button>
        </form>
    </div>

    <!-- Tampilan Desktop (Tabel) -->
    <div class="table-responsive text-nowrap d-none d-md-block">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>NISN</th>
                    <th>Nama Generus</th>
                    <th>Jenjang / Tingkat Kelas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                @forelse($generusList as $g)
                <tr>
                    <td>{{ $g->nisn ?? '-' }}</td>
                    <td><strong>{{ $g->nama_lengkap }}</strong></td>
                    <td><span class="badge bg-label-info">{{ $g->tingkatKelas->nama }}</span></td>
                    <td>
                        <a href="{{ route('guru.progres.show', $g->id) }}" class="btn btn-sm btn-primary">
                            <i class="bx bx-check-double me-1"></i> Buka Capaian
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-3">Belum ada data generus.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Tampilan Mobile (Kartu Generus) -->
    <div class="d-block d-md-none p-3 pt-2">
        @forelse($generusList as $g)
            <div class="mobile-item-card shadow-sm mb-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-sm me-2">
                            <span class="avatar-initial rounded-circle {{ $g->jenis_kelamin == 'L' ? 'bg-label-info' : 'bg-label-danger' }}">
                                {{ strtoupper(substr($g->nama_lengkap, 0, 1)) }}
                            </span>
                        </div>
                        <div>
                            <strong class="text-dark d-block">{{ $g->nama_lengkap }}</strong>
                            <small class="text-muted">NISN: {{ $g->nisn ?? '-' }}</small>
                        </div>
                    </div>
                    <span class="badge bg-label-primary">{{ $g->tingkatKelas->nama }}</span>
                </div>
                <a href="{{ route('guru.progres.show', $g->id) }}" class="btn btn-primary btn-sm w-100 py-2 d-flex align-items-center justify-content-center fw-semibold">
                    <i class="bx bx-check-double me-1 fs-5"></i> Buka Capaian Materi
                </a>
            </div>
        @empty
            <div class="text-center py-4 text-muted">
                <i class="bx bx-user-x fs-2 mb-2 d-block"></i>
                Belum ada data generus ditemukan.
            </div>
        @endforelse
    </div>
    <div class="card-footer py-2">
        {{ $generusList->links() }}
    </div>
</div>
@endsection

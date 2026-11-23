@extends('layouts.app')

@section('title', 'Laporan Pengurus')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bx bx-clipboard me-2 text-primary"></i>Laporan Pengurus
            </h4>
            <p class="text-muted mb-0">Kelola laporan bulanan pengurus KBM Sarsel</p>
        </div>
        <a href="{{ route('pengurus.laporan.create') }}" class="btn btn-primary">
            <i class="bx bx-plus me-1"></i> Buat Laporan Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="bx bx-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Filter Bulan --}}
    <div class="card mb-4">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('pengurus.laporan.index') }}" class="row g-2 align-items-end">
                <div class="col-auto">
                    <label class="form-label small mb-1">Filter Bulan</label>
                    <select name="bulan" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- Semua Bulan --</option>
                        @foreach($daftarPilihanBulan as $key => $label)
                            <option value="{{ $key }}" {{ $bulanFilter === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                @if($bulanFilter)
                    <div class="col-auto">
                        <a href="{{ route('pengurus.laporan.index') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bx bx-x"></i> Reset
                        </a>
                    </div>
                @endif
            </form>
        </div>
    </div>

    {{-- Tabel Daftar Laporan --}}
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Daftar Laporan</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Periode</th>
                        <th>Judul</th>
                        <th class="text-center">Kendala</th>
                        <th class="text-center">Program Kerja</th>
                        <th class="text-center">Foto</th>
                        <th>Dibuat Oleh</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporanList as $laporan)
                        @php
                            $labelBulan = $laporan->label_bulan;
                        @endphp
                        <tr>
                            <td>
                                <span class="badge bg-label-primary fs-6 px-3 py-2">{{ $labelBulan }}</span>
                            </td>
                            <td>
                                <span class="fw-semibold">{{ $laporan->judul ?: '(Tanpa Judul)' }}</span>
                                @if($laporan->catatan_umum)
                                    <div class="text-muted small">{{ Str::limit($laporan->catatan_umum, 60) }}</div>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge bg-label-warning">{{ $laporan->kendala_count }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-label-info">{{ $laporan->program_kerja_count }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-label-success">{{ $laporan->dokumentasi_count }} Foto</span>
                            </td>
                            <td class="text-muted small">{{ $laporan->pembuat?->name ?? '-' }}</td>
                            <td class="text-center">
                                <a href="{{ route('pengurus.laporan.preview', $laporan) }}"
                                   class="btn btn-sm btn-success me-1" target="_blank" title="Preview Presentasi">
                                    <i class="bx bx-slideshow"></i>
                                </a>
                                <a href="{{ route('pengurus.laporan.edit', $laporan) }}"
                                   class="btn btn-sm btn-primary me-1" title="Edit">
                                    <i class="bx bx-edit"></i>
                                </a>
                                <form method="POST" action="{{ route('pengurus.laporan.destroy', $laporan) }}"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin hapus laporan bulan {{ $labelBulan }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                        <i class="bx bx-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bx bx-clipboard fs-1 d-block mb-2"></i>
                                Belum ada laporan yang dibuat.
                                <br>
                                <a href="{{ route('pengurus.laporan.create') }}" class="btn btn-sm btn-primary mt-3">
                                    <i class="bx bx-plus me-1"></i>Buat Laporan Pertama
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($laporanList->hasPages())
            <div class="card-footer">
                {{ $laporanList->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

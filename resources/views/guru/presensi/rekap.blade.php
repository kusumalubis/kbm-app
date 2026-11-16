@extends('layouts.app')

@section('title', 'Rekap Presensi - ' . $paketKelas->nama)

@section('content')
<div class="mb-3 d-flex flex-wrap gap-2">
    <a href="{{ route('guru.presensi.index') }}" class="btn btn-sm btn-secondary">
        <i class="bx bx-arrow-back me-1"></i> Kembali
    </a>
    <a href="{{ route('laporan.presensi.detail', $paketKelas->id) }}" class="btn btn-sm btn-outline-primary">
        <i class="bx bx-bar-chart-alt-2 me-1"></i> Rekap Bulanan
    </a>
    <a href="{{ route('guru.presensi.create', $paketKelas->id) }}" class="btn btn-sm btn-primary">
        <i class="bx bx-plus me-1"></i> Tambah Presensi
    </a>
</div>

<!-- Kartu Header -->
<div class="card mb-4">
    <div class="card-body d-flex justify-content-between align-items-center">
        <div>
            <h5 class="card-title text-primary mb-1">{{ $paketKelas->nama }}</h5>
            <span class="text-muted">
                Tahun Ajaran: <strong>{{ $paketKelas->tahun_ajaran }} (Semester {{ $paketKelas->semester }})</strong> |
                Total Pertemuan: <strong>{{ $totalPertemuan }} Kali</strong>
            </span>
        </div>
        <span class="badge bg-label-info fs-6">{{ $paketKelas->anggota->count() }} Generus</span>
    </div>
</div>

<!-- Riwayat Sesi Pertemuan -->
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom">
        <div>
            <h5 class="card-title mb-0">Riwayat Tanggal Pertemuan</h5>
            <small class="text-muted">Total {{ $totalPertemuan }} sesi pertemuan telah dilaksanakan</small>
        </div>

        <!-- Pengaturan Jumlah Tampilan Baris Per Halaman -->
        <form method="GET" action="{{ route('guru.presensi.rekap', $paketKelas->id) }}" class="d-flex align-items-center gap-2" id="formPerPage">
            <label class="form-label mb-0 small text-nowrap text-muted">
                <i class="bx bx-list-ul me-1"></i>Tampilkan:
            </label>
            <select name="per_page" class="form-select form-select-sm" style="width: auto;" onchange="document.getElementById('formPerPage').submit()">
                <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10 baris</option>
                <option value="15" {{ $perPage == 15 ? 'selected' : '' }}>15 baris</option>
                <option value="20" {{ $perPage == 20 ? 'selected' : '' }}>20 baris</option>
                <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25 baris</option>
                <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50 baris</option>
                <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100 baris</option>
            </select>
        </form>
    </div>

    <!-- Tampilan Desktop (Tabel Sesi) -->
    <div class="table-responsive text-nowrap d-none d-md-block">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th style="width: 5%">No</th>
                    <th>Tanggal & Sesi</th>
                    <th>Agenda / Keterangan</th>
                    <th>Hadir</th>
                    <th>Izin/Sakit</th>
                    <th>Alfa</th>
                    <th class="text-center" style="width: 12%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riwayatPertemuan as $index => $sesi)
                <tr>
                    <td>{{ $riwayatPertemuan->firstItem() + $index }}</td>
                    <td>
                        <strong>{{ \Carbon\Carbon::parse($sesi->tanggal)->translatedFormat('l, d F Y') }}</strong>
                        <div class="mt-1 d-flex align-items-center gap-1">
                            <span class="badge {{ $sesi->sesi == 'Malam' ? 'bg-label-dark' : ($sesi->sesi == 'Sore' ? 'bg-label-warning' : 'bg-label-info') }}">
                                Sesi {{ $sesi->sesi }}
                            </span>
                            @if($sesi->format_jam_belajar)
                                <span class="badge bg-label-secondary" title="Realisasi Jam Belajar">
                                    <i class="bx bx-time-five me-1"></i>{{ $sesi->format_jam_belajar }}
                                </span>
                            @endif
                        </div>
                    </td>
                    <td>{{ $sesi->catatan ?? 'KBM Rutin' }}</td>
                    <td><span class="badge bg-label-success">{{ $sesi->details->filter(fn($d) => strtoupper(trim($d->status)) === 'HADIR')->count() }} Generus</span></td>
                    <td><span class="badge bg-label-warning">{{ $sesi->details->filter(fn($d) => in_array(strtoupper(trim($d->status)), ['IZIN', 'SAKIT']))->count() }} Generus</span></td>
                    <td><span class="badge bg-label-danger">{{ $sesi->details->filter(fn($d) => strtoupper(trim($d->status)) === 'ALFA')->count() }} Generus</span></td>
                    <td class="text-center">
                        <div class="d-inline-flex align-items-center gap-1">
                            <a href="{{ route('guru.presensi.create', $paketKelas->id) }}?tanggal={{ \Carbon\Carbon::parse($sesi->tanggal)->format('Y-m-d') }}" class="btn btn-sm btn-icon btn-outline-warning" title="Ubah / Lihat Presensi Sesi Ini">
                                <i class="bx bx-edit-alt fs-5"></i>
                            </a>
                            @if($sesi->canBeDeletedBy(auth()->user()))
                                @include('guru.presensi.partials.delete-form', [
                                    'kehadiran' => $sesi,
                                    'redirectTo' => 'rekap',
                                    'iconOnly' => true,
                                ])
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">Belum ada riwayat pertemuan yang diinputkan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Tampilan Mobile (Kartu Sesi Pertemuan) -->
    <div class="d-block d-md-none p-3 pt-2">
        @forelse($riwayatPertemuan as $index => $sesi)
            <div class="mobile-item-card shadow-sm mb-3">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <strong class="text-dark d-block">{{ \Carbon\Carbon::parse($sesi->tanggal)->translatedFormat('l, d F Y') }}</strong>
                        <div class="mt-1 d-flex align-items-center gap-1">
                            <span class="badge {{ $sesi->sesi == 'Malam' ? 'bg-label-dark' : ($sesi->sesi == 'Sore' ? 'bg-label-warning' : 'bg-label-info') }}">
                                Sesi {{ $sesi->sesi }}
                            </span>
                            @if($sesi->format_jam_belajar)
                                <span class="badge bg-label-secondary">
                                    <i class="bx bx-time-five me-1"></i>{{ $sesi->format_jam_belajar }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                @if($sesi->catatan)
                    <div class="small text-muted mb-2 fst-italic">"{{ $sesi->catatan }}"</div>
                @endif

                <div class="p-2 bg-light rounded d-flex justify-content-between text-center small mb-2">
                    <span class="text-success fw-bold">{{ $sesi->details->filter(fn($d) => strtoupper(trim($d->status)) === 'HADIR')->count() }} Hadir</span>
                    <span class="text-warning text-dark">{{ $sesi->details->filter(fn($d) => in_array(strtoupper(trim($d->status)), ['IZIN', 'SAKIT']))->count() }} I/S</span>
                    <span class="text-danger">{{ $sesi->details->filter(fn($d) => strtoupper(trim($d->status)) === 'ALFA')->count() }} Alfa</span>
                </div>

                <div class="d-flex align-items-stretch gap-2">
                    <a href="{{ route('guru.presensi.create', $paketKelas->id) }}?tanggal={{ \Carbon\Carbon::parse($sesi->tanggal)->format('Y-m-d') }}"
                       class="btn btn-outline-warning btn-sm flex-fill py-2 d-flex align-items-center justify-content-center fw-semibold">
                        <i class="bx bx-edit-alt me-1 fs-5"></i> Ubah / Lihat
                    </a>
                    @if($sesi->canBeDeletedBy(auth()->user()))
                        @include('guru.presensi.partials.delete-form', [
                            'kehadiran' => $sesi,
                            'redirectTo' => 'rekap',
                            'btnClass' => 'btn btn-outline-danger btn-sm h-100 py-2 px-3 d-flex align-items-center justify-content-center fw-semibold',
                            'label' => 'Hapus',
                        ])
                    @endif
                </div>
            </div>
        @empty
            <div class="text-center py-4 text-muted">
                <i class="bx bx-calendar-x fs-2 mb-2 d-block"></i>
                Belum ada riwayat pertemuan yang diinputkan.
            </div>
        @endforelse
    </div>

    @if($riwayatPertemuan->hasPages() || $totalPertemuan > 10)
    <div class="card-footer d-flex flex-wrap justify-content-between align-items-center py-3 border-top gap-2">
        <small class="text-muted">
            Menampilkan <strong>{{ $riwayatPertemuan->firstItem() ?? 0 }}</strong> sampai <strong>{{ $riwayatPertemuan->lastItem() ?? 0 }}</strong> dari total <strong>{{ $totalPertemuan }}</strong> sesi pertemuan
        </small>
        <div>
            {{ $riwayatPertemuan->links() }}
        </div>
    </div>
    @endif
</div>
@endsection

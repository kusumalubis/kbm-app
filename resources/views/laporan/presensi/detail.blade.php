@extends('layouts.app')

@section('title', 'Detail Presensi ' . $paketKelas->nama . ' - ' . $labelBulan)

@section('content')
<!-- Tombol Kembali & Pemilih Bulan -->
<div class="row align-items-center mb-4 g-3">
    <div class="col-md-6 col-12 d-flex align-items-center gap-2">
        <a href="{{ route('laporan.presensi.index', ['bulan' => $bulanDipilih]) }}" class="btn btn-sm btn-outline-secondary">
            <i class="bx bx-arrow-back me-1"></i> Kembali
        </a>
    </div>
    <div class="col-md-6 col-12">
        <div class="card shadow-none border bg-white">
            <div class="card-body p-2">
                <form method="GET" action="{{ route('laporan.presensi.detail', $paketKelas->id) }}" class="row g-2 align-items-center justify-content-md-end">
                    <div class="col-auto">
                        <label class="form-label mb-0 fw-semibold text-secondary">
                            <i class="bx bx-calendar me-1"></i> Periode Bulan:
                        </label>
                    </div>
                    <div class="col-auto" style="min-width: 200px;">
                        <select name="bulan" class="form-select form-select-sm" onchange="this.form.submit()">
                            @foreach($daftarPilihanBulan as $val => $lbl)
                                <option value="{{ $val }}" {{ $bulanDipilih == $val ? 'selected' : '' }}>
                                    {{ $lbl }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Header Info Paket Kelas & Statistik Bulan Terpilih -->
<div class="card mb-4 border-top border-primary border-3">
    <div class="card-body">
        <div class="row g-3 align-items-center">
            <div class="col-lg-6 col-12">
                <div class="d-flex align-items-center">
                    <div class="avatar avatar-lg me-3">
                        <span class="avatar-initial rounded-circle bg-label-primary fs-3">
                            <i class="bx bx-layer"></i>
                        </span>
                    </div>
                    <div>
                        <h4 class="card-title text-primary mb-1">{{ $paketKelas->nama }}</h4>
                        <div class="text-muted small">
                            <span class="badge bg-label-secondary font-monospace me-1">{{ $paketKelas->tipe }}</span>
                            Tahun Ajaran: <strong>{{ $paketKelas->tahun_ajaran }} (Semester {{ $paketKelas->semester }})</strong>
                        </div>
                        <div class="mt-1 small">
                            Guru Pengampu:
                            @if($paketKelas->guru)
                                <strong class="text-dark"><i class="bx bx-user me-1"></i>{{ $paketKelas->guru->nama_gelar ?? $paketKelas->guru->nama }}</strong>
                            @else
                                <span class="text-muted fst-italic">Belum ditentukan</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 col-12">
                <div class="row g-2 text-center">
                    <div class="col-sm-4 col-12">
                        <div class="p-2 border rounded bg-light">
                            <small class="text-muted d-block">Jumlah Generus</small>
                            <h5 class="mb-0 fw-bold text-dark">{{ $paketKelas->anggota->count() }} Generus</h5>
                        </div>
                    </div>
                    <div class="col-sm-4 col-12">
                        <div class="p-2 border rounded bg-light">
                            <small class="text-muted d-block">Sesi di {{ $labelBulan }}</small>
                            <h5 class="mb-0 fw-bold text-primary">{{ $totalSesi }} Sesi KBM</h5>
                        </div>
                    </div>
                    <div class="col-sm-4 col-12">
                        <div class="p-2 border rounded {{ $persentasePaket >= 80 ? 'bg-label-success' : ($persentasePaket >= 60 ? 'bg-label-warning' : 'bg-label-danger') }}">
                            <small class="d-block fw-semibold">Kehadiran Kelas</small>
                            <h5 class="mb-0 fw-bold">{{ $persentasePaket }}%</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Navigasi Tab: 1. Rekap Per Generus & 2. Riwayat Pertemuan Sesi -->
<div class="nav-align-top mb-4">
    <ul class="nav nav-tabs nav-tabs-mobile-scroll" role="tablist">
        <li class="nav-item">
            <button type="button" class="nav-link active px-3" role="tab" data-bs-toggle="tab" data-bs-target="#tab-generus" aria-controls="tab-generus" aria-selected="true">
                <i class="tf-icons bx bx-user-check me-1"></i> Rekap Per Generus ({{ ($rekapGenerus ?? $rekapSantri)->count() }})
            </button>
        </li>
        <li class="nav-item">
            <button type="button" class="nav-link px-3" role="tab" data-bs-toggle="tab" data-bs-target="#tab-pertemuan" aria-controls="tab-pertemuan" aria-selected="false">
                <i class="tf-icons bx bx-calendar-event me-1"></i> Riwayat Sesi Pertemuan ({{ $totalSesi }})
            </button>
        </li>
    </ul>

    <div class="tab-content p-0 border-0">
        <!-- TAB 1: REKAP KEHADIRAN PER GENERUS -->
        <div class="tab-pane fade show active" id="tab-generus" role="tabpanel">
            <div class="card shadow-none border">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom">
                    <div>
                        <h5 class="card-title mb-0">Statistik Kehadiran Generus di Bulan {{ $labelBulan }}</h5>
                        <small class="text-muted">Persentase dihitung dari {{ $totalSesi }} sesi pertemuan yang diadakan pada bulan ini</small>
                    </div>
                    <div class="d-flex flex-wrap gap-1">
                        <span class="badge bg-success">{{ $totalHadir }} Hadir</span>
                        <span class="badge bg-info">{{ $totalIzin }} Izin</span>
                        <span class="badge bg-warning text-dark">{{ $totalSakit }} Sakit</span>
                        <span class="badge bg-danger">{{ $totalAlfa }} Alfa</span>
                    </div>
                </div>

                <!-- Tampilan Desktop (Tabel Generus) -->
                <div class="table-responsive text-nowrap d-none d-md-block">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 5%">No</th>
                                <th>Nama Generus</th>
                                <th>Jenjang Materi</th>
                                <th class="text-center text-success">Hadir</th>
                                <th class="text-center text-info">Izin</th>
                                <th class="text-center text-warning">Sakit</th>
                                <th class="text-center text-danger">Alfa</th>
                                <th style="width: 25%">Persentase Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(($rekapGenerus ?? $rekapSantri) as $index => $row)
                            @php $anak = $row->generus ?? $row->santri; @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <strong class="text-dark">{{ $anak->nama_lengkap }}</strong>
                                    @if($anak->nisn)
                                        <div class="small text-muted font-monospace">{{ $anak->nisn }}</div>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-label-secondary">
                                        {{ $anak->tingkatKelas?->nama ?? '-' }}
                                    </span>
                                </td>
                                <td class="text-center fw-bold text-success">{{ $row->hadir }}</td>
                                <td class="text-center text-info">{{ $row->izin }}</td>
                                <td class="text-center text-warning">{{ $row->sakit }}</td>
                                <td class="text-center text-danger">{{ $row->alfa }}</td>
                                <td>
                                    @if($totalSesi > 0)
                                        <div class="d-flex align-items-center">
                                            <div class="progress w-100 me-2" style="height: 8px;">
                                                <div class="progress-bar {{ $row->persentase >= 80 ? 'bg-success' : ($row->persentase >= 60 ? 'bg-warning' : 'bg-danger') }}"
                                                     role="progressbar"
                                                     style="width: {{ $row->persentase }}%"
                                                     aria-valuenow="{{ $row->persentase }}"
                                                     aria-valuemin="0"
                                                     aria-valuemax="100">
                                                </div>
                                            </div>
                                            <span class="fw-bold {{ $row->persentase >= 80 ? 'text-success' : ($row->persentase >= 60 ? 'text-warning' : 'text-danger') }}" style="min-width: 45px;">
                                                {{ $row->persentase }}%
                                            </span>
                                        </div>
                                    @else
                                        <span class="badge bg-label-secondary">Belum ada KBM</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    Belum ada data generus yang tergabung dalam Paket Kelas ini.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Tampilan Mobile (Kartu Generus) -->
                <div class="d-block d-md-none p-3 pt-2">
                    @forelse(($rekapGenerus ?? $rekapSantri) as $index => $row)
                        @php $anak = $row->generus ?? $row->santri; @endphp
                        <div class="mobile-item-card shadow-sm mb-3">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <strong class="text-dark d-block">{{ $anak->nama_lengkap }}</strong>
                                    <small class="text-muted">NISN: {{ $anak->nisn ?? '-' }}</small>
                                </div>
                                <span class="badge bg-label-secondary">{{ $anak->tingkatKelas?->nama ?? '-' }}</span>
                            </div>

                            <div class="p-2 bg-light rounded small">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="text-muted">Kehadiran Generus:</span>
                                    <strong class="{{ $row->persentase >= 80 ? 'text-success' : ($row->persentase >= 60 ? 'text-warning' : 'text-danger') }}">
                                        {{ $row->persentase }}%
                                    </strong>
                                </div>
                                <div class="progress mb-2" style="height: 6px;">
                                    <div class="progress-bar {{ $row->persentase >= 80 ? 'bg-success' : ($row->persentase >= 60 ? 'bg-warning' : 'bg-danger') }}"
                                         style="width: {{ $row->persentase }}%;"></div>
                                </div>
                                <div class="d-flex justify-content-between text-center pt-1 border-top">
                                    <span class="text-success fw-bold">{{ $row->hadir }} Hadir</span>
                                    <span class="text-info">{{ $row->izin }} Izin</span>
                                    <span class="text-warning text-dark">{{ $row->sakit }} Sakit</span>
                                    <span class="text-danger">{{ $row->alfa }} Alfa</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted">
                            <i class="bx bx-user-x fs-2 mb-2 d-block"></i>
                            Belum ada data generus yang tergabung dalam Paket Kelas ini.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- TAB 2: RIWAYAT SESI PERTEMUAN -->
        <div class="tab-pane fade" id="tab-pertemuan" role="tabpanel">
            <div class="card shadow-none border">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom">
                    <div>
                        <h5 class="card-title mb-0">Daftar Sesi Pertemuan Bulan {{ $labelBulan }}</h5>
                        <small class="text-muted">Total terlaksana {{ $totalSesi }} sesi pertemuan pada periode ini</small>
                    </div>
                    @hasanyrole('admin|guru|pengurus')
                    <a href="{{ route('guru.presensi.create', $paketKelas->id) }}" class="btn btn-sm btn-primary">
                        <i class="bx bx-plus me-1"></i> Input Presensi Baru
                    </a>
                    @endhasanyrole
                </div>

                <!-- Tampilan Desktop (Tabel Sesi) -->
                <div class="table-responsive text-nowrap d-none d-md-block">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 5%">No</th>
                                <th>Hari & Tanggal</th>
                                <th>Sesi</th>
                                <th>Materi / Catatan</th>
                                <th>Pengajar</th>
                                <th>Hadir</th>
                                <th>Izin/Sakit</th>
                                <th>Alfa</th>
                                <th style="width: 10%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sesiPertemuan as $index => $sesi)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ \Carbon\Carbon::parse($sesi->tanggal)->translatedFormat('l, d F Y') }}</strong>
                                </td>
                                <td>
                                    <span class="badge {{ $sesi->sesi == 'Malam' ? 'bg-label-dark' : ($sesi->sesi == 'Sore' ? 'bg-label-warning' : 'bg-label-info') }}">
                                        Sesi {{ $sesi->sesi }}
                                    </span>
                                    @if($sesi->format_jam_belajar)
                                        <div class="small text-muted mt-1">
                                            <i class="bx bx-time-five me-1"></i>{{ $sesi->format_jam_belajar }}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <span class="text-truncate d-inline-block" style="max-width: 200px;" title="{{ $sesi->catatan }}">
                                        {{ $sesi->catatan ?? 'KBM Rutin' }}
                                    </span>
                                </td>
                                <td>{{ $sesi->guru?->nama_gelar ?? $sesi->guru?->nama ?? '-' }}</td>
                                <td><span class="badge bg-label-success">{{ $sesi->details->filter(fn($d) => strtoupper(trim($d->status)) === 'HADIR')->count() }} Generus</span></td>
                                <td><span class="badge bg-label-warning">{{ $sesi->details->filter(fn($d) => in_array(strtoupper(trim($d->status)), ['IZIN', 'SAKIT']))->count() }} Generus</span></td>
                                <td><span class="badge bg-label-danger">{{ $sesi->details->filter(fn($d) => strtoupper(trim($d->status)) === 'ALFA')->count() }} Generus</span></td>
                                <td class="text-center">
                                    <a href="{{ route('guru.presensi.create', $paketKelas->id) }}?tanggal={{ \Carbon\Carbon::parse($sesi->tanggal)->format('Y-m-d') }}"
                                       class="btn btn-sm btn-icon btn-outline-warning"
                                       title="Lihat / Ubah Presensi Sesi Ini">
                                        <i class="bx bx-edit-alt fs-5"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="bx bx-calendar-x fs-1 mb-2 d-block text-secondary"></i>
                                    Tidak ada catatan sesi pertemuan yang diinputkan pada bulan {{ $labelBulan }}.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Tampilan Mobile (Kartu Sesi Pertemuan) -->
                <div class="d-block d-md-none p-3 pt-2">
                    @forelse($sesiPertemuan as $index => $sesi)
                        <div class="mobile-item-card shadow-sm mb-3">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <strong class="text-dark d-block">{{ \Carbon\Carbon::parse($sesi->tanggal)->translatedFormat('l, d F Y') }}</strong>
                                    <small class="text-muted">Pengampu: {{ $sesi->guru?->nama_gelar ?? $sesi->guru?->nama ?? '-' }}</small>
                                </div>
                                <div class="text-end">
                                    <span class="badge {{ $sesi->sesi == 'Malam' ? 'bg-label-dark' : ($sesi->sesi == 'Sore' ? 'bg-label-warning' : 'bg-label-info') }}">
                                        Sesi {{ $sesi->sesi }}
                                    </span>
                                    @if($sesi->format_jam_belajar)
                                        <div class="small text-muted mt-1">
                                            <i class="bx bx-time-five me-1"></i>{{ $sesi->format_jam_belajar }}
                                        </div>
                                    @endif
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

                            <a href="{{ route('guru.presensi.create', $paketKelas->id) }}?tanggal={{ \Carbon\Carbon::parse($sesi->tanggal)->format('Y-m-d') }}"
                               class="btn btn-outline-warning btn-sm w-100 py-2 d-flex align-items-center justify-content-center fw-semibold">
                                <i class="bx bx-edit-alt me-1 fs-5"></i> Lihat / Ubah Presensi Sesi Ini
                            </a>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted">
                            <i class="bx bx-calendar-x fs-2 mb-2 d-block"></i>
                            Tidak ada catatan sesi pertemuan yang diinputkan pada bulan {{ $labelBulan }}.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
            </div>
        </div>
    </div>
</div>
@endsection


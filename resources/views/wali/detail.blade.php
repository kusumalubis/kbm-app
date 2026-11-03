@extends('layouts.app')

@section('title', 'Monitoring - ' . $generus->nama_lengkap)

@section('content')
<div class="mb-3">
    <a href="{{ route('wali.dashboard') }}" class="btn btn-sm btn-secondary">
        <i class="bx bx-arrow-back me-1"></i> Kembali
    </a>
</div>

<!-- Header Info Anak -->
<div class="card mb-4">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h4 class="mb-1 fw-bold text-primary">{{ $generus->nama_lengkap }}</h4>
                <p class="mb-0 text-muted">Jenjang: <strong>{{ $generus->tingkatKelas->nama }}</strong> | NISN: <strong>{{ $generus->nisn ?? '-' }}</strong></p>
            </div>
            <div class="col-md-6 mt-3 mt-md-0">
                <div class="row text-center">
                    <div class="col-6 border-end">
                        <h4 class="text-success fw-bold mb-0">{{ $persentaseMateri }}%</h4>
                        <small class="text-muted">Capaian {{ $tingkatKelasDipilih->nama }} ({{ $totalLulus }}/{{ $totalMateri }})</small>
                    </div>
                    <div class="col-6">
                        <h4 class="text-primary fw-bold mb-0">{{ $persentaseKehadiran }}%</h4>
                        <small class="text-muted">Kehadiran {{ $labelBulan }} ({{ $totalHadir }}/{{ $totalSesi }} Sesi)</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Nav Tab Materi vs Presensi vs Bacaan -->
<div class="nav-align-top mb-4">
    <ul class="nav nav-tabs nav-tabs-mobile-scroll" role="tablist">
        <li class="nav-item">
            <button type="button" class="nav-link active px-3" role="tab" data-bs-toggle="tab" data-bs-target="#tab-materi">
                <i class="tf-icons bx bx-book-bookmark me-1"></i> Capaian Materi
            </button>
        </li>
        <li class="nav-item">
            <button type="button" class="nav-link px-3" role="tab" data-bs-toggle="tab" data-bs-target="#tab-bacaan">
                <i class="tf-icons bx bx-book-reader me-1 text-warning"></i> Jurnal Penderesan
            </button>
        </li>
        <li class="nav-item">
            <button type="button" class="nav-link px-3" role="tab" data-bs-toggle="tab" data-bs-target="#tab-kehadiran">
                <i class="tf-icons bx bx-calendar-check me-1"></i> Riwayat Presensi
            </button>
        </li>
    </ul>

    <div class="tab-content">
        <!-- Tab 1: Capaian Materi -->
        <div class="tab-pane fade show active" id="tab-materi" role="tabpanel">
            <!-- Bar Pemilih Semester / Riwayat Jenjang Materi -->
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 p-3 bg-light rounded border mb-3">
                <div>
                    <span class="fw-bold text-dark d-block">
                        <i class="bx bx-book-bookmark text-primary me-1"></i> Target Jenjang: {{ $tingkatKelasDipilih->nama }}
                    </span>
                    <small class="text-muted">
                        @if($tingkatKelasDipilih->id == $generus->tingkat_kelas_id)
                            <span class="badge bg-label-success">Semester Aktif</span>
                        @else
                            <span class="badge bg-label-warning"><i class="bx bx-history me-1"></i>Riwayat Semester Sebelumnya</span>
                        @endif
                        &bull; Lulus <strong>{{ $totalLulus }}</strong> dari <strong>{{ $totalMateri }}</strong> target materi ({{ $persentaseMateri }}%)
                    </small>
                </div>
                <div>
                    <form method="GET" action="{{ route('wali.detail', $generus->id) }}" class="d-flex align-items-center gap-2">
                        @if(request('bulan'))
                            <input type="hidden" name="bulan" value="{{ request('bulan') }}">
                        @endif
                        <label class="form-label mb-0 small fw-semibold text-secondary text-nowrap">Pilih Semester:</label>
                        <select name="tingkat_kelas_id" class="form-select form-select-sm" onchange="this.form.submit()" style="min-width: 220px;">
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

            @if($tingkatKelasDipilih->id != $generus->tingkat_kelas_id)
            <div class="alert alert-warning py-2 px-3 mb-3 d-flex align-items-center" role="alert">
                <i class="bx bx-info-circle fs-5 me-2"></i>
                <small>
                    Anda sedang melihat <strong>Arsip Riwayat Capaian Semester Lalu ({{ $tingkatKelasDipilih->nama }})</strong>.
                    Seluruh pencapaian kelulusan generus pada semester ini tetap tersimpan utuh.
                </small>
            </div>
            @endif

            <!-- Tampilan Desktop (Tabel) -->
            <div class="table-responsive d-none d-md-block">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 5%">No</th>
                            <th style="width: 15%">Pilar</th>
                            <th style="width: 45%">Materi / Target Capaian</th>
                            <th style="width: 15%">Status</th>
                            <th style="width: 20%">Tanggal Lulus</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($materiList as $index => $materi)
                        @php
                            $prog = $progresMap[$materi->id] ?? null;
                            $isLulus = $prog ? $prog->is_lulus : false;
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><span class="badge bg-label-info">{{ str_replace('_', ' ', $materi->pilar) }}</span></td>
                            <td>
                                <strong>{{ $materi->judul }}</strong>
                                <br><small class="text-muted">{{ $materi->deskripsi }}</small>
                                @if($materi->teks_arab)
                                    <div class="mt-2 p-2 bg-light rounded text-end" dir="rtl" style="font-family: 'Amiri', serif; font-size: 1.1rem;">
                                        {!! nl2br(e($materi->teks_arab)) !!}
                                    </div>
                                @endif
                            </td>
                            <td>
                                @if($isLulus)
                                    <span class="badge bg-success"><i class="bx bx-check me-1"></i> Lulus</span>
                                @else
                                    <span class="badge bg-secondary">Belum Lulus</span>
                                @endif
                            </td>
                            <td>
                                @if($isLulus && $prog->tgl_lulus)
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($prog->tgl_lulus)->translatedFormat('d M Y') }}</small>
                                    <br><small class="text-muted" style="font-size: 0.75rem;">Oleh: {{ $prog->verifikator?->nama_gelar ?? 'Ustadz' }}</small>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Belum ada materi silabus untuk jenjang ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Tampilan Mobile (Kartu Capaian Materi) -->
            <div class="d-block d-md-none">
                @forelse($materiList as $index => $materi)
                    @php
                        $prog = $progresMap[$materi->id] ?? null;
                        $isLulus = $prog ? $prog->is_lulus : false;
                    @endphp
                    <div class="mobile-item-card shadow-sm mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-label-info">{{ str_replace('_', ' ', $materi->pilar) }}</span>
                            @if($isLulus)
                                <span class="badge bg-success"><i class="bx bx-check me-1"></i>Lulus</span>
                            @else
                                <span class="badge bg-secondary">Belum Lulus</span>
                            @endif
                        </div>

                        <h6 class="fw-bold mb-1 text-dark">{{ $index + 1 }}. {{ $materi->judul }}</h6>

                        @if($materi->teks_arab)
                            <div class="arabic-text-preview text-wrap my-2" style="font-size: 1.15rem; max-height: 120px; overflow-y: auto;">
                                {!! nl2br(e($materi->teks_arab)) !!}
                            </div>
                        @endif

                        @if($materi->deskripsi)
                            <small class="text-muted d-block mb-2">{{ $materi->deskripsi }}</small>
                        @endif

                        @if($isLulus && $prog->tgl_lulus)
                            <div class="p-2 bg-light rounded small text-muted">
                                Tanggal Lulus: <strong class="text-dark">{{ \Carbon\Carbon::parse($prog->tgl_lulus)->translatedFormat('d M Y') }}</strong>
                                @if($prog->verifikator)
                                    &bull; Oleh: <em>{{ $prog->verifikator->nama_gelar ?? 'Ustadz' }}</em>
                                @endif
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="text-center py-4 text-muted">
                        <i class="bx bx-book-open fs-2 mb-2 d-block"></i>
                        Belum ada materi silabus untuk jenjang ini.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Tab 2: Riwayat Presensi -->
        <div class="tab-pane fade" id="tab-kehadiran" role="tabpanel">
            <!-- Filter Pemilihan Bulan -->
            <div class="card mb-4 bg-light border shadow-none">
                <div class="card-body py-3">
                    <form action="{{ route('wali.detail', $generus->id) }}" method="GET" class="row g-2 align-items-center" id="formFilterBulan">
                        <input type="hidden" name="tab" value="kehadiran">
                        <div class="col-md-5">
                            <label class="form-label fw-bold mb-1">
                                <i class="bx bx-calendar text-primary me-1"></i> Filter Periode Bulan Presensi
                            </label>
                            <select name="bulan" class="form-select" onchange="document.getElementById('formFilterBulan').submit()">
                                <option value="SEMUA" {{ $bulanDipilih == 'SEMUA' ? 'selected' : '' }}>Semua Bulan (Seluruh Riwayat)</option>
                                @foreach($daftarPilihanBulan as $val => $txt)
                                    <option value="{{ $val }}" {{ $bulanDipilih == $val ? 'selected' : '' }}>{{ $txt }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-7 d-flex justify-content-md-end align-items-center pt-md-3">
                            <div class="text-muted small">
                                Menampilkan: <span class="badge bg-label-primary fs-6">{{ $labelBulan }}</span>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Kartu Persentase Kehadiran Periode Terpilih -->
            <div class="card mb-4 border">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <h6 class="mb-0 fw-bold">Persentase Kehadiran: {{ $labelBulan }}</h6>
                            <small class="text-muted">Total <strong>{{ $totalHadir }} Hadir</strong> dari <strong>{{ $totalSesi }} sesi pertemuan</strong> yang diselenggarakan</small>
                        </div>
                        <h3 class="mb-0 fw-bold {{ $persentaseKehadiran >= 75 ? 'text-success' : ($persentaseKehadiran >= 50 ? 'text-warning' : 'text-danger') }}">
                            {{ $persentaseKehadiran }}%
                        </h3>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar {{ $persentaseKehadiran >= 75 ? 'bg-success' : ($persentaseKehadiran >= 50 ? 'bg-warning' : 'bg-danger') }}"
                             role="progressbar" style="width: {{ $persentaseKehadiran }}%;"
                             aria-valuenow="{{ $persentaseKehadiran }}" aria-valuemin="0" aria-valuemax="100">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kotak Ringkasan Status 4 Kolom -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="card shadow-none border text-center py-2 h-100">
                        <span class="text-success fw-bold fs-3">{{ $totalHadir }}</span>
                        <small class="text-muted fw-semibold">Hadir</small>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card shadow-none border text-center py-2 h-100">
                        <span class="text-info fw-bold fs-3">{{ $totalIzin }}</span>
                        <small class="text-muted fw-semibold">Izin</small>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card shadow-none border text-center py-2 h-100">
                        <span class="text-warning fw-bold fs-3">{{ $totalSakit }}</span>
                        <small class="text-muted fw-semibold">Sakit</small>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card shadow-none border text-center py-2 h-100">
                        <span class="text-danger fw-bold fs-3">{{ $totalAlfa }}</span>
                        <small class="text-muted fw-semibold">Alfa</small>
                    </div>
                </div>
            </div>

            <!-- Tampilan Desktop (Tabel Presensi) -->
            <div class="table-responsive text-nowrap d-none d-md-block">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 5%">No</th>
                            <th>Tanggal Pertemuan</th>
                            <th>Sesi</th>
                            <th>Paket Kelas</th>
                            <th>Status Kehadiran</th>
                            <th>Pengajar / Ustadz</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($historiKehadiran as $index => $row)
                        <tr>
                            <td>{{ $historiKehadiran->firstItem() + $index }}</td>
                            <td>
                                <strong>{{ \Carbon\Carbon::parse($row->kehadiran->tanggal)->translatedFormat('l, d F Y') }}</strong>
                            </td>
                            <td>
                                @if($row->kehadiran->sesi == 'Malam')
                                    <span class="badge bg-label-dark"><i class="bx bx-moon me-1"></i>Malam</span>
                                @elseif($row->kehadiran->sesi == 'Sore')
                                    <span class="badge bg-label-warning"><i class="bx bx-sun me-1"></i>Sore</span>
                                @else
                                    <span class="badge bg-label-info">Pagi</span>
                                @endif
                            </td>
                            <td>{{ $row->kehadiran->paketKelas->nama }}</td>
                            <td>
                                @if($row->status == 'HADIR')
                                    <span class="badge bg-success">Hadir</span>
                                @elseif($row->status == 'IZIN')
                                    <span class="badge bg-info">Izin</span>
                                @elseif($row->status == 'SAKIT')
                                    <span class="badge bg-warning">Sakit</span>
                                @else
                                    <span class="badge bg-danger">Alfa</span>
                                @endif
                            </td>
                            <td>{{ $row->kehadiran->guru?->nama_gelar ?? '-' }}</td>
                            <td>
                                <span class="text-muted small">{{ $row->komentar ?? '-' }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="bx bx-calendar-x fs-2 d-block mb-1 text-secondary"></i>
                                Belum ada riwayat presensi yang tercatat pada periode {{ $labelBulan }}.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Tampilan Mobile (Kartu Riwayat Presensi) -->
            <div class="d-block d-md-none">
                @forelse($historiKehadiran as $index => $row)
                    <div class="mobile-item-card shadow-sm mb-3">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <strong class="text-dark d-block">{{ \Carbon\Carbon::parse($row->kehadiran->tanggal)->translatedFormat('l, d F Y') }}</strong>
                                <small class="text-muted">{{ $row->kehadiran->paketKelas->nama }}</small>
                            </div>
                            @if($row->status == 'HADIR')
                                <span class="badge bg-success">Hadir</span>
                            @elseif($row->status == 'IZIN')
                                <span class="badge bg-info">Izin</span>
                            @elseif($row->status == 'SAKIT')
                                <span class="badge bg-warning">Sakit</span>
                            @else
                                <span class="badge bg-danger">Alfa</span>
                            @endif
                        </div>

                        <div class="d-flex flex-wrap gap-2 small text-muted pt-1 border-top">
                            <div>
                                Sesi:
                                @if($row->kehadiran->sesi == 'Malam')
                                    <span class="badge bg-label-dark">Malam</span>
                                @elseif($row->kehadiran->sesi == 'Sore')
                                    <span class="badge bg-label-warning">Sore</span>
                                @else
                                    <span class="badge bg-label-info">Pagi</span>
                                @endif
                            </div>
                            @if($row->kehadiran->guru)
                                <div>Ustadz: <strong>{{ $row->kehadiran->guru->nama_gelar ?? $row->kehadiran->guru->nama }}</strong></div>
                            @endif
                            @if($row->komentar)
                                <div class="w-100 text-dark fst-italic">Ket: {{ $row->komentar }}</div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted">
                        <i class="bx bx-calendar-x fs-2 d-block mb-1 text-secondary"></i>
                        Belum ada riwayat presensi yang tercatat pada periode {{ $labelBulan }}.
                    </div>
                @endforelse
            </div>

            @if($historiKehadiran->hasPages())
            <div class="mt-3">
                {{ $historiKehadiran->links() }}
            </div>
            @endif
        </div>

        <!-- Tab 3: Jurnal Bacaan & Penderesan di Rumah -->
        <div class="tab-pane fade" id="tab-bacaan" role="tabpanel">
            <!-- Kartu Status Posisi Bacaan Terkini (Warm Sand Accent) -->
            <div class="card mb-4 box-warm-sand shadow-sm border-0">
                <div class="card-body p-3">
                    <div class="row align-items-center">
                        <div class="col-md-7 col-12 mb-3 mb-md-0">
                            <span class="badge bg-warning mb-2 shadow-sm text-white">
                                <i class="bx bx-book-reader me-1"></i> Posisi Bacaan Saat Ini
                            </span>
                            <h4 class="mb-1 fw-bold text-sand">
                                {{ $generus->posisi_bacaan_aktif }}
                            </h4>
                            <p class="text-muted small mb-0">
                                Berdasarkan catatan simakan ustadz di KBM. Penderesan di rumah sangat membantu kelancaran dan kenaikan jilid ananda.
                            </p>
                        </div>
                        <div class="col-md-5 col-12 text-md-end">
                            @if($latestLogBacaan)
                                @php $latestNderes = $latestLogBacaan->penderesan; @endphp
                                @if($latestNderes && $latestNderes->sudah_dideres)
                                    <div class="p-2 px-3 bg-white rounded border d-inline-block text-start">
                                        <small class="text-success fw-bold d-block"><i class="bx bx-check-circle me-1"></i>Penderesan Selesai</small>
                                        <small class="text-muted">{{ $latestNderes->ringkasan_deres }} ({{ $latestNderes->waktu_nderes ? \Carbon\Carbon::parse($latestNderes->waktu_nderes)->diffForHumans() : 'Selesai' }})</small>
                                    </div>
                                @else
                                    <div class="p-2 px-3 bg-white rounded border d-inline-block text-start border-warning">
                                        <small class="text-warning fw-bold d-block"><i class="bx bx-time-five me-1"></i>Perlu Dideres di Rumah</small>
                                        <small class="text-muted">Simakan: {{ \Carbon\Carbon::parse($latestLogBacaan->tanggal)->translatedFormat('d M Y') }}</small>
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Penderesan Hari Ini (Jika Ada Tugas Belum Dideres) -->
            @if($latestLogBacaan && (!$latestLogBacaan->penderesan || !$latestLogBacaan->penderesan->sudah_dideres))
            <div class="card mb-4 border-warning border">
                <div class="card-header bg-label-warning py-3">
                    <h6 class="card-title mb-0 text-dark fw-bold">
                        <i class="bx bx-bell me-1"></i> Tugas Penderesan Rumah Hari Ini
                    </h6>
                    <small class="text-muted">Hasil simakan KBM tanggal {{ \Carbon\Carbon::parse($latestLogBacaan->tanggal)->translatedFormat('l, d F Y') }}</small>
                </div>
                <div class="card-body pt-3">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6 col-12">
                            <div class="p-3 bg-light rounded">
                                <small class="text-muted d-block">Materi Simakan Guru:</small>
                                <strong class="fs-6 text-dark d-block mb-1">{{ $latestLogBacaan->ringkasan_bacaan }}</strong>
                                <span class="badge {{ $latestLogBacaan->status_bacaan === 'LANJUT' ? 'bg-success' : 'bg-warning' }} me-1">
                                    {{ $latestLogBacaan->status_bacaan }}
                                </span>
                                <small class="text-muted">Kualitas: {{ $latestLogBacaan->nilai_kelancaran }}</small>
                            </div>
                        </div>
                        <div class="col-md-6 col-12">
                            <div class="p-3 bg-light rounded">
                                <small class="text-muted d-block">Catatan / Bimbingan Ustadz:</small>
                                <strong class="text-dark d-block">
                                    {{ $latestLogBacaan->catatan_guru ? '"' . $latestLogBacaan->catatan_guru . '"' : 'Tidak ada catatan khusus.' }}
                                </strong>
                                <small class="text-muted mt-1 d-block">Oleh: {{ $latestLogBacaan->guru?->nama_gelar ?? $latestLogBacaan->guru?->nama ?? 'Ustadz' }}</small>
                            </div>
                        </div>
                    </div>

                    <!-- FORM KONFIRMASI DIBEDAKAN SESUAI TIPE BACAAN -->
                    <form action="{{ route('wali.penderesan.konfirmasi', $latestLogBacaan->id) }}" method="POST">
                        @csrf
                        <div class="p-3 border rounded bg-white">
                            <h6 class="fw-bold mb-3 text-primary">
                                <i class="bx bx-edit me-1"></i> Form Konfirmasi Penderesan di Rumah
                            </h6>

                            @if($latestLogBacaan->tipe_bacaan === 'TILAWATI')
                                <!-- Form Khusus Tilawaty (Hanya Halaman Saja) -->
                                <div class="row g-3">
                                    <div class="col-md-4 col-12">
                                        <label class="form-label fw-bold">Halaman yang Dideres <span class="text-danger">*</span></label>
                                        <input type="number" name="halaman_dideres" class="form-control" min="1" max="44" value="{{ old('halaman_dideres', $latestLogBacaan->halaman_tilawaty ?? 1) }}" required>
                                        <small class="text-muted">{{ $latestLogBacaan->tilawaty?->judul ?? 'Tilawaty' }} (1-44)</small>
                                    </div>
                                    <div class="col-md-8 col-12">
                                        <label class="form-label fw-bold">Catatan Pendampingan Orang Tua</label>
                                        <input type="text" name="catatan_wali" class="form-control" value="{{ old('catatan_wali') }}" placeholder="Contoh: Alhamdulillah sudah diulang 3x lancar bersama Ibu.">
                                    </div>
                                </div>
                            @else
                                <!-- Form Khusus Al-Qur'an (Rentang Ayat Saja) -->
                                <div class="row g-3">
                                    <div class="col-md-3 col-6">
                                        <label class="form-label fw-bold">Ayat Awal Dideres <span class="text-danger">*</span></label>
                                        <input type="number" name="ayat_awal_dideres" class="form-control" min="1" value="{{ old('ayat_awal_dideres', $latestLogBacaan->ayat_awal ?? 1) }}" required>
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <label class="form-label fw-bold">Ayat Akhir Dideres <span class="text-danger">*</span></label>
                                        <input type="number" name="ayat_akhir_dideres" class="form-control" min="1" value="{{ old('ayat_akhir_dideres', $latestLogBacaan->ayat_akhir ?? 10) }}" required>
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <label class="form-label fw-bold">Catatan Pendampingan Orang Tua</label>
                                        <input type="text" name="catatan_wali" class="form-control" value="{{ old('catatan_wali') }}" placeholder="Contoh: Sudah dibaca tartil dan diingatkan tajwidnya.">
                                    </div>
                                </div>
                            @endif

                            <div class="mt-3 text-end">
                                <button type="submit" class="btn btn-success w-100 w-sm-auto py-2 fs-6 fw-semibold">
                                    <i class="bx bx-check-circle me-1"></i> Simpan Konfirmasi Penderesan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            @endif

            <!-- Tabel Histori Seluruh Bacaan & Penderesan -->
            <div class="card">
                <div class="card-header border-bottom py-3">
                    <h6 class="card-title mb-0 fw-bold">Riwayat Simakan KBM & Penderesan di Rumah</h6>
                </div>

                <!-- Tampilan Desktop (Tabel) -->
                <div class="table-responsive text-nowrap d-none d-md-block">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Materi Bacaan</th>
                                <th>Status Simakan</th>
                                <th>Catatan Ustadz</th>
                                <th>Status Penderesan Rumah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($riwayatBacaan as $log)
                                @php $deres = $log->penderesan; @endphp
                                <tr>
                                    <td>
                                        <strong class="d-block">{{ \Carbon\Carbon::parse($log->tanggal)->translatedFormat('d M Y') }}</strong>
                                        <small class="text-muted">{{ $log->guru?->nama_gelar ?? $log->guru?->nama ?? 'Ustadz' }}</small>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($log->tipe_bacaan === 'QURAN')
                                                <span class="badge bg-label-success me-2">Al-Qur'an</span>
                                            @else
                                                <span class="badge bg-label-info me-2">Tilawaty</span>
                                            @endif
                                            <span class="fw-bold text-dark">{{ $log->ringkasan_bacaan }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge {{ $log->status_bacaan === 'LANJUT' ? 'bg-label-success' : 'bg-label-warning' }}">
                                            {{ $log->status_bacaan }}
                                        </span>
                                        <small class="text-muted d-block">{{ $log->nilai_kelancaran }}</small>
                                    </td>
                                    <td>
                                        @if($log->catatan_guru)
                                            <span class="small text-muted fst-italic">"{{ $log->catatan_guru }}"</span>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($deres && $deres->sudah_dideres)
                                            <span class="badge bg-label-success mb-1">
                                                <i class="bx bx-check-double me-1"></i>Sudah Dideres
                                            </span>
                                            <small class="d-block text-muted">
                                                {{ $deres->ringkasan_deres }}
                                                @if($deres->catatan_wali)
                                                    &bull; <em>"{{ $deres->catatan_wali }}"</em>
                                                @endif
                                            </small>
                                        @else
                                            <span class="badge bg-label-warning">
                                                <i class="bx bx-time-five me-1"></i>Belum Dideres
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        Belum ada riwayat catatan bacaan untuk generus ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Tampilan Mobile (Kartu Riwayat Bacaan) -->
                <div class="d-block d-md-none p-3 pt-2">
                    @forelse($riwayatBacaan as $log)
                        @php $deres = $log->penderesan; @endphp
                        <div class="mobile-item-card shadow-sm mb-3">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <div class="d-flex align-items-center">
                                        @if($log->tipe_bacaan === 'QURAN')
                                            <span class="badge bg-label-success me-1">Al-Qur'an</span>
                                        @else
                                            <span class="badge bg-label-info me-1">Tilawaty</span>
                                        @endif
                                        <strong class="text-dark fs-6">{{ $log->ringkasan_bacaan }}</strong>
                                    </div>
                                    <small class="text-muted">
                                        {{ \Carbon\Carbon::parse($log->tanggal)->translatedFormat('d M Y') }} &bull; Oleh {{ $log->guru?->nama_gelar ?? 'Ustadz' }}
                                    </small>
                                </div>
                                <span class="badge {{ $log->status_bacaan === 'LANJUT' ? 'bg-label-success' : 'bg-label-warning' }}">
                                    {{ $log->status_bacaan }}
                                </span>
                            </div>

                            <div class="p-2 bg-light rounded small mb-2">
                                @if($log->catatan_guru)
                                    <div class="mb-1">
                                        <small class="text-muted d-block">Catatan Guru:</small>
                                        <span class="text-dark fst-italic">"{{ $log->catatan_guru }}"</span>
                                    </div>
                                @endif
                                <div class="d-flex justify-content-between align-items-center mt-1">
                                    <span class="text-muted">Deres di Rumah:</span>
                                    @if($deres && $deres->sudah_dideres)
                                        <span class="badge bg-label-success">
                                            <i class="bx bx-check-double me-1"></i>Sudah Dideres
                                        </span>
                                    @else
                                        <span class="badge bg-label-warning">
                                            <i class="bx bx-time-five me-1"></i>Belum Dideres
                                        </span>
                                    @endif
                                </div>
                                @if($deres && $deres->catatan_wali)
                                    <div class="mt-1 pt-1 border-top text-muted fst-italic">
                                        Catatan Orang Tua: "{{ $deres->catatan_wali }}"
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted">
                            <i class="bx bx-history fs-2 mb-2 d-block"></i>
                            Belum ada riwayat catatan bacaan untuk generus ini.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('page-js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Otomatis aktifkan tab jika ada query parameter
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('bulan') || urlParams.get('tab') === 'kehadiran') {
        const tabTrigger = document.querySelector('[data-bs-target="#tab-kehadiran"]');
        if (tabTrigger) {
            const tab = new bootstrap.Tab(tabTrigger);
            tab.show();
        }
    } else if (urlParams.get('tab') === 'bacaan') {
        const tabTrigger = document.querySelector('[data-bs-target="#tab-bacaan"]');
        if (tabTrigger) {
            const tab = new bootstrap.Tab(tabTrigger);
            tab.show();
        }
    }
});
</script>
@endpush

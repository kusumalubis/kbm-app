@extends('layouts.app')

@section('title', 'Log Bacaan - ' . $paketKelas->nama)

@section('content')
<!-- Tombol Navigasi -->
<div class="mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
        <a href="{{ route('guru.presensi.index') }}" class="btn btn-sm btn-secondary">
            <i class="bx bx-arrow-back me-1"></i> Kembali
        </a>
        <a href="{{ route('guru.presensi.create', $paketKelas->id) }}" class="btn btn-sm btn-outline-primary ms-1">
            <i class="bx bx-check-square me-1"></i> Input Presensi Kelas Ini
        </a>
    </div>
    <span class="badge bg-label-info fs-6">
        <i class="bx bx-calendar me-1"></i> Periode {{ $paketKelas->tahun_ajaran }} ({{ $paketKelas->semester }})
    </span>
</div>

<!-- Header Info Paket Kelas -->
<div class="card mb-4 border-top border-info border-3">
    <div class="card-body">
        <div class="row align-items-center g-3">
            <div class="col-md-7 col-12">
                <div class="d-flex align-items-center">
                    <div class="avatar avatar-md me-3">
                        <span class="avatar-initial rounded bg-label-info fs-4">
                            <i class="bx bx-book-reader"></i>
                        </span>
                    </div>
                    <div>
                        <h4 class="card-title text-dark mb-1 fw-bold">{{ $paketKelas->nama }}</h4>
                        <div class="text-muted small">
                            <span class="badge bg-label-primary font-monospace">{{ $paketKelas->tipe }}</span> &bull;
                            Jadwal: <span class="badge bg-label-warning">Sesi {{ $paketKelas->sesi }}</span> &bull;
                            Pengampu: <strong>{{ $paketKelas->guru?->nama_gelar ?? $paketKelas->guru?->nama ?? 'Belum Ditentukan' }}</strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Selector Generus -->
            <div class="col-md-5 col-12">
                <div class="p-3 bg-light rounded border">
                    <label class="form-label fw-bold mb-1 text-dark" for="quickSantriSelect">
                        <i class="bx bx-user-check text-info me-1"></i> Pilih Generus untuk Disimak:
                    </label>
                    <div class="input-group">
                        <select id="quickSantriSelect" class="form-select">
                            <option value="">-- Pilih Generus --</option>
                            @foreach($anggotaList as $santri)
                                <option value="{{ $santri->id }}">
                                    {{ $santri->nama_lengkap }} ({{ $santri->posisi_bacaan_aktif }})
                                </option>
                            @endforeach
                        </select>
                        <button type="button" class="btn btn-info" id="btnBukaSimakan">
                            <i class="bx bx-edit me-1"></i> Simak
                        </button>
                    </div>
                    <small class="text-muted d-block mt-1">Pilih generus untuk langsung membuka lembar input simakan.</small>
                </div>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible" role="alert">
        <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Tabel Anggota Paket Kelas -->
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom">
        <div>
            <h5 class="card-title mb-0">Daftar Generus {{ $paketKelas->nama }}</h5>
            <small class="text-muted">Pilih generus yang sedang maju membaca untuk dicatat hasil simakannya.</small>
        </div>
        <span class="badge bg-label-secondary">{{ $anggotaList->count() }} Generus Terdaftar</span>
    </div>

    <!-- Tampilan Desktop (Tabel) -->
    <div class="table-responsive text-nowrap d-none d-md-block">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Generus</th>
                    <th>Jenjang Materi</th>
                    <th>Posisi Bacaan Terkini</th>
                    <th>Simakan Terakhir</th>
                    <th>Penderesan Rumah</th>
                    <th class="text-center" style="width: 140px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($anggotaList as $index => $santri)
                    @php
                        $latest = $santri->latestLogBacaan;
                        $penderesan = $latest?->penderesan;
                    @endphp
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar avatar-sm me-2">
                                    <span class="avatar-initial rounded-circle {{ $santri->jenis_kelamin == 'L' ? 'bg-label-info' : 'bg-label-danger' }}">
                                        {{ strtoupper(substr($santri->nama_lengkap, 0, 1)) }}
                                    </span>
                                </div>
                                <div>
                                    <strong class="d-block text-dark">{{ $santri->nama_lengkap }}</strong>
                                    <small class="text-muted">NISN: {{ $santri->nisn ?? '-' }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-label-primary">
                                {{ $santri->tingkatKelas?->nama ?? '-' }}
                            </span>
                        </td>
                        <td>
                            @if($latest)
                                @if($latest->tipe_bacaan === 'QURAN')
                                    <span class="badge bg-label-success">
                                        <i class="bx bx-book me-1"></i> {{ $latest->ringkasan_bacaan }}
                                    </span>
                                @else
                                    <span class="badge bg-label-info">
                                        <i class="bx bx-book-open me-1"></i> {{ $latest->ringkasan_bacaan }}
                                    </span>
                                @endif
                            @else
                                <span class="badge bg-label-secondary">Belum ada simakan</span>
                            @endif
                        </td>
                        <td>
                            @if($latest)
                                <div>
                                    <small class="fw-semibold text-dark d-block">
                                        {{ \Carbon\Carbon::parse($latest->tanggal)->translatedFormat('d M Y') }}
                                    </small>
                                    <span class="badge {{ $latest->status_bacaan === 'LANJUT' ? 'bg-label-success' : ($latest->status_bacaan === 'KHATAM_JILID' ? 'bg-success' : 'bg-label-warning') }}" style="font-size: 0.7rem;">
                                        {{ $latest->status_bacaan }}
                                    </span>
                                    <small class="text-muted">({{ $latest->nilai_kelancaran }})</small>
                                </div>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td>
                            @if($penderesan)
                                @if($penderesan->sudah_dideres)
                                    <span class="badge bg-label-success">
                                        <i class="bx bx-check-double me-1"></i> Sudah Dideres
                                    </span>
                                    @if($penderesan->catatan_wali)
                                        <small class="d-block text-muted text-truncate" style="max-width: 150px;" title="{{ $penderesan->catatan_wali }}">
                                            "{{ $penderesan->catatan_wali }}"
                                        </small>
                                    @endif
                                @else
                                    <span class="badge bg-label-warning">
                                        <i class="bx bx-time-five me-1"></i> Belum Dideres
                                    </span>
                                @endif
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('guru.bacaan.show', $santri->id) }}?from_paket={{ $paketKelas->id }}" class="btn btn-sm btn-info">
                                <i class="bx bx-edit me-1"></i> Simak
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="bx bx-info-circle fs-3 mb-2 d-block"></i>
                            Belum ada generus yang dimasukkan ke Paket Kelas ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Tampilan Mobile (Kartu Generus Ramah Jari) -->
    <div class="d-block d-md-none p-3 pt-2">
        @forelse($anggotaList as $index => $santri)
            @php
                $latest = $santri->latestLogBacaan;
                $penderesan = $latest?->penderesan;
            @endphp
            <div class="mobile-item-card shadow-sm mb-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-sm me-2">
                            <span class="avatar-initial rounded-circle {{ $santri->jenis_kelamin == 'L' ? 'bg-label-info' : 'bg-label-danger' }}">
                                {{ strtoupper(substr($santri->nama_lengkap, 0, 1)) }}
                            </span>
                        </div>
                        <div>
                            <strong class="text-dark d-block" style="font-size: 0.95rem;">{{ $santri->nama_lengkap }}</strong>
                            <small class="text-muted">NISN: {{ $santri->nisn ?? '-' }}</small>
                        </div>
                    </div>
                    <span class="badge bg-label-primary">{{ $santri->tingkatKelas?->nama ?? '-' }}</span>
                </div>

                <div class="p-2 bg-light rounded mb-3 small">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-muted">Posisi Bacaan:</span>
                        @if($latest)
                            <strong class="text-primary">{{ $latest->ringkasan_bacaan }}</strong>
                        @else
                            <span class="text-muted fst-italic">Belum ada simakan</span>
                        @endif
                    </div>
                    @if($latest)
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-muted">Status Guru:</span>
                        <div>
                            <span class="badge {{ $latest->status_bacaan === 'LANJUT' ? 'bg-label-success' : 'bg-label-warning' }}" style="font-size: 0.7rem;">
                                {{ $latest->status_bacaan }}
                            </span>
                            <span class="text-muted">({{ $latest->nilai_kelancaran }})</span>
                        </div>
                    </div>
                    @endif
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Deres Rumah:</span>
                        @if($penderesan && $penderesan->sudah_dideres)
                            <span class="badge bg-label-success" style="font-size: 0.7rem;">
                                <i class="bx bx-check-double me-1"></i>Sudah Dideres
                            </span>
                        @else
                            <span class="badge bg-label-warning" style="font-size: 0.7rem;">
                                <i class="bx bx-time-five me-1"></i>Belum Dideres
                            </span>
                        @endif
                    </div>
                </div>

                <a href="{{ route('guru.bacaan.show', $santri->id) }}?from_paket={{ $paketKelas->id }}" class="btn btn-info w-100 py-2 d-flex align-items-center justify-content-center fw-semibold">
                    <i class="bx bx-edit me-1 fs-5"></i> Simak Bacaan Generus
                </a>
            </div>
        @empty
            <div class="text-center py-4 text-muted">
                <i class="bx bx-info-circle fs-3 mb-2 d-block"></i>
                Belum ada generus yang dimasukkan ke Paket Kelas ini.
            </div>
        @endforelse
    </div>
</div>
@endsection

@push('page-js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const select = document.getElementById('quickSantriSelect');
    const btn = document.getElementById('btnBukaSimakan');

    function bukaSimakan() {
        const santriId = select.value;
        if (!santriId) {
            alert('Silakan pilih salah satu generus terlebih dahulu.');
            return;
        }
        window.location.href = `{{ url('/guru/bacaan') }}/${santriId}?from_paket={{ $paketKelas->id }}`;
    }

    btn.addEventListener('click', bukaSimakan);
    select.addEventListener('change', function () {
        if (this.value) {
            bukaSimakan();
        }
    });
});
</script>
@endpush


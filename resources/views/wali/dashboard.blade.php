@extends('layouts.app')

@section('title', 'Portal Wali Generus - KBM Sarsel')

@section('content')
<div class="row">
    <!-- Header Banner Wali -->
    <div class="col-12 mb-4">
        <div class="card border-0 shadow-sm overflow-hidden" style="background: linear-gradient(135deg, #059669 0%, #047857 100%);">
            <div class="card-body p-4 text-white">
                <div class="d-flex align-items-center">
                    <div class="avatar avatar-lg me-3 flex-shrink-0">
                        <span class="avatar-initial rounded-circle bg-white text-success fs-3 shadow-sm">
                            <i class="bx bx-home-heart"></i>
                        </span>
                    </div>
                    <div>
                        <h4 class="text-white mb-1 fw-bold">Ahlan wa Sahlan, {{ auth()->user()->nama_gelar }}!</h4>
                        <p class="mb-0 text-white text-opacity-90 small">
                            Pantau kehadiran, pencapaian materi kurikulum, dan bimbingan penderesan Al-Qur'an/Tilawaty putra-putri Anda.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kartu Anak-anak -->
    @forelse($anakList as $anak)
    @php
        $totalMateri = $anak->tingkatKelas?->materi?->count() ?? 0;
        $lulusCount = $anak->progres->where('is_lulus', true)->count();
        $persenMateri = $totalMateri > 0 ? round(($lulusCount / $totalMateri) * 100) : 0;
    @endphp
    <div class="col-md-6 col-12 mb-4">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="badge bg-label-info fw-semibold">{{ $anak->tingkatKelas?->nama ?? 'Generus' }}</span>
                    <span class="badge bg-label-secondary font-monospace">NISN: {{ $anak->nisn ?? '-' }}</span>
                </div>

                <div class="d-flex align-items-center mb-3">
                    <div class="avatar avatar-md me-3 flex-shrink-0">
                        <span class="avatar-initial rounded-circle {{ $anak->jenis_kelamin == 'L' ? 'bg-label-info text-info' : 'bg-label-danger text-danger' }} fs-5 fw-bold">
                            {{ strtoupper(substr($anak->nama_lengkap, 0, 1)) }}
                        </span>
                    </div>
                    <div class="overflow-hidden">
                        <h5 class="card-title fw-bold text-dark mb-0 text-truncate">{{ $anak->nama_lengkap }}</h5>
                        <small class="text-muted">
                            <i class="bx {{ $anak->jenis_kelamin == 'L' ? 'bx-male text-info' : 'bx-female text-danger' }} me-1"></i>
                            {{ $anak->jenis_kelamin == 'L' ? 'Laki-laki (Putra)' : 'Perempuan (Putri)' }}
                        </small>
                    </div>
                </div>

                <!-- Posisi Bacaan Terkini (Warm Sand Parchment) -->
                <div class="p-3 box-warm-sand mb-3 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <i class="bx bx-book-reader fs-4 text-warning me-2"></i>
                        <span class="text-muted small">Posisi Bacaan:</span>
                    </div>
                    <strong class="text-sand text-end small">{{ $anak->posisi_bacaan_aktif }}</strong>
                </div>

                <!-- Capaian Materi Kurikulum -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <small class="fw-semibold text-muted">Capaian Materi Kurikulum:</small>
                        <small class="fw-bold text-success">{{ $persenMateri }}% <span class="text-muted fw-normal">({{ $lulusCount }}/{{ $totalMateri }})</span></small>
                    </div>
                    <div class="progress" style="height: 8px; border-radius: 4px;">
                        <div class="progress-bar bg-success" style="width: {{ $persenMateri }}%;"></div>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <a href="{{ route('wali.penderesan.index', ['generus_id' => $anak->id]) }}" class="btn btn-warning py-2 d-flex align-items-center justify-content-center fw-semibold shadow-sm">
                        <i class="bx bx-book-reader me-2 fs-5"></i> Jurnal Penderesan Rumah
                    </a>
                    <a href="{{ route('wali.detail', $anak->id) }}" class="btn btn-outline-primary py-2 d-flex align-items-center justify-content-center fw-semibold">
                        <i class="bx bx-show me-2 fs-5"></i> Rapor Monitoring Lengkap
                    </a>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card text-center py-5 border-0 shadow-sm">
            <div class="card-body">
                <i class="bx bx-user-x fs-1 text-muted mb-2 d-block"></i>
                <h5 class="text-muted fw-bold">Belum ada data generus yang ditautkan ke akun Anda.</h5>
                <p class="text-muted small mb-0">Silakan hubungi pengurus atau ustadz KBM untuk menautkan akun wali Anda ke data generus putra/putri.</p>
            </div>
        </div>
    </div>
    @endforelse
</div>
@endsection

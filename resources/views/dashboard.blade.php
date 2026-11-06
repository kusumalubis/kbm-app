@extends('layouts.app')

@section('title', 'Dashboard - KBM Sarsel')

@section('content')
<div class="row">
    <!-- ========================================================================= -->
    <!-- 1. HERO BANNER: GREETING & STATUS IDENTITAS RESMI -->
    <!-- ========================================================================= -->
    <div class="col-12 mb-4">
        <div class="card border-0 shadow-sm overflow-hidden" style="background: linear-gradient(135deg, #0d9488 0%, #115e59 100%);">
            <div class="card-body p-4 text-white">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="d-none d-sm-flex align-items-center justify-content-center rounded-3 bg-white p-1 shadow-sm flex-shrink-0" style="width: 58px; height: 58px;">
                            <img src="{{ asset('assets/img/logo-kbm-sm.png') }}" alt="Logo KBM" style="width: 100%; height: 100%; object-fit: contain;">
                        </div>
                        <div>
                            <div class="d-inline-flex align-items-center px-3 py-1 rounded-pill small mb-1 shadow-sm" style="background: rgba(254, 243, 199, 0.2); border: 1px solid rgba(253, 230, 138, 0.45); color: #fef3c7;">
                                <i class="bx bx-calendar me-1 text-warning"></i> {{ $todayDate }}
                            </div>
                            <h3 class="fw-bold text-white mb-1">
                                {{ $salam }}, {{ $user->namaGelar }}! 👋
                            </h3>
                            <p class="text-white text-opacity-85 mb-0 small">
                                Sistem Manajemen KBM & Presensi Terpadu KBM Sarakan Selatan.
                            </p>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 flex-shrink-0">
                        <span class="badge bg-warning text-white px-3 py-2 fw-bold text-uppercase shadow-sm" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                            <i class="bx bx-badge-check me-1"></i> Peran: {{ $user->getActiveRoleLabel() }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 2. DASHBOARD KHUSUS WALI GENERUS (ORANG TUA) - CLEAN & FOCUS -->
    <!-- ========================================================================= -->
    @if($activeRole === 'wali')
        {{-- <div class="col-12 mb-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="text-muted fw-bold text-uppercase mb-0 small" style="letter-spacing: 0.5px;">
                    <i class="bx bx-home-heart me-1 text-primary"></i> Monitoring Putra / Putri Anda
                </h6>
                <a href="{{ route('wali.penderesan.index') }}" class="btn btn-sm btn-outline-warning d-inline-flex align-items-center">
                    <i class="bx bx-book-reader me-1"></i> Jurnal Penderesan Rumah
                    @if(isset($pendingPenderesanCount) && $pendingPenderesanCount > 0)
                        <span class="badge bg-danger ms-1 px-1">{{ $pendingPenderesanCount }}</span>
                    @endif
                </a>
            </div>
        </div> --}}

        <div class="row g-3">

            {{-- Pantau Anak --}}
            <div class="col-6 col-md-4">
                <a href="{{ route('wali.dashboard') }}"
                class="card card-hover border-0 shadow-sm h-100 text-decoration-none">
                    <div class="card-body p-3 p-md-4 text-center d-flex flex-column align-items-center justify-content-center">
                        <div class="avatar avatar-md mx-auto mb-2 bg-label-success rounded-circle d-flex align-items-center justify-content-center">
                            <i class="bx bx-home-heart fs-3 text-success"></i>
                        </div>
                        <h6 class="fw-bold mb-1 text-dark">Pantau Anak</h6>
                        <small class="text-muted d-none d-sm-block">Rapor & capaian generus</small>
                    </div>
                </a>
            </div>

            {{-- Penderesan Rumah --}}
            <div class="col-6 col-md-4">
                <a href="{{ route('wali.penderesan.index') }}"
                class="card card-hover border-0 shadow-sm h-100 text-decoration-none position-relative">

                    @if(isset($pendingPenderesanCount) && $pendingPenderesanCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                            style="z-index: 1;">
                            {{ $pendingPenderesanCount }}
                        </span>
                    @endif

                    <div class="card-body p-3 p-md-4 text-center d-flex flex-column align-items-center justify-content-center">
                        <div class="avatar avatar-md mx-auto mb-2 bg-label-warning rounded-circle d-flex align-items-center justify-content-center">
                            <i class="bx bx-book-reader fs-3 text-label-warning"></i>
                        </div>
                        <h6 class="fw-bold mb-1 text-dark">Penderesan Rumah</h6>
                        <small class="text-muted d-none d-sm-block">Konfirmasi nderes harian</small>
                    </div>
                </a>
            </div>

            {{-- Jumlah Generus --}}
            <div class="col-6 col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-3 p-md-4 text-center d-flex flex-column align-items-center justify-content-center">
                        <div class="avatar avatar-md mx-auto mb-2 bg-label-success rounded-circle d-flex align-items-center justify-content-center">
                            <i class="bx bx-group fs-3 text-success"></i>
                        </div>
                        <h6 class="fw-bold mb-1 text-dark">Putra / Putri</h6>
                        <h5 class="mb-0 fw-bold text-dark">{{ $anakList->count() }} Generus</h5>
                        <small class="text-success fw-semibold" style="font-size: 0.7rem;">Terdaftar di KBM</small>
                    </div>
                </div>
            </div>

        </div>

    @endif

    <!-- ========================================================================= -->
    <!-- 3. DASHBOARD KHUSUS GURU / USTADZ - CLEAN & FOCUSED -->
    <!-- ========================================================================= -->
    @if($activeRole === 'guru')
        <!-- 3 KPI Cards Ringkas -->
        <div class="col-12 mb-4">
            <div class="row g-2 g-md-3">
                <div class="col-md-4 col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-3 d-flex align-items-center">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-layer fs-4"></i></span>
                            </div>
                            <div>
                                <small class="text-muted d-block">Paket Kelas Diampu</small>
                                <h4 class="card-title mb-0 fw-bold text-dark">{{ $myPaketKelas->count() }} <span class="fs-6 fw-normal text-muted">Paket</span></h4>
                                <small class="text-primary fw-semibold" style="font-size: 0.72rem;">{{ $totalMuridBinaan }} Total Santri</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-3 d-flex align-items-center">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded {{ $kelasBelumPresensiCount > 0 ? 'bg-label-warning text-warning' : 'bg-label-success text-success' }}">
                                    <i class="bx {{ $kelasBelumPresensiCount > 0 ? 'bx-time-five' : 'bx-check-double' }} fs-4"></i>
                                </span>
                            </div>
                            <div>
                                <small class="text-muted d-block">Status Presensi Hari Ini</small>
                                <h4 class="card-title mb-0 fw-bold {{ $kelasBelumPresensiCount > 0 ? 'text-warning' : 'text-success' }}">
                                    {{ count($presensiHariIniIds) }} / {{ $myPaketKelas->count() }}
                                </h4>
                                <small class="{{ $kelasBelumPresensiCount > 0 ? 'text-warning' : 'text-success' }} fw-semibold" style="font-size: 0.72rem;">
                                    {{ $kelasBelumPresensiCount > 0 ? $kelasBelumPresensiCount . ' Kelas Perlu Diabsen' : 'Semua Kelas Sudah Terisi' }}
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-3 d-flex align-items-center">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-info"><i class="bx bx-book-reader fs-4"></i></span>
                            </div>
                            <div>
                                <small class="text-muted d-block">Simakan Santri Tercatat</small>
                                <h4 class="card-title mb-0 fw-bold text-dark">{{ $myRecentBacaan->count() }} <span class="fs-6 fw-normal text-muted">Aktivitas</span></h4>
                                <small class="text-muted" style="font-size: 0.72rem;">Pencatatan Terkini</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Fokus Hari Ini: Daftar Paket Kelas Guru -->
        <div class="col-12 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header border-bottom py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0 fw-bold text-dark">
                            <i class="bx bx-calendar-check me-1 text-primary"></i> Kelas Belajar Anda Hari Ini
                        </h6>
                    </div>
                    <a href="{{ route('guru.presensi.index') }}" class="btn btn-sm btn-outline-primary">
                        Semua Kelas <i class="bx bx-chevron-right ms-1"></i>
                    </a>
                </div>

                <div class="card-body p-3">
                    @if($myPaketKelas->isEmpty())
                        <div class="text-center py-4 text-muted">
                            <i class="bx bx-folder-open fs-2 mb-2 d-block text-secondary"></i>
                            Anda belum ditugaskan sebagai pengampu paket kelas manapun saat ini.
                        </div>
                    @else
                        <div class="row g-3">
                            @foreach($myPaketKelas as $paket)
                            <div class="col-md-6 col-12">
                                <div class="card border h-100 shadow-none p-3 {{ $paket->sudah_presensi_hari_ini ? 'bg-light bg-opacity-50' : 'border-primary border-opacity-50' }}">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div>
                                            <h6 class="fw-bold mb-1 text-dark">{{ $paket->nama }}</h6>
                                            <small class="text-muted">
                                                <i class="bx bx-time me-1"></i> Sesi {{ $paket->sesi }} ({{ $paket->jam_belajar ?? '16.30 - 17.30' }})
                                            </small>
                                        </div>
                                        <span class="badge bg-label-info">{{ $paket->anggota_count }} Santri</span>
                                    </div>

                                    <div class="d-flex align-items-center justify-content-between pt-2 border-top mt-2">
                                        <div>
                                            @if($paket->sudah_presensi_hari_ini)
                                                <span class="badge bg-label-success">
                                                    <i class="bx bx-check-circle me-1"></i> Terisi
                                                </span>
                                            @else
                                                <span class="badge bg-label-warning">
                                                    <i class="bx bx-time-five me-1"></i> Belum Diabsen
                                                </span>
                                            @endif
                                        </div>

                                        <div class="d-flex gap-1">
                                            <a href="{{ route('guru.presensi.create', $paket->id) }}" class="btn btn-sm {{ $paket->sudah_presensi_hari_ini ? 'btn-outline-primary' : 'btn-primary' }} py-1 px-3">
                                                <i class="bx bx-check-square me-1"></i> {{ $paket->sudah_presensi_hari_ini ? 'Edit Absen' : 'Isi Absen' }}
                                            </a>
                                            <a href="{{ route('guru.presensi.bacaan', $paket->id) }}" class="btn btn-sm btn-outline-info py-1 px-2" title="Simakan Bacaan">
                                                <i class="bx bx-book-reader"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <!-- ========================================================================= -->
    <!-- 4. DASHBOARD KHUSUS ADMINISTRATOR & PENGURUS - CLEAN EXECUTIVE SUMMARY -->
    <!-- ========================================================================= -->
    @if(in_array($activeRole, ['admin', 'pengurus']) && $activeRole !== 'guru')
        <!-- 4 Vital KPI Cards -->
        <div class="col-12 mb-4">
            <div class="row g-2 g-md-3">
                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-3 d-flex align-items-center">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-group fs-4"></i></span>
                            </div>
                            <div>
                                <small class="text-muted d-block">Total Generus</small>
                                <h4 class="card-title mb-0 fw-bold text-dark">{{ $totalGenerus }}</h4>
                                <small class="text-muted font-monospace" style="font-size: 0.7rem;">{{ $totalGenerusL }}L / {{ $totalGenerusP }}P</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-3 d-flex align-items-center">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-info"><i class="bx bx-layer fs-4"></i></span>
                            </div>
                            <div>
                                <small class="text-muted d-block">Paket Kelas</small>
                                <h4 class="card-title mb-0 fw-bold text-dark">{{ $totalPaketKelas }}</h4>
                                <small class="text-muted" style="font-size: 0.7rem;">Rombel Aktif</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-3 d-flex align-items-center">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-success"><i class="bx bx-check-double fs-4"></i></span>
                            </div>
                            <div>
                                <small class="text-muted d-block">Presensi Hari Ini</small>
                                <h4 class="card-title mb-0 fw-bold text-dark">{{ $presensiHariIniCount }} / {{ $totalPaketKelas }}</h4>
                                <small class="text-success fw-semibold" style="font-size: 0.7rem;">Kelas Terisi</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-3 d-flex align-items-center">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-warning"><i class="bx bx-chalkboard fs-4"></i></span>
                            </div>
                            <div>
                                <small class="text-muted d-block">Guru & Wali</small>
                                <h4 class="card-title mb-0 fw-bold text-dark">{{ $totalGuru }} <span class="fs-6 fw-normal text-muted">Guru</span></h4>
                                <small class="text-muted" style="font-size: 0.7rem;">{{ $totalWali }} Akun Wali</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2 Kolom Ringkas: Status Keterisian Hari Ini & Simakan Terkini -->
        <div class="col-lg-7 col-12 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h6 class="card-title mb-0 fw-bold text-dark">
                        <i class="bx bx-calendar-check me-1 text-primary"></i> Keterisian Presensi Hari Ini
                    </h6>
                    <a href="{{ route('admin.paket-kelas.index') }}" class="btn btn-sm btn-outline-primary">
                        Kelola Kelas <i class="bx bx-chevron-right ms-1"></i>
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive text-nowrap">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Paket Kelas</th>
                                    <th>Sesi</th>
                                    <th>Ustadz</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($paketKelasHariIni ?? [] as $pkt)
                                <tr>
                                    <td>
                                        <strong>{{ $pkt->nama }}</strong>
                                        <small class="d-block text-muted">{{ $pkt->anggota_count }} Santri</small>
                                    </td>
                                    <td>
                                        <span class="badge {{ $pkt->sesi == 'Malam' ? 'bg-label-dark' : ($pkt->sesi == 'Sore' ? 'bg-label-warning' : 'bg-label-info') }}">
                                            {{ $pkt->sesi }}
                                        </span>
                                    </td>
                                    <td><small>{{ $pkt->guru?->nama_gelar ?? 'Belum Ditentukan' }}</small></td>
                                    <td class="text-center">
                                        @if($pkt->sudah_presensi_hari_ini)
                                            <span class="badge bg-label-success">
                                                <i class="bx bx-check me-1"></i> Terisi
                                            </span>
                                        @else
                                            <span class="badge bg-label-danger">
                                                <i class="bx bx-time me-1"></i> Belum
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Belum ada paket kelas aktif.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5 col-12 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h6 class="card-title mb-0 fw-bold text-dark">
                        <i class="bx bx-history me-1 text-info"></i> Simakan Terbaru
                    </h6>
                    <a href="{{ route('guru.bacaan.index') }}" class="btn btn-sm btn-outline-info">
                        Semua <i class="bx bx-chevron-right ms-1"></i>
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($simakanTerbaru ?? [] as $bacaan)
                        <div class="list-group-item p-3">
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <strong class="text-dark">{{ $bacaan->generus?->nama_lengkap ?? 'Santri' }}</strong>
                                <small class="text-muted">{{ $bacaan->tanggal ? $bacaan->tanggal->format('d/m') : '' }}</small>
                            </div>
                            <div class="small text-primary fw-semibold mb-1">
                                <i class="bx bx-book-reader me-1"></i> {{ $bacaan->ringkasan_bacaan }}
                            </div>
                            <small class="text-muted d-block">
                                Ustadz: {{ $bacaan->guru?->nama_gelar ?? $bacaan->guru?->nama ?? 'Guru' }}
                            </small>
                        </div>
                        @empty
                        <div class="text-center py-4 text-muted">
                            Belum ada riwayat simakan hari ini.
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- ========================================================================= -->
    <!-- 5. KALAM HIKMAH / MUTIARA KBM (WARM SAND PARCHMENT CARD) -->
    <!-- ========================================================================= -->
    <div class="col-12 mt-2">
        <div class="card border-0 shadow-sm" style="background-color: #fffdf5; border: 1px solid #f6e3c5 !important; border-top: 3px solid #d97706 !important;">
            <div class="card-body p-3 p-md-4 text-center">
                <p class="font-arabic text-center fs-3 mb-2" style="color: #78350f; text-align: center !important;">
                    خَيْرُكُمْ مَنْ تَعَلَّمَ الْقُرْآنَ وَعَلَّمَهُ
                </p>
                <p class="mb-0 small fst-italic" style="color: #92400e;">
                    "Sebaik-baik kalian adalah orang yang belajar Al-Qur'an dan mengajarkannya." <br class="d-none d-sm-inline">
                    <strong>(HR. Bukhari no. 5027)</strong>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Dashboard - KBM Sarsel')

@section('content')
<div class="row">
    <!-- ========================================================================= -->
    <!-- 1. HERO BANNER: GREETING, TANGGAL & STATUS PERAN -->
    <!-- ========================================================================= -->
    <div class="col-12 mb-4">
        <div class="card border-0 shadow-sm overflow-hidden" style="background: linear-gradient(135deg, #0d9488 0%, #115e59 100%);">
            <div class="card-body p-4 text-white">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="d-none d-sm-flex align-items-center justify-content-center rounded-3 bg-white p-1 shadow-sm flex-shrink-0" style="width: 68px; height: 68px;">
                            <img src="{{ asset('assets/img/logo-kbm-sm.png') }}" alt="Logo KBM" style="width: 100%; height: 100%; object-fit: contain;">
                        </div>
                        <div>
                            <div class="d-inline-flex align-items-center px-3 py-1 rounded-pill small mb-2 shadow-sm" style="background: rgba(254, 243, 199, 0.2); border: 1px solid rgba(253, 230, 138, 0.45); color: #fef3c7;">
                                <i class="bx bx-calendar me-1 text-warning"></i> {{ $todayDate }}
                            </div>
                            <h3 class="fw-bold text-white mb-1">
                                {{ $salam }}, {{ $user->namaGelar }}! 👋
                            </h3>
                            <p class="text-white text-opacity-85 mb-0">
                                Sistem Manajemen KBM & Presensi Terpadu KBM Sarakan Selatan.
                            </p>
                        </div>
                    </div>

                    <!-- Role Badge & Switcher Shortcut -->
                    <div class="d-flex flex-column align-items-md-end gap-2 flex-shrink-0">
                        <div class="d-flex align-items-center gap-1">
                            <span class="badge bg-warning text-white px-3 py-2 fw-bold text-uppercase shadow-sm" style="font-size: 0.8rem; border: 1px solid rgba(255,255,255,0.25);">
                                <i class="bx bx-badge-check me-1"></i> Peran: {{ $user->getActiveRoleLabel() }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 2. GRID AKSI CEPAT (QUICK ACTIONS - 1-TAP LAUNCHER) -->
    <!-- ========================================================================= -->
    <div class="col-12 mb-4">
        <h6 class="text-muted fw-bold text-uppercase mb-3 small" style="letter-spacing: 0.5px;">
            <i class="bx bx-grid-alt me-1 text-primary"></i> Menu Aksi Cepat
        </h6>

        <div class="row g-2 g-md-3">
            @if(in_array($activeRole, ['admin', 'guru']))
            <!-- Guru Quick Actions -->
            <div class="col-6 col-md-3">
                <a href="{{ route('guru.presensi.index') }}" class="card card-hover border-0 shadow-sm h-100 text-decoration-none">
                    <div class="card-body p-3 p-md-4 text-center">
                        <div class="avatar avatar-md mx-auto mb-2 bg-label-primary rounded-circle d-flex align-items-center justify-content-center">
                            <i class="bx bx-check-square fs-3 text-primary"></i>
                        </div>
                        <h6 class="fw-bold mb-1 text-dark">Presensi Kelas</h6>
                        <small class="text-muted d-none d-sm-block">Absensi harian santri</small>
                    </div>
                </a>
            </div>

            <div class="col-6 col-md-3">
                <a href="{{ route('guru.bacaan.index') }}" class="card card-hover border-0 shadow-sm h-100 text-decoration-none">
                    <div class="card-body p-3 p-md-4 text-center">
                        <div class="avatar avatar-md mx-auto mb-2 bg-label-info rounded-circle d-flex align-items-center justify-content-center">
                            <i class="bx bx-book-reader fs-3 text-info"></i>
                        </div>
                        <h6 class="fw-bold mb-1 text-dark">Simakan Bacaan</h6>
                        <small class="text-muted d-none d-sm-block">Tilawaty & Al-Qur'an</small>
                    </div>
                </a>
            </div>

            <div class="col-6 col-md-3">
                <a href="{{ route('guru.progres.index') }}" class="card card-hover border-0 shadow-sm h-100 text-decoration-none">
                    <div class="card-body p-3 p-md-4 text-center">
                        <div class="avatar avatar-md mx-auto mb-2 bg-label-success rounded-circle d-flex align-items-center justify-content-center">
                            <i class="bx bx-book-open fs-3 text-success"></i>
                        </div>
                        <h6 class="fw-bold mb-1 text-dark">Ceklis Materi</h6>
                        <small class="text-muted d-none d-sm-block">Kelulusan kurikulum</small>
                    </div>
                </a>
            </div>

            <div class="col-6 col-md-3">
                <a href="{{ route('laporan.presensi.index') }}" class="card card-hover border-0 shadow-sm h-100 text-decoration-none">
                    <div class="card-body p-3 p-md-4 text-center">
                        <div class="avatar avatar-md mx-auto mb-2 bg-label-warning rounded-circle d-flex align-items-center justify-content-center">
                            <i class="bx bx-bar-chart-alt-2 fs-3 text-warning"></i>
                        </div>
                        <h6 class="fw-bold mb-1 text-dark">Rekap Presensi</h6>
                        <small class="text-muted d-none d-sm-block">Laporan bulanan KBM</small>
                    </div>
                </a>
            </div>
            @endif

            @if(in_array($activeRole, ['admin', 'pengurus']) && $activeRole !== 'guru')
            <!-- Admin / Pengurus Quick Actions -->
            <div class="col-6 col-md-3">
                <a href="{{ route('admin.generus.index') }}" class="card card-hover border-0 shadow-sm h-100 text-decoration-none">
                    <div class="card-body p-3 p-md-4 text-center">
                        <div class="avatar avatar-md mx-auto mb-2 bg-label-primary rounded-circle d-flex align-items-center justify-content-center">
                            <i class="bx bx-group fs-3 text-primary"></i>
                        </div>
                        <h6 class="fw-bold mb-1 text-dark">Data Generus</h6>
                        <small class="text-muted d-none d-sm-block">Daftar santri & kurikulum</small>
                    </div>
                </a>
            </div>

            <div class="col-6 col-md-3">
                <a href="{{ route('admin.paket-kelas.index') }}" class="card card-hover border-0 shadow-sm h-100 text-decoration-none">
                    <div class="card-body p-3 p-md-4 text-center">
                        <div class="avatar avatar-md mx-auto mb-2 bg-label-info rounded-circle d-flex align-items-center justify-content-center">
                            <i class="bx bx-layer fs-3 text-info"></i>
                        </div>
                        <h6 class="fw-bold mb-1 text-dark">Paket Kelas</h6>
                        <small class="text-muted d-none d-sm-block">Rombel & jadwal sesi</small>
                    </div>
                </a>
            </div>

            @if($activeRole === 'admin')
            <div class="col-6 col-md-3">
                <a href="{{ route('admin.users.index') }}" class="card card-hover border-0 shadow-sm h-100 text-decoration-none">
                    <div class="card-body p-3 p-md-4 text-center">
                        <div class="avatar avatar-md mx-auto mb-2 bg-label-danger rounded-circle d-flex align-items-center justify-content-center">
                            <i class="bx bx-user-pin fs-3 text-danger"></i>
                        </div>
                        <h6 class="fw-bold mb-1 text-dark">Kelola Pengguna</h6>
                        <small class="text-muted d-none d-sm-block">Akun, role & import</small>
                    </div>
                </a>
            </div>
            @else
            <div class="col-6 col-md-3">
                <a href="{{ route('admin.materi.index') }}" class="card card-hover border-0 shadow-sm h-100 text-decoration-none">
                    <div class="card-body p-3 p-md-4 text-center">
                        <div class="avatar avatar-md mx-auto mb-2 bg-label-secondary rounded-circle d-flex align-items-center justify-content-center">
                            <i class="bx bx-book-bookmark fs-3 text-secondary"></i>
                        </div>
                        <h6 class="fw-bold mb-1 text-dark">Silabus Materi</h6>
                        <small class="text-muted d-none d-sm-block">Kurikulum pengajian</small>
                    </div>
                </a>
            </div>
            @endif

            <div class="col-6 col-md-3">
                <a href="{{ route('laporan.presensi.index') }}" class="card card-hover border-0 shadow-sm h-100 text-decoration-none">
                    <div class="card-body p-3 p-md-4 text-center">
                        <div class="avatar avatar-md mx-auto mb-2 bg-label-success rounded-circle d-flex align-items-center justify-content-center">
                            <i class="bx bx-bar-chart-alt-2 fs-3 text-success"></i>
                        </div>
                        <h6 class="fw-bold mb-1 text-dark">Rekap Laporan</h6>
                        <small class="text-muted d-none d-sm-block">Statistik & evaluasi</small>
                    </div>
                </a>
            </div>
            @endif

            @if($activeRole === 'wali')
            <!-- Wali Quick Actions -->
            <div class="col-6 col-md-3">
                <a href="{{ route('wali.dashboard') }}" class="card card-hover border-0 shadow-sm h-100 text-decoration-none">
                    <div class="card-body p-3 p-md-4 text-center">
                        <div class="avatar avatar-md mx-auto mb-2 bg-label-success rounded-circle d-flex align-items-center justify-content-center">
                            <i class="bx bx-home-heart fs-3 text-success"></i>
                        </div>
                        <h6 class="fw-bold mb-1 text-dark">Pantau Anak</h6>
                        <small class="text-muted d-none d-sm-block">Rapor & capaian generus</small>
                    </div>
                </a>
            </div>

            <div class="col-6 col-md-3">
                <a href="{{ route('wali.penderesan.index') }}" class="card card-hover border-0 shadow-sm h-100 text-decoration-none position-relative">
                    @if(isset($pendingPenderesanCount) && $pendingPenderesanCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="z-index: 1;">
                            {{ $pendingPenderesanCount }}
                        </span>
                    @endif
                    <div class="card-body p-3 p-md-4 text-center">
                        <div class="avatar avatar-md mx-auto mb-2 bg-label-primary rounded-circle d-flex align-items-center justify-content-center">
                            <i class="bx bx-book-reader fs-3 text-primary"></i>
                        </div>
                        <h6 class="fw-bold mb-1 text-dark">Penderesan Rumah</h6>
                        <small class="text-muted d-none d-sm-block">Konfirmasi nderes harian</small>
                    </div>
                </a>
            </div>

            <div class="col-6 col-md-3">
                <a href="{{ route('profile.edit') }}" class="card card-hover border-0 shadow-sm h-100 text-decoration-none">
                    <div class="card-body p-3 p-md-4 text-center">
                        <div class="avatar avatar-md mx-auto mb-2 bg-label-info rounded-circle d-flex align-items-center justify-content-center">
                            <i class="bx bx-user-circle fs-3 text-info"></i>
                        </div>
                        <h6 class="fw-bold mb-1 text-dark">Profil & Akun</h6>
                        <small class="text-muted d-none d-sm-block">Ubah profil & password</small>
                    </div>
                </a>
            </div>

            <div class="col-6 col-md-3">
                <a href="{{ route('guru.materi.index') }}" class="card card-hover border-0 shadow-sm h-100 text-decoration-none">
                    <div class="card-body p-3 p-md-4 text-center">
                        <div class="avatar avatar-md mx-auto mb-2 bg-label-warning rounded-circle d-flex align-items-center justify-content-center">
                            <i class="bx bx-collection fs-3 text-warning"></i>
                        </div>
                        <h6 class="fw-bold mb-1 text-dark">Katalog Materi</h6>
                        <small class="text-muted d-none d-sm-block">Kurikulum & hafalan</small>
                    </div>
                </a>
            </div>
            @endif
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 3. KPI STATISTIK UTAMA (RESPONSIVE STATS) -->
    <!-- ========================================================================= -->
    <div class="col-12 mb-4">
        @if(in_array($activeRole, ['admin', 'pengurus']) && $activeRole !== 'guru')
        <div class="row g-2 g-md-3">
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-group"></i></span>
                            </div>
                            <div>
                                <small class="text-muted d-block">Total Generus</small>
                                <h5 class="card-title mb-0 fw-bold">{{ $totalGenerus }}</h5>
                                <small class="text-muted font-monospace" style="font-size: 0.7rem;">{{ $totalGenerusL }}L / {{ $totalGenerusP }}P</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-info"><i class="bx bx-layer"></i></span>
                            </div>
                            <div>
                                <small class="text-muted d-block">Paket Kelas Aktif</small>
                                <h5 class="card-title mb-0 fw-bold">{{ $totalPaketKelas }}</h5>
                                <small class="text-muted" style="font-size: 0.7rem;">Rombel Belajar</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-success"><i class="bx bx-check-double"></i></span>
                            </div>
                            <div>
                                <small class="text-muted d-block">Presensi Hari Ini</small>
                                <h5 class="card-title mb-0 fw-bold">{{ $presensiHariIniCount }} / {{ $totalPaketKelas }}</h5>
                                <small class="text-success fw-semibold" style="font-size: 0.7rem;">Kelas Terisi</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-warning"><i class="bx bx-chalkboard"></i></span>
                            </div>
                            <div>
                                <small class="text-muted d-block">Guru & Wali</small>
                                <h5 class="card-title mb-0 fw-bold">{{ $totalGuru }} <span class="text-muted fs-6 fw-normal">Guru</span></h5>
                                <small class="text-muted" style="font-size: 0.7rem;">{{ $totalWali }} Akun Wali</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        @if($activeRole === 'guru')
        <div class="row g-2 g-md-3">
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-layer"></i></span>
                            </div>
                            <div>
                                <small class="text-muted d-block">Kelas Diampu</small>
                                <h5 class="card-title mb-0 fw-bold">{{ $myPaketKelas->count() }}</h5>
                                <small class="text-primary fw-semibold" style="font-size: 0.7rem;">Paket Aktif</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-info"><i class="bx bx-group"></i></span>
                            </div>
                            <div>
                                <small class="text-muted d-block">Santri Binaan</small>
                                <h5 class="card-title mb-0 fw-bold">{{ $totalMuridBinaan }}</h5>
                                <small class="text-muted" style="font-size: 0.7rem;">Total Generus</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded {{ $kelasBelumPresensiCount > 0 ? 'bg-label-danger' : 'bg-label-success' }}">
                                    <i class="bx {{ $kelasBelumPresensiCount > 0 ? 'bx-time' : 'bx-check-double' }}"></i>
                                </span>
                            </div>
                            <div>
                                <small class="text-muted d-block">Presensi Hari Ini</small>
                                <h5 class="card-title mb-0 fw-bold {{ $kelasBelumPresensiCount > 0 ? 'text-danger' : 'text-success' }}">
                                    {{ count($presensiHariIniIds) }} / {{ $myPaketKelas->count() }}
                                </h5>
                                <small class="{{ $kelasBelumPresensiCount > 0 ? 'text-danger' : 'text-success' }} fw-semibold" style="font-size: 0.7rem;">
                                    {{ $kelasBelumPresensiCount > 0 ? $kelasBelumPresensiCount . ' Kelas Belum' : 'Semua Selesai' }}
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-warning"><i class="bx bx-book-reader"></i></span>
                            </div>
                            <div>
                                <small class="text-muted d-block">Simakan Tercatat</small>
                                <h5 class="card-title mb-0 fw-bold">{{ $myRecentBacaan->count() }}</h5>
                                <small class="text-muted" style="font-size: 0.7rem;">Aktivitas Terkini</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        @if($activeRole === 'wali')
        <div class="row g-2 g-md-3">
            <div class="col-6 col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-success"><i class="bx bx-home-heart"></i></span>
                            </div>
                            <div>
                                <small class="text-muted d-block">Putra / Putri</small>
                                <h5 class="card-title mb-0 fw-bold">{{ $anakList->count() }} Generus</h5>
                                <small class="text-success fw-semibold" style="font-size: 0.7rem;">Terdaftar di KBM</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded {{ $pendingPenderesanCount > 0 ? 'bg-label-warning' : 'bg-label-primary' }}">
                                    <i class="bx bx-book-reader"></i>
                                </span>
                            </div>
                            <div>
                                <small class="text-muted d-block">Penderesan Rumah</small>
                                <h5 class="card-title mb-0 fw-bold {{ $pendingPenderesanCount > 0 ? 'text-warning' : 'text-primary' }}">
                                    {{ $pendingPenderesanCount }}
                                </h5>
                                <small class="text-muted" style="font-size: 0.7rem;">Menunggu Konfirmasi</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-info"><i class="bx bx-award"></i></span>
                            </div>
                            <div>
                                <small class="text-muted d-block">Status Keaktifan</small>
                                <h5 class="card-title mb-0 fw-bold text-info">Aktif Belajar</h5>
                                <small class="text-muted" style="font-size: 0.7rem;">Semester Berjalan</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- ========================================================================= -->
    <!-- 4. KONTEN UTAMA: LIVE MONITORING & ACTIONABLE SECTIONS -->
    <!-- ========================================================================= -->

    <!-- BAGIAN KHUSUS GURU: JADWAL & STATUS PRESENSI HARI INI -->
    @if($activeRole === 'guru' && isset($myPaketKelas))
    <div class="col-12 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-header border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h5 class="card-title mb-0 fw-bold text-primary">
                        <i class="bx bx-calendar-check me-2"></i>Status Presensi Paket Kelas Anda Hari Ini
                    </h5>
                    <small class="text-muted">Pantau status pengisian presensi dan jam belajar untuk hari ini ({{ $todayDate }})</small>
                </div>
                <a href="{{ route('guru.presensi.index') }}" class="btn btn-sm btn-outline-primary">
                    Lihat Semua Paket Kelas <i class="bx bx-chevron-right ms-1"></i>
                </a>
            </div>

            <div class="card-body p-3">
                @if($myPaketKelas->isEmpty())
                    <div class="text-center py-4 text-muted">
                        <i class="bx bx-folder-open fs-1 mb-2 d-block text-secondary"></i>
                        Anda belum ditugaskan sebagai pengampu paket kelas manapun pada periode ini.
                    </div>
                @else
                    <div class="row g-3">
                        @foreach($myPaketKelas as $paket)
                        <div class="col-md-6 col-12">
                            <div class="card border h-100 shadow-none {{ $paket->sudah_presensi_hari_ini ? 'bg-light bg-opacity-50' : 'border-primary border-opacity-50' }}">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div>
                                            <h6 class="fw-bold mb-1 text-dark">{{ $paket->nama }}</h6>
                                            <div class="small text-muted">
                                                <i class="bx bx-time me-1"></i> Sesi {{ $paket->sesi }} ({{ $paket->jam_belajar ?? '16.30 - 17.30' }})
                                            </div>
                                        </div>
                                        <span class="badge bg-label-info">{{ $paket->anggota_count }} Generus</span>
                                    </div>

                                    <div class="d-flex align-items-center justify-content-between pt-2 border-top mt-2">
                                        <div>
                                            @if($paket->sudah_presensi_hari_ini)
                                                <span class="badge bg-label-success d-inline-flex align-items-center">
                                                    <i class="bx bx-check-circle me-1"></i> Sudah Presensi
                                                </span>
                                                @if($paket->jam_presensi)
                                                    <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">
                                                        Realisasi: {{ $paket->jam_presensi }}
                                                    </small>
                                                @endif
                                            @else
                                                <span class="badge bg-label-danger d-inline-flex align-items-center">
                                                    <i class="bx bx-x-circle me-1"></i> Belum Presensi
                                                </span>
                                            @endif
                                        </div>

                                        <div class="d-flex gap-1">
                                            <a href="{{ route('guru.presensi.create', $paket->id) }}" class="btn btn-sm {{ $paket->sudah_presensi_hari_ini ? 'btn-outline-primary' : 'btn-primary' }} py-1 px-3">
                                                <i class="bx bx-check-square me-1"></i> {{ $paket->sudah_presensi_hari_ini ? 'Edit Presensi' : 'Isi Presensi' }}
                                            </a>
                                            <a href="{{ route('guru.presensi.bacaan', $paket->id) }}" class="btn btn-sm btn-outline-info py-1 px-2" title="Log Bacaan">
                                                <i class="bx bx-book-reader"></i>
                                            </a>
                                        </div>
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

    <!-- BAGIAN KHUSUS WALI: RINGKASAN PUTRA-PUTRI & PENDERESAN -->
    @if($activeRole === 'wali' && isset($anakList))
    <div class="col-12 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-header border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h5 class="card-title mb-0 fw-bold text-success">
                        <i class="bx bx-home-heart me-2"></i>Perkembangan Putra / Putri Anda
                    </h5>
                    <small class="text-muted">Pantau posisi bacaan mengaji dan ketercapaian silabus materi ananda</small>
                </div>
                <a href="{{ route('wali.dashboard') }}" class="btn btn-sm btn-outline-success">
                    Portal Lengkap <i class="bx bx-chevron-right ms-1"></i>
                </a>
            </div>

            <div class="card-body p-3">
                @if($anakList->isEmpty())
                    <div class="text-center py-4 text-muted">
                        <i class="bx bx-user-x fs-1 mb-2 d-block text-secondary"></i>
                        Belum ada data generus yang ditautkan ke akun Anda.
                    </div>
                @else
                    <div class="row g-3">
                        @foreach($anakList as $anak)
                        @php
                            $totalMateri = $anak->tingkatKelas?->materi?->count() ?? 0;
                            $lulusCount = $anak->progres->where('is_lulus', true)->count();
                            $persenMateri = $totalMateri > 0 ? round(($lulusCount / $totalMateri) * 100) : 0;
                        @endphp
                        <div class="col-md-6 col-12">
                            <div class="card border h-100 shadow-none">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-md me-2">
                                                <span class="avatar-initial rounded-circle {{ $anak->jenis_kelamin == 'L' ? 'bg-label-info' : 'bg-label-danger' }}">
                                                    {{ strtoupper(substr($anak->nama_lengkap, 0, 1)) }}
                                                </span>
                                            </div>
                                            <div>
                                                <h6 class="fw-bold mb-0 text-dark">{{ $anak->nama_lengkap }}</h6>
                                                <small class="text-muted">{{ $anak->tingkatKelas?->nama ?? 'Generus' }}</small>
                                            </div>
                                        </div>
                                        <span class="badge bg-label-primary">NISN: {{ $anak->nisn ?? '-' }}</span>
                                    </div>

                                    <!-- Posisi Bacaan Terkini (Warm Sand Parchment) -->
                                    <div class="p-2 box-warm-sand mb-3 small d-flex justify-content-between align-items-center">
                                        <span class="text-muted"><i class="bx bx-book-reader me-1 text-warning"></i>Posisi Bacaan:</span>
                                        <strong class="text-sand">{{ $anak->posisi_bacaan_aktif }}</strong>
                                    </div>

                                    <!-- Progress Capaian Materi -->
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between small mb-1">
                                            <span class="text-muted">Capaian Materi:</span>
                                            <span class="fw-bold text-success">{{ $persenMateri }}% ({{ $lulusCount }}/{{ $totalMateri }})</span>
                                        </div>
                                        <div class="progress" style="height: 6px;">
                                            <div class="progress-bar bg-success" style="width: {{ $persenMateri }}%;"></div>
                                        </div>
                                    </div>

                                    <!-- Tombol Aksi Cepat (Teal & Warm Sand) -->
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('wali.penderesan.index', ['generus_id' => $anak->id]) }}" class="btn btn-sm btn-warning flex-fill py-2 fw-semibold shadow-sm">
                                            <i class="bx bx-book-reader me-1"></i> Jurnal Nderes
                                        </a>
                                        <a href="{{ route('wali.detail', $anak->id) }}" class="btn btn-sm btn-outline-primary flex-fill py-2 fw-semibold">
                                            <i class="bx bx-show me-1"></i> Rapor Monitoring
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

    <!-- BAGIAN KHUSUS ADMIN & PENGURUS: MONITORING KBM & AKTIVITAS TERBARU -->
    @if(in_array($activeRole, ['admin', 'pengurus']) && $activeRole !== 'guru')
    <div class="col-lg-7 col-12 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header border-bottom py-3 d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0 fw-bold text-primary">
                    <i class="bx bx-calendar-check me-2"></i>Keterisian Presensi Hari Ini
                </h5>
                <span class="badge bg-label-primary">{{ $todayDate }}</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive text-nowrap">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Paket Kelas</th>
                                <th>Sesi</th>
                                <th>Pengampu</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($paketKelasHariIni ?? [] as $pkt)
                            <tr>
                                <td>
                                    <strong>{{ $pkt->nama }}</strong>
                                    <small class="d-block text-muted">{{ $pkt->anggota_count }} Generus</small>
                                </td>
                                <td>
                                    <span class="badge {{ $pkt->sesi == 'Malam' ? 'bg-label-dark' : ($pkt->sesi == 'Sore' ? 'bg-label-warning' : 'bg-label-info') }}">
                                        Sesi {{ $pkt->sesi }}
                                    </span>
                                </td>
                                <td>{{ $pkt->guru?->nama_gelar ?? 'Belum Ditentukan' }}</td>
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
                                <td colspan="4" class="text-center py-4 text-muted">Belum ada data paket kelas aktif.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5 col-12 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header border-bottom py-3">
                <h5 class="card-title mb-0 fw-bold text-dark">
                    <i class="bx bx-history me-2 text-info"></i>Simakan Bacaan Terkini
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($simakanTerbaru ?? [] as $bacaan)
                    <div class="list-group-item p-3">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <strong class="text-dark">{{ $bacaan->generus?->nama_lengkap ?? 'Generus' }}</strong>
                            <small class="text-muted">{{ $bacaan->tanggal ? $bacaan->tanggal->format('d/m/Y') : '' }}</small>
                        </div>
                        <div class="small text-primary fw-semibold mb-1">
                            <i class="bx bx-book-reader me-1"></i> {{ $bacaan->ringkasan_bacaan }}
                        </div>
                        <small class="text-muted d-block">
                            Ustadz: {{ $bacaan->guru?->nama_gelar ?? $bacaan->guru?->nama }}
                        </small>
                    </div>
                    @empty
                    <div class="text-center py-4 text-muted">
                        Belum ada riwayat simakan bacaan.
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
            <div class="card-body p-4 text-center">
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

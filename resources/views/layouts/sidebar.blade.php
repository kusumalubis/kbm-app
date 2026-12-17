@php
    $currentUser = auth()->user();
    $activeRole = $currentUser ? $currentUser->getActiveRole() : 'user';

    // Hak visibilitas menu KETAT hanya untuk 1 role yang sedang aktif:
    // 1. Manajemen KBM (Master Data): hanya untuk 'admin' dan 'pengurus'
    $showManajemenKbm = in_array($activeRole, ['admin', 'pengurus']);

    // 2. Akademik & KBM: hanya untuk 'admin', 'guru', dan 'pengurus'
    $showAkademik = in_array($activeRole, ['admin', 'guru', 'pengurus']);

    // 3. Portal Orang Tua (Wali): hanya untuk 'wali' (dan 'admin' saat dalam mode admin)
    $showWali = in_array($activeRole, ['admin', 'wali']);
@endphp

<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo py-2 px-3 mb-2" style="height: auto; min-height: 68px;">
        <a href="{{ url('/') }}" class="app-brand-link d-flex align-items-center text-decoration-none py-1">
            <span class="app-brand-logo demo flex-shrink-0 d-flex align-items-center">
                <img src="{{ asset('assets/img/logo-kbm-sm.png?v=2') }}" alt="Logo KBM Sarsel" style="height: 40px; width: 40px; object-fit: contain;">
            </span>
            <span class="app-brand-text demo menu-text ms-2 ps-1">
                <span class="d-flex flex-column justify-content-center" style="line-height: 1;">
                    <span class="brand-kbm fw-bolder" style="color: #d97706 !important; font-size: 1.25rem; letter-spacing: 0.5px; line-height: 1.1;">KBM</span>
                    <span class="brand-sarakan fw-bold" style="color: #0d9488 !important; font-size: 0.78rem; letter-spacing: 0.3px; line-height: 1.2; margin-top: 2px; white-space: nowrap;">Sarakan Selatan</span>
                </span>
            </span>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <!-- Dashboard Umum -->
        <li class="menu-item {{ request()->is('dashboard') ? 'active' : '' }}">
            <a href="{{ url('/dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div>Dashboard</div>
            </a>
        </li>

        <!-- Menu Khusus Administrator (Pengaturan Akun & Pengguna) -->
        @if($activeRole === 'admin')
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Administrasi Sistem</span>
        </li>
        <li class="menu-item {{ request()->is('admin/users*') ? 'active' : '' }}">
            <a href="{{ route('admin.users.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-user-pin"></i>
                <div>Manajemen User</div>
            </a>
        </li>
        @endif

        <!-- Menu Khusus Admin & Pengurus (Manajemen Kbm) -->
        @if($showManajemenKbm)
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Manajemen Kbm</span>
        </li>

        <!-- Master Data Generus -->
        <li class="menu-item {{ request()->is('admin/generus*') || request()->is('admin/santri*') ? 'active' : '' }}">
            <a href="{{ route('admin.generus.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-group"></i>
                <div>Daftar Generus</div>
            </a>
        </li>

        <!-- Master Paket Kelas -->
        <li class="menu-item {{ request()->is('admin/paket-kelas*') ? 'active' : '' }}">
            <a href="{{ route('admin.paket-kelas.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-layer"></i>
                <div>Paket Kelas</div>
            </a>
        </li>

        <!-- Kelola Materi Kurikulum -->
        <li class="menu-item {{ request()->is('admin/materi*') ? 'active' : '' }}">
            <a href="{{ route('admin.materi.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-book-bookmark"></i>
                <div>Daftar Materi</div>
            </a>
        </li>
        @endif

        <!-- Menu Guru & Pengurus (KBM & Akademik) -->
        @if($showAkademik)
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Akademik & KBM</span>
        </li>

        <!-- Presensi Pertemuan (Khusus Guru & Admin) -->
        @if(in_array($activeRole, ['admin', 'guru']))
        <li class="menu-item {{ request()->is('guru/presensi*') ? 'active' : '' }}">
            <a href="{{ route('guru.presensi.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-check-square"></i>
                <div>Presensi</div>
            </a>
        </li>
        @endif

        <!-- Rekap Presensi Bulanan (Admin, Pengurus, & Guru) -->
        <li class="menu-item {{ request()->is('laporan/presensi*') ? 'active' : '' }}">
            <a href="{{ route('laporan.presensi.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-bar-chart-alt-2"></i>
                <div>Rekap Presensi</div>
            </a>
        </li>

        <!-- Laporan Pengurus (Admin & Pengurus saja) -->
        @if(in_array($activeRole, ['admin', 'pengurus']))
        <li class="menu-item {{ request()->is('pengurus/laporan*') ? 'active' : '' }}">
            <a href="{{ route('pengurus.laporan.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-clipboard"></i>
                <div>Laporan Pengurus</div>
            </a>
        </li>
        @endif

        <!-- Ceklis Kelulusan Materi (Khusus Guru & Admin) -->
        @if(in_array($activeRole, ['admin', 'guru']))
        <li class="menu-item {{ request()->is('guru/progres*') ? 'active' : '' }}">
            <a href="{{ route('guru.progres.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-book-open"></i>
                <div>Ceklis Materi</div>
            </a>
        </li>

        <!-- Simakan / Log Bacaan Harian (Khusus Guru & Admin) -->
        <li class="menu-item {{ request()->is('guru/bacaan*') ? 'active' : '' }}">
            <a href="{{ route('guru.bacaan.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-book-reader"></i>
                <div>Penyimakan Bacaan</div>
            </a>
        </li>

        <!-- Silabus / Bank Materi -->
        <li class="menu-item {{ request()->is('guru/materi*') ? 'active' : '' }}">
            <a href="{{ route('guru.materi.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-collection"></i>
                <div>Silabus Kurikulum</div>
            </a>
        </li>
        @endif
        @endif

        <!-- Menu Khusus Wali Generus (Orang Tua) -->
        @if($showWali)
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Portal Orang Tua</span>
        </li>

        <li class="menu-item {{ request()->is('wali/dashboard') || request()->is('wali/anak*') ? 'active' : '' }}">
            <a href="{{ route('wali.dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-heart"></i>
                <div>Pantau Putra/Putri</div>
            </a>
        </li>

        <li class="menu-item {{ request()->is('wali/penderesan*') ? 'active' : '' }}">
            <a href="{{ route('wali.penderesan.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-book-reader"></i>
                <div>Penderesan Generus</div>
            </a>
        </li>
        @endif

        <!-- Menu Profil Akun (Untuk Seluruh Pengguna) -->
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Pengaturan Akun</span>
        </li>
        <li class="menu-item {{ request()->is('profile*') ? 'active' : '' }}">
            <a href="{{ route('profile.edit') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-user-circle"></i>
                <div>Profil Saya</div>
            </a>
        </li>
    </ul>
</aside>

<!DOCTYPE html>
<html lang="id" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>@yield('title', 'KBM Sarsel')</title>

    <!-- Favicon & Touch Icon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico?v=2') }}" />
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/img/favicon/favicon-32x32.png?v=2') }}" />
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/img/favicon/favicon-16x16.png?v=2') }}" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/img/favicon/apple-touch-icon.png?v=2') }}" />

    <!-- Fonts & Icons -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/boxicons.css') }}" />
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" />

    <!-- Google Fonts: Amiri & Noto Naskh Arabic untuk Teks Arab / Al-Qur'an -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400;1,700&family=Amiri+Quran&family=Noto+Naskh+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Core CSS Sneat -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}" class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/theme-default.css') }}" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/theme-teal.css?v=2.3') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />

    <script src="{{ asset('assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('assets/js/config.js') }}"></script>
    <style>
        /* Tipografi Teks Arab & Al-Qur'an Standar */
        .font-arabic, .arabic-text {
            font-family: 'Amiri', 'Amiri Quran', 'Noto Naskh Arabic', 'Traditional Arabic', serif;
            direction: rtl;
            text-align: right;
            line-height: 2.3;
            font-size: 1.45rem;
            letter-spacing: 0;
            font-feature-settings: "liga" 1, "calt" 1;
        }
        .font-arabic.text-center, .arabic-text.text-center {
            text-align: center !important;
        }
        .arabic-text-preview {
            font-family: 'Amiri', 'Amiri Quran', serif;
            direction: rtl;
            text-align: right;
            line-height: 2.2;
            font-size: 1.35rem;
            background-color: #fdfbf7;
            border: 1px solid #efe4cb;
            color: #1a1a1a;
            border-radius: 0.375rem;
            padding: 0.6rem 0.85rem;
        }
        .btn-action-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            padding: 0;
            font-size: 1.1rem;
        }
        /* Styling Paginasi Sneat / Bootstrap 5 */
        nav[role="navigation"] svg,
        .pagination svg {
            width: 1.25rem !important;
            height: 1.25rem !important;
            max-width: 1.25rem !important;
            max-height: 1.25rem !important;
            display: inline-block !important;
        }
        .pagination .page-item .page-link {
            min-width: 32px;
            height: 32px;
            padding: 0 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.875rem;
            border-radius: 0.375rem;
            margin: 0 2px;
        }
        .pagination .page-item.active .page-link {
            background-color: #0d9488;
            border-color: #0d9488;
            color: #fff;
            box-shadow: 0 2px 4px rgba(13, 148, 136, 0.4);
        }

        /* ================= MOBILE-FIRST & TOUCH-FRIENDLY UX OPTIMIZATIONS ================= */
        @media (max-width: 575.98px) {
            .container-xxl {
                padding-left: 0.75rem !important;
                padding-right: 0.75rem !important;
            }
            .card-body {
                padding: 1rem !important;
            }
            .card-header {
                padding: 1rem 1rem 0.75rem 1rem !important;
            }
            /* Tombol utama di mobile lebih nyaman di-tap */
            .btn {
                padding-top: 0.45rem;
                padding-bottom: 0.45rem;
                font-size: 0.875rem;
            }
            /* Form inputs & selects mudah disentuh */
            .form-control, .form-select {
                min-height: 42px;
                font-size: 0.95rem;
            }
        }

        /* Nav Tabs & Pills Scrollable Horizontally (Mobile Friendly) */
        .nav-tabs-mobile-scroll,
        .nav-pills-mobile-scroll {
            display: flex !important;
            flex-wrap: nowrap !important;
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch;
            white-space: nowrap !important;
            scrollbar-width: none; /* Firefox */
            -ms-overflow-style: none; /* IE/Edge */
            padding-bottom: 3px;
        }
        .nav-tabs-mobile-scroll::-webkit-scrollbar,
        .nav-pills-mobile-scroll::-webkit-scrollbar {
            display: none; /* Chrome/Safari */
        }
        .nav-tabs-mobile-scroll .nav-item,
        .nav-pills-mobile-scroll .nav-item {
            flex: 0 0 auto !important;
        }

        /* Mobile Card Row Styling */
        .mobile-item-card {
            border: 1px solid #e7e7e8;
            border-radius: 0.5rem;
            padding: 0.85rem;
            margin-bottom: 0.75rem;
            background-color: #fff;
            transition: all 0.15s ease-in-out;
        }
        .mobile-item-card:active {
            background-color: #f8f9fa;
        }

        /* Status Toggle Pills (Hadir, Izin, Sakit, Alfa) untuk Touchscreen */
        .status-pill-group {
            display: flex;
            width: 100%;
            gap: 4px;
        }
        .status-pill-group .btn-check + .btn {
            flex: 1;
            padding: 0.5rem 0.25rem;
            font-size: 0.85rem;
            font-weight: 600;
            border-radius: 0.375rem;
            text-align: center;
        }
        .status-pill-group .btn-check:checked + .btn-outline-success {
            background-color: #71dd37 !important;
            color: #fff !important;
            border-color: #71dd37 !important;
            box-shadow: 0 2px 4px rgba(113, 221, 55, 0.4);
        }
        .status-pill-group .btn-check:checked + .btn-outline-info {
            background-color: #03c3ec !important;
            color: #fff !important;
            border-color: #03c3ec !important;
            box-shadow: 0 2px 4px rgba(3, 195, 236, 0.4);
        }
        .status-pill-group .btn-check:checked + .btn-outline-warning {
            background-color: #ffab00 !important;
            color: #fff !important;
            border-color: #ffab00 !important;
            box-shadow: 0 2px 4px rgba(255, 171, 0, 0.4);
        }
        .status-pill-group .btn-check:checked + .btn-outline-danger {
            background-color: #ff3e1d !important;
            color: #fff !important;
            border-color: #ff3e1d !important;
            box-shadow: 0 2px 4px rgba(255, 62, 29, 0.4);
        }

        /* Card Hover & Tap Feedback */
        .card-hover {
            transition: transform 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(67, 89, 113, 0.12) !important;
        }
        .card-hover:active {
            transform: scale(0.98);
        }

        /* Sticky bottom action bar untuk ponsel */
        .sticky-mobile-bottom-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
            border-top: 1px solid #d9dee3;
            padding: 0.75rem 1rem calc(0.75rem + env(safe-area-inset-bottom, 0px)) 1rem;
            z-index: 1020;
            box-shadow: 0 -3px 10px rgba(0, 0, 0, 0.08);
        }
    </style>
    @stack('page-css')
    @stack('styles')
</head>

<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">

            <!-- Sidebar Samping -->
            @include('layouts.sidebar')

            <div class="layout-page">
                <!-- Navbar Atas -->
                @include('layouts.navbar')

                <!-- Konten Halaman -->
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        @if(session('success') && !View::hasSection('hide_global_alert'))
                            <div class="alert alert-success alert-dismissible" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @yield('content')
                    </div>
                </div>
            </div>

        </div>
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>

    <!-- Core JS Sneat -->
    <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/menu.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    @stack('page-js')
    @stack('scripts')
</body>
</html>

@extends('layouts.app')

@section('title', 'Preview Laporan — ' . $labelBulan)

@push('page-css')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/apex-charts/apex-charts.css') }}">
<style>
    .btn-xs {
        padding: 0.2rem 0.55rem;
        font-size: 0.75rem;
    }

    /* ===== SEMBUNYIKAN NAV ADMIN SNEAT AGAR FULLSCREEN / FULL WIDTH ===== */
    #layout-menu,
    .layout-navbar,
    .layout-overlay,
    footer.content-footer {
        display: none !important;
    }

    .layout-page {
        padding-left: 0 !important;
        padding-right: 0 !important;
    }

    .content-wrapper {
        padding: 0 !important;
    }

    .container-xxl {
        max-width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
    }

    /* ===== SLIDESHOW CONTAINER ===== */
    .slideshow-wrap {
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 50%, #f1f5f9 100%);
        min-height: 100vh;
        padding: 1rem 1.5rem 6.5rem;
    }

    .slide-container {
        position: relative;
        max-width: 1560px;
        width: 98%;
        margin: 0 auto;
        padding: 0;
    }

    .slide {
        display: none;
        animation: fadeSlide 0.35s ease;
    }

    .slide.active {
        display: block;
    }

    @keyframes fadeSlide {
        from { opacity: 0; transform: translateY(10px) scale(0.995); }
        to   { opacity: 1; transform: translateY(0) scale(1); }
    }

    /* ===== SLIDE CARD ===== */
    .slide-card {
        background: #fff;
        border-radius: 24px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        padding: 2.75rem 3.5rem;
        min-height: 82vh;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
    }

    /* ===== COVER SLIDE ===== */
    .slide-cover {
        position: relative;
        overflow: hidden;
        background: #f8fafc;
        color: #1e293b;
        text-align: center;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        min-height: 82vh;
        padding: 3.5rem 2rem;
        border-radius: 24px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
    }

    .cover-bg-image {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center bottom;
        opacity: 0.38;
        z-index: 1;
        transition: background-image 0.4s ease, opacity 0.3s ease;
    }

    .cover-bg-overlay {
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at 50% 48%, rgba(255,255,255,0.92) 0%, rgba(255,255,255,0.72) 60%, rgba(255,255,255,0.35) 100%);
        z-index: 1;
        pointer-events: none;
    }

    .cover-content {
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: 1100px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .slide-cover .cover-logo {
        margin-bottom: 1.25rem;
    }

    .slide-cover .cover-title {
        font-size: 3.2rem;
        font-weight: 800;
        letter-spacing: -0.5px;
        color: #0f172a;
        line-height: 1.15;
        text-shadow: 0 2px 10px rgba(255,255,255,0.9);
    }

    .slide-cover .cover-subtitle {
        font-size: 1.25rem;
        color: #1e40af;
        background: rgba(239, 246, 255, 0.92);
        border: 1px solid rgba(191, 219, 254, 0.85);
        border-radius: 50px;
        padding: 0.45rem 1.6rem;
        margin-top: 0.75rem;
        margin-bottom: 1.75rem;
        font-weight: 600;
        display: inline-block;
        box-shadow: 0 4px 14px rgba(37,99,235,0.08);
        backdrop-filter: blur(6px);
    }

    .slide-cover .cover-note {
        background: rgba(255,255,255,0.88);
        border: 1px solid rgba(226, 232, 240, 0.9);
        border-radius: 16px;
        padding: 1.25rem 2rem;
        max-width: 780px;
        font-size: 1.05rem;
        line-height: 1.8;
        text-align: left;
        color: #334155;
        box-shadow: 0 6px 20px rgba(0,0,0,0.04);
        backdrop-filter: blur(8px);
    }

    .cover-stats {
        display: flex;
        gap: 1.5rem;
        justify-content: center;
        flex-wrap: wrap;
        margin-top: 2rem;
        width: 100%;
        max-width: 900px;
    }

    .cover-stat-item {
        background: rgba(255,255,255,0.90);
        border: 1px solid rgba(255,255,255,0.95);
        border-radius: 18px;
        padding: 1.25rem 1.75rem;
        text-align: center;
        min-width: 170px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        backdrop-filter: blur(8px);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .cover-stat-item:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.1);
    }

    .cover-stat-item .stat-value {
        font-size: 2.2rem;
        font-weight: 800;
        line-height: 1;
        color: #1e40af;
    }

    .cover-stat-item .stat-label {
        font-size: 0.82rem;
        color: #64748b;
        font-weight: 600;
        margin-top: 6px;
    }

    .cover-btn-random {
        position: absolute;
        top: 1.25rem;
        right: 1.25rem;
        z-index: 5;
        background: rgba(255, 255, 255, 0.88);
        border: 1px solid rgba(226, 232, 240, 0.95);
        border-radius: 50px;
        padding: 0.4rem 0.95rem;
        font-size: 0.8rem;
        font-weight: 600;
        color: #475569;
        cursor: pointer;
        transition: all 0.2s ease;
        backdrop-filter: blur(8px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }
    .cover-btn-random:hover {
        background: #ffffff;
        color: #1e40af;
        box-shadow: 0 6px 16px rgba(0,0,0,0.1);
        transform: translateY(-1px);
    }
    }

    /* ===== PAKET KELAS SLIDE ===== */
    .slide-header {
        border-bottom: 3px solid #1a73e8;
        padding-bottom: 1rem;
        margin-bottom: 1.5rem;
    }

    .slide-header .kelas-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: #1a73e8;
    }

    .slide-header .kelas-guru {
        color: #666;
        font-size: 1rem;
    }

    /* Stats cards */
    .stat-card {
        border-radius: 16px;
        padding: 1.5rem;
        text-align: center;
        margin-bottom: 1rem;
    }

    .stat-card .stat-num {
        font-size: 3rem;
        font-weight: 800;
        line-height: 1;
    }

    .stat-card .stat-desc {
        font-size: 0.85rem;
        margin-top: 4px;
        opacity: 0.75;
    }

    .stat-card .stat-sub {
        font-size: 0.8rem;
        margin-top: 8px;
        font-weight: 500;
    }

    .stat-green  { background: #d4edda; color: #155724; }
    .stat-yellow { background: #fff3cd; color: #856404; }
    .stat-red    { background: #f8d7da; color: #721c24; }
    .stat-blue   { background: #cce5ff; color: #004085; }
    .stat-purple { background: #e2d9f3; color: #4a235a; }

    .progress-lg {
        height: 18px;
        border-radius: 9px;
        margin-top: 8px;
    }

    /* Kendala table */
    .kendala-table th { background: #f8f9fa; font-weight: 600; }
    .kendala-table td { vertical-align: top; }
    .no-kendala-msg {
        text-align: center;
        padding: 1.5rem;
        color: #28a745;
        font-weight: 500;
        background: #d4edda;
        border-radius: 10px;
    }

    /* Program kerja slide */
    .proker-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: #1a73e8;
        border-bottom: 3px solid #1a73e8;
        padding-bottom: 1rem;
        margin-bottom: 1.5rem;
    }

    /* ===== NAVIGATION ===== */
    .slide-nav-fixed {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        background: rgba(255,255,255,0.95);
        backdrop-filter: blur(8px);
        border-top: 1px solid #e0e0e0;
        padding: 0.75rem 1.5rem;
        z-index: 1000;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 1rem;
    }

    .nav-btn {
        background: #1a73e8;
        color: #fff;
        border: none;
        border-radius: 50%;
        width: 44px;
        height: 44px;
        font-size: 1.4rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.2s, transform 0.1s;
    }

    .nav-btn:hover { background: #0d5bbf; transform: scale(1.08); }
    .nav-btn:disabled { background: #ccc; cursor: not-allowed; transform: none; }

    .slide-counter {
        font-size: 1rem;
        font-weight: 600;
        color: #333;
        min-width: 60px;
        text-align: center;
    }

    /* Dots */
    .dots-wrap {
        display: flex;
        gap: 6px;
        align-items: center;
        flex-wrap: wrap;
        max-width: 300px;
        justify-content: center;
    }

    .dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #ccc;
        cursor: pointer;
        transition: background 0.2s, transform 0.2s;
    }

    .dot.active {
        background: #1a73e8;
        transform: scale(1.3);
    }

    /* ===== BADGE STATUS ===== */
    .badge-rencana  { background: #6c757d; color:#fff; }
    .badge-berjalan { background: #0d6efd; color:#fff; }
    .badge-selesai  { background: #198754; color:#fff; }
    .badge-batal    { background: #dc3545; color:#fff; }

    /* ===== Top bar ===== */
    .slide-topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        max-width: 1560px;
        width: 98%;
        margin: 0 auto 1.25rem;
        padding: 0.75rem 1.5rem;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(8px);
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.06);
    }

    /* Status update form */
    .status-form select { font-size: 0.8rem; }

    /* Galeri Foto Dokumentasi */
    .gallery-card {
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        border-radius: 16px;
        overflow: hidden;
    }
    .gallery-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 28px rgba(0,0,0,0.12) !important;
    }
    .gallery-img-wrap {
        height: 230px;
        overflow: hidden;
        position: relative;
        cursor: pointer;
    }
    .gallery-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.35s ease;
    }
    .gallery-img-wrap:hover img {
        transform: scale(1.06);
    }
    .gallery-overlay {
        position: absolute;
        inset: 0;
        background: rgba(0,0,0,0.35);
        opacity: 0;
        transition: opacity 0.25s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1.5rem;
    }
    .gallery-img-wrap:hover .gallery-overlay {
        opacity: 1;
    }
</style>
@endpush

@section('content')
@php
    $coverImages = [
        asset('assets/img/backgrounds/cover-1.jpg'),
        asset('assets/img/backgrounds/cover-2.jpg'),
        asset('assets/img/backgrounds/cover-3.jpg'),
        asset('assets/img/backgrounds/cover-4.jpg'),
        asset('assets/img/backgrounds/cover-5.jpg'),
        asset('assets/img/backgrounds/cover-6.jpg'),
    ];
    $selectedCoverBg = $coverImages[array_rand($coverImages)];
@endphp
<div class="slideshow-wrap">

    {{-- Top bar --}}
    <div class="slide-topbar">
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('pengurus.laporan.edit', $laporanPengurus) }}" class="btn btn-sm btn-outline-primary">
                <i class="bx bx-edit me-1"></i> Edit Laporan
            </a>
            <a href="{{ route('pengurus.laporan.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bx bx-list-ul me-1"></i> Daftar
            </a>
        </div>

        <div class="d-none d-md-flex align-items-center">
            <span class="fw-bold text-dark fs-6 me-2">
                <i class="bx bx-slideshow text-primary me-1"></i>
                {{ $laporanPengurus->judul ?: 'Laporan Pengurus KBM Sarsel' }}
            </span>
            <span class="badge bg-label-primary px-3 py-1">{{ $labelBulan }}</span>
        </div>

        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-sm btn-primary" id="btn-toggle-fullscreen" onclick="toggleFullScreen()">
                <i class="bx bx-fullscreen me-1"></i> Mode Layar Penuh (F11)
            </button>
        </div>
    </div>

    <div class="slide-container">

        {{-- ==================== SLIDE 1: COVER ==================== --}}
        <div class="slide active" id="slide-1">
            <div class="slide-card slide-cover">
                {{-- Background Image terpilih secara random dengan opacity yang pas --}}
                <div class="cover-bg-image" id="coverBgImage" style="background-image: url('{{ $selectedCoverBg }}');"></div>
                <div class="cover-bg-overlay"></div>

                {{-- Tombol ganti background acak cepat --}}
                <button type="button" class="cover-btn-random" onclick="gantiCoverRandom()" title="Ganti ilustrasi background secara acak">
                    <i class="bx bx-shuffle me-1"></i> Ganti Background
                </button>

                <div class="cover-content">
                    <div class="cover-logo">
                        <img src="{{ asset('assets/img/logo-kbm.png?v=2') }}" alt="Logo KBM"
                             style="width: 78px; height: 78px; object-fit: contain; filter: drop-shadow(0 4px 10px rgba(0,0,0,0.12));"
                             onerror="this.onerror=null; this.parentElement.innerHTML='<span class=\'avatar avatar-lg bg-primary text-white rounded-circle fs-2\'><i class=\'bx bx-book-reader\'></i></span>';">
                    </div>
                    <div class="cover-title">Laporan Pengurus</div>
                    <div class="cover-title" style="font-size:1.75rem; color:#2563eb; font-weight:700; margin-top:2px;">KBM Sarakan Selatan</div>
                    <div class="cover-subtitle">
                        <i class="bx bx-calendar-event me-1"></i> Periode: <strong>{{ $labelBulan }}</strong>
                    </div>

                    @if($laporanPengurus->catatan_umum)
                        <div class="cover-note">
                            <i class="bx bx-comment-detail me-2 text-primary"></i>
                            {!! nl2br(e($laporanPengurus->catatan_umum)) !!}
                        </div>
                    @endif

                    <div class="cover-stats">
                        <div class="cover-stat-item">
                            <div class="stat-value">{{ $rekapPaket->count() }}</div>
                            <div class="stat-label">Paket Kelas Aktif</div>
                        </div>
                        <div class="cover-stat-item">
                            <div class="stat-value">{{ $rataKehadiran }}%</div>
                            <div class="stat-label">Rata-rata Kehadiran</div>
                        </div>
                        <div class="cover-stat-item">
                            <div class="stat-value">{{ $rataMateri }}%</div>
                            <div class="stat-label">Rata-rata Materi</div>
                        </div>
                        <div class="cover-stat-item">
                            <div class="stat-value">{{ $programKerja->count() }}</div>
                            <div class="stat-label">Program Kerja</div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="button" class="btn btn-primary rounded-pill px-4 shadow-sm" onclick="nextSlide()">
                            Mulai Presentasi <i class="bx bx-right-arrow-alt ms-1"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- ==================== SLIDE PER PAKET KELAS ==================== --}}
        @foreach($rekapPaket as $slideIdx => $rekap)
            @php
                $slideNum = $slideIdx + 2;
                $pct = $rekap->pct_kehadiran;
                $pctMateri = $rekap->pct_materi;

                // Warna indikator kehadiran
                if ($pct >= 80) {
                    $statClass = 'stat-green';
                    $progressClass = 'bg-success';
                    $kehadiranLabel = 'Baik';
                } elseif ($pct >= 60) {
                    $statClass = 'stat-yellow';
                    $progressClass = 'bg-warning';
                    $kehadiranLabel = 'Perlu Perhatian';
                } else {
                    $statClass = 'stat-red';
                    $progressClass = 'bg-danger';
                    $kehadiranLabel = 'Perlu Tindakan';
                }

                // Kendala untuk paket ini
                $kendalaPaket = $laporanKendala->get($rekap->paket->id, collect());
                // Kendala umum (paket_kelas_id null)
                $kendalaUmum = $laporanKendala->get(null, collect());
            @endphp
            <div class="slide" id="slide-{{ $slideNum }}">
                <div class="slide-card">
                    {{-- Header Paket Kelas --}}
                    <div class="slide-header">
                        <div class="kelas-title">
                            <i class="bx bx-layer me-2"></i>{{ $rekap->nama }}
                        </div>
                        <div class="kelas-guru">
                            <i class="bx bx-user me-1"></i>
                            Guru: <strong>{{ $rekap->guru?->name ?? 'Belum Ditugaskan' }}</strong>
                            &nbsp;|&nbsp;
                            <i class="bx bx-group me-1"></i>
                            {{ $rekap->total_generus }} Generus
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        {{-- Card Kehadiran (Bisa Beralih Bar / Pie) --}}
                        <div class="col-md-6">
                            {{-- 1. Tampilan Bar --}}
                            <div class="stat-card {{ $statClass }} view-kehadiran-bar position-relative">
                                <div class="position-absolute top-0 end-0 p-3">
                                    <button type="button" class="btn btn-xs btn-outline-dark rounded-pill px-2 py-1 shadow-xs"
                                            onclick="setChartMode('pie')" title="Lihat rincian Diagram Pie">
                                        <i class="bx bx-pie-chart-alt-2 me-1"></i>Diagram Pie
                                    </button>
                                </div>
                                <div class="stat-num">{{ $pct }}%</div>
                                <div class="stat-desc fw-semibold">Kehadiran Bulan Ini</div>
                                <div class="progress progress-lg mt-2">
                                    <div class="progress-bar {{ $progressClass }}" style="width: {{ $pct }}%"></div>
                                </div>
                                <div class="stat-sub">
                                    <span class="badge bg-white text-dark me-1">{{ $kehadiranLabel }}</span>
                                    • {{ $rekap->total_sesi }} sesi
                                    • {{ $rekap->hadir }}/{{ $rekap->total_catatan }} catatan hadir
                                    @if($rekap->total_catatan > 0)
                                        <div class="mt-2 text-muted small">
                                            Hadir: <strong>{{ $rekap->pct_hadir }}%</strong> ({{ $rekap->hadir }})
                                            &bull; Izin/Sakit: <strong>{{ $rekap->pct_izin_sakit }}%</strong> ({{ $rekap->izin_sakit }})
                                            &bull; Alfa: <strong>{{ $rekap->pct_alfa }}%</strong> ({{ $rekap->alfa }})
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- 2. Tampilan Diagram Pie --}}
                            <div class="stat-card border bg-white view-kehadiran-pie position-relative shadow-sm" style="display: none; padding: 1.25rem 1.5rem;">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="fw-bold text-dark fs-6">
                                        <i class="bx bx-pie-chart-alt-2 text-primary me-1"></i>Diagram Presensi Kelas
                                    </div>
                                    <button type="button" class="btn btn-xs btn-outline-secondary rounded-pill px-2 py-1"
                                            onclick="setChartMode('bar')" title="Kembali ke ringkasan bar">
                                        <i class="bx bx-bar-chart-alt-2 me-1"></i>Ringkasan Bar
                                    </button>
                                </div>

                                @if($rekap->total_catatan > 0)
                                    <div id="chart-pie-{{ $slideNum }}" class="chart-pie-container" style="min-height: 200px;"></div>
                                    <div class="row g-2 mt-2 pt-2 border-top text-center small">
                                        <div class="col-4">
                                            <div class="p-1 rounded bg-label-success">
                                                <div class="fw-bold text-success">{{ $rekap->pct_hadir }}%</div>
                                                <div class="text-muted" style="font-size:0.75rem;">Hadir ({{ $rekap->hadir }})</div>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="p-1 rounded bg-label-warning">
                                                <div class="fw-bold text-warning">{{ $rekap->pct_izin_sakit }}%</div>
                                                <div class="text-muted" style="font-size:0.75rem;">Izin/Sakit ({{ $rekap->izin_sakit }})</div>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="p-1 rounded bg-label-danger">
                                                <div class="fw-bold text-danger">{{ $rekap->pct_alfa }}%</div>
                                                <div class="text-muted" style="font-size:0.75rem;">Alfa ({{ $rekap->alfa }})</div>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="text-center py-4 text-muted">
                                        <i class="bx bx-calendar-x fs-2 d-block mb-1"></i>
                                        Belum ada catatan presensi pada periode ini.
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Card Pencapaian Materi --}}
                        <div class="col-md-6">
                            @php
                                if ($pctMateri >= 80) { $matClass = 'stat-purple'; $matProgress = 'bg-primary'; }
                                elseif ($pctMateri >= 50) { $matClass = 'stat-blue'; $matProgress = 'bg-info'; }
                                else { $matClass = 'stat-yellow'; $matProgress = 'bg-warning'; }
                            @endphp
                            <div class="stat-card {{ $matClass }}">
                                <div class="stat-num">{{ $pctMateri }}%</div>
                                <div class="stat-desc">Pencapaian Materi</div>
                                <div class="progress progress-lg mt-2">
                                    <div class="progress-bar {{ $matProgress }}" style="width: {{ $pctMateri }}%"></div>
                                </div>
                                <div class="stat-sub">Rata-rata per generus di paket ini</div>
                            </div>
                        </div>
                    </div>

                    {{-- Tabel Kendala Paket Ini --}}
                    <div>
                        <h6 class="fw-bold mb-3">
                            <i class="bx bx-error-circle me-2 text-warning"></i>Kendala &amp; Solusi
                        </h6>
                        @if($kendalaPaket->count() > 0)
                            <table class="table table-sm table-bordered kendala-table">
                                <thead>
                                    <tr>
                                        <th style="width:40px">No</th>
                                        <th>Kendala</th>
                                        <th>Solusi / Tindak Lanjut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($kendalaPaket as $kIdx => $k)
                                        <tr>
                                            <td class="text-center">{{ $kIdx + 1 }}</td>
                                            <td>{{ $k->kendala }}</td>
                                            <td>{{ $k->solusi ?: '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="no-kendala-msg">
                                <i class="bx bx-check-circle me-2 fs-5"></i>
                                Alhamdulillah, tidak ada kendala yang dilaporkan untuk paket kelas ini.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach

        {{-- ==================== SLIDE TERAKHIR: PROGRAM KERJA ==================== --}}
        @php $lastSlide = $rekapPaket->count() + 2; @endphp
        <div class="slide" id="slide-{{ $lastSlide }}">
            <div class="slide-card">
                <div class="proker-title">
                    <i class="bx bx-task me-2"></i>Program Kerja
                </div>

                @if($programKerja->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:40px">No</th>
                                    <th>Program</th>
                                    <th>Deskripsi</th>
                                    <th>Target Bulan</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($programKerja as $i => $pk)
                                    @php
                                        $pkParts = explode('-', $pk->target_bulan);
                                        $pkBulan = \Carbon\Carbon::createFromDate($pkParts[0] ?? date('Y'), $pkParts[1] ?? date('m'), 1)->translatedFormat('M Y');
                                    @endphp
                                    <tr>
                                        <td class="text-center">{{ $i + 1 }}</td>
                                        <td class="fw-semibold">{{ $pk->nama_program }}</td>
                                        <td>
                                            {{ $pk->deskripsi ?: '-' }}
                                            @if($pk->catatan_evaluasi)
                                                <div class="text-muted small mt-1">
                                                    <i class="bx bx-note me-1"></i>{{ $pk->catatan_evaluasi }}
                                                </div>
                                            @endif
                                        </td>
                                        <td>{{ $pkBulan }}</td>
                                        <td>
                                            <span class="badge badge-{{ $pk->status }} px-3 py-2">
                                                {{ ucfirst($pk->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Kendala Umum (tidak terikat paket kelas spesifik) --}}
                    @php $kendalaUmum = $laporanKendala->get(null, collect()); @endphp
                    @if($kendalaUmum->count() > 0)
                        <div class="mt-4">
                            <h6 class="fw-bold mb-2 text-warning">
                                <i class="bx bx-error me-1"></i>Kendala Umum
                            </h6>
                            <table class="table table-sm table-bordered kendala-table">
                                <thead>
                                    <tr>
                                        <th style="width:40px">No</th>
                                        <th>Kendala</th>
                                        <th>Solusi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($kendalaUmum as $kIdx => $k)
                                        <tr>
                                            <td class="text-center">{{ $kIdx + 1 }}</td>
                                            <td>{{ $k->kendala }}</td>
                                            <td>{{ $k->solusi ?: '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="bx bx-task fs-1 d-block mb-3"></i>
                        Belum ada program kerja yang direncanakan.
                    </div>
                @endif
            </div>
        </div>

        {{-- ==================== SLIDE TERAKHIR: DOKUMENTASI AGENDA KEGIATAN ==================== --}}
        @php $slideDokNum = $rekapPaket->count() + 3; @endphp
        <div class="slide" id="slide-{{ $slideDokNum }}">
            <div class="slide-card">
                <div class="slide-header d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <div class="kelas-title" style="color: #2e7d32;">
                            <i class="bx bx-camera me-2"></i>Dokumentasi Agenda Kegiatan
                        </div>
                        <div class="text-muted">
                            Dokumentasi foto kegiatan dan KBM pada periode <strong>{{ $labelBulan }}</strong>
                        </div>
                    </div>
                    @if($dokumentasi->count() > 0)
                        <span class="badge bg-label-success fs-6 px-3 py-2 rounded-pill">
                            <i class="bx bx-image me-1"></i> {{ $dokumentasi->count() }} Foto
                        </span>
                    @endif
                </div>

                @if($dokumentasi->count() > 0)
                    <div class="row g-4 overflow-auto py-2" style="max-height: 62vh;">
                        @foreach($dokumentasi as $dokIdx => $dok)
                            @php
                                $imgUrl = $dok->gambar_url;
                            @endphp
                            <div class="col-md-6 col-lg-4 col-xl-3">
                                <div class="card h-100 border shadow-xs gallery-card">
                                    <div class="gallery-img-wrap bg-light"
                                         onclick="showLightbox('{{ addslashes($imgUrl) }}', '{{ addslashes($dok->judul) }}', '{{ addslashes($dok->proxy_url) }}')">
                                        @if($imgUrl)
                                            <img src="{{ $imgUrl }}"
                                                 data-proxy="{{ $dok->proxy_url }}"
                                                 data-drivelink="{{ $dok->url_foto }}"
                                                 alt="{{ $dok->judul }}"
                                                 loading="lazy"
                                                 referrerpolicy="no-referrer"
                                                 onerror="handleGalleryImgError(this)">
                                            <div class="gallery-overlay">
                                                <i class="bx bx-zoom-in fs-2"></i>
                                            </div>
                                        @else
                                            <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-muted">
                                                <i class="bx bx-image fs-1 mb-1 opacity-50"></i>
                                                <span class="small">Belum ada foto</span>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="card-body p-3">
                                        <h6 class="fw-bold mb-1 text-dark text-truncate" title="{{ $dok->judul }}">
                                            {{ $dok->judul ?: 'Dokumentasi Kegiatan' }}
                                        </h6>
                                        @if($dok->keterangan)
                                            <p class="text-muted small mb-0" style="font-size: 0.85rem; line-height: 1.5;">
                                                {{ $dok->keterangan }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5 text-muted my-auto">
                        <i class="bx bx-camera fs-1 d-block mb-3 opacity-50"></i>
                        <h5>Belum Ada Foto Dokumentasi</h5>
                        <p class="small text-muted mb-3">
                            Tambahkan link foto Google Drive atau upload foto melalui menu <strong>Edit Laporan</strong>.
                        </p>
                        <a href="{{ route('pengurus.laporan.edit', $laporanPengurus) }}" class="btn btn-sm btn-outline-success">
                            <i class="bx bx-plus me-1"></i> Tambah Foto di Edit Laporan
                        </a>
                    </div>
                @endif
            </div>
        </div>

    </div>{{-- /slide-container --}}

    {{-- Modal Lightbox untuk Perbesar Foto Saat Presentasi --}}
    <div class="modal fade" id="modalLightbox" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content bg-transparent border-0 shadow-none text-center">
                <div class="modal-body p-0 position-relative">
                    <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3 z-3 bg-dark rounded-circle p-2"
                            data-bs-dismiss="modal" aria-label="Tutup"></button>
                    <img id="lightboxImg" src="" alt="Foto"
                         referrerpolicy="no-referrer"
                         class="img-fluid rounded-4 shadow-lg border border-3 border-white"
                         style="max-height: 85vh; object-fit: contain;">
                    <div class="mt-3">
                        <span id="lightboxCaption" class="text-white bg-dark bg-opacity-75 py-2 px-4 rounded-pill fs-6 shadow"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== NAVIGASI FIXED ==================== --}}
    @php $totalSlides = $rekapPaket->count() + 3; @endphp
    <div class="slide-nav-fixed">
        <button class="nav-btn" id="btn-prev" onclick="prevSlide()" disabled title="Slide Sebelumnya">
            &#8249;
        </button>

        <div class="dots-wrap" id="dots-wrap">
            @for($d = 1; $d <= $totalSlides; $d++)
                <div class="dot {{ $d === 1 ? 'active' : '' }}"
                     onclick="goToSlide({{ $d }})"
                     title="Slide {{ $d }}"></div>
            @endfor
        </div>

        <span class="slide-counter" id="slide-counter">1 / {{ $totalSlides }}</span>

        <button class="nav-btn" id="btn-next" onclick="nextSlide()" {{ $totalSlides <= 1 ? 'disabled' : '' }} title="Slide Berikutnya">
            &#8250;
        </button>
    </div>
</div>{{-- /slideshow-wrap --}}

@push('page-js')
<script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
<script>
    const totalSlides = {{ $totalSlides }};
    let currentSlide = 1;
    let currentChartMode = 'bar'; // 'bar' atau 'pie'

    // Data presensi per slide paket kelas untuk ApexCharts
    const pieChartsData = [
        @foreach($rekapPaket as $slideIdx => $rekap)
        {
            id: 'chart-pie-{{ $slideIdx + 2 }}',
            slide: {{ $slideIdx + 2 }},
            totalCatatan: {{ $rekap->total_catatan }},
            series: [{{ $rekap->hadir }}, {{ $rekap->izin_sakit }}, {{ $rekap->alfa }}],
            labels: ['Hadir', 'Izin / Sakit', 'Alfa'],
            pctHadir: {{ $rekap->pct_hadir }},
            pctIzinSakit: {{ $rekap->pct_izin_sakit }},
            pctAlfa: {{ $rekap->pct_alfa }},
            hadir: {{ $rekap->hadir }},
            izinSakit: {{ $rekap->izin_sakit }},
            alfa: {{ $rekap->alfa }}
        },
        @endforeach
    ];

    const chartInstances = {};

    function initPieChart(item) {
        if (!item || item.totalCatatan === 0) return;
        const el = document.getElementById(item.id);
        if (!el || chartInstances[item.id]) return;

        const options = {
            chart: {
                type: 'donut',
                height: 210,
                animations: {
                    enabled: true,
                    dynamicAnimation: { speed: 450 }
                }
            },
            series: item.series,
            labels: item.labels,
            colors: ['#28a745', '#ffab00', '#ff3e1d'],
            stroke: { width: 2, colors: ['#ffffff'] },
            dataLabels: {
                enabled: true,
                formatter: function (val) {
                    return val.toFixed(1) + "%";
                },
                style: {
                    fontSize: '12px',
                    fontWeight: 700
                },
                dropShadow: { enabled: false }
            },
            legend: {
                show: true,
                position: 'bottom',
                fontSize: '12px',
                markers: { radius: 12 },
                itemMargin: { horizontal: 6, vertical: 2 }
            },
            tooltip: {
                y: {
                    formatter: function (val, opts) {
                        const total = opts.globals.series.reduce((a, b) => a + b, 0);
                        const pct = total > 0 ? ((val / total) * 100).toFixed(1) : 0;
                        return val + ' catatan (' + pct + '%)';
                    }
                }
            },
            plotOptions: {
                pie: {
                    donut: {
                        size: '62%',
                        labels: {
                            show: true,
                            name: { show: true, fontSize: '12px' },
                            value: {
                                show: true,
                                fontSize: '18px',
                                fontWeight: 700,
                                formatter: function (val) { return val; }
                            },
                            total: {
                                show: true,
                                label: 'Total',
                                fontSize: '12px',
                                formatter: function (w) {
                                    return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                }
                            }
                        }
                    }
                }
            }
        };

        const chart = new ApexCharts(el, options);
        chart.render();
        chartInstances[item.id] = chart;
    }

    function initChartsForActiveSlide() {
        if (currentChartMode !== 'pie') return;
        const item = pieChartsData.find(d => d.slide === currentSlide);
        if (item) {
            setTimeout(() => {
                initPieChart(item);
            }, 60);
        }
    }

    function setChartMode(mode) {
        currentChartMode = mode;
        const barViews = document.querySelectorAll('.view-kehadiran-bar');
        const pieViews = document.querySelectorAll('.view-kehadiran-pie');
        const btnBar = document.getElementById('btn-mode-bar');
        const btnPie = document.getElementById('btn-mode-pie');

        if (mode === 'pie') {
            barViews.forEach(v => v.style.display = 'none');
            pieViews.forEach(v => v.style.display = 'block');
            if (btnBar) {
                btnBar.classList.remove('active', 'btn-primary');
                btnBar.classList.add('btn-outline-primary');
            }
            if (btnPie) {
                btnPie.classList.remove('btn-outline-primary');
                btnPie.classList.add('active', 'btn-primary');
            }
            initChartsForActiveSlide();
        } else {
            barViews.forEach(v => v.style.display = 'block');
            pieViews.forEach(v => v.style.display = 'none');
            if (btnPie) {
                btnPie.classList.remove('active', 'btn-primary');
                btnPie.classList.add('btn-outline-primary');
            }
            if (btnBar) {
                btnBar.classList.remove('btn-outline-primary');
                btnBar.classList.add('active', 'btn-primary');
            }
        }
    }

    function goToSlide(n) {
        // Sembunyikan semua slide
        document.querySelectorAll('.slide').forEach(s => s.classList.remove('active'));
        document.querySelectorAll('.dot').forEach(d => d.classList.remove('active'));

        currentSlide = Math.max(1, Math.min(n, totalSlides));

        const targetSlide = document.getElementById('slide-' + currentSlide);
        if (targetSlide) {
            targetSlide.classList.add('active');
        }

        const activeDot = document.querySelectorAll('.dot')[currentSlide - 1];
        if (activeDot) {
            activeDot.classList.add('active');
        }

        const counter = document.getElementById('slide-counter');
        if (counter) {
            counter.textContent = currentSlide + ' / ' + totalSlides;
        }

        const btnPrev = document.getElementById('btn-prev');
        const btnNext = document.getElementById('btn-next');
        if (btnPrev) btnPrev.disabled = currentSlide === 1;
        if (btnNext) btnNext.disabled = currentSlide === totalSlides;

        // Inisialisasi diagram pie jika sedang dalam mode pie
        initChartsForActiveSlide();

        // Scroll halus ke atas
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function prevSlide() { goToSlide(currentSlide - 1); }
    function nextSlide() { goToSlide(currentSlide + 1); }

    // Toggle Fullscreen Layar Penuh
    function toggleFullScreen() {
        if (!document.fullscreenElement) {
            document.documentElement.requestFullscreen().catch(err => {
                console.warn('Fullscreen error:', err);
            });
        } else {
            if (document.exitFullscreen) {
                document.exitFullscreen();
            }
        }
    }

    function updateFullscreenBtn() {
        const btn = document.getElementById('btn-toggle-fullscreen');
        if (!btn) return;
        if (document.fullscreenElement) {
            btn.innerHTML = '<i class="bx bx-exit-fullscreen me-1"></i> Keluar Layar Penuh (Esc)';
            btn.classList.replace('btn-primary', 'btn-outline-primary');
        } else {
            btn.innerHTML = '<i class="bx bx-fullscreen me-1"></i> Mode Layar Penuh (F11)';
            btn.classList.replace('btn-outline-primary', 'btn-primary');
        }
    }

    document.addEventListener('fullscreenchange', updateFullscreenBtn);

    // Keyboard support: Panah Kiri/Kanan, Spasi, F untuk Fullscreen, Home, End
    document.addEventListener('keydown', function (e) {
        // Abaikan jika fokus di form select/input
        if (['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement.tagName)) return;

        if (e.key === 'ArrowLeft' || e.key === 'ArrowUp' || e.key === 'PageUp') {
            e.preventDefault();
            prevSlide();
        } else if (e.key === 'ArrowRight' || e.key === 'ArrowDown' || e.key === 'PageDown' || e.key === ' ') {
            e.preventDefault();
            nextSlide();
        } else if (e.key === 'f' || e.key === 'F') {
            toggleFullScreen();
        } else if (e.key === 'Home') {
            e.preventDefault();
            goToSlide(1);
        } else if (e.key === 'End') {
            e.preventDefault();
            goToSlide(totalSlides);
        }
    });
    // Handle fallback ketika gambar Google Drive gagal dimuat langsung
    function handleGalleryImgError(img) {
        // 1. Coba lewat proxy server terlebih dahulu
        const proxyUrl = img.dataset.proxy;
        if (proxyUrl && !img.dataset.triedProxy) {
            img.dataset.triedProxy = '1';
            img.src = proxyUrl;
            return;
        }

        // 2. Jika link drive, coba format alternatif googleusercontent
        const driveLink = img.dataset.drivelink || '';
        if (driveLink && !img.dataset.triedLh3) {
            img.dataset.triedLh3 = '1';
            const match = driveLink.match(/(?:\/d\/|[?&]id=)([a-zA-Z0-9_-]{20,})/);
            if (match) {
                img.src = 'https://lh3.googleusercontent.com/d/' + match[1];
                return;
            }
        }

        // 3. Jika tetap gagal, tampilkan UI kartu informatif dengan tombol link asli
        const parent = img.closest('.gallery-img-wrap');
        if (parent) {
            parent.onclick = null;
            parent.innerHTML = `
                <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-center p-3 bg-light text-muted">
                    <i class="bx bxl-google-cloud fs-1 text-warning mb-1"></i>
                    <div class="fw-semibold text-dark small">Gagal memuat foto</div>
                    <div style="font-size:0.75rem;" class="text-muted mt-1">Pastikan izin link Google Drive diatur ke <b>"Anyone with the link / Siapa saja yang memiliki link"</b></div>
                    ${driveLink ? `<a href="${driveLink}" target="_blank" class="btn btn-xs btn-outline-primary mt-2" onclick="event.stopPropagation()"><i class="bx bx-external-link me-1"></i>Buka di Drive</a>` : ''}
                </div>
            `;
        }
    }

    // Lightbox modal untuk perbesar foto galeri kegiatan
    function showLightbox(url, title, proxyUrl) {
        if (!url) return;
        const modalEl = document.getElementById('modalLightbox');
        const imgEl = document.getElementById('lightboxImg');
        const captionEl = document.getElementById('lightboxCaption');
        if (!modalEl || !imgEl) return;

        imgEl.onerror = function() {
            if (proxyUrl && imgEl.src !== proxyUrl) {
                imgEl.src = proxyUrl;
            }
        };
        imgEl.src = url;
        captionEl.textContent = title || 'Dokumentasi Kegiatan';

        const bsModal = new bootstrap.Modal(modalEl);
        bsModal.show();
    }

    // ===== RANDOM BACKGROUND COVER SLIDE =====
    const coverImagesList = [
        "{{ asset('assets/img/backgrounds/cover-1.jpg') }}",
        "{{ asset('assets/img/backgrounds/cover-2.jpg') }}",
        "{{ asset('assets/img/backgrounds/cover-3.jpg') }}",
        "{{ asset('assets/img/backgrounds/cover-4.jpg') }}",
        "{{ asset('assets/img/backgrounds/cover-5.jpg') }}",
        "{{ asset('assets/img/backgrounds/cover-6.jpg') }}"
    ];
    let currentCoverIdx = coverImagesList.indexOf("{{ $selectedCoverBg }}");

    function gantiCoverRandom() {
        const coverEl = document.getElementById('coverBgImage');
        if (!coverEl) return;
        let nextIdx;
        do {
            nextIdx = Math.floor(Math.random() * coverImagesList.length);
        } while (nextIdx === currentCoverIdx && coverImagesList.length > 1);
        currentCoverIdx = nextIdx;

        // Efek transisi halus saat berganti background
        coverEl.style.opacity = '0.05';
        setTimeout(() => {
            coverEl.style.backgroundImage = `url('${coverImagesList[nextIdx]}')`;
            coverEl.style.opacity = '0.38';
        }, 220);
    }
</script>
@endpush
@endsection

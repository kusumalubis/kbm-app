@extends('layouts.app')

@section('title', 'Jurnal Penderesan Bacaan di Rumah - KBM Sarsel')
@section('hide_global_alert', true)

@section('content')
<!-- ========================================================================= -->
<!-- 1. HERO BANNER: PORTAL PENDERESAN RUMAH (DEEP TEAL GRADIENT) -->
<!-- ========================================================================= -->
<div class="row">
    <div class="col-12 mb-4">
        <div class="card border-0 shadow-sm overflow-hidden" style="background: linear-gradient(135deg, #0d9488 0%, #115e59 100%);">
            <div class="card-body p-4 text-white">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar avatar-lg rounded-circle bg-white text-primary d-flex align-items-center justify-content-center shadow-sm flex-shrink-0" style="width: 54px; height: 54px;">
                            <i class="bx bx-book-reader fs-2" style="color: #0d9488;"></i>
                        </div>
                        <div>
                            <div class="d-inline-flex align-items-center px-3 py-1 rounded-pill small mb-1 shadow-sm" style="background: rgba(254, 243, 199, 0.2); border: 1px solid rgba(253, 230, 138, 0.45); color: #fef3c7;">
                                <i class="bx bx-home-heart me-1 text-warning"></i> Portal Orang Tua / Wali
                            </div>
                            <h3 class="fw-bold text-white mb-1">
                                Jurnal Penderesan Santri di Rumah
                            </h3>
                            <p class="text-white text-opacity-85 mb-0 small">
                                Pendampingan dan konfirmasi mandiri bacaan Al-Qur'an & Tilawaty ananda bersama orang tua.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Notifikasi Flash -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
        <div class="d-flex align-items-center">
            <i class="bx bx-check-circle fs-4 me-2"></i>
            <div>{{ session('success') }}</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
        <div class="d-flex align-items-start">
            <i class="bx bx-error-circle fs-4 me-2 mt-1"></i>
            <ul class="mb-0 ps-2">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if($anakList->isEmpty())
    <!-- Keadaan jika belum ada data anak yang ditautkan -->
    <div class="card border-0 shadow-sm text-center py-5">
        <div class="card-body">
            <div class="avatar avatar-xl mx-auto mb-3 bg-label-secondary rounded-circle d-flex align-items-center justify-content-center">
                <i class="bx bx-user-x fs-1 text-muted"></i>
            </div>
            <h5 class="fw-bold text-dark mb-1">Belum Ada Data Santri yang Ditautkan</h5>
            <p class="text-muted small mb-3">Akun Anda saat ini belum terhubung ke data santri/generus di sistem KBM Sarakan Selatan.</p>
            <p class="text-muted small mb-0">Silakan hubungi pengurus atau admin KBM untuk menautkan akun wali murid Anda.</p>
        </div>
    </div>
@else
    <!-- ========================================================================= -->
    <!-- 2. SELECTOR ANAK (JIKA WALI MEMILIKI > 1 ANAK) -->
    <!-- ========================================================================= -->
    @if($anakList->count() > 1)
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body py-2 px-3">
                <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
                    <span class="text-muted small fw-bold text-uppercase d-inline-flex align-items-center" style="letter-spacing: 0.5px;">
                        <i class="bx bx-group me-1 text-primary"></i> Pilih Putra / Putri:
                    </span>
                    <div class="overflow-auto py-1" style="-webkit-overflow-scrolling: touch;">
                        <ul class="nav nav-pills gap-1 flex-nowrap" role="tablist">
                            @foreach($anakList as $anak)
                                @php $isActive = $anakDipilih && $anakDipilih->id == $anak->id; @endphp
                                <li class="nav-item">
                                    <a href="{{ route('wali.penderesan.index', ['generus_id' => $anak->id]) }}"
                                       class="nav-link py-1 px-3 text-nowrap rounded-pill d-inline-flex align-items-center {{ $isActive ? 'active bg-primary text-white fw-bold shadow-sm' : 'bg-light text-dark' }}"
                                       style="font-size: 0.85rem;">
                                        <i class="bx {{ $anak->jenis_kelamin == 'L' ? 'bx-male' : 'bx-female' }} me-1 {{ $isActive ? 'text-white' : ($anak->jenis_kelamin == 'L' ? 'text-info' : 'text-danger') }}"></i>
                                        {{ $anak->nama_panggilan }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if($anakDipilih)
        <div class="row">
            <!-- ========================================================================= -->
            <!-- 3. KOLOM KIRI: PROFIL SANTRI & POSISI BACAAN TERKINI -->
            <!-- ========================================================================= -->
            <div class="col-lg-4 col-12 mb-4">
                <div class="card border-0 shadow-sm h-100" style="border-top: 3px solid #d97706 !important;">
                    <div class="card-body text-center p-4">
                        <!-- Avatar & Nama Santri -->
                        <div class="avatar avatar-xl mx-auto mb-3 shadow-sm rounded-circle d-flex align-items-center justify-content-center {{ $anakDipilih->jenis_kelamin == 'L' ? 'bg-label-info text-info' : 'bg-label-danger text-danger' }}" style="width: 76px; height: 76px;">
                            <span class="fs-2 fw-bold">
                                {{ strtoupper(substr($anakDipilih->nama_lengkap, 0, 1)) }}
                            </span>
                        </div>

                        <h5 class="mb-1 fw-bold text-dark">{{ $anakDipilih->nama_lengkap }}</h5>
                        @if($anakDipilih->nama_panggilan)
                            <small class="text-muted d-block mb-1">Panggilan: <strong>{{ $anakDipilih->nama_panggilan }}</strong></small>
                        @endif

                        <!-- Badge Jenjang & Paket Kelas -->
                        <div class="d-flex flex-wrap justify-content-center gap-1 mb-3">
                            <span class="badge bg-label-primary px-2 py-1">
                                <i class="bx bx-layer me-1"></i>{{ $anakDipilih->tingkatKelas?->nama ?? 'Jenjang Belum Diset' }}
                            </span>
                            @if($anakDipilih->paketKelas && $anakDipilih->paketKelas->isNotEmpty())
                                <span class="badge bg-label-warning px-2 py-1">
                                    <i class="bx bx-book-open me-1"></i>{{ $anakDipilih->paketKelas->first()->nama }}
                                </span>
                            @endif
                        </div>

                        <hr class="my-3 opacity-25">

                        <!-- Kartu Posisi Bacaan Terkini (Warm Sand Parchment Card) -->
                        <div class="p-3 text-start rounded-3 shadow-xs mb-3" style="background-color: #fffdf5; border: 1px solid #f6e3c5;">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="badge bg-warning text-white small" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                                    <i class="bx bx-book-reader me-1"></i> POSISI SIMAKAN KBM
                                </span>
                                @if($latestLogBacaan)
                                    {{-- <span class="badge {{ $latestLogBacaan->status_bacaan === 'LANJUT' ? 'bg-label-success' : 'bg-label-warning' }}" style="font-size: 0.7rem;">
                                        {{ $latestLogBacaan->status_bacaan }}
                                    </span> --}}

                                @endif
                            </div>

                            <h5 class="mb-1 fw-bold text-dark mt-2">
                                {{ $anakDipilih->posisi_bacaan_aktif }}
                            </h5>

                            @if($latestLogBacaan)
                                <div class="small text-muted mt-2 border-top pt-2" style="font-size: 0.78rem;">
                                    <div><i class="bx bx-calendar me-1 text-primary"></i> Tanggal: <strong>{{ \Carbon\Carbon::parse($latestLogBacaan->tanggal)->translatedFormat('d F Y') }}</strong></div>
                                    <div><i class="bx bx-user me-1 text-primary"></i> Guru: {{ $latestLogBacaan->guru?->nama_gelar ?? $latestLogBacaan->guru?->nama ?? 'Ustadz' }}</div>
                                    <div><i class="bx bx-note me-1 text-primary"></i> Catatan:
                                        @if($latestLogBacaan->catatan_guru)
                                            "{{ $latestLogBacaan->catatan_guru }}"
                                        @else
                                            Tidak ada catatan dari guru.
                                        @endif
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-1 mt-2">
                                    <span class="badge {{ $latestLogBacaan->nilai_kelancaran === 'LANCAR' ? 'bg-label-success' : ($latestLogBacaan->nilai_kelancaran === 'SEDANG' ? 'bg-label-warning' : 'bg-label-danger') }}">
                                        {{ $latestLogBacaan->nilai_kelancaran }}
                                    </span>
                                    <span class="badge {{ $latestLogBacaan->status_bacaan === 'LANJUT' ? 'bg-success' : 'bg-warning' }}">
                                        {{ $latestLogBacaan->status_bacaan }}
                                    </span>
                                </div>
                            @else
                                <small class="text-muted d-block mt-1">Belum ada riwayat simakan dari guru pembimbing.</small>
                            @endif
                        </div>

                        <!-- Mini Rekap Penderesan -->
                        <div class="row g-2 text-center">
                            <div class="col-4">
                                <div class="p-2 bg-light rounded border">
                                    <small class="text-muted d-block" style="font-size: 0.7rem;">Simakan KBM</small>
                                    <strong class="text-dark fs-6">{{ $totalSimakan }}x</strong>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-2 bg-label-success rounded border border-success">
                                    <small class="text-success d-block" style="font-size: 0.7rem;">Sudah Dideres</small>
                                    <strong class="text-success fs-6">{{ $totalDideres }}x</strong>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-2 bg-label-warning rounded border border-warning">
                                    <small class="text-warning d-block" style="font-size: 0.7rem;">Perlu Dideres</small>
                                    <strong class="text-warning fs-6">{{ $totalBelumDideres }}x</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ========================================================================= -->
            <!-- 4. KOLOM KANAN: FORM KONFIRMASI PENDERESAN & RIWAYAT -->
            <!-- ========================================================================= -->
            <div class="col-lg-8 col-12 mb-4">
                <!-- ================= KOTAK TUGAS PENDERESAN HARI INI ================= -->
                @if($latestLogBacaan)
                    @php $latestNderes = $latestLogBacaan->penderesan; @endphp
                    @php $isSudahDideres = $latestNderes && $latestNderes->sudah_dideres; @endphp

                    <div class="card mb-4 border-0 shadow-sm" style="border-top: 3px solid {{ $isSudahDideres ? '#10b981' : '#d97706' }} !important;">
                        <!-- Header Status Tugas -->
                        <div class="card-header d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 py-3" style="background-color: {{ $isSudahDideres ? '#f0fdf4' : '#fffbeb' }}; border-bottom: 1px solid {{ $isSudahDideres ? '#bbf7d0' : '#fde68a' }};">
                            <div>
                                <h6 class="card-title mb-0 fw-bold {{ $isSudahDideres ? 'text-success' : 'text-warning' }}">
                                    <i class="bx {{ $isSudahDideres ? 'bx-check-double text-success' : 'bx-bell bx-tada text-warning' }} me-1 fs-5 align-middle"></i>
                                    Tugas Penderesan di Rumah
                                </h6>
                                <small class="text-muted">
                                    Hasil Simakan KBM: <strong>{{ \Carbon\Carbon::parse($latestLogBacaan->tanggal)->translatedFormat('l, d F Y') }}</strong>
                                </small>
                            </div>
                            <div>
                                <span class="badge {{ $isSudahDideres ? 'bg-success' : 'bg-warning' }} px-3 py-2 fw-bold text-uppercase shadow-xs" style="font-size: 0.75rem;">
                                    {{ $isSudahDideres ? '✓ Sudah Dideres' : '⏳ Perlu Dideres' }}
                                </span>
                            </div>
                        </div>

                        <div class="card-body p-4">

                            @if($isSudahDideres)
                                <!-- Banner Ringkasan Jika Sudah Dideres -->
                                <div class="alert alert-success d-flex align-items-start border-0 shadow-xs mb-3 p-3 rounded-3" role="alert">
                                    <i class="bx bx-check-circle fs-3 me-2 text-success mt-1"></i>
                                    <div class="flex-grow-1">
                                        <strong class="fs-6 text-success d-block mb-1">Alhamdulillah, penderesan ini sudah dikonfirmasi!</strong>
                                        <div class="small text-dark">
                                            <div>Materi Dideres: <strong>{{ $latestNderes->ringkasan_deres }}</strong></div>
                                            @if($latestNderes->pengulangan)
                                                <div>Pengulangan: <span class="badge bg-label-info fw-bold">{{ $latestNderes->pengulangan }}x diulang</span></div>
                                            @endif
                                            <div>Waktu Konfirmasi: <strong>{{ \Carbon\Carbon::parse($latestNderes->waktu_nderes)->translatedFormat('d F Y, H:i') }} WIB</strong> ({{ \Carbon\Carbon::parse($latestNderes->waktu_nderes)->diffForHumans() }})</div>
                                            @if($latestNderes->catatan_wali)
                                                <div class="mt-1 pt-1 border-top border-success border-opacity-25 fst-italic">
                                                    Catatan Orang Tua: "{{ $latestNderes->catatan_wali }}"
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Tombol Perbarui Catatan Penderesan (Accordion Toggle) -->
                                <div class="text-end">
                                    <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEditPenderesan" aria-expanded="false">
                                        <i class="bx bx-edit me-1"></i> Perbarui Konfirmasi / Catatan
                                    </button>
                                </div>
                            @endif

                            <!-- Formulir Konfirmasi Penderesan -->
                            <div class="{{ $isSudahDideres ? 'collapse mt-3' : '' }}" id="{{ $isSudahDideres ? 'collapseEditPenderesan' : '' }}">
                                <form action="{{ route('wali.penderesan.konfirmasi', $latestLogBacaan->id) }}" method="POST">
                                    @csrf
                                    <div class="p-3 border rounded-3 bg-white shadow-xs">
                                        <div class="d-flex align-items-center gap-2 mb-2">
                                            <div class="avatar avatar-xs bg-label-primary rounded-circle d-flex align-items-center justify-content-center">
                                                <i class="bx bx-pencil text-primary"></i>
                                            </div>
                                            <h6 class="fw-bold mb-0 text-primary">
                                                {{ $isSudahDideres ? 'Perbarui Konfirmasi Penderesan' : 'Form Konfirmasi Penderesan Rumah' }}
                                            </h6>
                                        </div>

                                        @if($latestLogBacaan->tipe_bacaan === 'TILAWATI')
                                            @php
                                                $isLanjut = $latestLogBacaan->status_bacaan === 'LANJUT';
                                                $halSimakan = (int) ($latestLogBacaan->halaman_tilawaty ?? 1);
                                                $halBerikutnya = min(44, $halSimakan + 1);

                                                if ($isSudahDideres && !empty($latestNderes->halaman_dideres)) {
                                                    $defaultHalamanDideres = $latestNderes->halaman_dideres;
                                                } else {
                                                    $defaultHalamanDideres = $isLanjut ? $halBerikutnya : $halSimakan;
                                                }
                                            @endphp
                                            <!-- Form Khusus Tilawaty: Halaman & Pengulangan -->
                                            <div class="row g-3">
                                                <div class="col-md-3 col-6">
                                                    <label class="form-label fw-bold small text-dark">
                                                        Halaman Dideres <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="input-group">
                                                        <span class="input-group-text bg-light text-muted">Hal.</span>
                                                        <input type="number"
                                                               name="halaman_dideres"
                                                               class="form-control form-control-lg fw-bold text-primary"
                                                               min="1"
                                                               max="44"
                                                               value="{{ old('halaman_dideres', $defaultHalamanDideres) }}"
                                                               required>
                                                    </div>
                                                    @if($isLanjut && !$isSudahDideres)
                                                        <small class="text-success mt-1 d-block" style="font-size: 0.72rem;">
                                                            <i class="bx bx-check me-1"></i>Status di KBM <strong>Lancar (Lanjut)</strong>: ke halaman berikutnya (Hal. {{ $defaultHalamanDideres }}).
                                                        </small>
                                                    @elseif(!$isLanjut && !$isSudahDideres)
                                                        <small class="text-warning mt-1 d-block" style="font-size: 0.72rem;">
                                                            <i class="bx bx-info-circle me-1"></i>Status di KBM <strong>Perlu Diulang</strong>: silakan dideres kembali halaman ini (Hal. {{ $defaultHalamanDideres }}).
                                                        </small>
                                                    @endif
                                                </div>
                                                <div class="col-md-3 col-6">
                                                    <label class="form-label fw-bold small text-dark">
                                                        Pengulangan <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="input-group">
                                                        <input type="number"
                                                               name="pengulangan"
                                                               class="form-control form-control-lg fw-bold text-primary text-center"
                                                               min="1"
                                                               max="99"
                                                               value="{{ old('pengulangan', $latestNderes->pengulangan ?? 1) }}"
                                                               required>
                                                        <span class="input-group-text bg-light text-muted">kali</span>
                                                    </div>
                                                    <small class="text-muted mt-1 d-block" style="font-size: 0.72rem;">
                                                        Berapa kali mengulang halaman.
                                                    </small>
                                                </div>
                                                <div class="col-md-6 col-12">
                                                    <label class="form-label fw-bold small text-dark">
                                                        Catatan Orang Tua (Opsional)
                                                    </label>
                                                    <input type="text"
                                                           name="catatan_wali"
                                                           class="form-control form-control-lg"
                                                           value="{{ old('catatan_wali', $latestNderes->catatan_wali ?? '') }}"
                                                           placeholder="Contoh: Sudah diulang 3x lancar bersama Ayah/Ibu.">
                                                </div>
                                            </div>
                                        @else
                                            @php
                                                $isLanjut = $latestLogBacaan->status_bacaan === 'LANJUT';
                                                $ayatAwalSimakan = (int) ($latestLogBacaan->ayat_awal ?? 1);
                                                $ayatAkhirSimakan = (int) ($latestLogBacaan->ayat_akhir ?? 10);
                                                $rentangAyat = max(1, $ayatAkhirSimakan - $ayatAwalSimakan);

                                                if ($isSudahDideres && !empty($latestNderes->ayat_awal_dideres)) {
                                                    $defaultAyatAwal = $latestNderes->ayat_awal_dideres;
                                                    $defaultAyatAkhir = $latestNderes->ayat_akhir_dideres ?? ($defaultAyatAwal + $rentangAyat);
                                                } else {
                                                    $defaultAyatAwal = $isLanjut ? ($ayatAkhirSimakan + 1) : $ayatAwalSimakan;
                                                    $defaultAyatAkhir = $isLanjut ? ($defaultAyatAwal + $rentangAyat) : $ayatAkhirSimakan;
                                                }
                                            @endphp
                                            <!-- Form Khusus Al-Qur'an: Ayat Awal - Ayat Akhir & Pengulangan -->
                                            <div class="row g-3">
                                                <div class="col-md-3 col-4">
                                                    <label class="form-label fw-bold small text-dark">
                                                        Ayat Awal <span class="text-danger">*</span>
                                                    </label>
                                                    <input type="number"
                                                           name="ayat_awal_dideres"
                                                           class="form-control form-control-lg fw-bold text-primary"
                                                           min="1"
                                                           value="{{ old('ayat_awal_dideres', $defaultAyatAwal) }}"
                                                           required>
                                                </div>
                                                <div class="col-md-3 col-4">
                                                    <label class="form-label fw-bold small text-dark">
                                                        Ayat Akhir <span class="text-danger">*</span>
                                                    </label>
                                                    <input type="number"
                                                           name="ayat_akhir_dideres"
                                                           class="form-control form-control-lg fw-bold text-primary"
                                                           min="1"
                                                           value="{{ old('ayat_akhir_dideres', $defaultAyatAkhir) }}"
                                                           required>
                                                </div>
                                                <div class="col-md-2 col-4">
                                                    <label class="form-label fw-bold small text-dark">
                                                        Pengulangan <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="input-group">
                                                        <input type="number"
                                                               name="pengulangan"
                                                               class="form-control form-control-lg fw-bold text-primary text-center"
                                                               min="1"
                                                               max="99"
                                                               value="{{ old('pengulangan', $latestNderes->pengulangan ?? 1) }}"
                                                               required>
                                                        <span class="input-group-text bg-light text-muted px-2">x</span>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-12">
                                                    <label class="form-label fw-bold small text-dark">
                                                        Catatan Orang Tua (Opsional)
                                                    </label>
                                                    <input type="text"
                                                           name="catatan_wali"
                                                           class="form-control form-control-lg"
                                                           value="{{ old('catatan_wali', $latestNderes->catatan_wali ?? '') }}"
                                                           placeholder="Contoh: Dibaca tartil ba'da Maghrib, tajwid sudah rapi.">
                                                </div>
                                            </div>
                                            @if($isLanjut && !$isSudahDideres)
                                                <small class="text-success mt-2 d-block" style="font-size: 0.72rem;">
                                                    <i class="bx bx-check me-1"></i>Status di KBM <strong>Lancar (Lanjut)</strong>: melanjutkan ke ayat {{ $defaultAyatAwal }}–{{ $defaultAyatAkhir }}.
                                                </small>
                                            @elseif(!$isLanjut && !$isSudahDideres)
                                                <small class="text-warning mt-2 d-block" style="font-size: 0.72rem;">
                                                    <i class="bx bx-info-circle me-1"></i>Status di KBM <strong>Perlu Diulang</strong>: silakan dideres kembali ayat {{ $defaultAyatAwal }}–{{ $defaultAyatAkhir }}.
                                                </small>
                                            @endif
                                        @endif

                                        <div class="mt-3 pt-2 text-end">
                                            <button type="submit" class="btn btn-primary btn-lg w-100 w-sm-auto py-2 px-4 shadow-sm fw-bold">
                                                <i class="bx bx-check-circle me-1"></i> Simpan Konfirmasi Penderesan
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="card mb-4 border-0 shadow-sm text-center py-5">
                        <div class="card-body">
                            <i class="bx bx-book-reader fs-1 text-muted mb-2 d-block"></i>
                            <h6 class="fw-bold text-dark mb-1">Belum Ada Simakan dari Guru Hari Ini</h6>
                            <p class="text-muted small mb-0">Tugas penderesan rumah akan muncul di sini setelah ustadz mengisi catatan simakan santri di KBM.</p>
                        </div>
                    </div>
                @endif

                <!-- ================= KALAM HIKMAH / MUTIARA KBM ================= -->
                <div class="card mb-4 border-0 shadow-sm" style="background-color: #fffdf5; border: 1px solid #f6e3c5 !important; border-top: 3px solid #d97706 !important;">
                    <div class="card-body p-3 p-md-4">
                        <div class="d-flex align-items-start gap-3">
                            <div class="avatar avatar-md rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="background: rgba(217, 119, 6, 0.15); color: #d97706;">
                                <i class="bx bx-bulb fs-3"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1" style="color: #78350f;">
                                    Keutamaan Penderesan Rutin di Rumah
                                </h6>
                                <p class="mb-1 small font-arabic text-center my-2 fs-5" style="color: #78350f; line-height: 2;">
                                    كُلُّكُمْ رَاعٍ وَكُلُّكُمْ مَسْئُولٌ عَنْ رَعِيَّتِهِ
                                </p>
                                <p class="mb-0 small fst-italic text-center" style="color: #92400e;">
                                    "Setiap kalian adalah pemimpin, dan setiap kalian akan dimintai pertanggungjawaban atas yang dipimpinnya." <strong>(HR. Bukhari & Muslim)</strong>.
                                </p>
                                <p class="my-2 small fst-italic text-center" style="color: #92400e;">
                                    Rumah adalah madrasah pertama bagi ananda. Pendampingan rutin orang tua cukup 10–15 menit setiap malam bukan sekadar melancarkan makhraj dan bacaan, melainkan wujud nyata amanah kita dalam membimbing generasi pencinta kalamullah.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ================= TABEL RIWAYAT PENDERESAN LENGKAP ================= -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header border-bottom py-3 d-flex justify-content-between align-items-center">
                        <h6 class="card-title mb-0 fw-bold text-dark">
                            <i class="bx bx-history me-1 text-primary"></i> Riwayat Simakan KBM & Penderesan di Rumah
                        </h6>
                        <span class="badge bg-label-secondary small">
                            {{ $riwayatBacaan->count() }} Pertemuan
                        </span>
                    </div>

                    <!-- Tampilan Desktop (Tabel) -->
                    <div class="table-responsive text-nowrap d-none d-md-block">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 140px;">Tanggal KBM</th>
                                    <th>Materi Simakan</th>
                                    <th>Hasil Guru</th>
                                    <th>Catatan Ustadz</th>
                                    <th>Penderesan Rumah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($riwayatBacaan as $log)
                                    @php $deres = $log->penderesan; @endphp
                                    <tr>
                                        <td>
                                            <strong class="d-block text-dark">{{ \Carbon\Carbon::parse($log->tanggal)->translatedFormat('d M Y') }}</strong>
                                            <small class="text-muted"><i class="bx bx-user me-1"></i>{{ $log->guru?->nama_gelar ?? $log->guru?->nama ?? 'Ustadz' }}</small>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-1 mb-1">
                                                @if($log->tipe_bacaan === 'QURAN')
                                                    <span class="badge bg-label-success" style="font-size: 0.7rem;">Al-Qur'an</span>
                                                @else
                                                    <span class="badge bg-label-info" style="font-size: 0.7rem;">Tilawaty</span>
                                                @endif
                                                <strong class="text-dark">{{ $log->ringkasan_bacaan }}</strong>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge {{ $log->status_bacaan === 'LANJUT' ? 'bg-label-success' : 'bg-label-warning' }}">
                                                {{ $log->status_bacaan }}
                                            </span>
                                            <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">
                                                Nilai: <strong>{{ $log->nilai_kelancaran }}</strong>
                                            </small>
                                        </td>
                                        <td style="max-width: 220px; white-space: normal;">
                                            @if($log->catatan_guru)
                                                <span class="small text-muted fst-italic">"{{ $log->catatan_guru }}"</span>
                                            @else
                                                <span class="text-muted small">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($deres && $deres->sudah_dideres)
                                                <div class="d-flex flex-wrap gap-1 align-items-center mb-1">
                                                    <span class="badge bg-label-success">
                                                        <i class="bx bx-check-double me-1"></i>Sudah Dideres
                                                    </span>
                                                    @if($deres->pengulangan)
                                                        <span class="badge bg-label-info" style="font-size: 0.7rem;">
                                                            {{ $deres->pengulangan }}x diulang
                                                        </span>
                                                    @endif
                                                </div>
                                                <small class="d-block text-muted" style="font-size: 0.75rem;">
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
                                            <i class="bx bx-inbox fs-3 d-block mb-1 text-muted"></i>
                                            Belum ada catatan riwayat bacaan untuk santri ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Tampilan Mobile (Kartu Riwayat Ramah Ponsel) -->
                    <div class="d-block d-md-none p-3 pt-2">
                        @forelse($riwayatBacaan as $log)
                            @php $deres = $log->penderesan; @endphp
                            <div class="card border shadow-xs mb-3">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div>
                                            <div class="d-flex align-items-center gap-1 mb-1">
                                                @if($log->tipe_bacaan === 'QURAN')
                                                    <span class="badge bg-label-success" style="font-size: 0.65rem;">Al-Qur'an</span>
                                                @else
                                                    <span class="badge bg-label-info" style="font-size: 0.65rem;">Tilawaty</span>
                                                @endif
                                                <strong class="text-dark">{{ $log->ringkasan_bacaan }}</strong>
                                            </div>
                                            <small class="text-muted" style="font-size: 0.75rem;">
                                                <i class="bx bx-calendar me-1"></i>{{ \Carbon\Carbon::parse($log->tanggal)->translatedFormat('d M Y') }} &bull; {{ $log->guru?->nama_gelar ?? $log->guru?->nama ?? 'Ustadz' }}
                                            </small>
                                        </div>
                                        <span class="badge {{ $log->status_bacaan === 'LANJUT' ? 'bg-label-success' : 'bg-label-warning' }}" style="font-size: 0.7rem;">
                                            {{ $log->status_bacaan }}
                                        </span>
                                    </div>

                                    @if($log->catatan_guru)
                                        <div class="p-2 bg-light rounded mb-2 small">
                                            <small class="text-muted d-block" style="font-size: 0.7rem;">Catatan Ustadz:</small>
                                            <span class="text-dark fst-italic">"{{ $log->catatan_guru }}"</span>
                                        </div>
                                    @endif

                                    <div class="d-flex justify-content-between align-items-center p-2 rounded {{ $deres && $deres->sudah_dideres ? 'bg-label-success' : 'bg-label-warning' }}">
                                        <small class="fw-bold">
                                            <i class="bx {{ $deres && $deres->sudah_dideres ? 'bx-check-double text-success' : 'bx-time-five text-warning' }} me-1"></i>
                                            {{ $deres && $deres->sudah_dideres ? 'Sudah Dideres' : 'Belum Dikonfirmasi' }}
                                            @if($deres && $deres->pengulangan)
                                                <span class="badge bg-white text-success ms-1" style="font-size: 0.65rem;">{{ $deres->pengulangan }}x diulang</span>
                                            @endif
                                        </small>
                                        @if($deres && $deres->sudah_dideres)
                                            <small class="text-muted">{{ $deres->ringkasan_deres }}</small>
                                        @endif
                                    </div>

                                    @if($deres && $deres->catatan_wali)
                                        <small class="text-muted d-block mt-2 fst-italic" style="font-size: 0.75rem;">
                                            Catatan Orang Tua: "{{ $deres->catatan_wali }}"
                                        </small>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4 text-muted">
                                <i class="bx bx-history fs-2 mb-2 d-block text-muted"></i>
                                Belum ada riwayat penderesan bacaan.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    @endif
@endif
@endsection

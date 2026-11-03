@extends('layouts.app')

@section('title', 'Penderesan Bacaan di Rumah')

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <div class="card bg-teal-gradient text-white border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar avatar-lg me-3">
                        <span class="avatar-initial rounded-circle bg-white text-primary fs-3">
                            <i class="bx bx-book-reader"></i>
                        </span>
                    </div>
                    <div>
                        <h4 class="text-white mb-1">Jurnal Penderesan Generus di Rumah</h4>
                        <p class="mb-0 text-white opacity-75">
                            Bimbingan bacaan Al-Qur'an dan Tilawaty putra-putri di rumah bersama orang tua untuk memperkuat kelancaran dan kefasihan tajwid ananda.
                        </p>
                    </div>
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

@if($anakList->isEmpty())
    <div class="card text-center py-5">
        <div class="card-body">
            <i class="bx bx-user-x fs-1 text-muted mb-2 d-block"></i>
            <h5 class="text-muted">Belum ada data generus yang ditautkan ke akun Anda.</h5>
            <p class="text-muted small mb-0">Silakan hubungi pengurus atau admin KBM untuk menautkan akun wali Anda ke data generus.</p>
        </div>
    </div>
@else
    <!-- Jika memiliki lebih dari 1 anak, tampilkan selector anak -->
    @if($anakList->count() > 1)
        <div class="card mb-4 border">
            <div class="card-body py-2">
                <div class="d-flex align-items-center flex-wrap gap-2">
                    <span class="text-muted small fw-semibold me-2">Pilih Putra/Putri:</span>
                    <ul class="nav nav-pills nav-pills-mobile-scroll gap-1 flex-nowrap" role="tablist">
                        @foreach($anakList as $anak)
                            <li class="nav-item">
                                <a href="{{ route('wali.penderesan.index', ['generus_id' => $anak->id]) }}"
                                   class="nav-link py-1 px-3 text-nowrap {{ $anakDipilih && $anakDipilih->id == $anak->id ? 'active bg-primary' : 'bg-light text-dark' }}">
                                    <i class="bx {{ $anak->jenis_kelamin == 'L' ? 'bx-male text-info' : 'bx-female text-danger' }} me-1"></i>
                                    {{ $anak->nama_lengkap }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    @if($anakDipilih)
        <div class="row">
            <!-- Kolom Kiri: Profil & Status Terkini -->
            <div class="col-lg-4 col-12 mb-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <div class="avatar avatar-xl mx-auto mb-3">
                            <span class="avatar-initial rounded-circle fs-2 {{ $anakDipilih->jenis_kelamin == 'L' ? 'bg-label-info' : 'bg-label-danger' }}">
                                {{ strtoupper(substr($anakDipilih->nama_lengkap, 0, 1)) }}
                            </span>
                        </div>
                        <h5 class="mb-1 fw-bold text-dark">{{ $anakDipilih->nama_lengkap }}</h5>
                        <p class="text-muted small mb-2">NISN: {{ $anakDipilih->nisn ?? '-' }}</p>
                        <span class="badge bg-label-primary mb-3">{{ $anakDipilih->tingkatKelas?->nama ?? '-' }}</span>

                        <div class="p-3 bg-light rounded border text-start">
                            <small class="text-muted text-uppercase fw-semibold d-block mb-1">Posisi Bacaan Terkini:</small>
                            <h5 class="mb-1 text-primary fw-bold">
                                <i class="bx bx-book-reader me-1"></i>{{ $anakDipilih->posisi_bacaan_aktif }}
                            </h5>
                            @if($latestLogBacaan)
                                <small class="text-muted d-block">
                                    Simakan terakhir: {{ \Carbon\Carbon::parse($latestLogBacaan->tanggal)->translatedFormat('d M Y') }}
                                </small>
                            @endif
                        </div>

                        <div class="mt-3 text-start">
                            <a href="{{ route('wali.detail', $anakDipilih->id) }}" class="btn btn-outline-primary btn-sm w-100">
                                <i class="bx bx-show me-1"></i> Buka Portal Monitoring Lengkap
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Form Penderesan Hari Ini & Riwayat -->
            <div class="col-lg-8 col-12 mb-4">
                <!-- ================= KOTAK TUGAS PENDERESAN HARI INI ================= -->
                @if($latestLogBacaan)
                    @php $latestNderes = $latestLogBacaan->penderesan; @endphp
                    <div class="card mb-4 border {{ $latestNderes && $latestNderes->sudah_dideres ? 'border-success' : 'border-warning' }}">
                        <div class="card-header d-flex justify-content-between align-items-center py-3 {{ $latestNderes && $latestNderes->sudah_dideres ? 'bg-label-success' : 'bg-label-warning' }}">
                            <div>
                                <h6 class="card-title mb-0 fw-bold text-dark">
                                    <i class="bx {{ $latestNderes && $latestNderes->sudah_dideres ? 'bx-check-double text-success' : 'bx-bell text-warning' }} me-1"></i>
                                    Tugas Penderesan Rumah Hari Ini
                                </h6>
                                <small class="text-muted">Simakan KBM: {{ \Carbon\Carbon::parse($latestLogBacaan->tanggal)->translatedFormat('l, d F Y') }}</small>
                            </div>
                            <span class="badge {{ $latestNderes && $latestNderes->sudah_dideres ? 'bg-success' : 'bg-warning' }}">
                                {{ $latestNderes && $latestNderes->sudah_dideres ? 'Sudah Dideres' : 'Perlu Dideres' }}
                            </span>
                        </div>

                        <div class="card-body pt-3">
                            <!-- Informasi Bacaan dari Guru -->
                            <div class="row g-2 mb-3">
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
                                        <small class="text-muted d-block">Catatan & Bimbingan Ustadz:</small>
                                        <strong class="text-dark d-block">
                                            {{ $latestLogBacaan->catatan_guru ? '"' . $latestLogBacaan->catatan_guru . '"' : 'Tidak ada catatan khusus.' }}
                                        </strong>
                                        <small class="text-muted mt-1 d-block">Oleh: {{ $latestLogBacaan->guru?->nama_gelar ?? $latestLogBacaan->guru?->nama ?? 'Ustadz' }}</small>
                                    </div>
                                </div>
                            </div>

                            @if($latestNderes && $latestNderes->sudah_dideres)
                                <!-- Banner Sudah Dideres -->
                                <div class="alert alert-success d-flex align-items-center mb-0" role="alert">
                                    <i class="bx bx-check-circle fs-4 me-2"></i>
                                    <div>
                                        <strong>Alhamdulillah, tugas penderesan ini sudah dikonfirmasi!</strong>
                                        <div class="small mt-1">
                                            Materi: <strong>{{ $latestNderes->ringkasan_deres }}</strong> &bull;
                                            Waktu: {{ \Carbon\Carbon::parse($latestNderes->waktu_nderes)->translatedFormat('d M Y, H:i') }}
                                            @if($latestNderes->catatan_wali)
                                                <br>Catatan Orang Tua: <em>"{{ $latestNderes->catatan_wali }}"</em>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @else
                                <!-- Form Konfirmasi Penderesan (Diferensiasi Tilawaty vs Al-Qur'an) -->
                                <form action="{{ route('wali.penderesan.konfirmasi', $latestLogBacaan->id) }}" method="POST">
                                    @csrf
                                    <div class="p-3 border rounded bg-white">
                                        <h6 class="fw-bold mb-2 text-primary">
                                            <i class="bx bx-edit me-1"></i> Konfirmasi Penderesan Sekarang
                                        </h6>
                                        <p class="text-muted small mb-3">
                                            Setelah mendampingi ananda mengulang bacaan di rumah, silakan isi konfirmasi di bawah ini.
                                        </p>

                                        @if($latestLogBacaan->tipe_bacaan === 'TILAWATI')
                                            <!-- Form Tilawaty: Fokus Halaman -->
                                            <div class="row g-3">
                                                <div class="col-md-4 col-12">
                                                    <label class="form-label fw-bold">Halaman yang Dideres <span class="text-danger">*</span></label>
                                                    <input type="number" name="halaman_dideres" class="form-control" min="1" max="44" value="{{ old('halaman_dideres', $latestLogBacaan->halaman_tilawaty ?? 1) }}" required>
                                                    <small class="text-muted">{{ $latestLogBacaan->tilawaty?->judul ?? 'Tilawaty' }} (1-44)</small>
                                                </div>
                                                <div class="col-md-8 col-12">
                                                    <label class="form-label fw-bold">Catatan Orang Tua (Opsional)</label>
                                                    <input type="text" name="catatan_wali" class="form-control" value="{{ old('catatan_wali') }}" placeholder="Contoh: Sudah diulang 3x lancar bersama Ibu.">
                                                </div>
                                            </div>
                                        @else
                                            <!-- Form Al-Qur'an: Rentang Ayat -->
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
                                                    <label class="form-label fw-bold">Catatan Orang Tua (Opsional)</label>
                                                    <input type="text" name="catatan_wali" class="form-control" value="{{ old('catatan_wali') }}" placeholder="Contoh: Sudah dibaca tartil bada maghrib.">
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
                            @endif
                        </div>
                    </div>
                @else
                    <div class="card mb-4 border text-center py-4 text-muted">
                        <i class="bx bx-book-reader fs-2 mb-2 d-block"></i>
                        Belum ada riwayat simakan dari guru.
                    </div>
                @endif

                <!-- ================= TABEL RIWAYAT PENDERESAN LENGKAP ================= -->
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
                                    <th>Penderesan Rumah</th>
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
                                                <strong class="text-dark">{{ $log->ringkasan_bacaan }}</strong>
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
                                            Belum ada catatan riwayat bacaan.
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
                                            {{ \Carbon\Carbon::parse($log->tanggal)->translatedFormat('d M Y') }} &bull; Oleh {{ $log->guru?->nama_gelar ?? $log->guru?->nama ?? 'Ustadz' }}
                                        </small>
                                    </div>
                                    <span class="badge {{ $log->status_bacaan === 'LANJUT' ? 'bg-label-success' : 'bg-label-warning' }}">
                                        {{ $log->status_bacaan }}
                                    </span>
                                </div>

                                <div class="p-2 bg-light rounded mb-2 small">
                                    @if($log->catatan_guru)
                                    <div class="mb-1">
                                        <small class="text-muted d-block">Catatan & Masukan Ustadz:</small>
                                        <span class="text-dark fst-italic">"{{ $log->catatan_guru }}"</span>
                                    </div>
                                    @endif
                                    <div class="d-flex justify-content-between align-items-center mt-1">
                                        <span class="text-muted">Status Deres Rumah:</span>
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
                                        <div class="mt-1 border-top pt-1 text-muted fst-italic">
                                            Catatan Orang Tua: "{{ $deres->catatan_wali }}"
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4 text-muted">
                                <i class="bx bx-history fs-2 mb-2 d-block"></i>
                                Belum ada catatan riwayat bacaan.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    @endif
@endif
@endsection


@extends('layouts.app')

@section('title', 'Lembar Simakan Bacaan: ' . $generus->nama_lengkap)

@section('content')
@php
    $backUrl = request('from_paket')
        ? route('guru.presensi.bacaan', request('from_paket'))
        : route('guru.bacaan.index');
    $backLabel = request('from_paket') ? 'Kembali ke Paket Kelas' : 'Kembali ke Daftar Simakan';
@endphp

<!-- Tombol Kembali & Info -->
<div class="mb-3 d-flex justify-content-between align-items-center">
    <a href="{{ $backUrl }}" class="btn btn-sm btn-secondary">
        <i class="bx bx-arrow-back me-1"></i> {{ $backLabel }}
    </a>
    <div>
        <a href="{{ route('guru.progres.show', $generus->id) }}" class="btn btn-sm btn-outline-primary">
            <i class="bx bx-book-open me-1"></i> Lembar Ceklis Materi
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible" role="alert">
        <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row">
    <!-- Kolom Kiri: Profil & Status Generus -->
    <div class="col-lg-4 col-12 mb-4">
        <div class="card mb-4">
            <div class="card-body text-center">
                <div class="avatar avatar-xl mx-auto mb-3">
                    <span class="avatar-initial rounded-circle fs-2 {{ $generus->jenis_kelamin == 'L' ? 'bg-label-info' : 'bg-label-danger' }}">
                        {{ strtoupper(substr($generus->nama_lengkap, 0, 1)) }}
                    </span>
                </div>
                <h5 class="mb-1 fw-bold">{{ $generus->nama_lengkap }}</h5>
                <p class="text-muted small mb-2">NISN: {{ $generus->nisn ?? '-' }}</p>
                <span class="badge bg-label-primary">{{ $generus->tingkatKelas?->nama ?? '-' }}</span>
            </div>
            <div class="card-body border-top py-3">
                <small class="text-muted text-uppercase fw-semibold d-block mb-2">Posisi Bacaan Terkini</small>
                @if($latestLog)
                    <div class="p-3 bg-light rounded border text-center">
                        <span class="d-block fw-bold fs-5 text-primary">
                            {{ $latestLog->ringkasan_bacaan }}
                        </span>
                        <small class="text-muted d-block mt-1">
                            Disimak {{ \Carbon\Carbon::parse($latestLog->tanggal)->translatedFormat('l, d M Y') }}
                        </small>
                        <div class="mt-2">
                            <span class="badge {{ $latestLog->status_bacaan === 'LANJUT' ? 'bg-success' : 'bg-warning' }}">
                                {{ $latestLog->status_bacaan }}
                            </span>
                            <span class="badge bg-label-secondary ms-1">
                                {{ $latestLog->nilai_kelancaran }}
                            </span>
                        </div>
                        @if($latestLog->catatan_guru)
                            <div class="alert alert-light border py-1 px-2 mt-2 mb-0 small text-start">
                                <i class="bx bx-note me-1 text-primary"></i> <em>"{{ $latestLog->catatan_guru }}"</em>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="p-3 bg-light rounded border text-center text-muted">
                        <i class="bx bx-book-reader fs-3 mb-1 d-block"></i>
                        Belum pernah ada catatan simakan. Silakan input simakan pertama di sebelah kanan.
                    </div>
                @endif

                <div class="mt-3">
                    <small class="text-muted d-block">Wali Murid:</small>
                    <span class="fw-semibold text-dark">{{ $generus->orangTua?->nama_gelar ?? $generus->orangTua?->nama ?? 'Belum Ditautkan' }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Form Simakan Baru (Tab Tilawaty vs Al-Qur'an) -->
    <div class="col-lg-8 col-12 mb-4">
        <div class="card">
            <div class="card-header border-bottom pb-2">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="card-title mb-0">Input Simakan Hari Ini</h5>
                        <small class="text-muted">Pilih baca Tilawaty atau Al-Qur'an sesuai bacaan generus saat ini.</small>
                    </div>
                </div>
            </div>

            <div class="card-body pt-3">
                <!-- Nav Tabs Pemilih Mode -->
                <ul class="nav nav-pills nav-fill mb-3" role="tablist">
                    <li class="nav-item">
                        <button type="button" class="nav-link {{ $defaultTipe === 'TILAWATI' ? 'active' : '' }}" role="tab" data-bs-toggle="tab" data-bs-target="#tab-form-tilawaty">
                            <i class="bx bx-book-open me-1"></i> Baca Tilawaty
                        </button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="nav-link {{ $defaultTipe === 'QURAN' ? 'active' : '' }}" role="tab" data-bs-toggle="tab" data-bs-target="#tab-form-quran">
                            <i class="bx bx-book me-1"></i> Baca Al-Qur'an
                        </button>
                    </li>
                </ul>

                <div class="tab-content p-0">
                    <!-- ================= TAB 1: FORM TILAWATI ================= -->
                    <div class="tab-pane fade {{ $defaultTipe === 'TILAWATI' ? 'show active' : '' }}" id="tab-form-tilawaty" role="tabpanel">
                        <form action="{{ route('guru.bacaan.store', $generus->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="tipe_bacaan" value="TILAWATI">
                            @if(request('from_paket'))
                                <input type="hidden" name="from_paket" value="{{ request('from_paket') }}">
                            @endif

                            <div class="row g-3">
                                <!-- Tanggal Simakan -->
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Tanggal Simak <span class="text-danger">*</span></label>
                                    <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                                </div>

                                <!-- Pilih Jilid Tilawaty -->
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Jilid Tilawaty <span class="text-danger">*</span></label>
                                    <select name="tilawaty_id" class="form-select" required>
                                        @foreach($daftarTilawaty as $t)
                                            <option value="{{ $t->id }}" {{ old('tilawaty_id', $defaultTilawatyId) == $t->id ? 'selected' : '' }}>
                                                {{ $t->judul }} (Max {{ $t->jumlah_halaman }} Hal)
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Halaman Yang Dibaca -->
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Halaman <span class="text-danger">*</span></label>
                                    <input type="number" name="halaman_tilawaty" class="form-control" min="1" max="44" value="{{ old('halaman_tilawaty', $defaultHalamanTilawaty) }}" placeholder="Contoh: 15" required>
                                    <small class="text-muted">Halaman buku Tilawaty hari ini.</small>
                                </div>

                                <!-- Hasil Simakan -->
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Hasil Simakan <span class="text-danger">*</span></label>
                                    <select name="status_bacaan" class="form-select" required>
                                        <option value="LANJUT" {{ old('status_bacaan') == 'LANJUT' ? 'selected' : '' }}>Lanjut (Pindah Halaman Berikutnya)</option>
                                        <option value="ULANG" {{ old('status_bacaan') == 'ULANG' ? 'selected' : '' }}>Ulang (Belum Lancar, Ulang Hal Ini)</option>
                                        <option value="KHATAM_JILID" {{ old('status_bacaan') == 'KHATAM_JILID' ? 'selected' : '' }}>Khatam Jilid (Siap Naik Jilid)</option>
                                    </select>
                                </div>

                                <!-- Kualitas / Nilai Kelancaran -->
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Kelancaran <span class="text-danger">*</span></label>
                                    <select name="nilai_kelancaran" class="form-select" required>
                                        <option value="LANCAR" {{ old('nilai_kelancaran') == 'LANCAR' ? 'selected' : '' }}>Lancar</option>
                                        <option value="SEDANG" {{ old('nilai_kelancaran') == 'SEDANG' ? 'selected' : '' }}>Sedang / Cukup</option>
                                        <option value="KURANG" {{ old('nilai_kelancaran') == 'KURANG' ? 'selected' : '' }}>Kurang / Terbata-bata</option>
                                    </select>
                                </div>

                                <!-- Catatan Guru -->
                                <div class="col-12">
                                    <label class="form-label fw-bold">Catatan Guru</label>
                                    <textarea name="catatan_guru" class="form-control" rows="2" placeholder="Contoh: Perhatikan bacaan panjang pendek (mad thobi'i) dan makhraj 'ain.">{{ old('catatan_guru') }}</textarea>
                                    <small class="text-muted">Catatan ini akan langsung terbaca oleh orang tua di Portal Wali.</small>
                                </div>

                                <div class="col-12 mt-4 text-end">
                                    <button type="submit" class="btn btn-primary w-100 w-sm-auto py-2 fs-6 fw-semibold">
                                        <i class="bx bx-save me-1"></i> Simpan Simakan Tilawaty
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- ================= TAB 2: FORM AL-QUR'AN ================= -->
                    <div class="tab-pane fade {{ $defaultTipe === 'QURAN' ? 'show active' : '' }}" id="tab-form-quran" role="tabpanel">
                        <form action="{{ route('guru.bacaan.store', $generus->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="tipe_bacaan" value="QURAN">
                            @if(request('from_paket'))
                                <input type="hidden" name="from_paket" value="{{ request('from_paket') }}">
                            @endif

                            <div class="row g-3">
                                <!-- Tanggal Simakan -->
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Tanggal Simakan <span class="text-danger">*</span></label>
                                    <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                                </div>

                                <!-- Pilih Surat Al-Qur'an -->
                                <div class="col-md-8">
                                    <label class="form-label fw-bold">Pilih Surat Al-Qur'an <span class="text-danger">*</span></label>
                                    <select name="surat_quran_id" class="form-select" required>
                                        @foreach($daftarSurat as $s)
                                            <option value="{{ $s->id }}" {{ old('surat_quran_id', $defaultSuratId) == $s->id ? 'selected' : '' }}>
                                                {{ sprintf('%03d', $s->nomor) }}. {{ $s->nama_latin }} ({{ $s->nama_arab }}) — {{ $s->jumlah_ayat }} Ayat
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Rentang Ayat Awal -->
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Ayat Awal <span class="text-danger">*</span></label>
                                    <input type="number" name="ayat_awal" class="form-control" min="1" value="{{ old('ayat_awal', $defaultAyatAwal) }}" placeholder="Contoh: 1" required>
                                </div>

                                <!-- Rentang Ayat Akhir -->
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Ayat Akhir <span class="text-danger">*</span></label>
                                    <input type="number" name="ayat_akhir" class="form-control" min="1" value="{{ old('ayat_akhir', $defaultAyatAkhir) }}" placeholder="Contoh: 10" required>
                                </div>

                                <!-- Halaman Mushaf (Opsional) -->
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Halaman Mushaf (Opsional)</label>
                                    <input type="number" name="halaman_quran" class="form-control" min="1" max="604" value="{{ old('halaman_quran') }}" placeholder="1-604">
                                </div>

                                <!-- Hasil Simakan -->
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Hasil Simakan <span class="text-danger">*</span></label>
                                    <select name="status_bacaan" class="form-select" required>
                                        <option value="LANJUT" {{ old('status_bacaan') == 'LANJUT' ? 'selected' : '' }}>Lanjut (Lanjut ke Ayat/Surat Berikutnya)</option>
                                        <option value="ULANG" {{ old('status_bacaan') == 'ULANG' ? 'selected' : '' }}>Ulang (Ayat Ini Belum Lancar / Diulang)</option>
                                    </select>
                                </div>

                                <!-- Kualitas / Nilai Kelancaran -->
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Kelancaran <span class="text-danger">*</span></label>
                                    <select name="nilai_kelancaran" class="form-select" required>
                                        <option value="LANCAR" {{ old('nilai_kelancaran') == 'LANCAR' ? 'selected' : '' }}>Lancar & Tartil</option>
                                        <option value="SEDANG" {{ old('nilai_kelancaran') == 'SEDANG' ? 'selected' : '' }}>Sedang / Cukup</option>
                                        <option value="KURANG" {{ old('nilai_kelancaran') == 'KURANG' ? 'selected' : '' }}>Kurang / Terbata-bata</option>
                                    </select>
                                </div>

                                <!-- Catatan Guru -->
                                <div class="col-12">
                                    <label class="form-label fw-bold">Catatan Guru</label>
                                    <textarea name="catatan_guru" class="form-control" rows="2" placeholder="Contoh: Perhatikan ghunnah nun bertasydid dan tanda waqaf lazim.">{{ old('catatan_guru') }}</textarea>
                                    <small class="text-muted">Catatan ini akan langsung terbaca oleh orang tua di Portal Wali saat anak menderes di rumah.</small>
                                </div>

                                <div class="col-12 mt-4 text-end">
                                    <button type="submit" class="btn btn-success w-100 w-sm-auto py-2 fs-6 fw-semibold">
                                        <i class="bx bx-save me-1"></i> Simpan Simakan Al-Qur'an
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Riwayat Simakan Generus -->
<div class="card">
    <div class="card-header border-bottom">
        <h5 class="card-title mb-0">Riwayat Catatan Simakan & Penderesan Generus</h5>
        <small class="text-muted">Histori rekaman bacaan di KBM dan konfirmasi penderesan di rumah oleh wali generus.</small>
    </div>

    <!-- Tampilan Desktop (Tabel) -->
    <div class="table-responsive text-nowrap d-none d-md-block">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th style="width: 120px;">Tanggal</th>
                    <th>Materi Simakan</th>
                    <th>Status Guru</th>
                    <th>Catatan Ustadz</th>
                    <th>Konfirmasi Rumah (Wali)</th>
                    <th style="width: 80px;" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riwayatBacaan as $item)
                    @php $nderes = $item->penderesan; @endphp
                    <tr>
                        <td>
                            <strong class="d-block">{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}</strong>
                            <small class="text-muted">{{ $item->guru?->nama_gelar ?? $item->guru?->nama ?? 'Ustadz' }}</small>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                @if($item->tipe_bacaan === 'QURAN')
                                    <span class="badge bg-label-success me-2">Al-Qur'an</span>
                                @else
                                    <span class="badge bg-label-info me-2">Tilawaty</span>
                                @endif
                                <strong class="text-dark">{{ $item->ringkasan_bacaan }}</strong>
                            </div>
                        </td>
                        <td>
                            <span class="badge {{ $item->status_bacaan === 'LANJUT' ? 'bg-label-success' : ($item->status_bacaan === 'KHATAM_JILID' ? 'bg-success' : 'bg-label-warning') }}">
                                {{ $item->status_bacaan }}
                            </span>
                            <small class="text-muted d-block mt-1">{{ $item->nilai_kelancaran }}</small>
                        </td>
                        <td>
                            @if($item->catatan_guru)
                                <span class="small text-muted fst-italic">"{{ $item->catatan_guru }}"</span>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td>
                            @if($nderes && $nderes->sudah_dideres)
                                <div class="d-flex align-items-center">
                                    <span class="badge bg-label-success me-2">
                                        <i class="bx bx-check-double me-1"></i>Sudah Dideres
                                    </span>
                                </div>
                                <small class="text-muted d-block mt-1">
                                    {{ $nderes->ringkasan_deres }}
                                    @if($nderes->catatan_wali)
                                        &bull; <em>"{{ $nderes->catatan_wali }}"</em>
                                    @endif
                                </small>
                            @else
                                <span class="badge bg-label-warning">
                                    <i class="bx bx-time-five me-1"></i>Menunggu Penderesan
                                </span>
                            @endif
                        </td>
                        <td class="text-center">
                            <form action="{{ route('guru.bacaan.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus catatan simakan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-icon btn-outline-danger" title="Hapus">
                                    <i class="bx bx-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            Belum ada histori bacaan untuk generus ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Tampilan Mobile (Kartu Riwayat Ramah Ponsel) -->
    <div class="d-block d-md-none p-3 pt-2">
        @forelse($riwayatBacaan as $item)
            @php $nderes = $item->penderesan; @endphp
            <div class="mobile-item-card shadow-sm mb-3">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <div class="d-flex align-items-center">
                            @if($item->tipe_bacaan === 'QURAN')
                                <span class="badge bg-label-success me-1">Al-Qur'an</span>
                            @else
                                <span class="badge bg-label-info me-1">Tilawaty</span>
                            @endif
                            <strong class="text-dark fs-6">{{ $item->ringkasan_bacaan }}</strong>
                        </div>
                        <small class="text-muted">
                            {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }} &bull; Oleh {{ $item->guru?->nama_gelar ?? $item->guru?->nama ?? 'Ustadz' }}
                        </small>
                    </div>

                    <form action="{{ route('guru.bacaan.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus catatan simakan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-icon btn-outline-danger" title="Hapus">
                            <i class="bx bx-trash"></i>
                        </button>
                    </form>
                </div>

                <div class="p-2 bg-light rounded mb-2 small">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-muted">Hasil Simakan:</span>
                        <div>
                            <span class="badge {{ $item->status_bacaan === 'LANJUT' ? 'bg-label-success' : ($item->status_bacaan === 'KHATAM_JILID' ? 'bg-success' : 'bg-label-warning') }}" style="font-size: 0.75rem;">
                                {{ $item->status_bacaan }}
                            </span>
                            <span class="text-muted">({{ $item->nilai_kelancaran }})</span>
                        </div>
                    </div>

                    @if($item->catatan_guru)
                    <div class="mt-1 pt-1 border-top">
                        <small class="text-muted d-block">Catatan Guru:</small>
                        <span class="text-dark fst-italic">"{{ $item->catatan_guru }}"</span>
                    </div>
                    @endif
                </div>

                <!-- Konfirmasi Rumah -->
                <div class="d-flex align-items-center justify-content-between small">
                    <span class="text-muted">Penderesan Rumah:</span>
                    @if($nderes && $nderes->sudah_dideres)
                        <span class="badge bg-label-success">
                            <i class="bx bx-check-double me-1"></i>Sudah Dideres
                        </span>
                    @else
                        <span class="badge bg-label-warning">
                            <i class="bx bx-time-five me-1"></i>Menunggu Penderesan
                        </span>
                    @endif
                </div>
                @if($nderes && $nderes->catatan_wali)
                    <small class="text-muted d-block mt-1 fst-italic">Catatan Orang Tua: "{{ $nderes->catatan_wali }}"</small>
                @endif
            </div>
        @empty
            <div class="text-center py-4 text-muted">
                <i class="bx bx-history fs-2 mb-2 d-block"></i>
                Belum ada histori bacaan untuk generus ini.
            </div>
        @endforelse
    </div>
</div>
@endsection


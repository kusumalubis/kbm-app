@extends('layouts.app')

@section('title', 'Input Presensi - ' . $paketKelas->nama)

@section('content')
<style>
@media (max-width: 767.98px) {
    .presensi-table thead {
        display: none;
    }
    .presensi-table, .presensi-table tbody, .presensi-table tr, .presensi-table td {
        display: block;
        width: 100% !important;
        white-space: normal !important;
    }
    .presensi-table tr {
        margin-bottom: 0.85rem;
        background: #ffffff;
        border: 1px solid #d9dee3;
        border-radius: 0.5rem;
        padding: 0.85rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    .presensi-table td {
        padding: 0.3rem 0 !important;
        border: none !important;
    }
    .presensi-table td.col-no {
        display: none;
    }
    .presensi-table .btn-group {
        display: flex;
        width: 100%;
    }
    .presensi-table .btn-group .btn {
        flex: 1;
        padding: 0.45rem 0.25rem;
        font-size: 0.85rem;
        font-weight: 600;
    }
    .sticky-mobile-bottom-bar {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        background: #ffffff;
        padding: 0.75rem 1rem;
        border-top: 1px solid #d9dee3;
        z-index: 1050;
        box-shadow: 0 -4px 12px rgba(0,0,0,0.08);
    }
    .form-presensi-wrapper {
        padding-bottom: 75px;
    }
}
</style>

<div class="mb-3 d-flex justify-content-between align-items-center">
    <div>
        <a href="{{ route('guru.presensi.index') }}" class="btn btn-sm btn-secondary">
            <i class="bx bx-arrow-back me-1"></i> Kembali
        </a>
        <a href="{{ route('guru.presensi.rekap', $paketKelas->id) }}" class="btn btn-sm btn-outline-info ms-1">
            <i class="bx bx-bar-chart-alt-2 me-1"></i> Rekap Pertemuan
        </a>
    </div>
</div>

<div class="card form-presensi-wrapper">
    <div class="card-header border-bottom">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="card-title mb-1 text-primary fw-bold">{{ $paketKelas->nama }}</h5>
                <span class="text-muted small">
                    Tipe: <strong>{{ $paketKelas->tipe }}</strong> |
                    Jadwal Rutin:
                    <span class="badge {{ $paketKelas->sesi == 'Malam' ? 'bg-label-dark' : ($paketKelas->sesi == 'Sore' ? 'bg-label-warning' : 'bg-label-info') }}">
                        <i class="bx {{ $paketKelas->sesi == 'Malam' ? 'bx-moon' : 'bx-sun' }} me-1"></i>Sesi {{ $paketKelas->sesi }} ({{ $paketKelas->jam_belajar ?? '16.30 - 17.30' }})
                    </span>
                    | Total Generus: <strong>{{ ($generusList ?? $santriList)->count() }} Orang</strong>
                </span>
            </div>
            {{-- @if($kehadiranAda)
                <span class="badge bg-label-warning py-2 px-3">
                    <i class="bx bx-check-circle me-1"></i> Presensi Sesi Ini Sudah Tersimpan
                </span>
            @endif --}}
        </div>
    </div>

    <div class="card-body pt-3">
        <div class="mb-3">
            @if($kehadiranAda)
                <div class="alert alert-info d-flex align-items-center mb-3" role="alert">
                    <i class="bx bx-check-circle fs-4 me-2"></i>
                    <div>
                        Presensi <strong>{{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }}</strong>
                        telah dicatat oleh <strong>{{ $kehadiranAda->guru?->nama_gelar ?? $kehadiranAda->guru?->nama ?? 'Ustadz' }}</strong>
                        Ubah dan klik simpan untuk memperbarui.
                    </div>
                </div>
            @else
                <div class="alert alert-secondary d-flex align-items-center mb-3 py-2" role="alert">
                    <i class="bx bx-calendar-plus fs-5 me-2"></i>
                    <small>
                        Belum ada presensi tercatat untuk tanggal <strong>{{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }}</strong>. Seluruh santri otomatis diset awal ke status <strong>Hadir</strong>.
                    </small>
                </div>
            @endif
        </div>
        <form action="{{ route('guru.presensi.store', $paketKelas->id) }}" method="POST" id="formPresensi">
            @csrf

            <!-- Pengaturan Tanggal & Jadwal Sesi -->
            <div class="row g-3 mb-4 p-3 rounded border align-items-end">
                <div class="col-md-5">
                    <label class="form-label fw-bold">Tanggal Pengajian <span class="text-danger">*</span></label>
                    <input type="date" id="inputTanggal" name="tanggal" value="{{ $tanggal }}" class="form-control" required onchange="gantiTanggal()">
                </div>
                <div class="col-md-3">
                    <button type="button" class="btn btn-outline-success w-100" onclick="setSemuaHadir()">
                        <i class="bx bx-check-double me-1"></i> Set Semua Hadir
                    </button>
                </div>
            </div>

            <!-- Tabel / Daftar Generus & Pilihan Status (Responsive Desktop & Mobile) -->
            <div class="table-responsive text-nowrap border-0 rounded mb-3">
                <table class="table table-hover align-middle mb-0 presensi-table">
                    <thead class="table-light">
                        <tr>
                            <th class="col-no" style="width: 5%">No</th>
                            <th style="width: 30%">Nama Generus</th>
                            <th style="width: 15%">Jenjang Materi</th>
                            <th style="width: 25%">Status Kehadiran</th>
                            <th style="width: 25%">Catatan / Alasan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(($generusList ?? $santriList) as $index => $santri)
                        @php
                            $selectedStatus = strtoupper(trim(old("presensi.{$index}.status", $statusTersimpan[$santri->id] ?? 'HADIR')));
                            $selectedKomentar = old("presensi.{$index}.komentar", $komentarTersimpan[$santri->id] ?? '');
                        @endphp
                        <tr>
                            <td class="col-no">{{ $index + 1 }}</td>
                            <td>
                                <div>
                                    <strong class="text-dark">{{ $santri->nama_lengkap }}</strong>
                                    <small class="text-muted d-none d-md-block font-monospace">NISN: {{ $santri->nisn ?? '-' }}</small>
                                </div>
                                <input type="hidden" name="presensi[{{ $index }}][generus_id]" value="{{ $santri->id }}">
                            </td>
                            <td class="d-none d-md-table-cell">
                                <span class="badge bg-label-info">{{ $santri->tingkatKelas?->nama ?? '-' }}</span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <input type="radio" class="btn-check radio-status radio-hadir" name="presensi[{{ $index }}][status]" id="st_{{ $santri->id }}_HADIR" value="HADIR" autocomplete="off" {{ $selectedStatus === 'HADIR' ? 'checked' : '' }}>
                                    <label class="btn btn-outline-success" for="st_{{ $santri->id }}_HADIR">Hadir</label>

                                    <input type="radio" class="btn-check radio-status" name="presensi[{{ $index }}][status]" id="st_{{ $santri->id }}_IZIN" value="IZIN" autocomplete="off" {{ $selectedStatus === 'IZIN' ? 'checked' : '' }}>
                                    <label class="btn btn-outline-info" for="st_{{ $santri->id }}_IZIN">Izin</label>

                                    <input type="radio" class="btn-check radio-status" name="presensi[{{ $index }}][status]" id="st_{{ $santri->id }}_SAKIT" value="SAKIT" autocomplete="off" {{ $selectedStatus === 'SAKIT' ? 'checked' : '' }}>
                                    <label class="btn btn-outline-warning" for="st_{{ $santri->id }}_SAKIT">Sakit</label>

                                    <input type="radio" class="btn-check radio-status" name="presensi[{{ $index }}][status]" id="st_{{ $santri->id }}_ALFA" value="ALFA" autocomplete="off" {{ $selectedStatus === 'ALFA' ? 'checked' : '' }}>
                                    <label class="btn btn-outline-danger" for="st_{{ $santri->id }}_ALFA">Alfa</label>
                                </div>
                            </td>
                            <td>
                                <input type="text" name="presensi[{{ $index }}][komentar]" class="form-control form-control-sm" placeholder="Keterangan (opsional)" value="{{ $selectedKomentar }}">
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                Belum ada generus yang terdaftar di Paket Kelas ini.
                                <a href="{{ route('admin.paket-kelas.kelola', $paketKelas->id) }}">Kelola anggota di sini</a>.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Realisasi Jam Belajar (Evaluasi KBM) & Catatan Sesi -->
            <div class="card border p-3 mb-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 gap-2">
                    <div class="d-flex align-items-center">
                        <i class="bx bx-time-five text-primary fs-5 me-2"></i>
                        <h6 class="mb-0 fw-bold text-dark">Realisasi Jam Belajar</h6>
                    </div>
                </div>

                <div class="row g-2 align-items-end">
                    <div class="col-6 col-md-3">
                        <label class="form-label small fw-semibold text-secondary mb-1">
                            <i class="bx bx-play-circle text-success me-1"></i>Jam Mulai
                        </label>
                        <input type="time" name="jam_mulai" class="form-control"
                               value="{{ old('jam_mulai', $defaultJamMulai) }}">
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="form-label small fw-semibold text-secondary mb-1">
                            <i class="bx bx-stop-circle text-danger me-1"></i>Jam Selesai
                        </label>
                        <input type="time" name="jam_selesai" class="form-control"
                               value="{{ old('jam_selesai', $defaultJamSelesai) }}">
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="small text-muted p-2 rounded bg-white border">
                            <i class="bx bx-info-circle text-primary me-1"></i>Amal sholih diisi sesuai waktu pelaksanaan.
                        </div>
                    </div>

                    <!-- Catatan Agenda / Evaluasi KBM berada dibawah Realisasi Jam Belajar -->
                    <div class="col-12 mt-2 pt-2 border-top">
                        <label class="form-label small fw-semibold text-secondary mb-1">
                            <i class="bx bx-note text-warning me-1"></i>Catatan
                        </label>
                        <input type="text" name="catatan" class="form-control"
                               placeholder="Contoh: Hafalan Surat An-Nas & Latihan Doa (atau kendala/evaluasi sesi KBM ini)"
                               value="{{ old('catatan', $kehadiranAda?->catatan) }}">
                    </div>
                </div>
            </div>

            <!-- Tombol Simpan Desktop -->
            <div class="d-none d-md-block text-end mb-4">
                <button type="submit" class="btn btn-primary btn-lg px-4">
                    <i class="bx bx-save me-1"></i> Simpan Presensi
                </button>
            </div>

            <!-- Sticky Tombol Simpan Mobile -->
            <div class="d-block d-md-none sticky-mobile-bottom-bar">
                <button type="submit" class="btn btn-primary w-100 py-2 fs-6 fw-bold">
                    <i class="bx bx-save me-1"></i> Simpan Presensi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('page-js')
<script>
function gantiTanggal() {
    const tanggal = document.getElementById('inputTanggal').value;
    if (tanggal) {
        window.location.href = "{{ route('guru.presensi.create', $paketKelas->id) }}?tanggal=" + encodeURIComponent(tanggal);
    }
}

function setSemuaHadir() {
    document.querySelectorAll('.radio-hadir').forEach(function(radio) {
        radio.checked = true;
    });
}
</script>
@endpush

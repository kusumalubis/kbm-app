@extends('layouts.app')

@section('title', 'Input Presensi - ' . $paketKelas->nama)

@section('content')
<div class="mb-3">
    <a href="{{ route('guru.presensi.index') }}" class="btn btn-sm btn-secondary">
        <i class="bx bx-arrow-back me-1"></i> Kembali
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title text-primary mb-1">{{ $paketKelas->nama }}</h5>
        <span class="text-muted">
            Periode: <strong>{{ $paketKelas->tahun_ajaran }} (Semester {{ $paketKelas->semester }})</strong> |
            Pengajar: <strong>{{ $paketKelas->guru?->nama_gelar ?? auth()->user()->name }}</strong>
        </span>
    </div>
</div>

<div class="card">
    <div class="card-header border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h5 class="card-title mb-0">Form Presensi Kehadiran Generus</h5>
            <small class="text-muted">{{ $paketKelas->anggota->count() }} generus terdaftar dalam paket kelas ini</small>
        </div>
        @if($paketKelas->anggota->isNotEmpty())
        <div>
            <button type="button" class="btn btn-sm btn-outline-success" id="btnSemuaHadir">
                <i class="bx bx-check-double me-1"></i> Tandai Semua Hadir
            </button>
        </div>
        @endif
    </div>
    <div class="card-body pt-3">
        <form action="{{ route('guru.presensi.store', $paketKelas->id) }}" method="POST" id="formPresensi">
            @csrf

            <div class="row mb-4 g-3">
                <div class="col-md-4 col-12">
                    <label class="form-label fw-bold">Tanggal Pertemuan</label>
                    <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="col-md-4 col-6">
                    <label class="form-label fw-bold">Jam Mulai</label>
                    <input type="time" name="jam_mulai" class="form-control" value="16:30">
                </div>
                <div class="col-md-4 col-6">
                    <label class="form-label fw-bold">Jam Selesai</label>
                    <input type="time" name="jam_selesai" class="form-control" value="17:30">
                </div>
                <div class="col-12">
                    <label class="form-label fw-bold">Keterangan / Agenda Pertemuan (Opsional)</label>
                    <input type="text" name="catatan" class="form-control" placeholder="Contoh: KBM Rutin / Setoran Hafalan">
                </div>
            </div>

            <!-- Tampilan Desktop (Tabel Modern dengan Tombol Touch) -->
            <div class="table-responsive text-nowrap d-none d-md-block">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 5%">No</th>
                            <th style="width: 35%">Nama Generus</th>
                            <th style="width: 20%">Jenjang Materi</th>
                            <th style="width: 40%">Status Kehadiran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($paketKelas->anggota as $index => $santri)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <strong>{{ $santri->nama_lengkap }}</strong>
                                <br><small class="text-muted">NISN: {{ $santri->nisn ?? '-' }}</small>
                            </td>
                            <td>
                                <span class="badge bg-label-info">{{ $santri->tingkatKelas->nama }}</span>
                            </td>
                            <td>
                                <div class="status-pill-group" style="max-width: 340px;">
                                    <input type="radio" class="btn-check radio-presensi-h" name="presensi[{{ $santri->id }}]" id="h_desk_{{ $santri->id }}" value="HADIR" checked>
                                    <label class="btn btn-outline-success btn-sm" for="h_desk_{{ $santri->id }}">Hadir</label>

                                    <input type="radio" class="btn-check radio-presensi-i" name="presensi[{{ $santri->id }}]" id="i_desk_{{ $santri->id }}" value="IZIN">
                                    <label class="btn btn-outline-info btn-sm" for="i_desk_{{ $santri->id }}">Izin</label>

                                    <input type="radio" class="btn-check radio-presensi-s" name="presensi[{{ $santri->id }}]" id="s_desk_{{ $santri->id }}" value="SAKIT">
                                    <label class="btn btn-outline-warning btn-sm" for="s_desk_{{ $santri->id }}">Sakit</label>

                                    <input type="radio" class="btn-check radio-presensi-a" name="presensi[{{ $santri->id }}]" id="a_desk_{{ $santri->id }}" value="ALFA">
                                    <label class="btn btn-outline-danger btn-sm" for="a_desk_{{ $santri->id }}">Alfa</label>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">
                                Paket Kelas ini belum memiliki generus terdaftar.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Tampilan Mobile (Kartu Generus Touchscreen Ramah Jari) -->
            <div class="d-block d-md-none mb-5">
                @forelse($paketKelas->anggota as $index => $santri)
                    <div class="mobile-item-card shadow-sm mb-3">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <div class="d-flex align-items-center">
                                <div class="avatar avatar-sm me-2">
                                    <span class="avatar-initial rounded-circle {{ $santri->jenis_kelamin == 'L' ? 'bg-label-info' : 'bg-label-danger' }}">
                                        {{ strtoupper(substr($santri->nama_lengkap, 0, 1)) }}
                                    </span>
                                </div>
                                <div>
                                    <strong class="text-dark d-block" style="font-size: 0.95rem;">{{ $santri->nama_lengkap }}</strong>
                                    <small class="text-muted">NISN: {{ $santri->nisn ?? '-' }}</small>
                                </div>
                            </div>
                            <span class="badge bg-label-primary">{{ $santri->tingkatKelas->nama }}</span>
                        </div>

                        <!-- Segmented Pill Button Touch Controls -->
                        <div class="status-pill-group mt-2">
                            <input type="radio" class="btn-check radio-presensi-h" name="presensi[{{ $santri->id }}]" id="h_mob_{{ $santri->id }}" value="HADIR" checked>
                            <label class="btn btn-outline-success" for="h_mob_{{ $santri->id }}">
                                <i class="bx bx-check me-1"></i>Hadir
                            </label>

                            <input type="radio" class="btn-check radio-presensi-i" name="presensi[{{ $santri->id }}]" id="i_mob_{{ $santri->id }}" value="IZIN">
                            <label class="btn btn-outline-info" for="i_mob_{{ $santri->id }}">Izin</label>

                            <input type="radio" class="btn-check radio-presensi-s" name="presensi[{{ $santri->id }}]" id="s_mob_{{ $santri->id }}" value="SAKIT">
                            <label class="btn btn-outline-warning" for="s_mob_{{ $santri->id }}">Sakit</label>

                            <input type="radio" class="btn-check radio-presensi-a" name="presensi[{{ $santri->id }}]" id="a_mob_{{ $santri->id }}" value="ALFA">
                            <label class="btn btn-outline-danger" for="a_mob_{{ $santri->id }}">Alfa</label>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted">
                        <i class="bx bx-user-x fs-2 mb-2 d-block"></i>
                        Paket Kelas ini belum memiliki generus terdaftar.
                    </div>
                @endforelse
            </div>

            @if($paketKelas->anggota->isNotEmpty())
            <!-- Tombol Simpan Desktop -->
            <div class="mt-4 d-none d-md-block">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="bx bx-check me-1"></i> Simpan Presensi Pertemuan
                </button>
            </div>

            <!-- Sticky Bottom Action Bar di Mobile -->
            <div class="sticky-mobile-bottom-bar d-block d-md-none">
                <button type="submit" class="btn btn-primary w-100 py-2 fs-6 fw-bold shadow">
                    <i class="bx bx-check-circle me-1"></i> Simpan Presensi Sekarang
                </button>
            </div>
            @endif
        </form>
    </div>
</div>

@push('page-js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const btnSemuaHadir = document.getElementById('btnSemuaHadir');
    if (btnSemuaHadir) {
        btnSemuaHadir.addEventListener('click', function() {
            // Sinkronkan radio Hadir baik desktop maupun mobile
            const radiosHadir = document.querySelectorAll('.radio-presensi-h');
            radiosHadir.forEach(function(radio) {
                radio.checked = true;
            });
        });
    }

    // Sinkronisasi status jika user mengubah di desktop/mobile (misal resize)
    const allRadios = document.querySelectorAll('input[type="radio"][name^="presensi["]');
    allRadios.forEach(function(radio) {
        radio.addEventListener('change', function() {
            const name = this.getAttribute('name');
            const val = this.value;
            const sameNameRadios = document.querySelectorAll(`input[type="radio"][name="${name}"][value="${val}"]`);
            sameNameRadios.forEach(r => r.checked = true);
        });
    });
});
</script>
@endpush
@endsection

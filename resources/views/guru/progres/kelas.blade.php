@extends('layouts.app')

@section('title', 'Ceklis Materi - ' . $paketKelas->nama)

@section('content')
<!-- Tombol Navigasi Kembali -->
<div class="mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
        <a href="{{ route('guru.progres.index') }}" class="btn btn-sm btn-secondary d-inline-flex align-items-center">
            <i class="bx bx-arrow-back me-1"></i> Kembali
        </a>
    </div>
    <div class="d-flex gap-2 align-items-center">
        <span class="badge bg-label-info fs-6">
            <i class="bx bx-calendar me-1"></i> {{ $paketKelas->tahun_ajaran }} ({{ $paketKelas->semester }})
        </span>
    </div>
</div>

<!-- Header Info Paket Kelas & Quick Selector -->
<div class="card mb-4 border-top border-primary border-3 shadow-sm">
    <div class="card-body">
        <div class="row align-items-center g-3">
            <div class="col-md-7 col-12">
                <div class="d-flex align-items-center">
                    <div class="avatar avatar-md me-3">
                        <span class="avatar-initial rounded bg-label-primary fs-3">
                            <i class="bx bx-book-open"></i>
                        </span>
                    </div>
                    <div>
                        <h4 class="card-title text-dark mb-1 fw-bold">{{ $paketKelas->nama }}</h4>
                        <div class="text-muted small">
                            <span class="badge bg-label-info font-monospace">{{ $paketKelas->tipe }}</span> &bull;
                            Jadwal: <span class="badge bg-label-warning">Sesi {{ $paketKelas->sesi }} ({{ $paketKelas->jam_belajar ?? 'Rutin' }})</span> &bull;
                            Pengampu: <strong>{{ $paketKelas->guru?->nama_gelar ?? $paketKelas->guru?->nama ?? 'Belum Ditentukan' }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Daftar Santri dalam Paket Kelas -->
<div class="card shadow-sm">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h5 class="mb-0 fw-bold text-dark">
                Daftar Santri / Generus ({{ $anggotaList->count() }} Anak)
            </h5>
            <small class="text-muted">Pilih santri untuk memantau target dan mencentang materi yang telah dikuasai</small>
        </div>
        <form method="GET" action="{{ route('guru.progres.kelas', $paketKelas->id) }}" class="d-flex w-100 w-sm-auto">
            <input type="text" name="cari" class="form-control form-control-sm me-2" placeholder="Cari nama santri/NISN..." value="{{ request('cari') }}">
            <button type="submit" class="btn btn-sm btn-primary text-nowrap">
                <i class="bx bx-search me-1"></i> Cari
            </button>
            @if(request('cari'))
                <a href="{{ route('guru.progres.kelas', $paketKelas->id) }}" class="btn btn-sm btn-outline-secondary ms-1">Reset</a>
            @endif
        </form>
    </div>

    <!-- Tampilan Desktop (Tabel) -->
    <div class="table-responsive text-nowrap d-none d-md-block">
        <table class="table table-hover align-middle">
            <thead>
                <tr class="table-light">
                    <th style="width: 50px;">No</th>
                    <th>Nama Santri</th>
                    <th>Jenjang / Tingkat Kelas</th>
                    <th style="min-width: 220px;">Target Materi</th>
                    <th>Simakan Terakhir</th>
                    <th class="text-center" style="width: 260px;">Aksi</th>
                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                @forelse($anggotaList as $index => $santri)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-sm me-2">
                                <span class="avatar-initial rounded-circle {{ $santri->jenis_kelamin == 'L' ? 'bg-label-info' : 'bg-label-danger' }} fw-bold">
                                    {{ strtoupper(substr($santri->nama_lengkap, 0, 1)) }}
                                </span>
                            </div>
                            <div>
                                <strong class="text-dark d-block">{{ $santri->nama_lengkap }}</strong>
                                <small class="text-muted">
                                    @if($santri->nama_panggilan)
                                        Panggilan: {{ $santri->nama_panggilan }} &bull;
                                    @endif
                                    NISN: {{ $santri->nisn ?? '-' }}
                                </small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-label-primary px-2 py-1">
                            <i class="bx bx-layer me-1"></i>{{ $santri->tingkatKelas?->nama ?? 'Belum Ditentukan' }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <small class="fw-semibold text-dark">
                                {{ $santri->lulus_materi }} / {{ $santri->total_materi }} Materi Lulus
                            </small>
                            <span class="badge {{ $santri->persen_materi >= 100 ? 'bg-label-success' : ($santri->persen_materi >= 50 ? 'bg-label-primary' : 'bg-label-warning') }} p-1" style="font-size: 0.72rem;">
                                {{ $santri->persen_materi }}%
                            </span>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar {{ $santri->persen_materi >= 100 ? 'bg-success' : ($santri->persen_materi >= 50 ? 'bg-primary' : 'bg-warning') }}"
                                 role="progressbar"
                                 style="width: {{ $santri->persen_materi }}%;"
                                 aria-valuenow="{{ $santri->persen_materi }}"
                                 aria-valuemin="0"
                                 aria-valuemax="100">
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-label-info" style="font-size: 0.72rem;">
                            <i class="bx bx-book-reader me-1"></i>{{ $santri->posisi_bacaan_aktif }}
                        </span>
                    </td>
                    <td class="text-center">
                        <div class="d-inline-flex gap-1 align-items-center">
                            <a href="{{ route('guru.progres.show', $santri->id) }}?from_paket={{ $paketKelas->id }}"
                               class="btn btn-sm btn-primary px-3 shadow-sm d-inline-flex align-items-center"
                               title="Buka Lembar Ceklis Materi">
                                <i class="bx bx-check-double me-1"></i> Ceklis Materi
                            </a>
                            <button type="button"
                                    class="btn btn-sm btn-outline-warning px-2 d-inline-flex align-items-center btn-ubah-tingkat"
                                    data-id="{{ $santri->id }}"
                                    data-nama="{{ $santri->nama_lengkap }}"
                                    data-tingkat-id="{{ $santri->tingkat_kelas_id }}"
                                    data-tingkat-nama="{{ $santri->tingkatKelas?->nama ?? 'Belum Ditentukan' }}"
                                    title="Ubah Tingkat Kelas Anak">
                                <i class="bx bx-edit-alt me-1"></i> Ubah Tingkat
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="bx bx-user-x fs-1 text-muted d-block mb-2"></i>
                        <h6 class="mb-1">Tidak Ada Santri Ditemukan</h6>
                        <p class="small mb-0">Belum ada santri yang ditambahkan ke Paket Kelas ini atau filter pencarian tidak cocok.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Tampilan Mobile (Kartu Ramah Ponsel) -->
    <div class="d-block d-md-none p-3 pt-1">
        @forelse($anggotaList as $index => $santri)
            <div class="card border shadow-sm mb-3">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-sm me-2">
                                <span class="avatar-initial rounded-circle {{ $santri->jenis_kelamin == 'L' ? 'bg-label-info' : 'bg-label-danger' }} fw-bold">
                                    {{ strtoupper(substr($santri->nama_lengkap, 0, 1)) }}
                                </span>
                            </div>
                            <div>
                                <strong class="text-dark d-block">{{ $santri->nama_lengkap }}</strong>
                                <small class="text-muted">NISN: {{ $santri->nisn ?? '-' }}</small>
                            </div>
                        </div>
                        <span class="badge bg-label-primary">{{ $santri->tingkatKelas?->nama ?? '-' }}</span>
                    </div>

                    <!-- Progress Capaian Materi -->
                    <div class="p-2 rounded bg-lighter mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1 small">
                            <span class="text-muted">Target Materi:</span>
                            <strong>{{ $santri->lulus_materi }}/{{ $santri->total_materi }} Materi ({{ $santri->persen_materi }}%)</strong>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar {{ $santri->persen_materi >= 100 ? 'bg-success' : ($santri->persen_materi >= 50 ? 'bg-primary' : 'bg-warning') }}"
                                 role="progressbar"
                                 style="width: {{ $santri->persen_materi }}%;">
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('guru.progres.show', $santri->id) }}?from_paket={{ $paketKelas->id }}" class="btn btn-primary flex-grow-1 py-2 d-flex align-items-center justify-content-center fw-semibold shadow-xs">
                            <i class="bx bx-check-double me-1 fs-5"></i>
                            Ceklis Materi
                        </a>
                        <button type="button"
                                class="btn btn-outline-warning py-2 px-3 d-flex align-items-center justify-content-center fw-semibold btn-ubah-tingkat"
                                data-id="{{ $santri->id }}"
                                data-nama="{{ $santri->nama_lengkap }}"
                                data-tingkat-id="{{ $santri->tingkat_kelas_id }}"
                                data-tingkat-nama="{{ $santri->tingkatKelas?->nama ?? 'Belum Ditentukan' }}"
                                title="Ubah Target Kelas Anak">
                            <i class="bx bx-edit-alt me-1"></i> Ubah Target
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-5 text-muted">
                <i class="bx bx-user-x fs-1 text-muted d-block mb-2"></i>
                <h6 class="mb-1">Belum Ada Santri</h6>
                <p class="small mb-0">Belum ada anggota santri dalam kelas ini.</p>
            </div>
        @endforelse
    </div>
</div>

<!-- Modal Ubah Target Kelas Generus -->
<div class="modal fade" id="modalUbahTingkat" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="formUbahTingkat" method="POST" action="">
                @csrf
                @method('PATCH')
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="bx bx-layer me-2 text-warning"></i>Ubah Target Kelas
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3 p-3 rounded bg-light border">
                        <div class="text-muted small">Nama Santri:</div>
                        <div class="fw-bold text-dark fs-6" id="modalSantriNama">-</div>
                        <div class="text-muted small mt-2">
                            Tingkat Kelas Saat Ini: <span class="badge bg-label-primary fs-7" id="modalTingkatSaatIni">-</span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="selectTingkatKelas" class="form-label fw-semibold">
                            Pilih Tingkat Kelas Baru <span class="text-danger">*</span>
                        </label>
                        <select name="tingkat_kelas_id" id="selectTingkatKelas" class="form-select" required>
                            <option value="">-- Pilih Tingkat Kelas --</option>
                            @foreach($allTingkatKelas->groupBy('kategori') as $kategori => $daftarTingkat)
                                <optgroup label="{{ str_replace('_', ' ', $kategori) }}">
                                    @foreach($daftarTingkat as $tk)
                                        <option value="{{ $tk->id }}">{{ $tk->nama }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        <div class="form-text small mt-2 text-muted">
                            <i class="bx bx-info-circle me-1 text-primary"></i>
                            Target silabus materi capaian santri akan otomatis menyesuaikan dengan tingkat kelas yang dipilih.
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('page-js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const select = document.getElementById('quickSantriSelect');
        const btn = document.getElementById('btnBukaProgres');

        function redirectToSantri() {
            const santriId = select.value;
            if (santriId) {
                window.location.href = `{{ url('/guru/progres') }}/${santriId}?from_paket={{ $paketKelas->id }}`;
            } else {
                alert('Silakan pilih salah satu santri terlebih dahulu.');
            }
        }

        if (btn) {
            btn.addEventListener('click', redirectToSantri);
        }

        if (select) {
            select.addEventListener('change', function () {
                if (this.value) {
                    redirectToSantri();
                }
            });
        }

        // Modal Ubah Tingkat Kelas
        const modalEl = document.getElementById('modalUbahTingkat');
        const modal = modalEl ? new bootstrap.Modal(modalEl) : null;
        const form = document.getElementById('formUbahTingkat');
        const modalSantriNama = document.getElementById('modalSantriNama');
        const modalTingkatSaatIni = document.getElementById('modalTingkatSaatIni');
        const selectTingkatKelas = document.getElementById('selectTingkatKelas');

        document.querySelectorAll('.btn-ubah-tingkat').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const generusId = this.dataset.id;
                const nama = this.dataset.nama;
                const tingkatId = this.dataset.tingkatId;
                const tingkatNama = this.dataset.tingkatNama;

                if (modalSantriNama) modalSantriNama.textContent = nama;
                if (modalTingkatSaatIni) modalTingkatSaatIni.textContent = tingkatNama;
                if (selectTingkatKelas) selectTingkatKelas.value = tingkatId;

                if (form) {
                    form.action = `{{ url('/guru/progres/generus') }}/${generusId}/tingkat-kelas?paket_kelas_id={{ $paketKelas->id }}`;
                }

                if (modal) modal.show();
            });
        });
    });
</script>
@endpush


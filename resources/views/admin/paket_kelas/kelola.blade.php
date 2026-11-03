@extends('layouts.app')

@section('title', 'Kelola ' . $paketKelas->nama)

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.paket-kelas.index') }}" class="btn btn-sm btn-secondary">
        <i class="bx bx-arrow-back me-1"></i> Kembali
    </a>
</div>

<!-- Header Info Paket Kelas & Assign Guru Pengajar -->
<div class="card mb-4">
    <div class="card-body">
        <div class="row align-items-center g-3">
            <div class="col-lg-6">
                <div class="d-flex align-items-center flex-wrap gap-2 mb-2">
                    <span class="badge bg-label-primary fs-6">{{ $paketKelas->tipe }}</span>
                    <span class="badge {{ $paketKelas->sesi == 'Malam' ? 'bg-label-dark' : ($paketKelas->sesi == 'Sore' ? 'bg-label-warning' : 'bg-label-info') }} fs-6">
                        <i class="bx {{ $paketKelas->sesi == 'Malam' ? 'bx-moon' : 'bx-sun' }} me-1"></i>Sesi {{ $paketKelas->sesi ?? 'Sore' }}
                    </span>
                    <span class="badge bg-label-info fs-6">{{ $paketKelas->tahun_ajaran }} (Semester {{ $paketKelas->semester }})</span>
                    <button type="button" class="btn btn-xs btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalEditPaket">
                        <i class="bx bx-edit-alt me-1"></i> Ubah Sesi / Info
                    </button>
                </div>
                <h4 class="text-primary fw-bold mb-1">{{ $paketKelas->nama }}</h4>
                <p class="text-muted mb-0">
                    <i class="bx bx-group text-primary me-1"></i> Total Anggota: <strong class="text-dark">{{ $anggotaList->count() }} Generus</strong>
                    <span class="mx-2">|</span>
                    <i class="bx bx-user-voice text-primary me-1"></i> Pengajar:
                    <strong class="text-dark">{{ $paketKelas->guru ? ($paketKelas->guru->nama_gelar ?? $paketKelas->guru->nama) : 'Belum Ditentukan' }}</strong>
                </p>
            </div>

            <!-- Form Assign Guru Pengajar -->
            <div class="col-lg-6">
                <div class="p-3 bg-light rounded border">
                    <form action="{{ route('admin.paket-kelas.assign-guru', $paketKelas->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <label class="form-label fw-bold mb-1 text-dark">
                            <i class="bx bx-user-check text-primary me-1"></i> Tugaskan / Ubah Guru Pengajar
                        </label>
                        <div class="input-group">
                            <select name="guru_id" class="form-select" required>
                                <option value="">-- Pilih Guru / Ustadz --</option>
                                @foreach($guruList as $guru)
                                    <option value="{{ $guru->id }}" {{ $paketKelas->guru_id == $guru->id ? 'selected' : '' }}>
                                        {{ $guru->nama_gelar ?? $guru->nama }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-save me-1"></i> Simpan Pengajar
                            </button>
                        </div>
                        <small class="text-muted d-block mt-1">
                            Guru ini yang berhak menginput dan merekap presensi harian Paket Kelas ini.
                        </small>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Nav Tabs Kelola Generus -->
<div class="nav-align-top mb-4">
    <ul class="nav nav-tabs nav-fill" role="tablist">
        <li class="nav-item">
            <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#tab-anggota-saat-ini">
                <i class="tf-icons bx bx-user-check me-1"></i>
                Anggota Kelas Saat Ini
                <span class="badge rounded-pill bg-label-primary ms-1">{{ $anggotaList->count() }}</span>
            </button>
        </li>
        <li class="nav-item">
            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#tab-tambah-generus">
                <i class="tf-icons bx bx-user-plus me-1"></i>
                Tambah Generus ke Kelas Ini
                <span class="badge rounded-pill bg-label-success ms-1">+{{ ($generusBelumMasuk ?? $santriBelumMasuk)->count() }} Tersedia</span>
            </button>
        </li>
    </ul>

    <div class="tab-content pt-3">
        <!-- TAB 1: ANGGOTA SAAT INI -->
        <div class="tab-pane fade show active" id="tab-anggota-saat-ini" role="tabpanel">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="mb-0">Daftar Generus Anggota {{ $paketKelas->nama }}</h5>
                    <small class="text-muted">Generus di bawah ini masuk dalam daftar absensi presensi paket kelas ini.</small>
                </div>
                @if($anggotaList->isNotEmpty())
                    <span class="badge bg-label-success fs-6">{{ $anggotaList->count() }} Generus Terdaftar</span>
                @endif
            </div>

            @if($anggotaList->isEmpty())
                <div class="text-center py-5">
                    <i class="bx bx-group fs-1 text-muted mb-2 d-block"></i>
                    <h5 class="text-muted mb-1">Belum Ada Generus di Paket Kelas Ini</h5>
                    <p class="text-muted small mb-3">Silakan beralih ke tab <strong>"Tambah Generus ke Kelas Ini"</strong> untuk memasukkan generus.</p>
                    <button type="button" class="btn btn-primary btn-sm" onclick="document.querySelector('[data-bs-target=\'#tab-tambah-generus\']').click()">
                        <i class="bx bx-user-plus me-1"></i> Buka Pilihan Generus
                    </button>
                </div>
            @else
                <div class="table-responsive text-nowrap">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 5%">No</th>
                                <th>NISN</th>
                                <th>Nama Lengkap Generus</th>
                                <th>L/P</th>
                                <th>Jenjang Materi Aktif</th>
                                <th style="width: 15%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($anggotaList as $index => $santri)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <span class="badge bg-label-secondary font-monospace">{{ $santri->nisn ?? '-' }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm me-2">
                                            <span class="avatar-initial rounded-circle {{ $santri->jenis_kelamin == 'L' ? 'bg-label-info' : 'bg-label-danger' }}">
                                                {{ strtoupper(substr($santri->nama_lengkap, 0, 1)) }}
                                            </span>
                                        </div>
                                        <strong class="text-dark">{{ $santri->nama_lengkap }}</strong>
                                    </div>
                                </td>
                                <td>
                                    @if($santri->jenis_kelamin == 'L')
                                        <span class="badge bg-label-info"><i class="bx bx-male me-1"></i>L</span>
                                    @else
                                        <span class="badge bg-label-danger"><i class="bx bx-female me-1"></i>P</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-label-primary">{{ $santri->tingkatKelas?->nama ?? '-' }}</span>
                                </td>
                                <td class="text-center">
                                    <form action="{{ route('admin.paket-kelas.keluarkan-generus', [$paketKelas->id, $santri->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin mengeluarkan {{ $santri->nama_lengkap }} dari {{ $paketKelas->nama }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Keluarkan dari Paket Kelas">
                                            <i class="bx bx-user-minus me-1"></i> Keluarkan
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <!-- TAB 2: TAMBAH GENERUS BARU KE KELAS -->
        <div class="tab-pane fade" id="tab-tambah-generus" role="tabpanel">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                <div>
                    <h5 class="mb-0">Pilih Generus untuk Ditambahkan</h5>
                    <small class="text-muted">Centang satu atau lebih generus yang belum masuk ke dalam paket kelas ini.</small>
                </div>
            </div>

            @php $belumMasuk = $generusBelumMasuk ?? $santriBelumMasuk; @endphp
            @if($belumMasuk->isEmpty())
                <div class="alert alert-info d-flex align-items-center" role="alert">
                    <i class="bx bx-info-circle fs-4 me-2"></i>
                    <div>
                        Semua generus aktif saat ini sudah terdaftar sebagai anggota di Paket Kelas <strong>{{ $paketKelas->nama }}</strong>.
                    </div>
                </div>
            @else
                <!-- Filter & Pencarian Cepat di Tab Tambah -->
                <div class="row g-2 mb-3 bg-light p-3 rounded border">
                    <div class="col-md-5">
                        <input type="text" id="searchCandidate" class="form-control" placeholder="Cari nama generus atau NISN...">
                    </div>
                    <div class="col-md-4">
                        <select id="filterTingkat" class="form-select">
                            <option value="">-- Semua Jenjang Materi --</option>
                            @foreach($tingkatKelasList as $kelas)
                                <option value="{{ strtolower($kelas->nama) }}">{{ $kelas->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 d-flex gap-1">
                        <button type="button" class="btn btn-outline-primary w-100" id="btnSelectAll">
                            <i class="bx bx-check-square me-1"></i> Centang Semua
                        </button>
                        <button type="button" class="btn btn-outline-secondary" id="btnUnselectAll" title="Batal Centang">
                            <i class="bx bx-x"></i>
                        </button>
                    </div>
                </div>

                <form action="{{ route('admin.paket-kelas.tambah-generus', $paketKelas->id) }}" method="POST">
                    @csrf
                    <div class="table-responsive text-nowrap border rounded mb-3" style="max-height: 450px; overflow-y: auto;">
                        <table class="table table-hover align-middle mb-0" id="tableCandidate">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th style="width: 5%">Pilih</th>
                                    <th>Nama Generus</th>
                                    <th>NISN</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Jenjang Materi Saat Ini</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($belumMasuk as $santri)
                                <tr class="candidate-row" data-name="{{ strtolower($santri->nama_lengkap) }} {{ strtolower($santri->nisn ?? '') }}" data-jenjang="{{ strtolower($santri->tingkatKelas?->nama ?? '') }}">
                                    <td>
                                        <input class="form-check-input candidate-checkbox" type="checkbox" name="generus_ids[]" value="{{ $santri->id }}" id="s_{{ $santri->id }}">
                                    </td>
                                    <td>
                                        <label for="s_{{ $santri->id }}" class="fw-bold cursor-pointer text-dark d-block">
                                            {{ $santri->nama_lengkap }}
                                        </label>
                                    </td>
                                    <td>
                                        <span class="badge bg-label-secondary font-monospace">{{ $santri->nisn ?? '-' }}</span>
                                    </td>
                                    <td>
                                        @if($santri->jenis_kelamin == 'L')
                                            <span class="badge bg-label-info">Laki-laki</span>
                                        @else
                                            <span class="badge bg-label-danger">Perempuan</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-label-primary">{{ $santri->tingkatKelas?->nama ?? '-' }}</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted small" id="selectedCountText">0 generus dipilih</span>
                        <button type="submit" class="btn btn-success">
                            <i class="bx bx-user-plus me-1"></i> Tambahkan Generus Terpilih ke Kelas
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>
</div>
<!-- Modal Ubah Info & Sesi Paket Kelas -->
<div class="modal fade" id="modalEditPaket" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('admin.paket-kelas.update', $paketKelas->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header border-bottom">
                    <h5 class="modal-title"><i class="bx bx-edit me-1"></i> Ubah Informasi & Jadwal Sesi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Paket Kelas</label>
                        <input type="text" name="nama" class="form-control" value="{{ $paketKelas->nama }}" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Tipe Paket</label>
                            <select name="tipe" class="form-select" required>
                                <option value="PAUD" {{ $paketKelas->tipe == 'PAUD' ? 'selected' : '' }}>PAUD</option>
                                <option value="PAKET_A" {{ $paketKelas->tipe == 'PAKET_A' ? 'selected' : '' }}>Paket A (SD 1 - 3)</option>
                                <option value="PAKET_B" {{ $paketKelas->tipe == 'PAKET_B' ? 'selected' : '' }}>Paket B (SD 4 - 6)</option>
                                <option value="PRA_REMAJA" {{ $paketKelas->tipe == 'PRA_REMAJA' ? 'selected' : '' }}>Pra-Remaja (SMP)</option>
                                <option value="REMAJA" {{ $paketKelas->tipe == 'REMAJA' ? 'selected' : '' }}>Remaja (SMA)</option>
                                <option value="MUDA_MUDI" {{ $paketKelas->tipe == 'MUDA_MUDI' ? 'selected' : '' }}>Muda-Mudi</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Jadwal Sesi Ngaji</label>
                            <select name="sesi" class="form-select" required>
                                <option value="Sore" {{ $paketKelas->sesi == 'Sore' ? 'selected' : '' }}>Sore (16.30 - 17.30)</option>
                                <option value="Malam" {{ $paketKelas->sesi == 'Malam' ? 'selected' : '' }}>Malam (Ba'da Maghrib/Isya)</option>
                                <option value="Pagi" {{ $paketKelas->sesi == 'Pagi' ? 'selected' : '' }}>Pagi (Subuh / Pagi)</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Tahun Ajaran</label>
                            <input type="text" name="tahun_ajaran" class="form-control" value="{{ $paketKelas->tahun_ajaran }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Semester</label>
                            <select name="semester" class="form-select" required>
                                <option value="GANJIL" {{ $paketKelas->semester == 'GANJIL' ? 'selected' : '' }}>Ganjil</option>
                                <option value="GENAP" {{ $paketKelas->semester == 'GENAP' ? 'selected' : '' }}>Genap</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="bx bx-save me-1"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('page-js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchCandidate');
    const filterTingkat = document.getElementById('filterTingkat');
    const rows = document.querySelectorAll('.candidate-row');
    const selectAllBtn = document.getElementById('btnSelectAll');
    const unselectAllBtn = document.getElementById('btnUnselectAll');
    const checkboxes = document.querySelectorAll('.candidate-checkbox');
    const countText = document.getElementById('selectedCountText');

    function updateCount() {
        if (!countText) return;
        const checked = document.querySelectorAll('.candidate-checkbox:checked').length;
        countText.textContent = checked + ' generus dipilih';
    }

    function filterRows() {
        const query = searchInput ? searchInput.value.toLowerCase().trim() : '';
        const tingkat = filterTingkat ? filterTingkat.value.toLowerCase().trim() : '';

        rows.forEach(row => {
            const name = row.getAttribute('data-name') || '';
            const jenjang = row.getAttribute('data-jenjang') || '';

            const matchQuery = !query || name.includes(query);
            const matchTingkat = !tingkat || jenjang.includes(tingkat);

            if (matchQuery && matchTingkat) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    if (searchInput) searchInput.addEventListener('input', filterRows);
    if (filterTingkat) filterTingkat.addEventListener('change', filterRows);

    if (selectAllBtn) {
        selectAllBtn.addEventListener('click', function () {
            rows.forEach(row => {
                if (row.style.display !== 'none') {
                    const cb = row.querySelector('.candidate-checkbox');
                    if (cb) cb.checked = true;
                }
            });
            updateCount();
        });
    }

    if (unselectAllBtn) {
        unselectAllBtn.addEventListener('click', function () {
            checkboxes.forEach(cb => cb.checked = false);
            updateCount();
        });
    }

    checkboxes.forEach(cb => {
        cb.addEventListener('change', updateCount);
    });
});
</script>
@endpush

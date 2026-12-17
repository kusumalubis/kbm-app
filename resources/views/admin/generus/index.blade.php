@extends('layouts.app')

@section('title', 'Manajemen Daftar Generus')
@section('hide_global_alert', true)

@section('content')
@php
    $list = $generusList ?? $santriList;
    $total = $totalGenerus ?? $totalSantri ?? 0;
@endphp

<!-- Notifikasi Alert -->
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
    <i class="bx bx-check-circle fs-4 me-2"></i>
    <div class="flex-grow-1">{{ session('success') }}</div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
    <i class="bx bx-error-circle fs-4 me-2"></i>
    <div class="flex-grow-1">{{ session('error') }}</div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if(session('import_errors') && count(session('import_errors')) > 0)
<div class="alert alert-warning alert-dismissible fade show" role="alert">
    <div class="d-flex align-items-center mb-1">
        <i class="bx bx-info-circle fs-4 me-2"></i>
        <strong class="me-auto">Catatan Baris Import yang Dilewati ({{ count(session('import_errors')) }}):</strong>
    </div>
    <ul class="mb-0 small ps-4">
        @foreach(session('import_errors') as $err)
            <li>{{ $err }}</li>
        @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<!-- Header Statistik -->
<div class="row mb-4 g-2">
    <div class="col-6 col-lg-3">
        <div class="card card-border-shadow-primary h-100">
            <div class="card-body p-3">
                <div class="d-flex align-items-center mb-1">
                    <div class="avatar avatar-sm me-2">
                        <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-group"></i></span>
                    </div>
                    <h4 class="mb-0">{{ $total }}</h4>
                </div>
                <p class="mb-0 text-muted small">Total Generus</p>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card card-border-shadow-info h-100">
            <div class="card-body p-3">
                <div class="d-flex align-items-center mb-1">
                    <div class="avatar avatar-sm me-2">
                        <span class="avatar-initial rounded bg-label-info"><i class="bx bx-male"></i></span>
                    </div>
                    <h4 class="mb-0">{{ $totalPutra }}</h4>
                </div>
                <p class="mb-0 text-muted small">Generus Putra (L)</p>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card card-border-shadow-danger h-100">
            <div class="card-body p-3">
                <div class="d-flex align-items-center mb-1">
                    <div class="avatar avatar-sm me-2">
                        <span class="avatar-initial rounded bg-label-danger"><i class="bx bx-female"></i></span>
                    </div>
                    <h4 class="mb-0">{{ $totalPutri }}</h4>
                </div>
                <p class="mb-0 text-muted small">Generus Putri (P)</p>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card card-border-shadow-success h-100">
            <div class="card-body p-3">
                <div class="d-flex align-items-center mb-1">
                    <div class="avatar avatar-sm me-2">
                        <span class="avatar-initial rounded bg-label-success"><i class="bx bx-check-circle"></i></span>
                    </div>
                    <h4 class="mb-0">{{ $totalAktif }}</h4>
                </div>
                <p class="mb-0 text-muted small">Status Aktif</p>
            </div>
        </div>
    </div>
</div>

<!-- Card Filter & Pencarian -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.generus.index') }}" class="row g-3">
            <div class="col-md-3">
                <label class="form-label fw-bold">Cari Nama / NISN</label>
                <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="bx bx-search"></i></span>
                    <input type="text" name="cari" value="{{ request('cari') }}" class="form-control" placeholder="Ketik nama atau NISN...">
                </div>
            </div>

            <div class="col-md-3">
                <label class="form-label fw-bold">Jenjang Tingkat Kelas</label>
                <select name="tingkat_kelas_id" class="form-select">
                    <option value="">Semua</option>
                    @foreach($tingkatKelasList as $kelas)
                        <option value="{{ $kelas->id }}" {{ request('tingkat_kelas_id') == $kelas->id ? 'selected' : '' }}>
                            {{ $kelas->nama }} ({{ $kelas->kategori }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label fw-bold">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-select">
                    <option value="">Semua</option>
                    <option value="L" {{ request('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki (L)</option>
                    <option value="P" {{ request('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan (P)</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label fw-bold">Status</label>
                <select name="is_active" class="form-select">
                    <option value="">Semua</option>
                    <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Non-Aktif</option>
                </select>
            </div>

            <div class="col-md-2 d-flex align-items-end gap-1">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bx bx-filter-alt me-1"></i> Filter
                </button>
                @if(request()->hasAny(['cari', 'tingkat_kelas_id', 'jenis_kelamin', 'is_active']))
                    <a href="{{ route('admin.generus.index') }}" class="btn btn-outline-secondary" title="Reset Filter">
                        <i class="bx bx-reset"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Card Data Generus -->
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom">
        <div>
            <h5 class="card-title mb-0">Daftar Data Generus</h5>
            <small class="text-muted">Kelola data generus, penempatan tingkat materi, dan tautan wali generus</small>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.generus.template') }}" class="btn btn-outline-secondary btn-sm d-flex align-items-center">
                <i class="bx bx-download me-1"></i> Template Excel
            </a>
            <button type="button" class="btn btn-outline-success btn-sm d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#modalImportGenerus">
                <i class="bx bx-file me-1"></i> Import Excel / CSV
            </button>
            <a href="{{ route('admin.generus.create') }}" class="btn btn-primary btn-sm d-flex align-items-center">
                <i class="bx bx-user-plus me-1"></i> Tambah Generus
            </a>
        </div>
    </div>

    <!-- Tampilan Desktop (Tabel) -->
    <div class="table-responsive text-nowrap d-none d-md-block">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 5%">No</th>
                    <th>NISN</th>
                    <th>Nama Lengkap</th>
                    <th>L/P</th>
                    <th>Jenjang Materi</th>
                    <th>Wali Generus</th>
                    <th>Status</th>
                    <th style="width: 15%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($list as $index => $item)
                <tr>
                    <td>{{ $list->firstItem() + $index }}</td>
                    <td>
                        <span class="badge bg-label-secondary font-monospace">{{ $item->nisn ?? '-' }}</span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-sm me-2">
                                <span class="avatar-initial rounded-circle {{ $item->jenis_kelamin == 'L' ? 'bg-label-info' : 'bg-label-danger' }}">
                                    {{ strtoupper(substr($item->nama_lengkap, 0, 1)) }}
                                </span>
                            </div>
                            <div>
                                <a href="{{ route('admin.generus.show', $item->id) }}" class="fw-bold text-dark text-decoration-none">
                                    {{ $item->nama_lengkap }}
                                </a>
                            </div>
                        </div>
                    </td>
                    <td>
                        @if($item->jenis_kelamin == 'L')
                            <span class="badge bg-label-info"><i class="bx bx-male me-1"></i>L</span>
                        @else
                            <span class="badge bg-label-danger"><i class="bx bx-female me-1"></i>P</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-label-primary">{{ $item->tingkatKelas?->nama ?? 'Belum Ditentukan' }}</span>
                    </td>
                    <td>
                        @if($item->orangTua)
                            <span class="text-dark">{{ $item->orangTua->nama_gelar ?? $item->orangTua->nama }}</span>
                        @else
                            <span class="text-muted fst-italic">Belum Ditautkan</span>
                        @endif
                    </td>
                    <td>
                        @if($item->is_active)
                            <span class="badge bg-label-success">Aktif</span>
                        @else
                            <span class="badge bg-label-secondary">Non-Aktif</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="d-inline-flex gap-1">
                            <a href="{{ route('admin.generus.show', $item->id) }}" class="btn btn-sm btn-action-icon btn-outline-info" title="Detail Generus">
                                <i class="bx bx-show fs-5"></i>
                            </a>
                            <a href="{{ route('admin.generus.edit', $item->id) }}" class="btn btn-sm btn-action-icon btn-outline-warning" title="Edit Data">
                                <i class="bx bx-edit-alt fs-5"></i>
                            </a>
                            <form action="{{ route('admin.generus.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus generus {{ $item->nama_lengkap }}? Seluruh riwayat presensi dan progres generus ini juga akan dihapus.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-action-icon btn-outline-danger" title="Hapus">
                                    <i class="bx bx-trash-alt fs-5"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-5 text-muted">
                        <i class="bx bx-user-x fs-1 mb-2 d-block text-secondary"></i>
                        Tidak ada data generus yang sesuai kriteria pencarian.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Tampilan Mobile (Kartu Generus) -->
    <div class="d-block d-md-none p-3 pt-2">
        @forelse($list as $index => $item)
            <div class="mobile-item-card shadow-sm mb-3">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-sm me-2">
                            <span class="avatar-initial rounded-circle {{ $item->jenis_kelamin == 'L' ? 'bg-label-info' : 'bg-label-danger' }}">
                                {{ strtoupper(substr($item->nama_lengkap, 0, 1)) }}
                            </span>
                        </div>
                        <div>
                            <a href="{{ route('admin.generus.show', $item->id) }}" class="fw-bold text-dark d-block">
                                {{ $item->nama_lengkap }}
                            </a>
                            <small class="text-muted">NISN: {{ $item->nisn ?? '-' }}</small>
                        </div>
                    </div>
                    @if($item->is_active)
                        <span class="badge bg-label-success">Aktif</span>
                    @else
                        <span class="badge bg-label-secondary">Non-Aktif</span>
                    @endif
                </div>

                <div class="p-2 bg-lighter rounded small mb-2">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Jenjang:</span>
                        <span class="badge bg-label-primary">{{ $item->tingkatKelas?->nama ?? '-' }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Wali Generus:</span>
                        <span class="text-dark fw-semibold">{{ $item->orangTua?->nama_gelar ?? $item->orangTua?->nama ?? 'Belum Ditautkan' }}</span>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('admin.generus.show', $item->id) }}" class="btn btn-outline-info btn-sm flex-fill py-2 text-center">
                        <i class="bx bx-show me-1"></i> Detail
                    </a>
                    <a href="{{ route('admin.generus.edit', $item->id) }}" class="btn btn-outline-warning btn-sm flex-fill py-2 text-center">
                        <i class="bx bx-edit-alt me-1"></i> Edit
                    </a>
                    <form action="{{ route('admin.generus.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus generus {{ $item->nama_lengkap }}?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm px-3 py-2" title="Hapus">
                            <i class="bx bx-trash-alt"></i>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="text-center py-4 text-muted">
                <i class="bx bx-user-x fs-2 mb-2 d-block"></i>
                Tidak ada data generus yang sesuai kriteria.
            </div>
        @endforelse
    </div>

    @if($list->hasPages())
    <div class="card-footer d-flex justify-content-between align-items-center py-3 border-top">
        <small class="text-muted">
            Menampilkan {{ $list->firstItem() }} sampai {{ $list->lastItem() }} dari {{ $list->total() }} generus
        </small>
        <div>
            {{ $list->links() }}
        </div>
    </div>
    @endif
</div>

<!-- ========================================================================= -->
<!-- MODAL: IMPORT DATA GENERUS DARI EXCEL / CSV -->
<!-- ========================================================================= -->
<div class="modal fade" id="modalImportGenerus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold text-success">
                    <i class="bx bx-file me-1"></i> Import Data Generus dari Excel / CSV
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body pb-0">
                <!-- Petunjuk Format Kolom Excel -->
                <div class="alert alert-info py-2 px-3 mb-3" role="alert">
                    <div class="d-flex align-items-center mb-1">
                        <i class="bx bx-info-circle fs-5 me-1"></i>
                        <strong>Format Tabel Excel Generus yang Didukung:</strong>
                    </div>
                    <p class="mb-1 small">
                        Pastikan susunan kolom pada berkas Excel/CSV mengikuti ketentuan berikut (baris pertama adalah nama kolom):
                    </p>
                    <div class="table-responsive text-nowrap my-2 border rounded bg-white">
                        <table class="table table-sm table-bordered mb-0 small text-center">
                            <thead class="table-light">
                                <tr class="text-muted" style="font-size: 0.72rem;">
                                    <th>Kolom A</th>
                                    <th>Kolom B</th>
                                    <th>Kolom C</th>
                                    <th>Kolom D</th>
                                    <th>Kolom E</th>
                                    <th>Kolom F</th>
                                    <th>Kolom G</th>
                                    <th>Kolom H</th>
                                </tr>
                                <tr class="fw-bold text-primary">
                                    <td>nisn</td>
                                    <td>nama_lengkap</td>
                                    <td>nama_panggilan</td>
                                    <td>jenis_kelamin</td>
                                    <td>tanggal_lahir</td>
                                    <td>email_wali</td>
                                    <td>tingkat_kelas</td>
                                    <td>paket_kelas</td>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="font-monospace">G001</td>
                                    <td class="text-start">Abdul Rahman</td>
                                    <td>Rahman</td>
                                    <td>L</td>
                                    <td>2006-11-05</td>
                                    <td class="text-start">yusuf@sarsel.id</td>
                                    <td>Muda-mudi</td>
                                    <td><em>(opsional)</em></td>
                                </tr>
                                <tr>
                                    <td class="font-monospace">G002</td>
                                    <td class="text-start">Adhitama Alfirdaus</td>
                                    <td>Tama</td>
                                    <td>P</td>
                                    <td>2016-09-15</td>
                                    <td class="text-start">ichsan@sarsel.id</td>
                                    <td>Kelas 4 Semester 1</td>
                                    <td><em>(opsional)</em></td>
                                </tr>
                                <tr>
                                    <td class="font-monospace">G004</td>
                                    <td class="text-start">Ahmad Nasrulloh</td>
                                    <td>Nasrul</td>
                                    <td>L</td>
                                    <td>2013-07-07</td>
                                    <td class="text-start">tarno@sarsel.id</td>
                                    <td>Pra Remaja (Tingkat SMP)</td>
                                    <td><em>(opsional)</em></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <ul class="mb-0 small ps-3">
                        <li><strong>nisn</strong>: Nomor Induk / Kode Generus (misal <code>G001</code>). Digunakan untuk mendeteksi data ganda/pembaruan.</li>
                        <li><strong>jenis_kelamin</strong>: Isi <code>L</code> (Laki-laki) atau <code>P</code> (Perempuan).</li>
                        <li><strong>email_wali</strong>: Email akun orang tua/wali. Jika akun wali belum terdaftar, sistem akan otomatis membuatkan akun baru dengan peran <code>wali</code> dan password default <code>12345</code>.</li>
                        <li><strong>tingkat_kelas</strong>: Contoh: <code>PAUD Semester 1</code>, <code>Kelas 1 Semester 1</code>, <code>Pra Remaja (Tingkat SMP)</code>, <code>Muda-mudi</code>.</li>
                        <li><strong>paket_kelas</strong> (Opsional): Nama kelas paket (misal: <code>Paket A1</code>). Biarkan kosong jika belum dialokasikan.</li>
                    </ul>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3 p-2 bg-light rounded border">
                    <span class="small text-muted">Unduh file contoh CSV yang siap diedit di Excel:</span>
                    <a href="{{ route('admin.generus.template') }}" class="btn btn-sm btn-outline-primary">
                        <i class="bx bx-download me-1"></i> Template Generus (.csv)
                    </a>
                </div>

                <!-- Nav Tabs Pilihan Metode Import -->
                <ul class="nav nav-tabs nav-fill mb-3" role="tablist">
                    <li class="nav-item">
                        <button type="button" class="nav-link active fw-semibold" role="tab" data-bs-toggle="tab" data-bs-target="#tab-upload-generus">
                            <i class="bx bx-upload me-1"></i> Metode 1: Upload File (.xlsx / .csv)
                        </button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="nav-link fw-semibold" role="tab" data-bs-toggle="tab" data-bs-target="#tab-paste-generus">
                            <i class="bx bx-copy me-1"></i> Metode 2: Tempel Teks dari Excel
                        </button>
                    </li>
                </ul>
            </div>

            <div class="tab-content pt-0 pb-3 px-3">
                <!-- TAB 1: UPLOAD FILE FISIK -->
                <div class="tab-pane fade show active" id="tab-upload-generus" role="tabpanel">
                    <form action="{{ route('admin.generus.import') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">Pilih Berkas Excel / CSV <span class="text-danger">*</span></label>
                            <input type="file" name="file_excel" class="form-control" accept=".xlsx,.xls,.csv" required>
                            <small class="text-muted d-block mt-1">Mendukung format <code>.xlsx</code>, <code>.xls</code>, atau <code>.csv</code> (Maks. 5 MB).</small>
                        </div>
                        <div class="d-flex justify-content-end gap-2 border-top pt-3">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success">
                                <i class="bx bx-upload me-1"></i> Proses Upload File
                            </button>
                        </div>
                    </form>
                </div>

                <!-- TAB 2: COPY PASTE LANGSUNG DARI EXCEL -->
                <div class="tab-pane fade" id="tab-paste-generus" role="tabpanel">
                    <form action="{{ route('admin.generus.import') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                Salin (Copy) Sel dari Tabel Excel & Tempel (Paste) di Sini <span class="text-danger">*</span>
                            </label>
                            <textarea name="raw_data" rows="7" class="form-control font-monospace small"
                                      placeholder="nisn	nama_lengkap	nama_panggilan	jenis_kelamin	tanggal_lahir	email_wali	tingkat_kelas	paket_kelas&#10;G001	Abdul Rahman	Rahman	L	2006-11-05	yusuf@sarsel.id	Muda-mudi&#10;G002	Adhitama Alfirdaus	Tama	P	2016-09-15	ichsan@sarsel.id	Kelas 4 Semester 1" required></textarea>
                            <small class="text-muted d-block mt-1">
                                <i class="bx bx-bulb text-warning me-1"></i>
                                <strong>Tips Praktis:</strong> Buka file di Excel, blok sel data dari kolom A s/d H, tekan <strong>Ctrl + C</strong>, lalu tempel (<strong>Ctrl + V</strong>) di kotak ini.
                            </small>
                        </div>
                        <div class="d-flex justify-content-end gap-2 border-top pt-3">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-check-double me-1"></i> Proses Data Teks
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


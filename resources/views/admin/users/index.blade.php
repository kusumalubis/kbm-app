@extends('layouts.app')

@section('title', 'Manajemen Pengguna & Hak Akses')
@section('hide_global_alert', true)

@section('content')
<div class="mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
        <h4 class="fw-bold mb-1 text-primary">
            <i class="bx bx-user-pin me-2"></i>Manajemen Pengguna & Hak Akses
        </h4>
        <p class="text-muted mb-0 small">
            Kelola data akun, alokasi peran pengguna (multi-role), serta import massal data dari Excel / CSV.
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.users.template') }}" class="btn btn-outline-secondary btn-sm d-flex align-items-center">
            <i class="bx bx-download me-1"></i> Template Excel
        </a>
        <button type="button" class="btn btn-outline-success btn-sm d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#modalImportExcel">
            <i class="bx bx-file me-1"></i> Import dari Excel
        </button>
        <button type="button" class="btn btn-primary btn-sm d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#modalTambahUser">
            <i class="bx bx-user-plus me-1"></i> Tambah User
        </button>
    </div>
</div>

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

@if($errors->any())
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <div class="d-flex align-items-center mb-1">
        <i class="bx bx-x-circle fs-4 me-2"></i>
        <strong class="me-auto">Terjadi kesalahan validasi:</strong>
    </div>
    <ul class="mb-0 small ps-4">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<!-- Statistik Ringkas Pengguna -->
<div class="row g-2 mb-4">
    <div class="col-6 col-md-4 col-lg">
        <div class="card h-100 shadow-sm border">
            <div class="card-body p-3">
                <div class="d-flex align-items-center">
                    <div class="avatar avatar-sm me-2 bg-label-primary rounded p-1">
                        <i class="bx bx-group fs-4"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block" style="font-size: 0.75rem;">Total Pengguna</small>
                        <h5 class="mb-0 fw-bold text-dark">{{ $totalUsers }}</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg">
        <div class="card h-100 shadow-sm border">
            <div class="card-body p-3">
                <div class="d-flex align-items-center">
                    <div class="avatar avatar-sm me-2 bg-label-info rounded p-1">
                        <i class="bx bx-chalkboard fs-4"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block" style="font-size: 0.75rem;">Guru / Ustadz</small>
                        <h5 class="mb-0 fw-bold text-info">{{ $totalGuru }}</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg">
        <div class="card h-100 shadow-sm border">
            <div class="card-body p-3">
                <div class="d-flex align-items-center">
                    <div class="avatar avatar-sm me-2 bg-label-success rounded p-1">
                        <i class="bx bx-home-heart fs-4"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block" style="font-size: 0.75rem;">Wali Generus</small>
                        <h5 class="mb-0 fw-bold text-success">{{ $totalWali }}</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg">
        <div class="card h-100 shadow-sm border">
            <div class="card-body p-3">
                <div class="d-flex align-items-center">
                    <div class="avatar avatar-sm me-2 bg-label-warning rounded p-1">
                        <i class="bx bx-briefcase fs-4"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block" style="font-size: 0.75rem;">Pengurus</small>
                        <h5 class="mb-0 fw-bold text-warning">{{ $totalPengurus }}</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4 col-lg">
        <div class="card h-100 shadow-sm border">
            <div class="card-body p-3">
                <div class="d-flex align-items-center">
                    <div class="avatar avatar-sm me-2 bg-label-dark rounded p-1">
                        <i class="bx bx-shield-quarter fs-4"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block" style="font-size: 0.75rem;">Administrator</small>
                        <h5 class="mb-0 fw-bold text-dark">{{ $totalAdmin }}</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter & Pencarian -->
<div class="card mb-4 shadow-sm border">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('admin.users.index') }}" class="row g-2 align-items-end">
            <div class="col-md-5 col-12">
                <label class="form-label small fw-semibold text-secondary mb-1">
                    <i class="bx bx-search me-1"></i>Pencarian Pengguna
                </label>
                <input type="text" name="cari" class="form-control form-control-sm"
                       placeholder="Cari nama lengkap, nama panggilan, atau email..."
                       value="{{ request('cari') }}">
            </div>
            <div class="col-md-3 col-6">
                <label class="form-label small fw-semibold text-secondary mb-1">
                    <i class="bx bx-badge-check me-1"></i>Filter Peran (Role)
                </label>
                <select name="role" class="form-select form-select-sm">
                    <option value="">Semua Peran</option>
                    @foreach($allRoles as $r)
                        <option value="{{ $r->name }}" {{ request('role') == $r->name ? 'selected' : '' }}>
                            {{ ucfirst($r->name) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 col-6">
                <label class="form-label small fw-semibold text-secondary mb-1">
                    <i class="bx bx-male-female me-1"></i>Jenis Kelamin
                </label>
                <select name="jenis_kelamin" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    <option value="L" {{ request('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki (L)</option>
                    <option value="P" {{ request('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan (P)</option>
                </select>
            </div>
            <div class="col-md-2 col-12 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">
                    <i class="bx bx-filter-alt me-1"></i> Filter
                </button>
                @if(request()->anyFilled(['cari', 'role', 'jenis_kelamin']))
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm" title="Reset Filter">
                    <i class="bx bx-reset"></i>
                </a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Daftar Pengguna -->
<div class="card shadow-sm border">
    <div class="card-header border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h5 class="card-title mb-0 fs-6 fw-bold text-dark">
            <i class="bx bx-list-ul me-1 text-primary"></i> Daftar Pengguna Terdaftar
        </h5>
        <span class="badge bg-label-primary">Total: {{ $userList->total() }} Pengguna</span>
    </div>

    <!-- Tampilan Desktop (Tabel) -->
    <div class="table-responsive text-nowrap d-none d-md-block">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 5%">No</th>
                    <th>Nama & Panggilan</th>
                    <th>Email Akun</th>
                    <th>L/P</th>
                    <th>Alokasi Peran (Roles)</th>
                    <th>Keterkaitan Data</th>
                    <th class="text-center" style="width: 12%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($userList as $index => $user)
                @php
                    $isCurrentUser = auth()->id() === $user->id;
                    $userRoles = $user->roles;
                @endphp
                <tr>
                    <td>{{ $userList->firstItem() + $index }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-sm me-2">
                                <span class="avatar-initial rounded-circle {{ $user->jenis_kelamin == 'P' ? 'bg-label-danger' : 'bg-label-primary' }}">
                                    {{ strtoupper(substr($user->nama, 0, 1)) }}
                                </span>
                            </div>
                            <div>
                                <strong class="text-dark d-block">
                                    {{ $user->nama }}
                                    @if($isCurrentUser)
                                        <span class="badge bg-label-info ms-1" style="font-size: 0.65rem;">Akun Anda</span>
                                    @endif
                                </strong>
                                @if($user->nama_panggilan)
                                    <small class="text-muted">Panggilan: <em>{{ $user->nama_panggilan }}</em></small>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="font-monospace text-secondary small">{{ $user->email }}</span>
                        @if($user->username)
                            <small class="text-muted d-block font-monospace">{{ $user->username }}</small>
                        @endif
                    </td>
                    <td>
                        @if($user->jenis_kelamin == 'P')
                            <span class="badge bg-label-danger" title="Perempuan">P</span>
                        @else
                            <span class="badge bg-label-primary" title="Laki-laki">L</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex flex-wrap gap-1">
                            @forelse($userRoles as $r)
                                @php
                                    $roleBadge = match($r->name) {
                                        'admin'    => 'bg-label-dark',
                                        'guru'     => 'bg-label-info',
                                        'wali'     => 'bg-label-success',
                                        'pengurus' => 'bg-label-warning',
                                        default    => 'bg-label-secondary',
                                    };
                                @endphp
                                <span class="badge {{ $roleBadge }} text-uppercase" style="font-size: 0.72rem;">
                                    {{ $r->name }}
                                </span>
                            @empty
                                <span class="badge bg-label-secondary small">Tanpa Peran</span>
                            @endforelse
                        </div>
                    </td>
                    <td>
                        <small class="text-muted d-block">
                            @if($user->anak_count > 0)
                                <span class="text-success"><i class="bx bx-check me-1"></i>Wali {{ $user->anak_count }} Generus</span><br>
                            @endif
                            @if($user->paket_kelas_diampu_count > 0)
                                <span class="text-info"><i class="bx bx-chalkboard me-1"></i>Guru {{ $user->paket_kelas_diampu_count }} Paket Kelas</span>
                            @endif
                            @if($user->anak_count == 0 && $user->paket_kelas_diampu_count == 0)
                                <span class="text-muted">-</span>
                            @endif
                        </small>
                    </td>
                    <td class="text-center">
                        <div class="d-inline-flex gap-1">
                            <button type="button" class="btn btn-sm btn-icon btn-outline-primary"
                                    data-bs-toggle="modal" data-bs-target="#modalEditUser_{{ $user->id }}"
                                    title="Edit Data & Kelola Role">
                                <i class="bx bx-edit-alt fs-5"></i>
                            </button>
                            @if(!$isCurrentUser)
                                <button type="button" class="btn btn-sm btn-icon btn-outline-danger"
                                        data-bs-toggle="modal" data-bs-target="#modalHapusUser_{{ $user->id }}"
                                        title="Hapus Pengguna">
                                    <i class="bx bx-trash fs-5"></i>
                                </button>
                            @else
                                <button type="button" class="btn btn-sm btn-icon btn-outline-secondary disabled"
                                        title="Akun yang sedang aktif tidak dapat dihapus">
                                    <i class="bx bx-lock-alt fs-5"></i>
                                </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <i class="bx bx-user-x fs-1 mb-2 d-block text-secondary"></i>
                        Tidak ada pengguna yang cocok dengan kriteria pencarian.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Tampilan Mobile (Kartu Ramah Ponsel) -->
    <div class="d-block d-md-none p-3 pt-2">
        @forelse($userList as $index => $user)
        @php
            $isCurrentUser = auth()->id() === $user->id;
            $userRoles = $user->roles;
        @endphp
        <div class="mobile-item-card shadow-sm mb-3">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div class="d-flex align-items-center">
                    <div class="avatar avatar-sm me-2">
                        <span class="avatar-initial rounded-circle {{ $user->jenis_kelamin == 'P' ? 'bg-label-danger' : 'bg-label-primary' }}">
                            {{ strtoupper(substr($user->nama, 0, 1)) }}
                        </span>
                    </div>
                    <div>
                        <strong class="text-dark d-block">
                            {{ $user->nama }}
                            @if($isCurrentUser)
                                <span class="badge bg-label-info ms-1" style="font-size: 0.65rem;">Anda</span>
                            @endif
                        </strong>
                        <div class="small text-muted font-monospace">{{ $user->email }}</div>
                    </div>
                </div>
                <span class="badge {{ $user->jenis_kelamin == 'P' ? 'bg-label-danger' : 'bg-label-primary' }}">
                    {{ $user->jenis_kelamin == 'P' ? 'Perempuan' : 'Laki-laki' }}
                </span>
            </div>

            <div class="mb-2">
                <small class="text-muted d-block mb-1">Peran / Hak Akses:</small>
                <div class="d-flex flex-wrap gap-1">
                    @forelse($userRoles as $r)
                        @php
                            $roleBadge = match($r->name) {
                                'admin'    => 'bg-label-dark',
                                'guru'     => 'bg-label-info',
                                'wali'     => 'bg-label-success',
                                'pengurus' => 'bg-label-warning',
                                default    => 'bg-label-secondary',
                            };
                        @endphp
                        <span class="badge {{ $roleBadge }} text-uppercase" style="font-size: 0.72rem;">
                            {{ $r->name }}
                        </span>
                    @empty
                        <span class="badge bg-label-secondary small">Tanpa Peran</span>
                    @endforelse
                </div>
            </div>

            @if($user->nama_panggilan || $user->anak_count > 0 || $user->paket_kelas_diampu_count > 0)
            <div class="p-2 rounded bg-lighter small mb-3">
                @if($user->nama_panggilan)
                    <div><span class="text-muted">Panggilan:</span> <strong>{{ $user->nama_panggilan }}</strong></div>
                @endif
                @if($user->anak_count > 0)
                    <div class="text-success"><i class="bx bx-check me-1"></i>Wali dari {{ $user->anak_count }} Generus</div>
                @endif
                @if($user->paket_kelas_diampu_count > 0)
                    <div class="text-info"><i class="bx bx-chalkboard me-1"></i>Guru di {{ $user->paket_kelas_diampu_count }} Paket Kelas</div>
                @endif
            </div>
            @endif

            <div class="d-flex gap-2">
                <button type="button" class="btn btn-outline-primary btn-sm flex-grow-1 py-2 fw-semibold"
                        data-bs-toggle="modal" data-bs-target="#modalEditUser_{{ $user->id }}">
                    <i class="bx bx-edit-alt me-1"></i> Ubah & Role
                </button>
                @if(!$isCurrentUser)
                    <button type="button" class="btn btn-outline-danger btn-sm px-3 py-2"
                            data-bs-toggle="modal" data-bs-target="#modalHapusUser_{{ $user->id }}"
                            title="Hapus">
                        <i class="bx bx-trash"></i>
                    </button>
                @endif
            </div>
        </div>
        @empty
        <div class="text-center py-5 text-muted">
            <i class="bx bx-user-x fs-1 mb-2 d-block text-secondary"></i>
            Tidak ada data pengguna ditemukan.
        </div>
        @endforelse
    </div>

    <!-- Paginasi -->
    @if($userList->hasPages())
    <div class="card-footer d-flex flex-wrap justify-content-between align-items-center py-3 border-top gap-2">
        <small class="text-muted">
            Menampilkan <strong>{{ $userList->firstItem() ?? 0 }}</strong> sampai <strong>{{ $userList->lastItem() ?? 0 }}</strong> dari total <strong>{{ $userList->total() }}</strong> pengguna
        </small>
        <div>
            {{ $userList->links() }}
        </div>
    </div>
    @endif
</div>

<!-- ========================================================================= -->
<!-- MODAL: TAMBAH USER BARU -->
<!-- ========================================================================= -->
<div class="modal fade" id="modalTambahUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold text-primary">
                        <i class="bx bx-user-plus me-1"></i> Tambah Pengguna
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control" placeholder="Contoh: Muhammad Abdullah" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-7 col-12">
                            <label class="form-label fw-semibold">Nama Panggilan (Opsional)</label>
                            <input type="text" name="nama_panggilan" class="form-control" placeholder="Contoh: Dicky">
                        </div>
                        <div class="col-md-5 col-12">
                            <label class="form-label fw-bold">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select name="jenis_kelamin" class="form-select" required>
                                <option value="L">Laki-laki (L)</option>
                                <option value="P">Perempuan (P)</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6 col-12">
                            <label class="form-label fw-bold">Alamat Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" placeholder="Contoh: dicky@sarsel.id" required>
                        </div>
                        <div class="col-md-6 col-12">
                            <label class="form-label fw-semibold">Username (Opsional)</label>
                            <input type="text" name="username" class="form-control" placeholder="Contoh: dicky24">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Password Akun <span class="text-danger">*</span></label>
                        <input type="text" name="password" class="form-control" value="12345" placeholder="Minimal 5 karakter" required>
                        <small class="text-muted">Default awal: <code>12345</code> (pengguna dapat mengubahnya saat login).</small>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-bold mb-1">
                            Alokasi Peran / Hak Akses <span class="text-danger">*</span>
                        </label>
                        <small class="text-muted d-block mb-2">Pilih satu atau beberapa peran yang dapat diakses pengguna:</small>
                        <div class="bg-light p-3 rounded border">
                            <div class="row g-2">
                                <div class="col-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="roles[]" value="wali" id="role_tambah_wali" checked>
                                        <label class="form-check-label fw-semibold text-success" for="role_tambah_wali">
                                            <i class="bx bx-home-heart me-1"></i> Wali Generus
                                        </label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="roles[]" value="guru" id="role_tambah_guru">
                                        <label class="form-check-label fw-semibold text-info" for="role_tambah_guru">
                                            <i class="bx bx-chalkboard me-1"></i> Guru / Ustadz
                                        </label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="roles[]" value="pengurus" id="role_tambah_pengurus">
                                        <label class="form-check-label fw-semibold text-warning" for="role_tambah_pengurus">
                                            <i class="bx bx-briefcase me-1"></i> Pengurus
                                        </label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="roles[]" value="admin" id="role_tambah_admin">
                                        <label class="form-check-label fw-semibold text-dark" for="role_tambah_admin">
                                            <i class="bx bx-shield-quarter me-1"></i> Administrator
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-save me-1"></i> Simpan Pengguna
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL: IMPORT USER DARI EXCEL / CSV -->
<!-- ========================================================================= -->
<div class="modal fade" id="modalImportExcel" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold text-success">
                    <i class="bx bx-file me-1"></i> Import Pengguna dari Excel / CSV
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body pb-0">
                <!-- Format Petunjuk Kolom Sesuai Permintaan -->
                <div class="alert alert-info py-2 px-3 mb-3" role="alert">
                    <div class="d-flex align-items-center mb-1">
                        <i class="bx bx-info-circle fs-5 me-1"></i>
                        <strong>Ketentuan Format Tabel Excel:</strong>
                    </div>
                    <p class="mb-1 small">
                        Pastikan urutan atau nama kolom pada tabel Excel/CSV sesuai format berikut (baris pertama adalah header):
                    </p>
                    <div class="table-responsive text-nowrap my-2 border rounded bg-white">
                        <table class="table table-sm table-bordered mb-0 small text-center">
                            <thead class="table-light">
                                <tr>
                                    <th>Kolom A</th>
                                    <th>Kolom B</th>
                                    <th>Kolom C</th>
                                    <th>Kolom D</th>
                                    <th>Kolom E</th>
                                    <th>Kolom F</th>
                                </tr>
                                <tr class="fw-bold text-primary">
                                    <td>nama</td>
                                    <td>nama_panggilan</td>
                                    <td>email</td>
                                    <td>password</td>
                                    <td>jenis_kelamin</td>
                                    <td>roles</td>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-start">Muhammad Abdullah</td>
                                    <td>Dicky</td>
                                    <td>dicky@sarsel.id</td>
                                    <td>12345</td>
                                    <td>L</td>
                                    <td class="text-start">wali, pengurus, guru</td>
                                </tr>
                                <tr>
                                    <td class="text-start">Saeful</td>
                                    <td>Saeful</td>
                                    <td>saeful@sarsel.id</td>
                                    <td>12345</td>
                                    <td>L</td>
                                    <td class="text-start">wali, pengurus</td>
                                </tr>
                                <tr>
                                    <td class="text-start">Aan Hernawan</td>
                                    <td>Aan</td>
                                    <td>aan@sarsel.id</td>
                                    <td>12345</td>
                                    <td>L</td>
                                    <td class="text-start">wali</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <ul class="mb-0 small ps-3">
                        <li><strong>Password</strong>: Jika dikosongkan pada data baru, otomatis menggunakan default <code>12345</code>.</li>
                        <li><strong>Jenis Kelamin</strong>: Isi <code>L</code> (Laki-laki) atau <code>P</code> (Perempuan).</li>
                        <li><strong>Roles</strong>: Bisa multi-role dipisahkan tanda koma (<code>,</code>), contoh: <code>wali, pengurus, guru</code>.</li>
                        <li>Jika email sudah terdaftar sebelumnya, data nama & roles pengguna akan otomatis diperbarui.</li>
                    </ul>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3 p-2 bg-light rounded border">
                    <span class="small text-muted">Unduh contoh format CSV siap pakai:</span>
                    <a href="{{ route('admin.users.template') }}" class="btn btn-sm btn-outline-primary">
                        <i class="bx bx-download me-1"></i> Template CSV/Excel
                    </a>
                </div>

                <!-- Nav Tabs Pilihan Metode Import -->
                <ul class="nav nav-tabs nav-fill mb-3" role="tablist">
                    <li class="nav-item">
                        <button type="button" class="nav-link active fw-semibold" role="tab" data-bs-toggle="tab" data-bs-target="#tab-upload-file">
                            <i class="bx bx-upload me-1"></i> Metode 1: Upload File (.xlsx / .csv)
                        </button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="nav-link fw-semibold" role="tab" data-bs-toggle="tab" data-bs-target="#tab-paste-text">
                            <i class="bx bx-copy me-1"></i> Metode 2: Tempel Teks dari Excel
                        </button>
                    </li>
                </ul>
            </div>

            <div class="tab-content pt-0 pb-3 px-3">
                <!-- TAB 1: UPLOAD FILE FISIK -->
                <div class="tab-pane fade show active" id="tab-upload-file" role="tabpanel">
                    <form action="{{ route('admin.users.import') }}" method="POST" enctype="multipart/form-data">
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
                <div class="tab-pane fade" id="tab-paste-text" role="tabpanel">
                    <form action="{{ route('admin.users.import') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                Salin (Copy) Baris Tabel dari Excel & Tempel (Paste) di Sini <span class="text-danger">*</span>
                            </label>
                            <textarea name="raw_data" rows="7" class="form-control font-monospace small"
                                      placeholder="nama	nama_panggilan	email	password	jenis_kelamin	roles&#10;Muhammad Abdullah	Dicky	dicky@sarsel.id	12345	L	wali, pengurus, guru&#10;Saeful	Saeful	saeful@sarsel.id	12345	L	wali, pengurus" required></textarea>
                            <small class="text-muted d-block mt-1">
                                <i class="bx bx-bulb text-warning me-1"></i>
                                <strong>Tips Cepat:</strong> Cukup buka file di Excel, blok sel dari kolom A s/d F (termasuk atau tanpa header), tekan <strong>Ctrl + C</strong>, lalu tempel (<strong>Ctrl + V</strong>) di kotak ini.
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

<!-- ========================================================================= -->
<!-- MODAL: EDIT USER & ALOKASI ROLE (PER PENGGUNA) -->
<!-- ========================================================================= -->
@foreach($userList as $user)
@php
    $isCurrentUser = auth()->id() === $user->id;
    $assignedRoles = $user->roles->pluck('name')->toArray();
@endphp
<div class="modal fade" id="modalEditUser_{{ $user->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold text-primary">
                        <i class="bx bx-edit me-1"></i> Ubah Pengguna & Hak Akses
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control" value="{{ $user->nama }}" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-7 col-12">
                            <label class="form-label fw-semibold">Nama Panggilan</label>
                            <input type="text" name="nama_panggilan" class="form-control" value="{{ $user->nama_panggilan }}">
                        </div>
                        <div class="col-md-5 col-12">
                            <label class="form-label fw-bold">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select name="jenis_kelamin" class="form-select" required>
                                <option value="L" {{ $user->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-laki (L)</option>
                                <option value="P" {{ $user->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan (P)</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6 col-12">
                            <label class="form-label fw-bold">Alamat Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
                        </div>
                        <div class="col-md-6 col-12">
                            <label class="form-label fw-semibold">Username</label>
                            <input type="text" name="username" class="form-control" value="{{ $user->username }}" placeholder="Contoh: dicky24">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Ganti Password (Opsional)</label>
                        <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah password">
                        <small class="text-muted">Biarkan kosong jika pengguna tidak ingin mengubah sandinya.</small>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-bold mb-1">
                            Alokasi Peran / Hak Akses <span class="text-danger">*</span>
                        </label>
                        <small class="text-muted d-block mb-2">Centang semua peran yang dimiliki pengguna ini:</small>
                        <div class="bg-light p-3 rounded border">
                            <div class="row g-2">
                                <div class="col-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="roles[]" value="wali" id="role_edit_wali_{{ $user->id }}"
                                               {{ in_array('wali', $assignedRoles) ? 'checked' : '' }}>
                                        <label class="form-check-label fw-semibold text-success" for="role_edit_wali_{{ $user->id }}">
                                            <i class="bx bx-home-heart me-1"></i> Wali Generus
                                        </label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="roles[]" value="guru" id="role_edit_guru_{{ $user->id }}"
                                               {{ in_array('guru', $assignedRoles) ? 'checked' : '' }}>
                                        <label class="form-check-label fw-semibold text-info" for="role_edit_guru_{{ $user->id }}">
                                            <i class="bx bx-chalkboard me-1"></i> Guru / Ustadz
                                        </label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="roles[]" value="pengurus" id="role_edit_pengurus_{{ $user->id }}"
                                               {{ in_array('pengurus', $assignedRoles) ? 'checked' : '' }}>
                                        <label class="form-check-label fw-semibold text-warning" for="role_edit_pengurus_{{ $user->id }}">
                                            <i class="bx bx-briefcase me-1"></i> Pengurus
                                        </label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="roles[]" value="admin" id="role_edit_admin_{{ $user->id }}"
                                               {{ in_array('admin', $assignedRoles) ? 'checked' : '' }}
                                               {{ $isCurrentUser ? 'onclick="return false;"' : '' }}>
                                        <label class="form-check-label fw-semibold text-dark" for="role_edit_admin_{{ $user->id }}">
                                            <i class="bx bx-shield-quarter me-1"></i> Administrator
                                            @if($isCurrentUser)
                                                <small class="text-muted d-block" style="font-size: 0.65rem;">(Terkunci untuk akun sendiri)</small>
                                            @endif
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-save me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL: HAPUS USER -->
<!-- ========================================================================= -->
@if(!$isCurrentUser)
<div class="modal fade" id="modalHapusUser_{{ $user->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold text-danger">
                        <i class="bx bx-trash me-1"></i> Konfirmasi Hapus Pengguna
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-2">Apakah Anda yakin ingin menghapus akun pengguna berikut?</p>
                    <div class="p-3 bg-light rounded border mb-3">
                        <strong class="d-block text-dark">{{ $user->nama }}</strong>
                        <div class="small text-muted">{{ $user->email }}</div>
                        <div class="mt-1">
                            <span class="small text-muted">Peran: </span>
                            @foreach($user->roles as $r)
                                <span class="badge bg-label-secondary text-uppercase" style="font-size: 0.68rem;">{{ $r->name }}</span>
                            @endforeach
                        </div>
                    </div>

                    @if($user->anak_count > 0)
                        <div class="alert alert-danger py-2 px-3 small mb-0">
                            <i class="bx bx-error-circle me-1"></i>
                            <strong>Peringatan:</strong> Pengguna ini masih terdaftar sebagai wali dari <strong>{{ $user->anak_count }} generus</strong>. Anda harus mengalihkan wali generus terlebih dahulu sebelum akun ini dapat dihapus.
                        </div>
                    @else
                        <p class="text-danger small mb-0">
                            <i class="bx bx-info-circle me-1"></i> Tindakan ini tidak dapat dibatalkan.
                        </p>
                    @endif
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    @if($user->anak_count == 0)
                        <button type="submit" class="btn btn-danger">
                            <i class="bx bx-trash me-1"></i> Ya, Hapus Pengguna
                        </button>
                    @else
                        <button type="button" class="btn btn-danger disabled" disabled>
                            Tidak Dapat Dihapus
                        </button>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endforeach

@endsection


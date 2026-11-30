@extends('layouts.app')

@section('title', 'Profil & Pengaturan Akun')
@section('hide_global_alert', true)

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-xl-10 col-xxl-9">

        <!-- Notifikasi Sukses / Error -->
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-3 shadow-sm border-0" role="alert">
            <i class="bx bx-check-circle fs-4 me-2"></i>
            <div class="flex-grow-1 fw-semibold">{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-3 shadow-sm border-0" role="alert">
            <div class="d-flex align-items-center mb-1">
                <i class="bx bx-error-circle fs-4 me-2"></i>
                <h6 class="alert-heading fw-bold mb-0">Terdapat Kesalahan Pengisian</h6>
            </div>
            <ul class="mb-0 ps-4 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <!-- Kartu Utama Terpadu: Profil & Pengaturan Akun -->
        <div class="card shadow-sm border-0 mb-4 overflow-hidden">
            <!-- Header Kartu dengan Profil Singkat -->
            <div class="card-header bg-label-primary border-bottom py-3 px-3 px-md-4">
                <div class="d-flex flex-column flex-sm-row align-items-center text-center text-sm-start gap-3">
                    <div class="avatar avatar-xl flex-shrink-0">
                        <span class="avatar-initial rounded-circle bg-primary text-white fs-3 fw-bold shadow-sm">
                            {{ strtoupper(substr($user->nama_panggilan ?? $user->nama, 0, 2)) }}
                        </span>
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-sm-start gap-2 mb-1">
                            <h4 class="mb-0 fw-bold text-dark">{{ $user->namaGelar }}</h4>
                        </div>
                        <p class="text-muted mb-2 small">
                            <i class="bx bx-envelope me-1"></i> {{ $user->email }}
                            @if($user->nama_panggilan)
                                <span class="ms-2 d-none d-sm-inline">&bull;</span>
                                <span class="ms-sm-2"><i class="bx bx-user me-1"></i> Panggilan: <strong>{{ $user->nama_panggilan }}</strong></span>
                            @endif
                        </p>
                        <!-- Badges Hak Akses / Relasi Akun -->
                        <div class="d-flex flex-wrap gap-1 justify-content-center justify-content-sm-start">
                            @foreach($user->getRoleNames() as $rn)
                                <span class="badge {{ $rn === 'admin' ? 'bg-danger' : ($rn === 'pengurus' ? 'bg-info' : ($rn === 'guru' ? 'bg-primary' : 'bg-success')) }} text-uppercase" style="font-size: 0.68rem;">
                                    {{ $rn }}
                                </span>
                            @endforeach

                            @if($user->anak && $user->anak->count() > 0)
                                <span class="badge bg-label-success" style="font-size: 0.68rem;">
                                    <i class="bx bx-home-heart me-1"></i> {{ $user->anak->count() }} Generus
                                </span>
                            @endif

                            @if($user->paketKelasDiampu && $user->paketKelasDiampu->count() > 0)
                                <span class="badge bg-label-primary" style="font-size: 0.68rem;">
                                    <i class="bx bx-chalkboard me-1"></i> {{ $user->paketKelasDiampu->count() }} Paket Kelas
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Edit Profil & Password -->
            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="card-body p-3 p-md-4">
                    <!-- SECTION 1: DATA IDENTITAS DIRI -->
                    <div class="mb-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="avatar avatar-sm me-2 bg-label-primary rounded d-flex align-items-center justify-content-center">
                                <i class="bx bx-user fs-4 text-primary"></i>
                            </div>
                            <div>
                                <h5 class="mb-0 fw-bold text-dark">Data Diri & Identitas</h5>
                            </div>
                        </div>

                        <div class="row g-3">
                            <!-- Nama Lengkap -->
                            <div class="col-md-7 col-12">
                                <label class="form-label fw-bold" for="nama">
                                    Nama Lengkap <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted"><i class="bx bx-user"></i></span>
                                    <input type="text"
                                           id="nama"
                                           name="nama"
                                           class="form-control @error('nama') is-invalid @enderror"
                                           value="{{ old('nama', $user->nama) }}"
                                           placeholder="Contoh: Muhammad Abdullah"
                                           required>
                                </div>
                                @error('nama')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Nama Panggilan -->
                            <div class="col-md-5 col-12">
                                <label class="form-label fw-bold" for="nama_panggilan">
                                    Nama Panggilan
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted"><i class="bx bx-smile"></i></span>
                                    <input type="text"
                                           id="nama_panggilan"
                                           name="nama_panggilan"
                                           class="form-control @error('nama_panggilan') is-invalid @enderror"
                                           value="{{ old('nama_panggilan', $user->nama_panggilan) }}"
                                           placeholder="Contoh: Dicky">
                                </div>
                                @error('nama_panggilan')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Alamat Email (Login) -->
                            <div class="col-md-6 col-12">
                                <label class="form-label fw-bold" for="email">
                                    Alamat Email
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted"><i class="bx bx-envelope"></i></span>
                                    <input type="email"
                                           id="email"
                                           class="form-control bg-lighter"
                                           value="{{ $user->email }}"
                                           readonly
                                           disabled>
                                </div>
                                <div class="form-text text-muted small mt-1">
                                    Identitas email akun (tidak dapat diubah).
                                </div>
                            </div>

                            <!-- Username (Tidak dapat diubah) -->
                            <div class="col-md-6 col-12">
                                <label class="form-label fw-bold" for="username">
                                    Username
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted"><i class="bx bx-at"></i></span>
                                    <input type="text"
                                           id="username"
                                           class="form-control bg-lighter"
                                           value="{{ $user->username ?? '-' }}"
                                           readonly
                                           disabled>
                                </div>
                                <div class="form-text text-muted small mt-1">
                                    Username login akun (tidak dapat diubah).
                                </div>
                            </div>

                            <!-- Jenis Kelamin (Selector Modern Touch-Friendly) -->
                            <div class="col-md-6 col-12">
                                <label class="form-label fw-bold d-block">
                                    Jenis Kelamin <span class="text-danger">*</span>
                                </label>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <input type="radio" class="btn-check" name="jenis_kelamin" id="jk_l" value="L"
                                               {{ old('jenis_kelamin', $user->jenis_kelamin) === 'L' ? 'checked' : '' }} required>
                                        <label class="btn btn-outline-primary w-100 py-2 px-1 text-center d-flex align-items-center justify-content-center" for="jk_l">
                                            <i class="bx bx-male fs-5 me-1"></i>
                                            <span class="fw-semibold">Laki-laki</span>
                                        </label>
                                    </div>
                                    <div class="col-6">
                                        <input type="radio" class="btn-check" name="jenis_kelamin" id="jk_p" value="P"
                                               {{ old('jenis_kelamin', $user->jenis_kelamin) === 'P' ? 'checked' : '' }}>
                                        <label class="btn btn-outline-danger w-100 py-2 px-1 text-center d-flex align-items-center justify-content-center" for="jk_p">
                                            <i class="bx bx-female fs-5 me-1"></i>
                                            <span class="fw-semibold">Perempuan</span>
                                        </label>
                                    </div>
                                </div>
                                @error('jenis_kelamin')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <hr class="my-4 text-muted opacity-25">

                    <!-- SECTION 2: KEAMANAN & UBAH PASSWORD -->
                    <div class="mb-3">
                        <div class="d-flex align-items-center mb-3">
                            <div class="avatar avatar-sm me-2 bg-label-warning rounded d-flex align-items-center justify-content-center">
                                <i class="bx bx-lock-alt fs-4 text-warning"></i>
                            </div>
                            <div>
                                <h5 class="mb-0 fw-bold text-dark">Keamanan Akun & Password</h5>
                                <small class="text-muted">Ubah password Anda untuk menjaga keamanan akun</small>
                            </div>
                        </div>

                        <!-- Kotak Informasi Password -->
                        <div class="alert alert-secondary py-2 px-3 mb-3 d-flex align-items-center rounded border-0" style="background-color: #f8f9fa;">
                            <i class="bx bx-shield-quarter fs-5 me-2 text-warning flex-shrink-0"></i>
                            <span class="small text-muted">
                                <strong>Catatan:</strong> Kosongkan jika Anda <strong>tidak ingin mengubah password</strong> saat ini.
                            </span>
                        </div>

                        <div class="row g-3">
                            <!-- Password Baru -->
                            <div class="col-md-6 col-12">
                                <label class="form-label fw-bold" for="password">Password Baru</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted"><i class="bx bx-key"></i></span>
                                    <input type="password"
                                           id="password"
                                           name="password"
                                           class="form-control @error('password') is-invalid @enderror"
                                           placeholder="Minimal 5 karakter"
                                           autocomplete="new-password">
                                    <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('password', this)" title="Lihat password">
                                        <i class="bx bx-show"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Konfirmasi Password Baru -->
                            <div class="col-md-6 col-12">
                                <label class="form-label fw-bold" for="password_confirmation">Ulangi Password Baru</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted"><i class="bx bx-check-shield"></i></span>
                                    <input type="password"
                                           id="password_confirmation"
                                           name="password_confirmation"
                                           class="form-control"
                                           placeholder="Ketik ulang password baru"
                                           autocomplete="new-password">
                                    <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('password_confirmation', this)" title="Lihat password">
                                        <i class="bx bx-show"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Aksi Tombol -->
                <div class="card-footer bg-lighter border-top p-3 p-md-4 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary w-100 w-sm-auto order-2 order-sm-1 py-2 px-3">
                        <i class="bx bx-arrow-back me-1"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary btn-lg w-100 w-sm-auto order-1 order-sm-2 py-2 px-4 fw-bold shadow-sm d-flex align-items-center justify-content-center">
                        <i class="bx bx-save me-2 fs-5"></i> Simpan Profil
                    </button>
                </div>
            </form>
        </div>

        <!-- Detail Tambahan (Jika Wali atau Guru) -->
        @if(($user->anak && $user->anak->count() > 0) || ($user->paketKelasDiampu && $user->paketKelasDiampu->count() > 0))
        <div class="row g-3">
            @if($user->anak && $user->anak->count() > 0)
            <div class="{{ ($user->paketKelasDiampu && $user->paketKelasDiampu->count() > 0) ? 'col-md-6' : 'col-12' }}">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header border-bottom py-2 px-3 bg-white">
                        <h6 class="card-title mb-0 fw-bold text-success d-flex align-items-center">
                            <i class="bx bx-home-heart me-2 fs-5"></i> Putra / Putri Generus ({{ $user->anak->count() }})
                        </h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            @foreach($user->anak as $anak)
                            <div class="list-group-item d-flex justify-content-between align-items-center gap-2 px-3 py-2">
                                <div>
                                    <strong class="text-dark d-block">
                                        {{ $anak->nama_lengkap }}
                                        @if($anak->nama_panggilan)
                                            <span class="text-muted fw-normal">({{ $anak->nama_panggilan }})</span>
                                        @endif
                                    </strong>
                                    <small class="text-muted">
                                        {{ $anak->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                        @if($anak->tanggal_lahir)
                                            &bull; {{ \Carbon\Carbon::parse($anak->tanggal_lahir)->translatedFormat('d M Y') }}
                                        @endif
                                        @if($anak->nisn)
                                            &bull; NISN: {{ $anak->nisn }}
                                        @endif
                                    </small>
                                </div>
                                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                    <span class="badge bg-label-info">{{ $anak->tingkatKelas?->nama ?? 'Generus' }}</span>
                                    <button type="button"
                                            class="btn btn-sm btn-outline-primary btn-edit-anak-profil"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEditAnakProfil"
                                            data-id="{{ $anak->id }}"
                                            data-url="{{ route('profile.anak.update', $anak->id) }}"
                                            data-nama-lengkap="{{ $anak->nama_lengkap }}"
                                            data-nama-panggilan="{{ $anak->nama_panggilan }}"
                                            data-jenis-kelamin="{{ $anak->jenis_kelamin }}"
                                            data-tanggal-lahir="{{ $anak->tanggal_lahir ? \Carbon\Carbon::parse($anak->tanggal_lahir)->format('Y-m-d') : '' }}"
                                            title="Ubah data generus">
                                        <i class="bx bx-edit-alt me-1"></i> Ubah
                                    </button>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            @endif

            @if($user->paketKelasDiampu && $user->paketKelasDiampu->count() > 0)
            <div class="{{ ($user->anak && $user->anak->count() > 0) ? 'col-md-6' : 'col-12' }}">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header border-bottom py-2 px-3 bg-white">
                        <h6 class="card-title mb-0 fw-bold text-primary d-flex align-items-center">
                            <i class="bx bx-chalkboard me-2 fs-5"></i> Paket Kelas yang Diampu ({{ $user->paketKelasDiampu->count() }})
                        </h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            @foreach($user->paketKelasDiampu as $paket)
                            <div class="list-group-item d-flex justify-content-between align-items-center px-3 py-2">
                                <div>
                                    <strong class="text-dark d-block">{{ $paket->nama }}</strong>
                                    <small class="text-muted">Periode: {{ $paket->tahun_ajaran }} ({{ $paket->semester }})</small>
                                </div>
                                <span class="badge bg-label-primary">Sesi {{ $paket->sesi }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
        @endif

    </div>
</div>

<!-- Modal Ubah Data Generus -->
<div class="modal fade" id="modalEditAnakProfil" tabindex="-1" aria-labelledby="modalEditAnakProfilLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="formEditAnakProfil"
                  action="{{ old('generus_id') ? route('profile.anak.update', old('generus_id')) : '' }}"
                  method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="generus_id" id="profil_generus_id" value="{{ old('generus_id') }}">

                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalEditAnakProfilLabel">
                        <i class="bx bx-edit-alt me-1 text-primary"></i> Ubah Data Generus
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    @if($errors->editAnak->any())
                        <div class="alert alert-danger alert-dismissible" role="alert">
                            <ul class="mb-0 ps-3">
                                @foreach($errors->editAnak->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                        </div>
                    @endif

                    <div class="mb-3">
                        <label for="profil_anak_nama_lengkap" class="form-label fw-bold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text"
                               class="form-control @if($errors->editAnak->has('nama_lengkap')) is-invalid @endif"
                               id="profil_anak_nama_lengkap"
                               name="nama_lengkap"
                               value="{{ old('nama_lengkap') }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="profil_anak_nama_panggilan" class="form-label fw-bold">Nama Panggilan</label>
                        <input type="text"
                               class="form-control @if($errors->editAnak->has('nama_panggilan')) is-invalid @endif"
                               id="profil_anak_nama_panggilan"
                               name="nama_panggilan"
                               value="{{ old('nama_panggilan') }}"
                               placeholder="Opsional">
                    </div>

                    <div class="mb-3">
                        <label for="profil_anak_jenis_kelamin" class="form-label fw-bold">Jenis Kelamin <span class="text-danger">*</span></label>
                        <select class="form-select @if($errors->editAnak->has('jenis_kelamin')) is-invalid @endif"
                                id="profil_anak_jenis_kelamin"
                                name="jenis_kelamin"
                                required>
                            <option value="L" {{ old('jenis_kelamin') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin') === 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>

                    <div class="mb-0">
                        <label for="profil_anak_tanggal_lahir" class="form-label fw-bold">Tanggal Lahir</label>
                        <input type="date"
                               class="form-control @if($errors->editAnak->has('tanggal_lahir')) is-invalid @endif"
                               id="profil_anak_tanggal_lahir"
                               name="tanggal_lahir"
                               max="{{ date('Y-m-d') }}"
                               value="{{ old('tanggal_lahir') }}">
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

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('formEditAnakProfil');
    const idInput = document.getElementById('profil_generus_id');
    const namaLengkapInput = document.getElementById('profil_anak_nama_lengkap');
    const namaPanggilanInput = document.getElementById('profil_anak_nama_panggilan');
    const jenisKelaminInput = document.getElementById('profil_anak_jenis_kelamin');
    const tanggalLahirInput = document.getElementById('profil_anak_tanggal_lahir');

    document.querySelectorAll('.btn-edit-anak-profil').forEach(function (btn) {
        btn.addEventListener('click', function () {
            form.action = btn.dataset.url || '';
            idInput.value = btn.dataset.id || '';
            namaLengkapInput.value = btn.dataset.namaLengkap || '';
            namaPanggilanInput.value = btn.dataset.namaPanggilan || '';
            jenisKelaminInput.value = btn.dataset.jenisKelamin || 'L';
            tanggalLahirInput.value = btn.dataset.tanggalLahir || '';
        });
    });

    @if($errors->editAnak->any() && old('generus_id'))
        const modalEl = document.getElementById('modalEditAnakProfil');
        if (modalEl) {
            new bootstrap.Modal(modalEl).show();
        }
    @endif
});

function togglePasswordVisibility(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('bx-show');
        icon.classList.add('bx-hide');
    } else {
        input.type = 'password';
        icon.classList.remove('bx-hide');
        icon.classList.add('bx-show');
    }
}
</script>
@endsection

@extends('layouts.app')

@php
    $item = $generus ?? $santri;
@endphp

@section('title', 'Ubah Data Generus: ' . $item->nama_lengkap)

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.generus.index') }}" class="btn btn-sm btn-secondary">
        <i class="bx bx-arrow-back me-1"></i> Kembali
    </a>
    <a href="{{ route('admin.generus.show', $item->id) }}" class="btn btn-sm btn-outline-info ms-1">
        <i class="bx bx-show me-1"></i> Lihat Detail Generus
    </a>
</div>

<div class="card">
    <div class="card-header border-bottom">
        <h5 class="card-title mb-0">Ubah Data Generus: {{ $item->nama_lengkap }}</h5>
        <small class="text-muted">Perbarui data identitas, jenjang kurikulum, dan wali generus.</small>
    </div>
    <div class="card-body pt-4">
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible" role="alert">
                <h6 class="alert-heading fw-bold mb-1"><i class="bx bx-error-circle me-1"></i> Terjadi Kesalahan</h6>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form action="{{ route('admin.generus.update', $item->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <!-- Nama Lengkap -->
                <div class="col-md-5">
                    <label class="form-label fw-bold">Nama Lengkap Generus <span class="text-danger">*</span></label>
                    <input type="text" name="nama_lengkap" class="form-control @error('nama_lengkap') is-invalid @enderror" value="{{ old('nama_lengkap', $item->nama_lengkap) }}" required>
                    @error('nama_lengkap')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Nama Panggilan -->
                <div class="col-md-3">
                    <label class="form-label fw-bold">Nama Panggilan</label>
                    <input type="text" name="nama_panggilan" class="form-control @error('nama_panggilan') is-invalid @enderror" value="{{ old('nama_panggilan', $item->nama_panggilan) }}" placeholder="Opsional">
                    @error('nama_panggilan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Tanggal Lahir -->
                <div class="col-md-2">
                    <label class="form-label fw-bold">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control @error('tanggal_lahir') is-invalid @enderror" max="{{ date('Y-m-d') }}" value="{{ old('tanggal_lahir', $item->tanggal_lahir ? \Carbon\Carbon::parse($item->tanggal_lahir)->format('Y-m-d') : '') }}">
                    @error('tanggal_lahir')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- NISN -->
                <div class="col-md-2">
                    <label class="form-label fw-bold">NISN / No. Induk</label>
                    <input type="text" name="nisn" class="form-control @error('nisn') is-invalid @enderror" value="{{ old('nisn', $item->nisn) }}" placeholder="Contoh: G001">
                    @error('nisn')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Jenis Kelamin -->
                <div class="col-md-3">
                    <label class="form-label fw-bold d-block">Jenis Kelamin <span class="text-danger">*</span></label>
                    <div class="form-check form-check-inline mt-2">
                        <input class="form-check-input" type="radio" name="jenis_kelamin" id="gender_l" value="L" {{ old('jenis_kelamin', $item->jenis_kelamin) == 'L' ? 'checked' : '' }} required>
                        <label class="form-check-label" for="gender_l"><i class="bx bx-male text-info me-1"></i> Laki-laki</label>
                    </div>
                    <div class="form-check form-check-inline mt-2">
                        <input class="form-check-input" type="radio" name="jenis_kelamin" id="gender_p" value="P" {{ old('jenis_kelamin', $item->jenis_kelamin) == 'P' ? 'checked' : '' }} required>
                        <label class="form-check-label" for="gender_p"><i class="bx bx-female text-danger me-1"></i> Perempuan</label>
                    </div>
                </div>

                <!-- Tingkat Kelas Masuk Pertama Kali -->
                <div class="col-md-3">
                    <label class="form-label fw-bold">Jenjang Awal Masuk</label>
                    <select name="tingkat_kelas_awal_id" class="form-select @error('tingkat_kelas_awal_id') is-invalid @enderror">
                        @foreach($tingkatKelasList as $kelas)
                            <option value="{{ $kelas->id }}" {{ old('tingkat_kelas_awal_id', $item->tingkat_kelas_awal_id ?? $item->tingkat_kelas_id) == $kelas->id ? 'selected' : '' }}>
                                {{ $kelas->nama }}
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">Jenjang saat pertama masuk sistem.</small>
                    @error('tingkat_kelas_awal_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Tingkat Kelas / Jenjang Silabus Saat Ini -->
                <div class="col-md-3">
                    <label class="form-label fw-bold">Jenjang Saat Ini <span class="text-danger">*</span></label>
                    <select name="tingkat_kelas_id" class="form-select @error('tingkat_kelas_id') is-invalid @enderror" required>
                        @foreach($tingkatKelasList as $kelas)
                            <option value="{{ $kelas->id }}" {{ old('tingkat_kelas_id', $item->tingkat_kelas_id) == $kelas->id ? 'selected' : '' }}>
                                {{ $kelas->nama }} ({{ $kelas->kategori }})
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">Jenjang kurikulum yang aktif.</small>
                    @error('tingkat_kelas_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Tautan Akun Orang Tua / Wali -->
                <div class="col-md-3">
                    <label class="form-label fw-bold">Akun Wali Generus</label>
                    <select name="wali_id" class="form-select @error('wali_id') is-invalid @enderror">
                        <option value="">-- Belum Ditautkan --</option>
                        @foreach($waliList as $wali)
                            <option value="{{ $wali->id }}" {{ old('wali_id', $item->wali_id) == $wali->id ? 'selected' : '' }}>
                                {{ $wali->nama_gelar ?? $wali->nama }} ({{ $wali->email }})
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">Tautan akun portal wali.</small>
                    @error('wali_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Status Aktif -->
                <div class="col-12 mt-4">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" {{ old('is_active', $item->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold" for="is_active">Status Generus Aktif</label>
                    </div>
                </div>
            </div>

            <div class="mt-4 pt-2 border-top d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bx bx-check me-1"></i> Simpan
                </button>
                <a href="{{ route('admin.generus.index') }}" class="btn btn-outline-secondary">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection


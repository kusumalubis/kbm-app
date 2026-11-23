@extends('layouts.app')

@section('title', 'Buat Laporan Pengurus')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('pengurus.laporan.index') }}" class="btn btn-sm btn-outline-secondary me-3">
            <i class="bx bx-arrow-back"></i>
        </a>
        <div>
            <h4 class="fw-bold mb-0"><i class="bx bx-plus-circle me-2 text-primary"></i>Buat Laporan Baru</h4>
            <p class="text-muted mb-0 small">Buat laporan bulanan pengurus KBM Sarsel</p>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Informasi Laporan</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('pengurus.laporan.store') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="bulan" class="form-label fw-semibold">
                                Periode Laporan <span class="text-danger">*</span>
                            </label>
                            <select name="bulan" id="bulan"
                                    class="form-select @error('bulan') is-invalid @enderror" required>
                                <option value="">-- Pilih Bulan --</option>
                                @foreach($daftarPilihanBulan as $key => $label)
                                    <option value="{{ $key }}" {{ old('bulan') === $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('bulan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Pilih bulan laporan yang akan dibuat.</div>
                        </div>

                        <div class="mb-4">
                            <label for="judul" class="form-label fw-semibold">Judul Laporan</label>
                            <input type="text" name="judul" id="judul"
                                   class="form-control @error('judul') is-invalid @enderror"
                                   value="{{ old('judul') }}"
                                   placeholder="cth: Laporan Pengurus KBM Sarsel November 2026">
                            @error('judul')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="catatan_umum" class="form-label fw-semibold">Catatan Umum / Sambutan</label>
                            <textarea name="catatan_umum" id="catatan_umum" rows="4"
                                      class="form-control @error('catatan_umum') is-invalid @enderror"
                                      placeholder="Tulis catatan umum atau sambutan dari pengurus...">{{ old('catatan_umum') }}</textarea>
                            @error('catatan_umum')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-save me-1"></i> Buat & Lanjutkan Edit
                            </button>
                            <a href="{{ route('pengurus.laporan.index') }}" class="btn btn-outline-secondary">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

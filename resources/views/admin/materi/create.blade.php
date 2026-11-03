@extends('layouts.app')

@section('title', 'Tambah Materi Silabus Baru')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.materi.index', ['tingkat_kelas_id' => $selectedKelasId]) }}" class="btn btn-sm btn-secondary">
        <i class="bx bx-arrow-back me-1"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-header border-bottom">
        <h5 class="card-title mb-0">Tambah Materi Kurikulum Silabus Baru</h5>
        <small class="text-muted">Tambahkan target capaian kurikulum PPG untuk jenjang kelas yang dipilih.</small>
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

        <form action="{{ route('admin.materi.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <!-- Tingkat Kelas -->
                <div class="col-md-4">
                    <label class="form-label fw-bold">Jenjang Tingkat Kelas <span class="text-danger">*</span></label>
                    <select name="tingkat_kelas_id" class="form-select @error('tingkat_kelas_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Tingkat Kelas --</option>
                        @foreach($tingkatKelasList as $kelas)
                            <option value="{{ $kelas->id }}" {{ old('tingkat_kelas_id', $selectedKelasId) == $kelas->id ? 'selected' : '' }}>
                                {{ $kelas->nama }} ({{ $kelas->kategori }})
                            </option>
                        @endforeach
                    </select>
                    @error('tingkat_kelas_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Pilar Kurikulum PPG -->
                <div class="col-md-4">
                    <label class="form-label fw-bold">Pilar Kurikulum <span class="text-danger">*</span></label>
                    <select name="pilar" class="form-select @error('pilar') is-invalid @enderror" required>
                        <option value="ALIM_FAQIH" {{ old('pilar') == 'ALIM_FAQIH' ? 'selected' : '' }}>I. ALIM - FAQIH</option>
                        <option value="AKHLAQUL_KARIMAH" {{ old('pilar') == 'AKHLAQUL_KARIMAH' ? 'selected' : '' }}>II. AKHLAQUL KARIMAH</option>
                        <option value="KEMANDIRIAN" {{ old('pilar') == 'KEMANDIRIAN' ? 'selected' : '' }}>III. KEMANDIRIAN</option>
                    </select>
                    @error('pilar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Kategori Materi -->
                <div class="col-md-4">
                    <label class="form-label fw-bold">Kategori Materi <span class="text-danger">*</span></label>
                    <input list="kategoriList" name="kategori_materi" class="form-control @error('kategori_materi') is-invalid @enderror" value="{{ old('kategori_materi') }}" placeholder="Contoh: HAFALAN_SURAT" required>
                    <datalist id="kategoriList">
                        @foreach($kategoriUmum as $kat)
                            <option value="{{ $kat }}">{{ str_replace('_', ' ', $kat) }}</option>
                        @endforeach
                    </datalist>
                    <small class="text-muted">Pilih dari rekomendasi atau ketik kategori baru.</small>
                    @error('kategori_materi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Nomor Urutan -->
                <div class="col-md-3">
                    <label class="form-label fw-bold">Nomor Urutan</label>
                    <input type="number" name="urutan" class="form-control @error('urutan') is-invalid @enderror" value="{{ old('urutan', $nextUrutan) }}" min="1">
                    <small class="text-muted">Urutan tampilan pada silabus.</small>
                    @error('urutan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Judul Target Materi -->
                <div class="col-md-9">
                    <label class="form-label fw-bold">Judul / Target Capaian Materi <span class="text-danger">*</span></label>
                    <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul') }}" placeholder="Contoh: Surat An-Nas" required>
                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Deskripsi / Rincian Materi -->
                <div class="col-12">
                    <label class="form-label fw-bold">Rincian / Indikator Capaian</label>
                    <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="2" placeholder="Contoh: Hafal lancar surat An-Nas ayat 1-6 dengan makhraj dan tajwid yang benar.">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Teks Arab / Doa / Hadits -->
                <div class="col-12">
                    <label class="form-label fw-bold">Teks Arab / Ayat / Doa (Opsional)</label>
                    <textarea name="teks_arab" class="form-control font-arabic @error('teks_arab') is-invalid @enderror" rows="3" placeholder="بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيمِ">{{ old('teks_arab') }}</textarea>
                    @error('teks_arab')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mt-4 pt-2 border-top d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bx bx-save me-1"></i> Simpan Materi Silabus
                </button>
                <a href="{{ route('admin.materi.index', ['tingkat_kelas_id' => $selectedKelasId]) }}" class="btn btn-outline-secondary">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection


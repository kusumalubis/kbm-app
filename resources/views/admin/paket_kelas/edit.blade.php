@extends('layouts.app')

@section('title', 'Edit Paket Kelas - ' . $paketKelas->nama)

@section('content')
<div class="mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <a href="{{ route('admin.paket-kelas.index', ['tahun_ajaran' => $paketKelas->tahun_ajaran, 'semester' => $paketKelas->semester]) }}" class="btn btn-sm btn-secondary">
        <i class="bx bx-arrow-back me-1"></i> Kembali ke Daftar Paket Kelas
    </a>
    <a href="{{ route('admin.paket-kelas.kelola', $paketKelas->id) }}" class="btn btn-sm btn-outline-primary">
        <i class="bx bx-user-plus me-1"></i> Atur Anggota Generus ({{ $paketKelas->anggota()->count() }})
    </a>
</div>

<div class="card shadow-sm border">
    <div class="card-header border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h5 class="card-title mb-1 fw-bold text-primary">Edit Paket Kelas / Rombel</h5>
            <small class="text-muted">Perbarui identitas kelas, jenjang paket, jadwal sesi, guru pengampu, atau status aktif</small>
        </div>
        <span class="badge {{ $paketKelas->sesi == 'Malam' ? 'bg-label-dark' : ($paketKelas->sesi == 'Sore' ? 'bg-label-warning' : 'bg-label-info') }}">
            Sesi {{ $paketKelas->sesi }}
        </span>
    </div>

    <div class="card-body pt-4">
        @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <h6 class="alert-heading fw-bold mb-1"><i class="bx bx-error-circle me-1"></i> Terjadi Kesalahan</h6>
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <form action="{{ route('admin.paket-kelas.update', $paketKelas->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <!-- Nama Paket Kelas -->
                <div class="col-md-6 col-12">
                    <label class="form-label fw-bold">Nama Paket Kelas <span class="text-danger">*</span></label>
                    <input type="text"
                           name="nama"
                           class="form-control @error('nama') is-invalid @enderror"
                           value="{{ old('nama', $paketKelas->nama) }}"
                           placeholder="Contoh: Paket A1 (Putra-Putri)"
                           required>
                    @error('nama')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Tipe Paket -->
                <div class="col-md-6 col-12">
                    <label class="form-label fw-bold">Tipe Paket <span class="text-danger">*</span></label>
                    <select name="tipe" class="form-select @error('tipe') is-invalid @enderror" required>
                        <option value="PAUD" {{ old('tipe', $paketKelas->tipe) == 'PAUD' ? 'selected' : '' }}>PAUD</option>
                        <option value="PAKET_A" {{ old('tipe', $paketKelas->tipe) == 'PAKET_A' ? 'selected' : '' }}>Paket A (SD 1 - 3)</option>
                        <option value="PAKET_B" {{ old('tipe', $paketKelas->tipe) == 'PAKET_B' ? 'selected' : '' }}>Paket B (SD 4 - 6)</option>
                        <option value="PRA_REMAJA" {{ old('tipe', $paketKelas->tipe) == 'PRA_REMAJA' ? 'selected' : '' }}>Pra-Remaja (SMP)</option>
                        <option value="REMAJA" {{ old('tipe', $paketKelas->tipe) == 'REMAJA' ? 'selected' : '' }}>Remaja (SMA)</option>
                        <option value="MUDA_MUDI" {{ old('tipe', $paketKelas->tipe) == 'MUDA_MUDI' ? 'selected' : '' }}>Muda-Mudi</option>
                    </select>
                    @error('tipe')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Tahun Ajaran -->
                <div class="col-md-3 col-6">
                    <label class="form-label fw-bold">Tahun Ajaran <span class="text-danger">*</span></label>
                    <input type="text"
                           name="tahun_ajaran"
                           class="form-control @error('tahun_ajaran') is-invalid @enderror"
                           value="{{ old('tahun_ajaran', $paketKelas->tahun_ajaran) }}"
                           placeholder="Contoh: 2026/2027"
                           required>
                    @error('tahun_ajaran')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Semester -->
                <div class="col-md-3 col-6">
                    <label class="form-label fw-bold">Semester <span class="text-danger">*</span></label>
                    <select name="semester" class="form-select @error('semester') is-invalid @enderror" required>
                        <option value="GANJIL" {{ old('semester', $paketKelas->semester) == 'GANJIL' ? 'selected' : '' }}>Ganjil</option>
                        <option value="GENAP" {{ old('semester', $paketKelas->semester) == 'GENAP' ? 'selected' : '' }}>Genap</option>
                    </select>
                    @error('semester')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Jadwal Sesi -->
                <div class="col-md-3 col-6">
                    <label class="form-label fw-bold">Jadwal Sesi Ngaji <span class="text-danger">*</span></label>
                    <select name="sesi" id="sesiSelect" class="form-select @error('sesi') is-invalid @enderror" required>
                        <option value="Sore" {{ old('sesi', $paketKelas->sesi) == 'Sore' ? 'selected' : '' }}>Sore (Ba'da Ashar)</option>
                        <option value="Malam" {{ old('sesi', $paketKelas->sesi) == 'Malam' ? 'selected' : '' }}>Malam (Ba'da Maghrib/Isya)</option>
                        <option value="Pagi" {{ old('sesi', $paketKelas->sesi) == 'Pagi' ? 'selected' : '' }}>Pagi (Subuh/Pagi)</option>
                    </select>
                    @error('sesi')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Jam Belajar Rutin -->
                <div class="col-md-3 col-6">
                    <label class="form-label fw-bold">Jam Belajar Rutin</label>
                    <input type="text"
                           name="jam_belajar"
                           id="jamBelajarInput"
                           class="form-control @error('jam_belajar') is-invalid @enderror"
                           value="{{ old('jam_belajar', $paketKelas->jam_belajar ?? '16.30 - 17.30') }}"
                           placeholder="Contoh: 16.30 - 17.30">
                    @error('jam_belajar')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Ustadz / Guru Pengampu -->
                <div class="col-md-8 col-12">
                    <label class="form-label fw-bold">Ustadz / Guru Pengampu</label>
                    <select name="guru_id" class="form-select @error('guru_id') is-invalid @enderror">
                        <option value="">-- Belum Ditentukan (Bisa diatur nanti) --</option>
                        @foreach($guruList as $guru)
                            <option value="{{ $guru->id }}" {{ old('guru_id', $paketKelas->guru_id) == $guru->id ? 'selected' : '' }}>
                                {{ $guru->nama_gelar ?? $guru->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('guru_id')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Status Aktif Switch -->
                <div class="col-md-4 col-12 d-flex align-items-center mt-md-4 pt-md-2">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_aktif" id="is_aktif" value="1"
                               {{ old('is_aktif', $paketKelas->is_aktif) ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold" for="is_aktif">Paket Kelas Aktif</label>
                    </div>
                </div>
            </div>

            <!-- Footer Tombol Aksi -->
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('admin.paket-kelas.index', ['tahun_ajaran' => $paketKelas->tahun_ajaran, 'semester' => $paketKelas->semester]) }}" class="btn btn-outline-secondary w-100 w-sm-auto order-2 order-sm-1">
                    <i class="bx bx-arrow-back me-1"></i> Batal
                </a>
                <button type="submit" class="btn btn-primary w-100 w-sm-auto order-1 order-sm-2 fw-semibold py-2 px-4 shadow-sm">
                    <i class="bx bx-save me-1 fs-5"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('sesiSelect')?.addEventListener('change', function() {
    const jamInput = document.getElementById('jamBelajarInput');
    if (!jamInput) return;
    if (this.value === 'Malam') {
        jamInput.value = '18.30 - 20.00';
    } else if (this.value === 'Sore') {
        jamInput.value = '16.30 - 17.30';
    } else if (this.value === 'Pagi') {
        jamInput.value = '05.30 - 06.30';
    }
});
</script>
@endsection

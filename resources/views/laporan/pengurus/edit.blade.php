@extends('layouts.app')

@section('title', 'Edit Laporan Pengurus')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    @php
        $labelBulan = $labelBulan ?? $laporanPengurus->label_bulan;
    @endphp

    <div class="d-flex align-items-center mb-4">
        <div class="flex-grow-1">
            <h4 class="fw-bold mb-0"><i class="bx bx-edit me-2 text-primary"></i>Edit Laporan — {{ $labelBulan }}</h4>
            <p class="text-muted mb-0 small">{{ $laporanPengurus->judul ?: 'Tanpa Judul' }}</p>
        </div>
        <a href="{{ route('pengurus.laporan.preview', $laporanPengurus) }}"
           class="btn btn-success" target="_blank">
            <i class="bx bx-slideshow me-1"></i> Preview Presentasi
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="bx bx-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form method="POST" action="{{ route('pengurus.laporan.update', $laporanPengurus) }}" enctype="multipart/form-data">
        @csrf @method('PUT')

        {{-- BAGIAN 1: INFO DASAR --}}
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="bx bx-info-circle me-2 text-primary"></i>Informasi Dasar</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Periode</label>
                        <input type="text" class="form-control" value="{{ $labelBulan }}" readonly>
                    </div>
                    <div class="col-md-6">
                        <label for="judul" class="form-label fw-semibold">Judul Laporan</label>
                        <input type="text" name="judul" id="judul" class="form-control"
                               value="{{ old('judul', $laporanPengurus->judul) }}"
                               placeholder="cth: Laporan Pengurus KBM Sarsel {{ $labelBulan }}">
                    </div>
                    <div class="col-12">
                        <label for="catatan_umum" class="form-label fw-semibold">Catatan Umum / Sambutan</label>
                        <textarea name="catatan_umum" id="catatan_umum" rows="4" class="form-control"
                                  placeholder="Tulis catatan umum, ringkasan, atau sambutan...">{{ old('catatan_umum', $laporanPengurus->catatan_umum) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- BAGIAN 2: KENDALA & SOLUSI --}}
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0"><i class="bx bx-error-circle me-2 text-warning"></i>Kendala &amp; Solusi</h5>
                <button type="button" class="btn btn-sm btn-outline-warning" id="btn-tambah-kendala">
                    <i class="bx bx-plus me-1"></i> Tambah Baris
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered mb-0" id="tabel-kendala">
                        <thead class="table-light">
                            <tr>
                                <th style="width:200px">Paket Kelas</th>
                                <th>Kendala</th>
                                <th>Solusi / Tindak Lanjut</th>
                                <th style="width:50px"></th>
                            </tr>
                        </thead>
                        <tbody id="tbody-kendala">
                            @forelse($laporanPengurus->kendala as $i => $item)
                                <tr class="kendala-row">
                                    <td>
                                        <select name="kendala[{{ $i }}][paket_kelas_id]" class="form-select form-select-sm">
                                            <option value="">-- Umum --</option>
                                            @foreach($paketKelasList as $pk)
                                                <option value="{{ $pk->id }}" {{ $item->paket_kelas_id == $pk->id ? 'selected' : '' }}>
                                                    {{ $pk->nama }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <textarea name="kendala[{{ $i }}][kendala]" class="form-control form-control-sm"
                                                  rows="2" placeholder="Uraikan kendala...">{{ $item->kendala }}</textarea>
                                    </td>
                                    <td>
                                        <textarea name="kendala[{{ $i }}][solusi]" class="form-control form-control-sm"
                                                  rows="2" placeholder="Solusi atau tindak lanjut...">{{ $item->solusi }}</textarea>
                                    </td>
                                    <td class="text-center align-middle">
                                        <button type="button" class="btn btn-sm btn-outline-danger btn-hapus-baris" title="Hapus Baris">
                                            <i class="bx bx-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr id="empty-kendala-row">
                                    <td colspan="4" class="text-center text-muted py-4">
                                        <i class="bx bx-info-circle me-1"></i>Belum ada data kendala &amp; solusi.
                                        <button type="button" class="btn btn-sm btn-outline-warning ms-2" onclick="document.getElementById('btn-tambah-kendala').click()">
                                            <i class="bx bx-plus me-1"></i>Tambah Sekarang
                                        </button>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer text-muted small">
                <i class="bx bx-info-circle me-1"></i>Pilih paket kelas jika kendala spesifik untuk kelas tertentu, atau biarkan "Umum" untuk kendala keseluruhan.
            </div>
        </div>

        {{-- BAGIAN 3: PROGRAM KERJA --}}
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0"><i class="bx bx-task me-2 text-info"></i>Program Kerja</h5>
                <button type="button" class="btn btn-sm btn-outline-info" id="btn-tambah-program">
                    <i class="bx bx-plus me-1"></i> Tambah Program
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered mb-0" id="tabel-program">
                        <thead class="table-light">
                            <tr>
                                <th style="min-width:160px">Nama Program</th>
                                <th style="min-width:200px">Deskripsi</th>
                                <th style="width:130px">Target Bulan</th>
                                <th style="width:120px">Status</th>
                                <th style="min-width:160px">Catatan Evaluasi</th>
                                <th style="width:50px"></th>
                            </tr>
                        </thead>
                        <tbody id="tbody-program">
                            @forelse($laporanPengurus->programKerja as $i => $item)
                                <tr class="program-row">
                                    <td>
                                        <input type="text" name="program[{{ $i }}][nama_program]"
                                               class="form-control form-control-sm"
                                               value="{{ $item->nama_program }}"
                                               placeholder="Nama program...">
                                    </td>
                                    <td>
                                        <textarea name="program[{{ $i }}][deskripsi]"
                                                  class="form-control form-control-sm" rows="2"
                                                  placeholder="Deskripsi singkat...">{{ $item->deskripsi }}</textarea>
                                    </td>
                                    <td>
                                        <select name="program[{{ $i }}][target_bulan]" class="form-select form-select-sm">
                                            @foreach($daftarPilihanBulan as $key => $label)
                                                <option value="{{ $key }}" {{ $item->target_bulan === $key ? 'selected' : '' }}>
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <select name="program[{{ $i }}][status]" class="form-select form-select-sm">
                                            <option value="rencana" {{ $item->status === 'rencana' ? 'selected' : '' }}>Rencana</option>
                                            <option value="berjalan" {{ $item->status === 'berjalan' ? 'selected' : '' }}>Berjalan</option>
                                            <option value="selesai" {{ $item->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                            <option value="batal" {{ $item->status === 'batal' ? 'selected' : '' }}>Batal</option>
                                        </select>
                                    </td>
                                    <td>
                                        <textarea name="program[{{ $i }}][catatan_evaluasi]"
                                                  class="form-control form-control-sm" rows="2"
                                                  placeholder="Catatan evaluasi...">{{ $item->catatan_evaluasi }}</textarea>
                                    </td>
                                    <td class="text-center align-middle">
                                        <button type="button" class="btn btn-sm btn-outline-danger btn-hapus-baris" title="Hapus Baris">
                                            <i class="bx bx-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr id="empty-program-row">
                                    <td colspan="6" class="text-center text-muted py-4">
                                        <i class="bx bx-info-circle me-1"></i>Belum ada rencana program kerja.
                                        <button type="button" class="btn btn-sm btn-outline-info ms-2" onclick="document.getElementById('btn-tambah-program').click()">
                                            <i class="bx bx-plus me-1"></i>Tambah Sekarang
                                        </button>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- BAGIAN 4: DOKUMENTASI FOTO AGENDA KEGIATAN --}}
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="card-title mb-1">
                        <i class="bx bx-camera me-2 text-success"></i>Dokumentasi Foto Agenda Kegiatan
                    </h5>
                    <small class="text-muted">
                        Foto akan ditampilkan di halaman slide terakhir pada presentasi preview.
                    </small>
                </div>
                <button type="button" class="btn btn-sm btn-outline-success" id="btn-tambah-dok">
                    <i class="bx bx-plus me-1"></i> Tambah Foto
                </button>
            </div>
            <div class="card-body">
                {{-- Alert Petunjuk Google Drive --}}
                <div class="alert alert-info py-2 px-3 small d-flex align-items-start mb-3">
                    <i class="bx bx-info-circle fs-5 me-2 mt-1 flex-shrink-0"></i>
                    <div>
                        <strong>Petunjuk Link Google Drive:</strong>
                        <ul class="mb-0 ps-3 mt-1">
                            <li>Pastikan hak akses file di Google Drive diatur ke: <strong>"Siapa saja yang memiliki link" (Anyone with the link)</strong> dengan peran <em>Pelihat (Viewer)</em>.</li>
                            <li>Gunakan link foto/file individual (contoh: <code>https://drive.google.com/file/d/1abc.../view</code>), <strong>bukan link folder</strong>.</li>
                            <li>Anda juga dapat langsung meng-upload file foto dari komputer/HP jika diperlukan.</li>
                        </ul>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered mb-0" id="tabel-dok">
                        <thead class="table-light">
                            <tr>
                                <th style="width:70px" class="text-center">Foto</th>
                                <th style="min-width:180px">Judul Agenda / Kegiatan</th>
                                <th style="min-width:280px">Link Google Drive / URL Foto</th>
                                <th style="min-width:180px">Keterangan / Caption</th>
                                <th style="width:50px"></th>
                            </tr>
                        </thead>
                        <tbody id="tbody-dok">
                            @forelse($laporanPengurus->dokumentasi as $i => $item)
                                <tr class="dok-row">
                                    <td class="text-center align-middle">
                                        @if($item->gambar_url)
                                            <a href="{{ $item->url_foto ?: $item->gambar_url }}" target="_blank" title="Klik untuk membuka link/foto">
                                                <img src="{{ $item->gambar_url }}" alt="Foto"
                                                     referrerpolicy="no-referrer"
                                                     data-proxy="{{ $item->proxy_url }}"
                                                     class="rounded shadow-xs border"
                                                     style="width: 50px; height: 50px; object-fit: cover;"
                                                     onerror="if(this.dataset.proxy && !this.dataset.tried){ this.dataset.tried='1'; this.src=this.dataset.proxy; } else { this.onerror=null; this.src='data:image/svg+xml,<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'50\' height=\'50\'><rect width=\'50\' height=\'50\' fill=\'%23fff3cd\'/><text x=\'50%25\' y=\'50%25\' dominant-baseline=\'middle\' text-anchor=\'middle\' fill=\'%23856404\' font-size=\'8\'>Cek Link</text></svg>'; }">
                                            </a>
                                            @if($item->file_foto)
                                                <input type="hidden" name="dokumentasi[{{ $i }}][existing_file]" value="{{ $item->file_foto }}">
                                            @endif
                                        @else
                                            <span class="avatar avatar-sm bg-label-secondary mx-auto d-flex align-items-center justify-content-center">
                                                <i class="bx bx-image"></i>
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <input type="text" name="dokumentasi[{{ $i }}][judul]"
                                               class="form-control form-control-sm"
                                               value="{{ $item->judul }}"
                                               placeholder="cth: Musyawarah Pengurus...">
                                    </td>
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text"><i class="bx bx-link"></i></span>
                                            <input type="text" name="dokumentasi[{{ $i }}][url_foto]"
                                                   class="form-control form-control-sm input-dok-url"
                                                   value="{{ $item->url_foto }}"
                                                   placeholder="https://drive.google.com/file/d/...">
                                        </div>
                                        <div class="link-feedback text-danger small mt-1 d-none">
                                            <i class="bx bx-error-circle me-1"></i> Ini adalah link folder. Harap gunakan link langsung ke file foto.
                                        </div>
                                        <div class="form-text small mt-1">
                                            Atau upload langsung file (opsional):
                                            <input type="file" name="dokumentasi[{{ $i }}][file]"
                                                   class="form-control form-control-sm mt-1"
                                                   accept="image/*">
                                        </div>
                                    </td>
                                    <td>
                                        <textarea name="dokumentasi[{{ $i }}][keterangan]"
                                                  class="form-control form-control-sm" rows="2"
                                                  placeholder="Keterangan singkat kegiatan...">{{ $item->keterangan }}</textarea>
                                    </td>
                                    <td class="text-center align-middle">
                                        <button type="button" class="btn btn-sm btn-outline-danger btn-hapus-baris" title="Hapus Baris">
                                            <i class="bx bx-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr id="empty-dok-row">
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <i class="bx bx-camera fs-3 d-block mb-1 text-muted"></i>
                                        Belum ada dokumentasi foto kegiatan.
                                        <button type="button" class="btn btn-sm btn-outline-success ms-2" onclick="document.getElementById('btn-tambah-dok').click()">
                                            <i class="bx bx-plus me-1"></i>Tambah Foto Sekarang
                                        </button>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- TOMBOL SIMPAN --}}
        <div class="d-flex gap-2 mb-5">
            <a href="{{ route('pengurus.laporan.index') }}" class="btn btn-outline-secondary btn-lg">
                Kembali
            </a>
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="bx bx-save me-1"></i> Simpan Perubahan
            </button>
        </div>
    </form>
</div>

@push('page-js')
<script>
    // --- Data untuk template baris ---
    const paketKelasOptions = `
        <option value="">-- Umum --</option>
        @foreach($paketKelasList as $pk)
            <option value="{{ $pk->id }}">{{ addslashes($pk->nama) }}</option>
        @endforeach
    `;

    const bulanOptions = `
        @foreach($daftarPilihanBulan as $key => $label)
            <option value="{{ $key }}">{{ addslashes($label) }}</option>
        @endforeach
    `;

    const uid = () => 'row_' + Date.now().toString(36) + '_' + Math.random().toString(36).substring(2, 6);

    // Cek apakah tabel kosong dan tampilkan placeholder
    function periksaTabelKosong() {
        const tbodyKendala = document.getElementById('tbody-kendala');
        if (tbodyKendala && tbodyKendala.querySelectorAll('.kendala-row').length === 0) {
            if (!document.getElementById('empty-kendala-row')) {
                tbodyKendala.innerHTML = `
                    <tr id="empty-kendala-row">
                        <td colspan="4" class="text-center text-muted py-4">
                            <i class="bx bx-info-circle me-1"></i>Belum ada data kendala &amp; solusi.
                            <button type="button" class="btn btn-sm btn-outline-warning ms-2" onclick="document.getElementById('btn-tambah-kendala').click()">
                                <i class="bx bx-plus me-1"></i>Tambah Sekarang
                            </button>
                        </td>
                    </tr>
                `;
            }
        }

        const tbodyProgram = document.getElementById('tbody-program');
        if (tbodyProgram && tbodyProgram.querySelectorAll('.program-row').length === 0) {
            if (!document.getElementById('empty-program-row')) {
                tbodyProgram.innerHTML = `
                    <tr id="empty-program-row">
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="bx bx-info-circle me-1"></i>Belum ada rencana program kerja.
                            <button type="button" class="btn btn-sm btn-outline-info ms-2" onclick="document.getElementById('btn-tambah-program').click()">
                                <i class="bx bx-plus me-1"></i>Tambah Sekarang
                            </button>
                        </td>
                    </tr>
                `;
            }
        }

        const tbodyDok = document.getElementById('tbody-dok');
        if (tbodyDok && tbodyDok.querySelectorAll('.dok-row').length === 0) {
            if (!document.getElementById('empty-dok-row')) {
                tbodyDok.innerHTML = `
                    <tr id="empty-dok-row">
                        <td colspan="5" class="text-center text-muted py-4">
                            <i class="bx bx-camera fs-3 d-block mb-1 text-muted"></i>
                            Belum ada dokumentasi foto kegiatan.
                            <button type="button" class="btn btn-sm btn-outline-success ms-2" onclick="document.getElementById('btn-tambah-dok').click()">
                                <i class="bx bx-plus me-1"></i>Tambah Foto Sekarang
                            </button>
                        </td>
                    </tr>
                `;
            }
        }
    }

    // ---- TAMBAH KENDALA ----
    document.getElementById('btn-tambah-kendala').addEventListener('click', function () {
        const tbody = document.getElementById('tbody-kendala');
        const emptyRow = document.getElementById('empty-kendala-row');
        if (emptyRow) {
            emptyRow.remove();
        }

        const key = uid();
        const tr = document.createElement('tr');
        tr.className = 'kendala-row table-warning-subtle';
        tr.innerHTML = `
            <td>
                <select name="kendala[${key}][paket_kelas_id]" class="form-select form-select-sm">
                    ${paketKelasOptions}
                </select>
            </td>
            <td>
                <textarea name="kendala[${key}][kendala]" class="form-control form-control-sm"
                          rows="2" placeholder="Uraikan kendala..."></textarea>
            </td>
            <td>
                <textarea name="kendala[${key}][solusi]" class="form-control form-control-sm"
                          rows="2" placeholder="Solusi atau tindak lanjut..."></textarea>
            </td>
            <td class="text-center align-middle">
                <button type="button" class="btn btn-sm btn-outline-danger btn-hapus-baris" title="Hapus Baris">
                    <i class="bx bx-trash"></i>
                </button>
            </td>
        `;
        tbody.appendChild(tr);

        // Langsung fokus ke input textarea kendala yang baru
        const textarea = tr.querySelector('textarea[name$="[kendala]"]');
        if (textarea) textarea.focus();
    });

    // ---- TAMBAH PROGRAM KERJA ----
    document.getElementById('btn-tambah-program').addEventListener('click', function () {
        const tbody = document.getElementById('tbody-program');
        const emptyRow = document.getElementById('empty-program-row');
        if (emptyRow) {
            emptyRow.remove();
        }

        const key = uid();
        const tr = document.createElement('tr');
        tr.className = 'program-row table-info-subtle';
        tr.innerHTML = `
            <td>
                <input type="text" name="program[${key}][nama_program]"
                       class="form-control form-control-sm" placeholder="Nama program...">
            </td>
            <td>
                <textarea name="program[${key}][deskripsi]"
                          class="form-control form-control-sm" rows="2" placeholder="Deskripsi singkat..."></textarea>
            </td>
            <td>
                <select name="program[${key}][target_bulan]" class="form-select form-select-sm">
                    ${bulanOptions}
                </select>
            </td>
            <td>
                <select name="program[${key}][status]" class="form-select form-select-sm">
                    <option value="rencana" selected>Rencana</option>
                    <option value="berjalan">Berjalan</option>
                    <option value="selesai">Selesai</option>
                    <option value="batal">Batal</option>
                </select>
            </td>
            <td>
                <textarea name="program[${key}][catatan_evaluasi]"
                          class="form-control form-control-sm" rows="2" placeholder="Catatan evaluasi..."></textarea>
            </td>
            <td class="text-center align-middle">
                <button type="button" class="btn btn-sm btn-outline-danger btn-hapus-baris" title="Hapus Baris">
                    <i class="bx bx-trash"></i>
                </button>
            </td>
        `;
        tbody.appendChild(tr);

        // Langsung fokus ke input nama program yang baru
        const inputNama = tr.querySelector('input[name$="[nama_program]"]');
        if (inputNama) inputNama.focus();
    });

    // ---- TAMBAH DOKUMENTASI FOTO ----
    document.getElementById('btn-tambah-dok').addEventListener('click', function () {
        const tbody = document.getElementById('tbody-dok');
        const emptyRow = document.getElementById('empty-dok-row');
        if (emptyRow) {
            emptyRow.remove();
        }

        const key = uid();
        const tr = document.createElement('tr');
        tr.className = 'dok-row table-success-subtle';
        tr.innerHTML = `
            <td class="text-center align-middle">
                <span class="avatar avatar-sm bg-label-success mx-auto d-flex align-items-center justify-content-center">
                    <i class="bx bx-image-add"></i>
                </span>
            </td>
            <td>
                <input type="text" name="dokumentasi[${key}][judul]"
                       class="form-control form-control-sm" placeholder="cth: Musyawarah Pengurus...">
            </td>
            <td>
                <div class="input-group input-group-sm">
                    <span class="input-group-text"><i class="bx bx-link"></i></span>
                    <input type="text" name="dokumentasi[${key}][url_foto]"
                           class="form-control form-control-sm input-dok-url"
                           placeholder="https://drive.google.com/file/d/...">
                </div>
                <div class="link-feedback text-danger small mt-1 d-none">
                    <i class="bx bx-error-circle me-1"></i> Ini adalah link folder. Harap gunakan link langsung ke file foto.
                </div>
                <div class="form-text small mt-1">
                    Atau upload file lokal (opsional):
                    <input type="file" name="dokumentasi[${key}][file]"
                           class="form-control form-control-sm mt-1"
                           accept="image/*">
                </div>
            </td>
            <td>
                <textarea name="dokumentasi[${key}][keterangan]"
                          class="form-control form-control-sm" rows="2"
                          placeholder="Keterangan / caption kegiatan..."></textarea>
            </td>
            <td class="text-center align-middle">
                <button type="button" class="btn btn-sm btn-outline-danger btn-hapus-baris" title="Hapus Baris">
                    <i class="bx bx-trash"></i>
                </button>
            </td>
        `;
        tbody.appendChild(tr);

        // Langsung fokus ke input judul agenda yang baru
        const inputJudul = tr.querySelector('input[name$="[judul]"]');
        if (inputJudul) inputJudul.focus();
    });

    // Validasi link live (deteksi link folder Drive)
    document.addEventListener('input', function (e) {
        if (e.target && e.target.classList.contains('input-dok-url')) {
            const val = e.target.value.trim();
            const parent = e.target.closest('td');
            if (parent) {
                const feedback = parent.querySelector('.link-feedback');
                if (feedback) {
                    if (val.includes('/folders/') || val.includes('id=folders')) {
                        feedback.classList.remove('d-none');
                    } else {
                        feedback.classList.add('d-none');
                    }
                }
            }
        }
    });

    // ---- HAPUS BARIS ----
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-hapus-baris');
        if (btn) {
            const row = btn.closest('tr');
            if (row) {
                row.remove();
                periksaTabelKosong();
            }
        }
    });
</script>
@endpush
@endsection

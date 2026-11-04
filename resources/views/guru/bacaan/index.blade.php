@extends('layouts.app')

@section('title', 'Simakan & Log Bacaan Generus')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-2 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h5 class="card-title mb-1">
                        <i class="bx bx-book-reader text-primary me-2"></i>Jurnal Simakan Bacaan (Tilawaty & Al-Qur'an)
                    </h5>
                    <p class="text-muted small mb-0">Catat bacaan harian generus dan pantau penderesan yang dilakukan bersama orang tua di rumah.</p>
                </div>
            </div>

            <div class="card-body">
                <!-- Filter & Pencarian -->
                <form action="{{ route('guru.bacaan.index') }}" method="GET" class="row g-2 mb-3">
                    <div class="col-md-4 col-12">
                        <div class="input-group input-group-merge">
                            <span class="input-group-text"><i class="bx bx-search"></i></span>
                            <input type="text" name="cari" class="form-control" placeholder="Cari nama generus atau NISN..." value="{{ request('cari') }}">
                        </div>
                    </div>

                    <div class="col-md-4 col-12">
                        <select name="paket_kelas_id" class="form-select" onchange="this.form.submit()">
                            <option value="">-- Seluruh Paket Kelas (Rombel) --</option>
                            @foreach($paketKelasList as $paket)
                                <option value="{{ $paket->id }}" {{ request('paket_kelas_id') == $paket->id ? 'selected' : '' }}>
                                    {{ $paket->nama }} ({{ $paket->sesi }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 col-12 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-filter-alt me-1"></i> Filter
                        </button>
                        @if(request()->hasAny(['cari', 'paket_kelas_id']))
                            <a href="{{ route('guru.bacaan.index') }}" class="btn btn-outline-secondary">
                                <i class="bx bx-reset me-1"></i> Reset
                            </a>
                        @endif
                    </div>
                </form>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible" role="alert">
                        <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Tampilan Desktop (Tabel) -->
                <div class="table-responsive text-nowrap d-none d-md-block">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 50px;">No</th>
                                <th>Nama Generus</th>
                                <th>Jenjang Kelas</th>
                                <th>Posisi Terakhir</th>
                                <th>Simakan Terakhir</th>
                                <th>Penderesan Rumah</th>
                                <th class="text-center" style="width: 140px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @php $list = $generusList ?? $santriList; @endphp
                            @forelse($list as $index => $santri)
                                @php
                                    $latest = $santri->latestLogBacaan;
                                    $penderesan = $latest?->penderesan;
                                @endphp
                                <tr>
                                    <td>{{ $list->firstItem() + $index }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm me-2">
                                                <span class="avatar-initial rounded-circle {{ $santri->jenis_kelamin == 'L' ? 'bg-label-info' : 'bg-label-danger' }}">
                                                    {{ strtoupper(substr($santri->nama_lengkap, 0, 1)) }}
                                                </span>
                                            </div>
                                            <div>
                                                <span class="fw-bold d-block text-dark">{{ $santri->nama_lengkap }}</span>
                                                <small class="text-muted">NISN: {{ $santri->nisn ?? '-' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-label-primary">
                                            {{ $santri->tingkatKelas?->nama ?? '-' }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($latest)
                                            @if($latest->tipe_bacaan === 'QURAN')
                                                <span class="badge bg-label-success">
                                                    <i class="bx bx-book me-1"></i> {{ $latest->ringkasan_bacaan }}
                                                </span>
                                            @else
                                                <span class="badge bg-label-info">
                                                    <i class="bx bx-book-open me-1"></i> {{ $latest->ringkasan_bacaan }}
                                                </span>
                                            @endif
                                        @else
                                            <span class="badge bg-label-secondary">Belum ada catatan</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($latest)
                                            <div>
                                                <small class="fw-semibold text-dark d-block">
                                                    {{ \Carbon\Carbon::parse($latest->tanggal)->translatedFormat('d M Y') }}
                                                </small>
                                                <span class="badge {{ $latest->status_bacaan === 'LANJUT' ? 'bg-label-success' : ($latest->status_bacaan === 'KHATAM_JILID' ? 'bg-success' : 'bg-label-warning') }}" style="font-size: 0.7rem;">
                                                    {{ $latest->status_bacaan }}
                                                </span>
                                                <small class="text-muted">({{ $latest->nilai_kelancaran }})</small>
                                            </div>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($penderesan)
                                            @if($penderesan->sudah_dideres)
                                                <span class="badge bg-label-success">
                                                    <i class="bx bx-check-double me-1"></i> Sudah Dideres
                                                </span>
                                                @if($penderesan->catatan_wali)
                                                    <small class="d-block text-muted text-truncate" style="max-width: 150px;" title="{{ $penderesan->catatan_wali }}">
                                                        "{{ $penderesan->catatan_wali }}"
                                                    </small>
                                                @endif
                                            @else
                                                <span class="badge bg-label-warning">
                                                    <i class="bx bx-time-five me-1"></i> Belum Dideres
                                                </span>
                                            @endif
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('guru.bacaan.show', $santri->id) }}" class="btn btn-sm btn-primary">
                                            <i class="bx bx-edit me-1"></i> Simak
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        <i class="bx bx-info-circle fs-3 mb-2 d-block"></i>
                                        Tidak ditemukan data generus yang sesuai kriteria pencarian.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Tampilan Mobile (Kartu Generus Ramah Jari) -->
                <div class="d-block d-md-none">
                    @forelse($list as $index => $santri)
                        @php
                            $latest = $santri->latestLogBacaan;
                            $penderesan = $latest?->penderesan;
                        @endphp
                        <div class="mobile-item-card shadow-sm mb-3">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <span class="avatar-initial rounded-circle {{ $santri->jenis_kelamin == 'L' ? 'bg-label-info' : 'bg-label-danger' }}">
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

                            <div class="p-2 bg-lighter rounded small mb-2">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="text-muted">Posisi Bacaan:</span>
                                    @if($latest)
                                        <strong class="text-primary">{{ $latest->ringkasan_bacaan }}</strong>
                                    @else
                                        <span class="text-muted fst-italic">Belum ada catatan</span>
                                    @endif
                                </div>
                                @if($latest)
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="text-muted">Hasil Terakhir:</span>
                                    <div>
                                        <span class="badge {{ $latest->status_bacaan === 'LANJUT' ? 'bg-label-success' : 'bg-label-warning' }}" style="font-size: 0.7rem;">
                                            {{ $latest->status_bacaan }}
                                        </span>
                                        <span class="text-muted">({{ $latest->nilai_kelancaran }})</span>
                                    </div>
                                </div>
                                @endif
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted">Deres Rumah:</span>
                                    @if($penderesan && $penderesan->sudah_dideres)
                                        <span class="badge bg-label-success" style="font-size: 0.7rem;">
                                            <i class="bx bx-check-double me-1"></i>Sudah Dideres
                                        </span>
                                    @else
                                        <span class="badge bg-label-warning" style="font-size: 0.7rem;">
                                            <i class="bx bx-time-five me-1"></i>Belum Dideres
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <a href="{{ route('guru.bacaan.show', $santri->id) }}" class="btn btn-primary w-100 py-2 d-flex align-items-center justify-content-center fw-semibold">
                                <i class="bx bx-edit me-1 fs-5"></i> Buka Lembar Simakan
                            </a>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted">
                            <i class="bx bx-info-circle fs-3 mb-2 d-block"></i>
                            Tidak ditemukan data generus yang sesuai kriteria pencarian.
                        </div>
                    @endforelse
                </div>

                <!-- Paginasi -->
                <div class="d-flex justify-content-end mt-3">
                    {{ $list->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


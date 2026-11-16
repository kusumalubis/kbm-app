@php
    $tanggalLabel = \Carbon\Carbon::parse($kehadiran->tanggal)->translatedFormat('l, d F Y');
    $paketNama = $kehadiran->paketKelas?->nama ?? 'Paket Kelas';
    $confirmText = "Hapus seluruh data presensi {$paketNama} tanggal {$tanggalLabel}? Tindakan ini tidak dapat dibatalkan.";
    $isIconOnly = $iconOnly ?? false;
    $buttonClass = $btnClass ?? ($isIconOnly ? 'btn btn-sm btn-icon btn-outline-danger' : 'btn btn-sm btn-outline-danger');
@endphp

<form action="{{ route('guru.presensi.destroy', $kehadiran->id) }}"
      method="POST"
      class="d-inline"
      data-confirm="{{ $confirmText }}"
      onsubmit="return confirm(this.dataset.confirm)">
    @csrf
    @method('DELETE')
    <input type="hidden" name="redirect_to" value="{{ $redirectTo ?? 'rekap' }}">
    <button type="submit"
            class="{{ $buttonClass }}"
            title="Hapus Presensi Tanggal {{ $tanggalLabel }}">
        <i class="bx bx-trash {{ $isIconOnly ? 'fs-5' : 'me-1' }}"></i>@unless($isIconOnly) {{ $label ?? 'Hapus' }} @endunless
    </button>
</form>

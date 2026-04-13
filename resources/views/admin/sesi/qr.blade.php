@extends('layouts.app')
@section('title', 'QR Code Sesi')

@section('content')
<div class="page-header">
  <a href="{{ route('admin.sesis.index') }}" class="btn btn-outline btn-sm" style="margin-bottom:16px;">
    ← Kembali
  </a>
  <div class="page-title">QR <span>CODE</span></div>
  <div class="page-sub">Bagikan ke coach untuk absensi</div>
</div>

<div style="max-width:480px;margin:0 auto;">
  <div class="card" style="text-align:center;">

    {{-- INFO SESI --}}
    <div style="margin-bottom:24px;">
      <div style="font-family:var(--font-head);font-size:22px;font-weight:700;">
        {{ $sesi->coach->nama }}
      </div>
      <div class="text-muted">{{ $sesi->lokasi->nama }}</div>
      <div class="text-muted">{{ $sesi->waktu_sesi->format('l, d F Y — H:i') }}</div>
    </div>

    {{-- QR CODE --}}
    <div style="display:flex;justify-content:center;margin-bottom:20px;">
      <div style="background:#fff;padding:16px;border-radius:12px;display:inline-block;">
        {!! $qrCode !!}
      </div>
    </div>

    {{-- STATUS --}}
    @if($sesi->selesai)
      <div class="badge badge-green" style="font-size:13px;padding:8px 20px;">✓ Sudah Diabsen</div>
    @elseif($sesi->sudahKadaluarsa())
      <div class="badge badge-red" style="font-size:13px;padding:8px 20px;">⏰ QR Kadaluarsa</div>
    @else
      <div class="badge badge-orange" style="font-size:13px;padding:8px 20px;">
        ⏱ Aktif hingga {{ $sesi->expire_at->format('H:i') }}
      </div>
    @endif

    <hr class="divider">

    {{-- LINK --}}
    <div class="form-group">
      <label>Link Absensi (kirim ke coach)</label>
      <input type="text" id="scan-link" value="{{ $url }}" readonly
             style="font-size:12px;cursor:pointer;" onclick="this.select()">
    </div>

    <div class="flex gap-8" style="justify-content:center;flex-wrap:wrap;">
      <button class="btn btn-outline btn-sm" onclick="copyLink()">🔗 Salin Link</button>
      <a href="{{ $url }}" target="_blank" class="btn btn-outline btn-sm">🔍 Coba Link</a>
      <a href="{{ route('admin.sesis.index') }}" class="btn btn-primary btn-sm">+ Buat Sesi Baru</a>
    </div>

    {{-- DETAIL --}}
    <div style="margin-top:24px;background:var(--surface2);border-radius:8px;padding:16px;text-align:left;">
      <div class="card-title" style="margin-bottom:12px;">Detail Sesi</div>
      <div class="flex justify-between" style="padding:6px 0;border-bottom:1px solid var(--border);">
        <span class="text-muted">Toleransi telat</span>
        <span>{{ $sesi->toleransi_menit }} menit</span>
      </div>
      <div class="flex justify-between" style="padding:6px 0;border-bottom:1px solid var(--border);">
        <span class="text-muted">Radius lokasi</span>
        <span>{{ $sesi->lokasi->radius_meter }} meter</span>
      </div>
      <div class="flex justify-between" style="padding:6px 0;">
        <span class="text-muted">QR kadaluarsa</span>
        <span>{{ $sesi->expire_at->format('d M Y H:i') }}</span>
      </div>
    </div>

  </div>
</div>
@endsection

@push('scripts')
<script>
function copyLink() {
  const input = document.getElementById('scan-link');
  input.select();
  navigator.clipboard?.writeText(input.value).then(() => {
    alert('Link berhasil disalin!');
  });
}
</script>
@endpush

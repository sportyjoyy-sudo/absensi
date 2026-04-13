@extends('layouts.app')
@section('title', 'Lokasi Latihan')

@section('content')
<div class="page-header">
  <div class="page-title">LOKASI <span>LATIHAN</span></div>
  <div class="page-sub">Kelola titik koordinat lapangan</div>
</div>

<div class="grid-2" style="align-items:start;">

  {{-- FORM --}}
  <div class="card">
    <div class="card-title">Tambah Lokasi Baru</div>
    <form action="{{ route('admin.lokasis.store') }}" method="POST">
      @csrf
      <div class="form-group">
        <label>Nama Tempat</label>
        <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Contoh: Lapangan Utama" required>
        @error('nama')<div class="field-error">{{ $message }}</div>@enderror
      </div>
      <div class="grid-2" style="gap:12px;">
        <div class="form-group">
          <label>Latitude</label>
          <input type="number" name="latitude" id="inp-lat" value="{{ old('latitude') }}"
                 placeholder="-6.200000" step="0.000001" required>
          @error('latitude')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label>Longitude</label>
          <input type="number" name="longitude" id="inp-lng" value="{{ old('longitude') }}"
                 placeholder="106.816666" step="0.000001" required>
          @error('longitude')<div class="field-error">{{ $message }}</div>@enderror
        </div>
      </div>
      <div class="form-group">
        <label>Radius Toleransi (meter)</label>
        <input type="number" name="radius_meter" value="{{ old('radius_meter', 100) }}" min="20" max="500" required>
        @error('radius_meter')<div class="field-error">{{ $message }}</div>@enderror
      </div>
      <div class="flex gap-8">
        <button type="button" class="btn btn-outline" onclick="ambilLokasi()" style="flex:1;justify-content:center;">
          📍 Pakai Lokasi Saya
        </button>
        <button type="submit" class="btn btn-primary" style="flex:1;justify-content:center;">+ Tambah</button>
      </div>
      <div id="geo-status" style="display:none;margin-top:12px;font-size:13px;color:var(--muted);"></div>
    </form>
  </div>

  {{-- TABLE --}}
  <div class="card">
    <div class="card-title">Daftar Lokasi</div>
    @if($lokasis->count())
      <div class="table-wrap">
        <table>
          <thead>
            <tr><th>Nama</th><th>Koordinat</th><th>Radius</th><th></th></tr>
          </thead>
          <tbody>
            @foreach($lokasis as $lok)
            <tr>
              <td style="font-weight:500;">{{ $lok->nama }}</td>
              <td class="text-muted" style="font-size:12px;">
                {{ number_format($lok->latitude, 5) }},<br>{{ number_format($lok->longitude, 5) }}
              </td>
              <td><span class="badge badge-orange">{{ $lok->radius_meter }}m</span></td>
              <td>
                <form action="{{ route('admin.lokasis.destroy', $lok->id) }}" method="POST"
                      onsubmit="return confirm('Hapus lokasi {{ $lok->nama }}?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm">✕</button>
                </form>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @else
      <div class="empty-state">
        <div class="empty-icon">📍</div>
        <div>Belum ada lokasi terdaftar</div>
      </div>
    @endif
  </div>

</div>
@endsection

@push('scripts')
<script>
function ambilLokasi() {
  const status = document.getElementById('geo-status');
  status.style.display = 'block';
  status.textContent = '⏳ Mengambil lokasi GPS...';
  if (!navigator.geolocation) {
    status.textContent = '❌ Browser tidak mendukung GPS.'; return;
  }
  navigator.geolocation.getCurrentPosition(pos => {
    document.getElementById('inp-lat').value = pos.coords.latitude.toFixed(6);
    document.getElementById('inp-lng').value = pos.coords.longitude.toFixed(6);
    status.textContent = '✓ Koordinat berhasil diambil!';
    status.style.color = 'var(--green)';
  }, () => {
    status.textContent = '❌ Gagal. Izinkan akses lokasi di browser.';
    status.style.color = 'var(--red)';
  });
}
</script>
@endpush

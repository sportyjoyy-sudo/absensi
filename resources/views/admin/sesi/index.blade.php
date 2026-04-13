@extends('layouts.app')
@section('title', 'Sesi Latihan')

@section('content')
<div class="page-header flex items-center justify-between">
  <div>
    <div class="page-title">SESI <span>LATIHAN</span></div>
    <div class="page-sub">Generate QR Code untuk absensi coach</div>
  </div>
</div>

<div class="grid-2" style="align-items:start;">

  {{-- FORM BUAT SESI --}}
  <div class="card">
    <div class="card-title">Generate QR Sesi Baru</div>
    <form action="{{ route('admin.sesis.store') }}" method="POST">
      @csrf
      <div class="form-group">
        <label>Pilih Coach</label>
        <select name="coach_id" required>
          <option value="">— Pilih Coach —</option>
          @foreach($coaches as $coach)
            <option value="{{ $coach->id }}" {{ old('coach_id') == $coach->id ? 'selected' : '' }}>
              {{ $coach->nama }}
            </option>
          @endforeach
        </select>
        @error('coach_id')<div class="field-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-group">
        <label>Lokasi Latihan</label>
        <select name="lokasi_id" required>
          <option value="">— Pilih Lokasi —</option>
          @foreach($lokasis as $lok)
            <option value="{{ $lok->id }}" {{ old('lokasi_id') == $lok->id ? 'selected' : '' }}>
              {{ $lok->nama }} (radius {{ $lok->radius_meter }}m)
            </option>
          @endforeach
        </select>
        @error('lokasi_id')<div class="field-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-group">
        <label>Tanggal & Waktu Sesi</label>
        <input type="datetime-local" name="waktu_sesi"
               value="{{ old('waktu_sesi', now()->format('Y-m-d\TH:i')) }}" required>
        @error('waktu_sesi')<div class="field-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-group">
        <label>Toleransi Keterlambatan (menit)</label>
        <input type="number" name="toleransi_menit" value="{{ old('toleransi_menit', 15) }}"
               min="0" max="60" required>
        @error('toleransi_menit')<div class="field-error">{{ $message }}</div>@enderror
      </div>

      <button type="submit" class="btn btn-primary btn-block">⚡ Generate QR Code</button>
    </form>
  </div>

  {{-- DAFTAR SESI --}}
  <div class="card">
    <div class="card-title">Sesi Terbaru</div>
    @if($sesis->count())
      <div class="table-wrap">
        <table>
          <thead>
            <tr><th>Coach</th><th>Lokasi</th><th>Waktu</th><th>Status</th><th></th></tr>
          </thead>
          <tbody>
            @foreach($sesis as $sesi)
            <tr>
              <td>{{ $sesi->coach->nama }}</td>
              <td>{{ $sesi->lokasi->nama }}</td>
              <td>{{ $sesi->waktu_sesi->format('d M H:i') }}</td>
              <td>
                @if($sesi->selesai)
                  <span class="badge badge-green">Selesai</span>
                @elseif($sesi->sudahKadaluarsa())
                  <span class="badge badge-red">Kadaluarsa</span>
                @else
                  <span class="badge badge-orange">Aktif</span>
                @endif
              </td>
              <td>
                <div class="flex gap-8">
                  <a href="{{ route('admin.sesis.qr', $sesi->id) }}" class="btn btn-outline btn-sm">QR</a>
                  <form action="{{ route('admin.sesis.destroy', $sesi->id) }}" method="POST"
                        onsubmit="return confirm('Hapus sesi ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">✕</button>
                  </form>
                </div>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div class="mt-16">{{ $sesis->links() }}</div>
    @else
      <div class="empty-state">
        <div class="empty-icon">📋</div>
        <div>Belum ada sesi dibuat</div>
      </div>
    @endif
  </div>

</div>
@endsection

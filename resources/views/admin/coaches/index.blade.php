@extends('layouts.app')
@section('title', 'Data Coach')

@section('content')
<div class="page-header flex items-center justify-between">
  <div>
    <div class="page-title">DATA <span>COACH</span></div>
    <div class="page-sub">Kelola daftar pelatih klub</div>
  </div>
</div>

<div class="grid-2" style="align-items:start;">

  {{-- FORM --}}
  <div class="card">
    <div class="card-title">Tambah Coach Baru</div>
    <form action="{{ route('admin.coaches.store') }}" method="POST">
      @csrf
      <div class="form-group">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Contoh: Budi Santoso" required>
        @error('nama')<div class="field-error">{{ $message }}</div>@enderror
      </div>
      <div class="form-group">
        <label>Nomor HP / WhatsApp</label>
        <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="08xx-xxxx-xxxx">
        @error('no_hp')<div class="field-error">{{ $message }}</div>@enderror
      </div>
      <div class="form-group">
        <label>Status</label>
        <select name="aktif">
          <option value="1" {{ old('aktif', '1') == '1' ? 'selected' : '' }}>Aktif</option>
          <option value="0" {{ old('aktif') == '0' ? 'selected' : '' }}>Nonaktif</option>
        </select>
      </div>
      <button type="submit" class="btn btn-primary btn-block">+ Tambah Coach</button>
    </form>
  </div>

  {{-- TABLE --}}
  <div class="card">
    <div class="card-title">Daftar Coach ({{ $coaches->total() }})</div>
    @if($coaches->count())
      <div class="table-wrap">
        <table>
          <thead>
            <tr><th>Nama</th><th>No HP</th><th>Kehadiran</th><th>Status</th><th></th></tr>
          </thead>
          <tbody>
            @foreach($coaches as $coach)
            <tr>
              <td style="font-weight:500;">{{ $coach->nama }}</td>
              <td class="text-muted">{{ $coach->no_hp ?: '—' }}</td>
              <td>
                <div class="flex items-center gap-8">
                  <div class="progress-bar" style="width:80px;">
                    <div class="progress-fill {{ $coach->persentaseKehadiran() >= 80 ? 'green' : '' }}"
                         style="width:{{ $coach->persentaseKehadiran() }}%"></div>
                  </div>
                  <span class="text-muted" style="font-size:12px;">{{ $coach->persentaseKehadiran() }}%</span>
                </div>
              </td>
              <td>
                <span class="badge {{ $coach->aktif ? 'badge-green' : 'badge-red' }}">
                  {{ $coach->aktif ? 'Aktif' : 'Nonaktif' }}
                </span>
              </td>
              <td>
                <form action="{{ route('admin.coaches.destroy', $coach->id) }}" method="POST"
                      onsubmit="return confirm('Hapus coach {{ $coach->nama }}?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm">✕</button>
                </form>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div class="mt-16">{{ $coaches->links() }}</div>
    @else
      <div class="empty-state">
        <div class="empty-icon">👤</div>
        <div>Belum ada coach terdaftar</div>
      </div>
    @endif
  </div>

</div>
@endsection

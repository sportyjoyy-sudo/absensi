@extends('layouts.app')
@section('title', 'Rekap Absensi')

@section('content')
<div class="page-header flex items-center justify-between">
  <div>
    <div class="page-title">REKAP <span>ABSENSI</span></div>
    <div class="page-sub">Statistik kehadiran coach</div>
  </div>
  <a href="{{ route('admin.rekap.export') }}" class="btn btn-outline">⬇ Export CSV</a>
</div>

{{-- STATS --}}
<div class="grid-4" style="margin-bottom:20px;">
  <div class="stat-card green">
    <div class="stat-label">Total Hadir</div>
    <div class="stat-value" style="color:var(--green);">{{ $totalHadir }}</div>
    <div class="stat-sub">sesi tercatat</div>
  </div>
  <div class="stat-card yellow">
    <div class="stat-label">Terlambat</div>
    <div class="stat-value" style="color:var(--yellow);">{{ $totalTerlambat }}</div>
    <div class="stat-sub">sesi telat masuk</div>
  </div>
  <div class="stat-card red">
    <div class="stat-label">Sesi Terlewat</div>
    <div class="stat-value" style="color:var(--red);">{{ $totalTerlewat }}</div>
    <div class="stat-sub">tanpa absensi</div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Tingkat Kehadiran</div>
    <div class="stat-value">{{ $persentaseKeseluruhan }}%</div>
    <div class="stat-sub">keseluruhan</div>
  </div>
</div>

{{-- PER COACH --}}
<div class="card" style="margin-bottom:20px;">
  <div class="card-title">Kehadiran per Coach</div>
  @if($perCoach->count())
    @foreach($perCoach as $item)
    <div style="margin-bottom:20px;">
      <div class="flex items-center justify-between" style="margin-bottom:6px;">
        <div style="font-weight:500;">{{ $item->coach->nama }}</div>
        <div class="text-muted" style="font-size:13px;">
          {{ $item->hadir + $item->terlambat }}/{{ $item->total }} hadir
          @if($item->terlambat > 0)
            · <span style="color:var(--yellow);">{{ $item->terlambat }}× telat</span>
          @endif
        </div>
      </div>
      <div class="progress-bar">
        <div class="progress-fill {{ $item->persen >= 80 ? 'green' : '' }}"
             style="width:{{ $item->persen }}%"></div>
      </div>
      <div style="font-size:12px;color:var(--muted);margin-top:3px;">{{ $item->persen }}% kehadiran</div>
    </div>
    @endforeach
  @else
    <div class="empty-state">
      <div class="empty-icon">👤</div>
      <div>Belum ada data absensi</div>
    </div>
  @endif
</div>

{{-- LOG TABLE --}}
<div class="card">
  <div class="card-title">Log Absensi</div>

  {{-- Filter --}}
  <form method="GET" action="{{ route('admin.rekap.index') }}" style="margin-bottom:20px;">
    <div class="grid-2" style="gap:12px;">
      <div>
        <label>Filter Coach</label>
        <select name="coach_id" onchange="this.form.submit()">
          <option value="">Semua Coach</option>
          @foreach($coaches as $c)
            <option value="{{ $c->id }}" {{ request('coach_id') == $c->id ? 'selected' : '' }}>
              {{ $c->nama }}
            </option>
          @endforeach
        </select>
      </div>
      <div>
        <label>Filter Status</label>
        <select name="status" onchange="this.form.submit()">
          <option value="">Semua Status</option>
          <option value="HADIR" {{ request('status') == 'HADIR' ? 'selected' : '' }}>Hadir</option>
          <option value="TERLAMBAT" {{ request('status') == 'TERLAMBAT' ? 'selected' : '' }}>Terlambat</option>
        </select>
      </div>
    </div>
  </form>

  @if($logs->count())
    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>Coach</th><th>Lokasi</th><th>Waktu Sesi</th><th>Check-in</th><th>Status</th><th>Jarak</th></tr>
        </thead>
        <tbody>
          @foreach($logs as $log)
          <tr>
            <td style="font-weight:500;">{{ $log->coach->nama }}</td>
            <td>{{ $log->sesi->lokasi->nama }}</td>
            <td>{{ $log->sesi->waktu_sesi->format('d M Y H:i') }}</td>
            <td>{{ $log->checkin_at->format('d M Y H:i') }}</td>
            <td>
              <span class="badge {{ $log->status === 'HADIR' ? 'badge-green' : 'badge-yellow' }}">
                {{ $log->status }}
              </span>
            </td>
            <td class="text-muted">{{ $log->jarak_meter }}m</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="mt-16">{{ $logs->links() }}</div>
  @else
    <div class="empty-state">
      <div class="empty-icon">📊</div>
      <div>Belum ada log absensi</div>
    </div>
  @endif
</div>
@endsection

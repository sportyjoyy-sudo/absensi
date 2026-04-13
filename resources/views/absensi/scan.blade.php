<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AtletiQ — Absensi</title>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;900&family=Barlow:wght@400;500&display=swap" rel="stylesheet">
<style>
:root{--bg:#0a0e1a;--surface:#111827;--surface2:#1a2233;--border:#1f2d45;
  --accent:#f97316;--green:#22c55e;--red:#ef4444;--yellow:#eab308;
  --text:#f1f5f9;--muted:#64748b;
  --font-head:'Barlow Condensed',sans-serif;--font-body:'Barlow',sans-serif;}
*{margin:0;padding:0;box-sizing:border-box;}
body{background:var(--bg);color:var(--text);font-family:var(--font-body);
  min-height:100vh;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:24px;}
.logo{font-family:var(--font-head);font-size:24px;font-weight:900;letter-spacing:2px;
  color:var(--accent);margin-bottom:32px;}
.logo span{color:var(--text);}
.card{background:var(--surface);border:1px solid var(--border);border-radius:16px;
  padding:32px 28px;width:100%;max-width:420px;text-align:center;}
.coach-name{font-family:var(--font-head);font-size:32px;font-weight:900;margin-bottom:4px;}
.coach-name span{color:var(--accent);}
.info-row{display:flex;justify-content:space-between;padding:10px 0;
  border-bottom:1px solid var(--border);font-size:14px;}
.info-row:last-of-type{border-bottom:none;}
.label{color:var(--muted);}
.status-box{display:flex;align-items:center;gap:10px;padding:14px 18px;
  border-radius:10px;margin:20px 0;font-weight:500;font-size:14px;}
.status-box.checking{background:rgba(234,179,8,.1);color:var(--yellow);border:1px solid rgba(234,179,8,.2);}
.status-box.ok{background:rgba(34,197,94,.1);color:var(--green);border:1px solid rgba(34,197,94,.2);}
.status-box.fail{background:rgba(239,68,68,.1);color:var(--red);border:1px solid rgba(239,68,68,.2);}
.btn{display:flex;align-items:center;justify-content:center;gap:8px;width:100%;
  padding:14px;border-radius:10px;font-family:var(--font-head);font-size:16px;
  font-weight:700;letter-spacing:1px;text-transform:uppercase;cursor:pointer;border:none;
  transition:all .2s;margin-top:16px;}
.btn-primary{background:var(--accent);color:#fff;}
.btn-primary:hover{background:#fb923c;}
.btn-primary:disabled{background:var(--muted);cursor:not-allowed;}
.result-icon{font-size:72px;margin-bottom:12px;animation:pop .5s cubic-bezier(.175,.885,.32,1.275);}
@keyframes pop{from{transform:scale(0)}to{transform:scale(1)}}
.result-title{font-family:var(--font-head);font-size:32px;font-weight:900;margin-bottom:8px;}
.badge{display:inline-block;padding:6px 16px;border-radius:20px;font-size:13px;
  font-weight:600;letter-spacing:.5px;text-transform:uppercase;margin:8px 0;}
.badge-green{background:rgba(34,197,94,.15);color:var(--green);}
.badge-yellow{background:rgba(234,179,8,.15);color:var(--yellow);}
</style>
</head>
<body>

<div class="logo">ATLETI<span>Q</span></div>

<div class="card">

  {{-- STEP 1: INFO SESI --}}
  <div id="step-info">
    <div class="coach-name">{{ $sesi->coach->nama }}</div>
    <div style="color:var(--muted);font-size:14px;margin-bottom:24px;">Konfirmasi kehadiran Anda</div>

    <div style="background:var(--surface2);border-radius:10px;padding:4px 16px;margin-bottom:8px;">
      <div class="info-row">
        <span class="label">Lokasi</span>
        <span>{{ $sesi->lokasi->nama }}</span>
      </div>
      <div class="info-row">
        <span class="label">Waktu Sesi</span>
        <span>{{ $sesi->waktu_sesi->format('H:i') }}</span>
      </div>
      <div class="info-row">
        <span class="label">Toleransi Telat</span>
        <span>{{ $sesi->toleransi_menit }} menit</span>
      </div>
      <div class="info-row">
        <span class="label">Radius Lokasi</span>
        <span>{{ $sesi->lokasi->radius_meter }} meter</span>
      </div>
    </div>

    <div id="loc-status" class="status-box checking" style="display:none;">
      <span id="loc-icon">⏳</span>
      <span id="loc-text">Mengambil lokasi GPS...</span>
    </div>

    <button class="btn btn-primary" id="btn-absen" onclick="mulaiAbsen()">
      📍 Verifikasi Lokasi & Absen
    </button>
  </div>

  {{-- STEP 2: RESULT --}}
  <div id="step-result" style="display:none;"></div>

</div>

<script>
const SESI_TOKEN = '{{ $sesi->qr_token }}';

function mulaiAbsen() {
  const btn = document.getElementById('btn-absen');
  btn.disabled = true;
  btn.textContent = '⏳ Mengambil GPS...';

  const locStatus = document.getElementById('loc-status');
  locStatus.style.display = 'flex';

  if (!navigator.geolocation) {
    showError('Browser tidak mendukung GPS.');
    return;
  }

  navigator.geolocation.getCurrentPosition(
    pos => kirimAbsen(pos.coords.latitude, pos.coords.longitude),
    err => {
      showError('Akses lokasi ditolak. Izinkan GPS di browser Anda lalu coba lagi.');
      btn.disabled = false;
      btn.textContent = '📍 Verifikasi Lokasi & Absen';
    },
    { enableHighAccuracy: true, timeout: 12000 }
  );
}

async function kirimAbsen(lat, lng) {
  document.getElementById('loc-icon').textContent = '📡';
  document.getElementById('loc-text').textContent = 'Memverifikasi lokasi...';

  try {
    const res = await fetch(`/absensi/checkin/${SESI_TOKEN}`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
      },
      body: JSON.stringify({ latitude: lat, longitude: lng })
    });

    const data = await res.json();

    if (!res.ok) {
      if (data.jarak) {
        showDiluarLokasi(data);
      } else {
        showError(data.error || 'Terjadi kesalahan.');
      }
      return;
    }

    showSuccess(data);

  } catch (e) {
    showError('Gagal terhubung ke server. Periksa koneksi internet Anda.');
  }
}

function showSuccess(data) {
  document.getElementById('step-info').style.display = 'none';
  const el = document.getElementById('step-result');
  el.style.display = 'block';
  const isHadir = data.status === 'HADIR';
  el.innerHTML = `
    <div class="result-icon">${isHadir ? '✅' : '⚠️'}</div>
    <div class="result-title" style="color:${isHadir ? 'var(--green)' : 'var(--yellow)'}">
      ${isHadir ? 'ABSENSI DITERIMA' : 'TERLAMBAT'}
    </div>
    <div class="badge ${isHadir ? 'badge-green' : 'badge-yellow'}">
      ${isHadir ? '✓ HADIR TEPAT WAKTU' : `⚠ TELAT ${data.diff_menit} MENIT`}
    </div>
    <div style="background:var(--surface2);border-radius:10px;padding:4px 16px;margin-top:20px;text-align:left;">
      <div class="info-row"><span class="label">Check-in pukul</span><span>${data.checkin_at}</span></div>
      <div class="info-row"><span class="label">Jarak dari lokasi</span><span>${data.jarak}m</span></div>
      <div class="info-row"><span class="label">Status</span>
        <span style="color:${isHadir ? 'var(--green)' : 'var(--yellow)'};">${data.status}</span>
      </div>
    </div>
    <p style="font-size:13px;color:var(--muted);margin-top:16px;">Absensi berhasil dicatat. Selamat berlatih! 💪</p>
  `;
}

function showDiluarLokasi(data) {
  document.getElementById('step-info').style.display = 'none';
  const el = document.getElementById('step-result');
  el.style.display = 'block';
  el.innerHTML = `
    <div class="result-icon">📍</div>
    <div class="result-title" style="color:var(--red);">DILUAR LOKASI</div>
    <div class="status-box fail" style="text-align:left;">
      ❌ Anda berada <strong>${data.jarak}m</strong> dari ${data.lokasi}
    </div>
    <p style="color:var(--muted);font-size:14px;">Jarak maksimal: <strong style="color:var(--text);">${data.required}m</strong></p>
    <p style="color:var(--muted);font-size:13px;margin-top:8px;">Pastikan Anda sudah berada di lapangan latihan sebelum absen.</p>
    <button class="btn btn-primary" onclick="location.reload()">↩ Coba Lagi</button>
  `;
}

function showError(msg) {
  const locStatus = document.getElementById('loc-status');
  locStatus.className = 'status-box fail';
  locStatus.style.display = 'flex';
  document.getElementById('loc-icon').textContent = '❌';
  document.getElementById('loc-text').textContent = msg;
  const btn = document.getElementById('btn-absen');
  btn.disabled = false;
  btn.textContent = '📍 Verifikasi Lokasi & Absen';
}
</script>
</body>
</html>

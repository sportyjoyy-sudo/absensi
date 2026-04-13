<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AtletiQ — Sistem Absensi Klub</title>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;900&family=Barlow:wght@300;400;500&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<style>
  :root {
    --bg: #0a0e1a;
    --surface: #111827;
    --surface2: #1a2233;
    --border: #1f2d45;
    --accent: #f97316;
    --accent2: #fb923c;
    --green: #22c55e;
    --red: #ef4444;
    --yellow: #eab308;
    --text: #f1f5f9;
    --muted: #64748b;
    --font-head: 'Barlow Condensed', sans-serif;
    --font-body: 'Barlow', sans-serif;
  }

  * { margin: 0; padding: 0; box-sizing: border-box; }

  body {
    background: var(--bg);
    color: var(--text);
    font-family: var(--font-body);
    min-height: 100vh;
    overflow-x: hidden;
  }

  /* Diagonal bg accent */
  body::before {
    content: '';
    position: fixed;
    top: -200px; right: -200px;
    width: 600px; height: 600px;
    background: radial-gradient(circle, rgba(249,115,22,0.08) 0%, transparent 70%);
    pointer-events: none;
    z-index: 0;
  }

  /* ===== NAV ===== */
  nav {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 18px 32px;
    border-bottom: 1px solid var(--border);
    background: rgba(10,14,26,0.9);
    backdrop-filter: blur(12px);
    position: sticky; top: 0; z-index: 100;
  }

  .logo {
    font-family: var(--font-head);
    font-size: 28px;
    font-weight: 900;
    letter-spacing: 2px;
    color: var(--accent);
  }
  .logo span { color: var(--text); }

  .nav-tabs { display: flex; gap: 4px; }
  .tab-btn {
    padding: 8px 20px;
    border: 1px solid transparent;
    border-radius: 6px;
    cursor: pointer;
    font-family: var(--font-head);
    font-size: 14px;
    font-weight: 600;
    letter-spacing: 1px;
    text-transform: uppercase;
    transition: all 0.2s;
    background: transparent;
    color: var(--muted);
  }
  .tab-btn.active {
    background: var(--accent);
    color: white;
    border-color: var(--accent);
  }
  .tab-btn:hover:not(.active) {
    border-color: var(--border);
    color: var(--text);
  }

  /* ===== LAYOUT ===== */
  .container { max-width: 1100px; margin: 0 auto; padding: 32px 24px; position: relative; z-index: 1; }

  .page { display: none; }
  .page.active { display: block; animation: fadeUp 0.3s ease; }

  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(16px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  /* ===== SECTION TITLE ===== */
  .section-title {
    font-family: var(--font-head);
    font-size: 42px;
    font-weight: 900;
    letter-spacing: 1px;
    line-height: 1;
    margin-bottom: 6px;
  }
  .section-title span { color: var(--accent); }
  .section-sub { color: var(--muted); font-size: 15px; margin-bottom: 32px; }

  /* ===== CARDS ===== */
  .card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 24px;
  }
  .card-title {
    font-family: var(--font-head);
    font-size: 18px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: var(--muted);
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .card-title::before {
    content: '';
    width: 3px; height: 16px;
    background: var(--accent);
    border-radius: 2px;
  }

  /* ===== GRID ===== */
  .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
  .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }

  @media (max-width: 700px) {
    .grid-2, .grid-3 { grid-template-columns: 1fr; }
    .section-title { font-size: 32px; }
  }

  /* ===== FORM ===== */
  label {
    display: block;
    font-size: 12px;
    font-weight: 500;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: var(--muted);
    margin-bottom: 6px;
  }
  input, select, textarea {
    width: 100%;
    background: var(--surface2);
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 10px 14px;
    color: var(--text);
    font-family: var(--font-body);
    font-size: 15px;
    outline: none;
    transition: border-color 0.2s;
    margin-bottom: 16px;
  }
  input:focus, select:focus { border-color: var(--accent); }
  select option { background: var(--surface2); }

  .btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 24px;
    border-radius: 8px;
    font-family: var(--font-head);
    font-size: 15px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
    cursor: pointer;
    border: none;
    transition: all 0.2s;
  }
  .btn-primary { background: var(--accent); color: white; }
  .btn-primary:hover { background: var(--accent2); transform: translateY(-1px); }
  .btn-outline {
    background: transparent;
    color: var(--accent);
    border: 1px solid var(--accent);
  }
  .btn-outline:hover { background: rgba(249,115,22,0.1); }
  .btn-danger { background: var(--red); color: white; }
  .btn-sm { padding: 6px 14px; font-size: 12px; }

  /* ===== QR AREA ===== */
  .qr-box {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 16px;
    padding: 32px;
    background: var(--surface2);
    border: 1px dashed var(--border);
    border-radius: 12px;
    text-align: center;
  }
  #qr-output { display: none; }
  #qr-output canvas, #qr-output img {
    border-radius: 8px;
    padding: 12px;
    background: white;
  }
  .qr-placeholder {
    width: 160px; height: 160px;
    border: 2px dashed var(--border);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--muted);
    font-size: 40px;
  }

  /* ===== STATS ===== */
  .stat-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 20px;
    position: relative;
    overflow: hidden;
  }
  .stat-card::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0;
    width: 100%; height: 3px;
    background: var(--accent);
  }
  .stat-card.green::after { background: var(--green); }
  .stat-card.red::after { background: var(--red); }
  .stat-card.yellow::after { background: var(--yellow); }

  .stat-label {
    font-size: 11px;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: var(--muted);
    margin-bottom: 8px;
  }
  .stat-value {
    font-family: var(--font-head);
    font-size: 40px;
    font-weight: 900;
    line-height: 1;
  }
  .stat-sub { font-size: 12px; color: var(--muted); margin-top: 4px; }

  /* ===== TABLE ===== */
  .table-wrap { overflow-x: auto; }
  table { width: 100%; border-collapse: collapse; font-size: 14px; }
  th {
    font-family: var(--font-head);
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: var(--muted);
    padding: 10px 14px;
    text-align: left;
    border-bottom: 1px solid var(--border);
  }
  td {
    padding: 12px 14px;
    border-bottom: 1px solid rgba(31,45,69,0.5);
    vertical-align: middle;
  }
  tr:last-child td { border-bottom: none; }
  tr:hover td { background: rgba(249,115,22,0.04); }

  /* ===== BADGE ===== */
  .badge {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.5px;
    text-transform: uppercase;
  }
  .badge-green { background: rgba(34,197,94,0.15); color: var(--green); }
  .badge-red { background: rgba(239,68,68,0.15); color: var(--red); }
  .badge-yellow { background: rgba(234,179,8,0.15); color: var(--yellow); }
  .badge-orange { background: rgba(249,115,22,0.15); color: var(--accent); }

  /* ===== COACH SCAN PAGE ===== */
  .scan-hero {
    text-align: center;
    padding: 48px 24px;
    max-width: 480px;
    margin: 0 auto;
  }
  .scan-icon {
    font-size: 64px;
    margin-bottom: 16px;
    animation: pulse 2s infinite;
  }
  @keyframes pulse {
    0%,100% { transform: scale(1); }
    50% { transform: scale(1.05); }
  }

  .location-status {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 14px 20px;
    border-radius: 10px;
    margin: 16px 0;
    font-weight: 500;
  }
  .location-status.checking { background: rgba(234,179,8,0.1); color: var(--yellow); border: 1px solid rgba(234,179,8,0.2); }
  .location-status.ok { background: rgba(34,197,94,0.1); color: var(--green); border: 1px solid rgba(34,197,94,0.2); }
  .location-status.fail { background: rgba(239,68,68,0.1); color: var(--red); border: 1px solid rgba(239,68,68,0.2); }

  .success-anim {
    font-size: 72px;
    animation: pop 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
  }
  @keyframes pop {
    from { transform: scale(0); }
    to   { transform: scale(1); }
  }

  /* ===== DIVIDER ===== */
  .divider { border: none; border-top: 1px solid var(--border); margin: 24px 0; }

  /* ===== TOAST ===== */
  #toast {
    position: fixed;
    bottom: 32px; right: 32px;
    background: var(--surface);
    border: 1px solid var(--border);
    border-left: 4px solid var(--green);
    border-radius: 10px;
    padding: 14px 20px;
    font-size: 14px;
    z-index: 999;
    opacity: 0;
    transform: translateY(20px);
    transition: all 0.3s;
    max-width: 300px;
  }
  #toast.show { opacity: 1; transform: translateY(0); }
  #toast.error { border-left-color: var(--red); }

  /* ===== PROGRESS BAR ===== */
  .progress-bar {
    height: 6px;
    background: var(--surface2);
    border-radius: 3px;
    overflow: hidden;
  }
  .progress-fill {
    height: 100%;
    background: var(--accent);
    border-radius: 3px;
    transition: width 0.5s ease;
  }
  .progress-fill.green { background: var(--green); }

  .mt-8 { margin-top: 8px; }
  .mt-16 { margin-top: 16px; }
  .mt-24 { margin-top: 24px; }
  .flex { display: flex; }
  .items-center { align-items: center; }
  .justify-between { justify-content: space-between; }
  .gap-8 { gap: 8px; }
  .gap-12 { gap: 12px; }
  .text-muted { color: var(--muted); font-size: 13px; }
  .text-green { color: var(--green); }
  .text-red { color: var(--red); }
  .empty-state { text-align: center; padding: 40px; color: var(--muted); }
  .empty-state .icon { font-size: 40px; margin-bottom: 8px; }
</style>
</head>
<body>

<nav>
  <div class="logo">ATLETI<span>Q</span></div>
  <div class="nav-tabs">
    <button class="tab-btn active" onclick="showPage('admin')">⚙ Admin</button>
    <button class="tab-btn" onclick="showPage('scan')">📱 Scan QR</button>
    <button class="tab-btn" onclick="showPage('rekap')">📊 Rekap</button>
  </div>
</nav>

<!-- ============================================================ -->
<!-- PAGE: ADMIN -->
<!-- ============================================================ -->
<div class="container">
<div id="page-admin" class="page active">

  <div class="section-title">PANEL <span>ADMIN</span></div>
  <div class="section-sub">Generate QR Code sesi latihan & kelola data coach</div>

  <div class="grid-2">
    <!-- Generate QR -->
    <div class="card">
      <div class="card-title">Generate QR Sesi</div>

      <label>Pilih Coach</label>
      <select id="sel-coach">
        <option value="">— Pilih Coach —</option>
      </select>

      <label>Lokasi Latihan</label>
      <select id="sel-lokasi">
        <option value="">— Pilih Lokasi —</option>
      </select>

      <label>Tanggal & Waktu Sesi</label>
      <input type="datetime-local" id="inp-waktu">

      <label>Toleransi Keterlambatan (menit)</label>
      <input type="number" id="inp-toleransi" value="15" min="0" max="60">

      <button class="btn btn-primary" onclick="generateQR()" style="width:100%;justify-content:center;">
        ⚡ Generate QR Code
      </button>

      <div id="qr-box" class="qr-box" style="margin-top:20px;display:none;">
        <div id="qr-output"></div>
        <div id="qr-info" style="font-size:13px;color:var(--muted);"></div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;justify-content:center;">
          <button class="btn btn-outline btn-sm" onclick="downloadQR()">⬇ Download</button>
          <button class="btn btn-outline btn-sm" onclick="copyQRLink()">🔗 Salin Link</button>
        </div>
        <div class="badge badge-yellow" id="qr-expire-badge">⏱ QR aktif 30 menit</div>
      </div>
    </div>

    <!-- Tambah Coach & Lokasi -->
    <div>
      <div class="card" style="margin-bottom:16px;">
        <div class="card-title">Tambah Coach</div>
        <label>Nama Coach</label>
        <input type="text" id="inp-nama-coach" placeholder="Contoh: Budi Santoso">
        <label>Nomor HP / WhatsApp</label>
        <input type="text" id="inp-hp-coach" placeholder="08xx-xxxx-xxxx">
        <button class="btn btn-primary btn-sm" onclick="addCoach()">+ Tambah</button>

        <hr class="divider">
        <div id="list-coach"></div>
      </div>

      <div class="card">
        <div class="card-title">Tambah Lokasi</div>
        <label>Nama Tempat</label>
        <input type="text" id="inp-nama-lokasi" placeholder="Contoh: Lapangan Utama">
        <div class="grid-2" style="gap:8px;">
          <div>
            <label>Latitude</label>
            <input type="number" id="inp-lat" placeholder="-6.200000" step="0.000001">
          </div>
          <div>
            <label>Longitude</label>
            <input type="number" id="inp-lng" placeholder="106.816666" step="0.000001">
          </div>
        </div>
        <label>Radius Toleransi (meter)</label>
        <input type="number" id="inp-radius" value="100" min="20" max="500">
        <div style="display:flex;gap:8px;">
          <button class="btn btn-primary btn-sm" onclick="addLokasi()">+ Tambah</button>
          <button class="btn btn-outline btn-sm" onclick="getMyLocation()">📍 Pakai Lokasi Saya</button>
        </div>
        <hr class="divider">
        <div id="list-lokasi"></div>
      </div>
    </div>
  </div>

  <!-- Sesi Aktif -->
  <div class="card" style="margin-top:20px;">
    <div class="card-title">Sesi QR Aktif</div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Coach</th><th>Lokasi</th><th>Waktu Sesi</th><th>Status</th><th>Aksi</th>
          </tr>
        </thead>
        <tbody id="tbl-sesi"></tbody>
      </table>
    </div>
    <div id="sesi-empty" class="empty-state"><div class="icon">📋</div><div>Belum ada sesi dibuat</div></div>
  </div>

</div>

<!-- ============================================================ -->
<!-- PAGE: SCAN QR (simulasi coach) -->
<!-- ============================================================ -->
<div id="page-scan" class="page">
  <div class="scan-hero">
    <div class="section-title" style="font-size:32px;">SCAN <span>QR</span> ABSENSI</div>
    <div class="section-sub">Halaman ini dibuka coach setelah scan QR</div>

    <div id="scan-container">
      <div class="scan-icon">📷</div>
      <p style="color:var(--muted);margin-bottom:20px;">Pilih sesi untuk simulasi scan (demo)</p>
      
      <select id="sel-sesi-scan" style="text-align:center;">
        <option value="">— Pilih sesi aktif —</option>
      </select>

      <button class="btn btn-primary" style="width:100%;justify-content:center;margin-top:8px;" onclick="mulaiScan()">
        📍 Verifikasi Lokasi & Absen
      </button>
    </div>

    <div id="scan-result" style="display:none;"></div>
  </div>
</div>

<!-- ============================================================ -->
<!-- PAGE: REKAP -->
<!-- ============================================================ -->
<div id="page-rekap" class="page">

  <div class="section-title">REKAP <span>ABSENSI</span></div>
  <div class="section-sub">Riwayat kehadiran dan statistik coach</div>

  <!-- Stats -->
  <div class="grid-3" style="margin-bottom:20px;">
    <div class="stat-card green">
      <div class="stat-label">Total Hadir</div>
      <div class="stat-value text-green" id="stat-hadir">0</div>
      <div class="stat-sub">sesi tercatat</div>
    </div>
    <div class="stat-card red">
      <div class="stat-label">Tidak Hadir / Terlambat</div>
      <div class="stat-value text-red" id="stat-absen">0</div>
      <div class="stat-sub">sesi terlewat</div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Tingkat Kehadiran</div>
      <div class="stat-value" id="stat-pct">—</div>
      <div class="stat-sub">keseluruhan</div>
    </div>
  </div>

  <!-- Per Coach -->
  <div class="card" style="margin-bottom:20px;">
    <div class="card-title">Kehadiran per Coach</div>
    <div id="coach-stats"></div>
    <div id="coach-stats-empty" class="empty-state"><div class="icon">👤</div><div>Belum ada data</div></div>
  </div>

  <!-- Log -->
  <div class="card">
    <div class="flex items-center justify-between" style="margin-bottom:16px;">
      <div class="card-title" style="margin-bottom:0;">Log Absensi</div>
      <button class="btn btn-outline btn-sm" onclick="exportCSV()">⬇ Export CSV</button>
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Coach</th><th>Lokasi</th><th>Waktu Sesi</th><th>Check-in</th><th>Status</th><th>Jarak</th>
          </tr>
        </thead>
        <tbody id="tbl-log"></tbody>
      </table>
    </div>
    <div id="log-empty" class="empty-state"><div class="icon">📊</div><div>Belum ada absensi</div></div>
  </div>

</div>
</div><!-- /container -->

<div id="toast"></div>

<script>
// ============================================================
// STATE
// ============================================================
let coaches = JSON.parse(localStorage.getItem('atq_coaches') || '[]');
let lokasis  = JSON.parse(localStorage.getItem('atq_lokasis') || '[]');
let sesis    = JSON.parse(localStorage.getItem('atq_sesis') || '[]');
let absensi  = JSON.parse(localStorage.getItem('atq_absensi') || '[]');

function save() {
  localStorage.setItem('atq_coaches', JSON.stringify(coaches));
  localStorage.setItem('atq_lokasis', JSON.stringify(lokasis));
  localStorage.setItem('atq_sesis', JSON.stringify(sesis));
  localStorage.setItem('atq_absensi', JSON.stringify(absensi));
}

// ============================================================
// NAV
// ============================================================
function showPage(page) {
  document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
  document.getElementById('page-' + page).classList.add('active');
  const idx = ['admin','scan','rekap'].indexOf(page);
  document.querySelectorAll('.tab-btn')[idx].classList.add('active');
  if (page === 'rekap') renderRekap();
  if (page === 'scan') renderScanSelects();
}

// ============================================================
// TOAST
// ============================================================
function toast(msg, isErr=false) {
  const el = document.getElementById('toast');
  el.textContent = msg;
  el.className = 'show' + (isErr ? ' error' : '');
  setTimeout(() => el.className = '', 3000);
}

// ============================================================
// COACH
// ============================================================
function addCoach() {
  const nama = document.getElementById('inp-nama-coach').value.trim();
  const hp   = document.getElementById('inp-hp-coach').value.trim();
  if (!nama) return toast('Nama coach wajib diisi', true);
  coaches.push({ id: Date.now().toString(), nama, hp });
  save();
  document.getElementById('inp-nama-coach').value = '';
  document.getElementById('inp-hp-coach').value = '';
  renderCoachList();
  renderSelects();
  toast('Coach ' + nama + ' ditambahkan ✓');
}

function removeCoach(id) {
  coaches = coaches.filter(c => c.id !== id);
  save(); renderCoachList(); renderSelects();
}

function renderCoachList() {
  const el = document.getElementById('list-coach');
  if (!coaches.length) { el.innerHTML = '<div class="text-muted" style="font-size:13px;">Belum ada coach</div>'; return; }
  el.innerHTML = coaches.map(c => `
    <div class="flex items-center justify-between gap-8" style="padding:8px 0;border-bottom:1px solid var(--border);">
      <div>
        <div style="font-weight:500;">${c.nama}</div>
        <div class="text-muted">${c.hp || '—'}</div>
      </div>
      <button class="btn btn-sm" style="background:rgba(239,68,68,0.15);color:var(--red);border:none;" onclick="removeCoach('${c.id}')">✕</button>
    </div>
  `).join('');
}

// ============================================================
// LOKASI
// ============================================================
function addLokasi() {
  const nama   = document.getElementById('inp-nama-lokasi').value.trim();
  const lat    = parseFloat(document.getElementById('inp-lat').value);
  const lng    = parseFloat(document.getElementById('inp-lng').value);
  const radius = parseInt(document.getElementById('inp-radius').value) || 100;
  if (!nama) return toast('Nama lokasi wajib diisi', true);
  if (isNaN(lat) || isNaN(lng)) return toast('Koordinat tidak valid', true);
  lokasis.push({ id: Date.now().toString(), nama, lat, lng, radius });
  save();
  document.getElementById('inp-nama-lokasi').value = '';
  document.getElementById('inp-lat').value = '';
  document.getElementById('inp-lng').value = '';
  renderLokasiList();
  renderSelects();
  toast('Lokasi ' + nama + ' ditambahkan ✓');
}

function removeLokasi(id) {
  lokasis = lokasis.filter(l => l.id !== id);
  save(); renderLokasiList(); renderSelects();
}

function getMyLocation() {
  if (!navigator.geolocation) return toast('Browser tidak mendukung geolokasi', true);
  toast('Mendapatkan lokasi...');
  navigator.geolocation.getCurrentPosition(pos => {
    document.getElementById('inp-lat').value = pos.coords.latitude.toFixed(6);
    document.getElementById('inp-lng').value = pos.coords.longitude.toFixed(6);
    toast('Koordinat berhasil diambil ✓');
  }, () => toast('Gagal mendapatkan lokasi. Izinkan akses lokasi di browser.', true));
}

function renderLokasiList() {
  const el = document.getElementById('list-lokasi');
  if (!lokasis.length) { el.innerHTML = '<div class="text-muted" style="font-size:13px;">Belum ada lokasi</div>'; return; }
  el.innerHTML = lokasis.map(l => `
    <div class="flex items-center justify-between gap-8" style="padding:8px 0;border-bottom:1px solid var(--border);">
      <div>
        <div style="font-weight:500;">${l.nama}</div>
        <div class="text-muted">${l.lat.toFixed(5)}, ${l.lng.toFixed(5)} · r=${l.radius}m</div>
      </div>
      <button class="btn btn-sm" style="background:rgba(239,68,68,0.15);color:var(--red);border:none;" onclick="removeLokasi('${l.id}')">✕</button>
    </div>
  `).join('');
}

// ============================================================
// SELECTS
// ============================================================
function renderSelects() {
  const sc = document.getElementById('sel-coach');
  const sl = document.getElementById('sel-lokasi');
  sc.innerHTML = '<option value="">— Pilih Coach —</option>' +
    coaches.map(c => `<option value="${c.id}">${c.nama}</option>`).join('');
  sl.innerHTML = '<option value="">— Pilih Lokasi —</option>' +
    lokasis.map(l => `<option value="${l.id}">${l.nama}</option>`).join('');
}

function renderScanSelects() {
  const sel = document.getElementById('sel-sesi-scan');
  const aktif = sesis.filter(s => !s.selesai);
  sel.innerHTML = '<option value="">— Pilih sesi aktif —</option>' +
    aktif.map(s => {
      const coach = coaches.find(c => c.id === s.coachId);
      const lok   = lokasis.find(l => l.id === s.lokasiId);
      return `<option value="${s.id}">${coach?.nama || '?'} — ${lok?.nama || '?'} (${formatDT(s.waktu)})</option>`;
    }).join('');
  document.getElementById('scan-result').style.display = 'none';
  document.getElementById('scan-container').style.display = 'block';
}

// ============================================================
// GENERATE QR
// ============================================================
function generateQR() {
  const coachId  = document.getElementById('sel-coach').value;
  const lokasiId = document.getElementById('sel-lokasi').value;
  const waktu    = document.getElementById('inp-waktu').value;
  const toleransi = parseInt(document.getElementById('inp-toleransi').value) || 15;

  if (!coachId) return toast('Pilih coach terlebih dahulu', true);
  if (!lokasiId) return toast('Pilih lokasi terlebih dahulu', true);
  if (!waktu) return toast('Pilih waktu sesi', true);

  const sesiId = 'SESI' + Date.now();
  const expireAt = Date.now() + 30 * 60 * 1000;

  const sesi = { id: sesiId, coachId, lokasiId, waktu, toleransi, expireAt, selesai: false };
  sesis.push(sesi);
  save();

  // QR content: link ke halaman scan dengan sesiId
  const qrData = window.location.href.split('#')[0] + '#scan:' + sesiId;

  const el = document.getElementById('qr-output');
  el.innerHTML = '';
  new QRCode(el, { text: qrData, width: 180, height: 180, colorDark: '#0a0e1a', colorLight: '#ffffff' });

  const coach = coaches.find(c => c.id === coachId);
  const lok   = lokasis.find(l => l.id === lokasiId);
  document.getElementById('qr-info').innerHTML =
    `<strong>${coach.nama}</strong> · ${lok.nama}<br>${formatDT(waktu)}`;

  document.getElementById('qr-box').style.display = 'flex';
  renderSesiTable();
  renderScanSelects();
  toast('QR Code berhasil dibuat ✓');
}

function downloadQR() {
  const canvas = document.querySelector('#qr-output canvas');
  if (!canvas) return;
  const a = document.createElement('a');
  a.href = canvas.toDataURL();
  a.download = 'qr-absensi.png';
  a.click();
}

function copyQRLink() {
  const sesi = sesis[sesis.length - 1];
  if (!sesi) return;
  const link = window.location.href.split('#')[0] + '#scan:' + sesi.id;
  navigator.clipboard?.writeText(link).then(() => toast('Link disalin ✓'));
}

// ============================================================
// SESI TABLE
// ============================================================
function renderSesiTable() {
  const tbody = document.getElementById('tbl-sesi');
  const empty = document.getElementById('sesi-empty');
  if (!sesis.length) { tbody.innerHTML = ''; empty.style.display = ''; return; }
  empty.style.display = 'none';
  tbody.innerHTML = sesis.map(s => {
    const coach = coaches.find(c => c.id === s.coachId);
    const lok   = lokasis.find(l => l.id === s.lokasiId);
    const now   = Date.now();
    const exp   = s.expireAt;
    let status, statusBadge;
    if (s.selesai) { status = 'Selesai'; statusBadge = 'badge-green'; }
    else if (now > exp) { status = 'Kadaluarsa'; statusBadge = 'badge-red'; }
    else { status = 'Aktif'; statusBadge = 'badge-orange'; }
    return `<tr>
      <td>${coach?.nama || '—'}</td>
      <td>${lok?.nama || '—'}</td>
      <td>${formatDT(s.waktu)}</td>
      <td><span class="badge ${statusBadge}">${status}</span></td>
      <td><button class="btn btn-sm" style="background:rgba(239,68,68,0.1);color:var(--red);border:none;" onclick="hapusSesi('${s.id}')">Hapus</button></td>
    </tr>`;
  }).join('');
}

function hapusSesi(id) {
  sesis = sesis.filter(s => s.id !== id);
  save(); renderSesiTable(); renderScanSelects();
}

// ============================================================
// SCAN / ABSEN
// ============================================================
function mulaiScan() {
  const sesiId = document.getElementById('sel-sesi-scan').value;
  if (!sesiId) return toast('Pilih sesi terlebih dahulu', true);

  const sesi  = sesis.find(s => s.id === sesiId);
  if (!sesi) return toast('Sesi tidak ditemukan', true);
  if (Date.now() > sesi.expireAt) return showScanResult('expired');

  const lok = lokasis.find(l => l.id === sesi.lokasiId);
  if (!lok) return toast('Data lokasi tidak ditemukan', true);

  showScanResult('checking');

  if (!navigator.geolocation) {
    showScanResult('no-geo');
    return;
  }

  navigator.geolocation.getCurrentPosition(pos => {
    const dist = haversine(pos.coords.latitude, pos.coords.longitude, lok.lat, lok.lng);
    const dlm  = dist <= lok.radius;

    if (!dlm) {
      showScanResult('far', { dist: Math.round(dist), required: lok.radius, lokasiNama: lok.nama });
      return;
    }

    // Cek keterlambatan
    const sesiMs   = new Date(sesi.waktu).getTime();
    const nowMs    = Date.now();
    const diffMin  = Math.round((nowMs - sesiMs) / 60000);
    const terlambat = diffMin > sesi.toleransi;
    const status    = terlambat ? 'TERLAMBAT' : 'HADIR';

    const coach = coaches.find(c => c.id === sesi.coachId);

    // Simpan absensi
    absensi.push({
      id: Date.now().toString(),
      sesiId: sesi.id,
      coachId: sesi.coachId,
      lokasiId: sesi.lokasiId,
      waktuSesi: sesi.waktu,
      checkinAt: new Date().toISOString(),
      status,
      jarak: Math.round(dist)
    });
    sesi.selesai = true;
    save();
    renderSesiTable();
    renderScanSelects();

    showScanResult('success', { status, diffMin, coach: coach?.nama, dist: Math.round(dist) });

  }, err => {
    showScanResult('geo-denied');
  }, { enableHighAccuracy: true, timeout: 10000 });
}

function showScanResult(type, data={}) {
  const container = document.getElementById('scan-container');
  const result    = document.getElementById('scan-result');
  container.style.display = 'none';
  result.style.display = 'block';

  const templates = {
    checking: `
      <div class="location-status checking">⏳ Memverifikasi lokasi Anda...</div>
      <p class="text-muted">Mohon tunggu, GPS sedang bekerja...</p>`,
    success: `
      <div class="success-anim">${data.status === 'HADIR' ? '✅' : '⚠️'}</div>
      <div class="section-title" style="font-size:28px;margin-top:12px;">
        ${data.status === 'HADIR' ? '<span>ABSENSI DITERIMA</span>' : 'TERLAMBAT'}
      </div>
      <div class="location-status ok">📍 Anda berada di lokasi latihan (${data.dist}m)</div>
      <div style="margin:16px 0;">
        <div class="badge ${data.status === 'HADIR' ? 'badge-green' : 'badge-yellow'}" style="font-size:14px;padding:8px 16px;">
          ${data.status === 'HADIR' ? '✓ HADIR TEPAT WAKTU' : `⚠ TERLAMBAT ${data.diffMin} menit`}
        </div>
      </div>
      <p class="text-muted">Coach: <strong style="color:var(--text);">${data.coach || '—'}</strong></p>
      <p class="text-muted">Waktu check-in: <strong style="color:var(--text);">${new Date().toLocaleTimeString('id-ID')}</strong></p>
      <button class="btn btn-outline" style="margin-top:20px;" onclick="renderScanSelects()">↩ Kembali</button>`,
    expired: `
      <div style="font-size:56px;">⏰</div>
      <div class="section-title" style="font-size:28px;margin-top:12px;color:var(--red);">QR KADALUARSA</div>
      <p class="text-muted" style="margin-top:8px;">QR Code ini sudah tidak berlaku. Minta admin untuk generate QR baru.</p>
      <button class="btn btn-outline" style="margin-top:20px;" onclick="renderScanSelects()">↩ Kembali</button>`,
    far: `
      <div style="font-size:56px;">📍</div>
      <div class="section-title" style="font-size:28px;margin-top:12px;color:var(--red);">DILUAR LOKASI</div>
      <div class="location-status fail">❌ Anda berada ${data.dist}m dari ${data.lokasiNama}</div>
      <p class="text-muted">Jarak maksimal yang diizinkan: <strong style="color:var(--text);">${data.required}m</strong></p>
      <p class="text-muted" style="margin-top:8px;">Pastikan Anda sudah berada di lapangan latihan sebelum absen.</p>
      <button class="btn btn-outline" style="margin-top:20px;" onclick="renderScanSelects()">↩ Coba Lagi</button>`,
    'geo-denied': `
      <div style="font-size:56px;">🚫</div>
      <div class="section-title" style="font-size:24px;margin-top:12px;color:var(--red);">AKSES LOKASI DITOLAK</div>
      <p class="text-muted" style="margin-top:8px;">Izinkan akses lokasi di browser lalu coba lagi.</p>
      <button class="btn btn-primary" style="margin-top:20px;" onclick="renderScanSelects()">↩ Coba Lagi</button>`,
    'no-geo': `
      <div style="font-size:56px;">❌</div>
      <div class="section-title" style="font-size:24px;margin-top:12px;color:var(--red);">GPS TIDAK TERSEDIA</div>
      <p class="text-muted">Browser Anda tidak mendukung geolokasi.</p>
      <button class="btn btn-outline" style="margin-top:20px;" onclick="renderScanSelects()">↩ Kembali</button>`
  };

  result.innerHTML = templates[type] || '';
}

// ============================================================
// REKAP
// ============================================================
function renderRekap() {
  const hadir  = absensi.filter(a => a.status === 'HADIR').length;
  const telat  = absensi.filter(a => a.status === 'TERLAMBAT').length;
  const total  = absensi.length;

  document.getElementById('stat-hadir').textContent = hadir + telat;
  document.getElementById('stat-absen').textContent = telat;
  document.getElementById('stat-pct').textContent   = total ? Math.round(((hadir+telat)/total)*100) + '%' : '—';

  // Per coach
  const coachStatsEl = document.getElementById('coach-stats');
  const csEmpty      = document.getElementById('coach-stats-empty');
  if (!coaches.length || !absensi.length) { coachStatsEl.innerHTML = ''; csEmpty.style.display = ''; }
  else {
    csEmpty.style.display = 'none';
    coachStatsEl.innerHTML = coaches.map(c => {
      const cAbs    = absensi.filter(a => a.coachId === c.id);
      const cHadir  = cAbs.filter(a => a.status === 'HADIR').length;
      const cTelat  = cAbs.filter(a => a.status === 'TERLAMBAT').length;
      const cTotal  = cAbs.length;
      const pct     = cTotal ? Math.round(((cHadir + cTelat) / cTotal) * 100) : 0;
      return `
        <div style="margin-bottom:16px;">
          <div class="flex items-center justify-between" style="margin-bottom:6px;">
            <div style="font-weight:500;">${c.nama}</div>
            <div class="text-muted" style="font-size:13px;">${cHadir+cTelat}/${cTotal} hadir · <span class="text-red">${cTelat} telat</span></div>
          </div>
          <div class="progress-bar">
            <div class="progress-fill ${pct >= 80 ? 'green' : ''}" style="width:${pct}%"></div>
          </div>
          <div style="font-size:12px;color:var(--muted);margin-top:3px;">${pct}% kehadiran</div>
        </div>`;
    }).join('');
  }

  // Log table
  const tbody   = document.getElementById('tbl-log');
  const logEmpty= document.getElementById('log-empty');
  if (!absensi.length) { tbody.innerHTML = ''; logEmpty.style.display = ''; return; }
  logEmpty.style.display = 'none';
  const sorted = [...absensi].reverse();
  tbody.innerHTML = sorted.map(a => {
    const coach = coaches.find(c => c.id === a.coachId);
    const lok   = lokasis.find(l => l.id === a.lokasiId);
    const badge = a.status === 'HADIR' ? 'badge-green' : 'badge-yellow';
    return `<tr>
      <td>${coach?.nama || '—'}</td>
      <td>${lok?.nama || '—'}</td>
      <td>${formatDT(a.waktuSesi)}</td>
      <td>${formatDT(a.checkinAt)}</td>
      <td><span class="badge ${badge}">${a.status}</span></td>
      <td>${a.jarak}m</td>
    </tr>`;
  }).join('');
}

// ============================================================
// EXPORT CSV
// ============================================================
function exportCSV() {
  if (!absensi.length) return toast('Belum ada data absensi', true);
  const rows = [['Coach','Lokasi','Waktu Sesi','Check-in','Status','Jarak (m)']];
  absensi.forEach(a => {
    const coach = coaches.find(c => c.id === a.coachId);
    const lok   = lokasis.find(l => l.id === a.lokasiId);
    rows.push([coach?.nama||'—', lok?.nama||'—', a.waktuSesi, a.checkinAt, a.status, a.jarak]);
  });
  const csv = rows.map(r => r.join(',')).join('\n');
  const blob = new Blob([csv], { type: 'text/csv' });
  const a = document.createElement('a');
  a.href = URL.createObjectURL(blob);
  a.download = 'absensi-atletik.csv';
  a.click();
  toast('File CSV berhasil diunduh ✓');
}

// ============================================================
// UTILS
// ============================================================
function haversine(lat1, lon1, lat2, lon2) {
  const R = 6371000;
  const dLat = (lat2-lat1) * Math.PI/180;
  const dLon = (lon2-lon1) * Math.PI/180;
  const a = Math.sin(dLat/2)*Math.sin(dLat/2) +
            Math.cos(lat1*Math.PI/180)*Math.cos(lat2*Math.PI/180)*Math.sin(dLon/2)*Math.sin(dLon/2);
  return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
}

function formatDT(dt) {
  if (!dt) return '—';
  return new Date(dt).toLocaleString('id-ID', { day:'2-digit', month:'short', year:'numeric', hour:'2-digit', minute:'2-digit' });
}

// ============================================================
// INIT
// ============================================================
renderCoachList();
renderLokasiList();
renderSelects();
renderSesiTable();

// Set default waktu
const now = new Date();
now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
document.getElementById('inp-waktu').value = now.toISOString().slice(0,16);
</script>
</body>
</html>

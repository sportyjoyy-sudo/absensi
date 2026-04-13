<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AtletiQ — @yield('title', 'Dashboard')</title>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;900&family=Barlow:wght@300;400;500&display=swap" rel="stylesheet">
<style>
:root {
  --bg:#0a0e1a; --surface:#111827; --surface2:#1a2233;
  --border:#1f2d45; --accent:#f97316; --accent2:#fb923c;
  --green:#22c55e; --red:#ef4444; --yellow:#eab308;
  --text:#f1f5f9; --muted:#64748b;
  --font-head:'Barlow Condensed',sans-serif;
  --font-body:'Barlow',sans-serif;
}
*{margin:0;padding:0;box-sizing:border-box;}
body{background:var(--bg);color:var(--text);font-family:var(--font-body);min-height:100vh;display:flex;flex-direction:column;}
a{color:inherit;text-decoration:none;}

/* NAV */
nav{display:flex;align-items:center;justify-content:space-between;padding:16px 32px;
  border-bottom:1px solid var(--border);background:rgba(10,14,26,0.95);
  backdrop-filter:blur(12px);position:sticky;top:0;z-index:100;}
.logo{font-family:var(--font-head);font-size:28px;font-weight:900;letter-spacing:2px;color:var(--accent);}
.logo span{color:var(--text);}
.nav-links{display:flex;gap:4px;}
.nav-link{padding:8px 18px;border-radius:6px;font-family:var(--font-head);font-size:13px;
  font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--muted);
  transition:all .2s;border:1px solid transparent;}
.nav-link:hover{color:var(--text);border-color:var(--border);}
.nav-link.active{background:var(--accent);color:#fff;border-color:var(--accent);}

/* WRAPPER */
.wrapper{max-width:1100px;margin:0 auto;padding:32px 24px;width:100%;flex:1;}

/* ALERT */
.alert{padding:12px 18px;border-radius:8px;margin-bottom:20px;font-size:14px;display:flex;align-items:center;gap:10px;}
.alert-success{background:rgba(34,197,94,.1);border:1px solid rgba(34,197,94,.2);color:var(--green);}
.alert-error{background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.2);color:var(--red);}

/* SECTION TITLE */
.page-header{margin-bottom:28px;}
.page-title{font-family:var(--font-head);font-size:40px;font-weight:900;line-height:1;}
.page-title span{color:var(--accent);}
.page-sub{color:var(--muted);font-size:14px;margin-top:4px;}

/* CARD */
.card{background:var(--surface);border:1px solid var(--border);border-radius:12px;padding:24px;}
.card-title{font-family:var(--font-head);font-size:16px;font-weight:700;letter-spacing:1px;
  text-transform:uppercase;color:var(--muted);margin-bottom:20px;
  display:flex;align-items:center;gap:8px;}
.card-title::before{content:'';width:3px;height:16px;background:var(--accent);border-radius:2px;}

/* GRID */
.grid-2{display:grid;grid-template-columns:1fr 1fr;gap:20px;}
.grid-3{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;}
.grid-4{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;}
@media(max-width:700px){.grid-2,.grid-3,.grid-4{grid-template-columns:1fr;}}

/* FORM */
.form-group{margin-bottom:16px;}
label{display:block;font-size:11px;font-weight:600;letter-spacing:1.5px;
  text-transform:uppercase;color:var(--muted);margin-bottom:6px;}
input,select,textarea{width:100%;background:var(--surface2);border:1px solid var(--border);
  border-radius:8px;padding:10px 14px;color:var(--text);font-family:var(--font-body);
  font-size:15px;outline:none;transition:border-color .2s;}
input:focus,select:focus,textarea:focus{border-color:var(--accent);}
select option{background:var(--surface2);}
.field-error{font-size:12px;color:var(--red);margin-top:4px;}

/* BUTTON */
.btn{display:inline-flex;align-items:center;gap:8px;padding:10px 22px;border-radius:8px;
  font-family:var(--font-head);font-size:14px;font-weight:700;letter-spacing:1px;
  text-transform:uppercase;cursor:pointer;border:none;transition:all .2s;}
.btn-primary{background:var(--accent);color:#fff;}
.btn-primary:hover{background:var(--accent2);transform:translateY(-1px);}
.btn-outline{background:transparent;color:var(--accent);border:1px solid var(--accent);}
.btn-outline:hover{background:rgba(249,115,22,.1);}
.btn-danger{background:rgba(239,68,68,.15);color:var(--red);border:1px solid rgba(239,68,68,.2);}
.btn-danger:hover{background:var(--red);color:#fff;}
.btn-sm{padding:6px 14px;font-size:12px;}
.btn-block{width:100%;justify-content:center;}

/* TABLE */
.table-wrap{overflow-x:auto;}
table{width:100%;border-collapse:collapse;font-size:14px;}
th{font-family:var(--font-head);font-size:11px;font-weight:700;letter-spacing:1.5px;
  text-transform:uppercase;color:var(--muted);padding:10px 14px;text-align:left;
  border-bottom:1px solid var(--border);}
td{padding:12px 14px;border-bottom:1px solid rgba(31,45,69,.5);vertical-align:middle;}
tr:last-child td{border-bottom:none;}
tr:hover td{background:rgba(249,115,22,.03);}

/* BADGE */
.badge{display:inline-block;padding:3px 10px;border-radius:20px;font-size:11px;
  font-weight:600;letter-spacing:.5px;text-transform:uppercase;}
.badge-green{background:rgba(34,197,94,.15);color:var(--green);}
.badge-red{background:rgba(239,68,68,.15);color:var(--red);}
.badge-yellow{background:rgba(234,179,8,.15);color:var(--yellow);}
.badge-orange{background:rgba(249,115,22,.15);color:var(--accent);}

/* STAT CARD */
.stat-card{background:var(--surface);border:1px solid var(--border);border-radius:10px;
  padding:20px;position:relative;overflow:hidden;}
.stat-card::after{content:'';position:absolute;bottom:0;left:0;width:100%;height:3px;background:var(--accent);}
.stat-card.green::after{background:var(--green);}
.stat-card.red::after{background:var(--red);}
.stat-card.yellow::after{background:var(--yellow);}
.stat-label{font-size:11px;letter-spacing:2px;text-transform:uppercase;color:var(--muted);margin-bottom:8px;}
.stat-value{font-family:var(--font-head);font-size:42px;font-weight:900;line-height:1;}
.stat-sub{font-size:12px;color:var(--muted);margin-top:4px;}

/* PROGRESS */
.progress-bar{height:6px;background:var(--surface2);border-radius:3px;overflow:hidden;}
.progress-fill{height:100%;background:var(--accent);border-radius:3px;transition:width .5s ease;}
.progress-fill.green{background:var(--green);}

/* MISC */
.divider{border:none;border-top:1px solid var(--border);margin:20px 0;}
.empty-state{text-align:center;padding:48px;color:var(--muted);}
.empty-icon{font-size:42px;margin-bottom:8px;}
.flex{display:flex;} .items-center{align-items:center;}
.justify-between{justify-content:space-between;} .gap-8{gap:8px;}
.mt-16{margin-top:16px;} .mt-24{margin-top:24px;}
.text-muted{color:var(--muted);font-size:13px;}
.text-green{color:var(--green);} .text-red{color:var(--red);}
</style>
@stack('styles')
</head>
<body>

<nav>
  <a href="{{ route('admin.sesis.index') }}" class="logo">ATLETI<span>Q</span></a>
  <div class="nav-links">
    <a href="{{ route('admin.sesis.index') }}"
       class="nav-link {{ request()->routeIs('admin.sesis*') ? 'active' : '' }}">⚡ Sesi</a>
    <a href="{{ route('admin.coaches.index') }}"
       class="nav-link {{ request()->routeIs('admin.coaches*') ? 'active' : '' }}">👤 Coach</a>
    <a href="{{ route('admin.lokasis.index') }}"
       class="nav-link {{ request()->routeIs('admin.lokasis*') ? 'active' : '' }}">📍 Lokasi</a>
    <a href="{{ route('admin.rekap.index') }}"
       class="nav-link {{ request()->routeIs('admin.rekap*') ? 'active' : '' }}">📊 Rekap</a>
  </div>
</nav>

<div class="wrapper">
  @if(session('success'))
    <div class="alert alert-success">✓ {{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="alert alert-error">✕ {{ session('error') }}</div>
  @endif

  @yield('content')
</div>

@stack('scripts')
</body>
</html>

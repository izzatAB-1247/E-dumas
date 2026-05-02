<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}" />
<title>DUMAS – @yield('title', 'Pengaduan Masyarakat')</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:ital,wght@0,400;0,500;0,600;1,400&display=swap" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

<style>
/* ═══════════════════════════════════════════════════════
   VARIABLES & RESET
═══════════════════════════════════════════════════════ */
:root {
  --clr-red:      #C0392B;
  --clr-red-dk:   #922B21;
  --clr-red-lt:   #E74C3C;
  --clr-red-pale: #FADBD8;
  --clr-white:    #FFFFFF;
  --clr-g100:     #F4F5F7;
  --clr-g200:     #E2E8F0;
  --clr-g400:     #A0AEC0;
  --clr-g600:     #718096;
  --clr-g800:     #2D3748;
  --sidebar-w:    248px;
  --top-h:        62px;
  --radius:       10px;
  --shadow:       0 1px 3px rgba(0,0,0,.1), 0 1px 2px rgba(0,0,0,.06);
  --shadow-md:    0 4px 12px rgba(0,0,0,.1);
  --font-head:    'Playfair Display', Georgia, serif;
  --font-body:    'DM Sans', system-ui, sans-serif;
  --ease:         .22s cubic-bezier(.4,0,.2,1);
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
body{font-family:var(--font-body);background:var(--clr-g100);color:var(--clr-g800);min-height:100vh;line-height:1.55;-webkit-font-smoothing:antialiased}
a{color:inherit;text-decoration:none}
input,select,textarea,button{font-family:inherit}
img{max-width:100%}

/* ═══════════════════════════════════════════════════════
   SIDEBAR
═══════════════════════════════════════════════════════ */
.sidebar{
  position:fixed;top:0;left:0;width:var(--sidebar-w);height:100vh;
  background:linear-gradient(175deg,#7B241C 0%,#5B1A15 100%);
  color:#fff;z-index:1000;display:flex;flex-direction:column;
  transition:transform var(--ease);overflow-y:auto;
}
.sidebar.hidden{transform:translateX(-100%)}

/* logo */
.sb-logo{padding:24px 20px 20px;border-bottom:1px solid rgba(255,255,255,.12);display:flex;align-items:center;gap:14px}
.sb-logo-icon{width:42px;height:42px;border-radius:12px;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center;font-size:18px}
.sb-logo h1{font-family:var(--font-head);font-size:1.25rem;letter-spacing:.4px}
.sb-logo span{font-size:.7rem;opacity:.6;display:block;margin-top:2px;letter-spacing:.3px}

/* nav */
.sb-nav{flex:1;padding:16px 12px}
.sb-nav-label{font-size:.65rem;text-transform:uppercase;letter-spacing:1.3px;opacity:.4;padding:16px 10px 5px;font-weight:600}
.nav-link{display:flex;align-items:center;gap:12px;padding:10px 14px;border-radius:8px;margin-bottom:2px;color:rgba(255,255,255,.7);transition:background var(--ease),color var(--ease);font-size:.9rem;cursor:pointer}
.nav-link:hover{background:rgba(255,255,255,.08);color:#fff}
.nav-link.active{background:rgba(255,255,255,.16);color:#fff;font-weight:600}
.nav-link i{width:17px;text-align:center;opacity:.7;font-size:.85rem}
.nav-link.active i{opacity:1}

/* user strip */
.sb-user{border-top:1px solid rgba(255,255,255,.1);padding:14px 18px;display:flex;align-items:center;gap:11px}
.sb-avatar{width:34px;height:34px;border-radius:50%;background:rgba(255,255,255,.18);display:flex;align-items:center;justify-content:center;font-weight:600;font-size:.82rem}
.sb-user-info{flex:1;min-width:0}
.sb-user-info strong{font-size:.84rem;display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.sb-user-info span{font-size:.7rem;opacity:.55}
.sb-logout{background:none;border:none;color:rgba(255,255,255,.55);cursor:pointer;font-size:.9rem;padding:4px;transition:color var(--ease)}
.sb-logout:hover{color:#fff}

/* ═══════════════════════════════════════════════════════
   TOPBAR
═══════════════════════════════════════════════════════ */
.topbar{
  position:fixed;top:0;left:var(--sidebar-w);right:0;height:var(--top-h);
  background:#fff;box-shadow:var(--shadow);z-index:900;
  display:flex;align-items:center;padding:0 26px;justify-content:space-between;
  transition:left var(--ease);
}
.topbar.wide{left:0}
.topbar-left{display:flex;align-items:center;gap:14px}
.toggle-btn{background:none;border:none;font-size:1.2rem;color:var(--clr-g600);cursor:pointer;padding:5px}
.topbar-title{font-family:var(--font-head);font-size:1.1rem;color:var(--clr-red-dk)}
.topbar-right{display:flex;align-items:center;gap:10px}
.role-badge{background:var(--clr-red);color:#fff;font-size:.69rem;font-weight:700;padding:3px 10px;border-radius:20px;letter-spacing:.3px;text-transform:uppercase}

/* ═══════════════════════════════════════════════════════
   MAIN
═══════════════════════════════════════════════════════ */
.main-wrap{margin-left:var(--sidebar-w);margin-top:var(--top-h);padding:26px;min-height:calc(100vh - var(--top-h));transition:margin-left var(--ease)}
.main-wrap.wide{margin-left:0}

/* ═══════════════════════════════════════════════════════
   OVERLAY (mobile)
═══════════════════════════════════════════════════════ */
.overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.4);z-index:999}
.overlay.show{display:block}

/* ═══════════════════════════════════════════════════════
   ALERTS / FLASH
═══════════════════════════════════════════════════════ */
.alert{display:flex;align-items:flex-start;gap:10px;padding:12px 16px;border-radius:8px;font-size:.88rem;margin-bottom:16px}
.alert--ok   {background:#D5F5E3;color:#1E8449;border:1px solid #A9DFBF}
.alert--err  {background:#FADBD8;color:#922B21;border:1px solid #F1948A}
.alert--info {background:#D6EAF8;color:#1A5276;border:1px solid #AED6F1}
.alert i{margin-top:1px;flex-shrink:0}

.err-list{margin-bottom:16px}
.err-list li{background:#FADBD8;color:#922B21;padding:7px 14px;border-radius:6px;font-size:.82rem;margin-bottom:3px;list-style:none;display:flex;align-items:center;gap:7px}

/* ═══════════════════════════════════════════════════════
   CARD
═══════════════════════════════════════════════════════ */
.card{background:#fff;border-radius:var(--radius);box-shadow:var(--shadow);padding:22px;margin-bottom:20px}
.card-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;padding-bottom:12px;border-bottom:2px solid var(--clr-g200)}
.card-head h2{font-family:var(--font-head);font-size:1.05rem;color:var(--clr-red-dk)}

/* ═══════════════════════════════════════════════════════
   STAT CARDS
═══════════════════════════════════════════════════════ */
.stats-row{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px;margin-bottom:24px}
.stat-card{background:#fff;border-radius:var(--radius);box-shadow:var(--shadow);padding:20px 18px;display:flex;align-items:center;gap:16px;transition:transform .2s,box-shadow .2s}
.stat-card:hover{transform:translateY(-2px);box-shadow:var(--shadow-md)}
.stat-icon{width:48px;height:48px;border-radius:13px;display:flex;align-items:center;justify-content:center;font-size:1.3rem;color:#fff}
.stat-icon.red{background:var(--clr-red)} .stat-icon.amber{background:#E67E22} .stat-icon.blue{background:#2980B9} .stat-icon.green{background:#27AE60} .stat-icon.purple{background:#8E44AD}
.stat-info h3{font-size:1.6rem;font-weight:700;color:var(--clr-g800)} .stat-info p{font-size:.78rem;color:var(--clr-g600);margin-top:2px}

/* ═══════════════════════════════════════════════════════
   BUTTONS
═══════════════════════════════════════════════════════ */
.btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;padding:8px 18px;border-radius:7px;font-size:.87rem;font-weight:600;cursor:pointer;border:none;transition:background var(--ease),transform .12s}
.btn:active{transform:scale(.96)}
.btn-red{background:var(--clr-red);color:#fff}        .btn-red:hover{background:var(--clr-red-dk)}
.btn-outline{background:transparent;border:2px solid var(--clr-red);color:var(--clr-red)} .btn-outline:hover{background:var(--clr-red-pale)}
.btn-green{background:#27AE60;color:#fff}             .btn-green:hover{background:#219A52}
.btn-amber{background:#E67E22;color:#fff}             .btn-amber:hover{background:#D35400}
.btn-gray{background:var(--clr-g200);color:var(--clr-g800)} .btn-gray:hover{background:#DEDEDE}
.btn-sm{padding:5px 12px;font-size:.78rem}
.btn-lg{padding:11px 26px;font-size:.95rem}
.btn-block{width:100%}
.btn-row{display:flex;gap:8px;flex-wrap:wrap}

/* ═══════════════════════════════════════════════════════
   FORM
═══════════════════════════════════════════════════════ */
.fg{margin-bottom:16px}
.fg label{display:block;font-size:.83rem;font-weight:600;color:var(--clr-g600);margin-bottom:5px}
.fg .req{color:var(--clr-red)}
.fc{width:100%;padding:9px 13px;border:2px solid var(--clr-g200);border-radius:7px;font-size:.9rem;background:#fff;transition:border-color var(--ease),box-shadow var(--ease)}
.fc:focus{outline:none;border-color:var(--clr-red);box-shadow:0 0 0 3px rgba(192,57,43,.14)}
textarea.fc{resize:vertical;min-height:80px}
select.fc{appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='11' height='11' viewBox='0 0 12 12'%3E%3Cpath fill='%23718096' d='M6 8L1 3h10z'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 11px center;padding-right:34px}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px}

/* file upload */
.file-drop{border:2px dashed var(--clr-g200);border-radius:10px;padding:24px;text-align:center;cursor:pointer;transition:border-color var(--ease),background var(--ease)}
.file-drop:hover{border-color:var(--clr-red);background:var(--clr-red-pale)}
.file-drop input{display:none}
.file-drop i{font-size:1.7rem;color:var(--clr-red);margin-bottom:8px;display:block}
.file-drop p{font-size:.82rem;color:var(--clr-g600)}
.file-drop .file-name{color:var(--clr-red);font-weight:600;min-height:18px;margin:4px 0;font-size:.8rem}

/* ═══════════════════════════════════════════════════════
   TABLE
═══════════════════════════════════════════════════════ */
.tbl-wrap{overflow-x:auto}
table{width:100%;border-collapse:collapse;font-size:.87rem}
thead{background:linear-gradient(135deg,var(--clr-red-dk),var(--clr-red));color:#fff}
thead th{padding:11px 14px;text-align:left;font-size:.78rem;text-transform:uppercase;letter-spacing:.6px;font-weight:600;white-space:nowrap}
tbody tr{border-bottom:1px solid var(--clr-g200);transition:background .14s}
tbody tr:hover{background:#FBF0EF}
tbody td{padding:11px 14px}

/* ═══════════════════════════════════════════════════════
   BADGE
═══════════════════════════════════════════════════════ */
.badge{display:inline-block;padding:3px 11px;border-radius:20px;font-size:.74rem;font-weight:600;white-space:nowrap;color:#fff}

/* ═══════════════════════════════════════════════════════
   STEPPER
═══════════════════════════════════════════════════════ */
.stepper{display:flex;justify-content:space-between;position:relative;padding:0 8px;margin-bottom:20px}
.stepper::before{content:'';position:absolute;top:15px;left:46px;right:46px;height:3px;background:var(--clr-g200);z-index:0}
.step{display:flex;flex-direction:column;align-items:center;position:relative;z-index:1;flex:1}
.step-circle{width:32px;height:32px;border-radius:50%;background:var(--clr-g200);color:var(--clr-g600);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.8rem;border:3px solid #fff;box-shadow:0 2px 5px rgba(0,0,0,.12);transition:background .25s,color .25s}
.step.done .step-circle{background:var(--clr-red);color:#fff}
.step.active .step-circle{background:var(--clr-red-lt);color:#fff;box-shadow:0 0 0 4px rgba(231,76,60,.22)}
.step-label{margin-top:7px;font-size:.69rem;color:var(--clr-g600);text-align:center;max-width:72px;line-height:1.3}
.step.done .step-label,.step.active .step-label{color:var(--clr-red-dk);font-weight:600}

/* ═══════════════════════════════════════════════════════
   DETAIL DL
═══════════════════════════════════════════════════════ */
.detail-dl{display:grid;grid-template-columns:130px 1fr;gap:8px 18px;font-size:.89rem}
.detail-dl dt{color:var(--clr-g600);font-weight:600}
.detail-dl dd{color:var(--clr-g800)}

/* ═══════════════════════════════════════════════════════
   PAGINATION
═══════════════════════════════════════════════════════ */
.pag{display:flex;justify-content:center;gap:5px;margin-top:16px;flex-wrap:wrap}
.pag a,.pag span{padding:6px 12px;border-radius:7px;font-size:.8rem;background:#fff;border:1px solid var(--clr-g200);color:var(--clr-g800);text-decoration:none;transition:background .18s}
.pag a:hover{background:var(--clr-red-pale)}
.pag .active{background:var(--clr-red);color:#fff;border-color:var(--clr-red)}
.pag .disabled{opacity:.4;pointer-events:none}

/* ═══════════════════════════════════════════════════════
   PUBLIC PAGES (login / register / pengaduan)
═══════════════════════════════════════════════════════ */
.pub-wrap{min-height:100vh;background:linear-gradient(140deg,var(--clr-red-dk) 0%,#7B241C 38%,#fff 38%);display:flex;align-items:center;justify-content:center;padding:28px}
.pub-card{background:#fff;border-radius:16px;box-shadow:0 8px 40px rgba(0,0,0,.16);padding:40px 36px;width:100%;max-width:420px}
.pub-logo{text-align:center;margin-bottom:24px}
.pub-logo .ring{width:58px;height:58px;background:var(--clr-red);border-radius:16px;display:inline-flex;align-items:center;justify-content:center;font-size:25px;color:#fff;margin-bottom:10px}
.pub-logo h1{font-family:var(--font-head);font-size:1.4rem;color:var(--clr-red-dk)}
.pub-logo p{font-size:.76rem;color:var(--clr-g600)}
.pub-footer{text-align:center;margin-top:20px;font-size:.8rem;color:var(--clr-g600)}
.pub-footer a{color:var(--clr-red);font-weight:600}

/* public top-nav */
.pub-nav{position:fixed;top:0;left:0;right:0;background:#fff;box-shadow:var(--shadow);z-index:500;padding:0 26px;height:56px;display:flex;align-items:center;justify-content:space-between}
.pub-nav-logo{font-family:var(--font-head);color:var(--clr-red-dk);font-size:1.05rem;display:flex;align-items:center;gap:8px}
.pub-nav-logo i{color:var(--clr-red)}
.pub-nav-links{display:flex;gap:10px;align-items:center}
.pub-nav-links a{font-size:.84rem;color:var(--clr-g600);padding:5px 11px;border-radius:6px;transition:background .18s}
.pub-nav-links a:hover,.pub-nav-links a.active{background:var(--clr-red-pale);color:var(--clr-red-dk)}
.pub-nav-links .btn-red{color:#fff}
.pub-content{max-width:660px;margin:0 auto;padding:78px 22px 36px}

/* ═══════════════════════════════════════════════════════
   SURAT TUGAS (print page)
═══════════════════════════════════════════════════════ */
.st-page{max-width:680px;margin:36px auto;background:#fff;border-radius:10px;box-shadow:var(--shadow-md);padding:44px 40px}
.st-band{background:linear-gradient(135deg,var(--clr-red-dk),var(--clr-red));margin:-44px -40px 34px;padding:24px 40px;border-radius:10px 10px 0 0;text-align:center;color:#fff}
.st-band h1{font-family:var(--font-head);font-size:1.45rem;letter-spacing:.8px}
.st-band p{font-size:.76rem;opacity:.7;margin-top:3px}
.st-page h2{font-family:var(--font-head);color:var(--clr-red-dk);text-align:center;font-size:1.05rem;margin-bottom:20px}
.st-table{width:100%;margin-bottom:24px}
.st-table td{padding:7px 0;border-bottom:1px solid #eee;font-size:.89rem;vertical-align:top}
.st-table td:first-child{width:175px;font-weight:600;color:var(--clr-g600)}
.st-table td:nth-child(2){width:18px;color:var(--clr-g600)}
.st-isi{background:#FBF0EF;border-left:4px solid var(--clr-red);padding:14px 18px;border-radius:0 8px 8px 0;margin-bottom:22px}
.st-isi .lbl{font-size:.75rem;font-weight:600;color:var(--clr-red);text-transform:uppercase;letter-spacing:.5px;margin-bottom:5px}
.st-isi p{font-size:.87rem;color:#444;line-height:1.65}
.st-ttd{display:flex;justify-content:flex-end;margin-top:44px}
.st-ttd .inner{text-align:center}
.st-ttd .line{width:180px;height:1px;background:#333;margin:46px auto 7px}
.st-ttd p{font-size:.8rem;color:var(--clr-g600)}
.st-ttd .name{font-weight:600;color:var(--clr-g800);font-size:.86rem}
.st-footer{text-align:center;margin-top:36px;font-size:.72rem;color:var(--clr-g400)}

/* ═══════════════════════════════════════════════════════
   RESPONSIVE
═══════════════════════════════════════════════════════ */
@media(max-width:768px){
  .sidebar{transform:translateX(-100%)} .sidebar.open{transform:translateX(0)}
  .topbar{left:0!important} .main-wrap{margin-left:0!important;padding:16px}
  .form-row{grid-template-columns:1fr}
  .stepper{flex-wrap:wrap;gap:10px} .stepper::before{display:none}
  .detail-dl{grid-template-columns:100px 1fr}
}
@media print{
  .no-print{display:none!important}
  .st-page{margin:0;box-shadow:none;border-radius:0;padding:38px}
  .st-band{margin:-38px -38px 30px;border-radius:0}
  body{background:#fff}
}

/* ═══════════════════════════════════════════════════════
   UTILITIES
═══════════════════════════════════════════════════════ */
.mt1{margin-top:6px} .mt2{margin-top:12px} .mt3{margin-top:20px}
.mb2{margin-bottom:12px}
.text-center{text-align:center} .text-right{text-align:right}
.muted{color:var(--clr-g600);font-size:.8rem}
.divider{border:none;border-top:2px solid var(--clr-g200);margin:18px 0}
.actions{display:flex;gap:8px;flex-wrap:wrap}
</style>
@stack('styles')
</head>
<body>


@if(isset($layout) && $layout === 'app')

<aside class="sidebar {{ session('sb_open') ? '' : '' }}" id="sidebar">
 <div class="sb-logo">
  <img src="/images/E1.png" alt="Logo DUMAS" style="width:42px;height:42px;border-radius:12px;">
  <div><h1>DUMAS</h1><span>Pengaduan Masyarakat</span></div>
</div>

  <nav class="sb-nav">
   @if(auth()->user()->role === 'admin')
      <div class="sb-nav-label">Utama</div>
      <a href="{{ route('admin.pengaduan.index') }}" class="nav-link {{ request()->routeIs('admin.pengaduan.index') && !request()->query('status') ? 'active' : '' }}">
        <i class="fas fa-list-check"></i> Semua Pengaduan
      </a>
       <a href="{{ route('admin.staf-penanganan') }}" class="nav-link {{ request()->routeIs('admin.staf-penanganan') ? 'active' : '' }}">
        <i class="fas fa-user-tie"></i> Staf Penanganan
      </a>
      <div class="sb-nav-label">Filter Cepat</div>
      <a href="{{ route('admin.pengaduan.index') }}?status=menunggu_verifikasi" class="nav-link {{ request()->routeIs('admin.pengaduan.index') && request()->query('status') === 'menunggu_verifikasi' ? 'active' : '' }}">
        <i class="fas fa-hourglass-half"></i> Menunggu Verifikasi
      </a>
      <a href="{{ route('admin.pengaduan.index') }}?status=dalam_proses" class="nav-link {{ request()->routeIs('admin.pengaduan.index') && request()->query('status') === 'dalam_proses' ? 'active' : '' }}">
        <i class="fas fa-spinner"></i> Dalam Proses
      </a>
      <a href="{{ route('admin.pengaduan.index') }}?status=audit_investigasi" class="nav-link {{ request()->routeIs('admin.pengaduan.index') && request()->query('status') === 'audit_investigasi' ? 'active' : '' }}">
        <i class="fas fa-magnifying-glass"></i> Audit Investigasi
      </a>
      <a href="{{ route('admin.pengaduan.index') }}?status=selesai" class="nav-link {{ request()->routeIs('admin.pengaduan.index') && request()->query('status') === 'selesai' ? 'active' : '' }}">
        <i class="fas fa-check-circle"></i> Selesai
      </a>

       

    @elseif(auth()->user()->role === 'pimpinan')
      <div class="sb-nav-label">Utama</div>
      <a href="{{ route('pimpinan.dashboard') }}" class="nav-link {{ request()->routeIs('pimpinan.dashboard') ? 'active' : '' }}">
        <i class="fas fa-gauge-high"></i> Dashboard
      </a>
      <a href="{{ route('pimpinan.pengaduan.index') }}" class="nav-link {{ request()->routeIs('pimpinan.pengaduan.index') ? 'active' : '' }}">
        <i class="fas fa-file-lines"></i> Semua Pengaduan
      </a>
      <div class="sb-nav-label">Aksi</div>
      <a href="{{ route('pimpinan.pengaduan.index') }}?status=laporan" class="nav-link">
        <i class="fas fa-pen-fancy"></i> Menunggu Pengesahan
      </a>
    @endif
  </nav>

  <div class="sb-user">
    <div class="sb-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
    <div class="sb-user-info">
      <strong>{{ auth()->user()->name }}</strong>
      <span>{{ ucfirst(auth()->user()->role) }}</span>
    </div>
    <form action="{{ route('logout') }}" method="POST" style="margin:0">
      @csrf
      <button type="submit" class="sb-logout" title="Logout"><i class="fas fa-right-from-bracket"></i></button>
    </form>
  </div>
</aside>

<div class="overlay" id="overlay" onclick="toggleSB()"></div>

<header class="topbar" id="topbar">
  <div class="topbar-left">
    <button class="toggle-btn" onclick="toggleSB()"><i class="fas fa-bars"></i></button>
    <span class="topbar-title">@yield('page_title','Dashboard')</span>
  </div>
  <div class="topbar-right">
    <span class="role-badge">{{ auth()->user()->role }}</span>
  </div>
</header>

<main class="main-wrap" id="mainWrap">

  @if(session('success'))
    <div class="alert alert--ok"><i class="fas fa-check-circle"></i><span>{!! session('success') !!}</span></div>
  @endif
  @if(session('error'))
    <div class="alert alert--err"><i class="fas fa-exclamation-circle"></i><span>{{ session('error') }}</span></div>
  @endif
  @if($errors->any())
    <ul class="err-list">
      @foreach($errors->all() as $e)
        <li><i class="fas fa-exclamation-triangle"></i> {{ $e }}</li>
      @endforeach
    </ul>
  @endif

  @yield('content')
</main>


@else
  @yield('content')
@endif

<script>
function toggleSB(){
  const sb=document.getElementById('sidebar'),
        ov=document.getElementById('overlay'),
        tp=document.getElementById('topbar'),
        mw=document.getElementById('mainWrap');
  if(window.innerWidth<=768){
    sb.classList.toggle('open');
    ov.classList.toggle('show');
  } else {
    sb.classList.toggle('hidden');
    tp.classList.toggle('wide');
    mw.classList.toggle('wide');
  }
}
// file input preview
document.querySelectorAll('.file-drop').forEach(el=>{
  el.addEventListener('click',()=>el.querySelector('input')?.click());
});
document.querySelectorAll('.file-drop input').forEach(inp=>{
  inp.addEventListener('change',function(){
    const lbl=this.closest('.file-drop').querySelector('.file-name');
    if(lbl&&this.files[0]) lbl.textContent=this.files[0].name;
  });
});
</script>
@stack('scripts')
</body>
</html>

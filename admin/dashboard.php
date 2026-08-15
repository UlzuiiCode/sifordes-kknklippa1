<?php
/**
 * SI KLIPPA — Dashboard Operator
 */
session_start();

// Guard: harus sudah login
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../config/db.php';

$adminUser = htmlspecialchars($_SESSION['admin_user'] ?? 'Operator');

// Count dynamic stats
$totalBerita = (int)$pdo->query("SELECT COUNT(*) FROM berita")->fetchColumn();
$totalGaleri = (int)$pdo->query("SELECT COUNT(*) FROM galeri")->fetchColumn();
$totalDusun  = (int)$pdo->query("SELECT COUNT(*) FROM dusun")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard — SI Klippa</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Zilla+Slab:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
:root{
  --ink:#123A35;--teal:#1B5C53;--teal-soft:#2E7C6E;--sage:#8FC3B8;
  --gold:#B8901F;--gold-soft:#E4C765;--clay:#C1602E;
  --paper:#F6F2E6;--paper-deep:#EEE6D2;--ink-soft:#4B615D;
  --line:rgba(18,58,53,0.14);--line-strong:rgba(18,58,53,0.28);
  --shadow-sm:0 8px 20px -14px rgba(18,58,53,0.45);
  --shadow-lg:0 30px 60px -30px rgba(18,58,53,0.45);
  --radius:10px;--radius-sm:6px;--radius-lg:14px;
  --font-display:'Zilla Slab',Georgia,serif;
  --font-body:'Plus Jakarta Sans',-apple-system,sans-serif;
  --font-mono:'JetBrains Mono',ui-monospace,monospace;
}
*{box-sizing:border-box;margin:0;padding:0;}
body{
  font-family:var(--font-body);color:var(--ink);
  background:var(--paper);min-height:100vh;
  display:flex;-webkit-font-smoothing:antialiased;
}
::selection{background:var(--gold-soft);color:var(--ink);}
a{color:inherit;text-decoration:none;}

/* ---- SIDEBAR ---- */
.sidebar{
  width:270px;min-height:100vh;position:fixed;top:0;left:0;
  background:linear-gradient(180deg,var(--ink) 0%,#0C2622 100%);
  color:#fff;display:flex;flex-direction:column;
  z-index:40;transition:transform .3s ease;
}
.sidebar-brand{
  padding:28px 24px;display:flex;align-items:center;gap:12px;
  border-bottom:1px solid rgba(255,255,255,0.08);
}
.sidebar-brand-icon{
  width:40px;height:40px;border-radius:50%;overflow:hidden;
  border:1.5px solid rgba(255,255,255,0.2);flex:none;
}
.sidebar-brand-icon img{width:100%;height:100%;object-fit:cover;}
.sidebar-brand-text .top{
  font-family:var(--font-mono);font-size:10px;letter-spacing:.12em;
  text-transform:uppercase;color:var(--gold-soft);
}
.sidebar-brand-text .sub{
  font-family:var(--font-display);font-weight:700;font-size:17px;color:#fff;
}

.sidebar-nav{flex:1;padding:20px 0;}
.sidebar-nav a{
  display:flex;align-items:center;gap:14px;
  padding:13px 24px;font-size:14px;font-weight:500;
  color:rgba(255,255,255,0.75);transition:all .2s ease;
  border-left:3px solid transparent;
}
.sidebar-nav a:hover{
  color:#fff;background:rgba(255,255,255,0.08);
}
.sidebar-nav a.active{
  color:#fff;background:rgba(255,255,255,0.12);
  border-left-color:var(--gold-soft);font-weight:600;
}
.sidebar-nav a svg{width:20px;height:20px;flex:none;opacity:.8;}
.sidebar-nav a:hover svg, .sidebar-nav a.active svg{opacity:1;}

.sidebar-footer{
  padding:20px 24px;border-top:1px solid rgba(255,255,255,0.08);
}
.sidebar-user{
  display:flex;align-items:center;gap:12px;margin-bottom:14px;
}
.user-avatar{
  width:36px;height:36px;border-radius:50%;
  background:linear-gradient(135deg,var(--teal-soft),var(--sage));
  display:flex;align-items:center;justify-content:center;
  font-family:var(--font-display);font-weight:700;font-size:14px;flex:none;color:#fff;
}
.user-name{font-size:13px;font-weight:600;color:#fff;}
.user-role{font-family:var(--font-mono);font-size:10px;color:var(--sage);letter-spacing:.06em;text-transform:uppercase;}
.btn-logout{
  display:block;width:100%;padding:10px;text-align:center;
  border:1px solid rgba(255,255,255,0.15);border-radius:10px;
  color:rgba(255,255,255,0.6);font-size:13px;font-weight:500;
  transition:all .2s ease;background:none;cursor:pointer;
  font-family:var(--font-body);
}
.btn-logout:hover{
  border-color:var(--clay);color:var(--clay);background:rgba(193,96,46,0.08);
}

/* ---- MAIN CONTENT ---- */
.main{
  margin-left:270px;flex:1;min-height:100vh;
}
.topbar{
  position:sticky;top:0;z-index:30;
  background:rgba(246,242,230,0.92);backdrop-filter:blur(10px);
  border-bottom:1px solid var(--line);
  padding:18px 36px;display:flex;align-items:center;justify-content:space-between;
}
.topbar h2{
  font-family:var(--font-display);font-size:22px;font-weight:600;
}
.topbar-meta{
  font-family:var(--font-mono);font-size:11px;color:var(--ink-soft);
  letter-spacing:.04em;
}

.content{padding:36px;}

/* stat cards */
.stat-grid{
  display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:20px;
  margin-bottom:36px;
}
.stat-card{
  background:#fff;border:1px solid var(--line);border-radius:var(--radius);
  padding:24px;position:relative;overflow:hidden;
  transition:transform .2s ease,box-shadow .2s ease;
}
.stat-card:hover{transform:translateY(-2px);box-shadow:var(--shadow-sm);}
.stat-card::before{
  content:"";position:absolute;top:0;left:0;width:100%;height:3px;
  background:linear-gradient(90deg,var(--teal),var(--gold-soft));
}
.stat-card .stat-icon{
  width:42px;height:42px;border-radius:12px;
  background:var(--paper-deep);display:flex;align-items:center;justify-content:center;
  margin-bottom:14px;color:var(--teal);
}
.stat-card .stat-icon svg{width:22px;height:22px;}
.stat-card .stat-num{
  font-family:var(--font-display);font-size:28px;font-weight:700;
}
.stat-card .stat-lbl{font-size:13px;color:var(--ink-soft);margin-top:4px;}

/* feature cards */
.feature-grid{
  display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:20px;
}
.feature-card{
  background:#fff;border:1px solid var(--line);border-radius:var(--radius);
  padding:28px;position:relative;overflow:hidden;
  transition:transform .2s ease,box-shadow .2s ease;
  display:flex;flex-direction:column;justify-content:space-between;
}
.feature-card:hover{transform:translateY(-2px);box-shadow:var(--shadow-sm);border-color:var(--teal);}
.feature-card h3{
  font-family:var(--font-display);font-size:18px;margin-bottom:10px;
  display:flex;align-items:center;justify-content:space-between;
}
.feature-card p{font-size:13.5px;color:var(--ink-soft);line-height:1.6;margin-bottom:20px;}
.feature-card .feature-icon{
  width:48px;height:48px;border-radius:14px;margin-bottom:16px;
  display:flex;align-items:center;justify-content:center;
  color:#fff;
}
.feature-card .feature-icon svg{width:24px;height:24px;}
.fi-berita{background:linear-gradient(135deg,var(--teal),var(--ink));}
.fi-galeri{background:linear-gradient(135deg,var(--clay),var(--gold));}
.fi-dusun{background:linear-gradient(135deg,var(--gold),var(--teal-soft));}

.btn-open{
  display:inline-flex;align-items:center;justify-content:center;gap:8px;
  padding:10px 18px;border-radius:10px;background:var(--paper-deep);
  color:var(--ink);font-weight:600;font-size:13.5px;transition:all .2s;
}
.feature-card:hover .btn-open{
  background:var(--teal);color:#fff;
}

/* welcome banner */
.welcome-banner{
  background:linear-gradient(135deg,var(--ink),var(--teal));
  border-radius:var(--radius-lg);padding:36px 40px;
  color:#fff;margin-bottom:36px;position:relative;overflow:hidden;
  display:flex;align-items:center;justify-space-between;gap:20px;
}
.welcome-banner h3{
  font-family:var(--font-display);font-size:24px;color:#fff;margin-bottom:8px;
}
.welcome-banner p{color:rgba(255,255,255,0.75);font-size:14px;max-width:550px;}

.btn-view-site{
  display:inline-flex;align-items:center;gap:8px;padding:12px 20px;
  border-radius:999px;background:#fff;color:var(--ink);font-weight:700;
  font-size:13.5px;white-space:nowrap;box-shadow:var(--shadow-sm);transition:all .2s;
}
.btn-view-site:hover{background:var(--gold-soft);transform:translateY(-2px);}

.mobile-toggle{
  display:none;background:none;border:none;font-size:22px;
  cursor:pointer;color:var(--ink);padding:4px;
}

@media(max-width:860px){
  .sidebar{transform:translateX(-100%);}
  .sidebar.open{transform:translateX(0);}
  .main{margin-left:0;}
  .mobile-toggle{display:block;}
  .stat-grid{grid-template-columns:repeat(2,1fr);}
  .welcome-banner{flex-direction:column;align-items:flex-start;}
}
@media(max-width:540px){
  .stat-grid{grid-template-columns:1fr;}
  .content{padding:24px 18px;}
  .topbar{padding:14px 18px;}
  .welcome-banner{padding:28px 24px;}
}
</style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <div class="sidebar-brand-icon">
      <img src="../logo.png" alt="Logo">
    </div>
    <div class="sidebar-brand-text">
      <div class="top">Desa Digital</div>
      <div class="sub">Bandar Klippa</div>
    </div>
  </div>

  <nav class="sidebar-nav">
    <a href="dashboard.php" class="active">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
      Dashboard
    </a>
    <a href="berita.php">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
      Kelola Berita
    </a>
    <a href="galeri.php">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
      Kelola Galeri
    </a>
    <a href="dusun.php">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
      Kelola Dusun
    </a>
  </nav>

  <div class="sidebar-footer">
    <div class="sidebar-user">
      <div class="user-avatar"><?= strtoupper(mb_substr($adminUser, 0, 1)) ?></div>
      <div>
        <div class="user-name"><?= $adminUser ?></div>
        <div class="user-role">Operator</div>
      </div>
    </div>
    <a href="logout.php" class="btn-logout" id="btnLogout">Keluar</a>
  </div>
</aside>

<!-- MAIN -->
<div class="main">
  <header class="topbar">
    <div style="display:flex;align-items:center;gap:14px;">
      <button class="mobile-toggle" id="mobileToggle" aria-label="Menu">☰</button>
      <h2>Dashboard Admin</h2>
    </div>
    <div class="topbar-meta">SI KLIPPA v1.2</div>
  </header>

  <div class="content">
    <!-- Welcome -->
    <div class="welcome-banner">
      <div>
        <h3>Selamat datang, <?= $adminUser ?> 👋</h3>
        <p>Panel operator Desa Digital Bandar Klippa. Pilih menu di bawah atau di sidebar untuk mengelola berita, galeri foto, dan data dusun.</p>
      </div>
      <a href="../index.php" target="_blank" class="btn-view-site">Lihat Situs Publik ↗</a>
    </div>

    <!-- Stats -->
    <div class="stat-grid">
      <div class="stat-card">
        <div class="stat-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
        </div>
        <div class="stat-num">34.413</div>
        <div class="stat-lbl">Jiwa terdaftar</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
        </div>
        <div class="stat-num"><?= $totalDusun ?></div>
        <div class="stat-lbl">Dusun</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        </div>
        <div class="stat-num"><?= $totalBerita ?></div>
        <div class="stat-lbl">Berita di Database</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
        </div>
        <div class="stat-num"><?= $totalGaleri ?></div>
        <div class="stat-lbl">Foto Galeri</div>
      </div>
    </div>

    <!-- Active Management Features -->
    <h3 style="font-family:var(--font-display);font-size:20px;margin-bottom:20px;padding-bottom:12px;border-bottom:1px solid var(--line);">
      Fitur Pengelolaan Website
    </h3>
    <div class="feature-grid">
      <a href="berita.php" class="feature-card">
        <div>
          <div class="feature-icon fi-berita">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
          </div>
          <h3>Kelola Berita</h3>
          <p>Tambah, edit, dan hapus berita & pengumuman desa. Konten langsung otomatis tampil di halaman depan.</p>
        </div>
        <span class="btn-open">Buka Kelola Berita →</span>
      </a>

      <a href="galeri.php" class="feature-card">
        <div>
          <div class="feature-icon fi-galeri">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
          </div>
          <h3>Kelola Galeri</h3>
          <p>Upload dan atur foto dokumentasi kegiatan desa. Otomatis tampil di galeri foto halaman utama.</p>
        </div>
        <span class="btn-open">Buka Kelola Galeri →</span>
      </a>

      <a href="dusun.php" class="feature-card">
        <div>
          <div class="feature-icon fi-dusun">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
          </div>
          <h3>Kelola Dusun</h3>
          <p>Update nama-nama Kepala Dusun (Dusun I – XX). Perubahan langsung sinkron ke halaman publik.</p>
        </div>
        <span class="btn-open">Buka Kelola Dusun →</span>
      </a>
    </div>
  </div>
</div>

<script>
// Mobile sidebar toggle
const toggle = document.getElementById('mobileToggle');
const sidebar = document.getElementById('sidebar');
if (toggle && sidebar) {
  toggle.addEventListener('click', () => sidebar.classList.toggle('open'));
}
</script>
</body>
</html>

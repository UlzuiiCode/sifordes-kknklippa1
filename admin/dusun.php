<?php
/**
 * SI KLIPPA — Kelola Data Dusun (Edit nama Kepala Dusun)
 */
session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
require_once __DIR__ . '/../config/db.php';

$pesan = '';

// UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ids   = $_POST['id'] ?? [];
    $namas = $_POST['nama_kadus'] ?? [];

    foreach ($ids as $i => $id) {
        $nama = trim($namas[$i] ?? '');
        $pdo->prepare("UPDATE dusun SET nama_kadus = ? WHERE id = ?")->execute([$nama, $id]);
    }
    header('Location: dusun.php?msg=ok');
    exit;
}

if (isset($_GET['msg']) && $_GET['msg'] === 'ok') {
    $pesan = '✅ Data kepala dusun berhasil diperbarui.';
}

$daftar = $pdo->query("SELECT * FROM dusun ORDER BY nomor ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Dusun — SI Klippa</title>
<link href="https://fonts.googleapis.com/css2?family=Zilla+Slab:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
:root{--ink:#123A35;--teal:#1B5C53;--sage:#8FC3B8;--gold-soft:#E4C765;--clay:#C1602E;--paper:#F6F2E6;--paper-deep:#EEE6D2;--ink-soft:#4B615D;--line:rgba(18,58,53,0.14);--line-strong:rgba(18,58,53,0.28);--shadow-sm:0 8px 20px -14px rgba(18,58,53,0.45);--radius:16px;--radius-sm:10px;--font-display:'Zilla Slab',Georgia,serif;--font-body:'Plus Jakarta Sans',sans-serif;--font-mono:'JetBrains Mono',monospace;}
*{box-sizing:border-box;margin:0;padding:0;}body{font-family:var(--font-body);color:var(--ink);background:var(--paper);min-height:100vh;}a{color:inherit;text-decoration:none;}
.topbar{background:rgba(246,242,230,0.92);backdrop-filter:blur(10px);border-bottom:1px solid var(--line);padding:16px 32px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:30;}
.topbar h1{font-family:var(--font-display);font-size:22px;}
.topbar-links{display:flex;gap:16px;align-items:center;}
.topbar-links a{font-size:13.5px;font-weight:500;color:var(--ink-soft);padding:8px 16px;border-radius:8px;transition:all .2s;}
.topbar-links a:hover{background:var(--paper-deep);color:var(--ink);}
.topbar-links a.active{background:var(--ink);color:#fff;}
.wrap{max-width:900px;margin:0 auto;padding:32px 28px;}
.msg{padding:12px 16px;border-radius:var(--radius-sm);font-size:13.5px;font-weight:500;margin-bottom:24px;background:rgba(27,92,83,0.1);color:var(--teal);}
.form-card{background:#fff;border:1px solid var(--line);border-radius:var(--radius);padding:28px;}
.form-card h2{font-family:var(--font-display);font-size:18px;margin-bottom:8px;}
.form-card p.sub{font-size:13px;color:var(--ink-soft);margin-bottom:24px;}
.dusun-list{display:grid;grid-template-columns:repeat(auto-fill,minmax(380px,1fr));gap:12px;margin-bottom:24px;}
.dusun-row{display:flex;align-items:center;gap:14px;padding:12px 16px;border:1px solid var(--line);border-radius:var(--radius-sm);background:var(--paper);transition:border-color .2s;}
.dusun-row:focus-within{border-color:var(--teal);background:#fff;}
.dusun-badge{width:44px;height:44px;border-radius:50%;background:linear-gradient(150deg,var(--teal),var(--ink));color:#fff;display:flex;align-items:center;justify-content:center;font-family:var(--font-display);font-weight:700;font-size:13px;flex:none;}
.dusun-label{font-family:var(--font-mono);font-size:11px;letter-spacing:.06em;text-transform:uppercase;color:var(--ink-soft);margin-bottom:4px;}
.dusun-input{flex:1;}
.dusun-input input{width:100%;padding:8px 12px;border:1.5px solid var(--line-strong);border-radius:8px;font-family:var(--font-body);font-size:14px;font-weight:600;color:var(--ink);outline:none;background:transparent;}
.dusun-input input:focus{border-color:var(--teal);background:#fff;}
.btn{padding:14px 32px;border:none;border-radius:10px;font-family:var(--font-body);font-size:15px;font-weight:700;cursor:pointer;transition:transform .2s;background:linear-gradient(135deg,var(--teal),var(--ink));color:#fff;box-shadow:var(--shadow-sm);}
.btn:hover{transform:translateY(-2px);}
</style>
</head>
<body>
<div class="topbar">
  <h1>Kelola Dusun</h1>
  <div class="topbar-links">
    <a href="dashboard.php">Dashboard</a>
    <a href="berita.php">Berita</a>
    <a href="galeri.php">Galeri</a>
    <a href="dusun.php" class="active">Dusun</a>
    <a href="logout.php">Keluar</a>
  </div>
</div>

<div class="wrap">
  <?php if ($pesan): ?>
    <div class="msg"><?= $pesan ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="form-card">
      <h2>Data Kepala Dusun I – XX</h2>
      <p class="sub">Edit nama kepala dusun lalu klik "Simpan Semua" di bawah. Perubahan akan tampil di halaman publik.</p>

      <div class="dusun-list">
      <?php foreach ($daftar as $d): ?>
        <div class="dusun-row">
          <input type="hidden" name="id[]" value="<?= $d['id'] ?>">
          <div class="dusun-badge"><?= htmlspecialchars($d['label_romawi']) ?></div>
          <div class="dusun-input">
            <div class="dusun-label">Dusun <?= htmlspecialchars($d['label_romawi']) ?></div>
            <input type="text" name="nama_kadus[]" value="<?= htmlspecialchars($d['nama_kadus']) ?>" placeholder="Nama Kepala Dusun">
          </div>
        </div>
      <?php endforeach; ?>
      </div>

      <button type="submit" class="btn">Simpan Semua Perubahan</button>
    </div>
  </form>
</div>
</body>
</html>

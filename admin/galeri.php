<?php
/**
 * SI KLIPPA — Kelola Galeri (Upload + Hapus)
 */
session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
require_once __DIR__ . '/../config/db.php';

$pesan = '';
$uploadDir = __DIR__ . '/../assets/galeri/';
if (!is_dir($uploadDir)) {
    @mkdir($uploadDir, 0755, true);
}

// DELETE
if (isset($_GET['hapus'])) {
    $stmt = $pdo->prepare("SELECT filename FROM galeri WHERE id = ?");
    $stmt->execute([$_GET['hapus']]);
    $row = $stmt->fetch();
    if ($row && strpos($row['filename'], 'data:image') !== 0) {
        $filepath = $uploadDir . $row['filename'];
        if (file_exists($filepath)) @unlink($filepath);
    }
    $pdo->prepare("DELETE FROM galeri WHERE id = ?")->execute([$_GET['hapus']]);
    header('Location: galeri.php?msg=hapus');
    exit;
}

// UPLOAD
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $caption = trim($_POST['caption'] ?? '');

    if ($caption === '') {
        $pesan = '❌ Caption harus diisi.';
    } elseif (!isset($_FILES['foto']) || $_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
        $pesan = '❌ Pilih file foto untuk diupload.';
    } else {
        $file = $_FILES['foto'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp','gif'];

        if (!in_array($ext, $allowed)) {
            $pesan = '❌ Format file tidak didukung. Gunakan JPG, PNG, atau WebP.';
        } elseif ($file['size'] > 5 * 1024 * 1024) {
            $pesan = '❌ Ukuran file maksimal 5 MB.';
        } else {
            $newName = 'galeri-' . time() . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
            $targetFile = $uploadDir . $newName;
            
            $storedFilename = '';
            if (@move_uploaded_file($file['tmp_name'], $targetFile)) {
                $storedFilename = $newName;
            } else {
                // Fallback for Vercel Serverless read-only filesystem
                $mime = mime_content_type($file['tmp_name']) ?: 'image/' . $ext;
                $data = file_get_contents($file['tmp_name']);
                $storedFilename = 'data:' . $mime . ';base64,' . base64_encode($data);
            }

            $urutan = (int)($pdo->query("SELECT COALESCE(MAX(urutan),0)+1 FROM galeri")->fetchColumn());
            $stmt = $pdo->prepare("INSERT INTO galeri (caption, filename, urutan) VALUES (?, ?, ?)");
            $stmt->execute([$caption, $storedFilename, $urutan]);
            header('Location: galeri.php?msg=upload');
            exit;
        }
    }
}

if (isset($_GET['msg'])) {
    $msgs = ['upload'=>'✅ Foto berhasil diupload.','hapus'=>'✅ Foto berhasil dihapus.'];
    $pesan = $msgs[$_GET['msg']] ?? '';
}

$daftar = $pdo->query("SELECT * FROM galeri ORDER BY urutan ASC, id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Galeri — SI Klippa</title>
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
.msg{padding:12px 16px;border-radius:var(--radius-sm);font-size:13.5px;font-weight:500;margin-bottom:24px;}
.msg.ok{background:rgba(27,92,83,0.1);color:var(--teal);}
.msg.err{background:rgba(193,96,46,0.1);color:var(--clay);}
.form-card{background:#fff;border:1px solid var(--line);border-radius:var(--radius);padding:28px;margin-bottom:32px;}
.form-card h2{font-family:var(--font-display);font-size:18px;margin-bottom:20px;}
.form-row{margin-bottom:16px;}
.form-row label{display:block;font-size:13px;font-weight:600;margin-bottom:6px;}
.form-row input[type=text]{width:100%;padding:12px 16px;border:1.5px solid var(--line-strong);border-radius:10px;font-family:var(--font-body);font-size:14px;outline:none;background:var(--paper);}
.form-row input:focus{border-color:var(--teal);background:#fff;}
.file-input{display:flex;align-items:center;gap:12px;}
.file-input input[type=file]{font-family:var(--font-body);font-size:13px;}
.btn{padding:12px 24px;border:none;border-radius:10px;font-family:var(--font-body);font-size:14px;font-weight:600;cursor:pointer;transition:transform .2s;}
.btn-primary{background:linear-gradient(135deg,var(--teal),var(--ink));color:#fff;box-shadow:var(--shadow-sm);}
.btn-primary:hover{transform:translateY(-2px);}

.galeri-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:16px;}
.galeri-card{background:#fff;border:1px solid var(--line);border-radius:var(--radius);overflow:hidden;transition:transform .2s,box-shadow .2s;}
.galeri-card:hover{transform:translateY(-2px);box-shadow:var(--shadow-sm);}
.galeri-card img{width:100%;height:160px;object-fit:cover;display:block;}
.galeri-card-body{padding:14px 16px;}
.galeri-card-body p{font-size:13.5px;font-weight:600;margin-bottom:10px;}
.galeri-card-body .hapus-btn{display:inline-block;padding:6px 14px;border-radius:8px;font-size:12px;font-weight:600;background:rgba(193,96,46,0.1);color:var(--clay);}
.galeri-card-body .hapus-btn:hover{background:rgba(193,96,46,0.2);}
.empty{text-align:center;padding:40px;color:var(--ink-soft);font-size:14px;}
</style>
</head>
<body>
<div class="topbar">
  <h1>Kelola Galeri</h1>
  <div class="topbar-links">
    <a href="dashboard.php">Dashboard</a>
    <a href="berita.php">Berita</a>
    <a href="galeri.php" class="active">Galeri</a>
    <a href="dusun.php">Dusun</a>
    <a href="logout.php">Keluar</a>
  </div>
</div>

<div class="wrap">
  <?php if ($pesan): ?>
    <div class="msg <?= str_starts_with($pesan,'✅') ? 'ok' : 'err' ?>"><?= $pesan ?></div>
  <?php endif; ?>

  <div class="form-card">
    <h2>Upload Foto Baru</h2>
    <form method="POST" enctype="multipart/form-data">
      <div class="form-row">
        <label for="caption">Caption / Keterangan</label>
        <input type="text" id="caption" name="caption" required placeholder="contoh: Gotong royong warga" value="<?= htmlspecialchars($_POST['caption'] ?? '') ?>">
      </div>
      <div class="form-row">
        <label>Pilih Foto (max 5 MB, format JPG/PNG/WebP)</label>
        <div class="file-input">
          <input type="file" name="foto" accept="image/*" required>
        </div>
      </div>
      <button type="submit" class="btn btn-primary" style="margin-top:12px;">Upload Foto</button>
    </form>
  </div>

  <h2 style="font-family:var(--font-display);font-size:18px;margin-bottom:16px;">Galeri Foto (<?= count($daftar) ?>)</h2>
  <?php if (empty($daftar)): ?>
    <div class="empty">Belum ada foto. Upload foto pertama di atas.</div>
  <?php else: ?>
    <div class="galeri-grid">
    <?php foreach ($daftar as $g): ?>
      <?php 
        $gSrc = (strpos($g['filename'], 'data:image') === 0) 
          ? $g['filename'] 
          : '../assets/galeri/' . $g['filename'];
      ?>
      <div class="galeri-card">
        <img src="<?= htmlspecialchars($gSrc) ?>" alt="<?= htmlspecialchars($g['caption']) ?>">
        <div class="galeri-card-body">
          <p><?= htmlspecialchars($g['caption']) ?></p>
          <a href="?hapus=<?= $g['id'] ?>" class="hapus-btn" onclick="return confirm('Hapus foto ini?')">Hapus</a>
        </div>
      </div>
    <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
</body>
</html>

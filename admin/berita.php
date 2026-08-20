<?php
/**
 * SI KLIPPA — Kelola Berita (CRUD + Upload Foto)
 */
session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
require_once __DIR__ . '/../config/db.php';

$uploadDir = __DIR__ . '/../assets/berita/';
if (!is_dir($uploadDir)) {
    @mkdir($uploadDir, 0755, true);
}

$pesan = '';
$edit = null;

// DELETE
if (isset($_GET['hapus'])) {
    $stmt = $pdo->prepare("SELECT gambar FROM berita WHERE id = ?");
    $stmt->execute([$_GET['hapus']]);
    $b = $stmt->fetch();
    if ($b && $b['gambar'] && strpos($b['gambar'], 'data:image') !== 0) {
        $imgPath = $uploadDir . $b['gambar'];
        if (file_exists($imgPath)) @unlink($imgPath);
    }
    $stmt = $pdo->prepare("DELETE FROM berita WHERE id = ?");
    $stmt->execute([$_GET['hapus']]);
    header('Location: berita.php?msg=hapus');
    exit;
}

// EDIT — load data
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM berita WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch();
}

// SAVE (add / update)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul   = trim($_POST['judul'] ?? '');
    $isi     = trim($_POST['isi'] ?? '');
    $tanggal = $_POST['tanggal'] ?? date('Y-m-d');
    $editId  = $_POST['edit_id'] ?? '';

    if ($judul === '') {
        $pesan = '❌ Judul harus diisi.';
    } else {
        $gambarName = null;

        // Handle Image Upload
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['gambar'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','webp','gif'];

            if (in_array($ext, $allowed) && $file['size'] <= 5 * 1024 * 1024) {
                $filename = 'berita-' . time() . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
                $targetFile = $uploadDir . $filename;
                
                if (@move_uploaded_file($file['tmp_name'], $targetFile)) {
                    $gambarName = $filename;
                    if ($editId && !empty($edit['gambar']) && strpos($edit['gambar'], 'data:image') !== 0) {
                        $oldPath = $uploadDir . $edit['gambar'];
                        if (file_exists($oldPath)) @unlink($oldPath);
                    }
                } else {
                    // Fallback for Vercel Serverless read-only filesystem
                    $mime = mime_content_type($file['tmp_name']) ?: 'image/' . $ext;
                    $data = file_get_contents($file['tmp_name']);
                    $gambarName = 'data:' . $mime . ';base64,' . base64_encode($data);
                }
            }
        }

        if ($editId) {
            if ($gambarName) {
                $stmt = $pdo->prepare("UPDATE berita SET judul=?, isi=?, tanggal=?, gambar=? WHERE id=?");
                $stmt->execute([$judul, $isi, $tanggal, $gambarName, $editId]);
            } else {
                $stmt = $pdo->prepare("UPDATE berita SET judul=?, isi=?, tanggal=? WHERE id=?");
                $stmt->execute([$judul, $isi, $tanggal, $editId]);
            }
            header('Location: berita.php?msg=update');
            exit;
        } else {
            $stmt = $pdo->prepare("INSERT INTO berita (judul, isi, tanggal, gambar) VALUES (?, ?, ?, ?)");
            $stmt->execute([$judul, $isi, $tanggal, $gambarName]);
            header('Location: berita.php?msg=tambah');
            exit;
        }
    }
}

if (isset($_GET['msg'])) {
    $msgs = ['tambah'=>'✅ Berita berhasil ditambahkan.','update'=>'✅ Berita berhasil diperbarui.','hapus'=>'✅ Berita berhasil dihapus.'];
    $pesan = $msgs[$_GET['msg']] ?? '';
}

$daftar = $pdo->query("SELECT * FROM berita ORDER BY tanggal DESC, id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Berita — SI Klippa</title>
<link href="https://fonts.googleapis.com/css2?family=Zilla+Slab:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
:root{--ink:#123A35;--teal:#1B5C53;--teal-soft:#2E7C6E;--sage:#8FC3B8;--gold:#B8901F;--gold-soft:#E4C765;--clay:#C1602E;--paper:#F6F2E6;--paper-deep:#EEE6D2;--ink-soft:#4B615D;--line:rgba(18,58,53,0.14);--line-strong:rgba(18,58,53,0.28);--shadow-sm:0 8px 20px -14px rgba(18,58,53,0.45);--radius:16px;--radius-sm:10px;--font-display:'Zilla Slab',Georgia,serif;--font-body:'Plus Jakarta Sans',sans-serif;--font-mono:'JetBrains Mono',monospace;}
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:var(--font-body);color:var(--ink);background:var(--paper);min-height:100vh;-webkit-font-smoothing:antialiased;}
a{color:inherit;text-decoration:none;}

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
.form-row input,.form-row textarea{width:100%;padding:12px 16px;border:1.5px solid var(--line-strong);border-radius:10px;font-family:var(--font-body);font-size:14px;outline:none;transition:border-color .2s;background:var(--paper);resize:vertical;}
.form-row input:focus,.form-row textarea:focus{border-color:var(--teal);background:#fff;}
.form-actions{display:flex;gap:10px;margin-top:20px;}
.btn{padding:12px 24px;border:none;border-radius:10px;font-family:var(--font-body);font-size:14px;font-weight:600;cursor:pointer;transition:transform .2s,box-shadow .2s;}
.btn-primary{background:linear-gradient(135deg,var(--teal),var(--ink));color:#fff;box-shadow:var(--shadow-sm);}
.btn-primary:hover{transform:translateY(-2px);}
.btn-secondary{background:var(--paper-deep);color:var(--ink);}

table{width:100%;border-collapse:collapse;background:#fff;border-radius:var(--radius);overflow:hidden;border:1px solid var(--line);}
th{background:var(--paper-deep);text-align:left;padding:14px 18px;font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:var(--ink-soft);font-family:var(--font-mono);}
td{padding:14px 18px;border-top:1px solid var(--line);font-size:14px;vertical-align:top;}
tr:hover td{background:rgba(246,242,230,0.5);}
.thumb-mini{width:54px;height:54px;border-radius:8px;object-fit:cover;background:var(--teal);}
.aksi{display:flex;gap:8px;}
.aksi a{padding:6px 14px;border-radius:8px;font-size:12px;font-weight:600;}
.aksi .edit{background:rgba(27,92,83,0.1);color:var(--teal);}
.aksi .edit:hover{background:rgba(27,92,83,0.2);}
.aksi .hapus{background:rgba(193,96,46,0.1);color:var(--clay);}
.aksi .hapus:hover{background:rgba(193,96,46,0.2);}
.empty{text-align:center;padding:40px;color:var(--ink-soft);font-size:14px;}
</style>
</head>
<body>
<div class="topbar">
  <h1>Kelola Berita</h1>
  <div class="topbar-links">
    <a href="dashboard.php">Dashboard</a>
    <a href="berita.php" class="active">Berita</a>
    <a href="galeri.php">Galeri</a>
    <a href="dusun.php">Dusun</a>
    <a href="logout.php">Keluar</a>
  </div>
</div>

<div class="wrap">
  <?php if ($pesan): ?>
    <div class="msg <?= str_starts_with($pesan,'✅') ? 'ok' : 'err' ?>"><?= $pesan ?></div>
  <?php endif; ?>

  <div class="form-card">
    <h2><?= $edit ? 'Edit Berita' : 'Tambah Berita Baru' ?></h2>
    <form method="POST" enctype="multipart/form-data">
      <?php if ($edit): ?><input type="hidden" name="edit_id" value="<?= $edit['id'] ?>"><?php endif; ?>
      <div class="form-row">
        <label for="judul">Judul Berita</label>
        <input type="text" id="judul" name="judul" required value="<?= htmlspecialchars($edit['judul'] ?? $_POST['judul'] ?? '') ?>">
      </div>
      <div class="form-row">
        <label for="tanggal">Tanggal</label>
        <input type="date" id="tanggal" name="tanggal" required value="<?= htmlspecialchars($edit['tanggal'] ?? $_POST['tanggal'] ?? date('Y-m-d')) ?>">
      </div>
      <div class="form-row">
        <label for="gambar">Foto Berita (opsional - JPG/PNG/WebP, max 5MB)</label>
        <input type="file" id="gambar" name="gambar" accept="image/*">
        <?php if (!empty($edit['gambar'])): ?>
          <p style="font-size:12px;color:var(--ink-soft);margin-top:6px;">Foto saat ini: <b><?= htmlspecialchars($edit['gambar']) ?></b></p>
        <?php endif; ?>
      </div>
      <div class="form-row">
        <label for="isi">Isi Berita</label>
        <textarea id="isi" name="isi" rows="5" placeholder="Tulis isi berita..."><?= htmlspecialchars($edit['isi'] ?? $_POST['isi'] ?? '') ?></textarea>
      </div>
      <div class="form-actions">
        <button type="submit" class="btn btn-primary"><?= $edit ? 'Simpan Perubahan' : 'Tambah Berita' ?></button>
        <?php if ($edit): ?><a href="berita.php" class="btn btn-secondary">Batal</a><?php endif; ?>
      </div>
    </form>
  </div>

  <h2 style="font-family:var(--font-display);font-size:18px;margin-bottom:16px;">Daftar Berita (<?= count($daftar) ?>)</h2>
  <?php if (empty($daftar)): ?>
    <div class="empty">Belum ada berita. Tambahkan berita pertama di atas.</div>
  <?php else: ?>
    <table>
      <thead><tr><th>Foto</th><th>Tanggal</th><th>Judul</th><th>Aksi</th></tr></thead>
      <tbody>
      <?php foreach ($daftar as $b): ?>
        <tr>
          <td>
            <?php 
              $thumbSrc = '';
              if (!empty($b['gambar'])) {
                  if (strpos($b['gambar'], 'data:image') === 0) {
                      $thumbSrc = $b['gambar'];
                  } elseif (file_exists(__DIR__ . '/../assets/berita/' . $b['gambar'])) {
                      $thumbSrc = '../assets/berita/' . $b['gambar'];
                  }
              }
            ?>
            <?php if ($thumbSrc): ?>
              <img src="<?= htmlspecialchars($thumbSrc) ?>" class="thumb-mini" alt="Foto">
            <?php else: ?>
              <div class="thumb-mini" style="display:flex;align-items:center;justify-content:center;color:#fff;font-size:10px;">No Foto</div>
            <?php endif; ?>
          </td>
          <td style="white-space:nowrap;font-family:var(--font-mono);font-size:12px;color:var(--clay);"><?= date('d M Y', strtotime($b['tanggal'])) ?></td>
          <td><strong><?= htmlspecialchars($b['judul']) ?></strong><br><span style="font-size:12.5px;color:var(--ink-soft);"><?= mb_strimwidth(htmlspecialchars($b['isi']), 0, 100, '...') ?></span></td>
          <td>
            <div class="aksi">
              <a href="?edit=<?= $b['id'] ?>" class="edit">Edit</a>
              <a href="?hapus=<?= $b['id'] ?>" class="hapus" onclick="return confirm('Hapus berita ini?')">Hapus</a>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>
</body>
</html>

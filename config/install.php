<?php
/**
 * SI KLIPPA — Installer (sekali pakai)
 * Buka file ini di browser untuk setup database + buat akun admin.
 * HAPUS FILE INI setelah selesai install!
 */

$host = 'localhost';
$user = 'root';
$pass = '';  // default XAMPP
$dbname = 'siklippa';

$pesan = '';
$sukses = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adminUser = trim($_POST['username'] ?? '');
    $adminPass = $_POST['password'] ?? '';
    $adminPass2 = $_POST['password2'] ?? '';

    if ($adminUser === '' || $adminPass === '') {
        $pesan = '❌ Username dan password harus diisi.';
    } elseif (strlen($adminPass) < 6) {
        $pesan = '❌ Password minimal 6 karakter.';
    } elseif ($adminPass !== $adminPass2) {
        $pesan = '❌ Password dan konfirmasi tidak cocok.';
    } else {
        try {
            // 1. Hapus & buat ulang database (bersihkan tablespace corrupt)
            $pdo = new PDO("mysql:host=$host", $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
            ]);
            $pdo->exec("DROP DATABASE IF EXISTS `$dbname`");
            $pdo->exec("CREATE DATABASE `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $pdo->exec("USE `$dbname`");

            // 2. Buat tabel admin
            $pdo->exec("
                CREATE TABLE admin (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    username VARCHAR(50) UNIQUE NOT NULL,
                    password_hash VARCHAR(255) NOT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB
            ");

            // 3. Buat tabel berita
            $pdo->exec("
                CREATE TABLE berita (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    judul VARCHAR(255) NOT NULL,
                    isi TEXT,
                    tanggal DATE NOT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB
            ");

            // 4. Buat tabel galeri
            $pdo->exec("
                CREATE TABLE galeri (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    caption VARCHAR(255) NOT NULL,
                    filename VARCHAR(255) NOT NULL,
                    urutan INT DEFAULT 0,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB
            ");

            // 5. Buat tabel dusun + isi data awal
            $pdo->exec("
                CREATE TABLE dusun (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    nomor INT NOT NULL,
                    label_romawi VARCHAR(10) NOT NULL,
                    nama_kadus VARCHAR(100) NOT NULL DEFAULT ''
                ) ENGINE=InnoDB
            ");
            $dusunData = [
                ['I','Arianto'],['II','Sarmadiono'],['III','Sutrisno'],['IV','Ngatemin'],
                ['V','Sumardi'],['VI','Dasrizal'],['VII','Tri Purwanto'],['VIII','Eka Syahputra'],
                ['IX','Abdul Rahman'],['X','Amjah'],['XI','Jono Santoso'],['XII','Saharuddin'],
                ['XIII','Halomoan MTD'],['XIV','M. Masrik'],['XV','M. Asnawi'],['XVI','Lokot M.S'],
                ['XVII','Suprianto'],['XVIII','Salidin Maha'],['XIX','M. Hanafi'],['XX','Warsito']
            ];
            $stmtD = $pdo->prepare("INSERT INTO dusun (nomor, label_romawi, nama_kadus) VALUES (?, ?, ?)");
            foreach ($dusunData as $i => $d) {
                $stmtD->execute([$i + 1, $d[0], $d[1]]);
            }

            // 3. Cek apakah username sudah ada
            $stmt = $pdo->prepare("SELECT id FROM admin WHERE username = ?");
            $stmt->execute([$adminUser]);
            if ($stmt->fetch()) {
                $pesan = '⚠️ Username "' . htmlspecialchars($adminUser) . '" sudah ada di database.';
            } else {
                // 4. Insert admin
                $hash = password_hash($adminPass, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO admin (username, password_hash) VALUES (?, ?)");
                $stmt->execute([$adminUser, $hash]);

                $sukses = true;
                $pesan = '✅ Berhasil! Database dan akun admin sudah dibuat.';
            }
        } catch (PDOException $e) {
            $pesan = '❌ Error database: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Install — SI Klippa</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{
  font-family:'Plus Jakarta Sans',sans-serif;
  background:#123A35;min-height:100vh;
  display:flex;align-items:center;justify-content:center;padding:24px;
  color:#123A35;
}
.card{
  background:#fff;border-radius:20px;padding:40px 36px;
  max-width:460px;width:100%;
  box-shadow:0 30px 80px -20px rgba(0,0,0,0.4);
}
h1{font-size:22px;margin-bottom:6px;}
.sub{font-size:13px;color:#4B615D;margin-bottom:28px;line-height:1.5;}
label{display:block;font-size:13px;font-weight:600;margin-bottom:6px;}
input{
  width:100%;padding:12px 16px;border:1.5px solid rgba(18,58,53,0.2);
  border-radius:10px;font-size:14px;font-family:inherit;margin-bottom:18px;
  outline:none;transition:border-color .2s;
}
input:focus{border-color:#1B5C53;}
button{
  width:100%;padding:14px;border:none;border-radius:10px;
  background:linear-gradient(135deg,#1B5C53,#123A35);
  color:#fff;font-size:15px;font-weight:700;cursor:pointer;
  font-family:inherit;transition:transform .2s;
}
button:hover{transform:translateY(-2px);}
.msg{
  padding:14px 16px;border-radius:10px;font-size:13.5px;
  margin-bottom:20px;line-height:1.5;font-weight:500;
}
.msg.err{background:rgba(193,96,46,0.1);color:#C1602E;}
.msg.ok{background:rgba(27,92,83,0.1);color:#1B5C53;}
.steps{
  margin-top:20px;padding:16px;background:#F6F2E6;border-radius:10px;
  font-size:13px;line-height:1.8;color:#4B615D;
}
.steps b{color:#123A35;}
.steps a{color:#1B5C53;text-decoration:underline;}
.warn{
  margin-top:16px;padding:12px;border-radius:8px;
  background:rgba(228,199,101,0.15);font-size:12px;color:#8B6914;
  text-align:center;
}
</style>
</head>
<body>
<div class="card">
  <h1>🛠️ Install SI Klippa</h1>
  <p class="sub">Script ini akan otomatis: buat database → buat tabel → buat akun admin.<br>Pastikan <b>XAMPP (Apache + MySQL)</b> sudah nyala.</p>

  <?php if ($pesan): ?>
    <div class="msg <?= $sukses ? 'ok' : 'err' ?>"><?= $pesan ?></div>
  <?php endif; ?>

  <?php if ($sukses): ?>
    <div class="steps">
      <b>Langkah selanjutnya:</b><br>
      1. <a href="../admin/login.php">Klik di sini untuk login</a><br>
      2. <b>Hapus file install.php ini</b> supaya aman!
    </div>
  <?php else: ?>
    <form method="POST">
      <label for="username">Username Admin</label>
      <input type="text" id="username" name="username" placeholder="contoh: admin" required
             value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">

      <label for="password">Password</label>
      <input type="password" id="password" name="password" placeholder="Minimal 6 karakter" required>

      <label for="password2">Konfirmasi Password</label>
      <input type="password" id="password2" name="password2" placeholder="Ketik ulang password" required>

      <button type="submit">Buat Database & Akun Admin</button>
    </form>
  <?php endif; ?>

  <div class="warn">⚠️ Hapus file ini setelah selesai install. Jangan biarkan bisa diakses publik.</div>
</div>
</body>
</html>

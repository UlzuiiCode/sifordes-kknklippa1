<?php
/**
 * SI KLIPPA — Login Operator (Admin)
 */
session_start();

// Kalau sudah login, langsung ke dashboard
if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

require_once __DIR__ . '/../config/db.php';

$error = '';

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $error = 'Sesi tidak valid. Silakan coba lagi.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            $error = 'Username dan password harus diisi.';
        } else {
            $stmt = $pdo->prepare('SELECT id, password_hash FROM admin WHERE username = :u LIMIT 1');
            $stmt->execute([':u' => $username]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password_hash'])) {
                // Regenerate session ID to prevent fixation
                session_regenerate_id(true);
                $_SESSION['admin_id']   = $admin['id'];
                $_SESSION['admin_user'] = $username;
                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Username atau password salah.';
            }
        }
    }
}

$csrf = $_SESSION['csrf_token'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Operator — SI Klippa</title>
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
  --radius:16px;--radius-lg:26px;
  --font-display:'Zilla Slab',Georgia,serif;
  --font-body:'Plus Jakarta Sans',-apple-system,sans-serif;
  --font-mono:'JetBrains Mono',ui-monospace,monospace;
}
*{box-sizing:border-box;margin:0;padding:0;}
html{min-height:100%;}
body{
  font-family:var(--font-body);color:var(--ink);
  min-height:100vh;display:flex;align-items:center;justify-content:center;
  background:linear-gradient(145deg,var(--ink) 0%,var(--teal) 50%,#0C2622 100%);
  padding:24px;
  -webkit-font-smoothing:antialiased;
}
::selection{background:var(--gold-soft);color:var(--ink);}

/* floating particles (decorative) */
body::before,body::after{
  content:"";position:fixed;border-radius:50%;pointer-events:none;
  background:radial-gradient(circle,rgba(228,199,101,0.12),transparent 70%);
}
body::before{width:500px;height:500px;top:-120px;right:-80px;animation:float 18s ease-in-out infinite;}
body::after{width:360px;height:360px;bottom:-80px;left:-60px;animation:float 22s ease-in-out infinite reverse;}
@keyframes float{0%,100%{transform:translate(0,0)}50%{transform:translate(30px,-30px)}}

.login-container{
  width:100%;max-width:440px;
  animation:slideUp .6s cubic-bezier(.2,.7,.3,1) both;
}
@keyframes slideUp{from{opacity:0;transform:translateY(24px)}to{opacity:1;transform:none}}

/* brand header */
.login-brand{
  text-align:center;margin-bottom:36px;
}
.login-brand-icon{
  width:64px;height:64px;border-radius:50%;
  background:rgba(255,255,255,0.1);border:1.5px solid rgba(255,255,255,0.2);
  display:inline-flex;align-items:center;justify-content:center;
  margin-bottom:16px;backdrop-filter:blur(8px);
}
.login-brand-icon img{width:48px;height:48px;border-radius:50%;object-fit:cover;}
.login-brand h1{
  font-family:var(--font-display);font-size:26px;color:#fff;margin-bottom:6px;
}
.login-brand p{
  font-family:var(--font-mono);font-size:12px;letter-spacing:.1em;
  text-transform:uppercase;color:var(--sage);
}

/* card */
.login-card{
  background:rgba(255,255,255,0.95);
  backdrop-filter:blur(20px);
  border-radius:var(--radius-lg);
  padding:40px 36px;
  box-shadow:0 30px 80px -20px rgba(0,0,0,0.35),
             0 0 0 1px rgba(255,255,255,0.1);
}

.form-group{margin-bottom:22px;}
.form-group label{
  display:block;margin-bottom:8px;
  font-size:13px;font-weight:600;color:var(--ink);
  letter-spacing:.02em;
}
.form-group input{
  width:100%;padding:14px 18px;
  border:1.5px solid var(--line-strong);border-radius:12px;
  font-family:var(--font-body);font-size:15px;color:var(--ink);
  background:var(--paper);
  transition:border-color .2s ease,box-shadow .2s ease,background .2s ease;
  outline:none;
}
.form-group input:focus{
  border-color:var(--teal);
  box-shadow:0 0 0 3px rgba(27,92,83,0.12);
  background:#fff;
}
.form-group input::placeholder{color:var(--ink-soft);opacity:.5;}

.btn-submit{
  width:100%;padding:15px;border:none;border-radius:12px;
  background:linear-gradient(135deg,var(--teal),var(--ink));
  color:#fff;font-family:var(--font-body);font-size:15px;font-weight:700;
  cursor:pointer;
  transition:transform .2s ease,box-shadow .2s ease;
  box-shadow:var(--shadow-sm);
  letter-spacing:.02em;
}
.btn-submit:hover{
  transform:translateY(-2px);
  box-shadow:var(--shadow-lg);
}
.btn-submit:active{transform:translateY(0);}

.error-msg{
  background:rgba(193,96,46,0.1);border:1px solid rgba(193,96,46,0.25);
  color:var(--clay);border-radius:10px;padding:12px 16px;
  font-size:13.5px;font-weight:500;margin-bottom:22px;
  display:flex;align-items:center;gap:8px;
  animation:shake .4s ease;
}
@keyframes shake{0%,100%{transform:none}25%{transform:translateX(-4px)}75%{transform:translateX(4px)}}
.error-msg::before{content:"⚠";font-size:16px;}

.back-link{
  display:block;text-align:center;margin-top:24px;
  font-size:13.5px;color:rgba(255,255,255,0.55);
  text-decoration:none;transition:color .2s ease;
}
.back-link:hover{color:#fff;}

/* responsive */
@media(max-width:480px){
  .login-card{padding:32px 24px;border-radius:20px;}
  .login-brand h1{font-size:22px;}
}
</style>
</head>
<body>
<div class="login-container">
  <div class="login-brand">
    <div class="login-brand-icon">
      <img src="../logo.png" alt="Logo SI Klippa">
    </div>
    <h1>Login Operator</h1>
    <p>SI Klippa · Desa Bandar Klippa</p>
  </div>

  <div class="login-card">
    <?php if ($error): ?>
      <div class="error-msg"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="" autocomplete="off">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
      <div class="form-group">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" placeholder="Masukkan username" required autofocus
               value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Masukkan password" required>
      </div>
      <button type="submit" class="btn-submit" id="btnLogin">Masuk ke Dashboard</button>
    </form>
  </div>

  <a href="../index.html" class="back-link">← Kembali ke halaman utama</a>
</div>
</body>
</html>

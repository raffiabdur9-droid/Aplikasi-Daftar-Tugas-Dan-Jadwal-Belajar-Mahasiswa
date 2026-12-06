<?php
require 'koneksi.php';
if (!empty($_SESSION['user_id'])) { header('Location: beranda.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $pass = $_POST['password'] ?? '';
    $conf = $_POST['confirm'] ?? '';

    if ($name === '' || $pass === '') {
        $error = 'Semua kolom wajib diisi.';
    } elseif (strlen($pass) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($pass !== $conf) {
        $error = 'Konfirmasi password tidak sama.';
    } else {
        $cek = $pdo->prepare('SELECT id FROM users WHERE name = ?');
        $cek->execute([$name]);
        if ($cek->fetch()) {
            $error = 'Nama / NIM sudah terdaftar.';
        } else {
            $ins = $pdo->prepare('INSERT INTO users (name, password) VALUES (?, ?)');
            $ins->execute([$name, password_hash($pass, PASSWORD_DEFAULT)]);
            header('Location: login.php'); exit;
        }
    }
}
$page_title = 'Register';
include 'includes/auth_top.php';
?>
<h2>Register</h2>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post" autocomplete="off">
  <div class="field">
    <label for="name">Name</label>
    <input type="text" class="form-control" id="name" name="name" placeholder="Nama atau NIM" required value="<?= e($_POST['name'] ?? '') ?>">
  </div>
  <div class="field">
    <label for="password">Password</label>
    <input type="password" class="form-control" id="password" name="password" required>
  </div>
  <div class="field">
    <label for="confirm">Confirm Password</label>
    <input type="password" class="form-control" id="confirm" name="confirm" required>
  </div>
  <div class="btn-center"><button type="submit" class="btn-lime border-0">Register</button></div>
  <div class="auth-foot plain">Sudah punya akun? <a href="login.php" style="font-weight:800">Login</a></div>
</form>
<?php include 'includes/auth_bottom.php'; ?>

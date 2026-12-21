<?php
require 'koneksi.php';
if (!empty($_SESSION['user_id'])) { header('Location: beranda.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $pass = $_POST['password'] ?? '';
    $st = $pdo->prepare('SELECT * FROM users WHERE name = ?');
    $st->execute([$name]);
    $u = $st->fetch();
    if ($u && password_verify($pass, $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $u['id'];
        header('Location: beranda.php'); exit;
    }
    $error = 'Nama atau password salah.';
}
$page_title = 'Login';
include 'includes/auth_top.php';
?>
<div class="brand-auth">
  <img src="assets/img/studia-icon.svg" alt="Studia" width="56" height="56">
  <div class="brand-name">Studia</div>
  <div class="brand-tag">Tugas &amp; Jadwal Kuliah</div>
</div>
<h2>Login</h2>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post" autocomplete="off">
  <div class="field">
    <label for="name">Name</label>
    <input type="text" class="form-control" id="name" name="name" required value="<?= e($_POST['name'] ?? '') ?>">
  </div>
  <div class="field">
    <label for="password">Password</label>
    <input type="password" class="form-control" id="password" name="password" required>
  </div>
  <div class="mb-3"><a href="lupa_password.php" class="auth-link">Forgot Password ?</a></div>
  <div class="btn-center"><button type="submit" class="btn-lime border-0">Login</button></div>
  <div class="auth-foot">Belum punya akun?<a href="register.php">Register Now</a></div>
</form>
<?php include 'includes/auth_bottom.php'; ?>

<?php
require 'koneksi.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $pass = $_POST['password'] ?? '';
    $conf = $_POST['confirm'] ?? '';

    $st = $pdo->prepare('SELECT id FROM users WHERE name = ?');
    $st->execute([$name]);
    $u = $st->fetch();

    if (!$u) {
        $error = 'Nama tidak ditemukan.';
    } elseif (strlen($pass) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($pass !== $conf) {
        $error = 'Konfirmasi password tidak sama.';
    } else {
        $up = $pdo->prepare('UPDATE users SET password = ? WHERE id = ?');
        $up->execute([password_hash($pass, PASSWORD_DEFAULT), $u['id']]);
        header('Location: login.php'); exit;
    }
}
$page_title = 'Forgot Password';
include 'includes/auth_top.php';
?>
<h2>Forgot Password</h2>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post" autocomplete="off">
  <div class="field">
    <label for="name">Name</label>
    <input type="text" class="form-control" id="name" name="name" required value="<?= e($_POST['name'] ?? '') ?>">
  </div>
  <div class="field">
    <label for="password">New Password</label>
    <input type="password" class="form-control" id="password" name="password" required>
  </div>
  <div class="field">
    <label for="confirm">Confirm Password</label>
    <input type="password" class="form-control" id="confirm" name="confirm" required>
  </div>
  <div class="btn-center"><button type="submit" class="btn-lime border-0">Finish</button></div>
  <div class="auth-foot plain"><a href="login.php" class="auth-link">Kembali ke Login</a></div>
</form>
<?php include 'includes/auth_bottom.php'; ?>

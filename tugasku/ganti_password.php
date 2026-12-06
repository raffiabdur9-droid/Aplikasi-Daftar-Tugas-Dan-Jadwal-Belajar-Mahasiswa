<?php
require 'koneksi.php';
require_login();
$u = current_user();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pass = $_POST['password'] ?? '';
    $conf = $_POST['confirm'] ?? '';
    if (strlen($pass) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($pass !== $conf) {
        $error = 'Konfirmasi password tidak sama.';
    } else {
        $pdo->prepare('UPDATE users SET password = ? WHERE id = ?')
            ->execute([password_hash($pass, PASSWORD_DEFAULT), $u['id']]);
        header('Location: pengaturan.php'); exit;
    }
}

$active = 'pengaturan'; $page_title = 'Ganti Password';
include 'includes/layout_top.php';
?>
<div class="page-head page-head-line">
  <h2 class="page-title">Ganti Password</h2>
  <a href="pengaturan.php" class="btn-line-light">Kembali</a>
</div>
<div class="center-wrap">
  <form method="post" class="profile-card" autocomplete="off">
    <?php if ($error): ?><div class="alert alert-danger" style="border-radius:14px;font-size:14px"><?= e($error) ?></div><?php endif; ?>
    <div class="field"><label for="nama">Nama</label><input type="text" class="form-control" id="nama" readonly value="<?= e($u['name']) ?>"></div>
    <div class="field"><label for="password">Password Baru</label><input type="password" class="form-control" id="password" name="password" required></div>
    <div class="field"><label for="confirm">Konfirmasi Password</label><input type="password" class="form-control" id="confirm" name="confirm" required></div>
    <div class="d-flex justify-content-end" style="margin-top:46px"><button type="submit" class="btn-lime border-0">Selesai</button></div>
  </form>
</div>
<?php include 'includes/layout_bottom.php'; ?>

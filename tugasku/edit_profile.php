<?php
require 'koneksi.php';
require_login();
$u = current_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo->prepare('UPDATE users SET nama_lengkap = ?, nim = ?, alamat = ? WHERE id = ?')
        ->execute([trim($_POST['nama_lengkap'] ?? ''), trim($_POST['nim'] ?? ''), trim($_POST['alamat'] ?? ''), $u['id']]);
    header('Location: pengaturan.php'); exit;
}

$active = 'pengaturan'; $page_title = 'Edit Profile';
include 'includes/layout_top.php';
?>
<div class="page-head">
  <h2 class="page-title">Edit Profile</h2>
  <a href="pengaturan.php" class="btn-line-light">Kembali</a>
</div>
<div class="center-wrap">
  <form method="post" class="profile-card">
    <div class="avatar"><?= e(avatar_letter($u)) ?></div>
    <div class="avatar-cap">Profile</div>
    <div class="field"><label for="nama_lengkap">Nama Lengkap</label><input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" value="<?= e($u['nama_lengkap']) ?>"></div>
    <div class="field"><label for="nim">NIM</label><input type="text" class="form-control" id="nim" name="nim" value="<?= e($u['nim']) ?>"></div>
    <div class="field"><label for="alamat">Alamat</label><input type="text" class="form-control" id="alamat" name="alamat" value="<?= e($u['alamat']) ?>"></div>
    <div class="d-flex justify-content-end mt-4"><button type="submit" class="btn-lime border-0">Selesai</button></div>
  </form>
</div>
<?php include 'includes/layout_bottom.php'; ?>

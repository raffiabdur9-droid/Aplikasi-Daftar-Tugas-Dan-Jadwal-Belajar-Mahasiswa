<?php
require 'koneksi.php';
require_login();
$u = current_user();
$active = 'pengaturan'; $page_title = 'Pengaturan';
include 'includes/layout_top.php';
?>
<h2 class="page-title">Pengaturan</h2>
<div class="settings-wrap">
  <div class="settings-btns">
    <a href="edit_profile.php" class="btn-lime">Edit Profile</a>
    <a href="ganti_password.php" class="btn-lime">Ganti Password</a>
    <a href="logout.php" class="btn-line-light">Logout</a>
  </div>
  <div class="center-wrap">
    <div class="profile-card">
      <div class="avatar"><?= e(avatar_letter($u)) ?></div>
      <div class="avatar-cap">Profile</div>
      <div class="field"><label>Nama Lengkap</label><input type="text" class="form-control" readonly value="<?= e($u['nama_lengkap']) ?>"></div>
      <div class="field"><label>NIM</label><input type="text" class="form-control" readonly value="<?= e($u['nim']) ?>"></div>
      <div class="field"><label>Alamat</label><input type="text" class="form-control" readonly value="<?= e($u['alamat']) ?>"></div>
    </div>
  </div>
</div>
<?php include 'includes/layout_bottom.php'; ?>

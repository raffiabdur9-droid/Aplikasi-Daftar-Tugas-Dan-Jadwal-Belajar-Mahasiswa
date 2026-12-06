<?php
require 'koneksi.php';
require_login();
$u = current_user();
$active = ''; $page_title = 'Profile Mahasiswa';
include 'includes/layout_top.php';
?>
<div class="page-head">
  <h2 class="page-title">Profile Mahasiswa</h2>
  <a href="beranda.php" class="btn-line-light">Kembali</a>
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
<?php include 'includes/layout_bottom.php'; ?>

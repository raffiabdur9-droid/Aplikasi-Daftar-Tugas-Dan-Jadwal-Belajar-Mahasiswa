<?php
require 'koneksi.php';
require_login();
$u = current_user();

$error = '';
$saved = isset($_GET['saved']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama   = trim($_POST['nama_lengkap'] ?? '');
    $nim    = trim($_POST['nim'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');

    if ($nama === '') {
        $error = 'Nama lengkap wajib diisi.';
    } else {
        // Simpan ke tabel profil_mahasiswa (terpisah dari tabel users / data login)
        $pdo->prepare('INSERT INTO profil_mahasiswa (user_id, nama_lengkap, nim, alamat) VALUES (?, ?, ?, ?)
                       ON DUPLICATE KEY UPDATE nama_lengkap = VALUES(nama_lengkap), nim = VALUES(nim), alamat = VALUES(alamat)')
            ->execute([$u['id'], $nama, $nim, $alamat]);
        header('Location: profile.php?saved=1'); exit;
    }
    // tampilkan kembali isian yang baru diketik jika gagal
    $u['nama_lengkap'] = $nama; $u['nim'] = $nim; $u['alamat'] = $alamat;
}

$active = ''; $page_title = 'Profile Mahasiswa';
include 'includes/layout_top.php';
?>
<div class="page-head page-head-line">
  <h2 class="page-title">Profile Mahasiswa</h2>
  <a href="beranda.php" class="btn-line-light">Kembali</a>
</div>
<div class="center-wrap">
  <form method="post" class="profile-card" autocomplete="off">
    <div class="avatar"><?= e(avatar_letter($u)) ?></div>
    <div class="avatar-cap">Profile</div>
    <?php if ($saved): ?><div class="alert alert-success py-2">Profile berhasil disimpan.</div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger py-2"><?= e($error) ?></div><?php endif; ?>
    <div class="field"><label for="nama_lengkap">Nama Lengkap</label><input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required value="<?= e($u['nama_lengkap']) ?>"></div>
    <div class="field"><label for="nim">NIM</label><input type="text" class="form-control" id="nim" name="nim" value="<?= e($u['nim']) ?>"></div>
    <div class="field"><label for="alamat">Alamat</label><input type="text" class="form-control" id="alamat" name="alamat" value="<?= e($u['alamat']) ?>"></div>
    <div class="d-flex justify-content-end mt-4"><button type="submit" class="btn-lime border-0">Simpan</button></div>
  </form>
</div>
<?php include 'includes/layout_bottom.php'; ?>

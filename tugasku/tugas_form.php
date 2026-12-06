<?php
require 'koneksi.php';
require_login();
$uid = $_SESSION['user_id'];
$id  = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

$data = ['nama_tugas' => '', 'mata_kuliah' => '', 'deadline' => '', 'status' => 'Belum Selesai'];
if ($id) {
    $st = $pdo->prepare('SELECT * FROM tugas WHERE id = ? AND user_id = ?');
    $st->execute([$id, $uid]);
    $data = $st->fetch();
    if (!$data) { header('Location: tugas.php'); exit; }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'hapus') {
        if ($id) {
            $pdo->prepare('DELETE FROM tugas WHERE id = ? AND user_id = ?')->execute([$id, $uid]);
        }
        header('Location: tugas.php'); exit;
    }

    $nama   = trim($_POST['nama_tugas'] ?? '');
    $mk     = trim($_POST['mata_kuliah'] ?? '');
    $dl     = $_POST['deadline'] ?? '';
    $status = ($_POST['status'] ?? '') === 'Selesai' ? 'Selesai' : 'Belum Selesai';

    if ($nama !== '' && $mk !== '' && $dl !== '') {
        $baru = !$id;
        if ($id) {
            $pdo->prepare('UPDATE tugas SET nama_tugas=?, mata_kuliah=?, deadline=?, status=? WHERE id=? AND user_id=?')
                ->execute([$nama, $mk, $dl, $status, $id, $uid]);
        } else {
            $pdo->prepare('INSERT INTO tugas (user_id, nama_tugas, mata_kuliah, deadline, status) VALUES (?,?,?,?,?)')
                ->execute([$uid, $nama, $mk, $dl, $status]);
            $id = (int)$pdo->lastInsertId();
        }
        if ($aksi === 'selesai' || $baru) { header('Location: tugas.php'); exit; }   // tugas baru: setelah Simpan kembali ke daftar
        header('Location: tugas_form.php?id=' . $id); exit;   // tombol Simpan: tetap di halaman
    }
    $data = ['nama_tugas' => $nama, 'mata_kuliah' => $mk, 'deadline' => $dl, 'status' => $status];
}

$active = 'tugas'; $page_title = $id ? 'Edit Tugas' : 'Tambah Tugas';
include 'includes/layout_top.php';
?>
<div class="page-head">
  <h2 class="page-title"><?= $id ? 'Edit Tugas' : '+ Tambah Tugas' ?></h2>
  <a href="tugas.php" class="btn-line-light">Kembali</a>
</div>
<form method="post" class="panel form-panel">
  <input type="hidden" name="id" value="<?= $id ?>">
  <div class="row g-4">
    <div class="col-md-6">
      <label for="nama_tugas">Deskripsi :</label>
      <input type="text" class="form-control" id="nama_tugas" name="nama_tugas" required value="<?= e($data['nama_tugas']) ?>">
    </div>
    <div class="col-md-6">
      <label for="mata_kuliah">Mata Kuliah :</label>
      <input type="text" class="form-control" id="mata_kuliah" name="mata_kuliah" required value="<?= e($data['mata_kuliah']) ?>">
    </div>
    <div class="col-md-6">
      <label for="deadline">Deadline :</label>
      <input type="date" class="form-control" id="deadline" name="deadline" required value="<?= e($data['deadline']) ?>">
    </div>
    <div class="col-md-6">
      <label for="status">Status :</label>
      <select class="form-select" id="status" name="status">
        <option value="Belum Selesai" <?= $data['status'] === 'Belum Selesai' ? 'selected' : '' ?>>Belum Selesai</option>
        <option value="Selesai" <?= $data['status'] === 'Selesai' ? 'selected' : '' ?>>Selesai</option>
      </select>
    </div>
  </div>
  <div class="form-actions">
    <button type="submit" name="aksi" value="hapus" class="btn-line" formnovalidate>Hapus</button>
    <div class="right">
      <button type="submit" name="aksi" value="simpan" class="<?= $id ? 'btn-line' : 'btn-lime border-0' ?>">Simpan</button>
      <?php if ($id): ?>
      <button type="submit" name="aksi" value="selesai" class="btn-lime border-0">Selesai</button>
      <?php endif; ?>
    </div>
  </div>
</form>
<?php include 'includes/layout_bottom.php'; ?>

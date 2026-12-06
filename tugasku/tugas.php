<?php
require 'koneksi.php';
require_login();
$uid = $_SESSION['user_id'];
$q = trim($_GET['q'] ?? '');

if ($q !== '') {
    $st = $pdo->prepare('SELECT * FROM tugas WHERE user_id = ? AND (nama_tugas LIKE ? OR mata_kuliah LIKE ?) ORDER BY deadline ASC, id ASC');
    $like = '%' . $q . '%';
    $st->execute([$uid, $like, $like]);
} else {
    $st = $pdo->prepare('SELECT * FROM tugas WHERE user_id = ? ORDER BY deadline ASC, id ASC');
    $st->execute([$uid]);
}
$rows = $st->fetchAll();

$active = 'tugas'; $page_title = 'Daftar Tugas';
include 'includes/layout_top.php';
?>
<h2 class="page-title mb-4">Daftar Tugas</h2>
<div class="panel">
  <div class="tbl-wrap">
  <table class="tbl">
    <thead><tr><th style="width:24%">Nama Tugas</th><th style="width:38%">Mata Kuliah</th><th style="width:20%">Deadline</th><th>Status</th></tr></thead>
    <tbody>
    <?php if (!$rows): ?>
      <tr><td colspan="4" class="tbl-empty">Belum ada tugas.</td></tr>
    <?php endif; ?>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><a href="tugas_form.php?id=<?= $r['id'] ?>"><?= e($r['nama_tugas']) ?></a></td>
        <td><?= e($r['mata_kuliah']) ?></td>
        <td><?= tgl_pendek($r['deadline']) ?></td>
        <td><span class="badge-s <?= $r['status'] === 'Selesai' ? '' : 'belum' ?>"><?= e($r['status']) ?></span></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
  <div class="btn-center mt-3"><a href="tugas_form.php" class="btn-lime">+ Tambah Tugas</a></div>
</div>
<?php include 'includes/layout_bottom.php'; ?>

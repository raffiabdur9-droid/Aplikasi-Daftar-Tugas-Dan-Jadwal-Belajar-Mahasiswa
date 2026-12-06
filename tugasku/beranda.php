<?php
require 'koneksi.php';
require_login();
$uid = (int)$_SESSION['user_id'];

$total   = (int)$pdo->query("SELECT COUNT(*) FROM tugas WHERE user_id = $uid")->fetchColumn();
$selesai = (int)$pdo->query("SELECT COUNT(*) FROM tugas WHERE user_id = $uid AND status = 'Selesai'")->fetchColumn();
$belum   = $total - $selesai;

$hari_ini = nama_hari(date('Y-m-d'));
$st = $pdo->prepare('SELECT COUNT(*) FROM jadwal WHERE user_id = ? AND hari = ?');
$st->execute([$uid, $hari_ini]);
$jadwal_hari_ini = (int)$st->fetchColumn();

$mendatang = $pdo->query("SELECT * FROM tugas WHERE user_id = $uid AND status = 'Belum Selesai' ORDER BY deadline ASC LIMIT 5")->fetchAll();
$done      = $pdo->query("SELECT * FROM tugas WHERE user_id = $uid AND status = 'Selesai' ORDER BY deadline ASC LIMIT 5")->fetchAll();

$active = 'beranda'; $page_title = 'Beranda';
include 'includes/layout_top.php';
?>
<div class="row g-4 mb-4">
  <div class="col-md-4">
    <div class="stat-label">Total Tugas</div>
    <div class="stat-card"><div class="stat-num"><?= sprintf('%02d', $total) ?></div><div class="stat-sub"><?= $belum ?> belum selesai</div></div>
  </div>
  <div class="col-md-4">
    <div class="stat-label">Tugas Selesai</div>
    <div class="stat-card"><div class="stat-num"><?= sprintf('%02d', $selesai) ?></div><div class="stat-sub">dari <?= $total ?> tugas</div></div>
  </div>
  <div class="col-md-4">
    <div class="stat-label">Jadwal Hari Ini</div>
    <div class="stat-card"><div class="stat-num"><?= sprintf('%02d', $jadwal_hari_ini) ?></div><div class="stat-sub">mata kuliah (<?= e($hari_ini) ?>)</div></div>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-6">
    <div class="panel list-card">
      <div class="list-head"><h3>Tugas Mendatang</h3><a href="tugas.php">Lihat Semua</a></div>
      <?php foreach ($mendatang as $t): ?>
        <div class="list-item"><span class="dot"></span>
          <div><div class="t"><?= e($t['nama_tugas']) ?></div><div class="s">Deadline : <?= tgl_pendek($t['deadline']) ?></div></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="panel list-card">
      <div class="list-head"><h3>Tugas Selesai</h3><a href="tugas.php">Lihat Semua</a></div>
      <?php foreach ($done as $t): ?>
        <div class="list-item"><span class="dot"></span>
          <div><div class="t"><?= e($t['nama_tugas']) ?></div><div class="s">Deadline : <?= tgl_pendek($t['deadline']) ?></div></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php include 'includes/layout_bottom.php'; ?>

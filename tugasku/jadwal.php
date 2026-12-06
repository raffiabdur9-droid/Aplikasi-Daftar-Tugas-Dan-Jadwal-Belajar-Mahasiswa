<?php
require 'koneksi.php';
require_login();
$uid = $_SESSION['user_id'];

$hari_list = ['Senin','Selasa','Rabu','Kamis','Jumat'];
$hari = $_GET['hari'] ?? 'Senin';
if (!in_array($hari, $hari_list, true)) $hari = 'Senin';

$st = $pdo->prepare('SELECT * FROM jadwal WHERE user_id = ? AND hari = ? ORDER BY jam_mulai ASC');
$st->execute([$uid, $hari]);
$rows = $st->fetchAll();

$active = 'jadwal'; $page_title = 'Jadwal Kuliah';
include 'includes/layout_top.php';
?>
<h2 class="page-title">Jadwal Kuliah</h2>
<div class="day-tabs">
  <?php foreach ($hari_list as $h): ?>
    <a href="jadwal.php?hari=<?= $h ?>" class="day-tab <?= $h === $hari ? 'active' : '' ?>"><?= $h ?></a>
  <?php endforeach; ?>
</div>

<?php foreach ($rows as $r): ?>
  <a href="jadwal_form.php?id=<?= $r['id'] ?>" class="sch-row">
    <span class="time"><?= substr($r['jam_mulai'], 0, 5) ?> - <?= substr($r['jam_selesai'], 0, 5) ?></span>
    <span class="mk"><?= e($r['mata_kuliah']) ?></span>
    <span class="room"><?= e($r['ruangan']) ?></span>
  </a>
<?php endforeach; ?>

<a href="jadwal_form.php?hari=<?= e($hari) ?>" class="sch-add">+ Tambahkan Jadwal</a>
<?php include 'includes/layout_bottom.php'; ?>

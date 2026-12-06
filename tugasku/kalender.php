<?php
require 'koneksi.php';
require_login();
$uid = $_SESSION['user_id'];

// tanggal terpilih (default hari ini) & bulan yang ditampilkan
$tgl = $_GET['tgl'] ?? date('Y-m-d');
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl) || !strtotime($tgl)) $tgl = date('Y-m-d');
$bln = $_GET['bln'] ?? date('Y-m', strtotime($tgl));
if (!preg_match('/^\d{4}-\d{2}$/', $bln) || !strtotime($bln . '-01')) $bln = date('Y-m', strtotime($tgl));

$first   = strtotime($bln . '-01');
$startW  = (int)date('w', $first);                 // 0 = Minggu
$gridStart = strtotime("-$startW days", $first);   // tanggal sel pertama
$gridEnd   = strtotime('+41 days', $gridStart);    // 6 baris x 7 hari

$prev = date('Y-m', strtotime('-1 month', $first));
$next = date('Y-m', strtotime('+1 month', $first));

// hari yang punya jadwal kuliah
$st = $pdo->prepare('SELECT DISTINCT hari FROM jadwal WHERE user_id = ?');
$st->execute([$uid]);
$hari_ada = $st->fetchAll(PDO::FETCH_COLUMN);

// deadline tugas dalam rentang grid
$st = $pdo->prepare('SELECT DISTINCT deadline FROM tugas WHERE user_id = ? AND deadline BETWEEN ? AND ?');
$st->execute([$uid, date('Y-m-d', $gridStart), date('Y-m-d', $gridEnd)]);
$dl_ada = array_flip($st->fetchAll(PDO::FETCH_COLUMN));

// detail kegiatan tanggal terpilih
$hari_sel = nama_hari($tgl);
$st = $pdo->prepare('SELECT * FROM jadwal WHERE user_id = ? AND hari = ? ORDER BY jam_mulai');
$st->execute([$uid, $hari_sel]);
$kuliah = $st->fetchAll();
$st = $pdo->prepare('SELECT * FROM tugas WHERE user_id = ? AND deadline = ? ORDER BY id');
$st->execute([$uid, $tgl]);
$tugas_sel = $st->fetchAll();

$active = 'kalender'; $page_title = 'Kalender';
include 'includes/layout_top.php';
?>
<h2 class="page-title mb-3">Kalender</h2>
<div class="row g-3">
  <div class="col-lg-6">
    <div class="panel cal-card">
      <div class="cal-head">
        <a class="cal-nav" href="kalender.php?tgl=<?= $tgl ?>&bln=<?= $prev ?>">&#8249;</a>
        <div class="ttl"><?= bulan_panjang(date('n', $first)) . ' ' . date('Y', $first) ?></div>
        <a class="cal-nav" href="kalender.php?tgl=<?= $tgl ?>&bln=<?= $next ?>">&#8250;</a>
      </div>
      <div class="cal-grid">
        <?php foreach (['M','S','S','R','K','J','S'] as $d): ?><div class="cal-dow"><?= $d ?></div><?php endforeach; ?>
        <?php for ($i = 0; $i < 42; $i++):
            $ts   = strtotime("+$i days", $gridStart);
            $date = date('Y-m-d', $ts);
            $other = date('Y-m', $ts) !== $bln;
            $hari  = nama_hari($date);
            $ada   = in_array($hari, $hari_ada, true) || isset($dl_ada[$date]);
            $cls   = 'cal-cell' . ($other ? ' other' : '') . ($date === $tgl ? ' sel' : '');
        ?>
          <a class="<?= $cls ?>" href="kalender.php?tgl=<?= $date ?>&bln=<?= date('Y-m', $ts) ?>">
            <?= date('j', $ts) ?><?php if ($ada): ?><span class="ev"></span><?php endif; ?>
          </a>
        <?php endfor; ?>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="panel detail-card">
      <h3>Detail Kegiatan</h3>
      <div class="d"><?= tgl_panjang($tgl) ?></div>
      <?php if (!$kuliah && !$tugas_sel): ?>
        <div class="detail-empty">Tidak ada kegiatan di tanggal ini.</div>
      <?php endif; ?>
      <?php foreach ($kuliah as $k): ?>
        <div class="detail-item"><b><?= e($k['mata_kuliah']) ?></b>
          <span><?= substr($k['jam_mulai'],0,5) ?> - <?= substr($k['jam_selesai'],0,5) ?> &middot; <?= e($k['ruangan']) ?></span></div>
      <?php endforeach; ?>
      <?php foreach ($tugas_sel as $t): ?>
        <div class="detail-item"><b><?= e($t['nama_tugas']) ?></b>
          <span>Deadline &middot; <?= e($t['mata_kuliah']) ?> &middot; <?= e($t['status']) ?></span></div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php include 'includes/layout_bottom.php'; ?>

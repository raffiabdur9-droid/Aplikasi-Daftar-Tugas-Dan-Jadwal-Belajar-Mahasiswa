<?php
require 'koneksi.php';
require_login();
$uid = $_SESSION['user_id'];
$id  = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$hari_list = ['Senin','Selasa','Rabu','Kamis','Jumat'];

$data = ['hari' => 'Senin', 'mata_kuliah' => '', 'jam_mulai' => '', 'jam_selesai' => '', 'ruangan' => ''];
if (isset($_GET['hari']) && in_array($_GET['hari'], $hari_list, true)) $data['hari'] = $_GET['hari'];
if ($id) {
    $st = $pdo->prepare('SELECT * FROM jadwal WHERE id = ? AND user_id = ?');
    $st->execute([$id, $uid]);
    $data = $st->fetch();
    if (!$data) { header('Location: jadwal.php'); exit; }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    $hari = in_array($_POST['hari'] ?? '', $hari_list, true) ? $_POST['hari'] : 'Senin';

    if ($aksi === 'hapus') {
        if ($id) $pdo->prepare('DELETE FROM jadwal WHERE id = ? AND user_id = ?')->execute([$id, $uid]);
        header('Location: jadwal.php?hari=' . urlencode($hari)); exit;
    }

    $mk  = trim($_POST['mata_kuliah'] ?? '');
    $jm  = $_POST['jam_mulai'] ?? '';
    $js  = $_POST['jam_selesai'] ?? '';
    $rg  = trim($_POST['ruangan'] ?? '');

    if ($mk !== '' && $jm !== '' && $js !== '' && $rg !== '') {
        if ($id) {
            $pdo->prepare('UPDATE jadwal SET hari=?, mata_kuliah=?, jam_mulai=?, jam_selesai=?, ruangan=? WHERE id=? AND user_id=?')
                ->execute([$hari, $mk, $jm, $js, $rg, $id, $uid]);
        } else {
            $pdo->prepare('INSERT INTO jadwal (user_id, hari, mata_kuliah, jam_mulai, jam_selesai, ruangan) VALUES (?,?,?,?,?,?)')
                ->execute([$uid, $hari, $mk, $jm, $js, $rg]);
        }
        header('Location: jadwal.php?hari=' . urlencode($hari)); exit;
    }
    $data = ['hari' => $hari, 'mata_kuliah' => $mk, 'jam_mulai' => $jm, 'jam_selesai' => $js, 'ruangan' => $rg];
}

$active = 'jadwal'; $page_title = $id ? 'Edit Jadwal' : 'Tambah Jadwal';
include 'includes/layout_top.php';
?>
<div class="page-head">
  <h2 class="page-title"><?= $id ? 'Edit Jadwal' : 'Tambah Jadwal' ?></h2>
  <a href="jadwal.php?hari=<?= e($data['hari']) ?>" class="btn-line-light">Kembali</a>
</div>
<form method="post" class="panel form-panel">
  <input type="hidden" name="id" value="<?= $id ?>">
  <div class="row g-4">
    <div class="col-md-6">
      <label for="hari">Hari</label>
      <select class="form-select" id="hari" name="hari">
        <?php foreach ($hari_list as $h): ?>
          <option value="<?= $h ?>" <?= $data['hari'] === $h ? 'selected' : '' ?>><?= $h ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-6">
      <label for="mata_kuliah">Mata Kuliah</label>
      <input type="text" class="form-control" id="mata_kuliah" name="mata_kuliah" required value="<?= e($data['mata_kuliah']) ?>">
    </div>
    <div class="col-md-6">
      <label for="jam_mulai">Jam Mulai</label>
      <input type="time" class="form-control" id="jam_mulai" name="jam_mulai" required value="<?= e(substr($data['jam_mulai'], 0, 5)) ?>">
    </div>
    <div class="col-md-6">
      <label for="jam_selesai">Jam Selesai</label>
      <input type="time" class="form-control" id="jam_selesai" name="jam_selesai" required value="<?= e(substr($data['jam_selesai'], 0, 5)) ?>">
    </div>
    <div class="col-md-6">
      <label for="ruangan">Ruangan</label>
      <input type="text" class="form-control" id="ruangan" name="ruangan" placeholder="GU706 / Online" required value="<?= e($data['ruangan']) ?>">
    </div>
  </div>
  <div class="form-actions" style="margin-top:56px">
    <button type="submit" name="aksi" value="hapus" class="btn-line" formnovalidate>Hapus</button>
    <button type="submit" name="aksi" value="selesai" class="btn-lime border-0">Selesai</button>
  </div>
</form>
<?php include 'includes/layout_bottom.php'; ?>

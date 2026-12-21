<?php
// variabel: $active (beranda|tugas|jadwal|kalender|pengaturan|''), $page_title
$active = $active ?? '';
$page_title = $page_title ?? 'Studia';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title) ?> | Studia</title>
<link rel="icon" type="image/svg+xml" href="assets/img/studia-icon.svg">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="app">
<header class="topbar">
  <h1 class="greet">Halo, Mahasiswa</h1>
  <div class="top-actions">
    <form action="tugas.php" method="get" class="search">
      <input type="text" name="q" placeholder="Cari tugas" value="<?= e($_GET['q'] ?? '') ?>">
      <button type="submit" aria-label="Cari">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><line x1="16.5" y1="16.5" x2="21" y2="21"/></svg>
      </button>
    </form>
    <a href="profile.php" class="icon-btn" aria-label="Profile">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/></svg>
    </a>
  </div>
</header>
<div class="shell">
<aside class="sidebar">
  <a href="beranda.php" class="brand">
    <img src="assets/img/studia-icon.svg" alt="Studia" width="40" height="40">
    <span class="brand-text"><span class="brand-name">Studia</span><span class="brand-tag">Tugas &amp; Jadwal Kuliah</span></span>
  </a>
  <nav>
    <?php
    $menu = ['beranda'=>['Beranda','beranda.php'], 'tugas'=>['Tugas','tugas.php'], 'jadwal'=>['Jadwal','jadwal.php'],
             'kalender'=>['Kalender','kalender.php'], 'pengaturan'=>['Pengaturan','pengaturan.php']];
    foreach ($menu as $key => [$label, $url]): ?>
      <a href="<?= $url ?>" class="nav-pill <?= $active === $key ? 'active' : '' ?>"><?= $label ?></a>
    <?php endforeach; ?>
  </nav>
</aside>
<main class="content">

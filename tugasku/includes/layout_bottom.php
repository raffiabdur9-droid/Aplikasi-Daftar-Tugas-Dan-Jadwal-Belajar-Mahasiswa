</main>
<aside class="sidebar">
  <nav>
    <?php
    $menu = ['beranda'=>['Beranda','beranda.php'], 'tugas'=>['Tugas','tugas.php'], 'jadwal'=>['Jadwal','jadwal.php'],
             'kalender'=>['Kalender','kalender.php'], 'pengaturan'=>['Pengaturan','pengaturan.php']];
    foreach ($menu as $key => [$label, $url]): ?>
      <a href="<?= $url ?>" class="nav-pill <?= $active === $key ? 'active' : '' ?>"><?= $label ?></a>
    <?php endforeach; ?>
  </nav>
</aside>
</div>
<script>
document.getElementById('menuToggle').addEventListener('click', function () {
  document.body.classList.toggle('nav-toggled');
});
</script>
</body>
</html>

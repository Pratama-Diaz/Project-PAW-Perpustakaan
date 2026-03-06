<!-- Ini adalah navbar yang berada di setiap halaman website, digunakan untuk di include nantinya -->
  <div class="navbar">
    <div class="logo">📚 PerpustakaanKu</div>
    <div>
  <?php if (isset($_SESSION['role'])): ?>
    <?php if ($_SESSION['role'] === 'pemustaka'): ?>
        <?php $img = dataPemustaka($_SESSION['id_pemustaka']); ?>
        <?php $img['gambar_pemustaka'] = $img['gambar_pemustaka'] === '' ? null : $img['gambar_pemustaka'] ?>
        <a href="<?= BASE_URL . '/index.php' ?>">Home</a>
        <a href="<?= BASE_URL . '/pemustaka/daftarBuku.php' ?>">Daftar Buku</a>
        <a href="<?= BASE_URL . '/pemustaka/daftarKoleksi.php' ?>">Daftar Koleksi</a>
        <?php if ($img['gambar_pemustaka'] !== null): ?>
          <a href="<?= BASE_URL . '/components/profile.php' ?>"><img class="profile" src="<?= BASE_URL . '/assets/img/' . $img['gambar_pemustaka']?>" alt="Profile"></a>
        <?php else: ?>
          <a href="<?= BASE_URL . '/components/profile.php' ?>"><img class="profile" src="<?= BASE_URL . '/assets/img/profil.jpg'?>" alt="Profile"></a>
        <?php endif; ?>

    <?php else: ?>
      <?php $img = dataAdmin($_SESSION['id_admin']); ?>
      <?php $img['gambar_admin'] = $img['gambar_admin'] === '' ? null : $img['gambar_admin'] ?>
      <a href="<?= BASE_URL . '/index.php' ?>">Home</a>
      <a href="<?= BASE_URL . '/admin/adminPower.php' ?>">Dashboard</a>
      <?php if ($img['gambar_admin'] !== null): ?>
          <a href="<?= BASE_URL . '/components/profile.php' ?>"><img class="profile" src="<?= BASE_URL . '/assets/img/' . $img['gambar_admin']?>"></a>
        <?php else: ?>
          <a href="<?= BASE_URL . '/components/profile.php' ?>"><img class="profile" src="<?= BASE_URL . '/assets/img/profil.jpg'?>"></a>
        <?php endif; ?>
    <?php endif; ?>

  <?php else: ?>
    <a href="<?= BASE_URL . '/index.php' ?>">Home</a>
    <a href="<?= BASE_URL . '/login/login.php' ?>">Login</a>
  <?php endif; ?>
    </div>
  </div>
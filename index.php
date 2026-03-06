<!-- Halaman utama dalam keseluruhan website -->
<?php
require_once ('base.php');
require_once(BASE_PATH . '/function.php');
if (session_status() === PHP_SESSION_NONE){
  session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Perpustakaan Online</title>
    <link rel="stylesheet" href="<?= BASE_URL . '/assets/css/footer.css' ?>">
    <link rel="stylesheet" href="<?= BASE_URL . '/assets/css/navbar.css' ?>">
    <link rel="stylesheet" href="<?= BASE_URL . '/assets/css/umum.css' ?>">
    <link rel="stylesheet" href="<?= BASE_URL . '/assets/css/landingPage.css' ?>">
  
</head>
<body>

 <?php include_once (BASE_PATH . '/components/navbar.php') ?>

  <div class="hero">
    <div>
      <h1>Selamat Datang di Perpustakaan Online</h1>
      <p>Akses ribuan buku digital, jurnal, dan referensi akademik kapan saja dan di mana saja.</p>
      
      <a href ='<?= BASE_URL . '/pemustaka/daftarBuku.php' ?>' class="cta-button" >Mulai Jelajahi</a>
    </div>
  </div>

  <div class="features" id="fitur">
    <div class="feature-box">
      <h3>📘 Koleksi Lengkap</h3>
      <p>Ribuan buku digital dari berbagai kategori tersedia untuk Anda.</p>
    </div>
    <div class="feature-box">
      <h3>⚡ Akses Cepat</h3>
      <p>Temukan buku favorit Anda dengan sistem pencarian yang cepat dan akurat.</p>
    </div>
    <div class="feature-box">
      <h3>🔐 Login Aman</h3>
      <p>Data Anda aman dengan sistem enkripsi modern.</p>
    </div>
  </div>

 <?php include_once (BASE_PATH . '/components/footer.php') ?>
</body>
</html>
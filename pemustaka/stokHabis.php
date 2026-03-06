<!-- Halaman untuk ketika stok habis dan pemustaka masih berusaha meminjam nya -->
<?php
if (session_status() === PHP_SESSION_NONE){
  session_start();
}
require_once ('../base.php');
if (!isset($_SESSION['role'])){
    header('Location: ' . BASE_URL . '/login/login.php');
    exit;
}
if ($_SESSION['role'] === 'administrator'){
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok Habis</title>
    <link rel="stylesheet" href="<?= BASE_URL . '/assets/css/stok.css' ?>">
</head>
<body>
    <div class="container">
        <?php
        echo "<h1>STOK HABIS</h1>";
        ?>

       <a href ='daftarBuku.php' class="back-button" >Kembali ke halaman selanjutnya</a>

        </div>
</body>
</html>
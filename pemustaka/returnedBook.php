<!-- Halaman untuk pengembalian buku ketika user klik button return -->
<?php
if (session_status() === PHP_SESSION_NONE){
  session_start();
}
require_once('../base.php');
require_once(BASE_PATH . '/function.php');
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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kembalikan Buku</title>
    <link rel="stylesheet" href="<?= BASE_URL . '/assets/css/delete.css' ?>">
</head>
<body>
    <div class="card">
        <h2>Konfirmasi Pengembalian</h2>
        <p>Apakah Anda yakin ingin menngembalikan buku ini?</p>
        <form method="POST">
            <div class="btn-group">
                <button class="btn-pinjam btn-delete" type="submit" name="yes">Yes</button>
                <button class="btn-pinjam" type="submit" name="no">No</button>
            </div>
        </form>
    </div>
</body>
</html>



<?php

if (isset($_POST['yes'])){
    returnedBook($_GET);
    header('Location: daftarKoleksi.php' );
    exit;
} elseif (isset($_POST['no'])) {
    header('Location: daftarKoleksi.php' );
    exit;
}

?>
<?php 
// Halaman delete buku
if (session_status() === PHP_SESSION_NONE){
  session_start();
}
// Untuk pembatasan akses
require_once('../base.php');
require_once(BASE_PATH . '/function.php');
if (!isset($_SESSION['role'])){
    header('Location: ' . BASE_URL . '/login/login.php');
    exit;
}
if ($_SESSION['role'] === 'pemustaka'){
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Hapus</title>
    <link rel="stylesheet" href="<?= BASE_URL . '/assets/css/delete.css' ?>">
    <link rel="stylesheet" href="<?= BASE_URL . '/assets/css/umum.css' ?>">
</head>
<body>
    <div class="card">
        <h2>Konfirmasi Penghapusan</h2>
        <p>Apakah Anda yakin ingin menghapus buku ini?</p>
        <form method="POST">
            <div class="btn-group">
                <button class="btn-pinjam btn-delete" type="submit" name="yes">Yes</button>
                <button class="btn-pinjam" type="submit" name="no">No</button>
            </div>
        </form>
    </div>

</body>
</html>


<?php if (isset($_POST['yes'])){

    if (isset($_GET['id_buku'])){
        $id_buku = (int) $_GET['id_buku'];
        deleteBook($id_buku);
        header('location:' . BASE_URL . '/admin/adminPower.php' );
    }
    
} elseif (isset($_POST['no'])){
    header('location:' . BASE_URL . '/admin/adminPower.php' );
}?>
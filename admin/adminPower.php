<?php
// Halaman dashboard admin
if (session_status() === PHP_SESSION_NONE){
  session_start();
}
// Untuk pembatasan akses
require_once ('../base.php');
require_once (BASE_PATH . '/function.php');
if (!isset($_SESSION['role'])){
    header('Location: ' . BASE_URL . '/login/login.php');
    exit;
}
if ($_SESSION['role'] === 'pemustaka'){
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}
// Ambil semua buku tanpa terkecuali
$books = getAllBooksAdmin();
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="<?= BASE_URL . '/assets/css/footer2.css' ?>">
    <link rel="stylesheet" href="<?= BASE_URL . '/assets/css/dash.css' ?>">
    <link rel="stylesheet" href="<?= BASE_URL . '/assets/css/sidebar.css' ?>">
    <link rel="stylesheet" href="<?= BASE_URL . '/assets/css/umum.css' ?>">
</head>
<body>

<?php
// Include file sidebar
include_once (BASE_PATH . '/components/sidebar.php');
?>

<div class="content">

    <a href="add.php" class="tambahBuku">Tambah Buku</a>

            <!-- Loop semua buku  yang tersedia -->
            <div class="card-container">
                <?php foreach($books as $book): ?>
                <div class="card">
                    <h3><?= htmlspecialchars($book['judul']) ?></h3>
                    <img src="<?= BASE_URL . '/assets/img/' . htmlspecialchars($book['gambar']) ?>" alt="">
                    <p><?= htmlspecialchars($book['penulis']) ?></p>
                    <p><?= htmlspecialchars($book['penerbit']) ?></p>
                    <p><?= htmlspecialchars($book['tanggal_terbit']) ?></p>
                    <p><?= htmlspecialchars($book['halaman']) ?> Halaman</p>
                    <p>Stok <?= htmlspecialchars($book['stok']) ?></p>
                    <p><?= htmlspecialchars($book['kategori']) ?></p>
                    <p><?= htmlspecialchars($book['status_buku']) ?></p>
                    <a href="edit.php?id_buku=<?= htmlspecialchars($book['id_buku']) ?>" class="btn-edit">Edit</a>
                    <a href="delete.php?id_buku=<?= htmlspecialchars($book['id_buku']) ?>" class="btn-delete">Delete</a>
                </div>
                <?php endforeach; ?>
    </div>
    </div>

<?php
// Include file footer
include_once (BASE_PATH . '/components/footerAdmin.php');
?>
</body>
</html>



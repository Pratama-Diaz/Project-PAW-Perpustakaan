<!-- Halaman untuk menunjukan s=keseluruhan buku yang tersedia untuk pemustaka -->
<?php
if (session_status() === PHP_SESSION_NONE){
  session_start();
}
require_once ('../base.php');
require_once (BASE_PATH . '/conn.php');
require_once (BASE_PATH . '/function.php');
if (!isset($_SESSION['role'])){
    header('Location: ' . BASE_URL . '/login/login.php');
    exit;
}
if ($_SESSION['role'] === 'administrator'){
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

// Ambil semua buku yang tersedia berdasarkan kategori juga
$id_pemustaka = $_SESSION['id_pemustaka'];
if (isset($_POST['submit'])){
    $books = getAllBooksWithCategory($_POST['kategori']);
    $kategori = $_POST['kategori'];
} else {
    $books = getAllBooks();
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Buku</title>
    <link rel="stylesheet" href="<?= BASE_URL . '/assets/css/daftar.css' ?>">
    <link rel="stylesheet" href="<?= BASE_URL . '/assets/css/footer.css' ?>">
    <link rel="stylesheet" href="<?= BASE_URL . '/assets/css/navbar.css' ?>">
    <link rel="stylesheet" href="<?= BASE_URL . '/assets/css/umum.css' ?>">
</head>
<body>
<!-- Include file navbar -->
<?php include_once (BASE_PATH . '/components/navbar.php') ?>

<main class="site-main">
    <div class="container">
        <div class="page-header">
            <h1>Daftar Buku</h1>
        </div>
        <form method="POST">
            <div class="filter-box">
                <select name="kategori">
                    <option value="Semua" <?php if(isset($kategori) && $kategori == "Semua" ) echo "selected"; ?>>Semua</option>
                    <option value="Fiksi" <?php if(isset($kategori) && $kategori == "Fiksi" ) echo "selected"; ?>>Fiksi</option>
                    <option value="Non-Fiksi" <?php if(isset($kategori) && $kategori == "Non-Fiksi" ) echo "selected"; ?>>Non-Fiksi</option>
                    <option value="Pendidikan" <?php if(isset($kategori) && $kategori == "Pendidikan" ) echo "selected"; ?>>Pendidikan</option>
                    <option value="Jurnal" <?php if(isset($kategori) && $kategori == "Jurnal" ) echo "selected"; ?>>Jurnal</option>
                    <option value="Ensiklopedia" <?php if(isset($kategori) && $kategori == "Ensiklopedia" ) echo "selected"; ?>>Ensiklopedia</option>
                    <option value="Psikologi" <?php if(isset($kategori) && $kategori == "Psikologi" ) echo "selected"; ?>>Psikologi</option>
                    <option value="Pertanian" <?php if(isset($kategori) && $kategori == "Pertanian" ) echo "selected"; ?>>Pertanian</option>
                </select>
                <button type="submit" name="submit">Cari</button>
            </div>
        </form>
        <!-- Loop semua buku  yang tersedia -->
            <div class="card-container">
                <?php foreach($books as $book): ?>
                <div class="card">
                    <h3><?= htmlspecialchars($book['judul']) ?></h3>
                    <img src="<?= BASE_URL . '/assets/img/' . htmlspecialchars($book['gambar']) ?>" alt="Gambar">
                    <p>Penulis: <?= htmlspecialchars($book['penulis']) ?></p>
                    <p>Penerbit: <?= htmlspecialchars($book['penerbit']) ?></p>
                    <p>Tanggal Terbit: <?= htmlspecialchars($book['tanggal_terbit']) ?></p>
                    <p>Halaman: <?= htmlspecialchars($book['halaman']) ?> Halaman</p>
                    <p>Stok: <?= htmlspecialchars($book['stok']) ?></p>
                    <a href="daftarKoleksi.php?id_buku=<?= $book['id_buku'] ?>&id_pemustaka=<?= $id_pemustaka ?>" class="btn-edit">Pinjam</a>
                </div>
                <?php endforeach; ?>
            </div>
    </div>
</main>
<?php
// Include file footer
include_once (BASE_PATH . '/components/footer.php');
?>

</body>
</html>
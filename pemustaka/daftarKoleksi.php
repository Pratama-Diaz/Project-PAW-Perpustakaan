<!-- Halaman untuk koleksi yang dimiliki oleh pemustaka, seperti yang sudah dipinjam atau dikembalikan -->
<?php
if (session_status() === PHP_SESSION_NONE){
  session_start();
}
require_once ('../base.php');
require_once (BASE_PATH . '/function.php');
if (!isset($_SESSION['role'])){
    header('Location: ' . BASE_URL . '/login/login.php');
    exit;
}
if ($_SESSION['role'] === 'administrator'){
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}
// Validasi bahwa nilai id dikirim di url
if (isset($_GET['id_buku']) && isset($_GET['id_pemustaka'])){
       $data = dataPeminjaman($_GET);
       header("Location: " . BASE_URL . '/pemustaka/daftarKoleksi.php');
    }
if (isset($_POST['submit'])){
    $colllections = getAllBooksWithCategoryAndCollections($_SESSION['id_pemustaka'], $_POST['kategori']);
    $kategori = $_POST['kategori'];
} else {
    $colllections = getAllCollections($_SESSION['id_pemustaka']);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Koleksi</title>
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
            <h1>Daftar Koleksi</h1>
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
            <!-- Loop untuk semua koleksi yang dimiliki user -->
            <div class="card-container">
                <?php foreach($colllections as $colllection): ?>
                <div class="card">
                    <h3><?= htmlspecialchars($colllection['judul']) ?></h3>
                    <img src="<?= BASE_URL . '/assets/img/' . htmlspecialchars($colllection['gambar']) ?>" alt="">
                    <p>Penulis: <?= htmlspecialchars($colllection['penulis']) ?></p>
                    <p>Penerbit: <?= htmlspecialchars($colllection['penerbit']) ?></p>
                    <p>Tanggal Terbit: <?= htmlspecialchars($colllection['tanggal_terbit']) ?></p>
                    <p>Halaman: <?= htmlspecialchars($colllection['halaman']) ?> Halaman</p>
                    <p class="deadline">Tanggal pengembalian: <?= $colllection['tanggal_pengembalian'] ?></p>
                    <?php if($colllection['status_peminjaman'] == 'Dipinjam'): ?>
                        <p class="borrow"><?= $colllection['status_peminjaman'] ?></p>
                        <a href="<?= BASE_URL . '/pemustaka/returnedBook.php?id_peminjaman=' . $colllection['id_peminjaman'] ?>" class="btn-edit">Kembalikan</a>
                    <?php elseif($colllection['status_peminjaman'] == 'Diproses'): ?>
                        <p class="process"><?= $colllection['status_peminjaman'] ?></p>
                    <?php else: ?>
                        <p class="returned"><?= $colllection['status_peminjaman'] ?></p>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
        </div>
    </div>
</main>
<!-- Include file footer -->
<?php include_once (BASE_PATH . '/components/footer.php') ?>
</body>
</html>


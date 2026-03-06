<?php
// Halaman edit buku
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

$book = getBook($_GET['id_buku']);


$errorJudul = $errorPenulis = $errorPenerbit = $errorTanggalTerbit = $errorHalaman = $errorStok = $errorGambar = "";
$judul =  $penulis = $penerbit = $tanggalTerbit = $halaman = $stok = "";
if (isset($_POST['submit'])){
    //Variabel isi post
    $judul = test_input($_POST['judul']?? '');
    $penulis = test_input($_POST['penulis']?? '');
    $penerbit = test_input($_POST['penerbit']?? '');
    $tanggalTerbit = test_input($_POST['tanggalTerbit']?? '');
    $halaman = test_input($_POST['halaman']?? '');
    $stok = test_input($_POST['stok']?? '');


    //validate judul
    if (empty($judul)){
        $errorJudul = "Wajib mengisi textbox";
    }
    //validate penulis
    if (empty($penulis)){
        $errorPenulis = "Wajib mengisi textbox";
    }elseif (!validateAlphabet($penulis)){
        $errorPenulis = "Inputan wajib alphabet atau [.,] dengan maksimanl 30 karakter";
    }
    //validate penerbit
    if (empty($penerbit)){
        $errorPenerbit = "Wajib mengisi textbox";
    }elseif (!validateAlphaNumeric($penerbit)){
        $errorPenerbit = "Inputan wajib alphaNumeric atau [.,]";
    }
    //validate tanggal
    if (empty($tanggalTerbit)){
        $errorTanggalTerbit = "Wajib mengisi textbox";
    }elseif (!validateTanggal($tanggalTerbit)){
        $errorTanggalTerbit = "Inputan wajib berformat [YYYY-MM-DD]";
    }
    //validate halaman
    if (empty($halaman)){
        $errorHalaman = "Wajib mengisi textbox";
    }elseif (!is_numeric($halaman)){
        $errorHalaman = "Inputan wajib Numeric";
    }
    //validate stok
    if (empty($stok)){
        $errorStok = "Wajib mengisi textbox";
    }elseif (!is_numeric($stok)){
        $errorStok = "Inputan wajib Numeric";
    }

    if (
        empty($errorJudul) &&
        empty($errorPenulis) &&
        empty($errorPenerbit) &&
        empty($errorTanggalTerbit) &&
        empty($errorHalaman) &&
        empty($errorStok)
    ){
        editBook($_POST, $_GET['id_buku']);
        header('Location: ' . BASE_URL . '/admin/adminPower.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit</title>
    <link rel="stylesheet" href="<?= BASE_URL . '/assets/css/add.css' ?>">
    <link rel="stylesheet" href="<?= BASE_URL . '/assets/css/umum.css' ?>">
</head>
<body>
    <div class="card">
        <h2>Edit Buku</h2>
        <form method="POST" enctype="multipart/form-data">
            <div class="container">
                <input type="hidden" name="gambarLama" value="<?= $book[0]['gambar'] ?>">
                <div>
                    <label for="judul">Judul Buku:</label>
                    <input type="text" name="judul" id="judul" value="<?= $book[0]['judul'] ?>">
                    <div class="eror"><?= $errorJudul ?></div>
                </div>
                <div>
                    <label for="penulis">Penulis Buku:</label>
                    <input type="text" name="penulis" id="penulis" value="<?= $book[0]['penulis'] ?>">
                    <div class="eror"><?= $errorPenulis ?></div>
                </div>
                <div>
                    <label for="penerbit">Penerbit Buku:</label>
                    <input type="text" name="penerbit" id="penerbit" value="<?= $book[0]['penerbit'] ?>">
                    <div class="eror"><?= $errorPenerbit ?></div>
                </div>
                <div>
                    <label for="tanggalTerbit">Tanggal Terbit:</label>
                    <input type="text" name="tanggalTerbit" id="tanggalTerbit" value="<?= $book[0]['tanggal_terbit'] ?>">
                    <div class="eror"><?= $errorTanggalTerbit ?></div>
                </div>
                <div>
                    <label for="halaman">Halaman:</label>
                    <input type="text" name="halaman" id="halaman" value="<?= $book[0]['halaman'] ?>">
                    <div class="eror"><?= $errorHalaman ?></div>
                </div>
                <div>
                    <label for="statusBuku">Status Buku:</label>
                    <select name="statusBuku" id="statusBuku">
                        <option value="Tersedia" <?= ($book[0]['status_buku'] == "Tersedia") ? "selected" : "" ?>>Tersedia</option>
                        <option value="Tidak Tersedia" <?= ($book[0]['status_buku'] == "Tidak Tersedia") ? "selected" : "" ?>>Tidak Tersedia</option>
                    </select>
                </div>
                <div>
                    <label for="kategoriBuku">kategori Buku:</label>
                    <select name="kategori" id="kategoriBuku">
                        <option value="Fiksi" <?= ($book[0]['kategori'] == "Fiksi") ? "selected" : "" ?>>Fiksi</option>
                        <option value="Non-Fiksi" <?= ($book[0]['kategori'] == "Non-Fiksi") ? "selected" : "" ?>>Non-Fiksi</option>
                        <option value="Pendidikan" <?= ($book[0]['kategori'] == "Pendidikan") ? "selected" : "" ?>>Pendidikan</option>
                        <option value="Jurnal" <?= ($book[0]['kategori'] == "Jurnal") ? "selected" : "" ?>>Jurnal</option>
                        <option value="Ensiklopedia" <?= ($book[0]['kategori'] == "Ensiklopedia") ? "selected" : "" ?>>Ensiklopedia</option>
                        <option value="Psikologi" <?= ($book[0]['kategori'] == "Psikologi") ? "selected" : "" ?>>Psikologi</option>
                        <option value="Pertanian" <?= ($book[0]['kategori'] == "Pertanian") ? "selected" : "" ?>>Pertanian</option>
                    </select>
                </div>
                <div>
                    <label for="stok">Stok:</label>
                    <input type="text" name="stok" id="stok" value="<?= $book[0]['stok'] ?>">
                    <div class="eror"><?= $errorStok ?></div>
                </div>
                <div>
                    <label for="gambar">Upload Gambar:</label>
                    <input type="file" name="gambar" id="gambar">
                    <div class="eror"><?= $errorGambar ?></div>
                </div>
            </div>
            <button type="submit" name="submit">Submit</button>
        </form>
    </div>
</body>
</html>
<?php
// Halaman add buku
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
// require_once (BASE_PATH . '/validate.php');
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
        $tambah = addbook($_POST);
        if ($tambah['status'] === false){
            $errorGambar = $tambah['eror'];
        } elseif ($tambah['status'] === true){
            header('location: ' . BASE_URL . '/admin/adminPower.php' );
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADD</title>
    <link rel="stylesheet" href="<?= BASE_URL . '/assets/css/add.css' ?>">
    <link rel="stylesheet" href="<?= BASE_URL . '/assets/css/umum.css' ?>">
</head>
<body>
    <div class="card">
        <h2>Tambah Buku</h2>
        <form method="POST" enctype="multipart/form-data">
            <div class="container">
                <div>
                    <label for="judul">Judul Buku:</label>
                    <input type="text" name="judul" id="judul" value="<?= $judul ?>">
                    <div class="eror"><?= $errorJudul ?></div>
                </div>
                <div>
                    <label for="penulis">Penulis Buku:</label>
                    <input type="text" name="penulis" id="penulis" value="<?= $penulis ?>">
                    <div class="eror"><?= $errorPenulis ?></div>
                </div>
                <div>
                    <label for="penerbit">Penerbit Buku:</label>
                    <input type="text" name="penerbit" id="penerbit" value="<?= $penerbit ?>">
                    <div class="eror"><?= $errorPenerbit ?></div>
                </div>
                <div>
                    <label for="tanggalTerbit">Tanggal Terbit:</label>
                    <input type="text" name="tanggalTerbit" id="tanggalTerbit" value="<?= $tanggalTerbit?>">
                    <div class="eror"><?= $errorTanggalTerbit ?></div>
                </div>
                <div>
                    <label for="halaman">Halaman:</label>
                    <input type="text" name="halaman" id="halaman" value="<?= $halaman ?>">
                    <div class="eror"><?= $errorHalaman ?></div>
                </div>
                <div>
                    <label for="statusBuku">Status Buku:</label>
                    <select name="statusBuku" id="statusBuku">
                        <option value="Tersedia">Tersedia</option>
                        <option value="Tidak Tersedia">Tidak Tersedia</option>
                    </select>
                </div>
                <div>
                    <label for="kategoriBuku">kategori Buku:</label>
                    <select name="kategori" id="kategoriBuku">
                        <option value="Fiksi">Fiksi</option>
                        <option value="Non-Fiksi">Non-Fiksi</option>
                        <option value="Pendidikan">Pendidikan</option>
                        <option value="Jurnal">Jurnal</option>
                        <option value="Ensiklopedia">Ensiklopedia</option>
                        <option value="Psikologi">Psikologi</option>
                        <option value="Pertanian">Pertanian</option>
                    </select>
                </div>
                <div>
                    <label for="stok">Stok:</label>
                    <input type="text" name="stok" id="stok" value="<?= $stok ?>">
                    <div class="eror"><?= $errorStok ?></div>
                </div>
                <div>
                    <label for="gambar">Upload Gambar:</label>
                    <input type="file" name="gambar" id="gambar">
                    <div class="eror"><?= $errorGambar ?></div><br>
                </div>
            </div>
            <button type="submit" name="submit">Submit</button>
        </form>
    </div>
</body>
</html>









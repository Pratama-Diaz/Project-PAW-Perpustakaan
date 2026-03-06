<!-- Halaman untuk pendaftaran untuk pemustaka mendaftar -->
<?php 
require_once ('../base.php');
require_once(BASE_PATH . '/function.php');

$errorUsername = $errorEmail = $errorPassword = $errorTelepon = $errorAlamat = $errorGender = "";
$username_pemustaka = $email = $password_pemustaka = $no_telepon = $alamat = $jenis_kelamin = "";


if (isset($_POST['submit'])) {

    $username_pemustaka = test_input($_POST['username_pemustaka'] ?? '');
    $email    = test_input($_POST['email'] ?? '');
    $password_pemustaka = test_input($_POST['password_pemustaka'] ?? '');
    $no_telepon    = test_input($_POST['no_telepon'] ?? '');
    $alamat   = test_input($_POST['alamat'] ?? '');
    $jenis_kelamin   = test_input($_POST['jenis_kelamin'] ?? '');

    // VALIDASI username_pemustaka
    if (empty($username_pemustaka)) {
        $errorUsername = "Wajib mengisi username_pemustaka.";
    } elseif (!validateUsername($username_pemustaka)) {
        $errorUsername = "username_pemustaka harus 5-15 karakter (huruf/angka/underscore).";
    }elseif (strlen($username_pemustaka) < 5 || strlen($username_pemustaka) > 15) { 
        $errorUsername = "username_pemustaka harus 5-15 karakter";
    }elseif (validasiUsernameDatabase($username_pemustaka)){
        $errorUsername = "Username sudah digunakan";
    }

    // VALIDASI EMAIL
    if (empty($email)) {
        $errorEmail = "Wajib mengisi email.";
    } elseif (!validateEmail($email)) {
        $errorEmail = "Format email tidak valid.";
    }elseif (validasiEmailDatabase($email)){
        $errorEmail = "Email sudah digunakan";
    }

    // VALIDASI password_pemustaka
    if (empty($password_pemustaka)) {
        $errorPassword = "Wajib mengisi password_pemustaka.";
    } elseif (!validatePassword($password_pemustaka)) {
        $errorPassword = "password_pemustaka harus 8-15 karakter dan mengandung huruf & angka.";
    }elseif (strlen($password_pemustaka) < 8 || strlen($password_pemustaka) > 15) { 
        $errorPassword = "password_pemustaka harus 8-15 karakter";
    }

    // VALIDASI NO TELEPON
    if (empty($no_telepon)) {
        $errorTelepon = "Wajib mengisi no_telepon telepon.";
    }elseif (!validateNomor($no_telepon)){
        $errorTelepon = "Masukkan Wajib Numerik, dengan format 08xxxxxxxxx panjang harus 12-13 nomor.";
    }

    // VALIDASI ALAMAT
    if (empty($alamat)) {
        $errorAlamat = "Wajib mengisi alamat.";
    } elseif (!validateAlamat($alamat)) {
        $errorAlamat = "Alamat tidak valid.";
    }

    // VALIDASI jenis_kelamin
    if (empty($jenis_kelamin)) {
    $errorGender = "Jenis kelamin wajib dipilih.";
    }
    // JIKA SEMUA VALID
    if (
        empty($errorUsername) &&
        empty($errorEmail) &&
        empty($errorPassword) &&
        empty($errorTelepon) &&
        empty($errorAlamat) &&
        empty($errorGender)
      ) {
        $password_pemustaka = hash('sha256', $password_pemustaka);
        insertPemustaka($username_pemustaka, $password_pemustaka, $email, $no_telepon, $alamat, $jenis_kelamin);
        header('location: ' . BASE_URL . '/login/login.php' );
        exit;
        }
    } 
  
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Akun - PerpustakaanKu</title>
  <link rel="stylesheet" href="<?= BASE_URL . '/assets/css/register.css' ?>">
  <link rel="stylesheet" href="<?= BASE_URL . '/assets/css/umum.css' ?>">
</head>
<body class="login-page">

  <div class="form-container">
    <h2>Buat Akun Baru</h2>

    <form class="register-form" method="POST">

      <input type="text" name="username_pemustaka" placeholder="Username" value="<?= $username_pemustaka ?>">
      <div class="error"><?= $errorUsername ?></div>

      <input type="password" name="password_pemustaka" placeholder="Kata Sandi" value="<?= $password_pemustaka ?>">
      <div class="error"><?= $errorPassword ?></div>

      <input type="text" name="email" placeholder="Email" value="<?= $email ?>">
      <div class="error"><?= $errorEmail ?></div>

      <input type="text" name="no_telepon" placeholder="No Telepon" value="<?= $no_telepon ?>">
      <div class="error"><?= $errorTelepon ?></div>

      <textarea name="alamat" placeholder="Alamat Lengkap" rows="3"><?= $alamat ?></textarea>
      <div class="error"><?= $errorAlamat ?></div>

      <div class="gender">
        <label>Jenis Kelamin:</label>
        <div class="gender-options">
          <label>
            <input type="radio" name="jenis_kelamin" value="L" <?= ($jenis_kelamin == "L") ? "checked" : "" ?>> Laki-laki
          </label>
          <label>
            <input type="radio" name="jenis_kelamin" value="P" <?= ($jenis_kelamin == "P") ? "checked" : "" ?>> Perempuan
          </label>
        </div>
      </div>
       <div class="error"><?= $errorGender ?></div>

      <button type="submit" name="submit">Daftar</button>

    </form>
  </div>

</body>
</html>


<!-- Ini adalah halaman login untuk menjalankan semua fungsi yang dibutuhkan nantinya-->
<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
require_once('../base.php');
require_once(BASE_PATH . '/function.php');
if (isset($_SESSION['role'])) {
  header('Location: ' . BASE_URL . '/index.php');
  exit;
}
$error = '';
if (isset($_POST['submit'])) {
  $username = $_POST['username'];
  $password = $_POST['password'];
  $user = getUserName($username);

  if ($user) {
    if ($user['role'] === 'pemustaka' && $user['password_pemustaka'] === hash('sha256', $password)) {
      $_SESSION['id_pemustaka'] = $user['id_pemustaka'];
      $_SESSION['username_pemustaka'] = $user['username_pemustaka'];
      $_SESSION['role'] = $user['role'];

      header('Location: ' . BASE_URL . '/index.php');
      exit;
    } elseif ($user['role'] === 'administrator' && $user['password_admin'] === hash('sha256', $password)) {
      $_SESSION['id_admin'] = $user['id_admin'];
      $_SESSION['username_admin'] = $user['username_admin'];
      $_SESSION['role'] = $user['role'];
      header('Location: ' . BASE_URL . '/admin/adminPower.php');
      exit;
    } else {
      $error = "Username atau password salah";
    }
  } else {
    $error = "Username atau password salah";
  }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link rel="stylesheet" href="<?= BASE_URL . '/assets/css/footer.css' ?>">
  <link rel="stylesheet" href="<?= BASE_URL . '/assets/css/navbar.css' ?>">
  <link rel="stylesheet" href="<?= BASE_URL . '/assets/css/login.css' ?>">
  <link rel="stylesheet" href="<?= BASE_URL . '/assets/css/umum.css' ?>">
</head>

<body>
  <!-- Include file navbar -->
  <?php include_once(BASE_PATH . '/components/navbar.php') ?>

  <section class="login-section" id="akun">
    <div class="form-container">
      <h2>Masuk ke Akun Anda</h2>
      <div class="error"><?= $error ?></div>
      <form class="login-form" method="POST">
        <input type="text" placeholder="Masukkan Username" name="username">
        <input type="password" placeholder="Kata Sandi" name="password">
        <button type="submit" name="submit">Masuk</button>
        <p class="link">
          Belum punya akun? <a href="<?= BASE_URL . '/login/register.php' ?>">Daftar Sekarang</a>
        </p>
      </form>
    </div>
  </section>
  <?php
  // Include file footer
  include_once(BASE_PATH . '/components/footer.php');
  ?>
</body>

</html>
<?php 
// Halaman data pemustaka
if (session_status() === PHP_SESSION_NONE){
  session_start();
}
// // Untuk pembatasan akses
require_once ('../base.php');
require_once(BASE_PATH . '/function.php');
if (!isset($_SESSION['role'])){
    header('Location: ' . BASE_URL . '/login/login.php');
    exit;
}
if ($_SESSION['role'] === 'pemustaka'){
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}
// Ambil data pemustaka
$pemustaka = getAllPemustaka();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data pemustaka</title>
    <link rel="stylesheet" href="<?= BASE_URL . '/assets/css/footer2.css' ?>">
    <link rel="stylesheet" href="<?= BASE_URL . '/assets/css/tabel.css' ?>">
    <link rel="stylesheet" href="<?= BASE_URL . '/assets/css/sidebar.css' ?>">
	<link rel="stylesheet" href="<?= BASE_URL . '/assets/css/umum.css' ?>">
</head>
<body>

<?php
// Include file sidebar
include_once (BASE_PATH . '/components/sidebar.php');
?>
<div class="content">
            <div class="container-table">
				<table class="draft-table">
			            <caption>Daftar Pemustaka</caption>
			            <thead>
			                <tr>
			                    <th>username_pemustaka</th>
			                    <th>email</th>
			                    <th>no.telepon</th>
			                    <th>alamat</th>
			                    <th>jenis_kelamin</th>
			                </tr>
			            </thead>
			            <tbody>
							<?php foreach ($pemustaka as $ps): ?>
							<tr>
								<td><?= htmlspecialchars($ps['username_pemustaka']) ?></td>
								<td><?= htmlspecialchars($ps['email_pemustaka']) ?></td>
								<td><?= htmlspecialchars($ps['no_telepon']) ?></td>
								<td><?= htmlspecialchars($ps['alamat']) ?></td>
								<td><?= htmlspecialchars($ps['jenis_kelamin']) ?></td>
							</tr>
							<?php endforeach; ?>
			            </tbody>
			    </table>
			</div>
</div>
<?php
// Include file footer
include_once (BASE_PATH . '/components/footerAdmin.php');
?>
</body>
</html>

<?php
// Halaman melihat status keseluruhan buku yang dipinjam, diproses, dikembalikan
if (session_status() === PHP_SESSION_NONE){
  session_start();
}
// Untuk pembatasan akses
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

// Untuk ambil buku
$booksProcess = getBookProcess();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status</title>
    <link rel="stylesheet" href="<?= BASE_URL . '/assets/css/footer2.css' ?>">
    <link rel="stylesheet" href="<?= BASE_URL . '/assets/css/tabel.css' ?>">
    <link rel="stylesheet" href="<?= BASE_URL . '/assets/css/sidebar.css' ?>">
	<link rel="stylesheet" href="<?= BASE_URL . '/assets/css/umum.css' ?>">
</head>
<body>

<?php
// Include file footer
include_once (BASE_PATH . '/components/sidebar.php');
?>
<div class="content">
            <div class="container-table">
				<table class="draft-table">
			            <caption>Daftar Pengembalian Buku</caption>
			            <thead>
			                <tr>
								<th>tanggal Peminjaman</th>
								<th>tanggal Pengembalian</th>
			                    <th>Judul Buku</th>
			                    <th>username</th>
			                    <th>email</th>
			                    <th>no.telepon</th>
			                    <th>status pengembalian</th>
			                </tr>
			            </thead>
			            <tbody>
                        <?php foreach ($booksProcess as $book): ?>
							<tr>

								<td><?= htmlspecialchars($book['tanggal_peminjaman']) ?></td>
								<td><?= htmlspecialchars($book['tanggal_pengembalian']) ?></td>
								<td><?= htmlspecialchars($book['judul']) ?></td>
								<td><?= htmlspecialchars($book['username_pemustaka']) ?></td>
								<td><?= htmlspecialchars($book['email_pemustaka']) ?></td>
								<td><?= htmlspecialchars($book['no_telepon']) ?></td>
								<?php if ( $book['status_peminjaman'] === 'Diproses'): ?>
                                	<td class="process"><?= $book['status_peminjaman'] ?></td>
								<?php elseif ($book['status_peminjaman'] === 'Dikembalikan'): ?>
									<td class="returned"><?= $book['status_peminjaman'] ?></td>
								<?php else: ?>
									<td class="borrow"><?= $book['status_peminjaman'] ?></td>
								<?php endif ?>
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
<!-- Ini adalah profile yang berada di setiap halaman website tepatnya pada navbar dan hanya ada di pemustaka, digunakan untuk di include nantinya -->
<?php
session_start();
require_once ('../base.php');
require_once(BASE_PATH . '/function.php');

if (!isset($_SESSION['role'])){
    header('Location: ' . BASE_URL . '/login/login.php');
    exit;
}
//Var untuk eror pemustaka
$username_pemustaka = $email_pemustaka = $no_telepon = $alamat = $jenis_kelamin = '';
$errorUsername_pemustaka = $errorEmail_pemustaka = $errorNo_telepon = $errorAlamat= $errorJenis_kelamin = $errorGambarPemustaka = '';


//Update Validasi untuk pemustaka
if (isset($_POST['submitPemustaka'])){
    $username_pemustaka = test_input($_POST['username_pemustaka']?? '');
    $email_pemustaka = test_input($_POST['email']?? '');
    $no_telepon = test_input($_POST['no_telepon']?? '');
    $alamat = test_input($_POST['alamat']?? '');
    $jenis_kelamin = test_input($_POST['jenis_kelamin']?? '');

     //validate username
    if (empty($username_pemustaka)){
        $errorUsername_pemustaka = "Wajib mengisi textbox";
    }elseif (!validateUsername($username_pemustaka)){
        $errorUsername_pemustaka = "Format username tidak valid. Gunakan kombinasi huruf, angka, dan underscore tanpa spasi.";
    } elseif (strlen($username_pemustaka) < 5 || strlen($username_pemustaka) > 15) {
        $errorUsername_pemustaka = "username harus 5 sampai 15 karakter";
    }elseif (validasiUsernameDatabaseProfile($username_pemustaka, $_SESSION['id_pemustaka'], 'username_pemustaka', 'id_pemustaka', 'pemustaka')){
        $errorUsername_pemustaka = "Username sudah digunakan";
    }

    //validate email
    if (empty($email_pemustaka)){
        $errorEmail_pemustaka = "Wajib mengisi textbox";
    }elseif (!validateEmail($email_pemustaka)){
        $errorEmail_pemustaka = "Masukkan Format Email.";
    }elseif (validasiEmailDatabaseProfile($email_pemustaka, $_SESSION['id_pemustaka'], 'email_pemustaka', 'id_pemustaka', 'pemustaka')){
        $errorEmail_pemustaka = "Email sudah digunakan";
    }

    //validate telepon
    if (empty($no_telepon)){
        $errorNo_telepon = "Wajib mengisi textbox";
    }elseif (!validateNomor($no_telepon)){
        $errorNo_telepon = "Masukkan Wajib Numerik, dengan format 08xxxxxxxxx panjang harus 12-13 nomor.";
    }

    //validate alamat
    if (empty($alamat)){
        $errorAlamat = "Wajib mengisi textbox";
    }elseif (!validateAlamat($alamat)){
        $errorAlamat = "Alamat harus 2 sampai 100 karakter";
    }

    //validate Jenis Kelamin
    if (empty($jenis_kelamin)){
        $errorJenis_kelamin = "Wajib mengisi textbox";
    }

    if (
        empty($errorUsername_pemustaka) &&
        empty($errorEmail_pemustaka)&&
        empty($errorNo_telepon) &&
        empty($errorAlamat) &&
        empty($errorJenis_kelamin)
    ){
        $gambarLama = $_POST['gambarLama'] ?: null;
        $update = updateProfilePemustaka($_POST, $gambarLama, $_SESSION['id_pemustaka']);
        if ($update['status'] === false){
            $errorGambarPemustaka = $update['eror'];
        } else{
            header('Location: ' . BASE_URL . '/index.php');
        }
    }

}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile Pemustaka</title>
    <link rel="stylesheet" href="<?= BASE_URL . '/assets/css/edit_profil.css' ?>">
</head>

<body>

<?php if ($_SESSION['role'] === 'pemustaka'): ?>
<?php $profile = dataPemustaka($_SESSION['id_pemustaka']); ?>
<div class="centered-container">
    <div class="profile-wrapper">

        <div class="profile-left">
            <?php if ($profile['gambar_pemustaka'] !== null): ?>
                <div class="avatar"><img src="<?= BASE_URL . '/assets/img/' . $profile['gambar_pemustaka'] ?>" alt="Gambar Pemustaka"></div>
            <?php else: ?>
                <div class="avatar"><img src="<?= BASE_URL . '/assets/img/profil.jpg' ?>" alt="Gambar Default"></div>
            <?php endif; ?>
            <a href="<?= BASE_URL . '/login/logout.php' ?>" class="btn-edit">Logout</a>
        </div>

        <div class="profile-right">
            <h2 class="title">Edit Profile Pemustaka</h2>

            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="gambarLama" value="<?= $profile['gambar_pemustaka'] ?>">

                <label>Username Pemustaka</label>
                <input type="text" name="username_pemustaka" value="<?= htmlspecialchars($profile['username_pemustaka']); ?>">
                <div class="error"><?= $errorUsername_pemustaka ?></div>

                <label>Email</label>
                <input type="text" name="email" value="<?= htmlspecialchars($profile['email_pemustaka']); ?>">
                <div class="error"><?= $errorEmail_pemustaka ?></div>

                <label>No Telepon</label>
                <input type="text" name="no_telepon" value="<?= htmlspecialchars($profile['no_telepon']); ?>">
                <div class="error"><?= $errorNo_telepon ?></div>

                <label>Alamat</label>
                <textarea name="alamat"><?= htmlspecialchars($profile['alamat']); ?></textarea>
                <div class="error"><?= $errorAlamat ?></div>

                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin">
                    <option <?php if($profile['jenis_kelamin']=="L") echo "selected"; ?> value="L">Laki-Laki</option>
                    <option <?php if($profile['jenis_kelamin']=="P") echo "selected"; ?> value="P">Perempuan</option>
                </select>
                <div class="error"><?= $errorJenis_kelamin ?></div>

                <input type="file" name="gambar" class="upload-btn">
                <label class="avatar-text">Upload Foto</label>
                <div class="error"><?= $errorGambarPemustaka ?></div>

                <button type="submit" class="btn-save" name="submitPemustaka">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>

<?php endif; ?>

</body>
</html>
<?php 
?>
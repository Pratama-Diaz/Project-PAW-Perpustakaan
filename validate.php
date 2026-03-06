<!-- Halaman validasi yang digunakan pada validasi setiap form -->
<?php
require_once ('base.php');
require_once (BASE_PATH . '/conn.php');

function upload(){
    $namaFile = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $eror = $_FILES['gambar']['error'];
    $tmpName = $_FILES['gambar']['tmp_name'];

    //cek apakah user sudah ngisi gambar
    if ($eror == 4) {
        return ['status' => false, 'eror' => 'Input gambar terlebih dahulu'];
    }

    //cek apakah yang di upload user memiliki format gambar yang sesuai
    $ekstensiGambar = ['jpg', 'png', 'jpeg', 'JPG', 'PNG', 'JPEG'];
    $ekstensiGambarUser = explode('.', $namaFile);
    $ekstensiGambarUser = end($ekstensiGambarUser);
    if (!in_array($ekstensiGambarUser, $ekstensiGambar)) {
        return ['status' => false, 'eror' => 'Input file gambar dengan pilihan format [jpg, png, jpeg]'];
    }

    //cek apakah panjang nama file melebihi batas tertentu
    if (strlen($namaFile) >= 255){
        return ['status' => false, 'eror' => 'Nama file terlalu panjang'];
    }

    //lolos pengecekan semuanya
    move_uploaded_file($tmpName, BASE_PATH . '/assets/img/' . $namaFile );
    return ['status' => true, 'file' => $namaFile];
}

function test_input($data){
  $data = trim($data);
	$data = htmlspecialchars($data);
	return $data;
}

function validatePassword($data){
	return preg_match("/^(?=.*[A-Za-z])(?=.*[0-9])[A-Za-z0-9 ]{8,15}+$/", $data);
}


function validateEmail($data){
	return filter_var($data,FILTER_VALIDATE_EMAIL);
}

function validateUsername($data){
	return preg_match("/^(?=.*[A-Za-z])(?=.*[0-9])[A-Za-z0-9_]+$/", $data);
}

function validateNomor($data){
	return preg_match("/^08[0-9]{10,11}$/", $data);
}

function validateAlamat($data) {
	return preg_match("/^[a-zA-Z0-9\s,.-\/]{2,100}$/", $data);
}
function validateTanggal ($data){
	return preg_match("/^\d{4}-(0[1-9]|1[0-2])-(0[1-9]|[12][0-9]|3[01])$/", $data);

}

//Diaz version
function validateAlphabet($data){
    return preg_match("/^[A-Za-z .,]{1,30}$/", $data);
}
function validateAlphaNumeric($data){
    return preg_match("/^[A-Za-z0-9 .,]{1,}$/", $data);
}

//Cocokkan username di database untuk registrasi
function validasiUsernameDatabase($data){
  global $DBH;
  $query = "SELECT username_pemustaka
  FROM pemustaka 
  WHERE username_pemustaka = :username_pemustaka";
  $stmnt = $DBH->prepare($query);
  $stmnt->execute([
    ':username_pemustaka' => $data,
  ]);
  $pemustaka = $stmnt->fetch(PDO::FETCH_ASSOC);

  if ($pemustaka){
    return true;
  }else{
    return false;
  }
}

//Cocokkan email di database untuk registrasi
function validasiEmailDatabase($data){
  global $DBH;
  $query = "SELECT email_pemustaka
  FROM pemustaka 
  WHERE email_pemustaka = :email_pemustaka";
  $stmnt = $DBH->prepare($query);
  $stmnt->execute([
    ':email_pemustaka' => $data,
  ]);
  $pemustaka = $stmnt->fetch(PDO::FETCH_ASSOC);

  if ($pemustaka){
    return true;
  }else{
    return false;
  }
  
}

//Cocokkan username di database untuk profile
function validasiUsernameDatabaseProfile($data, $id_user, $user, $id, $table){
  global $DBH;
  $query = "SELECT $user
  FROM $table 
  WHERE $user = :username_pemustaka AND $id != :id_user";
  $stmnt = $DBH->prepare($query);
  $stmnt->execute([
    ':username_pemustaka' => $data,
    'id_user' => $id_user
  ]);
  $user = $stmnt->fetch(PDO::FETCH_ASSOC);

  if ($user){
    return true;
  }else{
    return false;
  }
}

//Cocokkan email di database untuk registrasi
function validasiEmailDatabaseProfile($data, $id_user, $user, $id, $table){
  global $DBH;
  $query = "SELECT $user
  FROM $table 
  WHERE $user = :email_pemustaka AND $id != :id_user";
  $stmnt = $DBH->prepare($query);
  $stmnt->execute([
    ':email_pemustaka' => $data,
    ':id_user' => $id_user
  ]);
  $user = $stmnt->fetch(PDO::FETCH_ASSOC);

  if ($user){
    return true;
  }else{
    return false;
  }
  
}

?>

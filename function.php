<?php
// ambil base path dan database
require_once ('base.php');
require_once (BASE_PATH . '/validate.php');

//Fucntion user, Fetch semua buku yang dimiliki dan tersedia
function getAllBooks(){
	global $DBH;
  $stmt = $DBH->prepare("SELECT * FROM buku WHERE status_buku = 'Tersedia'");
  $stmt->execute();
  $books = $stmt->fetchAll();
  return $books;
}
//Function user, Fetch semua buku yang sesuai kategori
function getAllBooksWithCategory($category){
  global $DBH;
  if ($category === 'Semua'){
    $stmt = $DBH->prepare("SELECT * FROM buku WHERE status_buku = 'Tersedia'");
    $stmt->execute();
    $books = $stmt->fetchAll();
    return $books;
  } else {
    $stmt = $DBH->prepare("SELECT * FROM buku WHERE status_buku = 'Tersedia' && kategori = :kategori");
    $stmt->execute([':kategori' => $category]);
    $books = $stmt->fetchAll();
    return $books;
  }
}

//Function user, Fetch semua buku yang dipinjam oleh user
function getAllCollections($id_pemustaka){
    global $DBH;
    $query = "SELECT b.*, p.status_peminjaman, p.id_peminjaman, p.tanggal_pengembalian
    FROM buku AS b 
    INNER JOIN peminjaman AS p ON b.id_buku = p.id_buku
    INNER JOIN pemustaka AS ps ON p.id_pemustaka = ps.id_pemustaka
    WHERE ps.id_pemustaka = :id_pemustaka
    ORDER BY p.id_peminjaman DESC";

	$stmt = $DBH->prepare($query);
	$stmt->execute([':id_pemustaka' => $id_pemustaka]);
	$collections = $stmt->fetchAll();
	return $collections;
}

//Function user, Fetch semua buku yang dipinjam oleh user dan kategori
function getAllBooksWithCategoryAndCollections($id_pemustaka,$category){
  global $DBH;
  if ($category === 'Semua'){
    $query = "SELECT b.*, p.status_peminjaman, p.id_peminjaman, p.tanggal_pengembalian
    FROM buku AS b 
    INNER JOIN peminjaman AS p ON b.id_buku = p.id_buku
    INNER JOIN pemustaka AS ps ON p.id_pemustaka = ps.id_pemustaka
    WHERE ps.id_pemustaka = :id_pemustaka
    ORDER BY p.id_peminjaman DESC";
    $stmt = $DBH->prepare($query);
    $stmt->execute([':id_pemustaka' => $id_pemustaka]);
    $books = $stmt->fetchAll();
    return $books;

  } else {
    $query = "SELECT b.*, p.status_peminjaman, p.id_peminjaman, p.tanggal_pengembalian
    FROM buku AS b 
    INNER JOIN peminjaman AS p ON b.id_buku = p.id_buku
    INNER JOIN pemustaka AS ps ON p.id_pemustaka = ps.id_pemustaka
    WHERE ps.id_pemustaka = :id_pemustaka AND kategori = :kategori
    ORDER BY p.id_peminjaman DESC";
    $stmt = $DBH->prepare($query);
    $stmt->execute([
      'id_pemustaka' => $id_pemustaka,
      ':kategori' => $category
    ]);
    $books = $stmt->fetchAll();
    return $books;
  }
}

//Function admin, untuk melihat semua data pemustaka
function getAllPemustaka(){
  global $DBH;
  $stmnt = $DBH->prepare("SELECT * FROM pemustaka ORDER BY id_pemustaka DESC");
  $stmnt->execute();
  $pemustaka = $stmnt->fetchAll();
  return $pemustaka;
}

//Fucntion user, Insert data ketika klik meminjam
function dataPeminjaman(array $data){
    global $DBH;

    // AMBIL NILAI STOK
    $argmnt = $DBH->prepare("SELECT stok FROM buku WHERE id_buku=:id_buku");
    $argmnt->execute([
      ':id_buku' => $data['id_buku']
    ]);
    $stok = $argmnt->fetchColumn();
    if ($stok > 0){
    
    //INPUT DATA BUKU
    $query = "INSERT INTO peminjaman (
    id_pemustaka,
    id_buku,
    tanggal_peminjaman,
    tanggal_pengembalian,
    status_peminjaman
    ) 
    VALUES (
    :id_pemustaka,
    :id_buku,
    CURDATE(),
    DATE_ADD(CURDATE(), INTERVAL 5 DAY),
    'Dipinjam'
    )
";
    $stmnt = $DBH->prepare($query);
    $stmnt->execute([
        ':id_pemustaka' => $data['id_pemustaka'],
        ':id_buku' => $data['id_buku'] 
    ]);

    // UPDATE STOK
    $argmnt = $DBH->prepare("UPDATE buku SET stok = stok - 1 WHERE id_buku = :id_buku");
    $argmnt->execute([
      ':id_buku' => $data['id_buku']
    ]);

    } else {
      header('location: stokHabis.php');
      exit;
    }
}
 
//function components, untuk profile pemustaka
function dataPemustaka($id_pemustaka){
  global $DBH;
  $stmnt = $DBH->prepare("SELECT * FROM pemustaka WHERE id_pemustaka = :id_pemustaka");
  $stmnt->execute([':id_pemustaka' => $id_pemustaka]);
  $pemustaka = $stmnt->fetch(PDO::FETCH_ASSOC);
  return $pemustaka;
}
//function components, untuk profile admin
function dataAdmin($id_admin){
  global $DBH;
  $stmnt = $DBH->prepare("SELECT * FROM administrator WHERE id_admin = :id_admin");
  $stmnt->execute([':id_admin' => $id_admin]);
  $admin = $stmnt->fetch(PDO::FETCH_ASSOC);
  return $admin;
}

//Function components, update profile pemustaka
function updateProfilePemustaka($data, $gambarLama, $id_pemustaka){
  global $DBH;
  if ($_FILES['gambar']['error'] === 4){
    $gambar = $gambarLama;
  }else{
    $upload = upload();
    if ($upload['status'] === false){
      return $upload;
    } 
    $gambar = $upload['file'];
  }

  $query = "UPDATE pemustaka 
  SET 
  username_pemustaka = :username_pemustaka,
  email_pemustaka = :email_pemustaka,
  no_telepon = :no_telepon,
  alamat = :alamat,
  jenis_kelamin = :jenis_kelamin,
  gambar_pemustaka = :gambar_pemustaka
  WHERE id_pemustaka = :id_pemustaka";
  $stmnt = $DBH->prepare($query);
  $stmnt->execute([
    ':username_pemustaka' => $data['username_pemustaka'],
    ':email_pemustaka' => $data['email'],
    ':no_telepon' => $data['no_telepon'],
    ':alamat' => $data['alamat'],
    ':jenis_kelamin' => $data['jenis_kelamin'],
    ':gambar_pemustaka' => $gambar,
    ':id_pemustaka' => $id_pemustaka
    
  ]);
  return ['status' => true, 'file' => $gambar];
}

//Function components, update profile admin
function updateProfileAdmin($data, $gambarLama, $id_admin){
  global $DBH;
  if ($_FILES['gambar']['error'] === 4){
    $gambar = $gambarLama;
  }else{
    $upload = upload();
    if ($upload['status'] === false){
      return $upload;
    } 
    $gambar = $upload['file'];
  }

  $query = "UPDATE administrator
  SET 
  username_admin = :username_admin,
  email = :email,
  gambar_admin = :gambar_admin
  WHERE id_admin = :id_admin";
  $stmnt = $DBH->prepare($query);
  $stmnt->execute([
    ':username_admin' => $data['username_admin'],
    ':email' => $data['email'],
    ':gambar_admin' => $gambar,
    ':id_admin' => $id_admin
    
  ]);
  return ['status' => true, 'file' => $gambar];
}

//Function admin, untuk delete daftar buku
function deleteBook($id_buku){
  global $DBH;
  $stmnt1 = $DBH->prepare("DELETE FROM peminjaman WHERE id_buku = :id_buku");
  $stmnt1->execute([':id_buku' => $id_buku]);

  $stmnt2 = $DBH->prepare("DELETE FROM buku WHERE id_buku = :id_buku");
  $stmnt2->execute([':id_buku' => $id_buku]);
}

//Function admin, add buku
function addBook($data){
  
  global $DBH;
  $judul = $data['judul'];
  $penulis = $data['penulis'];
  $penerbit = $data['penerbit'];
  $tanggalTerbit = $data['tanggalTerbit'];
  $halaman = $data['halaman'];
  $statusBuku = $data['statusBuku'];
  $stok = $data['stok'];
  $kategori = $data['kategori'];

  $gambar = upload();
  if ($gambar['status'] === false){
    return $gambar;
  } 
    $stmnt = $DBH->prepare("INSERT INTO buku (judul, penulis, penerbit, tanggal_terbit, halaman, status_buku, stok, gambar, kategori) VALUES (:judul, :penulis, :penerbit, :tanggalTerbit, :halaman, :statusBuku, :stok, :gambar, :kategori )");
    $stmnt->execute([
      ':judul' => $judul,
      ':penulis' => $penulis,
      ':penerbit' => $penerbit,
      ':tanggalTerbit' => $tanggalTerbit,
      ':halaman' => $halaman,
      ':statusBuku' => $statusBuku,
      ':stok' => $stok,
      ':kategori' => $kategori, 
      ':gambar' => $gambar['file']
    ]);
    return $gambar;
  }

//Ambil nilai buku untuk edit
function getBook($id_buku){
  global $DBH;
  $stmnt = $DBH->prepare("SELECT * FROM buku WHERE id_buku = :id_buku");
  $stmnt->execute([
    ':id_buku' => $id_buku
  ]);
  $books = $stmnt->fetchAll();
  return $books;
}

//Function admin, Update buku
function editBook($data, $id_buku){
  global $DBH;
  if ($_FILES['gambar']['error'] === 4){
    $gambar = $data['gambarLama'];
  } else {
    $upload = upload();
    if ($upload['status'] === false){
      return $upload;
    } 
    $gambar = $upload['file'];
  }

  $stmnt = $DBH->prepare("UPDATE buku 
  SET
  judul = :judul,
  penulis = :penulis,
  penerbit = :penerbit,
  tanggal_terbit = :tanggalTerbit,
  halaman = :halaman,
  status_buku = :statusBuku,
  stok = :stok,
  kategori = :kategori,
  gambar = :gambar 
  WHERE id_buku = :id_buku");
  $stmnt->execute([
    ':judul' => $data['judul'],
    ':penulis' => $data['penulis'],
    ':penerbit' => $data['penerbit'],
    ':tanggalTerbit' => $data['tanggalTerbit'],
    ':halaman' => $data['halaman'],
    ':statusBuku' => $data['statusBuku'],
    ':stok' => $data['stok'],
    'kategori' => $data['kategori'],
    ':gambar' => $gambar,
    ':id_buku' => $id_buku
  ]);

}

//Function admin, Fetch buku untuk admin
function getAllBooksAdmin(){
	global $DBH;
	$stmt = $DBH->prepare("SELECT * FROM buku ORDER BY id_buku DESC");
	$stmt->execute();
	$books = $stmt->fetchAll();
	return $books;
}

//Function admin, ambil status buku kecuali diproses
function getBookProcess(){
  global $DBH;
  $query = "SELECT ps.*, p.id_peminjaman, p.status_peminjaman, p.tanggal_peminjaman, p.tanggal_pengembalian, b.judul
  FROM peminjaman AS p
  INNER JOIN pemustaka AS ps ON p.id_pemustaka = ps.id_pemustaka
  INNER JOIN buku as b ON p.id_buku = b.id_buku ORDER BY p.id_peminjaman DESC";
  
  $stmnt = $DBH->prepare($query);
  $stmnt->execute();
  $pemustaka = $stmnt->fetchAll();
  return $pemustaka;
}

function acceptProcess(){
  global $DBH;
  $query = "SELECT ps.*, p.id_peminjaman, p.status_peminjaman, p.tanggal_peminjaman, p.tanggal_pengembalian, b.judul
  FROM peminjaman AS p
  INNER JOIN pemustaka AS ps ON p.id_pemustaka = ps.id_pemustaka
  INNER JOIN buku as b ON p.id_buku = b.id_buku
  WHERE p.status_peminjaman = 'Diproses'
  ORDER BY p.id_peminjaman DESC";
  
  $stmnt = $DBH->prepare($query);
  $stmnt->execute();
  $pemustaka = $stmnt->fetchAll();
  return $pemustaka;
}

//function admin, konfirmasi pengembalian buku
function confirmReturnedBook($data){
  global $DBH;
  $query = "UPDATE peminjaman AS p
  INNER JOIN buku AS b ON p.id_buku = b.id_buku
  SET p.status_peminjaman = 'Dikembalikan', b.stok = b.stok + 1 
  WHERE p.id_peminjaman = :id_peminjaman";
  $stmnt = $DBH->prepare($query);
  $stmnt->execute([':id_peminjaman' => $data['id_peminjaman']]);
}

//Function user, mengembalikan buku
function returnedBook($data){
  global $DBH;
  $stmnt = $DBH->prepare("UPDATE peminjaman SET status_peminjaman = 'Diproses' WHERE id_peminjaman = :id_peminjaman");
  $stmnt->execute([
    ':id_peminjaman' => $data['id_peminjaman']
  ]);
}

// Function Login, ambil dan nentukan itu pemustaka atau admin
function getUsername($data){
  global $DBH;
  $stmnt1 = $DBH->prepare("SELECT *, 'pemustaka' AS `role` FROM pemustaka WHERE username_pemustaka = :username_pemustaka");
  $stmnt1->execute([':username_pemustaka' => $data]);
  $pemustaka = $stmnt1->fetch(PDO::FETCH_ASSOC);

  if ($pemustaka) {
    return $pemustaka;
  }

  $stmnt2 = $DBH->prepare("SELECT *, 'administrator' AS `role` FROM administrator WHERE username_admin = :username_admin");
  $stmnt2->execute([':username_admin' => $data]);
  $admin = $stmnt2->fetch(PDO::FETCH_ASSOC);

  if ($admin) {
    return $admin;
  }
  return false;
}

//Function register
function insertPemustaka($username, $password, $email, $telepon, $alamat, $jenis_kelamin){
    global $DBH;
    $stmt = $DBH->prepare("
        INSERT INTO pemustaka (username_pemustaka, password_pemustaka, email_pemustaka, no_telepon, alamat, jenis_kelamin)
        VALUES (:username_pemustaka, :password_pemustaka, :email_pemustaka, :no_telepon, :alamat, :jenis_kelamin)
    ");

    $stmt->execute([
        ':username_pemustaka' => $username,
        ':password_pemustaka' => $password,
        ':email_pemustaka'    => $email,
        ':no_telepon'         => $telepon,
        ':alamat'             => $alamat,
        ':jenis_kelamin'      => $jenis_kelamin,
    ]);
}
?>
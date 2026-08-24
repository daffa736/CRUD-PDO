<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location:login.php");
    exit;
}
require'konfig.php';

if(isset($_POST['submit'])){
   $Nama = $_POST['nama'];
   $Kelas = $_POST['kls'];

   //ambil nama asli foto 
   $Foto = $_FILES['foto']['name'];

   //simpan sementara di temporary
   $tmp = $_FILES['foto']['tmp_name'];

   //ambil ukuran file 
   $ukuran =$_FILES['foto']['size'];

   //munculkan eror jjika user tidak mengisi foto
   $eror =  $_FILES['foto']['eror'];

   if($eror == 4){
    echo"mohon isi foto terlebih dahulu";
    exit;
   }


//pathinfo()  untuk mendpatkan info file  atau extension 
   $ekstensi = pathinfo($Foto, PATHINFO_EXTENSION);

   //untuk pengubah huruf ektendsionya menjadi kecil all
   $ekstensi = strtolower($ekstensi);

//    hanya ektensi ini aja yang boleh
   $ekstensiValid =[
    "jpg",
    "png",
    "jpeg"
   ];

   //jika ektensi tidak ad di array ektensivalid jalankan kode di bawha ini
   if(!in_array($ekstensi,$ekstensiValid)){
    
    echo "file harus berupa jpg,png,jpeg";
    exit;
   }

   //ukuran file harus kurang dari 2mb
   if($ukuran > 2 * 1024 * 1024){
    echo"ukuran file terlalu besar";
    exit;
   }

   //untuk membuat id unik digabug dengna info file yang telah diddapat tadi
   $namaBaru = uniqid() . "." . $ekstensi;

   //pindahkan file uoload ke folder upload/$Foto
   move_uploaded_file($tmp, "upload/" . $namaBaru);

   //insert
$stmt = $conn->prepare(
    "INSERT INTO pdo(Nama,Kelas,Foto)
    VALUES(?,?,?)"
);
$stmt->execute(
    [
    $Nama,
    $Kelas,
    $namaBaru
    ]
);

header('Location:index.php');
}


?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post" enctype="multipart/form-data">
    <label for="nama">Masukan Nama:</label><br>
    <input type="text" id="nama" name="nama" required><br>
    <label for="kls">Masukan Kelas:</label><br>
    <input type="text" id="kls" name="kls" required>
    <br>
    <label for="foto">Foto diri:</label><br>
    <input type="file" id="foto" name="foto" required>
    <br>
    <button type="submit" name="submit">Tambah</button>
    </form>
</body>
</html>
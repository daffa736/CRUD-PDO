<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location:login.php");
    exit;
}
require"konfig.php";

//ambil id lewat url degan get
$id = $_GET['id'];

//tampilkan dta berdassarkan id yang di ambil
$stmt = $conn->prepare("SELECT * FROM pdo WHERE id =?");
$stmt->execute([$id]);

//ambil satu baris saja 
$user= $stmt->fetch();

if(isset($_POST['submit'])){

$id = $_POST['id'];
$Nama = $_POST['nama'];
$Kelas = $_POST['kls'];

$fotoLama = $_POST['fotoLama'];

$eror = $_FILES['foto']['error'];

//4 jika tidak uplod file
if($eror == 4){
    $namaBaru = $fotoLama;
}else{
     //ambil nama asli foto 
   $Foto = $_FILES['foto']['name'];

   //simpan sementara di temporary
   $tmp = $_FILES['foto']['tmp_name'];

   //ambil ukuran file 
   $ukuran =$_FILES['foto']['size'];

  
//validasi ektensi foto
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

   unlink("upload/" . $fotoLama);

}
//query updte
$stmt = $conn->prepare("UPDATE pdo 
SET Nama = ?,Kelas = ?, Foto = ?
WHERE id = ?");

$stmt->execute([
    $Nama,
    $Kelas,
    $namaBaru,
    $id
]);
header("Location:index.php");
exit;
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
        <input type="hidden" name="id" value="<?=$user['id'];?>">
        <input type="hidden" name="fotoLama" value="<?= $user['Foto'];?>">
    <label for="nama">Masukan Nama:</label><br>
    <input type="text" id="nama" name="nama" value="<?=$user['Nama'];?>" required><br>
    <label for="kls">Masukan Kelas:</label><br>
    <input type="text" id="kls" name="kls" value="<?=$user['Kelas'];?>" required>
    <br>
    <label>Foto Lama:</label><br>
    <img src="upload/<?= $user['Foto'];?>" width="100">
    <br>
    <label>Foto Baru:</label><br>
    <input type="file" name="foto">
    <br>
    <button type="submit" name="submit">Ubahh</button>
    </form>
</body>
</html>
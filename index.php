<?php 
require"konfig/konfig.php";
session_start();
if(!isset($_SESSION['login'])){
    header("Location:login.php");
    exit;
}
//PAGINATION logic 
$dataperhal = 2;
$stmt = $conn->query("SELECT COUNT(*) FROM pdo");
$totalData = $stmt->fetchColumn();

$totalhalaman = ceil($totalData/$dataperhal);

$page = $_GET['page'] ?? 1;

$offset = ($page - 1) * $dataperhal;



$query = '';
if(isset($_GET['keyword'])){

$keyword = $_GET['keyword'];
$query = "&keyword=" . $keyword;

$stmt = $conn->prepare("SELECT * FROM pdo
 WHERE
  Nama LIKE ?
  ORDER BY id ASC
  LIMIT ?
  OFFSET ?");

$stmt->bindValue(1, "$keyword%");
$stmt->bindValue(2, $dataperhal, PDO::PARAM_INT);
$stmt->bindValue(3, $offset, PDO::PARAM_INT);

$stmt->execute();

}else{
    $stmt = $conn->prepare('SELECT * FROM pdo ORDER BY id ASC LIMIT ? OFFSET ?');

    $stmt->bindValue(1, $dataperhal, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);

$stmt->execute();

}


//SLECT
// $stmt = $conn->prepare("SELECT * FROM pdo");
//     $stmt->execute();
$data = $stmt->fetchAll();


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="get">
        <input type="text" name="keyword">
        <button type="submit">Cari</button>
    </form>
    <table border="3">
        <tr>
            <td>ID</td>
            <td>Nama</td>
            <td>Kelas</td>
            <td>Foto</td>
            <td>Perubhan</td>
        </tr>

        <?php foreach($data as $row):?>

        <tr>
            <td><?=$row['id'];?></td>
            <td><?=$row['Nama'];?></td>
            <td><?=$row['Kelas'];?></td>
            <td><img src="upload/<?=$row['Foto'];?>" width="80"></td>
            <td>
            <a href="edit.php?id=<?=$row['id'];?>">Ubah</a>
            <a href="hapus.php?id=<?=$row['id'];?>">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?> 
    </table>
    <a href="tmbh.php">Tambah Data</a><br>
    <a href="logout.php">log out</a><br>

    <!-- kembali hal -->
    <?php if($page > 1):?>
        <a href="?page=<?= $page - 1; ?><?= $query;?>"><</a>

        <?php endif;?>

        <!-- tampilin pagination -->
    <?php for($i = 1 ;$i <= $totalhalaman; $i++):?>
        <?php if($i == $page):?>
             <strong><?= $i ?></strong>
             <?php else :?>
        <a href="?page=<?= $i;?><?= $query;?>">
            <?= $i; ?>
        </a>
        <?php endif; ?>
        <?php endfor;?>

        <!-- next halaman -->
        <?php if($page < $totalhalaman):?>
            <a href="?page=<?= $page + 1; ?><?=$query;?>">></a>

            <?php endif;?>
</body>
</html>
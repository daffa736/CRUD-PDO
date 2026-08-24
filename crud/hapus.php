<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location:login.php");
    exit;
}
require"konfig.php";

$id = $_GET['id'];

//menghapusa fotov
$stmt = $conn->prepare("SELECT Foto FROM pdo WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch();
unlink("upload/" . $data['Foto']);

$stmt = $conn->prepare("DELETE FROM pdo WHERE id =?");
$stmt->execute([$id]);

header("Location:index.php");
exit;

?>
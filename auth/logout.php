<?php
session_start();
if(isset($_COOKIE['remember'])){

$token = $_COOKIE['remember'];

$stmt = $conn->prepare("UPDATE user SET token = NULL WHERE token = ?");
$stmt->execute([$token]);
$user = $stmt->fetch();

}

//hapus session
$_SESSION = [];

session_unset();
session_destroy();

//hapus cokie
setcookie("remember" , " " , time() - 3600);

header("location: login.php");
exit;

?>
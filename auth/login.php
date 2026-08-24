<?php
session_start();
require"konfig.php";

if(isset($_COOKIE['remember'])){

$token = $_COOKIE['remember'];

$stmt = $conn->prepare("SELECT * FROM user WHERE token = ?");
$stmt->execute([$token]);
$user = $stmt->fetch();

if($user){
    $_SESSION['login'] = true;
    $_SESSION['role'] = $user['role'];
    
}
}


if(isset($_SESSION ['login'])){
    header("Location:index.php");
    exit;
}

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM user WHERE username = ?");
    $stmt->execute([$username]);

    $user = $stmt->fetch();
    
    if($user){
        //validasi password
        if(password_verify($password, $user['password'])){
        $_SESSION['login'] = true;

        //cokkie 
        if(isset($_POST['remember'])){
            $token = bin2hex(random_bytes(32));
            $stmt = $conn->prepare("UPDATE user SET token = ? WHERE id = ?");
            $stmt->execute([$token,$user['id']]);

            setcookie("remember",$token,time()+60*60*24*7);
        }
        header("Location:index.php");
        exit;
    }else{
        echo"password salah";
    }
    //validasi username
    }else{
        echo"username tidak ada";
        }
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
     <form action="" method="post">
            <h3>Halaman Login Pengguna</h3>
            <ul>
        <li>
            <label for="username">Username :</label>
            <input type="text" id="username" name="username" autocomplete="off">
        </li>
        <br>
        <li>
            <label for="password">Password :</label>
            <input type="password" name="password" id="password">

        </li>
        <br>
        <li>
            <label for="rmb">remember :</label>
            <input type="checkbox" name="remember" id="rmb">

        </li>
        
        <br>
        <li>
            
            <button type="submit" name="login">Login</button>
        </li>
        <br> 
        <li>
            Jika belum punya akun <a href="daftar.php">klik</a> disini
        </li>
    </ul>
</div>
   
    </form>
</body>
</html>
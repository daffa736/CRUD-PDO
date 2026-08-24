<?php 
require"konfig.php";

if(isset($_POST['register'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $password2 = $_POST['password2'];

    $stmt=$conn->prepare("SELECT * FROM user WHERE username = ?");
    $stmt->execute([$username]);

    $user = $stmt->fetch();
    
    
    if($user){
        echo"<i>Username sudah ada</i>";
        }

        if($password !== $password2){
            echo"tidak sama";
        exit;
        }

        $password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO user(username,password,role) VALUES (?,?,?)");
        $stmt->execute([$username,$password,"user"]);
        header("Location:login.php");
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
            
            <h3>Halaman Registrasi Pengguna</h3>
       
        <ul>
            <li>
                <label for="username">Username :</label>
                <input type="text" name="username" id="username" required auotocomplete="off">
            </li>
            <br>
            <li>
                <label for="password">Password :</label>
                <input type="password" name="password" id="password" required>
            </li>
            <br>
            <li>
                <label for="password2">Konfirmasi Password :</label>
                <input type="password" name="password2" id="password2" required>
            </li>
            <br>
            <li>
                <div class="button">
              <button type="submit" name="register">Register!</button>
              </div>
            </li>

        </ul>
    </form>
</body>
</html>
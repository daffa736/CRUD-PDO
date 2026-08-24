<?php

//koneksi dtbs
try{
    $conn = new PDO(
    "mysql:host=localhost;dbname=siswa",
    "root","" );

    $conn->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION );
}catch(PDOException $e){
    echo"koneksi ggal : " .$e->getMessage();
}






?>
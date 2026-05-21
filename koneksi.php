<?php

$host = "db";
$db   = "db_majujaya";
$user = "user_php";
$pass = "password_php";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8",
        $user,
        $pass
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch(PDOException $e){
    die("Koneksi gagal: " . $e->getMessage());
}
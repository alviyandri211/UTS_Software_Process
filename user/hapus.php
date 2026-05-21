<?php
session_start();
require '../koneksi.php';

if($_SESSION['role'] !== 'Admin'){

    die("Akses ditolak!");

}

$id = $_GET['id'];

// cegah hapus diri sendiri

if($id == $_SESSION['id_user']){

    die("
    Tidak bisa menghapus akun
    yang sedang login!
    ");

}

// cek transaksi

$cek = $pdo->prepare("
    SELECT * FROM t_penjualan
    WHERE id_user=?
");

$cek->execute([$id]);

if($cek->rowCount() > 0){

    die("
    User tidak bisa dihapus
    karena masih memiliki
    riwayat transaksi.
    ");

}

// hapus user

$hapus = $pdo->prepare("
    DELETE FROM m_user
    WHERE id_user=?
");

$hapus->execute([$id]);

header("Location:index.php");
exit;
?>
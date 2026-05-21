<?php
session_start();
require '../koneksi.php';

if($_SESSION['role'] !== 'Admin'){

    die("Akses ditolak!");

}

$id = $_GET['id'];

// cek transaksi

$cek = $pdo->prepare("
    SELECT * FROM t_penjualan_detail
    WHERE id_produk=?
");

$cek->execute([$id]);

if($cek->rowCount() > 0){

    die("
    Produk tidak bisa dihapus
    karena sudah pernah
    digunakan dalam transaksi.
    ");

}

// hapus log stok dulu

$hapusLog = $pdo->prepare("
    DELETE FROM t_log_stok
    WHERE id_produk=?
");

$hapusLog->execute([$id]);

// hapus produk

$hapusProduk = $pdo->prepare("
    DELETE FROM m_produk
    WHERE id_produk=?
");

$hapusProduk->execute([$id]);

header("Location:index.php");
exit;
?>
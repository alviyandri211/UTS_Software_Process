<?php
session_start();
require '../koneksi.php';

$id_produk = $_POST['id_produk'];
$qty = $_POST['qty'];

// validasi qty

if($qty <= 0){

    die("Qty harus lebih dari 0");

}

// ambil produk

$query = $pdo->prepare("
    SELECT * FROM m_produk
    WHERE id_produk=?
");

$query->execute([$id_produk]);

$produk = $query->fetch();

if(!$produk){

    die("Produk tidak ditemukan");

}

// cek stok

if($qty > $produk['stok']){

    die("
    Stok
    {$produk['nama_produk']}
    tidak mencukupi
    untuk transaksi ini.
    ");

}

// subtotal

$subtotal = $produk['harga_jual'] * $qty;

// simpan cart

$_SESSION['cart'][] = [

    'id_produk' => $produk['id_produk'],
    'nama_produk' => $produk['nama_produk'],
    'harga' => $produk['harga_jual'],
    'qty' => $qty,
    'subtotal' => $subtotal

];

header("Location:index.php");
exit;
?>
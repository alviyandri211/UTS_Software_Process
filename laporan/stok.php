<?php
session_start();
require '../koneksi.php';

// =========================
// CEK LOGIN ADMIN
// =========================
if($_SESSION['role'] !== 'Admin'){
    die("Akses ditolak!");
}

// =========================
// QUERY LOG STOK
// =========================
$query = $pdo->query("
    SELECT
        t_log_stok.*,
        m_produk.nama_produk

    FROM t_log_stok

    INNER JOIN m_produk
    ON t_log_stok.id_produk = m_produk.id_produk

    ORDER BY t_log_stok.waktu_log DESC
");

$data = $query->fetchAll();
?>

<!DOCTYPE html>
<html>

<head>

<title>Laporan Mutasi Stok</title>

<style>

body{
    font-family: Arial;
    margin: 30px;
    background: #f5f5f5;
}

.card{
    background: white;
    padding: 20px;
    border-radius: 10px;
}

table{
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

table tr th,
table tr td{
    border: 1px solid #ccc;
    padding: 10px;
    text-align: center;
}

table tr th{
    background: #2c3e50;
    color: white;
}

.masuk{
    color: green;
    font-weight: bold;
}

.keluar{
    color: red;
    font-weight: bold;
}

h2{
    margin-bottom: 20px;
}

</style>

</head>

<body>

<div class="card">

<h2>LAPORAN MUTASI STOK</h2>

<table>

<tr>

<th>No</th>
<th>Nama Produk</th>
<th>Jumlah</th>
<th>Tipe</th>
<th>Keterangan</th>
<th>Waktu</th>

</tr>

<?php
$no = 1;

foreach($data as $row):
?>

<tr>

<td>
<?= $no++; ?>
</td>

<td>
<?= $row['nama_produk']; ?>
</td>

<td>
<?= $row['jumlah']; ?>
</td>

<td>

<?php if($row['tipe'] == 'Masuk'){ ?>

<span class="masuk">
MASUK
</span>

<?php } else { ?>

<span class="keluar">
KELUAR
</span>

<?php } ?>

</td>

<td>
<?= $row['keterangan']; ?>
</td>

<td>
<?= $row['waktu_log']; ?>
</td>

</tr>

<?php endforeach; ?>

<?php if(count($data) == 0){ ?>

<tr>

<td colspan="6">
Belum ada data log stok
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>
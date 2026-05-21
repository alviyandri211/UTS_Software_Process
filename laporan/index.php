<?php
session_start();
require '../koneksi.php';

date_default_timezone_set('Asia/Jakarta');

if(!isset($_SESSION['username'])){
    header("Location: ../index.php");
    exit;
}

if($_SESSION['role'] !== 'Admin'){
    die("Akses ditolak!");
}

/* =========================
HAPUS TRANSAKSI
========================= */

if(isset($_GET['hapus'])){

    $id = $_GET['hapus'];

    $pdo->beginTransaction();

    try{

        $detail = $pdo->prepare("
            SELECT * FROM t_penjualan_detail
            WHERE id_penjualan=?
        ");

        $detail->execute([$id]);
        $details = $detail->fetchAll();

        foreach($details as $d){

            $update = $pdo->prepare("
                UPDATE m_produk
                SET stok = stok + ?
                WHERE id_produk=?
            ");

            $update->execute([
                $d['qty'],
                $d['id_produk']
            ]);
        }

        $pdo->prepare("
            DELETE FROM t_penjualan_detail
            WHERE id_penjualan=?
        ")->execute([$id]);

        $pdo->prepare("
            DELETE FROM t_penjualan
            WHERE id_penjualan=?
        ")->execute([$id]);

        $pdo->commit();

        echo "<script>
        alert('Transaksi berhasil dihapus!');
        window.location='index.php';
        </script>";

        exit;

    }catch(Exception $e){

        $pdo->rollBack();

        echo "<script>
        alert('".$e->getMessage()."');
        window.location='index.php';
        </script>";

        exit;
    }
}

/* =========================
DATA PENJUALAN
========================= */

$penjualan = $pdo->query("
    SELECT t_penjualan.*, m_user.username
    FROM t_penjualan
    INNER JOIN m_user ON t_penjualan.id_user = m_user.id_user
    ORDER BY t_penjualan.tgl_transaksi DESC
")->fetchAll();

/* =========================
BEST SELLER
========================= */

$bestseller = $pdo->query("
    SELECT m_produk.nama_produk,
    SUM(t_penjualan_detail.qty) as total_terjual
    FROM t_penjualan_detail
    INNER JOIN m_produk ON t_penjualan_detail.id_produk = m_produk.id_produk
    GROUP BY t_penjualan_detail.id_produk
    ORDER BY total_terjual DESC
    LIMIT 5
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laporan Penjualan</title>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet"/>

<style>

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

body{
    min-height:100vh;
    background: linear-gradient(-45deg,#e0f2fe,#f0f9ff,#dbeafe,#ffffff);
    background-size:400% 400%;
    animation:bgMove 10s ease infinite;
    padding:25px;
}

@keyframes bgMove{
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

.container{
    width:95%;
    margin:auto;
}

/* BACK BUTTON */
.back-btn{
    display:inline-block;
    margin-bottom:15px;

    padding:10px 14px;
    border-radius:10px;

    background:#0ea5e9;
    color:white;

    text-decoration:none;
    font-weight:500;

    transition:0.3s;
}

.back-btn:hover{
    transform:translateY(-3px);
    background:#0284c7;
}

/* TOPBAR */
.topbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;

    padding:25px;
    border-radius:18px;

    background:#ffffff;
    border:1px solid #e5e7eb;

    box-shadow:0 10px 25px rgba(0,0,0,0.05);

    margin-bottom:20px;

    animation: slideDown 0.6s ease;
}

@keyframes slideDown{
    from{transform:translateY(-30px); opacity:0;}
    to{transform:translateY(0); opacity:1;}
}

.topbar h1{
    font-size:26px;
    color:#0284c7;
}

.jam{
    color:#64748b;
}

/* CARD */
.card{
    background:#ffffff;
    border:1px solid #e5e7eb;

    border-radius:18px;
    padding:25px;

    margin-bottom:25px;

    box-shadow:0 10px 25px rgba(0,0,0,0.05);

    animation: fadeIn 0.7s ease;
}

@keyframes fadeIn{
    from{opacity:0; transform:scale(0.97);}
    to{opacity:1; transform:scale(1);}
}

.card h2{
    color:#0ea5e9;
    margin-bottom:15px;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
}

table th{
    background:#0ea5e9;
    color:white;
    padding:14px;
}

table td{
    padding:14px;
    text-align:center;
    border-bottom:1px solid #e5e7eb;
    transition:0.3s;
}

table tr:hover td{
    background:#f0f9ff;
}

/* TEXT */
.total{
    color:#16a34a;
    font-weight:600;
}

.best{
    color:#0284c7;
    font-weight:600;
}

.kosong{
    color:#ef4444;
    font-weight:600;
}

/* DELETE BUTTON */
.hapus{
    background:#ef4444;
    color:white;

    padding:8px 12px;
    border-radius:8px;

    text-decoration:none;
    font-weight:500;

    transition:0.3s;
}

.hapus:hover{
    transform:scale(1.05);
    background:#dc2626;
}

/* RESPONSIVE */
@media(max-width:768px){
    .topbar{
        flex-direction:column;
        gap:10px;
        text-align:center;
    }

    table{
        font-size:13px;
    }
}

</style>

</head>

<body>

<div class="container">

<a href="../dashboard.php" class="back-btn">
<i class="fa-solid fa-house"></i> Dashboard
</a>

<div class="topbar">

<h1><i class="fa-solid fa-chart-line"></i> Laporan Penjualan</h1>

<div class="jam">
<i class="fa-solid fa-clock"></i>
<?= date('d-m-Y H:i:s'); ?> WIB
</div>

</div>

<!-- BEST SELLER -->
<div class="card">

<h2><i class="fa-solid fa-fire"></i> Best Seller</h2>

<table>
<tr>
<th>Rank</th>
<th>Produk</th>
<th>Total</th>
</tr>

<?php $rank=1; foreach($bestseller as $best): ?>

<tr>
<td>#<?= $rank++; ?></td>
<td class="best"><?= $best['nama_produk']; ?></td>
<td><?= $best['total_terjual']; ?></td>
</tr>

<?php endforeach; ?>

<?php if(count($bestseller)==0){ ?>
<tr>
<td colspan="3" class="kosong">Belum ada data</td>
</tr>
<?php } ?>

</table>

</div>

<!-- TRANSAKSI -->
<div class="card">

<h2><i class="fa-solid fa-receipt"></i> Data Penjualan</h2>

<table>

<tr>
<th>No</th>
<th>Nota</th>
<th>Tanggal</th>
<th>Kasir</th>
<th>Total</th>
<th>Aksi</th>
</tr>

<?php $no=1; foreach($penjualan as $row): ?>

<tr>
<td><?= $no++; ?></td>
<td><?= $row['nomor_nota']; ?></td>
<td><?= date('d-m-Y H:i:s', strtotime($row['tgl_transaksi'])); ?></td>
<td><?= $row['username']; ?></td>
<td class="total">Rp <?= number_format($row['total_bayar']); ?></td>
<td>
<a href="?hapus=<?= $row['id_penjualan']; ?>"
class="hapus"
onclick="return confirm('Yakin hapus?')">
Hapus
</a>
</td>
</tr>

<?php endforeach; ?>

<?php if(count($penjualan)==0){ ?>
<tr>
<td colspan="6" class="kosong">Belum ada transaksi</td>
</tr>
<?php } ?>

</table>

</div>

</div>

</body>
</html>
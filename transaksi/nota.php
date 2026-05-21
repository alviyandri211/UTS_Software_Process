<?php
session_start();
require '../koneksi.php';

if (!isset($_GET['nota'])) {
    die("Nota tidak ditemukan!");
}

$nomor_nota = $_GET['nota'];

// ==========================
// HEADER PENJUALAN
// ==========================

$query = $pdo->prepare("
    SELECT t_penjualan.*, m_user.username
    FROM t_penjualan
    JOIN m_user ON t_penjualan.id_user = m_user.id_user
    WHERE nomor_nota = ?
");

$query->execute([$nomor_nota]);

$penjualan = $query->fetch();

if (!$penjualan) {
    die("Data penjualan tidak ditemukan!");
}

// ==========================
// DETAIL PENJUALAN
// ==========================

$detail = $pdo->prepare("
    SELECT t_penjualan_detail.*, m_produk.nama_produk
    FROM t_penjualan_detail
    JOIN m_produk ON t_penjualan_detail.id_produk = m_produk.id_produk
    WHERE id_penjualan = ?
");

$detail->execute([$penjualan['id_penjualan']]);

$items = $detail->fetchAll();

// ==========================
// SAFE CAST
// ==========================

$uang_bayar = (float) ($penjualan['uang_bayar'] ?? 0);

$total_bayar = (float) ($penjualan['total_bayar'] ?? 0);

$kembalian = $uang_bayar - $total_bayar;

if ($kembalian < 0){
    $kembalian = 0;
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Nota Penjualan</title>

<link
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
rel="stylesheet"
/>

<style>

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{

    min-height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;

    padding:20px;

    overflow-x:hidden;

    background: linear-gradient(-45deg,#e0f2fe,#f0f9ff,#dbeafe,#ffffff);
    background-size:400% 400%;

    animation:bgMove 10s ease infinite;
}

@keyframes bgMove{

    0%{
        background-position:0% 50%;
    }

    50%{
        background-position:100% 50%;
    }

    100%{
        background-position:0% 50%;
    }

}

/* FLOAT BG */

.circle{
    position:absolute;
    border-radius:50%;
    background:rgba(14,165,233,0.12);
    animation:float 6s infinite ease-in-out;
}

.circle1{
    width:220px;
    height:220px;

    top:-60px;
    left:-60px;
}

.circle2{
    width:160px;
    height:160px;

    bottom:-40px;
    right:-40px;

    animation-delay:2s;
}

@keyframes float{

    0%,100%{
        transform:translateY(0);
    }

    50%{
        transform:translateY(-20px);
    }

}

/* CARD */

.card{

    position:relative;
    z-index:2;

    width:100%;
    max-width:500px;

    background:rgba(255,255,255,0.9);

    backdrop-filter:blur(12px);

    border-radius:24px;

    padding:25px;

    box-shadow:0 15px 35px rgba(14,165,233,0.15);

    animation:popIn 0.7s ease;
}

@keyframes popIn{

    from{
        opacity:0;
        transform:scale(0.85);
    }

    to{
        opacity:1;
        transform:scale(1);
    }

}

/* HEADER */

.logo{

    width:80px;
    height:80px;

    margin:auto;
    margin-bottom:15px;

    border-radius:50%;

    display:flex;
    justify-content:center;
    align-items:center;

    background:linear-gradient(135deg,#0ea5e9,#2563eb);

    color:white;

    font-size:34px;

    box-shadow:0 10px 25px rgba(14,165,233,0.35);

    animation:bounce 1.6s infinite;
}

@keyframes bounce{

    0%,100%{
        transform:translateY(0);
    }

    50%{
        transform:translateY(-8px);
    }

}

h1{
    text-align:center;
    color:#0284c7;
    font-size:34px;
    margin-bottom:5px;
}

.sub{
    text-align:center;
    color:#64748b;
    margin-bottom:20px;
}

/* INFO */

.info{

    background:#f8fafc;

    border-radius:18px;

    padding:16px;

    margin-bottom:20px;
}

.info-item{

    display:flex;
    justify-content:space-between;

    gap:10px;

    padding:10px 0;

    border-bottom:1px dashed #cbd5e1;
}

.info-item:last-child{
    border:none;
}

.label{
    color:#64748b;
    font-weight:500;
}

.value{
    color:#0f172a;
    font-weight:600;
    text-align:right;
}

/* TABLE */

.table-box{

    margin-top:15px;
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th{

    background:#0ea5e9;
    color:white;

    padding:12px;

    font-size:14px;
}

table td{

    padding:12px;

    text-align:center;

    border-bottom:1px solid #e2e8f0;

    font-size:14px;
}

table tr:hover td{
    background:#f0f9ff;
}

/* TOTAL */

.total-box{

    background:#f8fafc;

    margin-top:20px;

    border-radius:18px;

    padding:16px;
}

.total-item{

    display:flex;
    justify-content:space-between;

    padding:10px 0;

    border-bottom:1px dashed #cbd5e1;
}

.total-item:last-child{
    border:none;
}

.green{
    color:#16a34a;
}

/* FOOTER */

.footer{

    text-align:center;

    margin-top:20px;

    color:#64748b;

    font-size:14px;
}

/* BUTTON */

.btn-group{

    display:grid;
    grid-template-columns:1fr 1fr;

    gap:12px;

    margin-top:20px;
}

.btn{

    text-decoration:none;
    text-align:center;

    padding:13px;

    border-radius:14px;

    font-weight:600;

    transition:0.3s;
}

.btn-primary{

    background:linear-gradient(135deg,#0ea5e9,#3b82f6);
    color:white;
}

.btn-primary:hover{

    transform:translateY(-3px);

    box-shadow:0 10px 20px rgba(14,165,233,0.3);
}

.btn-secondary{

    background:#e2e8f0;
    color:#0f172a;
}

.btn-secondary:hover{

    background:#cbd5e1;

    transform:translateY(-3px);
}

/* PRINT */

@media print{

    body{
        background:white;
        padding:0;
    }

    .circle,
    .btn-group{
        display:none;
    }

    .card{

        box-shadow:none;

        max-width:100%;

        border-radius:0;
    }

}

/* MOBILE */

@media(max-width:600px){

    .card{
        padding:20px;
    }

    h1{
        font-size:28px;
    }

    table th,
    table td{
        font-size:12px;
        padding:8px;
    }

    .btn-group{
        grid-template-columns:1fr;
    }

}

</style>

</head>

<body>

<!-- FLOAT -->

<div class="circle circle1"></div>
<div class="circle circle2"></div>

<!-- CARD -->

<div class="card">

    <!-- LOGO -->

    <div class="logo">
        <i class="fa-solid fa-receipt"></i>
    </div>

    <!-- TITLE -->

    <h1>NOTA PENJUALAN</h1>

    <p class="sub">
        Detail transaksi pembelian pelanggan
    </p>

    <!-- INFO -->

    <div class="info">

        <div class="info-item">
            <div class="label">Nomor Nota</div>
            <div class="value">
                <?= htmlspecialchars($penjualan['nomor_nota']); ?>
            </div>
        </div>

        <div class="info-item">
            <div class="label">Kasir</div>
            <div class="value">
                <?= htmlspecialchars($penjualan['username']); ?>
            </div>
        </div>

        <div class="info-item">
            <div class="label">Tanggal</div>
            <div class="value">
                <?= date('d-m-Y H:i', strtotime($penjualan['tgl_transaksi'])); ?>
            </div>
        </div>

    </div>

    <!-- TABLE -->

    <div class="table-box">

        <table>

            <tr>
                <th>Produk</th>
                <th>Qty</th>
                <th>Subtotal</th>
            </tr>

            <?php foreach ($items as $item): ?>

            <tr>

                <td>
                    <?= htmlspecialchars($item['nama_produk']); ?>
                </td>

                <td>
                    <?= $item['qty']; ?>
                </td>

                <td>
                    Rp <?= number_format($item['subtotal'],0,',','.'); ?>
                </td>

            </tr>

            <?php endforeach; ?>

        </table>

    </div>

    <!-- TOTAL -->

    <div class="total-box">

        <div class="total-item">

            <div class="label">Total Belanja</div>

            <div class="value">
                Rp <?= number_format($total_bayar,0,',','.'); ?>
            </div>

        </div>

        <div class="total-item">

            <div class="label">Uang Bayar</div>

            <div class="value">
                Rp <?= number_format($uang_bayar,0,',','.'); ?>
            </div>

        </div>

        <div class="total-item">

            <div class="label"><b>Kembalian</b></div>

            <div class="value green">
                <b>
                Rp <?= number_format($kembalian,0,',','.'); ?>
                </b>
            </div>

        </div>

    </div>

    <!-- FOOTER -->

    <div class="footer">

        <p>
            <b>Terima Kasih 🙏</b>
        </p>

        <p>
            Barang yang sudah dibeli tidak dapat dikembalikan
        </p>

    </div>

    <!-- BUTTON -->

    <div class="btn-group">

        <a
        href="#"
        onclick="window.print()"
        class="btn btn-primary">

            <i class="fa-solid fa-print"></i>
            Print Nota

        </a>

        <a
        href="index.php"
        class="btn btn-secondary">

            <i class="fa-solid fa-cart-shopping"></i>
            Transaksi Lagi

        </a>

    </div>

</div>

</body>
</html>
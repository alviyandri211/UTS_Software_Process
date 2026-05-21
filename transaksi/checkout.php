<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require '../koneksi.php';

// ==========================
// TIMEZONE
// ==========================

date_default_timezone_set('Asia/Jakarta');

// ==========================
// CEK LOGIN
// ==========================

if(!isset($_SESSION['username'])){

    header("Location: ../index.php");
    exit;

}

// ==========================
// CEK CART
// ==========================

if(empty($_SESSION['cart'])){

    echo "
    <script>
    alert('Cart masih kosong!');
    window.location='index.php';
    </script>
    ";

    exit;

}

// ==========================
// TOTAL BELANJA
// ==========================

$total_bayar = 0;

foreach($_SESSION['cart'] as $cart){

    $subtotal = $cart['harga'] * $cart['qty'];

    $total_bayar += $subtotal;

}

// ==========================
// UANG BAYAR
// ==========================

$uang_bayar = $_POST['bayar'] ?? 0;

// ==========================
// VALIDASI
// ==========================

if($uang_bayar < $total_bayar){

    echo "
    <script>
    alert('Uang bayar kurang!');
    window.location='index.php';
    </script>
    ";

    exit;

}

// ==========================
// HITUNG KEMBALIAN
// ==========================

$kembalian = $uang_bayar - $total_bayar;

// ==========================
// NOMOR NOTA
// ==========================

$nomor_nota = "PJN-" . date("YmdHis");

// ==========================
// TANGGAL
// ==========================

$tanggal = date('Y-m-d H:i:s');

// ==========================
// TRANSACTION
// ==========================

$pdo->beginTransaction();

try{

    // ==========================
    // INSERT HEADER
    // ==========================

    $query = $pdo->prepare("
        INSERT INTO t_penjualan
        (
            nomor_nota,
            tgl_transaksi,
            total_bayar,
            uang_bayar,
            id_user
        )
        VALUES
        (
            ?,
            ?,
            ?,
            ?,
            ?
        )
    ");

    $query->execute([

        $nomor_nota,
        $tanggal,
        $total_bayar,
        $uang_bayar,
        $_SESSION['id_user']

    ]);

    // ==========================
    // AMBIL ID PENJUALAN
    // ==========================

    $id_penjualan = $pdo->lastInsertId();

    // ==========================
    // LOOP CART
    // ==========================

    foreach($_SESSION['cart'] as $cart){

        $id_produk = $cart['id_produk'];
        $qty = $cart['qty'];
        $harga = $cart['harga'];

        $subtotal = $harga * $qty;

        // ==========================
        // CEK STOK
        // ==========================

        $cek = $pdo->prepare("
            SELECT * FROM m_produk
            WHERE id_produk=?
        ");

        $cek->execute([$id_produk]);

        $produk = $cek->fetch();

        if($produk['stok'] < $qty){

            throw new Exception(
                "Stok ".$produk['nama_produk']." tidak cukup!"
            );

        }

        // ==========================
        // INSERT DETAIL
        // ==========================

        $detail = $pdo->prepare("
            INSERT INTO t_penjualan_detail
            (
                id_penjualan,
                id_produk,
                qty,
                subtotal
            )
            VALUES (?, ?, ?, ?)
        ");

        $detail->execute([

            $id_penjualan,
            $id_produk,
            $qty,
            $subtotal

        ]);

        // ==========================
        // UPDATE STOK
        // ==========================

        $update = $pdo->prepare("
            UPDATE m_produk
            SET stok = stok - ?
            WHERE id_produk=?
        ");

        $update->execute([

            $qty,
            $id_produk

        ]);

        // ==========================
        // LOG STOK
        // ==========================

        $log = $pdo->prepare("
            INSERT INTO t_log_stok
            (
                id_produk,
                jumlah,
                tipe,
                keterangan
            )
            VALUES (?, ?, 'Keluar', ?)
        ");

        $keterangan = "Penjualan Nota ".$nomor_nota;

        $log->execute([

            $id_produk,
            $qty,
            $keterangan

        ]);

    }

    // ==========================
    // COMMIT
    // ==========================

    $pdo->commit();

    unset($_SESSION['cart']);

}catch(Exception $e){

    $pdo->rollBack();

    die("
    <script>
    alert('".$e->getMessage()."');
    window.location='index.php';
    </script>
    ");

}

?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Checkout Berhasil</title>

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

    overflow:hidden;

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

/* FLOATING BG */

.circle{
    position:absolute;
    border-radius:50%;
    background:rgba(14,165,233,0.12);
    filter:blur(5px);
    animation:float 6s infinite ease-in-out;
}

.circle1{
    width:220px;
    height:220px;
    top:-50px;
    left:-50px;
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

.success-card{

    position:relative;
    z-index:2;

    width:100%;
    max-width:470px;

    background:rgba(255,255,255,0.88);
    backdrop-filter:blur(12px);

    border-radius:24px;

    padding:25px;

    box-shadow:0 15px 30px rgba(14,165,233,0.15);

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

/* ICON */

.icon-success{

    width:80px;
    height:80px;

    margin:auto;
    margin-bottom:18px;

    border-radius:50%;

    display:flex;
    justify-content:center;
    align-items:center;

    background:linear-gradient(135deg,#22c55e,#16a34a);

    color:white;

    font-size:35px;

    box-shadow:0 10px 25px rgba(34,197,94,0.35);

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

/* TITLE */

h1{
    text-align:center;
    color:#0284c7;

    font-size:38px;

    margin-bottom:8px;
}

.sub{
    text-align:center;
    color:#64748b;

    margin-bottom:22px;
}

/* DETAIL */

.detail{

    background:#f8fafc;

    border-radius:18px;

    padding:16px;

    margin-bottom:20px;
}

.item{

    display:flex;
    justify-content:space-between;

    gap:10px;

    padding:12px 0;

    border-bottom:1px dashed #cbd5e1;
}

.item:last-child{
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

/* BUTTON */

.btn-group{

    display:grid;
    grid-template-columns:1fr 1fr;

    gap:12px;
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

/* RESPONSIVE */

@media(max-width:600px){

    .success-card{
        padding:20px;
    }

    h1{
        font-size:30px;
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

<div class="success-card">

    <!-- ICON -->

    <div class="icon-success">
        <i class="fa-solid fa-check"></i>
    </div>

    <!-- TITLE -->

    <h1>TRANSAKSI BERHASIL</h1>

    <p class="sub">
        Data transaksi berhasil diproses dan disimpan
    </p>

    <!-- DETAIL -->

    <div class="detail">

        <div class="item">
            <div class="label">No Nota</div>
            <div class="value">
                <?= $nomor_nota; ?>
            </div>
        </div>

        <div class="item">
            <div class="label">Tanggal</div>
            <div class="value">
                <?= $tanggal; ?>
            </div>
        </div>

        <div class="item">
            <div class="label">Total Belanja</div>
            <div class="value">
                Rp <?= number_format($total_bayar); ?>
            </div>
        </div>

        <div class="item">
            <div class="label">Uang Bayar</div>
            <div class="value">
                Rp <?= number_format($uang_bayar); ?>
            </div>
        </div>

        <div class="item">
            <div class="label">Kembalian</div>
            <div class="value" style="color:#16a34a;">
                Rp <?= number_format($kembalian); ?>
            </div>
        </div>

    </div>

    <!-- BUTTON -->

    <div class="btn-group">

        <a
        href="nota.php?nota=<?= $nomor_nota; ?>"
        class="btn btn-primary">

            <i class="fa-solid fa-receipt"></i>
            Lihat Nota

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
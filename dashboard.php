<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard SI-KASIR</title>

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
    background: linear-gradient(-45deg, #e0f2fe, #f0f9ff, #dbeafe, #f8fafc);
    background-size: 400% 400%;
    animation: gradientMove 10s ease infinite;
    color:#0f172a;
}

/* ANIMATED BACKGROUND */
@keyframes gradientMove{
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

/* NAVBAR */
.navbar{
    width:100%;
    padding:18px 40px;

    display:flex;
    justify-content:space-between;
    align-items:center;

    background: rgba(255,255,255,0.7);
    backdrop-filter: blur(15px);

    border-bottom:1px solid #e5e7eb;

    position:sticky;
    top:0;
    z-index:1000;

    animation: slideDown 0.6s ease;
}

@keyframes slideDown{
    from{transform:translateY(-100%); opacity:0;}
    to{transform:translateY(0); opacity:1;}
}

.logo{
    font-size:20px;
    font-weight:700;
    color:#0284c7;

    display:flex;
    align-items:center;
    gap:10px;

    animation: glowText 2s infinite alternate;
}

@keyframes glowText{
    from{text-shadow:0 0 5px #38bdf8;}
    to{text-shadow:0 0 15px #0ea5e9;}
}

.logout{
    text-decoration:none;
    padding:10px 16px;
    border-radius:12px;

    background: linear-gradient(135deg,#0ea5e9,#3b82f6);
    color:white;

    font-weight:500;

    transition:0.3s;

    box-shadow:0 5px 15px rgba(14,165,233,0.3);
}

.logout:hover{
    transform:scale(1.08) rotate(-1deg);
    box-shadow:0 10px 25px rgba(14,165,233,0.5);
}

/* CONTAINER */
.container{
    max-width:1100px;
    margin:auto;
    padding:40px 20px;
}

/* WELCOME BOX */
.welcome-box{
    background:#ffffff;
    padding:30px;
    border-radius:20px;

    box-shadow:0 10px 30px rgba(0,0,0,0.06);

    border:1px solid #e5e7eb;

    margin-bottom:30px;

    animation: popIn 0.7s ease;
    position:relative;
    overflow:hidden;
}

@keyframes popIn{
    from{transform:scale(0.9); opacity:0;}
    to{transform:scale(1); opacity:1;}
}

/* floating light effect */
.welcome-box::before{
    content:'';
    position:absolute;
    width:200px;
    height:200px;
    background:rgba(14,165,233,0.1);
    border-radius:50%;
    top:-80px;
    right:-80px;
    animation: float 6s ease-in-out infinite;
}

@keyframes float{
    0%,100%{transform:translateY(0);}
    50%{transform:translateY(20px);}
}

.welcome-box h1{
    font-size:28px;
    margin-bottom:8px;
}

.welcome-box p{
    color:#64748b;
}

/* ROLE BADGE */
.role{
    display:inline-block;
    margin-top:12px;

    padding:8px 14px;
    border-radius:999px;

    background:#e0f2fe;
    color:#0284c7;

    font-weight:600;

    animation: pulse 2s infinite;
}

@keyframes pulse{
    0%{box-shadow:0 0 0 0 rgba(14,165,233,0.4);}
    70%{box-shadow:0 0 0 10px rgba(14,165,233,0);}
    100%{box-shadow:0 0 0 0 rgba(14,165,233,0);}
}

/* GRID */
.menu-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
    gap:20px;
}

/* CARD */
.card{
    text-decoration:none;
    background:#ffffff;

    border:1px solid #e5e7eb;
    border-radius:18px;

    padding:22px;

    transition:0.4s;

    box-shadow:0 5px 15px rgba(0,0,0,0.04);

    position:relative;
    overflow:hidden;

    animation: fadeUp 0.8s ease;
}

@keyframes fadeUp{
    from{transform:translateY(30px); opacity:0;}
    to{transform:translateY(0); opacity:1;}
}

.card:hover{
    transform:translateY(-12px) scale(1.03);
    box-shadow:0 20px 40px rgba(14,165,233,0.15);
    border-color:#0ea5e9;
}

/* glowing line animation */
.card::after{
    content:'';
    position:absolute;
    width:100%;
    height:3px;
    bottom:0;
    left:-100%;
    background:linear-gradient(90deg,transparent,#0ea5e9,transparent);
    transition:0.5s;
}

.card:hover::after{
    left:100%;
}

/* ICON */
.icon{
    width:55px;
    height:55px;

    display:flex;
    justify-content:center;
    align-items:center;

    border-radius:14px;

    margin-bottom:15px;

    font-size:20px;

    color:white;

    animation: bounce 2s infinite;
}

@keyframes bounce{
    0%,100%{transform:translateY(0);}
    50%{transform:translateY(-5px);}
}

.blue{background:#0ea5e9;}
.green{background:#22c55e;}
.orange{background:#f59e0b;}
.purple{background:#a855f7;}

/* TEXT */
.card h3{
    font-size:18px;
    margin-bottom:6px;
}

.card p{
    font-size:13px;
    color:#64748b;
    line-height:1.5;
}

/* FOOTER */
.footer{
    text-align:center;
    margin-top:40px;
    color:#94a3b8;
    font-size:13px;

    animation: fadeUp 1s ease;
}

/* RESPONSIVE */
@media(max-width:768px){
    .navbar{
        padding:15px 20px;
    }

    .welcome-box h1{
        font-size:22px;
    }
}

</style>

</head>

<body>

<div class="navbar">

    <div class="logo">
        <i class="fa-solid fa-cash-register"></i>
        SI-KASIR
    </div>

    <a href="logout.php" class="logout">
        <i class="fa-solid fa-right-from-bracket"></i>
        Logout
    </a>

</div>

<div class="container">

    <div class="welcome-box">

        <h1>Selamat Datang, <?= $_SESSION['username']; ?></h1>

        <p>Sistem Kasir Modern - Fast, Clean, Animated UI</p>

        <div class="role">
            Role: <?= $_SESSION['role']; ?>
        </div>

    </div>

    <div class="menu-grid">

        <?php if($_SESSION['role'] == 'Admin'){ ?>

        <a href="produk/index.php" class="card">
            <div class="icon blue"><i class="fa-solid fa-box"></i></div>
            <h3>Kelola Produk</h3>
            <p>Tambah, edit, hapus dan atur stok produk.</p>
        </a>

        <a href="laporan/index.php" class="card">
            <div class="icon green"><i class="fa-solid fa-chart-line"></i></div>
            <h3>Laporan Penjualan</h3>
            <p>Analisa transaksi dan performa penjualan.</p>
        </a>

        <a href="user/index.php" class="card">
            <div class="icon orange"><i class="fa-solid fa-users"></i></div>
            <h3>Manajemen User</h3>
            <p>Kelola admin dan kasir dengan mudah.</p>
        </a>

        <?php } ?>

        <?php if($_SESSION['role'] == 'Kasir'){ ?>

        <a href="transaksi/index.php" class="card">
            <div class="icon purple"><i class="fa-solid fa-cart-shopping"></i></div>
            <h3>Transaksi Kasir</h3>
            <p>Proses penjualan cepat dan mudah.</p>
        </a>

        <?php } ?>

    </div>

    <div class="footer">
        © <?= date('Y'); ?> SI-KASIR Created by Cristian Ari
    </div>

</div>

</body>
</html>
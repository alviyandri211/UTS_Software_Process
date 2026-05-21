<?php
session_start();
require '../koneksi.php';

if($_SESSION['role'] !== 'Admin'){
    die("Akses ditolak!");
}

$error = "";

if(isset($_POST['simpan'])){

    $nama = trim($_POST['nama_produk']);
    $harga = $_POST['harga_jual'];
    $stok = $_POST['stok'];

    // validasi
    if($nama == "" || $harga == "" || $stok == ""){
        $error = "Data produk tidak lengkap, semua kolom wajib diisi!";
    } elseif($harga < 0){
        $error = "Harga harus berupa angka positif!";
    } elseif($stok < 0){
        $error = "Stok tidak boleh negatif!";
    } else {

        // insert produk
        $query = $pdo->prepare("
            INSERT INTO m_produk (nama_produk,harga_jual,stok)
            VALUES(?,?,?)
        ");

        $query->execute([$nama,$harga,$stok]);

        $id_produk = $pdo->lastInsertId();

        // log stok awal
        $log = $pdo->prepare("
            INSERT INTO t_log_stok
            (id_produk,jumlah,tipe,keterangan)
            VALUES(?,?,?,?)
        ");

        $log->execute([
            $id_produk,
            $stok,
            'Masuk',
            'Stok Awal Produk'
        ]);

        header("Location:index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Produk</title>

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
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
}

@keyframes bgMove{
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

/* CARD */
.card{
    width:420px;
    background:#ffffff;
    border-radius:20px;

    padding:30px;

    box-shadow:0 15px 40px rgba(0,0,0,0.08);

    border:1px solid #e5e7eb;

    animation: pop 0.6s ease;
    position:relative;
    overflow:hidden;
}

@keyframes pop{
    from{transform:scale(0.9); opacity:0;}
    to{transform:scale(1); opacity:1;}
}

/* floating glow */
.card::before{
    content:'';
    position:absolute;
    width:180px;
    height:180px;
    background:rgba(14,165,233,0.15);
    border-radius:50%;
    top:-70px;
    right:-70px;
    animation: float 6s infinite ease-in-out;
}

@keyframes float{
    0%,100%{transform:translateY(0);}
    50%{transform:translateY(15px);}
}

/* TITLE */
h2{
    text-align:center;
    margin-bottom:20px;
    color:#0284c7;
}

/* INPUT */
input{
    width:100%;
    padding:12px 14px;
    margin-bottom:15px;

    border-radius:12px;
    border:1px solid #e5e7eb;

    outline:none;

    transition:0.3s;
}

input:focus{
    border-color:#0ea5e9;
    box-shadow:0 0 10px rgba(14,165,233,0.2);
}

/* BUTTON */
button{
    width:100%;
    padding:12px;

    border:none;
    border-radius:12px;

    background:linear-gradient(135deg,#0ea5e9,#3b82f6);
    color:white;

    font-weight:600;
    cursor:pointer;

    transition:0.3s;
}

button:hover{
    transform:scale(1.05);
    box-shadow:0 10px 25px rgba(14,165,233,0.3);
}

/* ERROR */
.error{
    margin-top:15px;
    color:#ef4444;
    font-size:13px;
    text-align:center;
}

/* BACK BUTTON */
.back{
    display:block;
    text-align:center;
    margin-top:15px;
    text-decoration:none;

    color:#64748b;
    font-size:13px;
}

.back:hover{
    color:#0ea5e9;
}

</style>

</head>

<body>

<div class="card">

    <h2><i class="fa-solid fa-box"></i> Tambah Produk</h2>

    <form method="POST">

        <input type="text" name="nama_produk" placeholder="Nama Produk">

        <input type="number" name="harga_jual" placeholder="Harga">

        <input type="number" name="stok" placeholder="Stok">

        <button type="submit" name="simpan">
            Simpan Produk
        </button>

    </form>

    <?php if($error != ""): ?>
        <div class="error">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <a href="index.php" class="back">
        ← Kembali ke Produk
    </a>

</div>

</body>
</html>
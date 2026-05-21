<?php
session_start();
require '../koneksi.php';

// ==========================
// CEK ROLE
// ==========================

if($_SESSION['role'] !== 'Admin'){

    die("Akses ditolak!");

}

// ==========================
// AMBIL DATA PRODUK
// ==========================

$id = $_GET['id'];

$query = $pdo->prepare("
    SELECT * FROM m_produk
    WHERE id_produk=?
");

$query->execute([$id]);

$data = $query->fetch();

if(!$data){

    die("Produk tidak ditemukan!");

}

$error = "";
$success = "";

// ==========================
// UPDATE
// ==========================

if(isset($_POST['update'])){

    $nama = trim($_POST['nama_produk']);

    $harga = $_POST['harga_jual'];

    $stok_baru = $_POST['stok'];

    $keterangan = trim($_POST['keterangan']);

    // VALIDASI

    if(
        $nama == ""
        ||
        $harga == ""
        ||
        $stok_baru == ""
    ){

        $error = "
        Semua data wajib diisi!
        ";

    } elseif($harga < 0){

        $error = "
        Harga tidak valid!
        ";

    } elseif($stok_baru < 0){

        $error = "
        Stok tidak boleh minus!
        ";

    } else {

        $stok_lama = $data['stok'];

        // ==========================
        // UPDATE PRODUK
        // ==========================

        $update = $pdo->prepare("
            UPDATE m_produk
            SET
                nama_produk=?,
                harga_jual=?,
                stok=?
            WHERE id_produk=?
        ");

        $update->execute([

            $nama,
            $harga,
            $stok_baru,
            $id

        ]);

        // ==========================
        // LOG STOK
        // ==========================

        if($stok_baru != $stok_lama){

            $selisih = $stok_baru - $stok_lama;

            $tipe = ($selisih > 0)
                ? 'Masuk'
                : 'Keluar';

            $jumlah = abs($selisih);

            $log = $pdo->prepare("
                INSERT INTO t_log_stok
                (
                    id_produk,
                    jumlah,
                    tipe,
                    keterangan
                )
                VALUES(?,?,?,?)
            ");

            $log->execute([

                $id,
                $jumlah,
                $tipe,
                $keterangan

            ]);

        }

        $success = "Produk berhasil diupdate!";

        // refresh data

        $query->execute([$id]);
        $data = $query->fetch();

    }

}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Edit Produk</title>

<link
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
rel="stylesheet"
/>

<style>

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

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

    padding:15px;

    overflow-y:auto;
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

/* FLOAT */

.circle{
    position:absolute;
    border-radius:50%;
    background:rgba(14,165,233,0.1);
    animation:float 6s infinite ease-in-out;
}

.circle1{
    width:150px;
    height:150px;
    top:-40px;
    left:-40px;
}

.circle2{
    width:100px;
    height:100px;
    bottom:-30px;
    right:-30px;
    animation-delay:2s;
}

@keyframes float{

    0%,100%{
        transform:translateY(0);
    }

    50%{
        transform:translateY(-15px);
    }

}

/* CARD */

.card{

    position:relative;
    z-index:2;

    width:100%;
    max-width:420px;

    max-height:95vh;
    overflow-y:auto;

    background:rgba(255,255,255,0.9);

    backdrop-filter:blur(10px);

    border-radius:22px;

    padding:22px;

    box-shadow:0 10px 25px rgba(14,165,233,0.12);

    animation:popIn 0.6s ease;
}

/* SCROLL */

.card::-webkit-scrollbar{
    width:6px;
}

.card::-webkit-scrollbar-thumb{
    background:#0ea5e9;
    border-radius:10px;
}

@keyframes popIn{

    from{
        opacity:0;
        transform:scale(0.9);
    }

    to{
        opacity:1;
        transform:scale(1);
    }

}

/* BACK */

.back{

    display:inline-block;

    margin-bottom:15px;

    text-decoration:none;

    color:#0284c7;

    font-size:14px;

    font-weight:600;

    transition:0.3s;
}

.back:hover{
    transform:translateX(-4px);
}

/* ICON */

.icon{

    width:65px;
    height:65px;

    margin:auto;
    margin-bottom:15px;

    border-radius:50%;

    display:flex;
    justify-content:center;
    align-items:center;

    background:linear-gradient(135deg,#0ea5e9,#2563eb);

    color:white;

    font-size:26px;

    box-shadow:0 8px 18px rgba(14,165,233,0.3);

    animation:bounce 1.6s infinite;
}

@keyframes bounce{

    0%,100%{
        transform:translateY(0);
    }

    50%{
        transform:translateY(-6px);
    }

}

/* TITLE */

h1{

    text-align:center;

    color:#0284c7;

    font-size:28px;

    margin-bottom:4px;
}

.sub{

    text-align:center;

    color:#64748b;

    margin-bottom:20px;

    font-size:13px;
}

/* ALERT */

.alert{

    padding:10px;

    border-radius:10px;

    margin-bottom:15px;

    text-align:center;

    font-size:13px;

    animation:fadeAlert 0.5s ease;
}

.error{
    background:#fee2e2;
    color:#dc2626;
}

.success{
    background:#dcfce7;
    color:#16a34a;
}

@keyframes fadeAlert{

    from{
        opacity:0;
        transform:translateY(-10px);
    }

    to{
        opacity:1;
        transform:translateY(0);
    }

}

/* FORM */

.form-group{
    margin-bottom:14px;
}

label{

    display:block;

    margin-bottom:6px;

    font-size:14px;

    color:#0f172a;

    font-weight:600;
}

input,
textarea{

    width:100%;

    padding:12px;

    border-radius:12px;

    border:1px solid #dbeafe;

    outline:none;

    background:#f8fafc;

    transition:0.3s;

    font-size:13px;
}

textarea{

    resize:none;

    height:80px;
}

input:focus,
textarea:focus{

    border-color:#0ea5e9;

    background:white;

    box-shadow:0 0 10px rgba(14,165,233,0.15);
}

/* BUTTON */

.btn{

    width:100%;

    padding:13px;

    border:none;

    border-radius:14px;

    background:linear-gradient(135deg,#0ea5e9,#2563eb);

    color:white;

    font-size:14px;

    font-weight:600;

    cursor:pointer;

    transition:0.3s;

    display:flex;
    justify-content:center;
    align-items:center;
    gap:10px;

    margin-top:5px;
}

.btn:hover{

    transform:translateY(-2px);

    box-shadow:0 8px 18px rgba(14,165,233,0.25);
}

.btn:active{
    transform:scale(0.98);
}

/* LOADING */

.loader{

    width:16px;
    height:16px;

    border:2px solid white;
    border-top:2px solid transparent;

    border-radius:50%;

    animation:spin 0.7s linear infinite;

    display:none;
}

@keyframes spin{

    from{
        transform:rotate(0deg);
    }

    to{
        transform:rotate(360deg);
    }

}

/* MOBILE */

@media(max-width:500px){

    .card{
        padding:18px;
    }

    h1{
        font-size:24px;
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

    <!-- BACK -->

    <a href="index.php" class="back">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali
    </a>

    <!-- ICON -->

    <div class="icon">
        <i class="fa-solid fa-box"></i>
    </div>

    <!-- TITLE -->

    <h1>Edit Produk</h1>

    <p class="sub">
        Update data produk & stok barang
    </p>

    <!-- ERROR -->

    <?php if($error != ""){ ?>

    <div class="alert error">
        <?= $error; ?>
    </div>

    <?php } ?>

    <!-- SUCCESS -->

    <?php if($success != ""){ ?>

    <div class="alert success">
        <?= $success; ?>
    </div>

    <?php } ?>

    <!-- FORM -->

    <form method="POST" id="formUpdate">

        <div class="form-group">

            <label>Nama Produk</label>

            <input
            type="text"
            name="nama_produk"
            value="<?= $data['nama_produk']; ?>"
            required>

        </div>

        <div class="form-group">

            <label>Harga Jual</label>

            <input
            type="number"
            name="harga_jual"
            value="<?= $data['harga_jual']; ?>"
            required>

        </div>

        <div class="form-group">

            <label>Stok Produk</label>

            <input
            type="number"
            name="stok"
            value="<?= $data['stok']; ?>"
            required>

        </div>

        <div class="form-group">

            <label>Keterangan</label>

            <textarea
            name="keterangan"
            placeholder="Contoh : Tambah stok gudang"></textarea>

        </div>

        <!-- BUTTON -->

        <button
        type="submit"
        name="update"
        class="btn"
        id="btnSave">

            <span id="btnText">

                <i class="fa-solid fa-floppy-disk"></i>

                Simpan Perubahan

            </span>

            <div class="loader" id="loader"></div>

        </button>

    </form>

</div>

<script>

// ==========================
// LOADING BUTTON
// ==========================

const form = document.getElementById("formUpdate");

const btnText = document.getElementById("btnText");

const loader = document.getElementById("loader");

form.addEventListener("submit", function(){

    btnText.innerHTML = "Menyimpan...";

    loader.style.display = "block";

});

</script>

</body>
</html>
<?php
session_start();
require '../koneksi.php';

if(!isset($_SESSION['username'])){
    header("Location: ../index.php");
    exit;
}

if($_SESSION['role'] !== 'Admin'){
    header("Location: ../dashboard.php");
    exit;
}

// SEARCH
$cari = "";

if(isset($_GET['cari'])){

    $cari = trim($_GET['cari']);

    $query = $pdo->prepare("
        SELECT * FROM m_produk
        WHERE nama_produk LIKE ?
        ORDER BY id_produk DESC
    ");

    $query->execute(["%$cari%"]);

} else {

    $query = $pdo->query("
        SELECT * FROM m_produk
        ORDER BY id_produk DESC
    ");
}

$produk = $query->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Produk</title>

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
    padding:30px;
    color:#0f172a;
}

@keyframes bgMove{
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

/* CONTAINER */
.container{
    width:95%;
    margin:auto;
}

/* HEADER */
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;

    padding:25px;
    border-radius:18px;

    background:#ffffff;
    border:1px solid #e5e7eb;

    box-shadow:0 10px 25px rgba(0,0,0,0.05);

    margin-bottom:25px;

    animation: slideDown 0.6s ease;
}

@keyframes slideDown{
    from{transform:translateY(-30px); opacity:0;}
    to{transform:translateY(0); opacity:1;}
}

.header h1{
    font-size:28px;
    color:#0284c7;
    display:flex;
    align-items:center;
    gap:10px;
}

.header i{
    color:#0ea5e9;
}

/* BUTTON */
.btn{
    text-decoration:none;
    padding:10px 14px;
    border-radius:10px;
    font-weight:500;
    color:white;
    transition:0.3s;
    display:inline-block;
}

.btn:hover{
    transform:translateY(-3px);
}

.tambah{
    background:linear-gradient(135deg,#22c55e,#16a34a);
}

.kembali{
    background:linear-gradient(135deg,#64748b,#334155);
    margin-right:10px;
}

/* CARD */
.card{
    background:#ffffff;
    border:1px solid #e5e7eb;
    border-radius:18px;

    padding:25px;

    box-shadow:0 10px 25px rgba(0,0,0,0.05);

    animation: fadeIn 0.8s ease;
}

@keyframes fadeIn{
    from{opacity:0; transform:scale(0.97);}
    to{opacity:1; transform:scale(1);}
}

/* SEARCH */
.search-box{
    margin-bottom:20px;
}

.search-box input{
    width:100%;
    padding:12px 14px;

    border-radius:12px;
    border:1px solid #e5e7eb;

    outline:none;

    transition:0.3s;
}

.search-box input:focus{
    border-color:#0ea5e9;
    box-shadow:0 0 10px rgba(14,165,233,0.2);
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    overflow:hidden;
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

    background:#ffffff;
    transition:0.3s;
}

table tr:hover td{
    background:#f0f9ff;
}

/* STOK */
.stok{
    background:#e0f2fe;
    color:#0284c7;
    padding:6px 10px;
    border-radius:20px;
    font-weight:500;
}

.stok-kritis td{
    background:#fff1f2 !important;
    color:#dc2626;
}

/* STATUS */
.badge{
    background:#ef4444;
    color:white;
    padding:6px 10px;
    border-radius:20px;
    font-size:12px;
}

.aman{
    background:#22c55e;
    color:white;
    padding:6px 10px;
    border-radius:20px;
    font-size:12px;
}

/* AKSI */
.aksi{
    display:flex;
    justify-content:center;
    gap:10px;
    flex-wrap:wrap;
}

.edit{
    background:#f59e0b;
}

.hapus{
    background:#ef4444;
}

.edit:hover, .hapus:hover{
    transform:scale(1.05);
}

/* EMPTY */
.empty{
    text-align:center;
    padding:20px;
    color:#64748b;
}

/* RESPONSIVE */
@media(max-width:768px){

    .header{
        flex-direction:column;
        gap:15px;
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

<div class="header">

<h1>
<i class="fa-solid fa-box"></i>
Kelola Produk
</h1>

<div>

<a href="../dashboard.php" class="btn kembali">
<i class="fa-solid fa-house"></i>
Dashboard
</a>

<a href="tambah.php" class="btn tambah">
<i class="fa-solid fa-plus"></i>
Tambah Produk
</a>

</div>

</div>

<div class="card">

<div class="search-box">

<form method="GET">

<input type="text"
name="cari"
placeholder="Cari produk..."
value="<?= $cari; ?>">

</form>

</div>

<table>

<tr>
<th>No</th>
<th>Nama</th>
<th>Harga</th>
<th>Stok</th>
<th>Status</th>
<th>Aksi</th>
</tr>

<?php
$no = 1;
foreach($produk as $p):
?>

<tr class="<?= ($p['stok'] < 5) ? 'stok-kritis' : ''; ?>">

<td><?= $no++; ?></td>
<td><?= $p['nama_produk']; ?></td>
<td>Rp <?= number_format($p['harga_jual']); ?></td>

<td>
<span class="stok"><?= $p['stok']; ?> pcs</span>
</td>

<td>

<?php if($p['stok'] < 5){ ?>
<span class="badge">Kritis</span>
<?php } else { ?>
<span class="aman">Aman</span>
<?php } ?>

</td>

<td>

<div class="aksi">

<a href="edit.php?id=<?= $p['id_produk']; ?>" class="btn edit">
<i class="fa-solid fa-pen"></i>
Edit
</a>

<a href="hapus.php?id=<?= $p['id_produk']; ?>"
class="btn hapus"
onclick="return confirm('Yakin hapus?')">

<i class="fa-solid fa-trash"></i>
Hapus
</a>

</div>

</td>

</tr>

<?php endforeach; ?>

<?php if(count($produk) == 0){ ?>
<tr>
<td colspan="6" class="empty">Belum ada produk</td>
</tr>
<?php } ?>

</table>

</div>

</div>

</body>
</html>
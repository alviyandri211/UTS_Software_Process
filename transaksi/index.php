<?php
session_start();
require '../koneksi.php';

if(!isset($_SESSION['username'])){
    header("Location: ../index.php");
    exit;
}

if($_SESSION['role'] !== 'Kasir'){
    header("Location: ../dashboard.php");
    exit;
}

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

$produk = $pdo->query("
    SELECT * FROM m_produk
    ORDER BY nama_produk ASC
")->fetchAll();

$total = 0;
foreach($_SESSION['cart'] as $item){
    $total += $item['subtotal'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Transaksi Kasir</title>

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
    padding:20px;
}

@keyframes bgMove{
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

/* BACK BUTTON */
.back{
    display:inline-block;
    margin-bottom:15px;

    background:#0ea5e9;
    color:white;

    padding:10px 14px;
    border-radius:10px;

    text-decoration:none;
    font-weight:500;

    transition:0.3s;
}

.back:hover{
    transform:translateY(-3px);
    background:#0284c7;
}

/* TITLE */
h1{
    color:#0284c7;
    margin-bottom:15px;
    animation: slideDown 0.6s ease;
}

@keyframes slideDown{
    from{opacity:0; transform:translateY(-20px);}
    to{opacity:1; transform:translateY(0);}
}

/* GRID */
.container{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}

/* CARD */
.card{
    background:#ffffff;
    border:1px solid #e5e7eb;

    border-radius:18px;
    padding:20px;

    box-shadow:0 10px 25px rgba(0,0,0,0.05);

    animation: fadeIn 0.7s ease;
}

@keyframes fadeIn{
    from{opacity:0; transform:scale(0.97);}
    to{opacity:1; transform:scale(1);}
}

h3{
    color:#0ea5e9;
    margin-bottom:10px;
}

/* INPUT */
input, select{
    width:100%;
    padding:12px;
    margin-top:10px;

    border-radius:12px;
    border:1px solid #e5e7eb;

    outline:none;

    transition:0.3s;
}

input:focus, select:focus{
    border-color:#0ea5e9;
    box-shadow:0 0 10px rgba(14,165,233,0.2);
}

/* BUTTON */
button{
    width:100%;
    padding:12px;

    margin-top:15px;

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

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:10px;
}

table th{
    background:#0ea5e9;
    color:white;
    padding:12px;
}

table td{
    padding:12px;
    text-align:center;
    border-bottom:1px solid #e5e7eb;
}

table tr:hover td{
    background:#f0f9ff;
}

/* DELETE */
.hapus{
    background:#ef4444;
    color:white;

    padding:6px 10px;
    border-radius:8px;

    text-decoration:none;
    font-size:12px;

    transition:0.3s;
}

.hapus:hover{
    transform:scale(1.1);
    background:#dc2626;
}

/* TOTAL */
.total{
    margin-top:15px;
    font-size:18px;
    font-weight:600;
    color:#16a34a;
}

/* EMPTY */
.empty{
    text-align:center;
    color:#64748b;
    padding:15px;
}

/* RESPONSIVE */
@media(max-width:900px){
    .container{
        grid-template-columns:1fr;
    }
}

</style>

</head>

<body>

<a href="../dashboard.php" class="back">
<i class="fa-solid fa-house"></i> Dashboard
</a>

<h1><i class="fa-solid fa-cash-register"></i> TRANSAKSI KASIR</h1>

<div class="container">

<!-- LEFT -->
<div class="card">

<h3><i class="fa-solid fa-cart-plus"></i> Tambah Barang</h3>

<form action="tambah_cart.php" method="POST">

<select name="id_produk" required>
<option value="">-- Pilih Produk --</option>

<?php foreach($produk as $p): ?>
<option value="<?= $p['id_produk']; ?>">
<?= $p['nama_produk']; ?> - Stok: <?= $p['stok']; ?>
</option>
<?php endforeach; ?>

</select>

<input type="number" name="qty" placeholder="Jumlah Qty" min="1" required>

<button type="submit" name="tambah">
Tambah ke Cart
</button>

</form>

</div>

<!-- RIGHT -->
<div class="card">

<h3><i class="fa-solid fa-basket-shopping"></i> Keranjang</h3>

<table>

<tr>
<th>Produk</th>
<th>Harga</th>
<th>Qty</th>
<th>Subtotal</th>
<th>Aksi</th>
</tr>

<?php if(count($_SESSION['cart']) > 0){ ?>

<?php foreach($_SESSION['cart'] as $index => $item): ?>

<tr>
<td><?= $item['nama_produk']; ?></td>
<td>Rp <?= number_format($item['harga']); ?></td>
<td><?= $item['qty']; ?></td>
<td>Rp <?= number_format($item['subtotal']); ?></td>
<td>
<a href="hapus_cart.php?index=<?= $index; ?>"
class="hapus"
onclick="return confirm('Hapus item?')">
X
</a>
</td>
</tr>

<?php endforeach; ?>

<?php } else { ?>

<tr>
<td colspan="5" class="empty">
Keranjang masih kosong
</td>
</tr>

<?php } ?>

</table>

<div class="total">
Total: Rp <?= number_format($total); ?>
</div>

<br>

<form action="checkout.php" method="POST">

<input type="number" name="bayar" placeholder="Uang Bayar" min="<?= $total; ?>" required>

<button type="submit">
Selesaikan Transaksi
</button>

</form>

</div>

</div>

</body>
</html>
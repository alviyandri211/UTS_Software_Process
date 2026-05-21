<?php
session_start();
require '../koneksi.php';

// CEK LOGIN
if(!isset($_SESSION['username'])){
    header("Location: ../index.php");
    exit;
}

// CEK ROLE
if($_SESSION['role'] !== 'Admin'){
    die("Akses ditolak!");
}

// AMBIL USER
$user = $pdo->query("
    SELECT * FROM m_user
    ORDER BY id_user DESC
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manajemen User</title>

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

/* TOPBAR */
.topbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;

    background:#ffffff;
    border:1px solid #e5e7eb;

    padding:25px;
    border-radius:18px;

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
    display:flex;
    align-items:center;
    gap:10px;
}

/* BUTTON */
.btn{
    text-decoration:none;
    padding:10px 14px;
    border-radius:10px;

    color:white;
    font-weight:500;

    transition:0.3s;
    display:inline-block;
}

.btn:hover{
    transform:translateY(-3px);
}

.back{
    background:#64748b;
    margin-right:10px;
}

.tambah{
    background:#22c55e;
}

.edit{
    background:#f59e0b;
}

.hapus{
    background:#ef4444;
}

/* CARD */
.card{
    background:#ffffff;
    border:1px solid #e5e7eb;

    border-radius:18px;
    padding:25px;

    box-shadow:0 10px 25px rgba(0,0,0,0.05);

    animation: fadeIn 0.7s ease;
}

@keyframes fadeIn{
    from{opacity:0; transform:scale(0.97);}
    to{opacity:1; transform:scale(1);}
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

/* ROLE BADGE */
.role-admin{
    background:#0ea5e9;
    color:white;

    padding:6px 12px;
    border-radius:20px;

    font-size:12px;
    font-weight:600;

    animation: pulse 2s infinite;
}

.role-kasir{
    background:#22c55e;
    color:white;

    padding:6px 12px;
    border-radius:20px;

    font-size:12px;
    font-weight:600;

    animation: pulse 2s infinite;
}

@keyframes pulse{
    0%{box-shadow:0 0 0 0 rgba(14,165,233,0.4);}
    70%{box-shadow:0 0 0 8px rgba(14,165,233,0);}
    100%{box-shadow:0 0 0 0 rgba(14,165,233,0);}
}

/* ACTION */
.aksi{
    display:flex;
    justify-content:center;
    gap:10px;
    flex-wrap:wrap;
}

/* EMPTY */
.empty{
    text-align:center;
    padding:20px;
    color:#64748b;
}

/* RESPONSIVE */
@media(max-width:768px){
    .topbar{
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

<div class="topbar">

<h1>
<i class="fa-solid fa-users"></i>
Manajemen User
</h1>

<div>

<a href="../dashboard.php" class="btn back">
<i class="fa-solid fa-house"></i> Dashboard
</a>

<a href="tambah.php" class="btn tambah">
<i class="fa-solid fa-user-plus"></i> Tambah User
</a>

</div>

</div>

<div class="card">

<table>

<tr>
<th>ID</th>
<th>Username</th>
<th>Role</th>
<th>Aksi</th>
</tr>

<?php foreach($user as $u): ?>

<tr>

<td><?= $u['id_user']; ?></td>
<td><?= $u['username']; ?></td>

<td>

<?php if($u['role'] == 'Admin'){ ?>
<span class="role-admin">
<i class="fa-solid fa-user-shield"></i> Admin
</span>
<?php } else { ?>
<span class="role-kasir">
<i class="fa-solid fa-cash-register"></i> Kasir
</span>
<?php } ?>

</td>

<td>

<div class="aksi">

<a href="edit.php?id=<?= $u['id_user']; ?>" class="btn edit">
<i class="fa-solid fa-pen"></i> Edit
</a>

<a href="hapus.php?id=<?= $u['id_user']; ?>"
class="btn hapus"
onclick="return confirm('Yakin hapus user?')">
<i class="fa-solid fa-trash"></i> Hapus
</a>

</div>

</td>

</tr>

<?php endforeach; ?>

<?php if(count($user)==0){ ?>
<tr>
<td colspan="4" class="empty">Belum ada user</td>
</tr>
<?php } ?>

</table>

</div>

</div>

</body>
</html>
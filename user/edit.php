<?php
session_start();
require '../koneksi.php';

if($_SESSION['role'] !== 'Admin'){
    die("Akses ditolak!");
}

$id = $_GET['id'];

$query = $pdo->prepare("
    SELECT * FROM m_user
    WHERE id_user=?
");
$query->execute([$id]);

$user = $query->fetch();

if(!$user){
    die("User tidak ditemukan!");
}

$error = "";
$success = "";

if(isset($_POST['update'])){

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = trim($_POST['role']);

    if($username == "" || $role == ""){
        $error = "Username dan Role wajib diisi!";
    } else {

        $cek = $pdo->prepare("
            SELECT * FROM m_user
            WHERE username=? AND id_user != ?
        ");
        $cek->execute([$username,$id]);

        if($cek->rowCount() > 0){
            $error = "Username sudah digunakan!";
        } else {

            if($password != ""){

                $hash = password_hash($password, PASSWORD_DEFAULT);

                $update = $pdo->prepare("
                    UPDATE m_user
                    SET username=?, password=?, role=?
                    WHERE id_user=?
                ");

                $update->execute([$username,$hash,$role,$id]);

            } else {

                $update = $pdo->prepare("
                    UPDATE m_user
                    SET username=?, role=?
                    WHERE id_user=?
                ");

                $update->execute([$username,$role,$id]);
            }

            $success = "User berhasil diupdate!";

            $query->execute([$id]);
            $user = $query->fetch();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit User</title>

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
    display:flex;
    justify-content:center;
    align-items:center;

    background: linear-gradient(-45deg,#e0f2fe,#f0f9ff,#dbeafe,#ffffff);
    background-size:400% 400%;
    animation:bgMove 10s ease infinite;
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

    padding:30px;
    border-radius:18px;

    box-shadow:0 10px 25px rgba(0,0,0,0.08);

    border:1px solid #e5e7eb;

    animation: pop 0.6s ease;

    position:relative;
    overflow:hidden;
}

@keyframes pop{
    from{transform:scale(0.9); opacity:0;}
    to{transform:scale(1); opacity:1;}
}

/* glow effect */
.card::before{
    content:'';
    position:absolute;
    width:160px;
    height:160px;

    background:rgba(14,165,233,0.15);
    border-radius:50%;

    top:-60px;
    right:-60px;

    animation: float 6s infinite ease-in-out;
}

@keyframes float{
    0%,100%{transform:translateY(0);}
    50%{transform:translateY(15px);}
}

/* TITLE */
h2{
    text-align:center;
    color:#0284c7;
    margin-bottom:15px;
}

/* INPUT */
input, select{
    width:100%;
    padding:12px;
    margin-top:12px;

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

    margin-top:18px;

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

/* MESSAGE */
.error{
    margin-top:12px;
    color:#ef4444;
    font-size:13px;
    text-align:center;
}

.success{
    margin-top:12px;
    color:#22c55e;
    font-size:13px;
    text-align:center;
}

/* NOTE */
.note{
    font-size:12px;
    color:#64748b;
    margin-top:5px;
}

/* BACK */
.back{
    display:block;
    text-align:center;
    margin-top:15px;
    text-decoration:none;

    color:#64748b;
    font-size:13px;

    transition:0.3s;
}

.back:hover{
    color:#0ea5e9;
}

</style>

</head>

<body>

<div class="card">

<h2><i class="fa-solid fa-user-pen"></i> Edit User</h2>

<form method="POST">

<input type="text" name="username" value="<?= $user['username']; ?>">

<input type="password" name="password" placeholder="Kosongkan jika tidak diubah">

<div class="note">
Password hanya diisi jika ingin mengganti
</div>

<select name="role">

<option value="Admin" <?= ($user['role']=='Admin')?'selected':''; ?>>
Admin
</option>

<option value="Kasir" <?= ($user['role']=='Kasir')?'selected':''; ?>>
Kasir
</option>

</select>

<button type="submit" name="update">
Update User
</button>

</form>

<?php if($error!=""): ?>
<div class="error"><?= $error ?></div>
<?php endif; ?>

<?php if($success!=""): ?>
<div class="success"><?= $success ?></div>
<?php endif; ?>

<a href="index.php" class="back">← Kembali</a>

</div>

</body>
</html>
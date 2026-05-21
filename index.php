<?php
session_start();
require 'koneksi.php';

$error = "";

// reset session lama jika masih scalar
if (
    isset($_SESSION['login_attempt']) &&
    !is_array($_SESSION['login_attempt'])
) {
    $_SESSION['login_attempt'] = [];
}

if (
    isset($_SESSION['last_attempt']) &&
    !is_array($_SESSION['last_attempt'])
) {
    $_SESSION['last_attempt'] = [];
}

// init session jika belum ada
if (!isset($_SESSION['login_attempt'])) {
    $_SESSION['login_attempt'] = [];
}

if (!isset($_SESSION['last_attempt'])) {
    $_SESSION['last_attempt'] = [];
}

if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $block_time = 300;

    if (!isset($_SESSION['login_attempt'][$username])) {
        $_SESSION['login_attempt'][$username] = 0;
    }

    if (!isset($_SESSION['last_attempt'][$username])) {
        $_SESSION['last_attempt'][$username] = 0;
    }

    // cek blokir
    if (
        $_SESSION['login_attempt'][$username] >= 5 &&
        (time() - $_SESSION['last_attempt'][$username]) < $block_time
    ) {

        $sisa = $block_time - (time() - $_SESSION['last_attempt'][$username]);

        $error = "Username diblok sementara, tunggu "
            . ceil($sisa / 60)
            . " menit.";

    } else {

        if (empty($username) || empty($password)) {

            $error = "Username dan Password wajib diisi!";

        } else {

            $query = $pdo->prepare("
                SELECT * FROM m_user
                WHERE username = ?
            ");

            $query->execute([$username]);
            $user = $query->fetch();

            if ($user && password_verify($password, $user['password'])) {

                // reset attempt
                $_SESSION['login_attempt'][$username] = 0;

                $_SESSION['id_user'] = $user['id_user'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                header("Location: dashboard.php");
                exit;

            } else {

                $_SESSION['login_attempt'][$username] += 1;
                $_SESSION['last_attempt'][$username] = time();

                $error = "Username atau Password salah!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SI-KASIR LOGIN</title>

<style>

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(135deg, #0f172a, #1e293b, #0ea5e9);
    background-size: 300% 300%;
    animation: bgMove 8s ease infinite;
}

@keyframes bgMove{
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

.card{
    width:380px;
    padding:35px;
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius:18px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.4);
}

h1{
    text-align:center;
    margin-bottom:25px;
    color:#fff;
    font-weight:600;
    letter-spacing:1px;
}

input{
    width:100%;
    padding:14px;
    margin-top:12px;
    border:none;
    border-radius:10px;
    outline:none;
    background: rgba(255,255,255,0.15);
    color:#fff;
    transition:0.3s;
}

input::placeholder{
    color: rgba(255,255,255,0.7);
}

input:focus{
    background: rgba(255,255,255,0.25);
    transform: scale(1.02);
}

button{
    width:100%;
    padding:14px;
    margin-top:22px;
    border:none;
    border-radius:10px;
    background: linear-gradient(135deg, #2563eb, #0ea5e9);
    color:white;
    font-size:16px;
    font-weight:500;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(14,165,233,0.4);
}

.error{
    margin-top:15px;
    color:#ff4d4d;
    text-align:center;
    font-size:14px;
    font-weight:500;
}

.identitas{
    text-align:center;
    margin-top:20px;
    color:rgba(255,255,255,0.7);
    font-size:13px;
}

</style>

</head>

<body>

<div class="card">

    <h1>SI-KASIR</h1>

    <form method="POST">

        <input type="text" name="username" placeholder="Masukkan Username">
        <input type="password" name="password" placeholder="Masukkan Password">

        <button type="submit" name="login">LOGIN</button>

    </form>

    <?php if($error != "") : ?>
        <div class="error"><?= $error; ?></div>
    <?php endif; ?>

    <div class="identitas">
        Created By Cristian Ari
    </div>

</div>

</body>
</html>
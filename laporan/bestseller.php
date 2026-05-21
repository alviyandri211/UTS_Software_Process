<?php
session_start();
require 'koneksi.php';

// ==========================
// CEK LOGIN
// ==========================
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

// ==========================
// QUERY BEST SELLER (FIXED)
// ==========================
$query = $pdo->query("
    SELECT
        p.nama_produk,
        SUM(d.qty) AS total_terjual,
        SUM(d.qty * d.harga) AS total_omzet
    FROM t_penjualan_detail d
    JOIN m_produk p
        ON d.id_produk = p.id_produk
    GROUP BY p.id_produk, p.nama_produk
    ORDER BY total_terjual DESC
    LIMIT 10
");

$data = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Best Seller Produk</title>

    <style>
        body{
            font-family: Arial;
            background: #f4f4f4;
            padding: 20px;
        }

        .container{
            background: white;
            padding: 20px;
            border-radius: 12px;
        }

        h1{
            margin-bottom: 20px;
        }

        table{
            width: 100%;
            border-collapse: collapse;
        }

        table th,
        table td{
            border: 1px solid #ccc;
            padding: 12px;
            text-align: center;
        }

        table th{
            background: #2563eb;
            color: white;
        }

        .rank1{
            background: gold;
            font-weight: bold;
        }

        .rank2{
            background: silver;
            font-weight: bold;
        }

        .rank3{
            background: #cd7f32;
            color: white;
            font-weight: bold;
        }

        .back{
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .omzet{
            color: #16a34a;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>🏆 BEST SELLER PRODUK</h1>

    <table>
        <tr>
            <th>Ranking</th>
            <th>Nama Produk</th>
            <th>Total Terjual</th>
            <th>Total Omzet</th>
        </tr>

        <?php
        $no = 1;

        foreach ($data as $row):

            $class = "";

            if ($no == 1) {
                $class = "rank1";
            } elseif ($no == 2) {
                $class = "rank2";
            } elseif ($no == 3) {
                $class = "rank3";
            }
        ?>

        <tr class="<?= $class; ?>">
            <td><?= $no; ?></td>
            <td><?= htmlspecialchars($row['nama_produk']); ?></td>
            <td><?= $row['total_terjual']; ?></td>
            <td class="omzet">Rp <?= number_format($row['total_omzet'], 0, ',', '.'); ?></td>
        </tr>

        <?php
        $no++;
        endforeach;
        ?>

    </table>

    <a href="dashboard.php" class="back">
        ⬅ Kembali Dashboard
    </a>

</div>

</body>
</html>
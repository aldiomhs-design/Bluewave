<?php
require_once "database.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    echo "<script>   
    alert('Anda harus login untuk mengakses halaman ini!');
    window.location.href='index.php';
    </script>";
}

$userId = $_SESSION['user_id'];

$result = $conn->query("SELECT * FROM topup WHERE id_akun='$userId'");
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard — BlueWaves STORE</title>

    <style>
        body {
            font-family: system-ui, Arial;
            margin: 0;
            background: #eef3f8;
        }

        header {
            background: #0a4b78;
            color: white;
            padding: 16px 22px;
            font-size: 22px;
            font-weight: 700;
            position: sticky;
            top: 0;
            z-index: 10;
            box-shadow: 0 3px 10px rgba(0, 0, 0, .2);
        }

        .container {
            padding: 20px;
            max-width: 1200px;
            margin: auto;
        }

        h2 {
            margin-top: 0;
            color: #0a4b78;
            font-size: 26px;
            font-weight: 800;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, .1);
        }

        th,
        td {
            padding: 12px 16px;
            border-bottom: 1px solid #e5e5e5;
            font-size: 15px;
        }

        th {
            background: #0f6fb8;
            color: white;
            text-align: left;
            font-size: 14px;
            text-transform: uppercase;
        }

        tr:hover {
            background: #f4faff;
        }

        .status-paid {
            padding: 5px 10px;
            background: #d7ffe0;
            color: #0a8c2a;
            border-radius: 6px;
            font-weight: 600;
            font-size: 13px;
        }

        .status-wait {
            padding: 5px 10px;
            background: #fff3cd;
            color: #c98700;
            border-radius: 6px;
            font-weight: 600;
            font-size: 13px;
        }

        .status-failed {
            padding: 5px 10px;
            background: #ffd7d7;
            color: #c20000;
            border-radius: 6px;
            font-weight: 600;
            font-size: 13px;
        }
    </style>
</head>

<body>

    <header>Riwayat Pesanan</header>

    <div class="container">
        <h2>Data Transaksi</h2>

        <table id="transTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Game</th>
                    <th>User ID</th>
                    <th>Server</th>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php $a = 1; ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $a++ ?></td>
                        <td><?= $row['game'] ?></td>
                        <td><?= $row['user_id'] ?></td>
                        <td><?= $row['server_id'] ?></td>
                        <td><?= $row['produk'] ?></td>
                        <td><?= $row['harga'] ?></td>
                        <td><?= $row['pembayaran'] ?></td>
                        <td>
                            
                        </td>
                        <td><?= $row['tanggal'] ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>


</body>

</html>
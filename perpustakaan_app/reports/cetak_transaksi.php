<?php
include_once '../config.php';
include_once '../classes/Database.php';
include_once '../classes/Transaksi.php';

$database = new Database();
$db = $database->getConnection();
$transaksi = new Transaksi($db);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Laporan Transaksi Peminjaman</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px;}
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        h1 { text-align: center; }
    </style>
</head>
<body onload="window.print()">
    <h1>Laporan Transaksi Peminjaman</h1>
    <p>Dicetak pada: <?php echo date('d F Y'); ?></p>
    <hr>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Pinjam</th>
                <th>Nama Peminjam</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Harus Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $stmt = $transaksi->readPeminjaman();
            $no = 1;
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>";
                echo "<td>" . $no++ . "</td>";
                echo "<td>{$row['id_pinjam']}</td>";
                echo "<td>{$row['nama_anggota']}</td>";
                echo "<td>" . date('d/m/Y', strtotime($row['tgl_pinjam'])) . "</td>";
                echo "<td>" . date('d/m/Y', strtotime($row['tgl_harus_kembali'])) . "</td>";
                echo "<td>{$row['status_pinjam']}</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>
<?php
// reports/cetak_buku.php

// Memuat file yang diperlukan
require_once '../config/database.php';
require_once '../classes/Database.php';
require_once '../classes/Buku.php';

// Membuat koneksi
$database = new Database();
$db = $database->getConnection();
$buku = new Buku($db);

// Mengambil data buku
$stmt = $buku->read();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-g">
    <title>Laporan Data Buku</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        table, th, td { border: 1px solid black; }
        th, td { padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
    <h2>Laporan Data Buku</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Pengarang</th>
                <th>Penerbit</th>
                <th>Tahun</th>
                <th>ISBN</th>
                <th>Kategori</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                extract($row);
                echo "<tr>";
                echo "<td>" . $no++ . "</td>";
                echo "<td>{$judul}</td>";
                echo "<td>{$pengarang}</td>";
                echo "<td>{$penerbit}</td>";
                echo "<td>{$tahun}</td>";
                echo "<td>{$isbn}</td>";
                echo "<td>{$kategori}</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
    <button class="no-print" onclick="window.print()">Cetak Ulang</button>
</body>
</html>
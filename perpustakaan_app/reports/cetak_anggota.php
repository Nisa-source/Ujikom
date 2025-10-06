<?php
include_once '../config.php';
include_once '../classes/Database.php';
include_once '../classes/Anggota.php';
$database = new Database();
$db = $database->getConnection();
$anggota = new Anggota($db);
?>
<!DOCTYPE html>
<html lang="id">
<head><title>Laporan Data Anggota</title><style>body{font-family: Arial, sans-serif;}table{width:100%;border-collapse:collapse;margin-top:20px;}th,td{border:1px solid #000;padding:8px;text-align:left;}h1{text-align:center;}</style></head>
<body onload="window.print()">
    <h1>Laporan Data Anggota</h1>
    <p>Dicetak pada: <?php echo date('d F Y'); ?></p><hr>
    <table>
        <thead><tr><th>No</th><th>Nama</th><th>Email</th><th>No. HP</th><th>Tanggal Daftar</th></tr></thead>
        <tbody>
            <?php
            $stmt = $anggota->read();
            $no = 1;
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr><td>".$no++."</td><td>{$row['nama']}</td><td>{$row['email']}</td><td>{$row['no_hp']}</td><td>".date('d/m/Y', strtotime($row['tgl_daftar']))."</td></tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>
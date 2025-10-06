<?php

$query_buku = "SELECT COUNT(id_buku) AS total_buku FROM buku";
$stmt_buku = $db->prepare($query_buku);
$stmt_buku->execute();
$total_buku = $stmt_buku->fetch(PDO::FETCH_ASSOC)['total_buku'];


$query_anggota = "SELECT COUNT(id_anggota) AS total_anggota FROM anggota";
$stmt_anggota = $db->prepare($query_anggota);
$stmt_anggota->execute();
$total_anggota = $stmt_anggota->fetch(PDO::FETCH_ASSOC)['total_anggota'];


$query_pinjam = "SELECT COUNT(id_pinjam) AS total_pinjam FROM peminjaman WHERE status_pinjam = 'Dipinjam'";
$stmt_pinjam = $db->prepare($query_pinjam);
$stmt_pinjam->execute();
$total_pinjam = $stmt_pinjam->fetch(PDO::FETCH_ASSOC)['total_pinjam'];


$query_transaksi = "SELECT p.id_pinjam, p.tgl_pinjam, a.nama AS nama_anggota
                    FROM peminjaman p
                    JOIN anggota a ON p.id_anggota = a.id_anggota
                    ORDER BY p.tgl_pinjam DESC
                    LIMIT 5";
$stmt_transaksi = $db->prepare($query_transaksi);
$stmt_transaksi->execute();
?>

<section id="beranda" class="content-section">
    <h2>Beranda (Dashboard)</h2>

    <div class="dashboard-cards">
        
        <a href="index.php?page=buku" class="card-link">
            <div class="card card-blue">
                <div class="card-icon">
                    <i class="fas fa-book"></i>
                </div>
                <div class="card-content">
                    <h3><?php echo $total_buku; ?></h3>
                    <p>Total Judul Buku</p>
                </div>
            </div>
        </a>

        <a href="index.php?page=anggota" class="card-link">
            <div class="card card-green">
                <div class="card-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="card-content">
                    <h3><?php echo $total_anggota; ?></h3>
                    <p>Total Anggota</p>
                </div>
            </div>
        </a>

        <a href="index.php?page=transaksi" class="card-link">
            <div class="card card-orange">
                <div class="card-icon">
                    <i class="fas fa-exchange-alt"></i>
                </div>
                <div class="card-content">
                    <h3><?php echo $total_pinjam; ?></h3>
                    <p>Buku Sedang Dipinjam</p>
                </div>
            </div>
        </a>
    </div>


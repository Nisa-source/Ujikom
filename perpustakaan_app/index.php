<?php
// index.php

// Memulai session (berguna untuk login di masa depan)
session_start();

// Memuat file konfigurasi dan koneksi database
require_once 'config/database.php';
require_once 'classes/Database.php';

// Membuat instance koneksi database
$database = new Database();
$db = $database->getConnection();

// Cek koneksi
if ($db === null) {
    die("Gagal terhubung ke database. Periksa file config/database.php");
}

// Mendapatkan halaman yang diminta dari URL, defaultnya adalah 'beranda'
$page = $_GET['page'] ?? 'beranda';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | SI Perpustakaan</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div id="wrapper">
        <header id="header">
            <div class="logo">Sistem Perpustakaan</div>
            <nav class="user-info">
                <span><i class="fas fa-user-circle"></i> Admin</span>
                <button onclick="alert('Logout Action')"><i class="fas fa-sign-out-alt"></i> Keluar</button>
            </nav>
        </header>

        <aside id="sidebar">
            <ul id="main-menu">
                <li><a href="index.php?page=beranda" class="menu-item <?php echo ($page == 'beranda') ? 'active' : ''; ?>"><i class="fas fa-tachometer-alt"></i> Beranda</a></li>
                <li class="menu-header">KELOLA DATA MASTER</li>
                <li><a href="index.php?page=anggota" class="menu-item <?php echo ($page == 'anggota') ? 'active' : ''; ?>"><i class="fas fa-users"></i> Kelola Anggota</a></li>
                <li><a href="index.php?page=buku" class="menu-item <?php echo ($page == 'buku') ? 'active' : ''; ?>"><i class="fas fa-book"></i> Kelola Buku</a></li>
                <li><a href="index.php?page=kategori" class="menu-item <?php echo ($page == 'kategori') ? 'active' : ''; ?>"><i class="fas fa-list-alt"></i> Kelola Kategori</a></li>
                <li><a href="index.php?page=user" class="menu-item <?php echo ($page == 'user') ? 'active' : ''; ?>"><i class="fas fa-user-tie"></i> Kelola User</a></li>
                <li><a href="index.php?page=denda" class="menu-item <?php echo ($page == 'denda') ? 'active' : ''; ?>"><i class="fas fa-coins"></i> Kelola Denda</a></li>
                <li class="menu-header">KELOLA TRANSAKSI</li>
                <li><a href="index.php?page=transaksi" class="menu-item <?php echo ($page == 'transaksi') ? 'active' : ''; ?>"><i class="fas fa-exchange-alt"></i> Kelola Transaksi</a></li>
            </ul>
        </aside>

        <main id="content-area">
            <?php
            // Router sederhana untuk memuat konten halaman
            $file_path = "pages/{$page}.php";
            if (file_exists($file_path)) {
                include $file_path;
            } else {
                // Tampilkan halaman 404 jika file tidak ditemukan
                echo "<h2>Halaman tidak ditemukan (404)</h2>";
                echo "<p>Maaf, halaman yang Anda cari tidak ada.</p>";
            }
            ?>
        </main>

        <footer id="footer">
            <p>&copy; <?php echo date('Y'); ?> Sistem Informasi Perpustakaan | Hak Cipta Dilindungi.</p>
        </footer>
    </div>
    </body>
</html>
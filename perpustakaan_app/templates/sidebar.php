<aside id="sidebar">
    <ul id="main-menu">
        <li>
            <a href="index.php?page=beranda" class="menu-item <?php echo (!isset($_GET['page']) || $_GET['page'] == 'beranda') ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt"></i> Beranda
            </a>
        </li>
        <li class="menu-header">KELOLA DATA MASTER</li>
        <li>
            <a href="index.php?page=anggota" class="menu-item <?php echo ($_GET['page'] ?? '') == 'anggota' ? 'active' : ''; ?>">
                <i class="fas fa-users"></i> Kelola Anggota
            </a>
        </li>
        <li>
            <a href="index.php?page=buku" class="menu-item <?php echo ($_GET['page'] ?? '') == 'buku' ? 'active' : ''; ?>">
                <i class="fas fa-book"></i> Kelola Buku
            </a>
        </li>
        <li>
            <a href="index.php?page=kategori" class="menu-item <?php echo ($_GET['page'] ?? '') == 'kategori' ? 'active' : ''; ?>">
                <i class="fas fa-list-alt"></i> Kelola Kategori
            </a>
        </li>
        <li>
            <a href="index.php?page=user" class="menu-item <?php echo ($_GET['page'] ?? '') == 'user' ? 'active' : ''; ?>">
                <i class="fas fa-user-tie"></i> Kelola User
            </a>
        </li>
        <li>
            <a href="index.php?page=denda" class="menu-item <?php echo ($_GET['page'] ?? '') == 'denda' ? 'active' : ''; ?>">
                <i class="fas fa-coins"></i> Kelola Denda
            </a>
        </li>
        <li class="menu-header">KELOLA TRANSAKSI</li>
        <li>
            <a href="index.php?page=transaksi" class="menu-item <?php echo ($_GET['page'] ?? '') == 'transaksi' ? 'active' : ''; ?>">
                <i class="fas fa-exchange-alt"></i> Kelola Transaksi
            </a>
        </li>
    </ul>
</aside>
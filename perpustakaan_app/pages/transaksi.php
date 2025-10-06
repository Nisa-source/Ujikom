<?php
// pages/transaksi.php

// Memuat semua class yang dibutuhkan
include_once 'classes/Transaksi.php';
include_once 'classes/Anggota.php';
include_once 'classes/Buku.php';

// Inisialisasi objek
$transaksi = new Transaksi($db);
$anggota = new Anggota($db);
$buku = new Buku($db);

// Proses form (menjadi lebih kompleks untuk menangani 3 aksi)
if ($_POST) {
    // Aksi 1: Menambah peminjaman baru
    if (isset($_POST['id_anggota'])) {
        $transaksi->id_anggota = $_POST['id_anggota'];
        $transaksi->id_buku_array = $_POST['id_buku'];
        $transaksi->lama_pinjam = 7;
        $transaksi->tgl_pinjam = date('Y-m-d');
        $transaksi->id_user = 1;

        if ($transaksi->create()) {
            header("Location: index.php?page=transaksi&message=create_success");
            exit;
        }
    }
    // Aksi 2: Konfirmasi pengembalian
    elseif (isset($_POST['confirm_return'])) {
        $transaksi->id_pinjam = $_POST['id_pinjam'];
        if ($transaksi->processReturn()) {
            header("Location: index.php?page=transaksi&message=return_success");
            exit;
        }
    }
}

// Menentukan aksi dari URL
$action = $_GET['action'] ?? '';
$detail_data = null; 

if (($action == 'detail' || $action == 'kembalikan') && isset($_GET['id'])) {
    $transaksi->id_pinjam = $_GET['id'];
    $detail_data = $transaksi->readOne();
}
?>
<section id="transaksi" class="content-section">
    <h2>Kelola Transaksi Peminjaman</h2>
    
    <?php // Notifikasi
    if (isset($_GET['message'])) {
        if ($_GET['message'] == 'return_success') {
            echo '<div class="alert alert-success">Buku telah berhasil dikembalikan.</div>';
        }
    }
    ?>

    <?php if ($action == 'create'): /* Tampilan Form Tambah */ ?>
        <h3>Tambah Transaksi Peminjaman Baru</h3>
        <form action="index.php?page=transaksi" method="POST">
            <div class="form-group"><label>Pilih Anggota</label><select name="id_anggota" required><option value="">-- Pilih --</option><?php $stmt_a = $anggota->read(); while($r_a = $stmt_a->fetch(PDO::FETCH_ASSOC)){echo "<option value='{$r_a['id_anggota']}'>{$r_a['nama']}</option>";}?></select></div>
            <div class="form-group"><label>Pilih Buku</label><select name="id_buku[]" required multiple size="8"><?php $stmt_b = $buku->read(); while($r_b = $stmt_b->fetch(PDO::FETCH_ASSOC)){echo "<option value='{$r_b['id_buku']}'>{$r_b['judul']}</option>";}?></select><small>Tahan CTRL/CMD untuk memilih lebih dari satu.</small></div>
            <button type="submit" class="btn btn-simpan">Simpan Transaksi</button> <a href="index.php?page=transaksi" class="btn btn-batal">Batal</a>
        </form>

    <?php elseif ($action == 'detail' && $detail_data): /* Tampilan Detail */ ?>
        <h3>Detail Peminjaman (ID: PINJAM-<?php echo htmlspecialchars($detail_data['peminjaman']['id_pinjam']); ?>)</h3>
        <div class="detail-info"><p><strong>Nama Peminjam:</strong> <?php echo htmlspecialchars($detail_data['peminjaman']['nama_anggota']); ?></p><p><strong>Tanggal Pinjam:</strong> <?php echo date('d F Y', strtotime($detail_data['peminjaman']['tgl_pinjam'])); ?></p><p><strong>Status:</strong> <span class="<?php echo ($detail_data['peminjaman']['status_pinjam'] == 'Dipinjam')?'status-dipinjam':'status-selesai'; ?>"><?php echo htmlspecialchars($detail_data['peminjaman']['status_pinjam']); ?></span></p></div>
        <h4>Buku yang Dipinjam:</h4><div class="data-table"><table><thead><tr><th>No</th><th>Judul Buku</th><th>Pengarang</th></tr></thead><tbody><?php $no=1; foreach($detail_data['buku_dipinjam'] as $b){echo "<tr><td>".$no++."</td><td>".htmlspecialchars($b['judul'])."</td><td>".htmlspecialchars($b['pengarang'])."</td></tr>";} ?></tbody></table></div><br><a href="index.php?page=transaksi" class="btn btn-batal">Kembali</a>

    <?php elseif ($action == 'kembalikan' && $detail_data): /* TAMPILAN BARU: Konfirmasi Pengembalian */ 
        // Hitung detail denda untuk ditampilkan
        $peminjaman = $detail_data['peminjaman'];
        $tgl_pinjam = new DateTime($peminjaman['tgl_pinjam']);
        $lama_pinjam = (int)$peminjaman['lama_pinjam'];
        $tgl_jatuh_tempo = (clone $tgl_pinjam)->modify("+$lama_pinjam days");
        $tgl_sekarang = new DateTime();
        $denda_per_hari = (int)$db->query("SELECT nominal_per_hari FROM denda LIMIT 1")->fetchColumn();
        $keterlambatan = 0;
        if ($tgl_sekarang > $tgl_jatuh_tempo) {
            $keterlambatan = $tgl_sekarang->diff($tgl_jatuh_tempo)->days;
        }
        $total_denda = $keterlambatan * $denda_per_hari;
    ?>
        <h3>Konfirmasi Pengembalian Buku</h3>
        <div class="detail-info">
            <p><strong>ID Transaksi:</strong> PINJAM-<?php echo htmlspecialchars($peminjaman['id_pinjam']); ?></p>
            <p><strong>Peminjam:</strong> <?php echo htmlspecialchars($peminjaman['nama_anggota']); ?></p>
            <p><strong>Tanggal Pinjam:</strong> <?php echo $tgl_pinjam->format('d F Y'); ?></p>
            <p><strong>Jatuh Tempo:</strong> <?php echo $tgl_jatuh_tempo->format('d F Y'); ?></p>
            <hr>
            <p><strong>Tanggal Kembali:</strong> <?php echo $tgl_sekarang->format('d F Y'); ?></p>
            <p><strong>Keterlambatan:</strong> <span class="denda"><?php echo $keterlambatan; ?> Hari</span></p>
            <p><strong>Total Denda:</strong> <span class="denda">Rp <?php echo number_format($total_denda, 0, ',', '.'); ?></span></p>
        </div>
        <form action="index.php?page=transaksi" method="POST" style="margin-top: 20px;">
            <input type="hidden" name="id_pinjam" value="<?php echo htmlspecialchars($peminjaman['id_pinjam']); ?>">
            <button type="submit" name="confirm_return" class="btn btn-simpan">Konfirmasi Pengembalian</button>
            <a href="index.php?page=transaksi" class="btn btn-batal">Batal</a>
        </form>

    <?php else: /* Tampilan Default: Daftar Transaksi */ ?>
        <a href="index.php?page=transaksi&action=create" class="btn btn-tambah"><i class="fas fa-plus"></i> Tambah Peminjaman</a>
        <div class="data-table">
            <table>
                <thead><tr><th>ID Pinjam</th><th>Nama Peminjam</th><th>Tanggal Pinjam</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    <?php
                    $stmt = $transaksi->read();
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);
                        $status_class = ($status_pinjam == 'Dipinjam') ? 'status-dipinjam' : 'status-selesai';
                        echo "<tr>";
                        echo "<td>PINJAM-{$id_pinjam}</td><td>{$nama_anggota}</td><td>" . date('d M Y', strtotime($tgl_pinjam)) . "</td>";
                        echo "<td><span class='{$status_class}'>{$status_pinjam}</span></td><td>";
                        // TOMBOL AKSI DINAMIS
                        if ($status_pinjam == 'Dipinjam') {
                            echo "<a href='index.php?page=transaksi&action=kembalikan&id={$id_pinjam}' class='btn btn-simpan'><i class='fas fa-undo-alt'></i> Kembalikan</a>";
                        } else {
                            echo "<a href='index.php?page=transaksi&action=detail&id={$id_pinjam}' class='btn btn-edit'><i class='fas fa-eye'></i> Detail</a>";
                        }
                        echo "</td></tr>";
                    } ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
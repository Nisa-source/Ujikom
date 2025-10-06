<?php
// pages/buku.php

// Memuat class yang dibutuhkan
include_once 'classes/Buku.php';
include_once 'classes/Kategori.php';

// Membuat instance objek
$buku = new Buku($db);
$kategori = new Kategori($db);

// Memproses form jika ada data yang dikirim
if ($_POST) {
    // Set nilai properti
    $buku->judul = $_POST['judul'];
    $buku->pengarang = $_POST['pengarang'];
    $buku->penerbit = $_POST['penerbit'];
    $buku->tahun = $_POST['tahun'];
    $buku->isbn = $_POST['isbn'];
    $buku->jml_halaman = $_POST['jml_halaman'];
    $buku->id_kategori = $_POST['id_kategori'];

    if (isset($_POST['id_buku']) && !empty($_POST['id_buku'])) {
        // Proses update
        $buku->id_buku = $_POST['id_buku'];
        if ($buku->update()) {
            header("Location: index.php?page=buku&message=update_success");
            exit;
        }
    } else {
        // Proses create
        $buku->tgl_input = date('Y-m-d');
        if ($buku->create()) {
            header("Location: index.php?page=buku&message=create_success");
            exit;
        }
    }
}

// Memproses aksi delete
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $buku->id_buku = $_GET['id'];
    if ($buku->delete()) {
        header("Location: index.php?page=buku&message=delete_success");
        exit;
    }
}

// Mengambil data untuk form edit
$action = $_GET['action'] ?? '';
$form_data = null;
if ($action == 'edit' && isset($_GET['id'])) {
    $buku->id_buku = $_GET['id'];
    $buku->readOne();
    $form_data = $buku;
}
?>

<section id="buku" class="content-section">
    <h2>Kelola Data Buku</h2>

    <?php if ($action == 'create' || $action == 'edit'): ?>
        <h3><?php echo ($action == 'edit') ? 'Ubah' : 'Tambah'; ?> Data Buku</h3>
        <form action="index.php?page=buku" method="POST">
            <?php if ($action == 'edit'): ?>
                <input type="hidden" name="id_buku" value="<?php echo $form_data->id_buku; ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label for="judul">Judul Buku</label>
                <input type="text" id="judul" name="judul" value="<?php echo $form_data->judul ?? ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="pengarang">Pengarang</label>
                <input type="text" id="pengarang" name="pengarang" value="<?php echo $form_data->pengarang ?? ''; ?>">
            </div>
            <div class="form-group">
                <label for="penerbit">Penerbit</label>
                <input type="text" id="penerbit" name="penerbit" value="<?php echo $form_data->penerbit ?? ''; ?>">
            </div>
            <div class="form-group">
                <label for="tahun">Tahun Terbit</label>
                <input type="number" id="tahun" name="tahun" value="<?php echo $form_data->tahun ?? ''; ?>">
            </div>
            <div class="form-group">
                <label for="isbn">ISBN</label>
                <input type="text" id="isbn" name="isbn" value="<?php echo $form_data->isbn ?? ''; ?>">
            </div>
             <div class="form-group">
                <label for="jml_halaman">Jumlah Halaman</label>
                <input type="number" id="jml_halaman" name="jml_halaman" value="<?php echo $form_data->jml_halaman ?? ''; ?>">
            </div>
            <div class="form-group">
                <label for="id_kategori">Kategori</label>
                <select id="id_kategori" name="id_kategori" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php
                    // **INI BAGIAN PENTING UNTUK MENGISI DROPDOWN**
                    $stmt_kategori = $kategori->read();
                    while ($row_kategori = $stmt_kategori->fetch(PDO::FETCH_ASSOC)) {
                        $selected = (isset($form_data->id_kategori) && $form_data->id_kategori == $row_kategori['id_kategori']) ? 'selected' : '';
                        echo "<option value='{$row_kategori['id_kategori']}' {$selected}>{$row_kategori['kategori']}</option>";
                    }
                    ?>
                </select>
            </div>
            
            <button type="submit" class="btn btn-simpan">Simpan Data</button>
            <a href="index.php?page=buku" class="btn btn-batal">Batal</a>
        </form>

    <?php else: ?>
        <a href="index.php?page=buku&action=create" class="btn btn-tambah"><i class="fas fa-plus"></i> Tambah Buku</a>
        <a href="reports/cetak_buku.php" target="_blank" class="btn btn-cetak"><i class="fas fa-print"></i> Cetak Laporan</a>

        <div class="data-table">
            <table>
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Pengarang</th>
                        <th>Penerbit</th>
                        <th>Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $buku->read();
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);
                        echo "<tr>";
                        echo "<td>{$judul}</td>";
                        echo "<td>{$pengarang}</td>";
                        echo "<td>{$penerbit}</td>";
                        echo "<td>{$kategori}</td>"; // Menampilkan nama kategori dari JOIN
                        echo "<td>";
                        echo "<a href='index.php?page=buku&action=edit&id={$id_buku}' class='btn btn-edit'><i class='fas fa-edit'></i> Edit</a> ";
                        echo "<a href='index.php?page=buku&action=delete&id={$id_buku}' onclick='return confirm(\"Apakah Anda yakin ingin menghapus buku ini?\")' class='btn btn-hapus'><i class='fas fa-trash'></i> Hapus</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
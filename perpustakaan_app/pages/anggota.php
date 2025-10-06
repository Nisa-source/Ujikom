<?php
include_once 'classes/Anggota.php';
$anggota = new Anggota($db);

// Proses hapus data jika ada parameter action=delete
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $anggota->id_anggota = $_GET['id'];
    if ($anggota->delete()) {
        header("Location: index.php?page=anggota&message=delete_success");
    } else {
        header("Location: index.php?page=anggota&message=delete_failed");
    }
    exit;
}

// Proses form jika ada data yang dikirim (melalui metode POST)
if ($_POST) {
    // Set nilai properti objek anggota
    $anggota->nama = $_POST['nama'];
    $anggota->alamat = $_POST['alamat'];
    $anggota->no_hp = $_POST['no_hp'];
    $anggota->email = $_POST['email'];
    $anggota->tgl_lahir = $_POST['tgl_lahir'];

    // Cek apakah ini proses update (jika ada id_anggota) atau create
    if (isset($_POST['id_anggota']) && !empty($_POST['id_anggota'])) {
        $anggota->id_anggota = $_POST['id_anggota'];
        if ($anggota->update()) {
            header("Location: index.php?page=anggota&message=update_success");
        }
    } else { // Ini adalah proses create data baru
        $anggota->tgl_daftar = date('Y-m-d'); // Tanggal daftar di-set hari ini
        if ($anggota->create()) {
            header("Location: index.php?page=anggota&message=create_success");
        }
    }
    exit;
}

// Mengambil parameter 'action' dari URL untuk menentukan apa yang harus ditampilkan
$action = $_GET['action'] ?? '';
$form_data = null; // Variabel untuk menampung data yang akan diedit

// Jika aksinya adalah 'edit', ambil data tunggal untuk ditampilkan di form
if ($action == 'edit' && isset($_GET['id'])) {
    $anggota->id_anggota = $_GET['id'];
    $anggota->readOne();
    $form_data = $anggota;
}
?>

<section id="anggota" class="content-section">
    <h2>Kelola Data Anggota</h2>

    <?php
    // Menampilkan notifikasi setelah redirect
    if (isset($_GET['message'])) {
        // (Anda bisa menambahkan logika notifikasi di sini)
    }
    ?>

    <?php if ($action == 'create' || $action == 'edit'): ?>
        <h3><?php echo ($action == 'edit') ? 'Ubah' : 'Tambah'; ?> Data Anggota</h3>
        <form action="index.php?page=anggota" method="POST">
            <?php if ($action == 'edit'): ?>
                <input type="hidden" name="id_anggota" value="<?php echo $form_data->id_anggota; ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" value="<?php echo $form_data->nama ?? ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="alamat">Alamat</label>
                <textarea id="alamat" name="alamat" rows="3"><?php echo $form_data->alamat ?? ''; ?></textarea>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo $form_data->email ?? ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="no_hp">No. Handphone</label>
                <input type="text" id="no_hp" name="no_hp" value="<?php echo $form_data->no_hp ?? ''; ?>">
            </div>
            <div class="form-group">
                <label for="tgl_lahir">Tanggal Lahir</label>
                <input type="date" id="tgl_lahir" name="tgl_lahir" value="<?php echo $form_data->tgl_lahir ?? ''; ?>">
            </div>
            
            <button type="submit" class="btn btn-simpan">Simpan Data</button>
            <a href="index.php?page=anggota" class="btn btn-batal">Batal</a>
        </form>

    <?php else: ?>
        <a href="index.php?page=anggota&action=create" class="btn btn-tambah"><i class="fas fa-plus"></i> Tambah Anggota</a>
        <a href="reports/cetak_anggota.php" target="_blank" class="btn btn-cetak"><i class="fas fa-print"></i> Cetak Laporan</a>

        <div class="data-table">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Tgl Daftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $anggota->read();
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);
                        echo "<tr>";
                        echo "<td>{$nama}</td>";
                        echo "<td>{$email}</td>";
                        echo "<td>{$no_hp}</td>";
                        echo "<td>" . date('d M Y', strtotime($tgl_daftar)) . "</td>";
                        echo "<td>";
                        echo "<a href='index.php?page=anggota&action=edit&id={$id_anggota}' class='btn btn-edit'><i class='fas fa-edit'></i> Edit</a> ";
                        echo "<a href='index.php?page=anggota&action=delete&id={$id_anggota}' onclick='return confirm(\"Apakah Anda yakin ingin menghapus anggota ini?\")' class='btn btn-hapus'><i class='fas fa-trash'></i> Hapus</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
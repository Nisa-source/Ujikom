<?php
// pages/denda.php
include_once 'classes/Denda.php';
$denda = new Denda($db);

// Proses form
if ($_POST) {
    $denda->nominal_per_hari = $_POST['nominal_per_hari'];
    $denda->keterangan = $_POST['keterangan'];

    if (isset($_POST['id_denda']) && !empty($_POST['id_denda'])) {
        $denda->id_denda = $_POST['id_denda'];
        if ($denda->update()) {
            header("Location: index.php?page=denda&message=update_success");
        }
    } else {
        if ($denda->create()) {
            header("Location: index.php?page=denda&message=create_success");
        }
    }
    exit;
}

// Proses hapus
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $denda->id_denda = $_GET['id'];
    if ($denda->delete()) {
        header("Location: index.php?page=denda&message=delete_success");
    }
    exit;
}

// Ambil data untuk form edit
$action = $_GET['action'] ?? '';
$form_data = null;
if ($action == 'edit' && isset($_GET['id'])) {
    $denda->id_denda = $_GET['id'];
    $denda->readOne();
    $form_data = $denda;
}
?>
<section id="denda" class="content-section">
    <h2>Kelola Data Denda</h2>

    <?php if ($action == 'create' || $action == 'edit'): ?>
        <h3><?php echo ($action == 'edit') ? 'Ubah' : 'Tambah'; ?> Data Denda</h3>
        <form action="index.php?page=denda" method="POST">
             <?php if ($action == 'edit'): ?>
                <input type="hidden" name="id_denda" value="<?php echo $form_data->id_denda; ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label for="nominal_per_hari">Nominal Denda per Hari (Rp)</label>
                <input type="number" name="nominal_per_hari" value="<?php echo $form_data->nominal_per_hari ?? ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="keterangan">Keterangan</label>
                <input type="text" name="keterangan" value="<?php echo $form_data->keterangan ?? ''; ?>">
            </div>

            <button type="submit" class="btn btn-simpan">Simpan Data</button>
            <a href="index.php?page=denda" class="btn btn-batal">Batal</a>
        </form>

    <?php else: ?>
        <a href="index.php?page=denda&action=create" class="btn btn-tambah"><i class="fas fa-plus"></i> Tambah Denda</a>
        <div class="data-table">
            <table>
                <thead>
                    <tr>
                        <th>Nominal per Hari</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $denda->read();
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);
                        echo "<tr>";
                        echo "<td>Rp " . number_format($nominal_per_hari, 0, ',', '.') . "</td>";
                        echo "<td>{$keterangan}</td>";
                        echo "<td>";
                        echo "<a href='index.php?page=denda&action=edit&id={$id_denda}' class='btn btn-edit'><i class='fas fa-edit'></i> Edit</a> ";
                        echo "<a href='index.php?page=denda&action=delete&id={$id_denda}' onclick='return confirm(\"Yakin ingin menghapus denda ini?\")' class='btn btn-hapus'><i class='fas fa-trash'></i> Hapus</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php
// pages/kategori.php
include_once 'classes/Kategori.php';
$kategori = new Kategori($db);

// Proses form jika ada data POST
if ($_POST) {
    $kategori->kategori = $_POST['kategori'];
    if (isset($_POST['id_kategori']) && !empty($_POST['id_kategori'])) {
        $kategori->id_kategori = $_POST['id_kategori'];
        if ($kategori->update()) {
            header("Location: index.php?page=kategori&message=update_success");
        }
    } else {
        if ($kategori->create()) {
            header("Location: index.php?page=kategori&message=create_success");
        }
    }
    exit;
}

// Proses hapus data
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $kategori->id_kategori = $_GET['id'];
    if ($kategori->delete()) {
        header("Location: index.php?page=kategori&message=delete_success");
    }
    exit;
}

// Ambil data untuk form edit
$action = $_GET['action'] ?? '';
$form_data = null;
if ($action == 'edit' && isset($_GET['id'])) {
    $kategori->id_kategori = $_GET['id'];
    $kategori->readOne();
    $form_data = $kategori;
}
?>

<section id="kategori" class="content-section">
    <h2>Kelola Data Kategori</h2>

    <?php if ($action == 'create' || $action == 'edit'): ?>
        <h3><?php echo ($action == 'edit') ? 'Ubah' : 'Tambah'; ?> Data Kategori</h3>
        <form action="index.php?page=kategori" method="POST">
            <?php if ($action == 'edit'): ?>
                <input type="hidden" name="id_kategori" value="<?php echo $form_data->id_kategori; ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label for="kategori">Nama Kategori</label>
                <input type="text" id="kategori" name="kategori" value="<?php echo $form_data->kategori ?? ''; ?>" required>
            </div>
            
            <button type="submit" class="btn btn-simpan">Simpan Data</button>
            <a href="index.php?page=kategori" class="btn btn-batal">Batal</a>
        </form>

    <?php else: ?>
        <a href="index.php?page=kategori&action=create" class="btn btn-tambah"><i class="fas fa-plus"></i> Tambah Kategori</a>
        
        <div class="data-table">
            <table>
                <thead>
                    <tr>
                        <th>Nama Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $kategori->read();
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);
                        echo "<tr>";
                        echo "<td>{$kategori}</td>";
                        echo "<td>";
                        echo "<a href='index.php?page=kategori&action=edit&id={$id_kategori}' class='btn btn-edit'><i class='fas fa-edit'></i> Edit</a> ";
                        echo "<a href='index.php?page=kategori&action=delete&id={$id_kategori}' onclick='return confirm(\"Menghapus kategori akan berpengaruh pada data buku. Yakin?\")' class='btn btn-hapus'><i class='fas fa-trash'></i> Hapus</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
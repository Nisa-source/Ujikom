<?php
// pages/user.php
include_once 'classes/User.php';
$user = new User($db);

// Proses form
if ($_POST) {
    $user->nama_user = $_POST['nama_user'];
    $user->nama_lengkap = $_POST['nama_lengkap'];
    $user->password = $_POST['password'];

    if (isset($_POST['id_user']) && !empty($_POST['id_user'])) {
        $user->id_user = $_POST['id_user'];
        if ($user->update()) {
            header("Location: index.php?page=user&message=update_success");
        }
    } else {
        // PERUBAHAN: Cek hasil dari fungsi create()
        if ($user->create()) {
            // Jika berhasil (true), tampilkan pesan sukses
            header("Location: index.php?page=user&message=create_success");
        } else {
            // Jika gagal (false), tampilkan pesan error duplikat
            header("Location: index.php?page=user&message=create_failed_duplicate");
        }
    }
    exit;
}

// Proses hapus
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $user->id_user = $_GET['id'];
    if ($user->delete()) {
        header("Location: index.php?page=user&message=delete_success");
    }
    exit;
}

// Ambil data untuk form edit
$action = $_GET['action'] ?? '';
$form_data = null;
if ($action == 'edit' && isset($_GET['id'])) {
    $user->id_user = $_GET['id'];
    $user->readOne();
    $form_data = $user;
}
?>
<section id="user" class="content-section">
    <h2>Kelola Data User</h2>
    
    <?php
    // BAGIAN BARU: Untuk menampilkan notifikasi
    if (isset($_GET['message'])) {
        $message = $_GET['message'];
        if ($message == 'create_success') {
            echo '<div class="alert alert-success">User baru berhasil ditambahkan.</div>';
        } elseif ($message == 'update_success') {
            echo '<div class="alert alert-success">Data user berhasil diperbarui.</div>';
        } elseif ($message == 'delete_success') {
            echo '<div class="alert alert-success">Data user berhasil dihapus.</div>';
        } elseif ($message == 'create_failed_duplicate') {
            echo '<div class="alert alert-danger"><strong>Gagal!</strong> Username sudah digunakan. Silakan pilih username lain.</div>';
        }
    }
    ?>

    <?php if ($action == 'create' || $action == 'edit'): ?>
        <h3><?php echo ($action == 'edit') ? 'Ubah' : 'Tambah'; ?> Data User</h3>
        <form action="index.php?page=user" method="POST">
             <?php if ($action == 'edit'): ?>
                <input type="hidden" name="id_user" value="<?php echo $form_data->id_user; ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label for="nama_lengkap">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="<?php echo $form_data->nama_lengkap ?? ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="nama_user">Username</label>
                <input type="text" name="nama_user" value="<?php echo $form_data->nama_user ?? ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" <?php echo ($action == 'create') ? 'required' : ''; ?>>
                <?php if ($action == 'edit'): ?>
                    <small>Kosongkan jika tidak ingin mengubah password.</small>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-simpan">Simpan Data</button>
            <a href="index.php?page=user" class="btn btn-batal">Batal</a>
        </form>

    <?php else: ?>
        <a href="index.php?page=user&action=create" class="btn btn-tambah"><i class="fas fa-plus"></i> Tambah User</a>
        <div class="data-table">
            <table>
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Nama Lengkap</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $user->read();
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);
                        echo "<tr>";
                        echo "<td>{$nama_user}</td>";
                        echo "<td>{$nama_lengkap}</td>";
                        echo "<td>";
                        echo "<a href='index.php?page=user&action=edit&id={$id_user}' class='btn btn-edit'><i class='fas fa-edit'></i> Edit</a> ";
                        echo "<a href='index.php?page=user&action=delete&id={$id_user}' onclick='return confirm(\"Yakin ingin menghapus user ini?\")' class='btn btn-hapus'><i class='fas fa-trash'></i> Hapus</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
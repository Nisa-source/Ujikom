<?php
// classes/Transaksi.php
class Transaksi {
    private $conn;

    // ... (properti yang sudah ada) ...
    public $id_pinjam;
    public $id_anggota;
    public $tgl_pinjam;
    public $lama_pinjam;
    public $id_user;
    public $id_buku_array;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function read() {
        // ... (fungsi read yang sudah ada, tidak perlu diubah) ...
        $query = "SELECT p.id_pinjam, p.tgl_pinjam, p.status_pinjam, a.nama AS nama_anggota, u.nama_user
                  FROM peminjaman p
                  JOIN anggota a ON p.id_anggota = a.id_anggota
                  JOIN user u ON p.id_user = u.id_user
                  ORDER BY p.tgl_pinjam DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function readOne() {
        // ... (fungsi readOne yang sudah ada, tidak perlu diubah) ...
        $query_peminjaman = "SELECT p.id_pinjam, p.tgl_pinjam, p.status_pinjam, p.lama_pinjam,
                                    a.nama AS nama_anggota, a.email AS email_anggota,
                                    u.nama_lengkap AS nama_user
                             FROM peminjaman p
                             JOIN anggota a ON p.id_anggota = a.id_anggota
                             JOIN user u ON p.id_user = u.id_user
                             WHERE p.id_pinjam = ? LIMIT 0,1";

        $stmt_peminjaman = $this->conn->prepare($query_peminjaman);
        $this->id_pinjam = htmlspecialchars(strip_tags($this->id_pinjam));
        $stmt_peminjaman->bindParam(1, $this->id_pinjam);
        $stmt_peminjaman->execute();
        $peminjaman_data = $stmt_peminjaman->fetch(PDO::FETCH_ASSOC);

        if (!$peminjaman_data) return null;

        $query_buku = "SELECT b.judul, b.pengarang, b.isbn
                       FROM detail_pinjam dp
                       JOIN buku b ON dp.id_buku = b.id_buku
                       WHERE dp.id_pinjam = ?";
        
        $stmt_buku = $this->conn->prepare($query_buku);
        $stmt_buku->bindParam(1, $this->id_pinjam);
        $stmt_buku->execute();
        $buku_data = $stmt_buku->fetchAll(PDO::FETCH_ASSOC);

        return [
            'peminjaman' => $peminjaman_data,
            'buku_dipinjam' => $buku_data
        ];
    }

    public function create() {
        // ... (fungsi create yang sudah ada, tidak perlu diubah) ...
        $query_peminjaman = "INSERT INTO peminjaman SET id_anggota=:id_anggota, tgl_pinjam=:tgl_pinjam, lama_pinjam=:lama_pinjam, id_user=:id_user";
        $stmt_peminjaman = $this->conn->prepare($query_peminjaman);

        $this->id_anggota = htmlspecialchars(strip_tags($this->id_anggota));
        $this->tgl_pinjam = htmlspecialchars(strip_tags($this->tgl_pinjam));
        $this->lama_pinjam = htmlspecialchars(strip_tags($this->lama_pinjam));
        $this->id_user = htmlspecialchars(strip_tags($this->id_user));

        $stmt_peminjaman->bindParam(":id_anggota", $this->id_anggota);
        $stmt_peminjaman->bindParam(":tgl_pinjam", $this->tgl_pinjam);
        $stmt_peminjaman->bindParam(":lama_pinjam", $this->lama_pinjam);
        $stmt_peminjaman->bindParam(":id_user", $this->id_user);

        if ($stmt_peminjaman->execute()) {
            $this->id_pinjam = $this->conn->lastInsertId();
            $query_detail = "INSERT INTO detail_pinjam SET id_pinjam=:id_pinjam, id_buku=:id_buku";
            $stmt_detail = $this->conn->prepare($query_detail);
            foreach ($this->id_buku_array as $id_buku) {
                $stmt_detail->bindParam(":id_pinjam", $this->id_pinjam);
                $stmt_detail->bindParam(":id_buku", htmlspecialchars(strip_tags($id_buku)));
                $stmt_detail->execute();
            }
            return true;
        }
        return false;
    }

    /**
     * FUNGSI BARU: Memproses pengembalian buku.
     * @return bool
     */
    public function processReturn() {
        // 1. Ambil data peminjaman yang relevan
        $query_data = "SELECT tgl_pinjam, lama_pinjam FROM peminjaman WHERE id_pinjam = ?";
        $stmt_data = $this->conn->prepare($query_data);
        $this->id_pinjam = htmlspecialchars(strip_tags($this->id_pinjam));
        $stmt_data->bindParam(1, $this->id_pinjam);
        $stmt_data->execute();
        $peminjaman = $stmt_data->fetch(PDO::FETCH_ASSOC);

        if (!$peminjaman) return false;

        // 2. Hitung tanggal jatuh tempo dan keterlambatan
        $tgl_pinjam = new DateTime($peminjaman['tgl_pinjam']);
        $lama_pinjam = (int)$peminjaman['lama_pinjam'];
        $tgl_jatuh_tempo = (clone $tgl_pinjam)->modify("+$lama_pinjam days");
        $tgl_sekarang = new DateTime();
        
        $total_denda = 0;
        if ($tgl_sekarang > $tgl_jatuh_tempo) {
            $selisih_hari = $tgl_sekarang->diff($tgl_jatuh_tempo)->days;

            // Ambil nominal denda per hari dari database
            $query_denda = "SELECT nominal_per_hari FROM denda LIMIT 1";
            $stmt_denda = $this->conn->prepare($query_denda);
            $stmt_denda->execute();
            $denda_per_hari = (int)$stmt_denda->fetch(PDO::FETCH_ASSOC)['nominal_per_hari'] ?? 0;

            $total_denda = $selisih_hari * $denda_per_hari;
        }

        // 3. Update tabel peminjaman
        $query_update = "UPDATE peminjaman SET
                            status_pinjam = 'Selesai',
                            tgl_kembali = :tgl_kembali,
                            total_denda = :total_denda
                         WHERE id_pinjam = :id_pinjam";
        
        $stmt_update = $this->conn->prepare($query_update);

        $tgl_kembali_str = $tgl_sekarang->format('Y-m-d');
        $stmt_update->bindParam(':tgl_kembali', $tgl_kembali_str);
        $stmt_update->bindParam(':total_denda', $total_denda);
        $stmt_update->bindParam(':id_pinjam', $this->id_pinjam);
        
        return $stmt_update->execute();
    }
}
?>
<?php
// classes/Buku.php
class Buku {
    private $conn;
    private $table_name = "buku";

    public $id_buku;
    public $judul;
    public $pengarang;
    public $penerbit;
    public $tahun;
    public $isbn;
    public $tgl_input;
    public $jml_halaman;
    public $id_kategori;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function read() {
        // Query ini menggabungkan tabel buku dan kategori untuk mendapatkan nama kategori
        $query = "SELECT b.*, k.kategori 
                  FROM " . $this->table_name . " b
                  LEFT JOIN kategori k ON b.id_kategori = k.id_kategori
                  ORDER BY b.judul ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " SET judul=:judul, pengarang=:pengarang, penerbit=:penerbit, tahun=:tahun, isbn=:isbn, tgl_input=:tgl_input, jml_halaman=:jml_halaman, id_kategori=:id_kategori";
        $stmt = $this->conn->prepare($query);

        $this->sanitize();

        $stmt->bindParam(":judul", $this->judul);
        $stmt->bindParam(":pengarang", $this->pengarang);
        $stmt->bindParam(":penerbit", $this->penerbit);
        $stmt->bindParam(":tahun", $this->tahun);
        $stmt->bindParam(":isbn", $this->isbn);
        $stmt->bindParam(":tgl_input", $this->tgl_input);
        $stmt->bindParam(":jml_halaman", $this->jml_halaman);
        $stmt->bindParam(":id_kategori", $this->id_kategori);
        
        return $stmt->execute();
    }

    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id_buku = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id_buku);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $this->judul = $row['judul'];
            $this->pengarang = $row['pengarang'];
            $this->penerbit = $row['penerbit'];
            $this->tahun = $row['tahun'];
            $this->isbn = $row['isbn'];
            $this->jml_halaman = $row['jml_halaman'];
            $this->id_kategori = $row['id_kategori'];
        }
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " SET judul=:judul, pengarang=:pengarang, penerbit=:penerbit, tahun=:tahun, isbn=:isbn, jml_halaman=:jml_halaman, id_kategori=:id_kategori WHERE id_buku=:id_buku";
        $stmt = $this->conn->prepare($query);

        $this->sanitize();

        $stmt->bindParam(":judul", $this->judul);
        $stmt->bindParam(":pengarang", $this->pengarang);
        $stmt->bindParam(":penerbit", $this->penerbit);
        $stmt->bindParam(":tahun", $this->tahun);
        $stmt->bindParam(":isbn", $this->isbn);
        $stmt->bindParam(":jml_halaman", $this->jml_halaman);
        $stmt->bindParam(":id_kategori", $this->id_kategori);
        $stmt->bindParam(":id_buku", $this->id_buku);

        return $stmt->execute();
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id_buku = ?";
        $stmt = $this->conn->prepare($query);
        $this->id_buku=htmlspecialchars(strip_tags($this->id_buku));
        $stmt->bindParam(1, $this->id_buku);
        return $stmt->execute();
    }

    private function sanitize() {
        // Membersihkan data input untuk mencegah XSS
        $this->judul = htmlspecialchars(strip_tags($this->judul));
        $this->pengarang = htmlspecialchars(strip_tags($this->pengarang));
        $this->penerbit = htmlspecialchars(strip_tags($this->penerbit));
        $this->tahun = htmlspecialchars(strip_tags($this->tahun));
        $this->isbn = htmlspecialchars(strip_tags($this->isbn));
        $this->jml_halaman = htmlspecialchars(strip_tags($this->jml_halaman));
        $this->id_kategori = htmlspecialchars(strip_tags($this->id_kategori));
        if(!empty($this->id_buku)) {
            $this->id_buku = htmlspecialchars(strip_tags($this->id_buku));
        }
    }
}
?>
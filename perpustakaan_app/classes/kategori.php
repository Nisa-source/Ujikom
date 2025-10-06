<?php
// classes/Kategori.php
class Kategori {
    private $conn;
    private $table_name = "kategori";

    // Properti
    public $id_kategori;
    public $kategori;

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Membaca semua data kategori dari database.
     * @return PDOStatement
     */
    public function read() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY kategori ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    /**
     * Menambah kategori baru ke database.
     * @return bool
     */
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " SET kategori=:kategori";
        $stmt = $this->conn->prepare($query);

        $this->kategori = htmlspecialchars(strip_tags($this->kategori));
        $stmt->bindParam(":kategori", $this->kategori);

        return $stmt->execute();
    }

    /**
     * Membaca satu data kategori untuk form edit.
     */
    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id_kategori = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id_kategori);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $this->kategori = $row['kategori'];
        }
    }

    /**
     * Memperbarui data kategori.
     * @return bool
     */
    public function update() {
        $query = "UPDATE " . $this->table_name . " SET kategori = :kategori WHERE id_kategori = :id_kategori";
        $stmt = $this->conn->prepare($query);

        $this->kategori = htmlspecialchars(strip_tags($this->kategori));
        $this->id_kategori = htmlspecialchars(strip_tags($this->id_kategori));

        $stmt->bindParam(':kategori', $this->kategori);
        $stmt->bindParam(':id_kategori', $this->id_kategori);

        return $stmt->execute();
    }

    /**
     * Menghapus data kategori.
     * @return bool
     */
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id_kategori = ?";
        $stmt = $this->conn->prepare($query);

        $this->id_kategori = htmlspecialchars(strip_tags($this->id_kategori));
        $stmt->bindParam(1, $this->id_kategori);

        return $stmt->execute();
    }
}
?>
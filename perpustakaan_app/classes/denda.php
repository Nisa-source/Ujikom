<?php
// classes/Denda.php
class Denda {
    private $conn;
    private $table_name = "denda";

    public $id_denda;
    public $nominal_per_hari;
    public $keterangan;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function read() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY nominal_per_hari ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " SET nominal_per_hari=:nominal, keterangan=:keterangan";
        $stmt = $this->conn->prepare($query);
        $this->sanitize();
        $stmt->bindParam(":nominal", $this->nominal_per_hari);
        $stmt->bindParam(":keterangan", $this->keterangan);
        return $stmt->execute();
    }
    
    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id_denda = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id_denda);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $this->nominal_per_hari = $row['nominal_per_hari'];
            $this->keterangan = $row['keterangan'];
        }
    }
    
    public function update() {
        $query = "UPDATE " . $this->table_name . " SET nominal_per_hari=:nominal, keterangan=:keterangan WHERE id_denda=:id";
        $stmt = $this->conn->prepare($query);
        $this->sanitize();
        $stmt->bindParam(":nominal", $this->nominal_per_hari);
        $stmt->bindParam(":keterangan", $this->keterangan);
        $stmt->bindParam(":id", $this->id_denda);
        return $stmt->execute();
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id_denda = ?";
        $stmt = $this->conn->prepare($query);
        $this->id_denda = htmlspecialchars(strip_tags($this->id_denda));
        $stmt->bindParam(1, $this->id_denda);
        return $stmt->execute();
    }

    private function sanitize() {
        $this->nominal_per_hari = htmlspecialchars(strip_tags($this->nominal_per_hari));
        $this->keterangan = htmlspecialchars(strip_tags($this->keterangan));
        if(!empty($this->id_denda)) {
            $this->id_denda = htmlspecialchars(strip_tags($this->id_denda));
        }
    }
}
?>
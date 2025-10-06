<?php
// classes/Anggota.php
class Anggota {
    private $conn;
    private $table_name = "anggota";

    public $id_anggota;
    public $nama;
    public $alamat;
    public $no_hp;
    public $email;
    public $tgl_lahir;
    public $tgl_daftar;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function read() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY nama ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " SET nama=:nama, alamat=:alamat, no_hp=:no_hp, email=:email, tgl_lahir=:tgl_lahir, tgl_daftar=:tgl_daftar";
        $stmt = $this->conn->prepare($query);
        $this->sanitize();
        $stmt->bindParam(":nama", $this->nama);
        $stmt->bindParam(":alamat", $this->alamat);
        $stmt->bindParam(":no_hp", $this->no_hp);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":tgl_lahir", $this->tgl_lahir);
        $stmt->bindParam(":tgl_daftar", $this->tgl_daftar);
        return $stmt->execute();
    }
    
    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id_anggota = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id_anggota);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if($row) {
            $this->nama = $row['nama'];
            $this->alamat = $row['alamat'];
            $this->no_hp = $row['no_hp'];
            $this->email = $row['email'];
            $this->tgl_lahir = $row['tgl_lahir'];
        }
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " SET nama=:nama, alamat=:alamat, no_hp=:no_hp, email=:email, tgl_lahir=:tgl_lahir WHERE id_anggota=:id_anggota";
        $stmt = $this->conn->prepare($query);
        $this->sanitize();
        $stmt->bindParam(":nama", $this->nama);
        $stmt->bindParam(":alamat", $this->alamat);
        $stmt->bindParam(":no_hp", $this->no_hp);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":tgl_lahir", $this->tgl_lahir);
        $stmt->bindParam(":id_anggota", $this->id_anggota);
        return $stmt->execute();
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id_anggota = ?";
        $stmt = $this->conn->prepare($query);
        $this->id_anggota=htmlspecialchars(strip_tags($this->id_anggota));
        $stmt->bindParam(1, $this->id_anggota);
        return $stmt->execute();
    }

    private function sanitize() {
        $this->nama = htmlspecialchars(strip_tags($this->nama));
        $this->alamat = htmlspecialchars(strip_tags($this->alamat));
        $this->no_hp = htmlspecialchars(strip_tags($this->no_hp));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->tgl_lahir = htmlspecialchars(strip_tags($this->tgl_lahir));
        if(!empty($this->tgl_daftar)) {
            $this->tgl_daftar = htmlspecialchars(strip_tags($this->tgl_daftar));
        }
        if(!empty($this->id_anggota)) {
            $this->id_anggota = htmlspecialchars(strip_tags($this->id_anggota));
        }
    }
}
?>
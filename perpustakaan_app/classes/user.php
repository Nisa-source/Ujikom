<?php
// classes/User.php
class User {
    private $conn;
    private $table_name = "user";

    public $id_user;
    public $nama_user;
    public $password;
    public $nama_lengkap;

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * FUNGSI BARU: Untuk mengecek apakah username sudah ada.
     * @return bool
     */
    public function isUsernameExists() {
        $query = "SELECT id_user FROM " . $this->table_name . " WHERE nama_user = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        
        $this->nama_user = htmlspecialchars(strip_tags($this->nama_user));
        $stmt->bindParam(1, $this->nama_user);
        
        $stmt->execute();
        
        // Jika ditemukan baris data, berarti username sudah ada
        if ($stmt->rowCount() > 0) {
            return true;
        }
        return false;
    }
    
    public function read() {
        $query = "SELECT id_user, nama_user, nama_lengkap FROM " . $this->table_name . " ORDER BY nama_user ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function create() {
        // PERUBAHAN: Cek dulu username sebelum insert
        if ($this->isUsernameExists()) {
            return false; // Kembalikan false jika username sudah ada
        }
        
        // Jika tidak ada, lanjutkan proses insert
        $query = "INSERT INTO " . $this->table_name . " SET nama_user=:nama_user, password=:password, nama_lengkap=:nama_lengkap";
        $stmt = $this->conn->prepare($query);
        $this->sanitize();
        // Hash password sebelum disimpan
        $this->password = password_hash($this->password, PASSWORD_BCRYPT);
        $stmt->bindParam(":nama_user", $this->nama_user);
        $stmt->bindParam(":password", $this->password);
        $stmt->bindParam(":nama_lengkap", $this->nama_lengkap);
        
        // Hanya kembalikan true jika eksekusi berhasil
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function readOne() {
        $query = "SELECT id_user, nama_user, nama_lengkap FROM " . $this->table_name . " WHERE id_user = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id_user);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $this->nama_user = $row['nama_user'];
            $this->nama_lengkap = $row['nama_lengkap'];
        }
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " SET nama_user = :nama_user, nama_lengkap = :nama_lengkap";
        if (!empty($this->password)) {
            $query .= ", password = :password";
        }
        $query .= " WHERE id_user = :id_user";

        $stmt = $this->conn->prepare($query);
        $this->sanitize();
        $stmt->bindParam(':nama_user', $this->nama_user);
        $stmt->bindParam(':nama_lengkap', $this->nama_lengkap);
        $stmt->bindParam(':id_user', $this->id_user);

        if (!empty($this->password)) {
            $this->password = password_hash($this->password, PASSWORD_BCRYPT);
            $stmt->bindParam(':password', $this->password);
        }
        return $stmt->execute();
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id_user = ?";
        $stmt = $this->conn->prepare($query);
        $this->id_user = htmlspecialchars(strip_tags($this->id_user));
        $stmt->bindParam(1, $this->id_user);
        return $stmt->execute();
    }
    
    private function sanitize() {
        $this->nama_user = htmlspecialchars(strip_tags($this->nama_user));
        $this->nama_lengkap = htmlspecialchars(strip_tags($this->nama_lengkap));
        if(!empty($this->id_user)) {
           $this->id_user = htmlspecialchars(strip_tags($this->id_user));
        }
    }
}
?>
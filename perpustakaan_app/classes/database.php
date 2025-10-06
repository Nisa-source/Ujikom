<?php
// classes/Database.php

/**
 * Class Database
 * Mengelola koneksi ke database menggunakan PDO.
 * Dibuat sebagai Singleton untuk memastikan hanya ada satu koneksi aktif.
 */
class Database {
    private $host;
    private $db_name;
    private $username;
    private $password;
    public $conn;

    /**
     * Konstruktor untuk inisialisasi properti koneksi.
     */
    public function __construct() {
        $this->host = DB_HOST;
        $this->db_name = DB_NAME;
        $this->username = DB_USER;
        $this->password = DB_PASS;
    }

    /**
     * Membuat dan mengembalikan koneksi database.
     * @return PDO|null Koneksi PDO atau null jika gagal.
     */
    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->exec("set names utf8");
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        return $this->conn;
    }
}
?>
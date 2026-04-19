<?php
class Database {
    public $db;
    private $host = "localhost";
    private $username = "root";   
    private $password = ""; 
    private $database = "maroon_audio"; // Nama DB disesuaikan

    public function __construct() {
        try {
            // Koneksi awal untuk mengecek/membuat database
            $conn = new mysqli($this->host, $this->username, $this->password);
            $conn->query("CREATE DATABASE IF NOT EXISTS $this->database");
            
            $this->db = new mysqli($this->host, $this->username, $this->password, $this->database);
            if ($this->db->connect_error) {
                die("Gagal terkoneksi ke database.");
            }
            $this->createTable();
        } catch (mysqli_sql_exception $e) {
            die("Kesalahan terjadi pada database.");
        }
    }

    public function __destruct() {
        if ($this->db) $this->db->close();
    }

    private function createTable() {
        // Tabel disesuaikan untuk produk audio
        $sql = "CREATE TABLE IF NOT EXISTS products (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            nama_produk VARCHAR(100) NOT NULL,
            merk VARCHAR(50) NOT NULL,
            harga INT(11) NOT NULL,
            kategori VARCHAR(50) NOT NULL
        )";
        $this->db->query($sql);
    }

    public function insertProduct($nama, $merk, $harga, $kategori) {
        $stmt = $this->db->prepare("INSERT INTO products (nama_produk, merk, harga, kategori) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssis", $nama, $merk, $harga, $kategori);
        return $stmt->execute();
    }

    public function getAllProducts() {
        $data = [];
        $result = $this->db->query("SELECT * FROM products ORDER BY id DESC");
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }

    public function getProduct($id) {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function updateProduct($id, $nama, $merk, $harga, $kategori) {
        $stmt = $this->db->prepare("UPDATE products SET nama_produk=?, merk=?, harga=?, kategori=? WHERE id=?");
        $stmt->bind_param("ssisi", $nama, $merk, $harga, $kategori, $id);
        return $stmt->execute();
    }

    public function deleteProduct($id) {
        $stmt = $this->db->prepare("DELETE FROM products WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>
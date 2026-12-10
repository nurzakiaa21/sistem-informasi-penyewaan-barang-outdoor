<?php

require_once __DIR__ . '/../config/Database.php';

class BarangService {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function ambilBarangTersedia() {
        $query = "SELECT * FROM barang WHERE stok > 0 ORDER BY nama_barang ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ambilBarangById(int $id) {
        $query = "SELECT * FROM barang WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function kurangiStok(int $id) {
        $query = "UPDATE barang SET stok = stok - 1 WHERE id = :id AND stok > 0";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function tambahStok(int $id) {
        $query = "UPDATE barang SET stok = stok + 1 WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}

?>

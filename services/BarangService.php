<?php
// Memulai blok kode PHP

require_once __DIR__ . '/../config/Database.php';
// Memanggil file koneksi database menggunakan path direktori absolut agar aman

class BarangService {
    // Membuat kelas BarangService untuk mengatur manajemen data barang dan stok
    private $conn;
    // Properti privat untuk menyimpan objek koneksi database

    public function __construct() {
        // Konstruktor yang otomatis dijalankan saat objek BarangService dipanggil
        $database = new Database();
        // Membuat objek baru dari kelas Database
        $this->conn = $database->getConnection();
        // Mengambil koneksi PDO dan menyimpannya ke properti $conn
    }

    public function ambilBarangTersedia() {
        // Fungsi untuk mengambil daftar barang yang stoknya masih lebih dari 0
        $query = "SELECT * FROM barang WHERE stok > 0 ORDER BY nama_barang ASC";
        // Menyiapkan query SQL untuk memilih barang yang stoknya > 0 diurutkan berdasarkan nama
        $stmt = $this->conn->prepare($query);
        // Mempersiapkan query menggunakan PDO
        $stmt->execute();
        // Menjalankan query di database
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
        // Mengembalikan seluruh hasil data barang dalam bentuk array asosiatif
    }

    public function ambilBarangById(int $id) {
        // Fungsi untuk mengambil detail satu barang berdasarkan ID yang dipilih
        $query = "SELECT * FROM barang WHERE id = :id LIMIT 1";
        // Menyiapkan query SQL untuk mencari barang berdasarkan ID dengan batas 1 data
        $stmt = $this->conn->prepare($query);
        // Mempersiapkan query
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        // Mengikat parameter ID dengan tipe data integer untuk keamanan
        $stmt->execute();
        // Menjalankan query
        return $stmt->fetch(PDO::FETCH_ASSOC);
        // Mengembalikan data tunggal barang
    }

    public function kurangiStok(int $id) {
        // Fungsi untuk mengurangi jumlah stok barang sebanyak 1 ketika berhasil disewa
        $query = "UPDATE barang SET stok = stok - 1 WHERE id = :id AND stok > 0";
        // Menyiapkan query SQL untuk mengurangi kolom stok sebesar 1
        $stmt = $this->conn->prepare($query);
        // Mempersiapkan query
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        // Mengikat parameter ID
        return $stmt->execute();
        // Menjalankan query dan mengembalikan status berhasil/gagal
    }

    public function tambahStok(int $id) {
        // Fungsi baru untuk mengembalikan/menambah stok barang sebanyak 1 saat barang dikembalikan
        $query = "UPDATE barang SET stok = stok + 1 WHERE id = :id";
        // Menyiapkan query SQL untuk menambah kolom stok sebesar 1
        $stmt = $this->conn->prepare($query);
        // Mempersiapkan query
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        // Mengikat parameter ID
        return $stmt->execute();
        // Menjalankan query dan mengembalikan status berhasil/gagal
    }
}
// Akhir dari kelas BarangService
?>
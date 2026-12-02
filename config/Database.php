<?php
// Memulai blok kode PHP

class Database {
    // Mendefinisikan kelas Database untuk membungkus logika koneksi
    private $host = "localhost";
    // Menyimpan alamat server database (localhost)
    private $db_name = "db_penyewaan_outdoor";
    // Menyimpan nama database yang sudah dibuat di phpMyAdmin
    private $username = "root";
    // Menyimpan username default MySQL (root)
    private $password = "";
    // Menyimpan password database (kosong untuk default XAMPP)
    public $conn;
    // Variabel publik untuk menampung objek koneksi yang berhasil dibuat

    public function getConnection() {
        // Fungsi publik untuk mengembalikan objek koneksi database
        $this->conn = null;
        // Mengatur nilai awal variabel koneksi menjadi null (kosong)
        
        try {
            // Blok try untuk mencoba menjalankan koneksi yang berisiko error
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username,$this->password);
            // Membuat objek PDO baru dengan parameter host, nama database, user, dan password
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // Mengatur mode penanganan error PDO agar memunculkan Exception jika terjadi kesalahan
            
        } catch(PDOException $exception) {
            // Blok catch untuk menangkap error jika koneksi gagal
            echo "Koneksi database gagal: " . $exception->getMessage();
            // Menampilkan pesan error jika koneksi gagal tersambung
        }
        
        return $this->conn;
        // Mengembalikan nilai objek koneksi ($conn) ke tempat yang memanggilnya
    }
}
// Akhir dari kelas Database
?>
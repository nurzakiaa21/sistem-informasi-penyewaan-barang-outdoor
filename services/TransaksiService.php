<?php
require_once __DIR__ . '/../config/Database.php';

class TransaksiService {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Menyimpan transaksi baru lengkap dengan jaminan dan tanggal sewa
    public function simpanTransaksi(string $penyewa, string $jaminan, int $idBarang, string $namaBarang, int $lamaSewa, float $totalBiaya, string $tglMulai, string $tglKembaliRencana) {
        $query = "INSERT INTO transaksi_sewa (nama_penyewa, jaminan_identitas, id_barang, nama_barang, lama_sewa, total_biaya, tanggal_mulai, tanggal_kembali_rencana, status) 
                  VALUES (:penyewa, :jaminan, :id_barang, :barang, :lama, :biaya, :tgl_mulai, :tgl_kembali, 'Sedang Disewa')";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':penyewa', $penyewa);
        $stmt->bindParam(':jaminan', $jaminan);
        $stmt->bindParam(':id_barang', $idBarang, PDO::PARAM_INT);
        $stmt->bindParam(':barang', $namaBarang);
        $stmt->bindParam(':lama', $lamaSewa);
        $stmt->bindParam(':biaya', $totalBiaya);
        $stmt->bindParam(':tgl_mulai', $tglMulai);
        $stmt->bindParam(':tgl_kembali', $tglKembaliRencana);
        
        return $stmt->execute();
    }

    public function ambilSemuaTransaksi() {
        $query = "SELECT * FROM transaksi_sewa ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ambilTransaksiById(int $idTransaksi) {
        $query = "SELECT * FROM transaksi_sewa WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $idTransaksi, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Proses pengembalian dengan pengecekan dan perhitungan denda keterlambatan otomatis
    public function prosesPengembalian(int $idTransaksi, float $denda) {
        $query = "UPDATE transaksi_sewa SET status = 'Sudah Dikembalikan', denda = :denda WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':denda', $denda);
        $stmt->bindParam(':id', $idTransaksi, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>
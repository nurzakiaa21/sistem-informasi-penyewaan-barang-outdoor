<?php
// Memulai blok kode PHP

require_once 'SewaInterface.php';
// Memanggil file SewaInterface.php agar dapat digunakan di dalam kelas ini

abstract class BarangOutdoor implements SewaInterface {
    // Membuat kelas abstrak BarangOutdoor yang mengimplementasikan SewaInterface
    private string $namaBarang;
    // Properti privat untuk menyimpan nama barang (enkapsulasi ketat)
    protected float $hargaHarian;
    // Properti protected agar dapat diakses oleh kelas anak (turunannya)
    private int $lamaSewa; 
    // Properti privat untuk menyimpan jumlah hari sewa

    public function __construct(string $namaBarang, float $hargaHarian, int $lamaSewa) {
        // Konstruktor yang otomatis dijalankan saat objek dari kelas ini dibuat
        $this->namaBarang = $namaBarang;
        // Memasukkan parameter nama ke properti privat
        $this->hargaHarian = $hargaHarian;
        // Memasukkan parameter harga ke properti protected
        
        if ($lamaSewa <= 0) {
            // Melakukan validasi: jika lama sewa 0 atau negatif...
            throw new Exception("Lama sewa minimal 1 hari!");
            // ...maka lemparkan pesan kesalahan (Exception Handling)
        }
        $this->lamaSewa = $lamaSewa;
        // Jika validasi lolos, masukkan nilai lama sewa ke properti
    }

    public function getNamaBarang(): string {
        // Fungsi getter publik untuk mengambil nilai nama barang dari luar kelas
        return $this->namaBarang;
        // Mengembalikan nilai properti namaBarang
    }

    public function getLamaSewa(): int {
        // Fungsi getter publik untuk mengambil nilai lama sewa dari luar kelas
        return $this->lamaSewa;
        // Mengembalikan nilai properti lamaSewa
    }

    abstract public function hitungBiayaSewa(): float;
    // Metode abstrak yang wajib ditulis ulang (overridden) oleh kelas turunannya (Polymorphism)
}
// Akhir dari abstract class
?>
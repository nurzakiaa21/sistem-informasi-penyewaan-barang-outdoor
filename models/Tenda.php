<?php
// Memulai blok kode PHP

require_once 'BarangOutdoor.php';
// Memanggil file induk BarangOutdoor.php

class Tenda extends BarangOutdoor {
    // Membuat kelas Tenda yang mewarisi (extends) sifat dari BarangOutdoor
    public function hitungBiayaSewa(): float {
        // Mengisi (implementasi) metode abstrak hitungBiayaSewa dari kelas induk
        return $this->hargaHarian * $this->getLamaSewa();
        // Menghitung total biaya sewa: harga harian dikalikan dengan lama sewa
    }
}
// Akhir dari kelas Tenda
?>
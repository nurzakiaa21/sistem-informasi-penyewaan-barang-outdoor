<?php
// Memulai blok kode PHP

require_once 'BarangOutdoor.php';
// Memanggil file induk BarangOutdoor.php

class Carrier extends BarangOutdoor {
    // Membuat kelas Carrier yang mewarisi sifat dari BarangOutdoor
    public function hitungBiayaSewa(): float {
        // Mengisi metode abstrak hitungBiayaSewa dari kelas induk
        return $this->hargaHarian * $this->getLamaSewa();
        // Menghitung total biaya sewa: harga harian dikalikan dengan lama sewa
    }
}
// Akhir dari kelas Carrier
?>
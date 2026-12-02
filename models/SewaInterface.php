<?php
// Memulai blok kode PHP

interface SewaInterface {
    // Membuat sebuah interface bernama SewaInterface (Kontrak OOP)
    public function hitungBiayaSewa(): float;
    // Mendeklarasikan fungsi abstrak yang wajib diimplementasikan oleh kelas anak, dengan tipe data kembalian float
}
// Akhir dari interface
?>
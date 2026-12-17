<?php

require_once 'SewaInterface.php';

abstract class BarangOutdoor implements SewaInterface {
    private string $namaBarang;
    protected float $hargaHarian;
    private int $lamaSewa; 

    public function __construct(string $namaBarang, float $hargaHarian, int $lamaSewa) {
        $this->namaBarang = $namaBarang;
        $this->hargaHarian = $hargaHarian;
        
        if ($lamaSewa <= 0) {
            throw new Exception("Lama sewa minimal 1 hari!");
        }
        $this->lamaSewa = $lamaSewa;
    }

    public function getNamaBarang(): string {
        return $this->namaBarang;
    }

    public function getLamaSewa(): int {
        return $this->lamaSewa;
    }

    abstract public function hitungBiayaSewa(): float;
    // Metode abstrak yang wajib ditulis ulang (overridden) oleh kelas turunannya (Polymorphism)
}
// Akhir dari abstract class
?>

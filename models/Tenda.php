<?php

require_once 'BarangOutdoor.php';

class Tenda extends BarangOutdoor {
    public function hitungBiayaSewa(): float {
        return $this->hargaHarian * $this->getLamaSewa();
    }
}
?>

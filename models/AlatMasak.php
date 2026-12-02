<?php
require_once 'BarangOutdoor.php';

class AlatMasak extends BarangOutdoor {
    public function hitungBiayaSewa(): float {
        return $this->hargaHarian * $this->getLamaSewa();
    }
}
?>
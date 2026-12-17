<?php

require_once 'BarangOutdoor.php';

class Carrier extends BarangOutdoor {
    public function hitungBiayaSewa(): float {
        return $this->hargaHarian * $this->getLamaSewa();
    }
}

?>

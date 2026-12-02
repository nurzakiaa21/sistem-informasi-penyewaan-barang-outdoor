<?php
require_once 'config/Database.php';

$database = new Database();
$db = $database->getConnection();

if ($db) {
    echo "Hore! Koneksi database berhasil terhubung!";
} else {
    echo "Yah, koneksi gagal.";
}
?>
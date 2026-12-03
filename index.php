<?php
// Memanggil kelas model OOP dan service database
require_once 'models/Tenda.php';
require_once 'models/Carrier.php';
require_once 'models/AlatMasak.php';
require_once 'services/TransaksiService.php';
require_once 'services/BarangService.php';

// Instansiasi objek layanan database
$transaksiService = new TransaksiService();
$barangService = new BarangService();

$pesan = "";
$error = "";

// 2. PROSES KETIKA TOMBOL "KEMBALIKAN" DIKLIK
if (isset($_GET['aksi']) && $_GET['aksi'] === 'kembali' && isset($_GET['id'])) {
    try {
        $idTransaksi = (int)$_GET['id'];
        $transaksi = $transaksiService->ambilTransaksiById($idTransaksi);
        
        if ($transaksi && $transaksi['status'] === 'Sedang Disewa') {
            $tglRencana = new DateTime($transaksi['tanggal_kembali_rencana']);
            $tglHariIni = new DateTime();
            
            $denda = 0;
            if ($tglHariIni > $tglRencana) {
                $selisihHari = $tglRencana->diff($tglHariIni)->days;
                $tarifDendaPerHari = 15000; // Tarif denda keterlambatan Rp 15.000 / hari
                $denda = $selisihHari * $tarifDendaPerHari;
            }

            $transaksiService->prosesPengembalian($idTransaksi, $denda);
            
            if (!empty($transaksi['id_barang'])) {
                $barangService->tambahStok($transaksi['id_barang']);
            }
            
            header("Location: index.php");
            exit;
        } else {
            throw new Exception("Transaksi tidak valid atau sudah diselesaikan.");
        }
    } catch (Exception $e) {
        $error = "Gagal memproses pengembalian: " . $e->getMessage();
    }
}

// 1. PROSES KETIKA TOMBOL "PROSES SEWA" DITEKAN
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi']) && $_POST['aksi'] === 'sewa') {
    try {
        $namaPenyewa = trim($_POST['nama_penyewa'] ?? '');
        $jaminanIdentitas = trim($_POST['jaminan_identitas'] ?? '');
        $idBarang = (int)($_POST['id_barang'] ?? 0);
        $tglMulai = $_POST['tanggal_mulai'] ?? date('Y-m-d');
        $tglKembaliRencana = $_POST['tanggal_kembali_rencana'] ?? date('Y-m-d');

        if (empty($namaPenyewa) || empty($jaminanIdentitas)) {
            throw new Exception("Nama penyewa dan jaminan identitas wajib diisi!");
        }

        $datetime1 = new DateTime($tglMulai);
        $datetime2 = new DateTime($tglKembaliRencana);
        $interval = $datetime1->diff($datetime2);
        $lamaSewa = (int)$interval->format('%r%a');

        if ($lamaSewa <= 0) {
            throw new Exception("Rencana tanggal pengembalian harus setelah tanggal mulai sewa!");
        }

        $dataBarang = $barangService->ambilBarangById($idBarang);
        if (!$dataBarang || $dataBarang['stok'] <= 0) {
            throw new Exception("Barang tidak ditemukan atau stok sudah habis!");
        }

        $objekSewa = null;
        $kategori = strtolower(trim($dataBarang['kategori'] ?? ''));

        if ($kategori === 'tenda') {
            $objekSewa = new Tenda($dataBarang['nama_barang'], (float)$dataBarang['harga_sewa'], $lamaSewa);
        } elseif ($kategori === 'carrier' || $kategori === 'tas carrier') {
            $objekSewa = new Carrier($dataBarang['nama_barang'], (float)$dataBarang['harga_sewa'], $lamaSewa);
        } elseif ($kategori === 'alat masak' || $kategori === 'alat_masak') {
            $objekSewa = new AlatMasak($dataBarang['nama_barang'], (float)$dataBarang['harga_sewa'], $lamaSewa);
        } else {
            throw new Exception("Kategori barang tidak valid: " . ($dataBarang['kategori'] ?? 'Kosong'));
        }

        $totalBiaya = $objekSewa->hitungBiayaSewa();

        $transaksiService->simpanTransaksi($namaPenyewa, $jaminanIdentitas, $idBarang, $objekSewa->getNamaBarang(), $lamaSewa, $totalBiaya, $tglMulai, $tglKembaliRencana);
        $barangService->kurangiStok($idBarang);

        header("Location: index.php");
        exit;

    } catch (Exception $e) {
        $error = "Terjadi Kesalahan: " . $e->getMessage();
    }
}

$daftarBarang = $barangService->ambilBarangTersedia();
$riwayat = $transaksiService->ambilSemuaTransaksi();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Informasi Penyewaan Barang Outdoor</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        .badge-disewa { background-color: #f39c12; color: white; padding: 4px 8px; border-radius: 4px; font-size: 12px; }
        .badge-kembali { background-color: #27ae60; color: white; padding: 4px 8px; border-radius: 4px; font-size: 12px; }
        .btn-kembali { background-color: #e67e22; color: white; padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 13px; font-weight: bold; }
        .btn-kembali:hover { background-color: #d35400; }
        .text-danger { color: #c0392b; font-weight: bold; }
        .info-denda { background: #fdf2e9; border-left: 4px solid #e67e22; padding: 10px; margin-bottom: 15px; font-size: 13px; color: #d35400; }
    </style>
</head>
<body>
<div class="container">
    <h2>Sistem Informasi Penyewaan Barang Outdoor</h2>

    <?php if (!empty($pesan)): ?>
        <div class="alert-success"><?= $pesan; ?></div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="alert-error"><?= $error; ?></div>
    <?php endif; ?>

    <!-- Informasi Kebijakan Denda -->
    <div class="info-denda">
        <strong>Perhatian Kebijakan Denda:</strong> Keterlambatan pengembalian barang dari tanggal rencana akan dikenakan denda otomatis sebesar **Rp 15.000 per hari**.
    </div>

    <!-- Form Penyewaan -->
    <form method="POST" action="">
        <input type="hidden" name="aksi" value="sewa">
        
        <div class="form-group">
            <label>Nama Penyewa:</label>
            <input type="text" name="nama_penyewa" required placeholder="Masukkan nama lengkap">
        </div>

        <div class="form-group">
            <label>Jaminan Identitas (No. KTP / SIM):</label>
            <input type="text" name="jaminan_identitas" required placeholder="Contoh: 7371xxxxxxxxxxxx">
        </div>

        <div class="form-group">
            <label>Pilih Barang Outdoor:</label>
            <select name="id_barang" required>
                <?php if (count($daftarBarang) > 0): ?>
                    <?php foreach ($daftarBarang as $brg): ?>
                        <option value="<?= $brg['id']; ?>">
                            <?= htmlspecialchars($brg['nama_barang']); ?> (<?= htmlspecialchars($brg['kategori']); ?>) - Rp <?= number_format($brg['harga_sewa'], 0, ',', '.'); ?>/hari (Stok: <?= $brg['stok']; ?>)
                        </option>
                    <?php endforeach; ?>
                <?php else: ?>
                    <option value="">Semua stok barang sedang kosong</option>
                <?php endif; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Tanggal Mulai Sewa:</label>
            <input type="date" name="tanggal_mulai" required value="<?= date('Y-m-d'); ?>">
        </div>

        <div class="form-group">
            <label>Rencana Tanggal Pengembalian:</label>
            <input type="date" name="tanggal_kembali_rencana" required value="<?= date('Y-m-d', strtotime('+1 day')); ?>">
        </div>

        <button type="submit">Proses & Simpan Pemesanan</button>
    </form>

    <br>
    <h3>Riwayat Transaksi, Jaminan & Denda</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Penyewa & Jaminan</th>
                <th>Barang</th>
                <th>Jadwal Sewa</th>
                <th>Biaya Sewa</th>
                <th>Denda Keterlambatan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($riwayat) > 0): ?>
                <?php foreach ($riwayat as $row): ?>
                    <tr>
                        <td><?= $row['id']; ?></td>
                        <td>
                            <strong><?= htmlspecialchars($row['nama_penyewa']); ?></strong><br>
                            <small style="color: #666;">Jaminan: <?= htmlspecialchars($row['jaminan_identitas'] ?? '-'); ?></small>
                        </td>
                        <td><?= htmlspecialchars($row['nama_barang']); ?></td>
                        <td>
                            <small>Mulai: <?= $row['tanggal_mulai'] ?? '-'; ?></small><br>
                            <small>Kembali: <?= $row['tanggal_kembali_rencana'] ?? '-'; ?></small>
                        </td>
                        <td>Rp <?= number_format($row['total_biaya'], 0, ',', '.'); ?></td>
                        <td>
                            <?php if (isset($row['denda']) && $row['denda'] > 0): ?>
                                <span class="text-danger">Rp <?= number_format($row['denda'], 0, ',', '.'); ?></span>
                            <?php else: ?>
                                <span style="color: #27ae60;">Rp 0 (Tepat Waktu)</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (($row['status'] ?? '') === 'Sudah Dikembalikan'): ?>
                                <span class="badge-kembali">Dikembalikan</span>
                            <?php else: ?>
                                <span class="badge-disewa">Sedang Disewa</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (($row['status'] ?? '') === 'Sedang Disewa'): ?>
                                <a href="index.php?aksi=kembali&id=<?= $row['id']; ?>" class="btn-kembali" onclick="return confirm('Proses pengembalian barang ini?')">Kembalikan</a>
                            <?php else: ?>
                                <span style="color: #7f8c8d; font-size: 13px;">Selesai</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" style="text-align: center;">Belum ada data transaksi.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>

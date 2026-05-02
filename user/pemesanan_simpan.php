<?php
require_once '../config/koneksi.php';
require_once '../includes/auth_check.php';

requireUser();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $tipe_id = (int)$_POST['tipe_id'];
    $harga_sewa = (float)$_POST['harga_sewa'];
    $tanggal_mulai = bersihkan($conn, $_POST['tanggal_mulai']);
    $durasi_sewa = (int)$_POST['durasi_sewa'];
    $total_estimasi = (float)$_POST['total_estimasi'];
    $catatan = bersihkan($conn, $_POST['catatan']);
    
    $tanggal_pesan = date('Y-m-d');
    $kode_pemesanan = buatKodePemesanan();
    $status = 'Menunggu Konfirmasi';

    // Validasi dasar
    if ($tipe_id <= 0 || empty($tanggal_mulai) || $durasi_sewa <= 0) {
        $_SESSION['error'] = "Data pemesanan tidak valid.";
        header("Location: ../tipe_kontrakan.php");
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO pemesanan (kode_pemesanan, user_id, tipe_id, harga_sewa, tanggal_pesan, tanggal_mulai, durasi_sewa, total_estimasi, catatan, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("siidssidss", $kode_pemesanan, $user_id, $tipe_id, $harga_sewa, $tanggal_pesan, $tanggal_mulai, $durasi_sewa, $total_estimasi, $catatan, $status);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Pemesanan berhasil dikirim. Silakan tunggu konfirmasi dari Admin.";
        header("Location: riwayat_pemesanan.php");
        exit;
    } else {
        $_SESSION['error'] = "Terjadi kesalahan saat memproses pemesanan: " . $conn->error;
        header("Location: pemesanan_form.php?id=" . $tipe_id);
        exit;
    }
} else {
    header("Location: ../index.php");
    exit;
}

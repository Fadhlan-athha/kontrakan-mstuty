<?php
require_once '../config/koneksi.php';
require_once '../includes/auth_check.php';

requireUser();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_id = $_SESSION['user_id'];

if ($id > 0) {
    // Cek apakah pesanan milik user ini dan statusnya Menunggu Konfirmasi
    $stmt = $conn->prepare("SELECT id FROM pemesanan WHERE id = ? AND user_id = ? AND status = 'Menunggu Konfirmasi'");
    $stmt->bind_param("ii", $id, $user_id);
    $stmt->execute();
    
    if ($stmt->get_result()->num_rows > 0) {
        $stmt_update = $conn->prepare("UPDATE pemesanan SET status = 'Dibatalkan', keterangan_admin = 'Dibatalkan oleh Penyewa' WHERE id = ?");
        $stmt_update->bind_param("i", $id);
        
        if ($stmt_update->execute()) {
            $_SESSION['success'] = "Pemesanan berhasil dibatalkan.";
        } else {
            $_SESSION['error'] = "Gagal membatalkan pemesanan.";
        }
    } else {
        $_SESSION['error'] = "Pemesanan tidak valid atau tidak dapat dibatalkan.";
    }
}

header("Location: riwayat_pemesanan.php");
exit;

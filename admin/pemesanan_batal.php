<?php
require_once '../config/koneksi.php';
require_once '../includes/auth_check.php';

requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // Cek status saat ini
    $stmt = $conn->prepare("SELECT status FROM pemesanan WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    
    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        if (in_array($row['status'], ['Menunggu Konfirmasi', 'Diterima'])) {
            $stmt_update = $conn->prepare("UPDATE pemesanan SET status = 'Dibatalkan', keterangan_admin = 'Dibatalkan oleh Admin (Koreksi)' WHERE id = ?");
            $stmt_update->bind_param("i", $id);
            
            if ($stmt_update->execute()) {
                $_SESSION['success'] = "Pemesanan berhasil dibatalkan.";
            } else {
                $_SESSION['error'] = "Gagal membatalkan pemesanan.";
            }
        } else {
            $_SESSION['error'] = "Pemesanan ini tidak dapat dibatalkan (sudah " . $row['status'] . ").";
        }
    } else {
        $_SESSION['error'] = "Pemesanan tidak ditemukan.";
    }
}

header("Location: pemesanan_detail.php?id=" . $id);
exit;

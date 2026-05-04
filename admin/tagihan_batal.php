<?php
require_once '../config/koneksi.php';
require_once '../includes/auth_check.php';

requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // Cek status saat ini
    $stmt = $conn->prepare("SELECT status FROM tagihan WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    
    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        if ($row['status'] !== 'Dibatalkan') {
            $stmt_update = $conn->prepare("UPDATE tagihan SET status = 'Dibatalkan', keterangan = CONCAT(IFNULL(keterangan,''), '\n[Dibatalkan Admin]') WHERE id = ?");
            $stmt_update->bind_param("i", $id);
            
            if ($stmt_update->execute()) {
                $_SESSION['success'] = "Tagihan berhasil dibatalkan.";
            } else {
                $_SESSION['error'] = "Gagal membatalkan tagihan.";
            }
        } else {
            $_SESSION['error'] = "Tagihan ini sudah dibatalkan sebelumnya.";
        }
    } else {
        $_SESSION['error'] = "Tagihan tidak ditemukan.";
    }
}

header("Location: tagihan_detail.php?id=" . $id);
exit;

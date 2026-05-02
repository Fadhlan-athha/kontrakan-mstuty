<?php
require_once '../config/koneksi.php';
require_once '../includes/auth_check.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pembayaran_id = (int)$_POST['pembayaran_id'];
    $tagihan_id = (int)$_POST['tagihan_id'];
    $status = bersihkan($conn, $_POST['status']);
    $catatan_admin = bersihkan($conn, $_POST['catatan_admin']);

    if ($pembayaran_id > 0 && $tagihan_id > 0 && in_array($status, ['Lunas', 'Ditolak'])) {
        
        // Mulai transaction
        mysqli_begin_transaction($conn);
        
        try {
            // Update tabel pembayaran
            $stmt1 = $conn->prepare("UPDATE pembayaran SET status = ?, catatan_admin = ? WHERE id = ?");
            $stmt1->bind_param("ssi", $status, $catatan_admin, $pembayaran_id);
            $stmt1->execute();
            
            // Update tabel tagihan (status tagihan mengikuti status pembayaran)
            // Jika Ditolak, status tagihan kembali ke Belum Dibayar
            $status_tagihan = ($status === 'Lunas') ? 'Lunas' : 'Belum Dibayar';
            
            $stmt2 = $conn->prepare("UPDATE tagihan SET status = ? WHERE id = ?");
            $stmt2->bind_param("si", $status_tagihan, $tagihan_id);
            $stmt2->execute();
            
            mysqli_commit($conn);
            $_SESSION['success'] = "Pembayaran berhasil diverifikasi.";
            
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $_SESSION['error'] = "Terjadi kesalahan sistem saat memproses verifikasi.";
        }
    } else {
        $_SESSION['error'] = "Data verifikasi tidak valid.";
    }

    header("Location: tagihan_detail.php?id=" . $tagihan_id);
    exit;
} else {
    header("Location: tagihan.php");
    exit;
}

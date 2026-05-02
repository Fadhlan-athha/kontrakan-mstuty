<?php
require_once '../config/koneksi.php';
require_once '../includes/auth_check.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $status = bersihkan($conn, $_POST['status']);
    $keterangan_admin = bersihkan($conn, $_POST['keterangan_admin']);

    if ($id > 0 && in_array($status, ['Diterima', 'Ditolak'])) {
        $stmt = $conn->prepare("UPDATE pemesanan SET status = ?, keterangan_admin = ? WHERE id = ?");
        $stmt->bind_param("ssi", $status, $keterangan_admin, $id);

        if ($stmt->execute()) {
            $_SESSION['success'] = "Status pemesanan berhasil diupdate menjadi " . htmlspecialchars($status) . ".";
        } else {
            $_SESSION['error'] = "Gagal mengupdate status pemesanan.";
        }
    } else {
        $_SESSION['error'] = "Data tidak valid.";
    }

    header("Location: pemesanan_detail.php?id=" . $id);
    exit;
} else {
    header("Location: pemesanan.php");
    exit;
}

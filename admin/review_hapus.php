<?php
require_once '../config/koneksi.php';
require_once '../includes/auth_check.php';

requireAdmin();

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    $stmt = $conn->prepare("DELETE FROM review WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = "Ulasan berhasil dihapus.";
    } else {
        $_SESSION['error'] = "Gagal menghapus ulasan.";
    }
}

header("Location: review.php");
exit;

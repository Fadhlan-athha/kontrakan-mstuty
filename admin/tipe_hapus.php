<?php
require_once '../config/koneksi.php';
require_once '../includes/auth_check.php';

requireAdmin();

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // Ambil info foto untuk dihapus dari folder
    $stmt_foto = $conn->prepare("SELECT foto_utama FROM tipe_kontrakan WHERE id = ?");
    $stmt_foto->bind_param("i", $id);
    $stmt_foto->execute();
    $res_foto = $stmt_foto->get_result();
    
    if ($res_foto->num_rows > 0) {
        $row = $res_foto->fetch_assoc();
        $foto_utama = $row['foto_utama'];
        
        // Hapus data dari db
        $stmt_del = $conn->prepare("DELETE FROM tipe_kontrakan WHERE id = ?");
        $stmt_del->bind_param("i", $id);
        
        if ($stmt_del->execute()) {
            // Hapus file fisik
            if ($foto_utama && file_exists('../assets/uploads/' . $foto_utama)) {
                unlink('../assets/uploads/' . $foto_utama);
            }
            $_SESSION['success'] = "Tipe kontrakan berhasil dihapus.";
        } else {
            $_SESSION['error'] = "Gagal menghapus tipe kontrakan karena terhubung dengan data lain (misal: pemesanan).";
        }
    }
}

header("Location: tipe_kontrakan.php");
exit;

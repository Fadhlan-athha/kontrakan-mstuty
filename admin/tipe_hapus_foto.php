<?php
require_once '../config/koneksi.php';
require_once '../includes/auth_check.php';

requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$tipe_id = isset($_GET['tipe_id']) ? (int)$_GET['tipe_id'] : 0;

if ($id > 0 && $tipe_id > 0) {
    $stmt = $conn->prepare("SELECT foto FROM foto_tipe WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    
    if ($res->num_rows > 0) {
        $foto = $res->fetch_assoc()['foto'];
        if ($foto && file_exists('../assets/uploads/' . $foto)) {
            unlink('../assets/uploads/' . $foto);
        }
        
        $stmt_del = $conn->prepare("DELETE FROM foto_tipe WHERE id = ?");
        $stmt_del->bind_param("i", $id);
        $stmt_del->execute();
        
        $_SESSION['success'] = "Foto galeri berhasil dihapus.";
    }
}

header("Location: tipe_edit.php?id=" . $tipe_id);
exit;

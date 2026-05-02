<?php
require_once '../config/koneksi.php';
require_once '../includes/auth_check.php';

requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: users.php");
    exit;
}

// Cek apakah user ada
$stmt = $conn->prepare("SELECT id, nama, username FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: users.php");
    exit;
}

$user = $result->fetch_assoc();
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password_baru = $_POST['password_baru'];
    
    if (empty($password_baru)) {
        $error = "Password baru wajib diisi!";
    } elseif (strlen($password_baru) < 6) {
        $error = "Password minimal 6 karakter!";
    } else {
        $hashed_password = password_hash($password_baru, PASSWORD_DEFAULT);
        
        $stmt_update = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt_update->bind_param("si", $hashed_password, $id);
        
        if ($stmt_update->execute()) {
            $_SESSION['success'] = "Password untuk user <strong>" . htmlspecialchars($user['nama']) . "</strong> berhasil direset.";
            header("Location: users.php");
            exit;
        } else {
            $error = "Gagal mereset password.";
        }
    }
}

$page_title = "Reset Password User";
$base_url = "../";
include '../includes/admin_header.php';
?>

<div style="max-width: 500px;">
    <div class="card-custom" style="padding: 30px;">
        <h5 style="font-weight: 700; margin-bottom: 20px;">Reset Password</h5>
        
        <div style="background: #e3f2fd; color: #1565c0; padding: 15px; border-radius: 8px; margin-bottom: 25px; font-size: 13.5px;">
            <i class="fa-solid fa-circle-info" style="margin-right:5px;"></i> Anda akan mereset password untuk akun:
            <ul style="margin-top:10px; margin-bottom:0; padding-left:25px;">
                <li>Nama: <strong><?= htmlspecialchars($user['nama']) ?></strong></li>
                <li>Username: <strong><?= htmlspecialchars($user['username']) ?></strong></li>
            </ul>
        </div>

        <?php if ($error): ?>
            <div class="alert-custom alert-error">
                <i class="fa-solid fa-circle-exclamation" style="margin-right:5px;"></i> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group" style="margin-bottom: 20px;">
                <label class="form-label-custom">Password Baru</label>
                <div class="input-icon-wrap">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" name="password_baru" class="form-control-custom" placeholder="Masukkan password baru (Min. 6 karakter)" required>
                </div>
            </div>
            
            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn-pink" style="flex:1; justify-content:center;"><i class="fa-solid fa-check"></i> Simpan Password Baru</button>
                <a href="users.php" class="btn-sm-outline" style="padding:10px 20px;"><i class="fa-solid fa-times"></i> Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/admin_footer.php'; ?>

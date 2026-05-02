<?php
require_once '../config/koneksi.php';
require_once '../includes/auth_check.php';

requireUser();

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password_lama = $_POST['password_lama'];
    $password_baru = $_POST['password_baru'];
    $konfirmasi = $_POST['konfirmasi'];

    // Ambil password lama dari database
    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if (empty($password_lama) || empty($password_baru) || empty($konfirmasi)) {
        $error = "Semua kolom wajib diisi.";
    } elseif (!password_verify($password_lama, $user['password'])) {
        $error = "Password lama salah.";
    } elseif ($password_baru !== $konfirmasi) {
        $error = "Password baru dan konfirmasi tidak cocok.";
    } elseif (strlen($password_baru) < 6) {
        $error = "Password baru minimal 6 karakter.";
    } else {
        $hashed_password = password_hash($password_baru, PASSWORD_DEFAULT);
        $stmt_update = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt_update->bind_param("si", $hashed_password, $user_id);
        
        if ($stmt_update->execute()) {
            $success = "Password berhasil diubah.";
        } else {
            $error = "Gagal mengubah password.";
        }
    }
}

$page_title = "Ubah Password";
$base_url = "../";
include '../includes/header.php';
include '../includes/navbar.php';
?>

<div style="background: #f4f6f9; padding: 40px 0; min-height: 80vh;">
    <div style="max-width: 500px; margin: 0 auto; padding: 0 20px;">
        
        <h3 style="font-weight: 700; margin-bottom: 25px;">Ubah Password</h3>

        <?php if($success): ?>
            <div class="alert-custom alert-success">
                <i class="fa-solid fa-circle-check" style="margin-right:5px;"></i> <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <?php if($error): ?>
            <div class="alert-custom alert-error">
                <i class="fa-solid fa-circle-exclamation" style="margin-right:5px;"></i> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <div class="card-custom" style="padding: 30px;">
            <form action="" method="POST">
                <div class="form-group mb-3">
                    <label class="form-label-custom">Password Lama <span style="color:red">*</span></label>
                    <div class="input-icon-wrap">
                        <i class="fa-solid fa-lock" style="color:var(--text-muted);"></i>
                        <input type="password" name="password_lama" class="form-control-custom" required>
                    </div>
                </div>
                
                <hr style="border:0; border-top:1px solid var(--border); margin:20px 0;">

                <div class="form-group mb-3">
                    <label class="form-label-custom">Password Baru <span style="color:red">*</span></label>
                    <div class="input-icon-wrap">
                        <i class="fa-solid fa-key" style="color:var(--text-muted);"></i>
                        <input type="password" name="password_baru" class="form-control-custom" placeholder="Min. 6 karakter" required>
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label class="form-label-custom">Konfirmasi Password Baru <span style="color:red">*</span></label>
                    <div class="input-icon-wrap">
                        <i class="fa-solid fa-key" style="color:var(--text-muted);"></i>
                        <input type="password" name="konfirmasi" class="form-control-custom" required>
                    </div>
                </div>

                <div style="margin-top: 30px;">
                    <button type="submit" class="btn-pink-full"><i class="fa-solid fa-save"></i> Simpan Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

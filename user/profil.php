<?php
require_once '../config/koneksi.php';
require_once '../includes/auth_check.php';

requireUser();

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = bersihkan($conn, $_POST['nama']);
    $email = bersihkan($conn, $_POST['email']);
    $no_hp = bersihkan($conn, $_POST['no_hp']);
    $alamat = bersihkan($conn, $_POST['alamat']);

    // Cek apakah email sudah dipakai user lain
    $stmt_cek = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
    $stmt_cek->bind_param("si", $email, $user_id);
    $stmt_cek->execute();
    if ($stmt_cek->get_result()->num_rows > 0) {
        $error = "Email sudah digunakan oleh akun lain.";
    } else {
        $stmt_update = $conn->prepare("UPDATE users SET nama = ?, email = ?, no_hp = ?, alamat = ? WHERE id = ?");
        $stmt_update->bind_param("ssssi", $nama, $email, $no_hp, $alamat, $user_id);
        
        if ($stmt_update->execute()) {
            $_SESSION['nama'] = $nama; // Update session
            $success = "Profil berhasil diperbarui.";
        } else {
            $error = "Gagal memperbarui profil.";
        }
    }
}

// Ambil data user
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$page_title = "Profil Saya";
$base_url = "../";
include '../includes/header.php';
include '../includes/navbar.php';
?>

<div style="background: #f4f6f9; padding: 40px 0; min-height: 80vh;">
    <div style="max-width: 800px; margin: 0 auto; padding: 0 20px;">
        
        <h3 style="font-weight: 700; margin-bottom: 25px;">Profil Saya</h3>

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

        <div style="display: grid; grid-template-columns: 1fr; gap: 20px;">
            <div class="card-custom" style="padding: 30px;">
                <div style="display: flex; align-items: center; gap: 20px; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid var(--border);">
                    <div style="width: 80px; height: 80px; background: var(--light-pink); color: var(--primary-pink); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: 700;">
                        <?= strtoupper(substr($user['nama'], 0, 1)) ?>
                    </div>
                    <div>
                        <h4 style="margin: 0; font-size: 20px; font-weight: 700;"><?= htmlspecialchars($user['nama']) ?></h4>
                        <div style="color: var(--text-muted); font-size: 14px;">@<?= htmlspecialchars($user['username']) ?></div>
                    </div>
                </div>

                <form action="" method="POST">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group mb-3">
                            <label class="form-label-custom">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control-custom" value="<?= htmlspecialchars($user['nama']) ?>" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label-custom">Username</label>
                            <input type="text" class="form-control-custom" value="<?= htmlspecialchars($user['username']) ?>" readonly style="background:#f0f4f8; cursor:not-allowed;">
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label-custom">Email</label>
                            <input type="email" name="email" class="form-control-custom" value="<?= htmlspecialchars($user['email']) ?>" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label-custom">Nomor HP</label>
                            <input type="text" name="no_hp" class="form-control-custom" value="<?= htmlspecialchars($user['no_hp']) ?>" required>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label-custom">Alamat Lengkap</label>
                        <textarea name="alamat" class="form-control-custom" rows="3" placeholder="Masukkan alamat lengkap Anda"><?= htmlspecialchars($user['alamat']) ?></textarea>
                    </div>

                    <div style="margin-top: 30px;">
                        <button type="submit" class="btn-pink"><i class="fa-solid fa-save"></i> Simpan Profil</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<?php include '../includes/footer.php'; ?>

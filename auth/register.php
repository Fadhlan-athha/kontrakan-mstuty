<?php
require_once '../config/koneksi.php';
require_once '../includes/auth_check.php';

redirectIfLoggedIn();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = bersihkan($conn, $_POST['nama']);
    $email = bersihkan($conn, $_POST['email']);
    $no_hp = bersihkan($conn, $_POST['no_hp']);
    $username = bersihkan($conn, $_POST['username']);
    $password = $_POST['password'];
    $konfirmasi_password = $_POST['konfirmasi_password'];

    if (empty($nama) || empty($email) || empty($no_hp) || empty($username) || empty($password)) {
        $error = "Semua kolom wajib diisi!";
    } elseif ($password !== $konfirmasi_password) {
        $error = "Password dan Konfirmasi Password tidak cocok!";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    } else {
        // Cek username dan email
        $stmt_cek = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt_cek->bind_param("ss", $username, $email);
        $stmt_cek->execute();
        if ($stmt_cek->get_result()->num_rows > 0) {
            $error = "Username atau Email sudah terdaftar!";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $role = 'user'; // Register publik selalu jadi user
            
            $stmt = $conn->prepare("INSERT INTO users (nama, email, no_hp, username, password, role) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $nama, $email, $no_hp, $username, $hashed_password, $role);
            
            if ($stmt->execute()) {
                $_SESSION['success'] = "Registrasi berhasil! Silakan login.";
                header("Location: login.php");
                exit;
            } else {
                $error = "Gagal mendaftar: " . $conn->error;
            }
        }
    }
}
$base_url = "../";
include '../includes/header.php';
?>

<div class="auth-page" style="padding: 40px 0;">
    <div style="width: 100%; display: flex; justify-content: center; padding: 20px;">
        <div class="auth-card" style="max-width: 500px;">
            <div class="auth-logo">
                <div class="logo-icon"><i class="fa-solid fa-user-plus"></i></div>
                <h2>Buat Akun Baru</h2>
                <p>Daftar sebagai calon penyewa Kontrakan Ms. Tuty</p>
            </div>

            <?php if ($error): ?>
                <div class="alert-custom alert-error">
                    <i class="fa-solid fa-circle-exclamation" style="margin-right:5px;"></i> <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert-custom alert-success">
                    <i class="fa-solid fa-circle-check" style="margin-right:5px;"></i> <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="form-group">
                    <label class="form-label-custom">Nama Lengkap</label>
                    <div class="input-icon-wrap">
                        <i class="fa-solid fa-address-card"></i>
                        <input type="text" name="nama" class="form-control-custom" placeholder="Masukkan nama lengkap" required value="<?= isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : '' ?>">
                    </div>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label class="form-label-custom">Email</label>
                        <div class="input-icon-wrap">
                            <i class="fa-solid fa-envelope"></i>
                            <input type="email" name="email" class="form-control-custom" placeholder="Email aktif" required value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label-custom">Nomor HP</label>
                        <div class="input-icon-wrap">
                            <i class="fa-solid fa-phone"></i>
                            <input type="text" name="no_hp" class="form-control-custom" placeholder="Contoh: 62812xxx" required value="<?= isset($_POST['no_hp']) ? htmlspecialchars($_POST['no_hp']) : '' ?>">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label-custom">Username</label>
                    <div class="input-icon-wrap">
                        <i class="fa-solid fa-user"></i>
                        <input type="text" name="username" class="form-control-custom" placeholder="Pilih username" required value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
                    </div>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label class="form-label-custom">Password</label>
                        <div class="input-icon-wrap">
                            <i class="fa-solid fa-lock"></i>
                            <input type="password" name="password" class="form-control-custom" placeholder="Min. 6 karakter" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label-custom">Konfirmasi Password</label>
                        <div class="input-icon-wrap">
                            <i class="fa-solid fa-lock"></i>
                            <input type="password" name="konfirmasi_password" class="form-control-custom" placeholder="Ulangi password" required>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-pink-full"><i class="fa-solid fa-user-check"></i> Daftar Sekarang</button>
            </form>

            <div class="auth-link" style="margin-top:15px;">
                <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
            </div>
            
            <div style="text-align:center; margin-top:20px;">
                <a href="../index.php" style="color:var(--text-muted); font-size:13px;"><i class="fa-solid fa-arrow-left"></i> Kembali ke Home</a>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

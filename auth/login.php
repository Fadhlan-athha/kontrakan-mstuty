<?php
require_once '../config/koneksi.php';
require_once '../includes/auth_check.php';

redirectIfLoggedIn();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = bersihkan($conn, $_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Email dan password wajib diisi!";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nama'] = $user['nama'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                if ($user['role'] === 'admin') {
                    header("Location: ../admin/dashboard.php");
                } else {
                    header("Location: ../index.php");
                }
                exit;
            } else {
                $error = "Password salah!";
            }
        } else {
            $error = "Email tidak ditemukan!";
        }
    }
}
$base_url = "../";
include '../includes/header.php';
?>

<div class="auth-page">
    <div style="width: 100%; display: flex; justify-content: center; padding: 20px;">
        <div class="auth-card">
            <div class="auth-logo">
                <div class="logo-icon"><i class="fa-solid fa-house-chimney"></i></div>
                <h2>Selamat Datang</h2>
                <p>Silakan login untuk melanjutkan</p>
            </div>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert-custom alert-success">
                    <i class="fa-solid fa-circle-check" style="margin-right:5px;"></i> <?= htmlspecialchars($_SESSION['success']) ?>
                    <?php unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert-custom alert-error">
                    <i class="fa-solid fa-circle-exclamation" style="margin-right:5px;"></i> <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="form-group">
                    <label class="form-label-custom">Email</label>
                    <div class="input-icon-wrap">
                        <i class="fa-solid fa-envelope"></i>
                        <input type="email" name="email" class="form-control-custom" placeholder="Masukkan email" required value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label-custom">Password</label>
                    <div class="input-icon-wrap">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" name="password" class="form-control-custom" placeholder="Masukkan password" required>
                    </div>
                </div>
                <button type="submit" class="btn-pink-full"><i class="fa-solid fa-right-to-bracket"></i> Login</button>
            </form>

            <div class="auth-link" style="margin-top:15px;">
                <p style="margin-bottom:8px;">Belum punya akun? <a href="register.php">Register di sini</a></p>
                <p><a href="https://wa.me/6288808979807?text=Halo%20Admin,%20saya%20lupa%20password%20akun%20Kontrakan%20Ms.%20Tuty.%20Mohon%20bantu%20reset%20password%20saya." target="_blank" style="color:var(--text-muted); font-weight:normal;"><i class="fa-brands fa-whatsapp"></i> Lupa password? Hubungi Admin</a></p>
            </div>
            
            <div style="text-align:center; margin-top:20px;">
                <a href="../index.php" style="color:var(--text-muted); font-size:13px;"><i class="fa-solid fa-arrow-left"></i> Kembali ke Home</a>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

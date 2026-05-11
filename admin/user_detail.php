<?php
require_once '../config/koneksi.php';
require_once '../includes/auth_check.php';

requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: users.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: users.php");
    exit;
}

$user = $result->fetch_assoc();

$page_title = "Detail User";
$base_url = "../";
include '../includes/admin_header.php';
?>

<div style="display: grid; grid-template-columns: 350px 1fr; gap: 20px;">
    <!-- Kiri: Info Profil -->
    <div class="card-custom" style="padding: 30px; text-align: center;">
        <div style="width: 80px; height: 80px; background: var(--light-pink); color: var(--primary-pink); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: 700; margin: 0 auto 20px;">
            <?= strtoupper(substr($user['nama'], 0, 1)) ?>
        </div>
        <h4 style="font-size: 18px; font-weight: 700; margin-bottom: 5px;"><?= htmlspecialchars($user['nama']) ?></h4>
        <p style="color: var(--text-muted); font-size: 13px; margin-bottom: 20px;">@<?= htmlspecialchars($user['username']) ?></p>
        
        <div style="text-align: left; background: #f8fafc; padding: 15px; border-radius: 8px; font-size: 13px;">
            <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                <span style="color:var(--text-muted);">Role</span>
                <span style="font-weight:600; text-transform:capitalize;"><?= htmlspecialchars($user['role']) ?></span>
            </div>
            <div style="display:flex; justify-content:space-between;">
                <span style="color:var(--text-muted);">Terdaftar</span>
                <span style="font-weight:600;"><?= formatTanggal($user['created_at']) ?></span>
            </div>
        </div>
        
        <div style="margin-top:20px; display:flex; flex-direction:column; gap:10px;">
            <a href="reset_password.php?id=<?= $user['id'] ?>" class="btn-pink-full"><i class="fa-solid fa-key"></i> Reset Password</a>
            <a href="users.php" class="btn-sm-outline" style="justify-content:center; padding:10px;"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
        </div>
    </div>

    <!-- Kanan: Detail Data -->
    <div class="card-custom" style="padding: 30px;">
        <h5 style="font-weight: 700; margin-bottom: 25px; border-bottom: 1px solid var(--border); padding-bottom: 15px;">Informasi Kontak & Alamat</h5>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
            <div>
                <label style="color:var(--text-muted); font-size:12px; font-weight:600; display:block; margin-bottom:5px;">Email</label>
                <div style="font-size:14px; font-weight:500;"><i class="fa-regular fa-envelope text-pink" style="margin-right:5px;"></i> <?= htmlspecialchars($user['email']) ?></div>
            </div>
            <div>
                <label style="color:var(--text-muted); font-size:12px; font-weight:600; display:block; margin-bottom:5px;">Nomor HP / WhatsApp</label>
                <div style="font-size:14px; font-weight:500;">
                    <i class="fa-brands fa-whatsapp text-pink" style="margin-right:5px;"></i> <?= htmlspecialchars($user['no_hp']) ?>
                    <a href="https://wa.me/<?= preg_replace('/^0/', '62', $user['no_hp']) ?>" target="_blank" style="margin-left:10px; font-size:11px; color:#1a8a4a; background:#e6f9f0; padding:2px 8px; border-radius:10px;">Chat WA</a>
                </div>
            </div>
        </div>

        <div>
            <label style="color:var(--text-muted); font-size:12px; font-weight:600; display:block; margin-bottom:5px;">Alamat Lengkap</label>
            <div style="font-size:14px; line-height:1.6; background:#f4f6f9; padding:15px; border-radius:8px; border:1px solid var(--border);">
                <?= !empty($user['alamat']) ? nl2br(htmlspecialchars($user['alamat'])) : '<span style="color:#aaa; font-style:italic;">Belum mengisi alamat</span>' ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/admin_footer.php'; ?>

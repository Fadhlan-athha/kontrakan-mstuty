<?php
require_once '../config/koneksi.php';
require_once '../includes/auth_check.php';

requireAdmin();

// Proses hapus user
if (isset($_GET['hapus'])) {
    $id_hapus = (int)$_GET['hapus'];
    // Cegah admin menghapus dirinya sendiri
    if ($id_hapus !== $_SESSION['user_id']) {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id_hapus);
        if ($stmt->execute()) {
            $_SESSION['success'] = "Data user berhasil dihapus.";
        } else {
            $_SESSION['error'] = "Gagal menghapus data user.";
        }
    } else {
        $_SESSION['error'] = "Tidak dapat menghapus akun Anda sendiri.";
    }
    header("Location: users.php");
    exit;
}

$page_title = "Data User";
$base_url = "../";
include '../includes/admin_header.php';
?>

<?php if(isset($_SESSION['success'])): ?>
    <div class="alert-custom alert-success">
        <i class="fa-solid fa-circle-check" style="margin-right:5px;"></i> <?= htmlspecialchars($_SESSION['success']) ?>
        <?php unset($_SESSION['success']); ?>
    </div>
<?php endif; ?>

<?php if(isset($_SESSION['error'])): ?>
    <div class="alert-custom alert-error">
        <i class="fa-solid fa-circle-exclamation" style="margin-right:5px;"></i> <?= htmlspecialchars($_SESSION['error']) ?>
        <?php unset($_SESSION['error']); ?>
    </div>
<?php endif; ?>

<div class="card-custom">
    <div class="table-custom" style="border:none; box-shadow:none;">
        <div class="table-header" style="border-bottom:1px solid var(--border);">
            <h6>Daftar Calon Penyewa & User</h6>
        </div>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Nomor HP</th>
                        <th>Username</th>
                        <th>Tanggal Daftar</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $query = "SELECT id, nama, email, no_hp, username, created_at FROM users WHERE role = 'user' ORDER BY created_at DESC";
                    $result = mysqli_query($conn, $query);
                    
                    if(mysqli_num_rows($result) > 0):
                        while($row = mysqli_fetch_assoc($result)):
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td style="font-weight:600;"><?= htmlspecialchars($row['nama']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['no_hp']) ?></td>
                        <td><?= htmlspecialchars($row['username']) ?></td>
                        <td><?= formatTanggal($row['created_at']) ?></td>
                        <td style="text-align:center;">
                            <div style="display:flex; gap:5px; justify-content:center;">
                                <a href="user_detail.php?id=<?= $row['id'] ?>" class="btn-sm-outline" title="Detail"><i class="fa-solid fa-eye"></i></a>
                                <a href="reset_password.php?id=<?= $row['id'] ?>" class="btn-sm-outline" style="color:var(--primary-pink); border-color:var(--primary-pink);" title="Reset Password"><i class="fa-solid fa-key"></i></a>
                                <a href="users.php?hapus=<?= $row['id'] ?>" class="btn-sm-danger confirm-delete" title="Hapus"><i class="fa-solid fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    else:
                    ?>
                    <tr><td colspan="7" style="text-align:center;">Belum ada data user.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/admin_footer.php'; ?>

<?php
require_once '../config/koneksi.php';
require_once '../includes/auth_check.php';

requireAdmin();

$page_title = "Data Review User";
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
            <h6>Kelola Ulasan & Feedback</h6>
        </div>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Penyewa</th>
                        <th>Tipe Kontrakan</th>
                        <th>Rating</th>
                        <th>Ulasan / Komentar</th>
                        <th>Balasan Anda</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT r.*, u.nama, tk.nama_tipe 
                              FROM review r 
                              JOIN users u ON r.user_id = u.id 
                              JOIN tipe_kontrakan tk ON r.tipe_id = tk.id 
                              ORDER BY r.created_at DESC";
                    $result = mysqli_query($conn, $query);
                    
                    if(mysqli_num_rows($result) > 0):
                        while($row = mysqli_fetch_assoc($result)):
                    ?>
                    <tr>
                        <td style="font-weight:600;">
                            <?= htmlspecialchars($row['nama']) ?><br>
                            <small style="color:var(--text-muted); font-weight:400;"><?= formatTanggal($row['created_at']) ?></small>
                        </td>
                        <td><?= htmlspecialchars($row['nama_tipe']) ?></td>
                        <td style="color:#f1c40f;">
                            <?= $row['rating'] ?> <i class="fa-solid fa-star"></i>
                        </td>
                        <td style="max-width:250px; font-size:12.5px;">
                            "<?= htmlspecialchars($row['komentar']) ?>"
                        </td>
                        <td style="max-width:250px; font-size:12.5px; color:var(--text-muted);">
                            <?php if(!empty($row['balasan_admin'])): ?>
                                <div style="background:#f8fafc; padding:8px; border-radius:6px; border-left:3px solid var(--primary-pink);">
                                    <?= htmlspecialchars($row['balasan_admin']) ?>
                                </div>
                            <?php else: ?>
                                <span style="font-style:italic;">Belum dibalas</span>
                            <?php endif; ?>
                        </td>
                        <td style="text-align:center;">
                            <div style="display:flex; gap:5px; justify-content:center;">
                                <a href="review_balas.php?id=<?= $row['id'] ?>" class="btn-sm-outline" style="color:var(--primary-pink); border-color:var(--primary-pink);" title="Balas"><i class="fa-solid fa-reply"></i></a>
                                <a href="review_hapus.php?id=<?= $row['id'] ?>" class="btn-sm-danger confirm-delete" title="Hapus"><i class="fa-solid fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    else:
                    ?>
                    <tr><td colspan="6" style="text-align:center; padding:30px;">Belum ada ulasan masuk.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/admin_footer.php'; ?>

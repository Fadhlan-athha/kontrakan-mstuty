<?php
require_once '../config/koneksi.php';
require_once '../includes/auth_check.php';

requireAdmin();

$page_title = "Data Pemesanan";
$base_url = "../";
include '../includes/admin_header.php';
?>

<?php if(isset($_SESSION['success'])): ?>
    <div class="alert-custom alert-success">
        <i class="fa-solid fa-circle-check" style="margin-right:5px;"></i> <?= htmlspecialchars($_SESSION['success']) ?>
        <?php unset($_SESSION['success']); ?>
    </div>
<?php endif; ?>

<div class="card-custom">
    <div class="table-custom" style="border:none; box-shadow:none;">
        <div class="table-header" style="border-bottom:1px solid var(--border);">
            <h6>Daftar Pemesanan Masuk</h6>
        </div>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Tanggal Pesan</th>
                        <th>Calon Penyewa</th>
                        <th>Tipe Kontrakan</th>
                        <th>Mulai Sewa</th>
                        <th>Status</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT p.*, u.nama, t.nama_tipe 
                              FROM pemesanan p 
                              JOIN users u ON p.user_id = u.id 
                              JOIN tipe_kontrakan t ON p.tipe_id = t.id 
                              ORDER BY p.created_at DESC";
                    $result = mysqli_query($conn, $query);
                    
                    if(mysqli_num_rows($result) > 0):
                        while($row = mysqli_fetch_assoc($result)):
                    ?>
                    <tr>
                        <td style="font-weight:600; font-size:12px;"><?= htmlspecialchars($row['kode_pemesanan']) ?></td>
                        <td><?= formatTanggal($row['tanggal_pesan']) ?></td>
                        <td style="font-weight:600;"><?= htmlspecialchars($row['nama']) ?></td>
                        <td><?= htmlspecialchars($row['nama_tipe']) ?></td>
                        <td><?= formatTanggal($row['tanggal_mulai']) ?></td>
                        <td><?= badgeStatus($row['status']) ?></td>
                        <td style="text-align:center;">
                            <a href="pemesanan_detail.php?id=<?= $row['id'] ?>" class="btn-sm-outline" style="color:var(--primary-pink); border-color:var(--primary-pink);">Proses / Detail</a>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    else:
                    ?>
                    <tr><td colspan="7" style="text-align:center;">Belum ada pemesanan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/admin_footer.php'; ?>

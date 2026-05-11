<?php
require_once '../config/koneksi.php';
require_once '../includes/auth_check.php';

requireAdmin();

$page_title = "Data Tagihan & Pembayaran";
$base_url = "../";
include '../includes/admin_header.php';

// Update status keterlambatan dinamis
$today = date('Y-m-d');
mysqli_query($conn, "UPDATE tagihan SET status = 'Terlambat' WHERE tanggal_jatuh_tempo < '$today' AND status NOT IN ('Lunas', 'Menunggu Verifikasi')");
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
            <h6>Daftar Tagihan Bulanan</h6>
        </div>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Kode Tagihan</th>
                        <th>Bulan</th>
                        <th>Penyewa</th>
                        <th>Jatuh Tempo</th>
                        <th>Total Tagihan</th>
                        <th>Status</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT t.*, u.nama 
                              FROM tagihan t 
                              JOIN pemesanan p ON t.pemesanan_id = p.id 
                              JOIN users u ON p.user_id = u.id 
                              ORDER BY t.created_at DESC";
                    $result = mysqli_query($conn, $query);
                    
                    if(mysqli_num_rows($result) > 0):
                        while($row = mysqli_fetch_assoc($result)):
                    ?>
                    <tr>
                        <td style="font-weight:600; font-size:12px;"><?= htmlspecialchars($row['kode_tagihan']) ?></td>
                        <td><?= formatBulanTagihan($row['bulan_tagihan']) ?></td>
                        <td style="font-weight:600;"><?= htmlspecialchars($row['nama']) ?></td>
                        <td><?= formatTanggal($row['tanggal_jatuh_tempo']) ?></td>
                        <td style="font-weight:600; color:var(--text);">Rp <?= number_format($row['total_tagihan'],0,',','.') ?></td>
                        <td><?= badgeStatus($row['status']) ?></td>
                        <td style="text-align:center;">
                            <a href="tagihan_detail.php?id=<?= $row['id'] ?>" class="btn-sm-outline" style="color:var(--primary-pink); border-color:var(--primary-pink);">Lihat Detail</a>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    else:
                    ?>
                    <tr><td colspan="7" style="text-align:center;">Belum ada data tagihan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/admin_footer.php'; ?>

<?php
require_once '../config/koneksi.php';
require_once '../includes/auth_check.php';

requireAdmin();

$filter_bulan = isset($_GET['bulan']) ? bersihkan($conn, $_GET['bulan']) : '';
$filter_status = isset($_GET['status']) ? bersihkan($conn, $_GET['status']) : '';

$page_title = "Laporan Pembayaran";
$base_url = "../";
include '../includes/admin_header.php';

// Update status keterlambatan dinamis
$today = date('Y-m-d');
mysqli_query($conn, "UPDATE tagihan SET status = 'Terlambat' WHERE tanggal_jatuh_tempo < '$today' AND status NOT IN ('Lunas', 'Menunggu Verifikasi')");
?>

<div class="card-custom" style="padding: 20px; margin-bottom: 25px;">
    <h6 style="font-weight:700; margin-bottom:15px; font-size:14px;"><i class="fa-solid fa-filter text-pink" style="margin-right:5px;"></i> Filter Laporan</h6>
    <form action="" method="GET" style="display: flex; gap: 15px; align-items: flex-end;">
        <div>
            <label class="form-label-custom">Bulan Tagihan</label>
            <input type="month" name="bulan" class="form-control-custom" value="<?= $filter_bulan ?>">
        </div>
        <div>
            <label class="form-label-custom">Status Tagihan</label>
            <select name="status" class="form-control-custom">
                <option value="">-- Semua Status --</option>
                <option value="Lunas" <?= $filter_status == 'Lunas' ? 'selected' : '' ?>>Lunas</option>
                <option value="Belum Dibayar" <?= $filter_status == 'Belum Dibayar' ? 'selected' : '' ?>>Belum Dibayar</option>
                <option value="Menunggu Verifikasi" <?= $filter_status == 'Menunggu Verifikasi' ? 'selected' : '' ?>>Menunggu Verifikasi</option>
                <option value="Terlambat" <?= $filter_status == 'Terlambat' ? 'selected' : '' ?>>Terlambat</option>
            </select>
        </div>
        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn-pink"><i class="fa-solid fa-magnifying-glass"></i> Filter</button>
            <?php if(!empty($filter_bulan) || !empty($filter_status)): ?>
                <a href="laporan_pembayaran.php" class="btn-sm-outline" style="padding:10px;"><i class="fa-solid fa-rotate-right"></i> Reset</a>
            <?php endif; ?>
        </div>
        
        <div style="margin-left: auto;">
            <a href="cetak_laporan.php?bulan=<?= $filter_bulan ?>&status=<?= $filter_status ?>" target="_blank" class="btn-sm-outline" style="color:#1a8a4a; border-color:#1a8a4a; padding:10px 15px;">
                <i class="fa-solid fa-print"></i> Cetak Laporan
            </a>
        </div>
    </form>
</div>

<div class="card-custom">
    <div class="table-custom" style="border:none; box-shadow:none;">
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Kode Tagihan</th>
                        <th>Penyewa</th>
                        <th>Tipe / Bulan</th>
                        <th>Total Tagihan</th>
                        <th>Jatuh Tempo</th>
                        <th>Tgl Bayar</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $where_clauses = [];
                    if (!empty($filter_bulan)) {
                        $where_clauses[] = "t.bulan_tagihan = '$filter_bulan'";
                    }
                    if (!empty($filter_status)) {
                        $where_clauses[] = "t.status = '$filter_status'";
                    }
                    
                    $where_sql = count($where_clauses) > 0 ? "WHERE " . implode(" AND ", $where_clauses) : "";

                    $query = "SELECT t.*, u.nama, tk.nama_tipe, 
                                     (SELECT tanggal_bayar FROM pembayaran WHERE tagihan_id = t.id AND status='Lunas' LIMIT 1) as tgl_bayar 
                              FROM tagihan t 
                              JOIN pemesanan p ON t.pemesanan_id = p.id 
                              JOIN users u ON p.user_id = u.id 
                              JOIN tipe_kontrakan tk ON p.tipe_id = tk.id 
                              $where_sql 
                              ORDER BY t.created_at DESC";
                    $result = mysqli_query($conn, $query);
                    $total_pendapatan = 0;
                    
                    if(mysqli_num_rows($result) > 0):
                        while($row = mysqli_fetch_assoc($result)):
                            if($row['status'] == 'Lunas') {
                                $total_pendapatan += $row['total_tagihan'];
                            }
                    ?>
                    <tr>
                        <td style="font-weight:600; font-size:12px;"><?= htmlspecialchars($row['kode_tagihan']) ?></td>
                        <td style="font-weight:600;"><?= htmlspecialchars($row['nama']) ?></td>
                        <td>
                            <div style="color:var(--primary-pink); font-size:13px; font-weight:600;"><?= htmlspecialchars($row['nama_tipe']) ?></div>
                            <div style="font-size:12px; color:var(--text-muted);"><?= formatBulanTagihan($row['bulan_tagihan']) ?></div>
                        </td>
                        <td style="font-weight:600;">Rp <?= number_format($row['total_tagihan'],0,',','.') ?></td>
                        <td><?= formatTanggal($row['tanggal_jatuh_tempo']) ?></td>
                        <td><?= $row['tgl_bayar'] ? formatTanggal($row['tgl_bayar']) : '-' ?></td>
                        <td><?= badgeStatus($row['status']) ?></td>
                    </tr>
                    <?php 
                        endwhile;
                    else:
                    ?>
                    <tr><td colspan="7" style="text-align:center; padding:30px;">Tidak ada data laporan yang sesuai dengan filter.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if(mysqli_num_rows($result) > 0 && ($filter_status == 'Lunas' || empty($filter_status))): ?>
<div style="margin-top: 25px; text-align: right;">
    <div style="display: inline-block; background: #fff; padding: 20px 30px; border-radius: 12px; box-shadow: var(--shadow); border: 1px solid var(--border);">
        <p style="margin:0 0 5px 0; color:var(--text-muted); font-size:13px; font-weight:600;">Total Pendapatan (Status Lunas):</p>
        <h3 style="margin:0; font-size:28px; font-weight:700; color:var(--primary-pink);">Rp <?= number_format($total_pendapatan,0,',','.') ?></h3>
    </div>
</div>
<?php endif; ?>

<?php include '../includes/admin_footer.php'; ?>

<?php
require_once '../config/koneksi.php';
require_once '../includes/auth_check.php';

requireAdmin();

$page_title = "Monitoring Keterlambatan";
$base_url = "../";
include '../includes/admin_header.php';

// Update status keterlambatan dinamis
$today = date('Y-m-d');
mysqli_query($conn, "UPDATE tagihan SET status = 'Terlambat' WHERE tanggal_jatuh_tempo < '$today' AND status NOT IN ('Lunas', 'Menunggu Verifikasi')");

// Query data terlambat
$query = "SELECT t.*, u.nama, u.no_hp, tk.nama_tipe 
          FROM tagihan t 
          JOIN pemesanan p ON t.pemesanan_id = p.id 
          JOIN users u ON p.user_id = u.id 
          JOIN tipe_kontrakan tk ON p.tipe_id = tk.id 
          WHERE t.status = 'Terlambat' 
          ORDER BY t.tanggal_jatuh_tempo ASC";
$result = mysqli_query($conn, $query);
$total_terlambat = mysqli_num_rows($result);
?>

<div class="monitoring-banner">
    <i class="fa-solid fa-triangle-exclamation"></i>
    <div>
        <h4 style="margin:0 0 5px 0; font-weight:700;">Perhatian! Terdapat <?= $total_terlambat ?> Tagihan Terlambat</h4>
        <p style="margin:0; font-size:13px; opacity:0.9;">Sistem mendeteksi tagihan yang telah melewati tanggal jatuh tempo dan belum dilunasi. Segera hubungi penyewa untuk konfirmasi pembayaran.</p>
    </div>
</div>

<div class="card-custom">
    <div class="table-custom" style="border:none; box-shadow:none;">
        <div class="table-header" style="border-bottom:1px solid var(--border);">
            <h6>Daftar Monitoring Keterlambatan Pembayaran</h6>
        </div>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Penyewa</th>
                        <th>Tipe / Bulan</th>
                        <th>Jatuh Tempo</th>
                        <th>Hari Terlambat</th>
                        <th>Total Tagihan</th>
                        <th>Status</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if($total_terlambat > 0):
                        while($row = mysqli_fetch_assoc($result)):
                            $hari_terlambat = hitungHariTerlambat($row['tanggal_jatuh_tempo']);
                    ?>
                    <tr>
                        <td>
                            <div style="font-weight:600;"><?= htmlspecialchars($row['nama']) ?></div>
                            <div style="font-size:11px; color:var(--text-muted);"><i class="fa-brands fa-whatsapp text-pink"></i> <?= htmlspecialchars($row['no_hp']) ?></div>
                        </td>
                        <td>
                            <div style="font-weight:600; color:var(--primary-pink);"><?= htmlspecialchars($row['nama_tipe']) ?></div>
                            <div style="font-size:12px; color:var(--text-muted);">Tagihan: <?= formatBulanTagihan($row['bulan_tagihan']) ?></div>
                        </td>
                        <td style="color:#e74c3c; font-weight:500;"><?= formatTanggal($row['tanggal_jatuh_tempo']) ?></td>
                        <td>
                            <span class="badge badge-danger" style="font-size:13px; padding:6px 12px; border-radius:8px;">
                                <i class="fa-regular fa-clock"></i> <?= $hari_terlambat ?> Hari
                            </span>
                        </td>
                        <td style="font-weight:700;">Rp <?= number_format($row['total_tagihan'],0,',','.') ?></td>
                        <td><?= badgeStatus($row['status']) ?></td>
                        <td style="text-align:center;">
                            <div style="display:flex; gap:5px; justify-content:center;">
                                <a href="tagihan_detail.php?id=<?= $row['id'] ?>" class="btn-sm-outline" title="Detail Tagihan"><i class="fa-solid fa-eye"></i></a>
                                <a href="https://wa.me/<?= preg_replace('/^0/', '62', $row['no_hp']) ?>?text=Halo%20<?= urlencode($row['nama']) ?>,%20ini%20admin%20Kontrakan%20Ms.%20Tuty.%20Mengingatkan%20bahwa%20tagihan%20bulan%20<?= urlencode(formatBulanTagihan($row['bulan_tagihan'])) ?>%20telah%20jatuh%20tempo.%20Mohon%20segera%20melakukan%20pembayaran." target="_blank" class="btn-sm-outline" style="color:#1a8a4a; border-color:#1a8a4a;" title="Kirim Pesan WA"><i class="fa-brands fa-whatsapp"></i> Tagih</a>
                            </div>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    else:
                    ?>
                    <tr>
                        <td colspan="7" style="text-align:center; padding:50px 20px;">
                            <div style="font-size:40px; color:#1a8a4a; margin-bottom:15px;"><i class="fa-solid fa-circle-check"></i></div>
                            <h5 style="color:var(--text-muted); margin-bottom:5px;">Luar Biasa!</h5>
                            <p style="color:#aaa; font-size:13px; margin:0;">Tidak ada penyewa yang terlambat membayar bulan ini.</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/admin_footer.php'; ?>

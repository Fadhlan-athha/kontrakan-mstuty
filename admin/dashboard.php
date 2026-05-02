<?php
require_once '../config/koneksi.php';
require_once '../includes/auth_check.php';

requireAdmin();

$page_title = "Dashboard";
$base_url = "../";

// --- Ambil Data Statistik ---

// 1. Total User
$q_user = mysqli_query($conn, "SELECT COUNT(id) as total FROM users WHERE role = 'user'");
$r_user = mysqli_fetch_assoc($q_user)['total'];

// 2. Total Tipe Kontrakan
$q_tipe = mysqli_query($conn, "SELECT COUNT(id) as total FROM tipe_kontrakan");
$r_tipe = mysqli_fetch_assoc($q_tipe)['total'];

// 3. Total Pemesanan
$q_pesan = mysqli_query($conn, "SELECT COUNT(id) as total FROM pemesanan");
$r_pesan = mysqli_fetch_assoc($q_pesan)['total'];

// 4. Pendapatan (Tagihan Lunas)
$q_pendapatan = mysqli_query($conn, "SELECT SUM(total_tagihan) as total FROM tagihan WHERE status = 'Lunas'");
$r_pendapatan = mysqli_fetch_assoc($q_pendapatan)['total'] ?? 0;

// 5. Menunggu Verifikasi (Pembayaran)
$q_verif = mysqli_query($conn, "SELECT COUNT(id) as total FROM pembayaran WHERE status = 'Menunggu Verifikasi'");
$r_verif = mysqli_fetch_assoc($q_verif)['total'];

// 6. Pembayaran Terlambat (Update status keterlambatan dinamis dulu)
$today = date('Y-m-d');
mysqli_query($conn, "UPDATE tagihan SET status = 'Terlambat' WHERE tanggal_jatuh_tempo < '$today' AND status NOT IN ('Lunas', 'Menunggu Verifikasi')");

$q_terlambat = mysqli_query($conn, "SELECT COUNT(id) as total FROM tagihan WHERE status = 'Terlambat'");
$r_terlambat = mysqli_fetch_assoc($q_terlambat)['total'];

include '../includes/admin_header.php';
?>

<!-- Statistik Cards -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; margin-bottom: 30px;">
    <div class="stat-card stat-blue">
        <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
        <div>
            <div class="stat-value"><?= number_format($r_user) ?></div>
            <div class="stat-label">Total User</div>
        </div>
    </div>
    
    <div class="stat-card stat-purple">
        <div class="stat-icon"><i class="fa-solid fa-bed"></i></div>
        <div>
            <div class="stat-value"><?= number_format($r_tipe) ?></div>
            <div class="stat-label">Total Tipe Kontrakan</div>
        </div>
    </div>
    
    <div class="stat-card stat-pink">
        <div class="stat-icon"><i class="fa-solid fa-clipboard-list"></i></div>
        <div>
            <div class="stat-value"><?= number_format($r_pesan) ?></div>
            <div class="stat-label">Total Pemesanan</div>
        </div>
    </div>

    <div class="stat-card stat-green">
        <div class="stat-icon"><i class="fa-solid fa-wallet"></i></div>
        <div>
            <div class="stat-value" style="font-size:20px;">Rp <?= number_format($r_pendapatan, 0, ',', '.') ?></div>
            <div class="stat-label">Pendapatan (Lunas)</div>
        </div>
    </div>

    <div class="stat-card stat-orange">
        <div class="stat-icon"><i class="fa-solid fa-file-invoice-dollar"></i></div>
        <div>
            <div class="stat-value"><?= number_format($r_verif) ?></div>
            <div class="stat-label">Menunggu Verifikasi</div>
        </div>
    </div>

    <div class="stat-card stat-red">
        <div class="stat-icon"><i class="fa-solid fa-clock-rotate-left"></i></div>
        <div>
            <div class="stat-value"><?= number_format($r_terlambat) ?></div>
            <div class="stat-label">Pembayaran Terlambat</div>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
    <!-- Pemesanan Terbaru -->
    <div class="table-custom">
        <div class="table-header">
            <h6>Pemesanan Terbaru</h6>
            <a href="pemesanan.php" class="btn-sm-outline">Lihat Semua</a>
        </div>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Penyewa</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q_pesan_terbaru = mysqli_query($conn, "SELECT p.kode_pemesanan, p.status, u.nama FROM pemesanan p JOIN users u ON p.user_id = u.id ORDER BY p.created_at DESC LIMIT 5");
                    if(mysqli_num_rows($q_pesan_terbaru) > 0):
                        while($pt = mysqli_fetch_assoc($q_pesan_terbaru)):
                    ?>
                    <tr>
                        <td style="font-weight:600; font-size:12px;"><?= htmlspecialchars($pt['kode_pemesanan']) ?></td>
                        <td><?= htmlspecialchars($pt['nama']) ?></td>
                        <td><?= badgeStatus($pt['status']) ?></td>
                    </tr>
                    <?php 
                        endwhile; 
                    else: 
                    ?>
                    <tr><td colspan="3" style="text-align:center;">Belum ada pemesanan</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pembayaran Menunggu Verifikasi -->
    <div class="table-custom">
        <div class="table-header">
            <h6>Pembayaran Menunggu Verifikasi</h6>
            <a href="tagihan.php" class="btn-sm-outline">Lihat Semua</a>
        </div>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Kode Tagihan</th>
                        <th>Tgl Bayar</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q_bayar_terbaru = mysqli_query($conn, "SELECT t.kode_tagihan, p.tanggal_bayar, p.jumlah_bayar FROM pembayaran p JOIN tagihan t ON p.tagihan_id = t.id WHERE p.status = 'Menunggu Verifikasi' ORDER BY p.created_at ASC LIMIT 5");
                    if(mysqli_num_rows($q_bayar_terbaru) > 0):
                        while($bt = mysqli_fetch_assoc($q_bayar_terbaru)):
                    ?>
                    <tr>
                        <td style="font-weight:600; font-size:12px;"><?= htmlspecialchars($bt['kode_tagihan']) ?></td>
                        <td><?= formatTanggal($bt['tanggal_bayar']) ?></td>
                        <td style="font-weight:600; color:var(--text);">Rp <?= number_format($bt['jumlah_bayar'],0,',','.') ?></td>
                    </tr>
                    <?php 
                        endwhile; 
                    else: 
                    ?>
                    <tr><td colspan="3" style="text-align:center;">Tidak ada pembayaran menunggu verifikasi</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Pembayaran Terlambat -->
<div class="table-custom">
    <div class="table-header">
        <h6><i class="fa-solid fa-circle-exclamation text-pink" style="margin-right:5px;"></i> Pembayaran Terlambat</h6>
        <a href="monitoring_keterlambatan.php" class="btn-sm-outline">Lihat Detail Monitoring</a>
    </div>
    <div style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>Kode Tagihan</th>
                    <th>Penyewa</th>
                    <th>Jatuh Tempo</th>
                    <th>Terlambat (Hari)</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $q_terlambat_list = mysqli_query($conn, "SELECT t.kode_tagihan, t.tanggal_jatuh_tempo, t.total_tagihan, u.nama 
                    FROM tagihan t 
                    JOIN pemesanan p ON t.pemesanan_id = p.id 
                    JOIN users u ON p.user_id = u.id 
                    WHERE t.status = 'Terlambat' 
                    ORDER BY t.tanggal_jatuh_tempo ASC LIMIT 5");
                
                if(mysqli_num_rows($q_terlambat_list) > 0):
                    while($tl = mysqli_fetch_assoc($q_terlambat_list)):
                        $hari = hitungHariTerlambat($tl['tanggal_jatuh_tempo']);
                ?>
                <tr>
                    <td style="font-weight:600; font-size:12px;"><?= htmlspecialchars($tl['kode_tagihan']) ?></td>
                    <td><?= htmlspecialchars($tl['nama']) ?></td>
                    <td style="color:#e74c3c;"><?= formatTanggal($tl['tanggal_jatuh_tempo']) ?></td>
                    <td><span class="badge badge-danger"><?= $hari ?> Hari</span></td>
                    <td style="font-weight:600;">Rp <?= number_format($tl['total_tagihan'],0,',','.') ?></td>
                </tr>
                <?php 
                    endwhile; 
                else: 
                ?>
                <tr><td colspan="5" style="text-align:center;">Tidak ada tagihan yang terlambat</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

        </div> <!-- End Admin Content -->
    </div> <!-- End Admin Main -->
</div> <!-- End Admin Wrapper -->

<!-- JS Scripts -->
<script src="<?= isset($base_url) ? $base_url : '../' ?>assets/js/script.js"></script>
</body>
</html>

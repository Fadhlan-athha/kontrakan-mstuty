<?php
require_once '../config/koneksi.php';
require_once '../includes/auth_check.php';

requireUser();

$user_id = $_SESSION['user_id'];
$page_title = "Tagihan Saya";
$base_url = "../";
include '../includes/header.php';
include '../includes/navbar.php';

// Update status keterlambatan dinamis
$today = date('Y-m-d');
mysqli_query($conn, "UPDATE tagihan SET status = 'Terlambat' WHERE tanggal_jatuh_tempo < '$today' AND status NOT IN ('Lunas', 'Menunggu Verifikasi')");
?>

<div style="background: #f4f6f9; padding: 40px 0; min-height: 80vh;">
    <div style="max-width: 1140px; margin: 0 auto; padding: 0 20px;">
        
        <h3 style="font-weight: 700; margin-bottom: 25px;">Daftar Tagihan Sewa Anda</h3>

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
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Kode Tagihan</th>
                                <th>Bulan</th>
                                <th>Tipe Kontrakan</th>
                                <th>Jatuh Tempo</th>
                                <th>Total Tagihan</th>
                                <th>Status</th>
                                <th style="text-align:center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT t.*, tk.nama_tipe 
                                      FROM tagihan t 
                                      JOIN pemesanan p ON t.pemesanan_id = p.id 
                                      JOIN tipe_kontrakan tk ON p.tipe_id = tk.id 
                                      WHERE p.user_id = ? 
                                      ORDER BY t.created_at DESC";
                            $stmt = $conn->prepare($query);
                            $stmt->bind_param("i", $user_id);
                            $stmt->execute();
                            $result = $stmt->get_result();

                            if ($result->num_rows > 0):
                                while ($row = $result->fetch_assoc()):
                            ?>
                            <tr>
                                <td style="font-weight:600; font-size:13px;"><?= htmlspecialchars($row['kode_tagihan']) ?></td>
                                <td><?= formatBulanTagihan($row['bulan_tagihan']) ?></td>
                                <td><?= htmlspecialchars($row['nama_tipe']) ?></td>
                                <td style="<?= $row['status'] == 'Terlambat' ? 'color:#e74c3c; font-weight:700;' : '' ?>"><?= formatTanggal($row['tanggal_jatuh_tempo']) ?></td>
                                <td style="font-weight:700; color:var(--primary-pink);">Rp <?= number_format($row['total_tagihan'],0,',','.') ?></td>
                                <td><?= badgeStatus($row['status']) ?></td>
                                <td style="text-align:center;">
                                    <?php if ($row['status'] === 'Belum Dibayar' || $row['status'] === 'Terlambat'): ?>
                                        <a href="pembayaran_upload.php?id=<?= $row['id'] ?>" class="btn-sm-pink"><i class="fa-solid fa-upload"></i> Bayar / Upload</a>
                                    <?php elseif ($row['status'] === 'Lunas'): ?>
                                        <a href="invoice.php?id=<?= $row['id'] ?>" class="btn-sm-outline" style="color:#1a8a4a; border-color:#1a8a4a;"><i class="fa-solid fa-file-pdf"></i> Invoice</a>
                                    <?php else: ?>
                                        <span style="font-size:12px; color:var(--text-muted);"><i class="fa-solid fa-hourglass-half"></i> Menunggu...</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php 
                                endwhile;
                            else:
                            ?>
                            <tr><td colspan="7" style="text-align:center; padding:30px;">Anda belum memiliki tagihan.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include '../includes/footer.php'; ?>

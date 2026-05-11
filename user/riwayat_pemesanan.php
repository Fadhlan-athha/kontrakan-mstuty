<?php
require_once '../config/koneksi.php';
require_once '../includes/auth_check.php';

requireUser();

$user_id = $_SESSION['user_id'];
$page_title = "Riwayat Pemesanan";
$base_url = "../";
include '../includes/header.php';
include '../includes/navbar.php';
?>

<div style="background: #f4f6f9; padding: 40px 0; min-height: 80vh;">
    <div style="max-width: 1140px; margin: 0 auto; padding: 0 20px;">
        
        <h3 style="font-weight: 700; margin-bottom: 25px;">Riwayat Pemesanan Anda</h3>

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
                                <th>Kode Pemesanan</th>
                                <th>Tipe Kontrakan</th>
                                <th>Tanggal Pesan</th>
                                <th>Mulai Sewa</th>
                                <th>Durasi</th>
                                <th>Estimasi</th>
                                <th>Status</th>
                                <th>Keterangan Admin</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT p.*, t.nama_tipe 
                                      FROM pemesanan p 
                                      JOIN tipe_kontrakan t ON p.tipe_id = t.id 
                                      WHERE p.user_id = ? 
                                      ORDER BY p.created_at DESC";
                            $stmt = $conn->prepare($query);
                            $stmt->bind_param("i", $user_id);
                            $stmt->execute();
                            $result = $stmt->get_result();

                            if ($result->num_rows > 0):
                                while ($row = $result->fetch_assoc()):
                            ?>
                            <tr>
                                <td style="font-weight:600; font-size:13px;"><?= htmlspecialchars($row['kode_pemesanan']) ?></td>
                                <td style="font-weight:600; color:var(--primary-pink);"><?= htmlspecialchars($row['nama_tipe']) ?></td>
                                <td><?= formatTanggal($row['tanggal_pesan']) ?></td>
                                <td><?= formatTanggal($row['tanggal_mulai']) ?></td>
                                <td><?= $row['durasi_sewa'] ?> Bulan</td>
                                <td style="font-weight:600;">Rp <?= number_format($row['total_estimasi'],0,',','.') ?></td>
                                <td><?= badgeStatus($row['status']) ?></td>
                                <td style="max-width: 200px; font-size: 12px;">
                                    <?= !empty($row['keterangan_admin']) ? htmlspecialchars($row['keterangan_admin']) : '-' ?>
                                    
                                    <?php if($row['status'] === 'Menunggu Konfirmasi'): ?>
                                    <div style="margin-top: 8px;">
                                        <a href="pemesanan_batal.php?id=<?= $row['id'] ?>" class="btn-sm-danger" onclick="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?')" style="padding: 4px 8px; font-size: 11px;"><i class="fa-solid fa-times"></i> Batalkan</a>
                                    </div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php 
                                endwhile;
                            else:
                            ?>
                            <tr><td colspan="8" style="text-align:center; padding:30px;">Anda belum memiliki riwayat pemesanan.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div style="margin-top: 20px; background: #e3f2fd; border: 1px solid #bbdefb; padding: 15px; border-radius: 8px; font-size: 13.5px; color: #1565c0;">
            <i class="fa-solid fa-circle-info" style="margin-right:5px;"></i> 
            Jika pemesanan Anda berstatus <strong>Diterima</strong>, Admin akan segera menerbitkan tagihan. Silakan cek menu <a href="tagihan_saya.php" style="font-weight:700; color:#1565c0; text-decoration:underline;">Tagihan Saya</a> secara berkala.
        </div>
        
    </div>
</div>

<?php include '../includes/footer.php'; ?>

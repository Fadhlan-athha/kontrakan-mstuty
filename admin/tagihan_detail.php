<?php
require_once '../config/koneksi.php';
require_once '../includes/auth_check.php';

requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: tagihan.php");
    exit;
}

$query = "SELECT t.*, p.kode_pemesanan, u.nama, tk.nama_tipe 
          FROM tagihan t 
          JOIN pemesanan p ON t.pemesanan_id = p.id 
          JOIN users u ON p.user_id = u.id 
          JOIN tipe_kontrakan tk ON p.tipe_id = tk.id 
          WHERE t.id = $id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    header("Location: tagihan.php");
    exit;
}
$tagihan = mysqli_fetch_assoc($result);

// Cek apakah ada data pembayaran
$q_bayar = mysqli_query($conn, "SELECT * FROM pembayaran WHERE tagihan_id = $id ORDER BY created_at DESC LIMIT 1");
$pembayaran = mysqli_fetch_assoc($q_bayar);

$page_title = "Detail Tagihan & Pembayaran";
$base_url = "../";
include '../includes/admin_header.php';
?>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
    
    <!-- Rincian Tagihan -->
    <div class="card-custom" style="padding: 30px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; border-bottom: 1px solid var(--border); padding-bottom: 15px;">
            <h5 style="font-weight: 700; margin: 0;">Detail Tagihan</h5>
            <?= badgeStatus($tagihan['status']) ?>
        </div>

        <table style="width: 100%; margin-bottom: 20px; font-size: 13.5px;">
            <tr>
                <td style="padding: 8px 0; color: var(--text-muted); width: 140px;">Kode Tagihan</td>
                <td style="padding: 8px 0; font-weight: 600;">: <?= htmlspecialchars($tagihan['kode_tagihan']) ?></td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: var(--text-muted);">Nama Penyewa</td>
                <td style="padding: 8px 0; font-weight: 600;">: <?= htmlspecialchars($tagihan['nama']) ?></td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: var(--text-muted);">Tipe Kontrakan</td>
                <td style="padding: 8px 0; font-weight: 600;">: <?= htmlspecialchars($tagihan['nama_tipe']) ?></td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: var(--text-muted);">Bulan Tagihan</td>
                <td style="padding: 8px 0; font-weight: 600;">: <?= formatBulanTagihan($tagihan['bulan_tagihan']) ?></td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: var(--text-muted);">Jatuh Tempo</td>
                <td style="padding: 8px 0; font-weight: 600; color: #e74c3c;">: <?= formatTanggal($tagihan['tanggal_jatuh_tempo']) ?></td>
            </tr>
        </table>

        <div style="background: #f8fafc; padding: 15px; border-radius: 8px; border: 1px solid var(--border);">
            <div style="display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 13px;">
                <span style="color: var(--text-muted);">Biaya Sewa</span>
                <span>Rp <?= number_format($tagihan['biaya_sewa'],0,',','.') ?></span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 13px;">
                <span style="color: var(--text-muted);">Biaya Air</span>
                <span>Rp <?= number_format($tagihan['biaya_air'],0,',','.') ?></span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 13px;">
                <span style="color: var(--text-muted);">Biaya Listrik</span>
                <span>Rp <?= number_format($tagihan['biaya_listrik'],0,',','.') ?></span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 13px;">
                <span style="color: var(--text-muted);">Biaya Lain-lain</span>
                <span>Rp <?= number_format($tagihan['biaya_lain'],0,',','.') ?></span>
            </div>
            <div style="display: flex; justify-content: space-between; border-top: 1px dashed #cbd5e1; padding-top: 15px; font-weight: 700;">
                <span>Total Tagihan</span>
                <span style="color: var(--primary-pink); font-size: 18px;">Rp <?= number_format($tagihan['total_tagihan'],0,',','.') ?></span>
            </div>
        </div>
        
        <?php if (!empty($tagihan['keterangan'])): ?>
            <div style="margin-top:15px; font-size:12px; color:var(--text-muted);">
                <strong>Catatan Tagihan:</strong><br><?= nl2br(htmlspecialchars($tagihan['keterangan'])) ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Verifikasi Pembayaran -->
    <div class="card-custom" style="padding: 30px;">
        <h5 style="font-weight: 700; margin-bottom: 25px; border-bottom: 1px solid var(--border); padding-bottom: 15px;">Informasi Pembayaran</h5>
        
        <?php if ($pembayaran): ?>
            <table style="width: 100%; margin-bottom: 20px; font-size: 13.5px;">
                <tr>
                    <td style="padding: 8px 0; color: var(--text-muted); width: 140px;">Tanggal Bayar</td>
                    <td style="padding: 8px 0; font-weight: 600;">: <?= formatTanggal($pembayaran['tanggal_bayar']) ?></td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: var(--text-muted);">Jumlah Transfer</td>
                    <td style="padding: 8px 0; font-weight: 600; color: #1a8a4a;">: Rp <?= number_format($pembayaran['jumlah_bayar'],0,',','.') ?></td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: var(--text-muted);">Metode</td>
                    <td style="padding: 8px 0; font-weight: 600;">: <?= htmlspecialchars($pembayaran['metode_bayar']) ?></td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: var(--text-muted);">Status Bayar</td>
                    <td style="padding: 8px 0;">: <?= badgeStatus($pembayaran['status']) ?></td>
                </tr>
            </table>

            <div style="margin-bottom: 25px;">
                <label style="color:var(--text-muted); font-size:12px; font-weight:600; display:block; margin-bottom:8px;">Bukti Pembayaran</label>
                <a href="../assets/uploads/bukti/<?= $pembayaran['bukti_pembayaran'] ?>" target="_blank">
                    <img src="../assets/uploads/bukti/<?= $pembayaran['bukti_pembayaran'] ?>" style="width:100%; max-height:250px; object-fit:contain; border:1px solid var(--border); border-radius:8px; background:#f8fafc; padding:10px;">
                </a>
            </div>

            <?php if ($pembayaran['status'] === 'Menunggu Verifikasi'): ?>
                <form action="verifikasi_pembayaran.php" method="POST">
                    <input type="hidden" name="pembayaran_id" value="<?= $pembayaran['id'] ?>">
                    <input type="hidden" name="tagihan_id" value="<?= $tagihan['id'] ?>">
                    
                    <div class="form-group mb-3">
                        <label class="form-label-custom">Verifikasi</label>
                        <select name="status" class="form-control-custom" required>
                            <option value="Lunas">Terima (Valid & Lunas)</option>
                            <option value="Ditolak">Tolak (Bukti Tidak Valid)</option>
                        </select>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label class="form-label-custom">Catatan (Opsional, terutama jika ditolak)</label>
                        <textarea name="catatan_admin" class="form-control-custom" rows="2" placeholder="Alasan penolakan..."></textarea>
                    </div>

                    <button type="submit" class="btn-pink-full"><i class="fa-solid fa-check-to-slot"></i> Proses Verifikasi</button>
                </form>
            <?php else: ?>
                <div class="alert-custom <?= $pembayaran['status'] === 'Lunas' ? 'alert-success' : 'alert-error' ?>" style="margin-top: 20px;">
                    <i class="fa-solid fa-circle-info"></i> Pembayaran ini telah diverifikasi dengan status: <strong><?= htmlspecialchars($pembayaran['status']) ?></strong>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <div style="text-align: center; padding: 40px 20px;">
                <div style="font-size: 40px; color: #cbd5e1; margin-bottom: 15px;"><i class="fa-solid fa-file-invoice-dollar"></i></div>
                <h6 style="color: var(--text-muted);">Penyewa belum melakukan pembayaran / upload bukti transfer.</h6>
            </div>
        <?php endif; ?>
        
        <div style="margin-top: 25px; text-align: center; display:flex; gap:10px; justify-content:center;">
            <a href="tagihan.php" class="btn-sm-outline"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
            
            <?php if ($tagihan['status'] !== 'Dibatalkan'): ?>
            <a href="tagihan_batal.php?id=<?= $tagihan['id'] ?>" class="btn-sm-danger" onclick="return confirm('Yakin ingin membatalkan tagihan ini? Data tagihan tidak akan berlaku lagi.')"><i class="fa-solid fa-ban"></i> Batalkan Tagihan</a>
            <?php endif; ?>
        </div>
    </div>

</div>

<?php include '../includes/admin_footer.php'; ?>

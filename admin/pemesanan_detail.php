<?php
require_once '../config/koneksi.php';
require_once '../includes/auth_check.php';

requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: pemesanan.php");
    exit;
}

$query = "SELECT p.*, u.nama, u.email, u.no_hp, t.nama_tipe 
          FROM pemesanan p 
          JOIN users u ON p.user_id = u.id 
          JOIN tipe_kontrakan t ON p.tipe_id = t.id 
          WHERE p.id = $id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    header("Location: pemesanan.php");
    exit;
}

$row = mysqli_fetch_assoc($result);

$page_title = "Detail Pemesanan";
$base_url = "../";
include '../includes/admin_header.php';
?>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px;">
    
    <!-- Kiri: Info Detail -->
    <div>
        <div class="card-custom" style="padding: 30px; margin-bottom: 20px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; border-bottom: 1px solid var(--border); padding-bottom: 15px;">
                <h5 style="font-weight: 700; margin: 0;">Detail Pemesanan</h5>
                <?= badgeStatus($row['status']) ?>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
                <div>
                    <label style="color:var(--text-muted); font-size:12px; font-weight:600;">Kode Pemesanan</label>
                    <div style="font-size:15px; font-weight:700;"><?= htmlspecialchars($row['kode_pemesanan']) ?></div>
                </div>
                <div>
                    <label style="color:var(--text-muted); font-size:12px; font-weight:600;">Tanggal Pesan</label>
                    <div style="font-size:14px; font-weight:500;"><?= formatTanggal($row['tanggal_pesan']) ?></div>
                </div>
                <div>
                    <label style="color:var(--text-muted); font-size:12px; font-weight:600;">Calon Penyewa</label>
                    <div style="font-size:14px; font-weight:700;"><?= htmlspecialchars($row['nama']) ?></div>
                    <div style="font-size:12px; color:var(--text-muted);"><i class="fa-brands fa-whatsapp text-pink"></i> <?= htmlspecialchars($row['no_hp']) ?></div>
                </div>
                <div>
                    <label style="color:var(--text-muted); font-size:12px; font-weight:600;">Tipe Kontrakan</label>
                    <div style="font-size:14px; font-weight:700; color:var(--primary-pink);"><?= htmlspecialchars($row['nama_tipe']) ?></div>
                    <div style="font-size:12px; color:var(--text-muted);">Rp <?= number_format($row['harga_sewa'],0,',','.') ?> / bulan</div>
                </div>
            </div>

            <div style="background: #f8fafc; padding: 15px; border-radius: 8px; border: 1px solid var(--border); margin-bottom: 25px;">
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px;">
                    <div>
                        <label style="color:var(--text-muted); font-size:12px; font-weight:600;">Mulai Sewa</label>
                        <div style="font-size:14px; font-weight:600;"><?= formatTanggal($row['tanggal_mulai']) ?></div>
                    </div>
                    <div>
                        <label style="color:var(--text-muted); font-size:12px; font-weight:600;">Durasi Awal</label>
                        <div style="font-size:14px; font-weight:600;"><?= $row['durasi_sewa'] ?> Bulan</div>
                    </div>
                    <div>
                        <label style="color:var(--text-muted); font-size:12px; font-weight:600;">Total Estimasi</label>
                        <div style="font-size:16px; font-weight:700; color:var(--primary-pink);">Rp <?= number_format($row['total_estimasi'],0,',','.') ?></div>
                    </div>
                </div>
            </div>

            <div>
                <label style="color:var(--text-muted); font-size:12px; font-weight:600;">Catatan Penyewa:</label>
                <div style="font-size:14px; line-height:1.6; padding:10px 0;">
                    <?= !empty($row['catatan']) ? nl2br(htmlspecialchars($row['catatan'])) : '<span style="color:#aaa; font-style:italic;">Tidak ada catatan</span>' ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Kanan: Form Aksi -->
    <div>
        <div class="card-custom" style="padding: 25px;">
            <h5 style="font-weight: 700; margin-bottom: 20px;">Tindakan Admin</h5>
            
            <?php if ($row['status'] === 'Menunggu Konfirmasi'): ?>
            <form action="pemesanan_update.php" method="POST">
                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                
                <div class="form-group mb-3">
                    <label class="form-label-custom">Update Status</label>
                    <select name="status" class="form-control-custom" required>
                        <option value="Diterima">Terima Pemesanan</option>
                        <option value="Ditolak">Tolak Pemesanan</option>
                    </select>
                </div>
                
                <div class="form-group mb-3">
                    <label class="form-label-custom">Keterangan / Balasan (Opsional)</label>
                    <textarea name="keterangan_admin" class="form-control-custom" rows="3" placeholder="Misal: Pesanan diterima, tagihan akan segera dibuat."></textarea>
                </div>

                <button type="submit" class="btn-pink-full"><i class="fa-solid fa-check-double"></i> Proses Status</button>
            </form>
            <?php else: ?>
            <div class="alert-custom alert-info" style="background:#e3f2fd; color:#1565c0; border:none; padding:15px; font-size:13px;">
                <i class="fa-solid fa-circle-info"></i> Pemesanan ini sudah diproses dan berstatus <strong><?= htmlspecialchars($row['status']) ?></strong>.
            </div>
            
            <div style="margin-top:15px;">
                <label style="color:var(--text-muted); font-size:12px; font-weight:600;">Keterangan Admin:</label>
                <div style="font-size:13px; line-height:1.5; padding-top:5px;">
                    <?= !empty($row['keterangan_admin']) ? nl2br(htmlspecialchars($row['keterangan_admin'])) : '-' ?>
                </div>
            </div>

            <?php if ($row['status'] === 'Diterima'): ?>
                <hr style="border:0; border-top:1px solid var(--border); margin:20px 0;">
                <p style="font-size:13px; color:var(--text-muted); margin-bottom:10px;">Langkah selanjutnya: Buat tagihan untuk pemesanan ini.</p>
                <a href="tagihan_tambah.php?pemesanan_id=<?= $row['id'] ?>" class="btn-pink-full" style="text-align:center; text-decoration:none;"><i class="fa-solid fa-file-invoice-dollar"></i> Buat Tagihan</a>
            <?php endif; ?>
            
            <?php if (in_array($row['status'], ['Menunggu Konfirmasi', 'Diterima'])): ?>
                <div style="margin-top: 20px;">
                    <a href="pemesanan_batal.php?id=<?= $row['id'] ?>" class="btn-sm-danger" onclick="return confirm('PERINGATAN: Membatalkan pesanan ini akan mengubah statusnya secara permanen. Lanjutkan?')" style="display:block; text-align:center; padding:10px;"><i class="fa-solid fa-ban"></i> Batalkan Pesanan (Human Error)</a>
                </div>
            <?php endif; ?>

            <?php endif; ?>

            <div style="margin-top: 20px; text-align: center;">
                <a href="pemesanan.php" class="btn-sm-outline"><i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar</a>
            </div>
        </div>
    </div>

</div>

<?php include '../includes/admin_footer.php'; ?>

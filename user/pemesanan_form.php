<?php
require_once '../config/koneksi.php';
require_once '../includes/auth_check.php';

requireUser();

$id_tipe = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id_tipe <= 0) {
    header("Location: ../tipe_kontrakan.php");
    exit;
}

// Ambil data tipe
$stmt = $conn->prepare("SELECT * FROM tipe_kontrakan WHERE id = ? AND status = 'Tersedia'");
$stmt->bind_param("i", $id_tipe);
$stmt->execute();
$res_tipe = $stmt->get_result();

if ($res_tipe->num_rows == 0) {
    echo "<script>alert('Tipe kontrakan tidak tersedia.'); window.location.href='../tipe_kontrakan.php';</script>";
    exit;
}

$tipe = $res_tipe->fetch_assoc();
$user_id = $_SESSION['user_id'];
$nama_user = $_SESSION['nama'];

// Cek apakah user sudah punya pemesanan yang 'Menunggu Konfirmasi' atau 'Diterima' untuk tipe ini
// (Opsional, tapi bagus untuk mencegah double booking)
$stmt_cek = $conn->prepare("SELECT id FROM pemesanan WHERE user_id = ? AND status IN ('Menunggu Konfirmasi', 'Diterima')");
$stmt_cek->bind_param("i", $user_id);
$stmt_cek->execute();
$res_cek = $stmt_cek->get_result();

$base_url = "../";
include '../includes/header.php';
include '../includes/navbar.php';
?>

<div style="background: #f4f6f9; padding: 40px 0; min-height: 80vh;">
    <div style="max-width: 800px; margin: 0 auto; padding: 0 20px;">
        
        <h3 style="font-weight: 700; margin-bottom: 25px;">Form Pemesanan Sewa</h3>

        <?php if ($res_cek->num_rows > 0): ?>
            <div class="alert-custom alert-warning" style="background:#fff8e1; color:#b07d00; border-left:4px solid #b07d00; border-radius:8px; padding:15px; margin-bottom:20px;">
                <i class="fa-solid fa-triangle-exclamation" style="margin-right:5px;"></i> Anda masih memiliki pemesanan aktif (Menunggu Konfirmasi / Diterima). Disarankan menyelesaikan proses tersebut terlebih dahulu di menu <strong>Riwayat Pemesanan</strong>.
            </div>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: 1fr; gap: 20px;">
            <div class="card-custom" style="padding: 30px;">
                <form action="pemesanan_simpan.php" method="POST">
                    <input type="hidden" name="tipe_id" value="<?= $tipe['id'] ?>">
                    <input type="hidden" name="harga_sewa" id="harga_sewa" value="<?= $tipe['harga_sewa'] ?>">
                    
                    <h6 style="font-weight:700; margin-bottom:15px; border-bottom:1px solid var(--border); padding-bottom:10px;">Informasi Pemesan</h6>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div class="form-group mb-3">
                            <label class="form-label-custom">Nama Lengkap</label>
                            <input type="text" class="form-control-custom" value="<?= htmlspecialchars($nama_user) ?>" readonly style="background:#f0f4f8;">
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label-custom">Kode Pemesanan</label>
                            <input type="text" class="form-control-custom" value="(Otomatis)" readonly style="background:#f0f4f8;">
                        </div>
                    </div>

                    <h6 style="font-weight:700; margin-bottom:15px; border-bottom:1px solid var(--border); padding-bottom:10px; margin-top:10px;">Detail Sewa</h6>
                    
                    <div class="form-group mb-3">
                        <label class="form-label-custom">Tipe Kontrakan Pilihan</label>
                        <input type="text" class="form-control-custom" value="<?= htmlspecialchars($tipe['nama_tipe']) ?> - Rp <?= number_format($tipe['harga_sewa'],0,',','.') ?>/bulan" readonly style="background:#f0f4f8;">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div class="form-group mb-3">
                            <label class="form-label-custom">Tanggal Rencana Mulai Sewa <span style="color:red;">*</span></label>
                            <input type="date" name="tanggal_mulai" class="form-control-custom" required min="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label-custom">Durasi Sewa Awal <span style="color:red;">*</span></label>
                            <select name="durasi_sewa" id="durasi_sewa" class="form-control-custom" required>
                                <option value="1">1 Bulan</option>
                                <option value="3">3 Bulan</option>
                                <option value="6">6 Bulan</option>
                                <option value="12">1 Tahun (12 Bulan)</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label-custom">Catatan Tambahan (Opsional)</label>
                        <textarea name="catatan" class="form-control-custom" rows="3" placeholder="Misal: Saya akan masuk tanggal 10 pagi."></textarea>
                    </div>

                    <div style="background: var(--light-pink); padding: 20px; border-radius: 8px; margin: 25px 0; border: 1px solid #f8bbd0;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <h6 style="margin:0; font-size:14px; color:var(--text);">Total Estimasi Sewa Awal</h6>
                                <p style="margin:0; font-size:12px; color:var(--primary-pink);">Harga Sewa &times; Durasi</p>
                            </div>
                            <h3 id="total_display" style="margin:0; font-size:24px; font-weight:700; color:var(--primary-pink);">Rp <?= number_format($tipe['harga_sewa'],0,',','.') ?></h3>
                            <input type="hidden" name="total_estimasi" id="total_estimasi" value="<?= $tipe['harga_sewa'] ?>">
                        </div>
                    </div>
                    
                    <div style="background: #fff8e1; border: 1px solid #ffe082; padding: 12px; border-radius: 8px; font-size: 13px; color: #b07d00; margin-bottom: 25px;">
                        <i class="fa-solid fa-circle-info"></i> <strong>Perhatian:</strong> Ini baru proses pemesanan. Tagihan pembayaran akan diterbitkan oleh Admin setelah pemesanan Anda diterima.
                    </div>

                    <div style="display: flex; gap: 15px;">
                        <button type="submit" class="btn-pink" style="flex:1; justify-content:center; padding:12px;"><i class="fa-solid fa-paper-plane"></i> Kirim Pemesanan</button>
                        <a href="../detail_tipe.php?id=<?= $tipe['id'] ?>" class="btn-outline-pink" style="padding:12px 25px;">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

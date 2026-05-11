<?php
// Mencegah browser melakukan cache pada halaman ini agar JS terbaru selalu dimuat
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

require_once '../config/koneksi.php';
require_once '../includes/auth_check.php';

requireAdmin();

$pemesanan_id = isset($_GET['pemesanan_id']) ? (int)$_GET['pemesanan_id'] : 0;

if ($pemesanan_id <= 0) {
    header("Location: pemesanan.php");
    exit;
}

// Ambil data pemesanan
$stmt = $conn->prepare("SELECT p.*, u.nama, t.nama_tipe FROM pemesanan p JOIN users u ON p.user_id = u.id JOIN tipe_kontrakan t ON p.tipe_id = t.id WHERE p.id = ? AND p.status = 'Diterima'");
$stmt->bind_param("i", $pemesanan_id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows == 0) {
    $_SESSION['error'] = "Pemesanan tidak valid atau belum berstatus Diterima.";
    header("Location: pemesanan.php");
    exit;
}
$pemesanan = $res->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bulan_tagihan = bersihkan($conn, $_POST['bulan_tagihan']);
    $biaya_sewa = (float)str_replace('.', '', $_POST['biaya_sewa']);
    $biaya_air = (float)str_replace('.', '', $_POST['biaya_air']);
    $biaya_listrik = (float)str_replace('.', '', $_POST['biaya_listrik']);
    $biaya_lain = (float)str_replace('.', '', $_POST['biaya_lain']);
    
    // Kalkulasi ulang di backend agar tidak bergantung pada JavaScript yang mungkin error/ter-cache
    $total_tagihan = $biaya_sewa + $biaya_air + $biaya_listrik + $biaya_lain;
    
    $tanggal_jatuh_tempo = bersihkan($conn, $_POST['tanggal_jatuh_tempo']);
    $keterangan = bersihkan($conn, $_POST['keterangan']);
    
    $kode_tagihan = buatKodeTagihan();
    $status = 'Belum Dibayar';

    $stmt_insert = $conn->prepare("INSERT INTO tagihan (kode_tagihan, pemesanan_id, bulan_tagihan, biaya_sewa, biaya_air, biaya_listrik, biaya_lain, total_tagihan, tanggal_jatuh_tempo, status, keterangan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt_insert->bind_param("sisdddddsss", $kode_tagihan, $pemesanan_id, $bulan_tagihan, $biaya_sewa, $biaya_air, $biaya_listrik, $biaya_lain, $total_tagihan, $tanggal_jatuh_tempo, $status, $keterangan);

    if ($stmt_insert->execute()) {
        $_SESSION['success'] = "Tagihan untuk bulan " . formatBulanTagihan($bulan_tagihan) . " berhasil dibuat.";
        header("Location: tagihan.php");
        exit;
    } else {
        $_SESSION['error'] = "Gagal membuat tagihan.";
    }
}

$page_title = "Buat Tagihan Baru";
$base_url = "../";
include '../includes/admin_header.php';
?>

<div class="card-custom" style="padding: 30px; max-width: 800px;">
    
    <div style="background: #e3f2fd; padding: 15px; border-radius: 8px; margin-bottom: 25px; font-size: 13.5px; border: 1px solid #bbdefb; color: #1565c0;">
        <strong>Informasi Pemesanan:</strong><br>
        Penyewa: <?= htmlspecialchars($pemesanan['nama']) ?><br>
        Tipe: <?= htmlspecialchars($pemesanan['nama_tipe']) ?><br>
        Biaya Sewa Dasar: Rp <?= number_format($pemesanan['harga_sewa'], 0, ',', '.') ?> / bulan
    </div>

    <form action="" method="POST">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group mb-3">
                <label class="form-label-custom">Bulan Tagihan <span style="color:red">*</span></label>
                <input type="month" name="bulan_tagihan" class="form-control-custom" required value="<?= date('Y-m') ?>">
            </div>
            <div class="form-group mb-3">
                <label class="form-label-custom">Tanggal Jatuh Tempo <span style="color:red">*</span></label>
                <input type="date" name="tanggal_jatuh_tempo" class="form-control-custom" required value="<?= date('Y-m-10', strtotime('+1 month')) ?>">
            </div>
        </div>

        <h6 style="font-weight:700; margin-bottom:15px; border-bottom:1px solid var(--border); padding-bottom:10px; margin-top:10px;">Rincian Biaya</h6>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group mb-3">
                <label class="form-label-custom">Biaya Sewa</label>
                <div class="input-icon-wrap">
                    <span style="position:absolute; left:13px; top:50%; transform:translateY(-50%); font-weight:600; color:var(--text-muted);">Rp</span>
                    <input type="text" name="biaya_sewa" id="biaya_sewa" class="form-control-custom harga-input-v2" style="padding-left:45px;" value="<?= number_format($pemesanan['harga_sewa'], 0, '', '.') ?>" required>
                </div>
            </div>
            <div class="form-group mb-3">
                <label class="form-label-custom">Biaya Air</label>
                <div class="input-icon-wrap">
                    <span style="position:absolute; left:13px; top:50%; transform:translateY(-50%); font-weight:600; color:var(--text-muted);">Rp</span>
                    <input type="text" name="biaya_air" id="biaya_air" class="form-control-custom harga-input-v2" style="padding-left:45px;" value="0" required>
                </div>
            </div>
            <div class="form-group mb-3">
                <label class="form-label-custom">Biaya Listrik</label>
                <div class="input-icon-wrap">
                    <span style="position:absolute; left:13px; top:50%; transform:translateY(-50%); font-weight:600; color:var(--text-muted);">Rp</span>
                    <input type="text" name="biaya_listrik" id="biaya_listrik" class="form-control-custom harga-input-v2" style="padding-left:45px;" value="0" required>
                </div>
            </div>
            <div class="form-group mb-3">
                <label class="form-label-custom">Biaya Lain-lain (Opsional)</label>
                <div class="input-icon-wrap">
                    <span style="position:absolute; left:13px; top:50%; transform:translateY(-50%); font-weight:600; color:var(--text-muted);">Rp</span>
                    <input type="text" name="biaya_lain" id="biaya_lain" class="form-control-custom harga-input-v2" style="padding-left:45px;" value="0" required>
                </div>
            </div>
        </div>

        <div class="form-group mb-3">
            <label class="form-label-custom">Keterangan / Catatan Tagihan</label>
            <textarea name="keterangan" class="form-control-custom" rows="2" placeholder="Misal: Tagihan bulan ini sudah termasuk biaya perbaikan keran air."></textarea>
        </div>

        <div style="background: var(--light-pink); padding: 20px; border-radius: 8px; margin: 25px 0; border: 1px solid #f8bbd0; display:flex; justify-content:space-between; align-items:center;">
            <h6 style="margin:0; font-size:16px; color:var(--text);">Total Tagihan</h6>
            <h3 id="total_tagihan_display_v2" style="margin:0; font-size:24px; font-weight:700; color:var(--primary-pink);">Rp <?= number_format($pemesanan['harga_sewa'],0,',','.') ?></h3>
            <input type="hidden" name="total_tagihan" id="total_tagihan" value="<?= $pemesanan['harga_sewa'] ?>">
        </div>

        <div style="display: flex; gap: 15px;">
            <button type="submit" class="btn-pink" style="flex:1; justify-content:center;"><i class="fa-solid fa-save"></i> Buat Tagihan</button>
            <a href="pemesanan_detail.php?id=<?= $pemesanan_id ?>" class="btn-outline-pink" style="padding:10px 25px;">Batal</a>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const inputs = document.querySelectorAll('.harga-input-v2');
    const totalDisplay = document.getElementById('total_tagihan_display_v2');
    const totalHidden = document.getElementById('total_tagihan');

    function formatNumber(num) {
        if (!num) return '0';
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function hitungTotal() {
        let total = 0;
        inputs.forEach(input => {
            // Hapus semua karakter yang bukan angka
            let cleanStr = input.value.replace(/[^0-9]/g, '');
            let parsed = parseInt(cleanStr, 10);
            if (!isNaN(parsed)) {
                total += parsed;
            }
        });
        
        totalDisplay.textContent = 'Rp ' + formatNumber(total);
        totalHidden.value = total;
    }

    inputs.forEach(input => {
        input.addEventListener('input', function() {
            let val = this.value.replace(/[^0-9]/g, '');
            if(val !== '') {
                this.value = formatNumber(val);
            } else {
                this.value = '';
            }
            hitungTotal();
        });
    });
    
    // Jalankan sekali saat halaman dimuat untuk memastikan total sinkron
    hitungTotal();
});
</script>

<?php include '../includes/admin_footer.php'; ?>

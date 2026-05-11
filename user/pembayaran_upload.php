<?php
require_once '../config/koneksi.php';
require_once '../includes/auth_check.php';

requireUser();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: tagihan_saya.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Cek apakah tagihan ini milik user tersebut dan statusnya bisa dibayar
$stmt = $conn->prepare("SELECT t.*, tk.nama_tipe FROM tagihan t JOIN pemesanan p ON t.pemesanan_id = p.id JOIN tipe_kontrakan tk ON p.tipe_id = tk.id WHERE t.id = ? AND p.user_id = ? AND t.status IN ('Belum Dibayar', 'Terlambat')");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows == 0) {
    $_SESSION['error'] = "Tagihan tidak ditemukan atau sudah dalam proses/lunas.";
    header("Location: tagihan_saya.php");
    exit;
}

$tagihan = $res->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal_bayar = date('Y-m-d');
    $jumlah_bayar = (float)str_replace('.', '', $_POST['jumlah_bayar']);
    $metode_bayar = bersihkan($conn, $_POST['metode_bayar']);
    
    $bukti_pembayaran = null;
    if (isset($_FILES['bukti_pembayaran']) && $_FILES['bukti_pembayaran']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'pdf'];
        $filename = $_FILES['bukti_pembayaran']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_name = 'bukti_' . $id . '_' . time() . '.' . $ext;
            $dest = '../assets/uploads/bukti/' . $new_name;
            if (move_uploaded_file($_FILES['bukti_pembayaran']['tmp_name'], $dest)) {
                $bukti_pembayaran = $new_name;
            }
        } else {
            $_SESSION['error'] = "Format file tidak diizinkan. Gunakan JPG, PNG, atau PDF.";
            header("Location: pembayaran_upload.php?id=" . $id);
            exit;
        }
    } else {
        $_SESSION['error'] = "Bukti transfer wajib diunggah.";
        header("Location: pembayaran_upload.php?id=" . $id);
        exit;
    }

    // Mulai transaksi
    mysqli_begin_transaction($conn);
    try {
        $status_bayar = 'Menunggu Verifikasi';
        
        // Insert pembayaran
        $stmt_bayar = $conn->prepare("INSERT INTO pembayaran (tagihan_id, tanggal_bayar, jumlah_bayar, bukti_pembayaran, metode_bayar, status) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt_bayar->bind_param("isdsss", $id, $tanggal_bayar, $jumlah_bayar, $bukti_pembayaran, $metode_bayar, $status_bayar);
        $stmt_bayar->execute();
        
        // Update status tagihan jadi Menunggu Verifikasi
        $stmt_tagihan = $conn->prepare("UPDATE tagihan SET status = ? WHERE id = ?");
        $stmt_tagihan->bind_param("si", $status_bayar, $id);
        $stmt_tagihan->execute();
        
        mysqli_commit($conn);
        $_SESSION['success'] = "Bukti pembayaran berhasil diunggah. Silakan tunggu verifikasi admin.";
        header("Location: tagihan_saya.php");
        exit;
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $_SESSION['error'] = "Gagal memproses pembayaran: " . $e->getMessage();
    }
}

$page_title = "Upload Pembayaran";
$base_url = "../";
include '../includes/header.php';
include '../includes/navbar.php';
?>

<div style="background: #f4f6f9; padding: 40px 0; min-height: 80vh;">
    <div style="max-width: 800px; margin: 0 auto; padding: 0 20px;">
        
        <h3 style="font-weight: 700; margin-bottom: 25px;">Upload Bukti Pembayaran</h3>

        <?php if(isset($_SESSION['error'])): ?>
            <div class="alert-custom alert-error">
                <i class="fa-solid fa-circle-exclamation" style="margin-right:5px;"></i> <?= htmlspecialchars($_SESSION['error']) ?>
                <?php unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: 1fr; gap: 20px;">
            <div class="card-custom" style="padding: 30px;">
                
                <div style="background: #e3f2fd; padding: 15px; border-radius: 8px; margin-bottom: 25px; border: 1px solid #bbdefb; color: #1565c0; font-size:14px;">
                    <strong style="display:block; margin-bottom:8px;">Informasi Tagihan:</strong>
                    Tipe: <?= htmlspecialchars($tagihan['nama_tipe']) ?><br>
                    Bulan: <?= formatBulanTagihan($tagihan['bulan_tagihan']) ?><br>
                    Total Tagihan: <strong style="color:var(--primary-pink); font-size:18px;">Rp <?= number_format($tagihan['total_tagihan'],0,',','.') ?></strong>
                </div>

                <div style="background: #fff8e1; padding: 15px; border-radius: 8px; margin-bottom: 25px; border: 1px solid #ffe082; color: #b07d00; font-size:13px;">
                    <strong>Rekening Pembayaran Resmi:</strong><br>
                    Bank BCA: 1234567890 a.n Kontrakan Ms. Tuty<br>
                    Bank Mandiri: 0987654321 a.n Kontrakan Ms. Tuty
                </div>

                <form action="" method="POST" enctype="multipart/form-data">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div class="form-group mb-3">
                            <label class="form-label-custom">Jumlah Transfer (Rp) <span style="color:red">*</span></label>
                            <input type="text" name="jumlah_bayar" class="form-control-custom" value="<?= number_format($tagihan['total_tagihan'], 0, ',', '.') ?>" oninput="this.value = this.value.replace(/\D/g, '').replace(/\B(?=(\d{3})+(?!\d))/g, '.')" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label-custom">Metode Transfer <span style="color:red">*</span></label>
                            <select name="metode_bayar" class="form-control-custom" required>
                                <option value="Transfer BCA">Transfer BCA</option>
                                <option value="Transfer Mandiri">Transfer Mandiri</option>
                                <option value="Transfer Bank Lain">Transfer Bank Lain</option>
                                <option value="E-Wallet">E-Wallet (Dana/Ovo/Gopay)</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label-custom">Upload Bukti Transfer / Struk <span style="color:red">*</span></label>
                        <input type="file" name="bukti_pembayaran" class="form-control-custom img-preview-input" data-preview="#preview-bukti" accept=".jpg,.jpeg,.png,.pdf" required>
                        <small style="color:var(--text-muted); display:block; margin-top:5px;">Format: JPG, PNG, PDF.</small>
                        <div style="margin-top:10px;">
                            <img id="preview-bukti" src="" style="max-width:100%; max-height:200px; border-radius:8px; display:none; border:1px solid var(--border);">
                        </div>
                    </div>

                    <div style="display: flex; gap: 15px; margin-top: 30px;">
                        <button type="submit" class="btn-pink" style="flex:1; justify-content:center; padding:12px;"><i class="fa-solid fa-cloud-arrow-up"></i> Upload Bukti</button>
                        <a href="tagihan_saya.php" class="btn-outline-pink" style="padding:12px 25px;">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

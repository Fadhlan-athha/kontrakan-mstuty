<?php
require_once '../config/koneksi.php';
require_once '../includes/auth_check.php';

requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: review.php");
    exit;
}

$query = "SELECT r.*, u.nama, tk.nama_tipe 
          FROM review r 
          JOIN users u ON r.user_id = u.id 
          JOIN tipe_kontrakan tk ON r.tipe_id = tk.id 
          WHERE r.id = $id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    header("Location: review.php");
    exit;
}
$review = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $balasan = bersihkan($conn, $_POST['balasan_admin']);
    
    $stmt = $conn->prepare("UPDATE review SET balasan_admin = ? WHERE id = ?");
    $stmt->bind_param("si", $balasan, $id);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = "Balasan review berhasil disimpan.";
        header("Location: review.php");
        exit;
    } else {
        $error = "Gagal menyimpan balasan.";
    }
}

$page_title = "Balas Review";
$base_url = "../";
include '../includes/admin_header.php';
?>

<div style="max-width: 600px;">
    <div class="card-custom" style="padding: 30px;">
        <h5 style="font-weight: 700; margin-bottom: 20px;">Tanggapi Ulasan Penyewa</h5>

        <?php if(isset($error)): ?>
            <div class="alert-custom alert-error">
                <i class="fa-solid fa-circle-exclamation" style="margin-right:5px;"></i> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <div style="background: #f8fafc; padding: 20px; border-radius: 8px; border: 1px solid var(--border); margin-bottom: 25px;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                <div>
                    <h6 style="margin: 0; font-weight: 700;"><?= htmlspecialchars($review['nama']) ?></h6>
                    <div style="font-size: 12px; color: var(--text-muted);">Tipe: <?= htmlspecialchars($review['nama_tipe']) ?> &bull; <?= formatTanggal($review['created_at']) ?></div>
                </div>
                <div style="color: #f1c40f; font-size: 14px;">
                    <?php 
                    for($i=1; $i<=5; $i++){
                        if($i <= $review['rating']) echo '<i class="fa-solid fa-star"></i>';
                        else echo '<i class="fa-regular fa-star" style="color:#ccc;"></i>';
                    }
                    ?>
                </div>
            </div>
            <div style="font-size: 14px; color: var(--text); line-height: 1.6; font-style: italic;">
                "<?= nl2br(htmlspecialchars($review['komentar'])) ?>"
            </div>
        </div>

        <form action="" method="POST">
            <div class="form-group mb-3">
                <label class="form-label-custom">Balasan Anda <span style="color:red">*</span></label>
                <textarea name="balasan_admin" class="form-control-custom" rows="4" placeholder="Tulis tanggapan atau ucapan terima kasih di sini..." required><?= htmlspecialchars($review['balasan_admin'] ?? '') ?></textarea>
            </div>

            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <button type="submit" class="btn-pink"><i class="fa-solid fa-reply"></i> Simpan Balasan</button>
                <a href="review.php" class="btn-sm-outline" style="padding:10px 20px;">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/admin_footer.php'; ?>

<?php
require_once '../config/koneksi.php';
require_once '../includes/auth_check.php';

requireUser();

$user_id = $_SESSION['user_id'];

// Cek apakah user punya pemesanan Diterima (untuk di-review)
$query_tipe = "SELECT DISTINCT t.id, t.nama_tipe 
               FROM pemesanan p 
               JOIN tipe_kontrakan t ON p.tipe_id = t.id 
               WHERE p.user_id = $user_id AND p.status = 'Diterima'";
$result_tipe = mysqli_query($conn, $query_tipe);

if (mysqli_num_rows($result_tipe) == 0) {
    $_SESSION['error'] = "Anda hanya dapat memberikan ulasan jika telah memiliki pemesanan yang diterima.";
    header("Location: ../review.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipe_id = (int)$_POST['tipe_id'];
    $rating = (int)$_POST['rating'];
    $komentar = bersihkan($conn, $_POST['komentar']);
    
    // Validasi rating
    if ($rating < 1) $rating = 1;
    if ($rating > 5) $rating = 5;

    $stmt = $conn->prepare("INSERT INTO review (user_id, tipe_id, rating, komentar) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiis", $user_id, $tipe_id, $rating, $komentar);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = "Terima kasih! Ulasan Anda berhasil ditambahkan.";
        header("Location: ../review.php");
        exit;
    } else {
        $error = "Gagal mengirim ulasan.";
    }
}

$page_title = "Tulis Ulasan";
$base_url = "../";
include '../includes/header.php';
include '../includes/navbar.php';
?>

<div style="background: #f4f6f9; padding: 40px 0; min-height: 80vh;">
    <div style="max-width: 600px; margin: 0 auto; padding: 0 20px;">
        
        <h3 style="font-weight: 700; margin-bottom: 25px;">Tulis Ulasan Anda</h3>

        <?php if(isset($error)): ?>
            <div class="alert-custom alert-error">
                <i class="fa-solid fa-circle-exclamation" style="margin-right:5px;"></i> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <div class="card-custom" style="padding: 30px;">
            <div style="text-align: center; margin-bottom: 25px;">
                <div style="font-size: 50px; color: var(--pink-light); margin-bottom: 10px;"><i class="fa-solid fa-comment-dots"></i></div>
                <p style="color: var(--text-muted); font-size: 13px;">Bagaimana pengalaman Anda selama menyewa di Kontrakan Ms. Tuty? Ulasan Anda sangat berarti bagi kami.</p>
            </div>

            <form action="" method="POST">
                <div class="form-group mb-3">
                    <label class="form-label-custom">Pilih Tipe Kontrakan Anda <span style="color:red">*</span></label>
                    <select name="tipe_id" class="form-control-custom" required>
                        <?php while($t = mysqli_fetch_assoc($result_tipe)): ?>
                            <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['nama_tipe']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label class="form-label-custom">Beri Rating (1 - 5 Bintang) <span style="color:red">*</span></label>
                    <div style="display: flex; gap: 10px; background: #fff8e1; padding: 15px; border-radius: 8px; justify-content: center;">
                        <label style="cursor:pointer; display:flex; flex-direction:column; align-items:center; gap:5px;">
                            <input type="radio" name="rating" value="1" required>
                            <div style="color:#f1c40f;"><i class="fa-solid fa-star"></i> 1</div>
                        </label>
                        <label style="cursor:pointer; display:flex; flex-direction:column; align-items:center; gap:5px;">
                            <input type="radio" name="rating" value="2" required>
                            <div style="color:#f1c40f;"><i class="fa-solid fa-star"></i> 2</div>
                        </label>
                        <label style="cursor:pointer; display:flex; flex-direction:column; align-items:center; gap:5px;">
                            <input type="radio" name="rating" value="3" required>
                            <div style="color:#f1c40f;"><i class="fa-solid fa-star"></i> 3</div>
                        </label>
                        <label style="cursor:pointer; display:flex; flex-direction:column; align-items:center; gap:5px;">
                            <input type="radio" name="rating" value="4" required>
                            <div style="color:#f1c40f;"><i class="fa-solid fa-star"></i> 4</div>
                        </label>
                        <label style="cursor:pointer; display:flex; flex-direction:column; align-items:center; gap:5px;">
                            <input type="radio" name="rating" value="5" checked required>
                            <div style="color:#f1c40f;"><i class="fa-solid fa-star"></i> 5</div>
                        </label>
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label class="form-label-custom">Komentar / Pengalaman Anda <span style="color:red">*</span></label>
                    <textarea name="komentar" class="form-control-custom" rows="5" placeholder="Tulis pengalaman Anda menyewa di sini..." required></textarea>
                </div>

                <div style="display: flex; gap: 15px; margin-top: 25px;">
                    <button type="submit" class="btn-pink" style="flex:1; justify-content:center; padding:12px;"><i class="fa-solid fa-paper-plane"></i> Kirim Ulasan</button>
                    <a href="../review.php" class="btn-outline-pink" style="padding:12px 25px;">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

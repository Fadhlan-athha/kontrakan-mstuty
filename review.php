<?php
require_once 'config/koneksi.php';
require_once 'includes/auth_check.php';
$base_url = "";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div style="background: var(--light-pink); padding: 40px 0;">
    <div style="max-width: 1140px; margin: 0 auto; padding: 0 20px; text-align: center;">
        <h1 style="font-size: 32px; font-weight: 700; color: var(--text);">Ulasan Penyewa</h1>
        <p style="color: var(--text-muted); margin-top: 10px;">Apa kata mereka yang sudah menyewa di Kontrakan Ms. Tuty?</p>
    </div>
</div>

<section class="section" style="background: #f4f6f9; min-height: 500px;">
    <div style="max-width: 800px; margin: 0 auto; padding: 0 20px;">
        
        <?php if(isUser()): ?>
            <div style="text-align: right; margin-bottom: 20px;">
                <a href="user/review_tambah.php" class="btn-pink"><i class="fa-solid fa-pen-to-square"></i> Tulis Ulasan</a>
            </div>
        <?php endif; ?>

        <?php
        $query = "SELECT r.*, u.nama, t.nama_tipe 
                  FROM review r 
                  JOIN users u ON r.user_id = u.id 
                  JOIN tipe_kontrakan t ON r.tipe_id = t.id 
                  ORDER BY r.created_at DESC";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0):
            while ($row = mysqli_fetch_assoc($result)):
        ?>
            <div class="review-card">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div class="reviewer">
                        <div class="avatar"><?= strtoupper(substr($row['nama'], 0, 1)) ?></div>
                        <div>
                            <h6 style="margin: 0; font-weight: 700; font-size: 14px;"><?= htmlspecialchars($row['nama']) ?></h6>
                            <p style="margin: 0; font-size: 12px; color: var(--text-muted);">Menyewa <?= htmlspecialchars($row['nama_tipe']) ?> &bull; <?= formatTanggal($row['created_at']) ?></p>
                        </div>
                    </div>
                    <div class="stars">
                        <?php 
                        for($i=1; $i<=5; $i++){
                            if($i <= $row['rating']) {
                                echo '<i class="fa-solid fa-star"></i>';
                            } else {
                                echo '<i class="fa-regular fa-star" style="color:#ccc;"></i>';
                            }
                        }
                        ?>
                    </div>
                </div>
                
                <p style="margin-top: 10px; color: var(--text); line-height: 1.6; font-size: 14px;">
                    "<?= nl2br(htmlspecialchars($row['komentar'])) ?>"
                </p>

                <?php if (!empty($row['balasan_admin'])): ?>
                    <div class="review-reply">
                        <div style="font-weight: 700; margin-bottom: 5px; color: var(--primary-pink);"><i class="fa-solid fa-reply"></i> Balasan Admin:</div>
                        <p style="margin: 0; color: var(--text-muted);"><?= nl2br(htmlspecialchars($row['balasan_admin'])) ?></p>
                    </div>
                <?php endif; ?>
            </div>
        <?php 
            endwhile;
        else:
        ?>
            <div class="card-custom" style="padding: 50px; text-align: center;">
                <div style="font-size: 40px; color: #ccc; margin-bottom: 15px;"><i class="fa-regular fa-comment-dots"></i></div>
                <h5 style="color: var(--text-muted);">Belum ada ulasan.</h5>
                <p style="color: #aaa; font-size: 13px;">Jadilah yang pertama memberikan ulasan setelah Anda menyewa.</p>
            </div>
        <?php endif; ?>

    </div>
</section>

<?php include 'includes/footer.php'; ?>

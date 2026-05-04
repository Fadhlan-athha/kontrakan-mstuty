<?php
require_once 'config/koneksi.php';
require_once 'includes/auth_check.php';
$base_url = "";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div style="background: var(--pink-light); padding: 40px 0;">
    <div style="max-width: 1140px; margin: 0 auto; padding: 0 20px; text-align: center;">
        <h1 style="font-size: 32px; font-weight: 700; color: var(--text);">Pilihan Tipe Kontrakan</h1>
        <p style="color: var(--text-muted); margin-top: 10px;">Temukan tipe hunian yang paling sesuai dengan kebutuhan dan budget Anda</p>
    </div>
</div>

<section class="section" style="background: #f4f6f9; min-height: 600px;">
    <div style="max-width: 1140px; margin: 0 auto; padding: 0 20px;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 30px;">
            <?php
            $query = "SELECT * FROM tipe_kontrakan ORDER BY harga_sewa ASC";
            $result = mysqli_query($conn, $query);
            
            if(mysqli_num_rows($result) > 0):
                while($row = mysqli_fetch_assoc($result)):
                    $foto = $row['foto_utama'] ? 'assets/uploads/' . $row['foto_utama'] : 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80';
            ?>
            <div class="card-custom">
                <img src="<?= $foto ?>" class="card-img" alt="<?= htmlspecialchars($row['nama_tipe']) ?>">
                <div class="card-body-custom">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px;">
                        <div>
                            <h3 class="card-title"><?= htmlspecialchars($row['nama_tipe']) ?></h3>
                            <div class="card-price">Rp <?= number_format($row['harga_sewa'], 0, ',', '.') ?><span>/bulan</span></div>
                        </div>
                        <?= badgeStatus($row['status']) ?>
                    </div>
                    
                    <p style="color: var(--text-muted); font-size: 13px; line-height: 1.6; margin-bottom: 15px; height: 42px; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">
                        <?= htmlspecialchars($row['deskripsi']) ?>
                    </p>

                    <ul class="fasil-list mb-3">
                        <li><i class="fa-solid fa-vector-square"></i> <?= htmlspecialchars(str_replace(['┬▓', '²'], '2', $row['luas'])) ?></li>
                        <li><i class="fa-solid fa-shower"></i> <?= $row['kamar_mandi'] ?> K. Mandi</li>
                        <li><i class="fa-solid fa-bolt"></i> <?= htmlspecialchars($row['listrik']) ?></li>
                        <li><i class="fa-solid fa-droplet"></i> <?= htmlspecialchars($row['air']) ?></li>
                        <li><i class="fa-solid fa-motorcycle"></i> Parkir Motor</li>
                        <li><i class="fa-solid fa-door-open"></i> Akses <?= htmlspecialchars($row['akses']) ?></li>
                    </ul>
                    <a href="detail_tipe.php?id=<?= $row['id'] ?>" class="btn-pink" style="width: 100%; justify-content: center;">Lihat Detail & Pesan</a>
                </div>
            </div>
            <?php 
                endwhile; 
            else:
            ?>
            <div style="grid-column: 1 / -1; text-align: center; padding: 50px;">
                <h4 style="color: var(--text-muted);">Belum ada data tipe kontrakan.</h4>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

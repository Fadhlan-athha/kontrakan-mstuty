<?php
require_once 'config/koneksi.php';
require_once 'includes/auth_check.php';
$base_url = "";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- Hero Section -->
<section class="hero-section">
    <div style="max-width: 1140px; margin: 0 auto; padding: 0 20px; display: grid; grid-template-columns: 1fr 1fr; gap: 40px; align-items: center;">
        <div>
            <h1>Temukan Kontrakan <span>Nyaman & Strategis</span></h1>
            <p>Pilihan hunian terbaik dengan fasilitas lengkap, harga terjangkau, dan lokasi yang strategis untuk kenyamanan aktivitas Anda sehari-hari.</p>
            <div style="display: flex; gap: 15px; margin-top: 10px;">
                <a href="tipe_kontrakan.php" class="btn-pink">Lihat Tipe Kontrakan</a>
                <a href="https://wa.me/6288808979807" target="_blank" class="btn-outline-pink"><i class="fa-brands fa-whatsapp"></i> Hubungi Admin</a>
            </div>
        </div>
        <div class="hero-img">
            <img src="https://images.unsplash.com/photo-1518780664697-55e3ad937233?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Kontrakan Nyaman">
        </div>
    </div>
</section>

<!-- Keunggulan Section -->
<section class="section" style="background: #fff;">
    <div style="max-width: 1140px; margin: 0 auto; padding: 0 20px;">
        <div style="text-align: center;">
            <h2 class="section-title">Kenapa Memilih Kami?</h2>
            <div class="divider-pink" style="margin: 10px auto 40px;"></div>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px;">
            <div class="feature-card">
                <div class="feat-icon"><i class="fa-solid fa-map-location-dot"></i></div>
                <h5>Lokasi Strategis</h5>
                <p>Dekat dengan jalan raya, transportasi umum, pasar, dan berbagai fasilitas umum lainnya.</p>
            </div>
            <div class="feature-card">
                <div class="feat-icon"><i class="fa-solid fa-shield-halved"></i></div>
                <h5>Aman & Nyaman</h5>
                <p>Lingkungan tenang dan aman, sangat mendukung untuk tempat istirahat Anda.</p>
            </div>
            <div class="feature-card">
                <div class="feat-icon"><i class="fa-solid fa-faucet-drip"></i></div>
                <h5>Fasilitas Penting</h5>
                <p>Air bersih lancar, listrik mandiri, parkir motor luas, dan desain bangunan rapi.</p>
            </div>
            <div class="feature-card">
                <div class="feat-icon"><i class="fa-solid fa-tags"></i></div>
                <h5>Harga Bersahabat</h5>
                <p>Beragam pilihan tipe kamar yang bisa disesuaikan dengan budget Anda setiap bulannya.</p>
            </div>
        </div>
    </div>
</section>

<!-- Tipe Unggulan Section -->
<section class="section">
    <div style="max-width: 1140px; margin: 0 auto; padding: 0 20px;">
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 30px;">
            <div>
                <h2 class="section-title">Tipe Pilihan</h2>
                <div class="divider-pink"></div>
            </div>
            <a href="tipe_kontrakan.php" style="color:var(--primary-pink); font-weight:600; font-size:14px;">Lihat Semua <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
            <?php
            $query = "SELECT * FROM tipe_kontrakan WHERE status = 'Tersedia' ORDER BY harga_sewa ASC LIMIT 3";
            $result = mysqli_query($conn, $query);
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
                    <ul class="fasil-list mb-3">
                        <li><i class="fa-solid fa-vector-square"></i> <?= htmlspecialchars(str_replace(['┬▓', '²'], '2', $row['luas'])) ?></li>
                        <li><i class="fa-solid fa-shower"></i> <?= $row['kamar_mandi'] ?> K. Mandi</li>
                        <li><i class="fa-solid fa-bolt"></i> <?= htmlspecialchars($row['listrik']) ?></li>
                        <li><i class="fa-solid fa-droplet"></i> <?= htmlspecialchars($row['air']) ?></li>
                    </ul>
                    <a href="detail_tipe.php?id=<?= $row['id'] ?>" class="btn-pink" style="width: 100%; justify-content: center;">Lihat Detail</a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

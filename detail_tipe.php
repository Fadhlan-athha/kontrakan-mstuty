<?php
require_once 'config/koneksi.php';
require_once 'includes/auth_check.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: tipe_kontrakan.php");
    exit;
}

$query = "SELECT * FROM tipe_kontrakan WHERE id = $id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    header("Location: tipe_kontrakan.php");
    exit;
}

$row = mysqli_fetch_assoc($result);
$foto = $row['foto_utama'] ? 'assets/uploads/' . $row['foto_utama'] : 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80';

$base_url = "";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div style="background: #f4f6f9; padding: 40px 0; min-height: 80vh;">
    <div style="max-width: 1140px; margin: 0 auto; padding: 0 20px;">
        
        <!-- Proses Booking Step -->
        <div class="booking-steps">
            <div class="booking-step">
                <div class="step-num">1</div>
                <h6>Pilih Tipe</h6>
                <p>Cek detail & fasilitas</p>
            </div>
            <div class="booking-step">
                <div class="step-num">2</div>
                <h6>Form Pemesanan</h6>
                <p>Isi data durasi sewa</p>
            </div>
            <div class="booking-step">
                <div class="step-num">3</div>
                <h6>Tunggu Konfirmasi</h6>
                <p>Admin memproses data</p>
            </div>
            <div class="booking-step">
                <div class="step-num">4</div>
                <h6>Bayar Tagihan</h6>
                <p>Setelah pesanan diterima</p>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 350px; gap: 30px;">
            <!-- Kiri: Detail & Foto -->
            <div class="card-custom" style="padding: 0; overflow: hidden;">
                <div style="position: relative; width: 100%; height: 400px; overflow: hidden;">
                    <div id="image-slider" style="display: flex; width: 100%; height: 100%; overflow-x: auto; scroll-snap-type: x mandatory; scroll-behavior: smooth; -ms-overflow-style: none; scrollbar-width: none;">
                        <?php 
                        $photo_count = 0;
                        if($row['foto_utama']): 
                            $photo_count++;
                        ?>
                        <img src="assets/uploads/<?= $row['foto_utama'] ?>" style="flex: 0 0 100%; width: 100%; height: 100%; object-fit: cover; scroll-snap-align: start;" alt="<?= htmlspecialchars($row['nama_tipe']) ?>">
                        <?php endif; ?>
                        
                        <?php 
                        if(!empty($row['foto_2'])):
                            $photo_count++;
                        ?>
                        <img src="assets/uploads/<?= $row['foto_2'] ?>" style="flex: 0 0 100%; width: 100%; height: 100%; object-fit: cover; scroll-snap-align: start;" alt="<?= htmlspecialchars($row['nama_tipe']) ?> Galeri">
                        <?php endif; ?>
                        
                        <?php 
                        if(!empty($row['foto_3'])):
                            $photo_count++;
                        ?>
                        <img src="assets/uploads/<?= $row['foto_3'] ?>" style="flex: 0 0 100%; width: 100%; height: 100%; object-fit: cover; scroll-snap-align: start;" alt="<?= htmlspecialchars($row['nama_tipe']) ?> Galeri">
                        <?php endif; ?>
                        
                        <?php if($photo_count == 0): ?>
                        <img src="<?= $foto ?>" style="flex: 0 0 100%; width: 100%; height: 100%; object-fit: cover; scroll-snap-align: start;" alt="<?= htmlspecialchars($row['nama_tipe']) ?>">
                        <?php endif; ?>
                    </div>
                    
                    <?php if ($photo_count > 1): ?>
                    <button onclick="document.getElementById('image-slider').scrollBy({left: -document.getElementById('image-slider').offsetWidth, behavior: 'smooth'})" style="position: absolute; top: 50%; left: 15px; transform: translateY(-50%); background: rgba(0,0,0,0.5); color: white; border: none; width: 40px; height: 40px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; z-index: 10; transition: background 0.3s;" onmouseover="this.style.background='var(--primary-pink)'" onmouseout="this.style.background='rgba(0,0,0,0.5)'"><i class="fa-solid fa-chevron-left"></i></button>
                    <button onclick="document.getElementById('image-slider').scrollBy({left: document.getElementById('image-slider').offsetWidth, behavior: 'smooth'})" style="position: absolute; top: 50%; right: 15px; transform: translateY(-50%); background: rgba(0,0,0,0.5); color: white; border: none; width: 40px; height: 40px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; z-index: 10; transition: background 0.3s;" onmouseover="this.style.background='var(--primary-pink)'" onmouseout="this.style.background='rgba(0,0,0,0.5)'"><i class="fa-solid fa-chevron-right"></i></button>
                    
                    <div style="position: absolute; bottom: 15px; left: 50%; transform: translateX(-50%); display: flex; gap: 8px; background: rgba(0,0,0,0.6); padding: 6px 15px; border-radius: 20px;">
                        <span style="color: white; font-size: 12px; font-weight: 500;"><i class="fa-solid fa-arrows-left-right" style="margin-right: 5px;"></i> Geser foto</span>
                    </div>
                    <?php endif; ?>
                </div>
                
                <style>
                #image-slider::-webkit-scrollbar { display: none; }
                </style>
                
                <div style="padding: 30px;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px;">
                        <div>
                            <h2 style="font-size: 24px; font-weight: 700; color: var(--text); margin-bottom: 5px;"><?= htmlspecialchars($row['nama_tipe']) ?></h2>
                            <?= badgeStatus($row['status']) ?>
                        </div>
                    </div>

                    <h5 style="font-weight: 700; margin-bottom: 15px; font-size: 16px;">Deskripsi</h5>
                    <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 30px;">
                        <?= nl2br(htmlspecialchars($row['deskripsi'])) ?>
                    </p>

                    <h5 style="font-weight: 700; margin-bottom: 15px; font-size: 16px;">Fasilitas Lengkap</h5>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div style="display: flex; align-items: center; gap: 10px; color: var(--text-muted);">
                            <i class="fa-solid fa-vector-square text-pink" style="width: 20px;"></i> Luas: <?= htmlspecialchars(str_replace(['┬▓', '²'], '2', $row['luas'])) ?>
                        </div>
                        <div style="display: flex; align-items: center; gap: 10px; color: var(--text-muted);">
                            <i class="fa-solid fa-shower text-pink" style="width: 20px;"></i> Kamar Mandi: <?= $row['kamar_mandi'] > 0 ? 'Ada (Dalam)' : 'Tidak Ada' ?>
                        </div>
                        <div style="display: flex; align-items: center; gap: 10px; color: var(--text-muted);">
                            <i class="fa-solid fa-droplet text-pink" style="width: 20px;"></i> Air: <?= htmlspecialchars($row['air']) ?>
                        </div>
                        <div style="display: flex; align-items: center; gap: 10px; color: var(--text-muted);">
                            <i class="fa-solid fa-bolt text-pink" style="width: 20px;"></i> Listrik: <?= htmlspecialchars($row['listrik']) ?>
                        </div>
                        <div style="display: flex; align-items: center; gap: 10px; color: var(--text-muted);">
                            <i class="fa-solid fa-motorcycle text-pink" style="width: 20px;"></i> Parkir: <?= $row['parkir'] > 0 ? 'Tersedia' : 'Tidak Ada' ?>
                        </div>
                        <div style="display: flex; align-items: center; gap: 10px; color: var(--text-muted);">
                            <i class="fa-solid fa-fire-burner text-pink" style="width: 20px;"></i> Dapur: <?= $row['dapur'] > 0 ? 'Ada' : 'Tidak Ada' ?>
                        </div>
                        <div style="display: flex; align-items: center; gap: 10px; color: var(--text-muted);">
                            <i class="fa-solid fa-couch text-pink" style="width: 20px;"></i> Ruang Tamu: <?= $row['ruang_tamu'] > 0 ? 'Ada' : 'Tidak Ada' ?>
                        </div>
                        <div style="display: flex; align-items: center; gap: 10px; color: var(--text-muted);">
                            <i class="fa-solid fa-shirt text-pink" style="width: 20px;"></i> Ruang Jemur: <?= $row['ruang_jemur'] > 0 ? 'Ada' : 'Tidak Ada' ?>
                        </div>
                        <div style="display: flex; align-items: center; gap: 10px; color: var(--text-muted);">
                            <i class="fa-solid fa-door-open text-pink" style="width: 20px;"></i> Akses: <?= htmlspecialchars($row['akses']) ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kanan: Harga & Aksi -->
            <div>
                <div class="card-custom" style="padding: 25px; position: sticky; top: 100px;">
                    <div style="text-align: center; margin-bottom: 25px; padding-bottom: 20px; border-bottom: 1px solid var(--border);">
                        <p style="color: var(--text-muted); font-size: 13px; margin-bottom: 5px;">Harga Sewa</p>
                        <h3 style="font-size: 28px; font-weight: 700; color: var(--primary-pink);">Rp <?= number_format($row['harga_sewa'], 0, ',', '.') ?></h3>
                        <p style="color: var(--text-muted); font-size: 13px;">per bulan</p>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 15px;">
                        <?php if ($row['status'] === 'Tersedia'): ?>
                            <?php if (!isLoggedIn()): ?>
                                <a href="auth/login.php" class="btn-pink-full" style="text-align: center; text-decoration: none;"><i class="fa-solid fa-right-to-bracket"></i> Login untuk Memesan</a>
                            <?php elseif (isUser()): ?>
                                <a href="user/pemesanan_form.php?id=<?= $row['id'] ?>" class="btn-pink-full" style="text-align: center; text-decoration: none;"><i class="fa-solid fa-clipboard-check"></i> Form Pemesanan</a>
                            <?php else: ?>
                                <button class="btn-pink-full" disabled style="background:#ccc; cursor:not-allowed;"><i class="fa-solid fa-ban"></i> Admin Tidak Bisa Memesan</button>
                            <?php endif; ?>
                        <?php else: ?>
                            <button class="btn-pink-full" disabled style="background:#e53e3e; cursor:not-allowed;"><i class="fa-solid fa-ban"></i> Tidak Tersedia</button>
                        <?php endif; ?>

                        <a href="https://wa.me/6288808979807?text=Halo%20Admin,%20saya%20tertarik%20dengan%20<?= urlencode($row['nama_tipe']) ?>.%20Apakah%20bisa%20survey%20lokasi?" target="_blank" class="btn-outline-pink" style="text-align: center; text-decoration: none; justify-content: center;"><i class="fa-brands fa-whatsapp"></i> Hubungi Admin</a>
                    </div>
                    
                    <div style="margin-top: 20px; background: #fff8e1; border: 1px solid #ffe082; padding: 12px; border-radius: 8px; font-size: 12px; color: #b07d00;">
                        <i class="fa-solid fa-circle-info"></i> <strong>Catatan:</strong> Kontrakan ini bersifat <em>unfurnished</em> (tanpa perabotan seperti kasur, lemari, dll).
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

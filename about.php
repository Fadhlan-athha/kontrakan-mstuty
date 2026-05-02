<?php
require_once 'config/koneksi.php';
$base_url = "";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div style="background: var(--pink-light); padding: 40px 0;">
    <div style="max-width: 1140px; margin: 0 auto; padding: 0 20px; text-align: center;">
        <h1 style="font-size: 32px; font-weight: 700; color: var(--text);">Tentang Kontrakan Ms. Tuty</h1>
        <p style="color: var(--text-muted); margin-top: 10px;">Informasi profil dan lingkungan sekitar kami</p>
    </div>
</div>

<section class="section" style="background: #fff; min-height: 500px;">
    <div style="max-width: 1140px; margin: 0 auto; padding: 0 20px;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 50px; align-items: center;">
            <div class="hero-img">
                <img src="https://images.unsplash.com/photo-1564013799919-ab600027ffc6?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Tentang Kami">
            </div>
            <div>
                <h2 class="section-title">Profil Kontrakan</h2>
                <div class="divider-pink"></div>
                
                <p style="line-height: 1.8; color: var(--text-muted); margin-bottom: 20px;">
                    <strong>Kontrakan Ms. Tuty</strong> merupakan pilihan hunian sewa yang dirancang khusus untuk memberikan kenyamanan maksimal dengan harga yang bersahabat. Berdiri sejak tahun 2018, kami terus berkomitmen untuk menyediakan kamar sewaan yang bersih, rapi, dan terawat.
                </p>
                
                <p style="line-height: 1.8; color: var(--text-muted); margin-bottom: 20px;">
                    Kami menyediakan hunian <em>unfurnished</em> (tanpa perabotan) untuk memberi kebebasan bagi para penyewa dalam menata ruang sesuai selera pribadi. Mulai dari Tipe Merkurius yang efisien, hingga Tipe Jupiter yang sangat luas untuk keluarga.
                </p>
                
                <h5 style="font-weight: 700; margin-bottom: 12px;">Keunggulan Lingkungan</h5>
                <ul style="line-height: 1.8; color: var(--text-muted); margin-bottom: 25px; padding-left: 20px;">
                    <li>Bebas banjir dan aman dari kebisingan jalan raya utama.</li>
                    <li>Sistem sirkulasi udara dan cahaya matahari yang baik di setiap kamar.</li>
                    <li>Akses gerbang utama 24 jam khusus untuk penghuni.</li>
                    <li>Air bersih yang lancar dan jernih, tersedia opsi PDAM atau Air Flat.</li>
                    <li>Dekat dengan minimarket, warung makan, dan apotek (jarak berjalan kaki).</li>
                </ul>

                <h5 style="font-weight: 700; margin-bottom: 12px;">Kontak Pemilik</h5>
                <p style="line-height: 1.8; color: var(--text-muted);">
                    <strong>Ms. Tuty</strong><br>
                    <i class="fa-brands fa-whatsapp text-pink" style="width: 20px;"></i> 0888-0897-9807<br>
                    <i class="fa-solid fa-envelope text-pink" style="width: 20px;"></i> admin@kontrakan.com
                </p>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

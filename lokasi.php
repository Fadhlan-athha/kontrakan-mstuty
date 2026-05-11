<?php
require_once 'config/koneksi.php';
$base_url = "";
include 'includes/header.php';
include 'includes/navbar.php';

// Data Lokasi Cabang Kontrakan
$lokasi_cabang = [
    [
        'nama_cabang' => 'Kontrakan Ms. Tuty (Kayu Tinggi)',
        'alamat' => 'Jl. Kayu Tinggi, Cakung<br>Jakarta Timur, DKI Jakarta',
        'patokan' => ['Tanya warga sekitar "Kontrakan Ms. Tuty"', 'Masuk gang di sebelah minimarket (contoh)'],
        'map_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31733.24225381831!2d106.93774845!3d-6.17511215!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e698b671a5c6f67%3A0xc3f04ccaa42b78a9!2sJl.%20Kayu%20Tinggi%2C%20Kec.%20Cakung%2C%20Kota%20Jakarta%20Timur!5e0!3m2!1sid!2sid!4v1714652250000!5m2!1sid!2sid',
        'map_link' => 'https://www.google.com/maps/place/Jl.+Kayu+Tinggi,+Cakung,+Jakarta+Timur'
    ],
    [
        'nama_cabang' => 'Cabang Kedua (Jakarta)',
        'alamat' => 'Jl. Kebahagiaan No. 88, RT 05 / RW 03<br>Kelurahan Damai, Kecamatan Sejahtera<br>Jakarta Selatan, DKI Jakarta 12345',
        'patokan' => ['Dekat halte busway', 'Bangunan cat putih minimalis', 'Di belakang gedung perkantoran ABC'],
        'map_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d23448.257598433804!2d106.94529841217177!3d-6.18722092816992!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e698b4e65884b27%3A0xf01c8aa5d9f414f!2sSalon%20ikan%20cupang!5e0!3m2!1sid!2sid!4v1777684481195!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade',
        'map_link' => 'https://maps.app.goo.gl/GtB1PUtXa62qnamR9'
    ]
];
?>

<div style="background: var(--light-pink); padding: 40px 0;">
    <div style="max-width: 1140px; margin: 0 auto; padding: 0 20px; text-align: center;">
        <h1 style="font-size: 32px; font-weight: 700; color: var(--text);">Lokasi Kami</h1>
        <p style="color: var(--text-muted); margin-top: 10px;">Temukan berbagai cabang Kontrakan Ms. Tuty dengan mudah melalui peta di bawah ini</p>
    </div>
</div>

<section class="section" style="background: #fff; min-height: 500px;">
    <div style="max-width: 1140px; margin: 0 auto; padding: 0 20px;">
        
        <?php foreach($lokasi_cabang as $index => $lokasi): ?>
        <div style="margin-bottom: 60px;">
            <div style="margin-bottom: 20px; border-bottom: 2px solid var(--border); padding-bottom: 10px;">
                <h3 style="font-size: 22px; font-weight: 700; color: var(--primary-pink);"><i class="fa-solid fa-map-location-dot" style="margin-right: 10px;"></i> <?= htmlspecialchars($lokasi['nama_cabang']) ?></h3>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 350px; gap: 40px;">
                <!-- Kiri: Peta -->
                <div class="card-custom" style="padding: 10px; border-radius: 16px;">
                    <iframe src="<?= $lokasi['map_embed'] ?>" width="100%" height="400" style="border:0; border-radius: 12px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>

                <!-- Kanan: Info Alamat -->
                <div>
                    <div class="card-custom" style="padding: 30px; height: 100%;">
                        <h4 style="font-size: 18px; font-weight: 700; margin-bottom: 15px;">Alamat Lengkap</h4>
                        <p style="color: var(--text-muted); line-height: 1.6; margin-bottom: 25px;">
                            <?= $lokasi['alamat'] ?>
                        </p>

                        <h4 style="font-size: 16px; font-weight: 700; margin-bottom: 10px;">Patokan Lokasi</h4>
                        <ul style="color: var(--text-muted); line-height: 1.6; margin-bottom: 30px; padding-left: 20px;">
                            <?php foreach($lokasi['patokan'] as $patokan): ?>
                                <li><?= htmlspecialchars($patokan) ?></li>
                            <?php endforeach; ?>
                        </ul>

                        <a href="<?= $lokasi['map_link'] ?>" target="_blank" class="btn-pink-full" style="text-align: center; text-decoration: none; margin-top: auto;"><i class="fa-solid fa-map-location-dot"></i> Buka di Google Maps</a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>

    </div>
</section>

<?php include 'includes/footer.php'; ?>

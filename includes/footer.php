<!-- Footer -->
<footer class="footer-custom">
    <div style="max-width: 1140px; margin: 0 auto; padding: 0 20px; display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 40px;">
        <div>
            <div class="footer-brand">
                <div class="brand-icon"><i class="fa-solid fa-house-chimney"></i></div>
                Kontrakan Ms. Tuty
            </div>
            <p>Pilihan hunian kontrakan modern, strategis, dan nyaman untuk keluarga atau pekerja. Kami menyediakan berbagai tipe pilihan yang sesuai dengan kebutuhan Anda.</p>
        </div>
        <div>
            <h6>Menu Cepat</h6>
            <ul>
                <li><a href="<?= isset($base_url) ? $base_url : '' ?>index.php">Home</a></li>
                <li><a href="<?= isset($base_url) ? $base_url : '' ?>about.php">About</a></li>
                <li><a href="<?= isset($base_url) ? $base_url : '' ?>tipe_kontrakan.php">Tipe Kontrakan</a></li>
                <li><a href="<?= isset($base_url) ? $base_url : '' ?>lokasi.php">Lokasi</a></li>
                <li><a href="<?= isset($base_url) ? $base_url : '' ?>review.php">Review</a></li>
            </ul>
        </div>
        <div>
            <h6>Kontak Kami</h6>
            <ul>
                <li><i class="fa-solid fa-location-dot" style="color:var(--primary-pink); width:20px;"></i> Jl. Kayu Tinggi, Cakung, Jakarta Timur</li>
                <li><i class="fa-brands fa-whatsapp" style="color:var(--primary-pink); width:20px;"></i> 0888-0897-9807</li>
                <li><i class="fa-solid fa-envelope" style="color:var(--primary-pink); width:20px;"></i> admin@kontrakan.com</li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> Kontrakan Ms. Tuty. Hak Cipta Dilindungi.</p>
    </div>
</footer>

<!-- JS Scripts -->
<script src="<?= isset($base_url) ? $base_url : '' ?>assets/js/script.js"></script>
</body>
</html>

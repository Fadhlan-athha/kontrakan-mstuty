<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$is_logged_in = isset($_SESSION['user_id']) && $_SESSION['user_id'] !== '';
$role = isset($_SESSION['role']) ? $_SESSION['role'] : '';
?>
<!-- Navbar -->
<nav class="navbar-custom">
    <div style="max-width: 1140px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; padding: 0 20px;">
        <a href="<?= isset($base_url) ? $base_url : '' ?>index.php" class="navbar-brand">
            <div class="brand-icon"><i class="fa-solid fa-house-chimney"></i></div>
            Kontrakan Ms. Tuty
        </a>
        <div style="display: flex; align-items: center; gap: 15px;">
            <a href="<?= isset($base_url) ? $base_url : '' ?>index.php" class="nav-link">Home</a>
            <a href="<?= isset($base_url) ? $base_url : '' ?>about.php" class="nav-link">About</a>
            <a href="<?= isset($base_url) ? $base_url : '' ?>tipe_kontrakan.php" class="nav-link">Tipe Kontrakan</a>
            <a href="<?= isset($base_url) ? $base_url : '' ?>lokasi.php" class="nav-link">Lokasi</a>
            <a href="<?= isset($base_url) ? $base_url : '' ?>review.php" class="nav-link">Review</a>

            <?php if ($is_logged_in && $role === 'user'): ?>
                <a href="<?= isset($base_url) ? $base_url : '' ?>user/riwayat_pemesanan.php" class="nav-link">Riwayat Pemesanan</a>
                <a href="<?= isset($base_url) ? $base_url : '' ?>user/tagihan_saya.php" class="nav-link">Tagihan Saya</a>
                
                <div style="position: relative; display: inline-block;" id="profile-dropdown">
                    <button class="nav-link" style="background:none; border:none; cursor:pointer; font-family:inherit; outline:none; display:flex; align-items:center; gap:5px;" onclick="document.getElementById('dropdown-menu').classList.toggle('show')">
                        <i class="fa-solid fa-user-circle"></i> Profil
                    </button>
                    <div id="dropdown-menu" style="display:none; position:absolute; right:0; top:100%; background:#fff; border:1px solid #e2e8f0; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.1); min-width:150px; z-index:1000; overflow:hidden;">
                        <a href="<?= isset($base_url) ? $base_url : '' ?>user/profil.php" style="display:block; padding:10px 15px; color:#2d3748; font-size:13.5px; border-bottom:1px solid #f0f4f8;"><i class="fa-solid fa-id-badge" style="width:20px;"></i> Profil Saya</a>
                        <a href="<?= isset($base_url) ? $base_url : '' ?>user/ubah_password.php" style="display:block; padding:10px 15px; color:#2d3748; font-size:13.5px; border-bottom:1px solid #f0f4f8;"><i class="fa-solid fa-key" style="width:20px;"></i> Ubah Password</a>
                        <a href="<?= isset($base_url) ? $base_url : '' ?>auth/logout.php" style="display:block; padding:10px 15px; color:#e53e3e; font-size:13.5px;"><i class="fa-solid fa-sign-out-alt" style="width:20px;"></i> Logout</a>
                    </div>
                </div>

                <script>
                    window.onclick = function(event) {
                        if (!event.target.closest('#profile-dropdown')) {
                            var dropdowns = document.getElementsByClassName("show");
                            for (var i = 0; i < dropdowns.length; i++) {
                                dropdowns[i].classList.remove('show');
                                dropdowns[i].style.display = 'none';
                            }
                        }
                    }
                    document.querySelector('#profile-dropdown button').addEventListener('click', function(e) {
                        e.stopPropagation();
                        var menu = document.getElementById('dropdown-menu');
                        menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
                    });
                </script>
            <?php elseif ($is_logged_in && $role === 'admin'): ?>
                <a href="<?= isset($base_url) ? $base_url : '' ?>admin/dashboard.php" class="btn-pink">Dashboard Admin</a>
            <?php else: ?>
                <a href="<?= isset($base_url) ? $base_url : '' ?>auth/login.php" class="btn-pink"><i class="fa-solid fa-right-to-bracket"></i> Login / Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

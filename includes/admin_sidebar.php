<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Pastikan hanya admin yang bisa melihat sidebar admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    return;
}
?>
<div class="admin-sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon"><i class="fa-solid fa-house-chimney"></i></div>
        <span>Admin<br>Ms. Tuty</span>
    </div>
    
    <div class="sidebar-menu">
        <div class="menu-label">Menu Utama</div>
        <a href="<?= isset($base_url) ? $base_url : '../' ?>admin/dashboard.php"><i class="fa-solid fa-chart-pie"></i> Dashboard</a>
        <a href="<?= isset($base_url) ? $base_url : '../' ?>admin/users.php"><i class="fa-solid fa-users"></i> Data User</a>
        <a href="<?= isset($base_url) ? $base_url : '../' ?>admin/tipe_kontrakan.php"><i class="fa-solid fa-bed"></i> Data Tipe Kontrakan</a>
        
        <div class="menu-label" style="margin-top:10px;">Transaksi</div>
        <a href="<?= isset($base_url) ? $base_url : '../' ?>admin/pemesanan.php"><i class="fa-solid fa-clipboard-list"></i> Data Pemesanan</a>
        <a href="<?= isset($base_url) ? $base_url : '../' ?>admin/tagihan.php"><i class="fa-solid fa-file-invoice-dollar"></i> Tagihan & Pembayaran</a>
        <a href="<?= isset($base_url) ? $base_url : '../' ?>admin/monitoring_keterlambatan.php"><i class="fa-solid fa-clock-rotate-left" style="color: #e74c3c;"></i> Monitoring Keterlambatan</a>
        
        <div class="menu-label" style="margin-top:10px;">Laporan & Feedback</div>
        <a href="<?= isset($base_url) ? $base_url : '../' ?>admin/laporan_pembayaran.php"><i class="fa-solid fa-print"></i> Laporan Pembayaran</a>
        <a href="<?= isset($base_url) ? $base_url : '../' ?>admin/review.php"><i class="fa-solid fa-star"></i> Review</a>
        
        <div class="menu-label" style="margin-top:10px;">Akun</div>
        <a href="<?= isset($base_url) ? $base_url : '../' ?>auth/logout.php" style="color:#e53e3e;"><i class="fa-solid fa-sign-out-alt"></i> Logout</a>
    </div>
</div>

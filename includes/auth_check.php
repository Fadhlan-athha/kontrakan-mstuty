<?php
// =========================================
// includes/auth_check.php
// Helper session dan proteksi role
// =========================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// -----------------------------------------------
// Cek apakah user sudah login
// -----------------------------------------------
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// -----------------------------------------------
// Cek role
// -----------------------------------------------
function isAdmin() {
    return isLoggedIn() && $_SESSION['role'] === 'admin';
}

function isUser() {
    return isLoggedIn() && $_SESSION['role'] === 'user';
}

// -----------------------------------------------
// Paksa hanya admin yang bisa akses
// -----------------------------------------------
function requireAdmin() {
    if (!isAdmin()) {
        header("Location: ../auth/login.php");
        exit;
    }
}

// -----------------------------------------------
// Paksa hanya user yang bisa akses
// -----------------------------------------------
function requireUser() {
    if (!isLoggedIn()) {
        header("Location: ../auth/login.php");
        exit;
    }
    if (isAdmin()) {
        header("Location: ../admin/dashboard.php");
        exit;
    }
}

// -----------------------------------------------
// Paksa login (admin atau user)
// -----------------------------------------------
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: ../auth/login.php");
        exit;
    }
}

// -----------------------------------------------
// Redirect jika sudah login
// -----------------------------------------------
function redirectIfLoggedIn() {
    if (isAdmin()) {
        header("Location: ../admin/dashboard.php");
        exit;
    } elseif (isUser()) {
        header("Location: ../index.php");
        exit;
    }
}

// -----------------------------------------------
// Format rupiah
// -----------------------------------------------
function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// -----------------------------------------------
// Format tanggal Indonesia
// -----------------------------------------------
function formatTanggal($tanggal) {
    if (empty($tanggal)) return '-';
    $bulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
        4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September',
        10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    $d = date('d', strtotime($tanggal));
    $m = $bulan[(int)date('m', strtotime($tanggal))];
    $y = date('Y', strtotime($tanggal));
    return "$d $m $y";
}

// -----------------------------------------------
// Format bulan tagihan (YYYY-MM -> Nama Bulan Tahun)
// -----------------------------------------------
function formatBulanTagihan($bulan) {
    if (empty($bulan)) return '-';
    $bulanArr = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
        4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September',
        10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    $parts = explode('-', $bulan);
    $m = isset($parts[1]) ? (int)$parts[1] : 0;
    $y = isset($parts[0]) ? $parts[0] : '';
    return ($bulanArr[$m] ?? $bulan) . ' ' . $y;
}

// -----------------------------------------------
// Hitung hari terlambat
// -----------------------------------------------
function hitungHariTerlambat($tanggal_jatuh_tempo) {
    $today = new DateTime();
    $jatuh = new DateTime($tanggal_jatuh_tempo);
    if ($today > $jatuh) {
        return $today->diff($jatuh)->days;
    }
    return 0;
}

// -----------------------------------------------
// Bersihkan input
// -----------------------------------------------
function bersihkan($conn, $input) {
    return mysqli_real_escape_string($conn, trim($input));
}

// -----------------------------------------------
// Buat kode unik
// -----------------------------------------------
function buatKodePemesanan() {
    return 'PMB-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));
}

function buatKodeTagihan() {
    return 'TGH-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));
}

// -----------------------------------------------
// Badge status dengan warna
// -----------------------------------------------
function badgeStatus($status) {
    $map = [
        'Menunggu Konfirmasi' => 'badge-warning',
        'Diterima'            => 'badge-success',
        'Ditolak'             => 'badge-danger',
        'Belum Dibayar'       => 'badge-secondary',
        'Menunggu Verifikasi' => 'badge-warning',
        'Lunas'               => 'badge-success',
        'Terlambat'           => 'badge-danger',
        'Dibatalkan'          => 'badge-danger',
    ];
    $class = $map[$status] ?? 'badge-secondary';
    return '<span class="badge ' . $class . '">' . htmlspecialchars($status) . '</span>';
}

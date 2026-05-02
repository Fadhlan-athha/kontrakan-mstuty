<?php
// =========================================
// config/koneksi.php
// Konfigurasi koneksi database
// =========================================

$host = "localhost";
$user = "root";
$pass = "";
$db   = "sewa_kontrakan";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

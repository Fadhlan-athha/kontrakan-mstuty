-- =========================================
-- DATABASE: sewa_kontrakan
-- SISTEM INFORMASI BISNIS SEWA KONTRAKAN MS. TUTY
-- =========================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+07:00";

-- Buat dan gunakan database
CREATE DATABASE IF NOT EXISTS `sewa_kontrakan` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `sewa_kontrakan`;

-- =========================================
-- TABEL: users
-- =========================================
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `no_hp` VARCHAR(20) NOT NULL,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `alamat` TEXT DEFAULT NULL,
  `role` ENUM('admin','user') NOT NULL DEFAULT 'user',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =========================================
-- TABEL: tipe_kontrakan
-- =========================================
CREATE TABLE IF NOT EXISTS `tipe_kontrakan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_tipe` VARCHAR(100) NOT NULL,
  `harga_sewa` DECIMAL(15,2) NOT NULL,
  `luas` VARCHAR(30) NOT NULL,
  `kamar_mandi` TINYINT(1) NOT NULL DEFAULT 1,
  `air` ENUM('PDAM Pascabayar','Air Flat') NOT NULL DEFAULT 'PDAM Pascabayar',
  `listrik` ENUM('Token','Pascabayar') NOT NULL DEFAULT 'Token',
  `parkir` TINYINT(1) NOT NULL DEFAULT 1,
  `dapur` TINYINT(1) NOT NULL DEFAULT 1,
  `ruang_tamu` TINYINT(1) NOT NULL DEFAULT 1,
  `ruang_jemur` TINYINT(1) NOT NULL DEFAULT 1,
  `akses` VARCHAR(100) DEFAULT '24 Jam',
  `deskripsi` TEXT DEFAULT NULL,
  `foto_utama` VARCHAR(255) DEFAULT NULL,
  `foto_2` VARCHAR(255) DEFAULT NULL,
  `foto_3` VARCHAR(255) DEFAULT NULL,
  `status` ENUM('Tersedia','Tidak Tersedia') NOT NULL DEFAULT 'Tersedia',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =========================================
-- TABEL: pemesanan
-- =========================================
CREATE TABLE IF NOT EXISTS `pemesanan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `kode_pemesanan` VARCHAR(30) NOT NULL UNIQUE,
  `user_id` INT NOT NULL,
  `tipe_id` INT NOT NULL,
  `harga_sewa` DECIMAL(15,2) NOT NULL,
  `tanggal_pesan` DATE NOT NULL,
  `tanggal_mulai` DATE NOT NULL,
  `durasi_sewa` TINYINT NOT NULL DEFAULT 1 COMMENT 'Dalam bulan',
  `total_estimasi` DECIMAL(15,2) NOT NULL,
  `catatan` TEXT DEFAULT NULL,
  `status` ENUM('Menunggu Konfirmasi','Diterima','Ditolak') NOT NULL DEFAULT 'Menunggu Konfirmasi',
  `keterangan_admin` TEXT DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`tipe_id`) REFERENCES `tipe_kontrakan`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =========================================
-- TABEL: tagihan
-- =========================================
CREATE TABLE IF NOT EXISTS `tagihan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `kode_tagihan` VARCHAR(30) NOT NULL UNIQUE,
  `pemesanan_id` INT NOT NULL,
  `bulan_tagihan` VARCHAR(20) NOT NULL COMMENT 'Format: YYYY-MM',
  `biaya_sewa` DECIMAL(15,2) NOT NULL DEFAULT 0,
  `biaya_air` DECIMAL(15,2) NOT NULL DEFAULT 0,
  `biaya_listrik` DECIMAL(15,2) NOT NULL DEFAULT 0,
  `biaya_lain` DECIMAL(15,2) NOT NULL DEFAULT 0,
  `total_tagihan` DECIMAL(15,2) NOT NULL DEFAULT 0,
  `tanggal_jatuh_tempo` DATE NOT NULL,
  `status` ENUM('Belum Dibayar','Menunggu Verifikasi','Lunas','Terlambat') NOT NULL DEFAULT 'Belum Dibayar',
  `keterangan` TEXT DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`pemesanan_id`) REFERENCES `pemesanan`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =========================================
-- TABEL: pembayaran
-- =========================================
CREATE TABLE IF NOT EXISTS `pembayaran` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `tagihan_id` INT NOT NULL,
  `tanggal_bayar` DATE NOT NULL,
  `jumlah_bayar` DECIMAL(15,2) NOT NULL,
  `bukti_pembayaran` VARCHAR(255) DEFAULT NULL,
  `metode_bayar` VARCHAR(50) DEFAULT 'Transfer Bank',
  `status` ENUM('Menunggu Verifikasi','Lunas','Ditolak') NOT NULL DEFAULT 'Menunggu Verifikasi',
  `catatan_admin` TEXT DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`tagihan_id`) REFERENCES `tagihan`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =========================================
-- TABEL: review
-- =========================================
CREATE TABLE IF NOT EXISTS `review` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `tipe_id` INT NOT NULL,
  `rating` TINYINT NOT NULL DEFAULT 5 COMMENT '1-5',
  `komentar` TEXT NOT NULL,
  `balasan_admin` TEXT DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`tipe_id`) REFERENCES `tipe_kontrakan`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =========================================
-- DATA AWAL: Admin
-- password: admin123
-- =========================================
INSERT INTO `users` (`nama`, `email`, `no_hp`, `username`, `password`, `alamat`, `role`) VALUES
('Admin Ms. Tuty', 'admin@kontrakan.com', '628123456789', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, 'admin');

-- password: user123
INSERT INTO `users` (`nama`, `email`, `no_hp`, `username`, `password`, `alamat`, `role`) VALUES
('Budi Santoso', 'budi@kontrakan.com', '628111222333', 'budi', '$2y$10$TKh8H1.PsX6bL8z5SJf9L.vxZ9.B.FkDgB2M0Z.CQ8iVJrT3Jf5Hy', 'Jl. Melati No. 5, Bandung', 'user'),
('Siti Rahayu', 'siti@kontrakan.com', '628444555666', 'siti', '$2y$10$TKh8H1.PsX6bL8z5SJf9L.vxZ9.B.FkDgB2M0Z.CQ8iVJrT3Jf5Hy', 'Jl. Mawar No. 12, Bandung', 'user');

-- =========================================
-- DATA AWAL: Tipe Kontrakan
-- =========================================
INSERT INTO `tipe_kontrakan` (`nama_tipe`, `harga_sewa`, `luas`, `kamar_mandi`, `air`, `listrik`, `parkir`, `dapur`, `ruang_tamu`, `ruang_jemur`, `akses`, `deskripsi`, `status`) VALUES
('Tipe Merkurius', 750000.00, '4x5 m²', 1, 'PDAM Pascabayar', 'Token', 1, 1, 0, 1, '24 Jam', 'Tipe hemat dan efisien, cocok untuk penyewa yang ingin hunian sederhana dengan harga terjangkau. Dilengkapi kamar mandi, dapur kecil, dan area jemuran.', 'Tersedia'),
('Tipe Venus', 950000.00, '4x6 m²', 1, 'PDAM Pascabayar', 'Token', 1, 1, 1, 1, '24 Jam', 'Tipe standar yang nyaman dengan ruang tamu, cocok untuk pasangan atau pekerja yang membutuhkan kenyamanan lebih. Area lebih luas dari Merkurius.', 'Tersedia'),
('Tipe Mars', 1200000.00, '5x6 m²', 1, 'Air Flat', 'Pascabayar', 1, 1, 1, 1, '24 Jam', 'Tipe luas dengan konsep hunian modern, biaya air flat sehingga lebih hemat. Ideal untuk keluarga kecil atau pasangan yang aktif.', 'Tersedia'),
('Tipe Jupiter', 1500000.00, '5x8 m²', 1, 'Air Flat', 'Pascabayar', 1, 1, 1, 1, '24 Jam', 'Tipe terbesar dan terlengkap, memberikan ruang yang sangat lapang. Cocok untuk keluarga yang membutuhkan kenyamanan maksimal dengan harga premium.', 'Tersedia'),
('Tipe Saturnus', 850000.00, '4x5 m²', 1, 'PDAM Pascabayar', 'Token', 1, 1, 0, 1, '24 Jam', 'Kamar minimalis namun strategis, sirkulasi udara sangat baik karena berada di lantai dua.', 'Tersedia'),
('Tipe Uranus', 1050000.00, '4x6 m²', 1, 'PDAM Pascabayar', 'Token', 1, 1, 1, 1, '24 Jam', 'Kamar cukup luas dilengkapi dengan teras pribadi. Cocok untuk Anda yang suka bersantai di sore hari.', 'Tersedia'),
('Tipe Neptunus', 1100000.00, '5x5 m²', 1, 'Air Flat', 'Pascabayar', 1, 1, 1, 1, '24 Jam', 'Kamar dengan pencahayaan alami yang baik, dekat dengan akses tangga utama dan ruang jemur bersama.', 'Tersedia'),
('Tipe Pluto', 1300000.00, '5x7 m²', 1, 'Air Flat', 'Pascabayar', 1, 1, 1, 1, '24 Jam', 'Unit premium dengan area dapur yang lebih luas, sangat cocok untuk keluarga muda.', 'Tersedia'),
('Tipe Bumi', 1400000.00, '5x7 m²', 1, 'Air Flat', 'Token', 1, 1, 1, 1, '24 Jam', 'Hunian asri yang berada di lantai dasar, akses lebih mudah untuk keluar masuk kendaraan.', 'Tersedia'),
('Tipe Matahari', 1700000.00, '6x8 m²', 1, 'Air Flat', 'Pascabayar', 1, 1, 1, 1, '24 Jam', 'Unit paling mewah dengan ruang keluarga terpisah dan area parkir khusus mobil (bila ada). Sangat lapang.', 'Tersedia');

-- =========================================
-- DATA AWAL: Pemesanan
-- =========================================
INSERT INTO `pemesanan` (`kode_pemesanan`, `user_id`, `tipe_id`, `harga_sewa`, `tanggal_pesan`, `tanggal_mulai`, `durasi_sewa`, `total_estimasi`, `catatan`, `status`) VALUES
('PMB-20260401-001', 2, 2, 950000.00, '2026-04-01', '2026-04-01', 6, 5700000.00, 'Mohon kamar di lantai bawah', 'Diterima'),
('PMB-20260415-002', 3, 1, 750000.00, '2026-04-15', '2026-05-01', 3, 2250000.00, NULL, 'Diterima');

-- =========================================
-- DATA AWAL: Tagihan
-- =========================================
INSERT INTO `tagihan` (`kode_tagihan`, `pemesanan_id`, `bulan_tagihan`, `biaya_sewa`, `biaya_air`, `biaya_listrik`, `biaya_lain`, `total_tagihan`, `tanggal_jatuh_tempo`, `status`) VALUES
('TGH-20260401-001', 1, '2026-04', 950000.00, 50000.00, 75000.00, 0.00, 1075000.00, '2026-04-10', 'Terlambat'),
('TGH-20260501-002', 1, '2026-05', 950000.00, 50000.00, 80000.00, 0.00, 1080000.00, '2026-05-10', 'Belum Dibayar'),
('TGH-20260501-003', 2, '2026-05', 750000.00, 45000.00, 60000.00, 0.00, 855000.00, '2026-05-10', 'Belum Dibayar');

-- =========================================
-- DATA AWAL: Review
-- =========================================
INSERT INTO `review` (`user_id`, `tipe_id`, `rating`, `komentar`, `balasan_admin`) VALUES
(2, 2, 5, 'Kontrakan bersih dan strategis, pemilik ramah dan responsif. Sangat puas tinggal di sini!', 'Terima kasih atas ulasan positifnya, semoga betah ya!'),
(3, 1, 4, 'Tipe Merkurius cukup nyaman untuk sendiri, harga terjangkau. Lokasinya dekat pasar dan transportasi umum.', NULL);

COMMIT;

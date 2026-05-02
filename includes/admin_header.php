<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$title = isset($page_title) ? $page_title : 'Admin Panel';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> - Admin Kontrakan Ms. Tuty</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= isset($base_url) ? $base_url : '../' ?>assets/css/style.css">
</head>
<body style="background: #f4f6f9;">

<div class="admin-wrapper">
    <!-- Sidebar -->
    <?php include 'admin_sidebar.php'; ?>
    
    <!-- Main Content -->
    <div class="admin-main">
        <!-- Header -->
        <header class="admin-header">
            <h5><?= $title ?></h5>
            <div style="display:flex; align-items:center; gap:12px;">
                <span style="font-size:13px; color:var(--text-muted); font-weight:500;">
                    <i class="fa-regular fa-user" style="margin-right:4px;"></i> <?= isset($_SESSION['nama']) ? htmlspecialchars($_SESSION['nama']) : 'Admin' ?>
                </span>
                <a href="<?= isset($base_url) ? $base_url : '../' ?>index.php" target="_blank" class="btn-sm-outline" title="Lihat Web"><i class="fa-solid fa-globe"></i></a>
            </div>
        </header>

        <!-- Content Area -->
        <div class="admin-content">

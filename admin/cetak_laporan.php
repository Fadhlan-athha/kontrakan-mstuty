<?php
require_once '../config/koneksi.php';
require_once '../includes/auth_check.php';

requireAdmin();

$filter_bulan = isset($_GET['bulan']) ? bersihkan($conn, $_GET['bulan']) : '';
$filter_status = isset($_GET['status']) ? bersihkan($conn, $_GET['status']) : '';

$where_clauses = [];
if (!empty($filter_bulan)) {
    $where_clauses[] = "t.bulan_tagihan = '$filter_bulan'";
}
if (!empty($filter_status)) {
    $where_clauses[] = "t.status = '$filter_status'";
}

$where_sql = count($where_clauses) > 0 ? "WHERE " . implode(" AND ", $where_clauses) : "";

$query = "SELECT t.*, u.nama, tk.nama_tipe, 
                 (SELECT tanggal_bayar FROM pembayaran WHERE tagihan_id = t.id AND status='Lunas' LIMIT 1) as tgl_bayar 
          FROM tagihan t 
          JOIN pemesanan p ON t.pemesanan_id = p.id 
          JOIN users u ON p.user_id = u.id 
          JOIN tipe_kontrakan tk ON p.tipe_id = tk.id 
          $where_sql 
          ORDER BY t.created_at DESC";
$result = mysqli_query($conn, $query);

$title_filter = "Semua Waktu";
if (!empty($filter_bulan)) {
    $title_filter = "Bulan " . formatBulanTagihan($filter_bulan);
}
if (!empty($filter_status)) {
    $title_filter .= " - Status: " . htmlspecialchars($filter_status);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Pembayaran</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; font-size: 12px; color: #333; line-height: 1.5; padding: 20px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 15px; }
        .header h2 { margin: 0; font-size: 24px; color: #e91e8c; }
        .header p { margin: 5px 0 0 0; font-size: 14px; }
        .info { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px 10px; text-align: left; }
        th { background: #f4f6f9; font-weight: 600; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        @media print {
            body { padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">

<div class="no-print" style="margin-bottom:20px;">
    <button onclick="window.print()" style="padding:10px 20px; background:#e91e8c; color:#fff; border:none; border-radius:5px; cursor:pointer;">Cetak Ulang</button>
</div>

<div class="header">
    <h2>KONTRAKAN MS. TUTY</h2>
    <p>Laporan Data Pembayaran Sewa Kontrakan</p>
    <p style="font-size: 12px; color: #666; margin-top: 5px;">Filter: <?= $title_filter ?></p>
</div>

<div class="info">
    <strong>Tanggal Cetak:</strong> <?= formatTanggal(date('Y-m-d')) ?>
</div>

<table>
    <thead>
        <tr>
            <th class="text-center" style="width: 5%;">No</th>
            <th>Kode Tagihan</th>
            <th>Nama Penyewa</th>
            <th>Tipe / Bulan</th>
            <th class="text-right">Total Tagihan (Rp)</th>
            <th>Tgl Bayar</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        $total_pendapatan = 0;
        if(mysqli_num_rows($result) > 0):
            while($row = mysqli_fetch_assoc($result)):
                if($row['status'] == 'Lunas') {
                    $total_pendapatan += $row['total_tagihan'];
                }
        ?>
        <tr>
            <td class="text-center"><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['kode_tagihan']) ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= htmlspecialchars($row['nama_tipe']) ?> <br> <small><?= formatBulanTagihan($row['bulan_tagihan']) ?></small></td>
            <td class="text-right"><?= number_format($row['total_tagihan'],0,',','.') ?></td>
            <td><?= $row['tgl_bayar'] ? formatTanggal($row['tgl_bayar']) : '-' ?></td>
            <td><?= htmlspecialchars($row['status']) ?></td>
        </tr>
        <?php 
            endwhile;
        else:
        ?>
        <tr><td colspan="7" class="text-center">Tidak ada data laporan.</td></tr>
        <?php endif; ?>
    </tbody>
    <?php if($filter_status == 'Lunas' || empty($filter_status)): ?>
    <tfoot>
        <tr>
            <th colspan="4" class="text-right" style="font-size: 14px;">Total Pendapatan Lunas :</th>
            <th class="text-right" style="font-size: 14px; color: #e91e8c;">Rp <?= number_format($total_pendapatan,0,',','.') ?></th>
            <th colspan="2"></th>
        </tr>
    </tfoot>
    <?php endif; ?>
</table>

<div style="margin-top: 50px; text-align: right; width: 300px; float: right;">
    <p style="margin-bottom: 60px;">Admin Pengelola,</p>
    <p style="font-weight: 600; text-decoration: underline; margin: 0;">Kontrakan Ms. Tuty</p>
</div>

</body>
</html>

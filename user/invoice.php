<?php
require_once '../config/koneksi.php';
require_once '../includes/auth_check.php';

requireLogin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    echo "ID Tagihan tidak valid.";
    exit;
}

// Hanya tagihan yang sudah Lunas yang bisa dicetak invoice-nya
$query = "SELECT t.*, p.kode_pemesanan, u.nama, tk.nama_tipe, 
                 pb.tanggal_bayar, pb.status as status_bayar 
          FROM tagihan t 
          JOIN pemesanan p ON t.pemesanan_id = p.id 
          JOIN users u ON p.user_id = u.id 
          JOIN tipe_kontrakan tk ON p.tipe_id = tk.id 
          LEFT JOIN pembayaran pb ON pb.tagihan_id = t.id AND pb.status = 'Lunas'
          WHERE t.id = $id AND t.status = 'Lunas'";

$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    echo "Invoice tidak tersedia atau tagihan belum Lunas.";
    exit;
}

$invoice = mysqli_fetch_assoc($result);

// Format Nomor Invoice (INV-YYYYMMDD-ID)
$no_invoice = 'INV-' . date('Ymd', strtotime($invoice['tanggal_bayar'])) . '-' . str_pad($invoice['id'], 4, '0', STR_PAD_LEFT);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - <?= $no_invoice ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body { background: var(--bg); padding: 40px 20px; }
        @media print {
            body { background: #fff; padding: 0; }
            .no-print { display: none !important; }
            .invoice-card { box-shadow: none; border: none; padding: 0; }
        }
    </style>
</head>
<body>

<div class="invoice-card">
    <div class="no-print" style="text-align: right; margin-bottom: 20px;">
        <button onclick="window.print()" class="btn-pink"><i class="fa-solid fa-print"></i> Cetak Invoice</button>
        <?php if(isUser()): ?>
            <a href="tagihan_saya.php" class="btn-outline-pink"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
        <?php else: ?>
            <a href="../admin/tagihan.php" class="btn-outline-pink"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
        <?php endif; ?>
    </div>

    <div class="invoice-header">
        <div>
            <div style="font-size: 24px; font-weight: 700; color: var(--text); display: flex; align-items: center; gap: 10px;">
                <div style="background: var(--primary-pink); color: #fff; width: 40px; height: 40px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                    <i class="fa-solid fa-house-chimney"></i>
                </div>
                Kontrakan Ms. Tuty
            </div>
            <div style="color: var(--text-muted); font-size: 13px; margin-top: 10px; line-height: 1.6;">
                Jl. Kayu Tinggi, Cakung, Jakarta Timur<br>
                Telp: 0888-0897-9807<br>
                Email: admin@kontrakan.com
            </div>
        </div>
        <div style="text-align: right;">
            <h2 style="font-size: 28px; font-weight: 700; color: var(--primary-pink); margin-bottom: 5px; text-transform: uppercase; letter-spacing: 2px;">Invoice</h2>
            <div style="color: var(--text-muted); font-size: 13px;">No: <?= $no_invoice ?></div>
        </div>
    </div>

    <div style="display: flex; justify-content: space-between; margin-bottom: 30px;">
        <div>
            <h6 style="font-size: 12px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px;">Ditagihkan Kepada:</h6>
            <div style="font-weight: 700; font-size: 16px; margin-bottom: 4px;"><?= htmlspecialchars($invoice['nama']) ?></div>
            <div style="font-size: 13px; color: var(--text-muted);">
                Tipe: <?= htmlspecialchars($invoice['nama_tipe']) ?><br>
                Kode Booking: <?= htmlspecialchars($invoice['kode_pemesanan']) ?>
            </div>
        </div>
        <div style="text-align: right;">
            <table style="font-size: 13px; color: var(--text-muted); display: inline-block;">
                <tr>
                    <td style="padding: 3px 15px 3px 0; font-weight: 600;">Kode Tagihan</td>
                    <td style="padding: 3px 0;">: <?= htmlspecialchars($invoice['kode_tagihan']) ?></td>
                </tr>
                <tr>
                    <td style="padding: 3px 15px 3px 0; font-weight: 600;">Bulan Tagihan</td>
                    <td style="padding: 3px 0;">: <?= formatBulanTagihan($invoice['bulan_tagihan']) ?></td>
                </tr>
                <tr>
                    <td style="padding: 3px 15px 3px 0; font-weight: 600;">Jatuh Tempo</td>
                    <td style="padding: 3px 0;">: <?= formatTanggal($invoice['tanggal_jatuh_tempo']) ?></td>
                </tr>
                <tr>
                    <td style="padding: 3px 15px 3px 0; font-weight: 600;">Tanggal Bayar</td>
                    <td style="padding: 3px 0;">: <?= formatTanggal($invoice['tanggal_bayar']) ?></td>
                </tr>
                <tr>
                    <td style="padding: 3px 15px 3px 0; font-weight: 600;">Status</td>
                    <td style="padding: 3px 0;">: <strong style="color:#1a8a4a;">LUNAS</strong></td>
                </tr>
            </table>
        </div>
    </div>

    <table class="invoice-table">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 65%;">Deskripsi Biaya</th>
                <th style="width: 30%; text-align: right;">Jumlah (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>Biaya Sewa Kontrakan (<?= htmlspecialchars($invoice['nama_tipe']) ?>)</td>
                <td style="text-align: right;"><?= number_format($invoice['biaya_sewa'],0,',','.') ?></td>
            </tr>
            <tr>
                <td>2</td>
                <td>Biaya Air Bersih</td>
                <td style="text-align: right;"><?= number_format($invoice['biaya_air'],0,',','.') ?></td>
            </tr>
            <tr>
                <td>3</td>
                <td>Biaya Listrik</td>
                <td style="text-align: right;"><?= number_format($invoice['biaya_listrik'],0,',','.') ?></td>
            </tr>
            <?php if($invoice['biaya_lain'] > 0): ?>
            <tr>
                <td>4</td>
                <td>Biaya Lain-lain (Pemeliharaan/Denda)</td>
                <td style="text-align: right;"><?= number_format($invoice['biaya_lain'],0,',','.') ?></td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="invoice-total">
        <div style="display: inline-block; width: 300px;">
            <div style="display: flex; justify-content: space-between; border-top: 2px solid var(--border); padding-top: 15px;">
                <span class="total-label" style="font-size:16px; font-weight:700; color:var(--text);">Total Pembayaran</span>
                <span class="total-amount">Rp <?= number_format($invoice['total_tagihan'],0,',','.') ?></span>
            </div>
        </div>
    </div>

    <div style="margin-top: 50px; text-align: center; color: var(--text-muted); font-size: 13px; border-top: 1px dashed var(--border); padding-top: 20px;">
        <p style="margin-bottom: 5px;">Terima kasih atas pembayaran Anda.</p>
        <p>Invoice ini sah dan diterbitkan secara otomatis oleh sistem Kontrakan Ms. Tuty.</p>
    </div>

</div>

</body>
</html>

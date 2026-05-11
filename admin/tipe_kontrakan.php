<?php
require_once '../config/koneksi.php';
require_once '../includes/auth_check.php';

requireAdmin();

$page_title = "Data Tipe Kontrakan";
$base_url = "../";
include '../includes/admin_header.php';
?>

<?php if(isset($_SESSION['success'])): ?>
    <div class="alert-custom alert-success">
        <i class="fa-solid fa-circle-check" style="margin-right:5px;"></i> <?= htmlspecialchars($_SESSION['success']) ?>
        <?php unset($_SESSION['success']); ?>
    </div>
<?php endif; ?>

<?php if(isset($_SESSION['error'])): ?>
    <div class="alert-custom alert-error">
        <i class="fa-solid fa-circle-exclamation" style="margin-right:5px;"></i> <?= htmlspecialchars($_SESSION['error']) ?>
        <?php unset($_SESSION['error']); ?>
    </div>
<?php endif; ?>

<div class="card-custom">
    <div class="table-custom" style="border:none; box-shadow:none;">
        <div class="table-header" style="border-bottom:1px solid var(--border);">
            <h6>Daftar Tipe Kontrakan</h6>
            <a href="tipe_tambah.php" class="btn-sm-pink"><i class="fa-solid fa-plus"></i> Tambah Tipe</a>
        </div>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama Tipe</th>
                        <th>Harga Sewa</th>
                        <th>Fasilitas Utama</th>
                        <th>Status</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $query = "SELECT * FROM tipe_kontrakan ORDER BY harga_sewa ASC";
                    $result = mysqli_query($conn, $query);
                    
                    if(mysqli_num_rows($result) > 0):
                        while($row = mysqli_fetch_assoc($result)):
                            $foto = $row['foto_utama'] ? '../assets/uploads/' . $row['foto_utama'] : 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?ixlib=rb-4.0.3&auto=format&fit=crop&w=150&q=80';
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><img src="<?= $foto ?>" style="width:60px; height:45px; object-fit:cover; border-radius:4px;" alt="Foto"></td>
                        <td style="font-weight:600;"><?= htmlspecialchars($row['nama_tipe']) ?></td>
                        <td style="font-weight:600; color:var(--primary-pink);">Rp <?= number_format($row['harga_sewa'],0,',','.') ?></td>
                        <td>
                            <div style="font-size:11px; color:var; text-align:center; display:flex; flex-wrap:wrap; gap:4px; max-width:200px;">
                                <span style="background:#f0f4f8; padding:2px 6px; border-radius:4px;"><?= htmlspecialchars(str_replace(['┬▓', '²'], '2', $row['luas'])) ?></span>
                                <span style="background:#f0f4f8; padding:2px 6px; border-radius:4px;"><?= htmlspecialchars($row['air']) ?></span>
                                <span style="background:#f0f4f8; padding:2px 6px; border-radius:4px;"><?= htmlspecialchars($row['listrik']) ?></span>
                            </div>
                        </td>
                        <td><?= badgeStatus($row['status']) ?></td>
                        <td style="text-align:center;">
                            <div style="display:flex; gap:5px; justify-content:center;">
                                <a href="tipe_edit.php?id=<?= $row['id'] ?>" class="btn-sm-outline" style="color:#f39c12; border-color:#f39c12;" title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>
                                <a href="tipe_hapus.php?id=<?= $row['id'] ?>" class="btn-sm-danger confirm-delete" title="Hapus"><i class="fa-solid fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    else:
                    ?>
                    <tr><td colspan="7" style="text-align:center;">Belum ada data tipe kontrakan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/admin_footer.php'; ?>

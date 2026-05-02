<?php
require_once '../config/koneksi.php';
require_once '../includes/auth_check.php';

requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: tipe_kontrakan.php");
    exit;
}

// Cek data
$stmt = $conn->prepare("SELECT * FROM tipe_kontrakan WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: tipe_kontrakan.php");
    exit;
}

$row = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_tipe = bersihkan($conn, $_POST['nama_tipe']);
    $harga_sewa = str_replace('.', '', $_POST['harga_sewa']);
    $harga_sewa = (float)$harga_sewa;
    $luas = bersihkan($conn, $_POST['luas']);
    $kamar_mandi = isset($_POST['kamar_mandi']) ? 1 : 0;
    $air = bersihkan($conn, $_POST['air']);
    $listrik = bersihkan($conn, $_POST['listrik']);
    $parkir = isset($_POST['parkir']) ? 1 : 0;
    $dapur = isset($_POST['dapur']) ? 1 : 0;
    $ruang_tamu = isset($_POST['ruang_tamu']) ? 1 : 0;
    $ruang_jemur = isset($_POST['ruang_jemur']) ? 1 : 0;
    $akses = bersihkan($conn, $_POST['akses']);
    $deskripsi = bersihkan($conn, $_POST['deskripsi']);
    $status = bersihkan($conn, $_POST['status']);
    
    // Upload foto utama jika ada
    $foto_utama = $row['foto_utama'];
    if (isset($_FILES['foto_utama']) && $_FILES['foto_utama']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png'];
        $filename = $_FILES['foto_utama']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_name = 'tipe_' . time() . '.' . $ext;
            $dest = '../assets/uploads/' . $new_name;
            if (move_uploaded_file($_FILES['foto_utama']['tmp_name'], $dest)) {
                // Hapus foto lama jika ada
                if ($foto_utama && file_exists('../assets/uploads/' . $foto_utama)) {
                    unlink('../assets/uploads/' . $foto_utama);
                }
                $foto_utama = $new_name;
            }
        }
    }

    $stmt_update = $conn->prepare("UPDATE tipe_kontrakan SET nama_tipe=?, harga_sewa=?, luas=?, kamar_mandi=?, air=?, listrik=?, parkir=?, dapur=?, ruang_tamu=?, ruang_jemur=?, akses=?, deskripsi=?, status=?, foto_utama=? WHERE id=?");
    $stmt_update->bind_param("sdsissiiiissssi", $nama_tipe, $harga_sewa, $luas, $kamar_mandi, $air, $listrik, $parkir, $dapur, $ruang_tamu, $ruang_jemur, $akses, $deskripsi, $status, $foto_utama, $id);

    if ($stmt_update->execute()) {
        $_SESSION['success'] = "Tipe kontrakan berhasil diperbarui.";
        header("Location: tipe_kontrakan.php");
        exit;
    } else {
        $_SESSION['error'] = "Gagal memperbarui tipe kontrakan.";
    }
}

$page_title = "Edit Tipe Kontrakan";
$base_url = "../";
include '../includes/admin_header.php';
?>

<div class="card-custom" style="padding: 30px;">
    <form action="" method="POST" enctype="multipart/form-data">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
            
            <!-- Kolom Kiri -->
            <div>
                <h6 style="font-weight:700; margin-bottom:15px; border-bottom:1px solid var(--border); padding-bottom:10px;">Informasi Dasar</h6>
                
                <div class="form-group mb-3">
                    <label class="form-label-custom">Nama Tipe</label>
                    <select name="nama_tipe" class="form-control-custom" required>
                        <option value="" disabled>-- Pilih Nama Tipe --</option>
                        <?php 
                        $tipes = ['Tipe Merkurius', 'Tipe Venus', 'Tipe Bumi', 'Tipe Mars', 'Tipe Jupiter', 'Tipe Saturnus', 'Tipe Uranus', 'Tipe Neptunus', 'Tipe Pluto', 'Tipe Matahari', 'Tipe Bulan', 'Tipe Bintang'];
                        foreach($tipes as $t): 
                        ?>
                        <option value="<?= $t ?>" <?= $row['nama_tipe'] == $t ? 'selected' : '' ?>><?= $t ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group mb-3">
                    <label class="form-label-custom">Harga Sewa (Per Bulan)</label>
                    <div class="input-icon-wrap">
                        <span style="position:absolute; left:13px; top:50%; transform:translateY(-50%); font-weight:600; color:var(--text-muted);">Rp</span>
                        <input type="text" name="harga_sewa" class="form-control-custom" style="padding-left:45px;" value="<?= number_format($row['harga_sewa'], 0, '', '.') ?>" oninput="this.value = this.value.replace(/\D/g, '').replace(/\B(?=(\d{3})+(?!\d))/g, '.')" required>
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label class="form-label-custom">Luas Kamar</label>
                    <input type="text" name="luas" class="form-control-custom" value="<?= htmlspecialchars($row['luas']) ?>" required>
                </div>
                
                <div class="form-group mb-3">
                    <label class="form-label-custom">Deskripsi Singkat</label>
                    <textarea name="deskripsi" class="form-control-custom" rows="4" required><?= htmlspecialchars($row['deskripsi']) ?></textarea>
                </div>
                
                <div class="form-group mb-3">
                    <label class="form-label-custom">Status</label>
                    <select name="status" class="form-control-custom" required>
                        <option value="Tersedia" <?= $row['status'] == 'Tersedia' ? 'selected' : '' ?>>Tersedia</option>
                        <option value="Tidak Tersedia" <?= $row['status'] == 'Tidak Tersedia' ? 'selected' : '' ?>>Tidak Tersedia</option>
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label class="form-label-custom">Foto Utama (Biarkan kosong jika tidak diubah)</label>
                    <input type="file" name="foto_utama" class="form-control-custom img-preview-input" data-preview="#preview-foto" accept=".jpg,.jpeg,.png">
                    <div style="margin-top:10px;">
                        <?php $img_src = $row['foto_utama'] ? '../assets/uploads/' . $row['foto_utama'] : ''; ?>
                        <img id="preview-foto" src="<?= $img_src ?>" style="max-width:100%; max-height:200px; border-radius:8px; display: <?= $img_src ? 'block' : 'none' ?>;">
                    </div>
                </div>
            </div>
            
            <!-- Kolom Kanan -->
            <div>
                <h6 style="font-weight:700; margin-bottom:15px; border-bottom:1px solid var(--border); padding-bottom:10px;">Fasilitas & Layanan</h6>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px;">
                    <div class="form-group">
                        <label class="form-label-custom">Air</label>
                        <select name="air" class="form-control-custom" required>
                            <option value="PDAM Pascabayar" <?= $row['air'] == 'PDAM Pascabayar' ? 'selected' : '' ?>>PDAM Pascabayar</option>
                            <option value="Air Flat" <?= $row['air'] == 'Air Flat' ? 'selected' : '' ?>>Air Flat</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label-custom">Listrik</label>
                        <select name="listrik" class="form-control-custom" required>
                            <option value="Token" <?= $row['listrik'] == 'Token' ? 'selected' : '' ?>>Token</option>
                            <option value="Pascabayar" <?= $row['listrik'] == 'Pascabayar' ? 'selected' : '' ?>>Pascabayar</option>
                        </select>
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label class="form-label-custom">Akses Lingkungan</label>
                    <input type="text" name="akses" class="form-control-custom" value="<?= htmlspecialchars($row['akses']) ?>" required>
                </div>
                
                <label class="form-label-custom" style="display:block; margin-bottom:10px;">Kelengkapan Ruangan (Checklist)</label>
                <div style="background:#f8fafc; padding:15px; border-radius:8px; border:1px solid var(--border); display:flex; flex-direction:column; gap:10px;">
                    <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                        <input type="checkbox" name="kamar_mandi" value="1" <?= $row['kamar_mandi'] ? 'checked' : '' ?>> Kamar Mandi Dalam
                    </label>
                    <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                        <input type="checkbox" name="dapur" value="1" <?= $row['dapur'] ? 'checked' : '' ?>> Dapur / Wastafel Cuci Piring
                    </label>
                    <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                        <input type="checkbox" name="ruang_tamu" value="1" <?= $row['ruang_tamu'] ? 'checked' : '' ?>> Ruang Tamu / Area Depan
                    </label>
                    <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                        <input type="checkbox" name="ruang_jemur" value="1" <?= $row['ruang_jemur'] ? 'checked' : '' ?>> Ruang Jemur Belakang
                    </label>
                    <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                        <input type="checkbox" name="parkir" value="1" <?= $row['parkir'] ? 'checked' : '' ?>> Parkir Motor
                    </label>
                </div>
                
                <div style="margin-top: 30px; display:flex; gap:10px;">
                    <button type="submit" class="btn-pink" style="flex:1; justify-content:center;"><i class="fa-solid fa-save"></i> Update Data</button>
                    <a href="tipe_kontrakan.php" class="btn-sm-outline" style="padding:10px 20px;"><i class="fa-solid fa-times"></i> Batal</a>
                </div>
            </div>
            
        </div>
    </form>
</div>

<?php include '../includes/admin_footer.php'; ?>

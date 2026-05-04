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
    $luas = str_ireplace([' m2', 'm2', ' m²', 'm²'], '', $luas);
    $luas = trim($luas) . ' m2';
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
            $new_name = 'tipe_1_' . time() . '.' . $ext;
            $dest = '../assets/uploads/' . $new_name;
            if (move_uploaded_file($_FILES['foto_utama']['tmp_name'], $dest)) {
                if ($foto_utama && file_exists('../assets/uploads/' . $foto_utama)) {
                    unlink('../assets/uploads/' . $foto_utama);
                }
                $foto_utama = $new_name;
            }
        }
    }

    // Upload foto galeri tambahan
    $foto_tambahan = [];
    if (isset($_FILES['foto_tambahan']['name'][0]) && $_FILES['foto_tambahan']['name'][0] != '') {
        $file_count = count($_FILES['foto_tambahan']['name']);
        $allowed = ['jpg', 'jpeg', 'png'];

        for ($i = 0; $i < $file_count; $i++) {
            if ($_FILES['foto_tambahan']['error'][$i] === 0) {
                $filename = $_FILES['foto_tambahan']['name'][$i];
                $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                
                if (in_array($ext, $allowed)) {
                    $new_name = 'tipe_galeri_' . time() . '_' . $i . '.' . $ext;
                    $dest = '../assets/uploads/' . $new_name;
                    if (move_uploaded_file($_FILES['foto_tambahan']['tmp_name'][$i], $dest)) {
                        $foto_tambahan[] = $new_name;
                    }
                }
            }
        }
    }

    $stmt_update = $conn->prepare("UPDATE tipe_kontrakan SET nama_tipe=?, harga_sewa=?, luas=?, kamar_mandi=?, air=?, listrik=?, parkir=?, dapur=?, ruang_tamu=?, ruang_jemur=?, akses=?, deskripsi=?, status=?, foto_utama=? WHERE id=?");
    $stmt_update->bind_param("sdsissiiiissssi", $nama_tipe, $harga_sewa, $luas, $kamar_mandi, $air, $listrik, $parkir, $dapur, $ruang_tamu, $ruang_jemur, $akses, $deskripsi, $status, $foto_utama, $id);

    if ($stmt_update->execute()) {
        if (!empty($foto_tambahan)) {
            $stmt_foto = $conn->prepare("INSERT INTO foto_tipe (tipe_id, foto) VALUES (?, ?)");
            foreach ($foto_tambahan as $ft) {
                $stmt_foto->bind_param("is", $id, $ft);
                $stmt_foto->execute();
            }
        }
        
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
                    <div style="display: flex; align-items: center;">
                        <input type="text" name="luas" class="form-control-custom" value="<?= htmlspecialchars(trim(str_replace([' m2', 'm2', ' m²', 'm²'], '', str_replace(['┬▓', '²'], '2', $row['luas'])))) ?>" required style="border-top-right-radius: 0; border-bottom-right-radius: 0; border-right: none;">
                        <span style="background: var(--bg); border: 1.5px solid var(--border); padding: 9px 14px; border-top-right-radius: var(--radius-sm); border-bottom-right-radius: var(--radius-sm); color: var(--text-muted); font-weight: 600; font-size: 13.5px;">m2</span>
                    </div>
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

                <div class="form-group mb-3">
                    <label class="form-label-custom">Upload Foto Galeri Tambahan (Bisa pilih lebih dari 1)</label>
                    <input type="file" name="foto_tambahan[]" id="multi-foto" class="form-control-custom" accept=".jpg,.jpeg,.png" multiple>
                    <small style="color:var(--text-muted); display:block; margin-top:5px;">Foto ini akan ditambahkan ke dalam galeri yang sudah ada.</small>
                    <div id="preview-container" style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 15px;"></div>
                </div>

                <script>
                document.getElementById('multi-foto').addEventListener('change', function(e) {
                    const container = document.getElementById('preview-container');
                    container.innerHTML = '';
                    if (this.files) {
                        Array.from(this.files).forEach((file) => {
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                const div = document.createElement('div');
                                div.style.width = '100px';
                                div.style.height = '100px';
                                
                                const img = document.createElement('img');
                                img.src = e.target.result;
                                img.style.width = '100%';
                                img.style.height = '100%';
                                img.style.objectFit = 'cover';
                                img.style.borderRadius = '8px';
                                
                                div.appendChild(img);
                                container.appendChild(div);
                            }
                            reader.readAsDataURL(file);
                        });
                    }
                });
                </script>

                <?php
                $stmt_gal = $conn->prepare("SELECT * FROM foto_tipe WHERE tipe_id = ?");
                $stmt_gal->bind_param("i", $id);
                $stmt_gal->execute();
                $galeri = $stmt_gal->get_result();
                
                if ($galeri->num_rows > 0):
                ?>
                <div class="form-group mb-3">
                    <label class="form-label-custom">Galeri Foto Saat Ini</label>
                    <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                        <?php while($g = $galeri->fetch_assoc()): ?>
                        <div style="position: relative; width: 100px; height: 100px;">
                            <img src="../assets/uploads/<?= $g['foto'] ?>" style="width:100%; height:100%; object-fit:cover; border-radius:8px; border:1px solid var(--border);">
                            <a href="tipe_hapus_foto.php?id=<?= $g['id'] ?>&tipe_id=<?= $id ?>" onclick="return confirm('Hapus foto ini?')" style="position: absolute; top: -5px; right: -5px; background: red; color: white; border-radius: 50%; width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; text-decoration: none; font-size: 10px;"><i class="fa-solid fa-times"></i></a>
                        </div>
                        <?php endwhile; ?>
                    </div>
                </div>
                <?php endif; ?>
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

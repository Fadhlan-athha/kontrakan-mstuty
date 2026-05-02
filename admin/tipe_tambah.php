<?php
require_once '../config/koneksi.php';
require_once '../includes/auth_check.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_tipe = bersihkan($conn, $_POST['nama_tipe']);
    $harga_sewa = str_replace('.', '', $_POST['harga_sewa']); // Hapus titik ribuan jika ada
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
    
    // Upload foto utama
    $foto_utama = null;
    if (isset($_FILES['foto_utama']) && $_FILES['foto_utama']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png'];
        $filename = $_FILES['foto_utama']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_name = 'tipe_' . time() . '.' . $ext;
            $dest = '../assets/uploads/' . $new_name;
            if (move_uploaded_file($_FILES['foto_utama']['tmp_name'], $dest)) {
                $foto_utama = $new_name;
            }
        }
    }

    $stmt = $conn->prepare("INSERT INTO tipe_kontrakan (nama_tipe, harga_sewa, luas, kamar_mandi, air, listrik, parkir, dapur, ruang_tamu, ruang_jemur, akses, deskripsi, status, foto_utama) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sdsissiiiissss", $nama_tipe, $harga_sewa, $luas, $kamar_mandi, $air, $listrik, $parkir, $dapur, $ruang_tamu, $ruang_jemur, $akses, $deskripsi, $status, $foto_utama);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Tipe kontrakan berhasil ditambahkan.";
        header("Location: tipe_kontrakan.php");
        exit;
    } else {
        $_SESSION['error'] = "Gagal menambahkan tipe kontrakan.";
    }
}

$page_title = "Tambah Tipe Kontrakan";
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
                        <option value="" disabled selected>-- Pilih Nama Tipe --</option>
                        <option value="Tipe Merkurius">Tipe Merkurius</option>
                        <option value="Tipe Venus">Tipe Venus</option>
                        <option value="Tipe Bumi">Tipe Bumi</option>
                        <option value="Tipe Mars">Tipe Mars</option>
                        <option value="Tipe Jupiter">Tipe Jupiter</option>
                        <option value="Tipe Saturnus">Tipe Saturnus</option>
                        <option value="Tipe Uranus">Tipe Uranus</option>
                        <option value="Tipe Neptunus">Tipe Neptunus</option>
                        <option value="Tipe Pluto">Tipe Pluto</option>
                        <option value="Tipe Matahari">Tipe Matahari</option>
                        <option value="Tipe Bulan">Tipe Bulan</option>
                        <option value="Tipe Bintang">Tipe Bintang</option>
                    </select>
                </div>
                
                <div class="form-group mb-3">
                    <label class="form-label-custom">Harga Sewa (Per Bulan)</label>
                    <div class="input-icon-wrap">
                        <span style="position:absolute; left:13px; top:50%; transform:translateY(-50%); font-weight:600; color:var(--text-muted);">Rp</span>
                        <input type="text" name="harga_sewa" class="form-control-custom" style="padding-left:45px;" oninput="this.value = this.value.replace(/\D/g, '').replace(/\B(?=(\d{3})+(?!\d))/g, '.')" required>
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label class="form-label-custom">Luas Kamar</label>
                    <input type="text" name="luas" class="form-control-custom" placeholder="Contoh: 4x5 m²" required>
                </div>
                
                <div class="form-group mb-3">
                    <label class="form-label-custom">Deskripsi Singkat</label>
                    <textarea name="deskripsi" class="form-control-custom" rows="4" required></textarea>
                </div>
                
                <div class="form-group mb-3">
                    <label class="form-label-custom">Status</label>
                    <select name="status" class="form-control-custom" required>
                        <option value="Tersedia">Tersedia</option>
                        <option value="Tidak Tersedia">Tidak Tersedia</option>
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label class="form-label-custom">Foto Utama</label>
                    <input type="file" name="foto_utama" class="form-control-custom img-preview-input" data-preview="#preview-foto" accept=".jpg,.jpeg,.png">
                    <div style="margin-top:10px;">
                        <img id="preview-foto" src="" style="max-width:100%; max-height:200px; border-radius:8px; display:block;">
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
                            <option value="PDAM Pascabayar">PDAM Pascabayar</option>
                            <option value="Air Flat">Air Flat</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label-custom">Listrik</label>
                        <select name="listrik" class="form-control-custom" required>
                            <option value="Token">Token</option>
                            <option value="Pascabayar">Pascabayar</option>
                        </select>
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label class="form-label-custom">Akses Lingkungan</label>
                    <input type="text" name="akses" class="form-control-custom" value="24 Jam" required>
                </div>
                
                <label class="form-label-custom" style="display:block; margin-bottom:10px;">Kelengkapan Ruangan (Checklist)</label>
                <div style="background:#f8fafc; padding:15px; border-radius:8px; border:1px solid var(--border); display:flex; flex-direction:column; gap:10px;">
                    <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                        <input type="checkbox" name="kamar_mandi" value="1" checked> Kamar Mandi Dalam
                    </label>
                    <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                        <input type="checkbox" name="dapur" value="1" checked> Dapur / Wastafel Cuci Piring
                    </label>
                    <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                        <input type="checkbox" name="ruang_tamu" value="1"> Ruang Tamu / Area Depan
                    </label>
                    <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                        <input type="checkbox" name="ruang_jemur" value="1" checked> Ruang Jemur Belakang
                    </label>
                    <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                        <input type="checkbox" name="parkir" value="1" checked> Parkir Motor
                    </label>
                </div>
                
                <div style="margin-top: 15px; background: #fff8e1; border: 1px solid #ffe082; padding: 10px; border-radius: 8px; font-size: 12px; color: #b07d00;">
                    <i class="fa-solid fa-circle-info"></i> Sesuai kebijakan, kamar bersifat unfurnished (kosong).
                </div>

                <div style="margin-top: 30px; display:flex; gap:10px;">
                    <button type="submit" class="btn-pink" style="flex:1; justify-content:center;"><i class="fa-solid fa-save"></i> Simpan Data</button>
                    <a href="tipe_kontrakan.php" class="btn-sm-outline" style="padding:10px 20px;"><i class="fa-solid fa-times"></i> Batal</a>
                </div>
            </div>
            
        </div>
    </form>
</div>

<?php include '../includes/admin_footer.php'; ?>

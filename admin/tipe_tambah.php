<?php
require_once '../config/koneksi.php';
require_once '../includes/auth_check.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_tipe = bersihkan($conn, $_POST['nama_tipe']);
    $harga_sewa = str_replace('.', '', $_POST['harga_sewa']); // Hapus titik ribuan jika ada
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
    
    $foto_utama = null;
    $foto_tambahan = [];

    if (isset($_FILES['foto']['name'][0]) && $_FILES['foto']['name'][0] != '') {
        $file_count = count($_FILES['foto']['name']);
        $allowed = ['jpg', 'jpeg', 'png'];

        for ($i = 0; $i < $file_count; $i++) {
            if ($_FILES['foto']['error'][$i] === 0) {
                $filename = $_FILES['foto']['name'][$i];
                $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                
                if (in_array($ext, $allowed)) {
                    $new_name = 'tipe_' . time() . '_' . $i . '.' . $ext;
                    $dest = '../assets/uploads/' . $new_name;
                    if (move_uploaded_file($_FILES['foto']['tmp_name'][$i], $dest)) {
                        if ($i === 0) {
                            $foto_utama = $new_name;
                        } else {
                            $foto_tambahan[] = $new_name;
                        }
                    }
                }
            }
        }
    }

    $stmt = $conn->prepare("INSERT INTO tipe_kontrakan (nama_tipe, harga_sewa, luas, kamar_mandi, air, listrik, parkir, dapur, ruang_tamu, ruang_jemur, akses, deskripsi, status, foto_utama) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sdsissiiiissss", $nama_tipe, $harga_sewa, $luas, $kamar_mandi, $air, $listrik, $parkir, $dapur, $ruang_tamu, $ruang_jemur, $akses, $deskripsi, $status, $foto_utama);

    if ($stmt->execute()) {
        $tipe_id = $stmt->insert_id;
        
        // Simpan foto tambahan ke tabel foto_tipe
        if (!empty($foto_tambahan)) {
            $stmt_foto = $conn->prepare("INSERT INTO foto_tipe (tipe_id, foto) VALUES (?, ?)");
            foreach ($foto_tambahan as $ft) {
                $stmt_foto->bind_param("is", $tipe_id, $ft);
                $stmt_foto->execute();
            }
        }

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
                    <div style="display: flex; align-items: center;">
                        <input type="text" name="luas" class="form-control-custom" placeholder="Contoh: 4x5" required style="border-top-right-radius: 0; border-bottom-right-radius: 0; border-right: none;">
                        <span style="background: var(--bg); border: 1.5px solid var(--border); padding: 9px 14px; border-top-right-radius: var(--radius-sm); border-bottom-right-radius: var(--radius-sm); color: var(--text-muted); font-weight: 600; font-size: 13.5px;">m2</span>
                    </div>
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
                    <label class="form-label-custom">Upload Foto Galeri (Bisa pilih lebih dari 1) <span style="color:red">*</span></label>
                    <input type="file" name="foto[]" id="multi-foto" class="form-control-custom" accept=".jpg,.jpeg,.png" multiple required>
                    <small style="color:var(--text-muted); display:block; margin-top:5px;">Pilih banyak foto sekaligus. Foto pertama akan otomatis menjadi foto utama (cover).</small>
                    <div id="preview-container" style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 15px;"></div>
                </div>

                <script>
                document.getElementById('multi-foto').addEventListener('change', function(e) {
                    const container = document.getElementById('preview-container');
                    container.innerHTML = '';
                    if (this.files) {
                        Array.from(this.files).forEach((file, index) => {
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                const div = document.createElement('div');
                                div.style.position = 'relative';
                                div.style.width = '100px';
                                div.style.height = '100px';
                                
                                const img = document.createElement('img');
                                img.src = e.target.result;
                                img.style.width = '100%';
                                img.style.height = '100%';
                                img.style.objectFit = 'cover';
                                img.style.borderRadius = '8px';
                                
                                if (index === 0) {
                                    const badge = document.createElement('span');
                                    badge.textContent = 'Utama';
                                    badge.style.position = 'absolute';
                                    badge.style.bottom = '5px';
                                    badge.style.left = '50%';
                                    badge.style.transform = 'translateX(-50%)';
                                    badge.style.background = 'var(--primary-pink)';
                                    badge.style.color = '#fff';
                                    badge.style.fontSize = '10px';
                                    badge.style.padding = '2px 6px';
                                    badge.style.borderRadius = '10px';
                                    div.appendChild(badge);
                                }
                                
                                div.appendChild(img);
                                container.appendChild(div);
                            }
                            reader.readAsDataURL(file);
                        });
                    }
                });
                </script>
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

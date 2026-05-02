// script.js - Kontrakan Ms. Tuty

// Auto-hide alert setelah 4 detik
document.addEventListener('DOMContentLoaded', function () {
  const alerts = document.querySelectorAll('.alert-auto-hide');
  alerts.forEach(function (alert) {
    setTimeout(function () {
      alert.style.transition = 'opacity 0.5s';
      alert.style.opacity = '0';
      setTimeout(() => alert.remove(), 500);
    }, 4000);
  });

  // Konfirmasi hapus
  const deleteLinks = document.querySelectorAll('.confirm-delete');
  deleteLinks.forEach(function (link) {
    link.addEventListener('click', function (e) {
      if (!confirm('Yakin ingin menghapus data ini?')) e.preventDefault();
    });
  });

  // Preview gambar upload
  const imgInputs = document.querySelectorAll('.img-preview-input');
  imgInputs.forEach(function (input) {
    input.addEventListener('change', function () {
      const preview = document.querySelector(input.dataset.preview);
      if (preview && this.files[0]) {
        const reader = new FileReader();
        reader.onload = e => preview.src = e.target.result;
        reader.readAsDataURL(this.files[0]);
      }
    });
  });

  // Hitung total estimasi pemesanan
  const hargaInput = document.getElementById('harga_sewa');
  const durasiInput = document.getElementById('durasi_sewa');
  const totalInput = document.getElementById('total_estimasi');
  if (hargaInput && durasiInput && totalInput) {
    function hitungTotal() {
      const h = parseFloat(hargaInput.value) || 0;
      const d = parseInt(durasiInput.value) || 1;
      totalInput.value = h * d;
      const totalDisplay = document.getElementById('total_display');
      if (totalDisplay) totalDisplay.textContent = 'Rp ' + (h * d).toLocaleString('id-ID');
    }
    durasiInput.addEventListener('change', hitungTotal);
    hitungTotal();
  }

  // Hitung total tagihan
  const tagihanFields = ['biaya_sewa', 'biaya_air', 'biaya_listrik', 'biaya_lain'];
  const totalTagihanInput = document.getElementById('total_tagihan');
  if (totalTagihanInput) {
    function hitungTagihan() {
      let total = 0;
      tagihanFields.forEach(function (f) {
        const el = document.getElementById(f);
        if (el) total += parseFloat(el.value) || 0;
      });
      totalTagihanInput.value = total;
      const disp = document.getElementById('total_tagihan_display');
      if (disp) disp.textContent = 'Rp ' + total.toLocaleString('id-ID');
    }
    tagihanFields.forEach(function (f) {
      const el = document.getElementById(f);
      if (el) el.addEventListener('input', hitungTagihan);
    });
    hitungTagihan();
  }

  // Cetak halaman invoice
  const btnCetak = document.getElementById('btn-cetak');
  if (btnCetak) {
    btnCetak.addEventListener('click', function () {
      window.print();
    });
  }

  // Aktifkan sidebar menu sesuai URL
  const currentPath = window.location.pathname;
  const sidebarLinks = document.querySelectorAll('.admin-sidebar .sidebar-menu a');
  sidebarLinks.forEach(function (link) {
    if (link.getAttribute('href') && currentPath.includes(link.getAttribute('href').replace('../', ''))) {
      link.classList.add('active');
    }
  });
});

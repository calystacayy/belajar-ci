<?php
$this->extend('layouts/main');
$this->section('content');
?>

<!-- ======= Page Title ======= -->
<div class="pagetitle">
  <h1>Checkout</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
      <li class="breadcrumb-item"><a href="<?= base_url('keranjang') ?>">Keranjang</a></li>
      <li class="breadcrumb-item active">Checkout</li>
    </ol>
  </nav>
</div>

<!-- ======= Checkout Section ======= -->
<section class="section">
  <div class="row">

    <!-- ====== Kolom Kiri: Form Detail Pesanan ====== -->
    <div class="col-lg-6">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title" style="color:#1a73e8; font-weight:bold;">Detail Pesanan</h5>

          <?= form_open('checkout', ['id' => 'form-checkout']) ?>

            <!-- Nama -->
            <div class="mb-3">
              <label for="nama_penerima" class="form-label">Nama</label>
              <input type="text"
                     name="nama_penerima"
                     id="nama_penerima"
                     class="form-control"
                     placeholder="Masukkan nama penerima"
                     value="<?= session()->get('username') ?>"
                     required>
            </div>

            <!-- Alamat -->
            <div class="mb-3">
              <label for="alamat" class="form-label">Alamat</label>
              <input type="text"
                     name="alamat"
                     id="alamat"
                     class="form-control"
                     placeholder="Masukkan alamat"
                     required>
            </div>

            <!-- Kelurahan -->
            <div class="mb-3">
              <label for="kelurahan" class="form-label">Kelurahan</label>
              <select name="kelurahan" id="kelurahan" class="form-select">
                <option value="Semarang Tengah">SEMARANG TENGAH, SEMARANG, JAWA TENGAH</option>
                <option value="Banyumanik">PUDAKPAYUNG, BANYUMANIK, SEMARANG, JAWA TENGAH</option>
                <option value="Tembalang">TEMBALANG, SEMARANG, JAWA TENGAH</option>
                <option value="Pedurungan">PEDURUNGAN, SEMARANG, JAWA TENGAH</option>
                <option value="Genuk">GENUK, SEMARANG, JAWA TENGAH</option>
              </select>
            </div>

            <!-- Layanan -->
            <div class="mb-3">
              <label for="layanan" class="form-label">Layanan</label>
              <select name="layanan" id="layanan" class="form-select" onchange="updateOngkir(this)">
                <option value="0" data-ongkir="0">Ambil Sendiri : gratis</option>
                <option value="JNE REG" data-ongkir="15000">JNE Regular (REG) : estimasi 2-3 hari</option>
                <option value="JNE CTC" data-ongkir="25000" selected>JNE City Courier (CTCSPS) : estimasi 0 day</option>
                <option value="JNT" data-ongkir="12000">J&T Express : estimasi 1-2 hari</option>
                <option value="SiCepat" data-ongkir="14000">SiCepat REG : estimasi 1-2 hari</option>
              </select>
            </div>

            <!-- Ongkir -->
            <div class="mb-3">
              <label for="ongkir" class="form-label">Ongkir</label>
              <input type="number"
                     name="ongkir"
                     id="ongkir"
                     class="form-control"
                     min="0"
                     value="25000"
                     oninput="hitungSemua()">
            </div>

            <!-- Kode Kupon -->
            <div class="mb-3">
              <label for="kupon_code" class="form-label">Kode Kupon</label>
              <input type="text"
                     name="kupon_code"
                     id="kupon_code"
                     class="form-control text-uppercase"
                     placeholder="Masukkan kode kupon (opsional)"
                     maxlength="20"
                     oninput="this.value=this.value.toUpperCase(); hitungSemua()">
              <small class="text-muted">Tersedia: HEMAT20, HEMAT30, MEMBER25</small>
              <div id="kupon-status" class="mt-1 small"></div>
            </div>

            <div class="d-flex justify-content-between mt-4">
              <a href="<?= base_url('keranjang') ?>" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali
              </a>
              <button type="submit" class="btn btn-primary px-4">
                Buat Pesanan
              </button>
            </div>

          <?= form_close() ?>
        </div>
      </div>
    </div><!-- End Kolom Kiri -->

    <!-- ====== Kolom Kanan: Ringkasan Pesanan ====== -->
    <div class="col-lg-6">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title" style="color:#1a73e8; font-weight:bold;">Ringkasan Pesanan</h5>

          <!-- Tabel Item -->
          <table class="table table-sm align-middle mb-3">
            <thead class="table-light">
              <tr>
                <th>Nama</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th class="text-end">Sub Total</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($items as $item) : ?>
              <tr>
                <td><?= esc($item['name']) ?></td>
                <td><?= number_to_currency($item['price'], 'IDR') ?></td>
                <td><?= $item['qty'] ?></td>
                <td class="text-end"><?= number_to_currency($item['subtotal'], 'IDR') ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>

          <hr>

          <!-- Ringkasan Biaya -->
          <table class="table table-borderless table-sm">
            <tbody>
              <tr>
                <td class="text-muted">Subtotal</td>
                <td class="text-end fw-semibold" id="s-subtotal">
                  <?= number_to_currency($total_harga, 'IDR') ?>
                </td>
              </tr>
              <tr id="row-diskon" style="<?= $diskon_kupon > 0 ? '' : 'display:none' ?>">
                <td style="color:#c5221f; font-weight:bold;">
                  Diskon Kupon
                  <span id="s-kupon-pct" style="font-size:12px;"></span>
                </td>
                <td class="text-end fw-bold" style="color:#c5221f;" id="s-diskon">
                  -<?= number_to_currency($diskon_kupon, 'IDR') ?>
                </td>
              </tr>
              <tr>
                <td class="text-muted">PPN (12%)</td>
                <td class="text-end fw-semibold" id="s-ppn">
                  <?= number_to_currency($ppn, 'IDR') ?>
                </td>
              </tr>
              <tr>
                <td class="text-muted">Biaya Admin</td>
                <td class="text-end fw-semibold" id="s-admin">
                  <?= number_to_currency($biaya_admin, 'IDR') ?>
                </td>
              </tr>
              <tr>
                <td style="color:#137333; font-weight:bold;">
                  Subtotal (+PPN+Admin-Kupon)
                </td>
                <td class="text-end fw-bold" style="color:#137333;" id="s-subtotal-akhir">
                  <?= number_to_currency($grand_total, 'IDR') ?>
                </td>
              </tr>
              <tr class="border-top">
                <td class="fw-bold fs-6">Grand Total (incl. Ongkir)</td>
                <td class="text-end fw-bold fs-6" id="s-grand-total">
                  <?= number_to_currency($grand_total, 'IDR') ?>
                </td>
              </tr>
            </tbody>
          </table>

        </div>
      </div>
    </div><!-- End Kolom Kanan -->

  </div>
</section>

<script>
// Data dari PHP
const totalHarga    = <?= $total_harga ?>;
const daftarKupon   = { 'HEMAT20': 0.20, 'HEMAT30': 0.30, 'MEMBER25': 0.25 };

function formatRupiah(n) {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency', currency: 'IDR', minimumFractionDigits: 0
  }).format(n);
}

function hitungBiayaAdmin(total) {
  if (total <= 15000000)       return total * 0.005;
  else if (total <= 35000000)  return total * 0.007;
  else                         return total * 0.009;
}

function updateOngkir(sel) {
  const ongkir = parseInt(sel.options[sel.selectedIndex].dataset.ongkir) || 0;
  document.getElementById('ongkir').value = ongkir;
  hitungSemua();
}

function hitungSemua() {
  const kuponCode   = document.getElementById('kupon_code').value.trim().toUpperCase();
  const ongkir      = parseFloat(document.getElementById('ongkir').value) || 0;
  const ppn         = totalHarga * 0.12;
  const biayaAdmin  = hitungBiayaAdmin(totalHarga);
  let   diskon      = 0;
  let   pct         = 0;

  const statusEl = document.getElementById('kupon-status');

  if (kuponCode !== '') {
    if (daftarKupon[kuponCode] !== undefined) {
      pct    = daftarKupon[kuponCode];
      diskon = totalHarga * pct;
      statusEl.innerHTML = `<span class="text-success"><i class="bi bi-check-circle me-1"></i>Kupon valid! Diskon ${pct*100}%</span>`;
    } else {
      statusEl.innerHTML = `<span class="text-danger"><i class="bi bi-x-circle me-1"></i>Kode kupon tidak valid. Diskon = 0</span>`;
    }
  } else {
    statusEl.textContent = '';
  }

  const subtotalAkhir = totalHarga - diskon + ppn + biayaAdmin;
  const grandTotal    = subtotalAkhir + ongkir;

  // Update ringkasan
  document.getElementById('s-ppn').textContent     = formatRupiah(ppn);
  document.getElementById('s-admin').textContent   = formatRupiah(biayaAdmin);
  document.getElementById('s-subtotal-akhir').textContent = formatRupiah(subtotalAkhir);
  document.getElementById('s-grand-total').textContent    = formatRupiah(grandTotal);

  const rowDiskon = document.getElementById('row-diskon');
  if (diskon > 0) {
    rowDiskon.style.display = '';
    document.getElementById('s-diskon').textContent    = '-' + formatRupiah(diskon);
    document.getElementById('s-kupon-pct').textContent = `(${pct*100}%)`;
  } else {
    rowDiskon.style.display = 'none';
  }
}

// Hitung awal
hitungSemua();
</script>

<?php $this->endSection(); ?>

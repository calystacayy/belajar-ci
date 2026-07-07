<?php
$this->extend('layouts/main');
$this->section('content');
?>

<!-- CSRF Meta Tag untuk AJAX -->
<meta name="csrf-token-name"  content="<?= csrf_token() ?>">
<meta name="csrf-token-value" content="<?= csrf_hash() ?>">

<!-- ======= Toast Notification ======= -->
<div class="position-fixed top-0 end-0 p-3" style="z-index: 9999">
  <div id="cart-toast" class="toast align-items-center text-white border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body d-flex align-items-center gap-2">
        <i id="toast-icon" class="bi bi-cart-check-fill fs-5"></i>
        <span id="toast-message">Produk berhasil ditambahkan!</span>
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>
  </div>
</div>

<div class="pagetitle">
  <h1>Home</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Dashboard</a></li>
      <li class="breadcrumb-item active">Home</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">

    <!-- ====== Daftar Produk ====== -->
    <div class="col-lg-9">
      <div class="row">
        <?php foreach ($products as $item) : ?>
          <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100 border-0 shadow-sm product-card" style="border-radius:14px; overflow:hidden; transition:transform .2s, box-shadow .2s;">
              <div class="d-flex justify-content-center align-items-center p-3" style="background:#f8f9fa; min-height:170px;">
                <img src="<?= base_url('img/' . $item['foto']) ?>"
                     alt="<?= esc($item['nama']) ?>"
                     style="max-height:150px; max-width:100%; object-fit:contain;">
              </div>
              <div class="card-body d-flex flex-column px-3 pb-3">
                <h6 class="fw-bold mb-1" style="font-size:14px; line-height:1.4;"><?= esc($item['nama']) ?></h6>
                <p class="fw-bold text-primary mb-1"><?= number_to_currency($item['harga'], 'IDR') ?></p>
                <small class="text-muted mb-3">Stok: <?= $item['jumlah'] ?></small>
                <button
                  type="button"
                  class="btn btn-primary btn-sm mt-auto rounded-pill btn-beli"
                  data-id="<?= $item['id'] ?>"
                  data-nama="<?= esc($item['nama']) ?>"
                  data-harga="<?= $item['harga'] ?>"
                  data-foto="<?= esc($item['foto']) ?>">
                  <i class="bi bi-cart-plus me-1"></i> Beli
                </button>
              </div>
            </div>
          </div>
        <?php endforeach ?>
      </div>
    </div>

    <!-- ====== Sidebar Keranjang Mini ====== -->
    <div class="col-lg-3">
      <div class="card border-0 shadow-sm sticky-top" style="top:80px; border-radius:14px;">
        <div class="card-body text-center py-4">
          <div class="position-relative d-inline-block mb-2">
            <i class="bi bi-cart3 text-primary" style="font-size:3rem;"></i>
            <span id="cart-badge"
                  class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                  style="font-size:12px; <?= ($cart_count == 0) ? 'display:none' : '' ?>">
              <?= $cart_count ?>
            </span>
          </div>
          <h6 class="fw-bold mb-1">Keranjang Saya</h6>
          <p class="text-muted mb-3">
            <span id="cart-count-text"><?= $cart_count ?></span> item ditambahkan
          </p>
          <a href="<?= base_url('keranjang') ?>" class="btn btn-outline-primary btn-sm w-100">
            <i class="bi bi-eye me-1"></i> Lihat Keranjang
          </a>
          <?php if ($cart_count > 0) : ?>
          <a href="<?= base_url('checkout') ?>" class="btn btn-success btn-sm w-100 mt-2">
            <i class="bi bi-credit-card me-1"></i> Checkout
          </a>
          <?php else : ?>
          <a href="<?= base_url('checkout') ?>"
             id="btn-checkout-sidebar"
             class="btn btn-success btn-sm w-100 mt-2"
             style="display:none;">
            <i class="bi bi-credit-card me-1"></i> Checkout
          </a>
          <?php endif ?>
        </div>
      </div>
    </div>

  </div>
</section>

<style>
.product-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 24px rgba(0,0,0,.13) !important;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
  // ===== CSRF: baca dari meta tag =====
  function getCsrfName()  { return document.querySelector('meta[name="csrf-token-name"]').content; }
  function getCsrfValue() { return document.querySelector('meta[name="csrf-token-value"]').content; }
  function setCsrfValue(v){ document.querySelector('meta[name="csrf-token-value"]').content = v; }

  // ===== Toast =====
  const toastEl = document.getElementById('cart-toast');
  const bsToast = new bootstrap.Toast(toastEl, { delay: 3000 });

  function showToast(message, success = true) {
    toastEl.className = 'toast align-items-center text-white border-0 shadow-lg ' + (success ? 'bg-success' : 'bg-danger');
    document.getElementById('toast-icon').className = 'bi fs-5 ' + (success ? 'bi-cart-check-fill' : 'bi-x-circle-fill');
    document.getElementById('toast-message').textContent = message;
    bsToast.show();
  }

  // ===== Update badge & counter di sidebar =====
  let cartCount = <?= $cart_count ?>;

  function updateCartUI(newCount) {
    cartCount = newCount;
    const badge     = document.getElementById('cart-badge');
    const countText = document.getElementById('cart-count-text');
    const btnCheckout = document.getElementById('btn-checkout-sidebar');

    countText.textContent = cartCount;
    badge.textContent = cartCount;
    badge.style.display = cartCount > 0 ? '' : 'none';
    if (btnCheckout) btnCheckout.style.display = cartCount > 0 ? '' : 'none';
  }

  // ===== Tombol Beli — AJAX =====
  document.querySelectorAll('.btn-beli').forEach(function(btn) {
    btn.addEventListener('click', function() {
      const btnEl = this;

      // Animasi loading
      btnEl.disabled = true;
      btnEl.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Menambahkan...';

      // Siapkan form data dengan CSRF
      const formData = new FormData();
      formData.append('id',           btnEl.dataset.id);
      formData.append('nama',         btnEl.dataset.nama);
      formData.append('harga',        btnEl.dataset.harga);
      formData.append('foto',         btnEl.dataset.foto);
      formData.append(getCsrfName(),  getCsrfValue());

      fetch('<?= base_url('keranjang') ?>', {
        method: 'POST',
        body:   formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      })
      .then(function(res) {
        // Cek apakah response bisa di-parse sebagai JSON
        const contentType = res.headers.get('content-type');
        if (contentType && contentType.includes('application/json')) {
          return res.json();
        }
        // Kalau bukan JSON (misal redirect HTML), lempar error
        throw new Error('Response bukan JSON. Kemungkinan CSRF gagal atau belum login.');
      })
      .then(function(json) {
        if (json.success) {
          // Perbarui CSRF token untuk request berikutnya
          if (json[getCsrfName()]) {
            setCsrfValue(json[getCsrfName()]);
          }
          updateCartUI(json.total_items);
          showToast(json.message, true);
        } else {
          showToast('Gagal menambahkan produk.', false);
        }
      })
      .catch(function(err) {
        console.error('Error:', err);
        showToast('Gagal: ' + err.message, false);
      })
      .finally(function() {
        btnEl.disabled = false;
        btnEl.innerHTML = '<i class="bi bi-cart-plus me-1"></i> Beli';
      });
    });
  });
});
</script>

<?php $this->endSection(); ?>

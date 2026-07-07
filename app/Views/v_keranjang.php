<?php
$this->extend('layouts/main');
$this->section('content');
?>

<!-- ======= Page Title ======= -->
<div class="pagetitle">
  <h1>Keranjang Belanja</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?= base_url('/'); ?>">Home</a></li>
      <li class="breadcrumb-item active">Keranjang</li>
    </ol>
  </nav>
</div><!-- End Page Title -->

<!-- Flash Messages -->
<?php if (session()->getFlashData('success')) : ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= session()->getFlashData('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
<?php if (session()->getFlashData('error')) : ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= session()->getFlashData('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<!-- ======= Keranjang Section ======= -->
<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Keranjang Belanja <span>| <?= count($items) ?> Item</span></h5>

          <?php if (empty($items)) : ?>
            <div class="alert alert-info text-center py-4">
              <i class="bi bi-cart-x fs-1 d-block mb-2"></i>
              <strong>Keranjang Anda kosong</strong>
              <p class="mb-2">Belum ada produk yang ditambahkan.</p>
              <a href="<?= base_url('/') ?>" class="btn btn-primary">
                <i class="bi bi-shop me-1"></i> Mulai Belanja
              </a>
            </div>
          <?php else : ?>

            <!-- Form Update Keranjang -->
            <?php echo form_open('keranjang/edit') ?>
            <div class="table-responsive">
              <table class="table table-hover align-middle">
                <thead class="table-light">
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col">Produk</th>
                    <th scope="col">Foto</th>
                    <th scope="col">Harga</th>
                    <th scope="col">Jumlah</th>
                    <th scope="col">Subtotal</th>
                    <th scope="col">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $i = 1;
                  foreach ($items as $item) : ?>
                    <tr>
                      <td><?= $i ?></td>
                      <td><strong><?= esc($item['name']) ?></strong></td>
                      <td>
                        <img src="<?= base_url('img/' . $item['options']['foto']) ?>"
                             alt="<?= esc($item['name']) ?>"
                             width="70px"
                             class="rounded shadow-sm">
                      </td>
                      <td><?= number_to_currency($item['price'], 'IDR') ?></td>
                      <td>
                        <input type="number"
                               min="1"
                               name="qty<?= $i ?>"
                               class="form-control"
                               style="width: 80px;"
                               value="<?= $item['qty'] ?>">
                      </td>
                      <td><strong><?= number_to_currency($item['subtotal'], 'IDR') ?></strong></td>
                      <td>
                        <a href="<?= base_url('keranjang/delete/' . $item['rowid']) ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Hapus produk ini dari keranjang?')">
                          <i class="bi bi-trash"></i>
                        </a>
                      </td>
                    </tr>
                  <?php $i++; endforeach; ?>
                </tbody>
              </table>
            </div>

            <!-- Total & Aksi -->
            <div class="row mt-3">
              <div class="col-md-6">
                <div class="alert alert-secondary">
                  <i class="bi bi-bag-check me-2"></i>
                  <strong>Total Harga: <?= number_to_currency($total, 'IDR') ?></strong>
                  <small class="d-block text-muted mt-1">*Belum termasuk PPN, biaya admin, dan ongkir</small>
                </div>
              </div>
              <div class="col-md-6 d-flex align-items-center justify-content-end gap-2">
                <button type="submit" class="btn btn-outline-secondary">
                  <i class="bi bi-arrow-clockwise me-1"></i> Perbarui Keranjang
                </button>
                <a class="btn btn-outline-danger" href="<?= base_url('keranjang/clear') ?>"
                   onclick="return confirm('Yakin ingin mengosongkan keranjang?')">
                  <i class="bi bi-trash me-1"></i> Kosongkan
                </a>
                <a class="btn btn-primary btn-lg" href="<?= base_url('checkout') ?>">
                  <i class="bi bi-credit-card me-1"></i> Checkout
                </a>
              </div>
            </div>

            <?php echo form_close() ?>

          <?php endif; ?>

        </div>
      </div>
    </div>
  </div>
</section><!-- End Keranjang Section -->

<?php $this->endSection(); ?>

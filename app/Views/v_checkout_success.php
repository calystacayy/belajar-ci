<?php
$this->extend('layouts/main');
$this->section('content');
?>

<!-- ======= Page Title ======= -->
<div class="pagetitle">
  <h1>Pesanan Berhasil</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
      <li class="breadcrumb-item active">Pesanan Berhasil</li>
    </ol>
  </nav>
</div><!-- End Page Title -->

<!-- ======= Success Section ======= -->
<section class="section">
  <div class="row justify-content-center">
    <div class="col-lg-8">

      <!-- Success Card -->
      <div class="card text-center mb-4">
        <div class="card-body py-5">
          <div class="mb-3">
            <i class="bi bi-check-circle-fill text-success" style="font-size: 5rem;"></i>
          </div>
          <h2 class="fw-bold text-success mb-2">Pesanan Berhasil Dibuat!</h2>
          <p class="text-muted mb-4">
            Terima kasih telah berbelanja. Pesanan Anda telah kami terima dan sedang diproses.
          </p>
          <div class="badge bg-light text-dark fs-6 border px-4 py-2">
            <i class="bi bi-hash me-1"></i>
            ID Transaksi: <strong>#<?= str_pad($data['transaction_id'], 6, '0', STR_PAD_LEFT) ?></strong>
          </div>
        </div>
      </div>

      <!-- Rincian Biaya -->
      <div class="card mb-4">
        <div class="card-body">
          <h5 class="card-title"><i class="bi bi-receipt me-2"></i>Rincian Pembayaran</h5>

          <div class="table-responsive">
            <table class="table table-bordered">
              <tbody>

                <tr>
                  <td class="text-muted" width="50%">Total Harga Pembelian</td>
                  <td class="text-end fw-semibold">
                    <?= number_to_currency($data['total_harga'], 'IDR') ?>
                  </td>
                </tr>

                <?php if ($data['diskon_kupon'] > 0) : ?>
                <tr class="table-success">
                  <td class="text-success">
                    <i class="bi bi-tag me-1"></i>
                    Diskon Kupon
                    <?php if ($data['kupon_code']) : ?>
                      <span class="badge bg-success ms-1"><?= esc($data['kupon_code']) ?></span>
                    <?php endif; ?>
                  </td>
                  <td class="text-end fw-semibold text-success">
                    - <?= number_to_currency($data['diskon_kupon'], 'IDR') ?>
                  </td>
                </tr>
                <?php else : ?>
                <tr>
                  <td class="text-muted">
                    <i class="bi bi-tag me-1"></i>Diskon Kupon
                  </td>
                  <td class="text-end text-muted">Rp 0</td>
                </tr>
                <?php endif; ?>

                <tr class="table-danger">
                  <td>
                    <i class="bi bi-percent me-1"></i>PPN (12%)
                    <small class="d-block text-muted" style="font-size:11px">dari total harga pembelian</small>
                  </td>
                  <td class="text-end fw-semibold text-danger">
                    + <?= number_to_currency($data['ppn'], 'IDR') ?>
                  </td>
                </tr>

                <tr class="table-warning">
                  <td>
                    <i class="bi bi-bank me-1"></i>Biaya Admin
                    <small class="d-block text-muted" style="font-size:11px">
                      <?php
                      $total = $data['total_harga'];
                      if ($total <= 15000000) echo 'Tarif 0.5% (total ≤ Rp 15.000.000)';
                      elseif ($total <= 35000000) echo 'Tarif 0.7% (Rp 15.000.001 - Rp 35.000.000)';
                      else echo 'Tarif 0.9% (total > Rp 35.000.000)';
                      ?>
                    </small>
                  </td>
                  <td class="text-end fw-semibold text-warning">
                    + <?= number_to_currency($data['biaya_admin'], 'IDR') ?>
                  </td>
                </tr>

                <tr>
                  <td class="text-muted">
                    <i class="bi bi-truck me-1"></i>Ongkos Kirim
                  </td>
                  <td class="text-end fw-semibold">
                    + <?= number_to_currency($data['ongkir'], 'IDR') ?>
                  </td>
                </tr>

                <tr class="table-primary">
                  <td class="fw-bold fs-5">
                    <i class="bi bi-wallet2 me-1"></i>Grand Total
                  </td>
                  <td class="text-end fw-bold fs-5 text-primary">
                    <?= number_to_currency($data['grand_total'], 'IDR') ?>
                  </td>
                </tr>

              </tbody>
            </table>
          </div>

          <!-- Rumus Grand Total -->
          <div class="alert alert-info mt-3 mb-0">
            <small>
              <strong><i class="bi bi-calculator me-1"></i>Cara Hitung:</strong><br>
              Grand Total = Total Harga
              <?= $data['diskon_kupon'] > 0 ? ' - Diskon Kupon (' . esc($data['kupon_code']) . ')' : '' ?>
              + PPN (12%)
              + Biaya Admin
              + Ongkos Kirim<br>
              = <?= number_to_currency($data['total_harga'], 'IDR') ?>
              <?= $data['diskon_kupon'] > 0 ? ' - ' . number_to_currency($data['diskon_kupon'], 'IDR') : '' ?>
              + <?= number_to_currency($data['ppn'], 'IDR') ?>
              + <?= number_to_currency($data['biaya_admin'], 'IDR') ?>
              + <?= number_to_currency($data['ongkir'], 'IDR') ?>
              = <strong><?= number_to_currency($data['grand_total'], 'IDR') ?></strong>
            </small>
          </div>

        </div>
      </div>

      <!-- Info Pengiriman -->
      <div class="card mb-4">
        <div class="card-body">
          <h5 class="card-title"><i class="bi bi-geo-alt me-2"></i>Alamat Pengiriman</h5>
          <p class="mb-0"><?= nl2br(esc($data['alamat'])) ?></p>
        </div>
      </div>

      <!-- Tombol Aksi -->
      <div class="d-flex gap-2 justify-content-center">
        <a href="<?= base_url('/') ?>" class="btn btn-primary btn-lg">
          <i class="bi bi-shop me-1"></i> Lanjut Belanja
        </a>
        <a href="<?= base_url('/') ?>" class="btn btn-outline-secondary btn-lg">
          <i class="bi bi-house me-1"></i> Kembali ke Home
        </a>
      </div>

    </div>
  </div>
</section><!-- End Success Section -->

<?php $this->endSection(); ?>

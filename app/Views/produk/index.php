<?php
$this->extend('layouts/main');
$this->section('content');
?>

<!-- ======= Page Title ======= -->
<div class="pagetitle">
  <h1>Data Produk</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?= base_url('/'); ?>">Home</a></li>
      <li class="breadcrumb-item active">Produk</li>
    </ol>
  </nav>
</div><!-- End Page Title -->

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      
      <!-- Flash Messages -->
      <?php if (session()->getFlashData('success')) : ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-1"></i>
            <?= session()->getFlashData('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>
      <?php if (session()->getFlashData('failed')) : ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-octagon me-1"></i>
            <?= session()->getFlashData('failed') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>

      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Daftar Produk</h5>

          <div class="mb-4">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
              <i class="bi bi-plus-circle me-1"></i> Tambah Data
            </button>
            <a class="btn btn-success" target="_blank" href="<?= base_url('produk/download') ?>">
              <i class="bi bi-file-earmark-pdf me-1"></i> Download Data
            </a>
          </div>

          <div class="table-responsive">
            <table class="table table-hover datatable align-middle">
              <thead class="table-light">
                  <tr>
                      <th scope="col">#</th>
                      <th scope="col">Nama</th>
                      <th scope="col">Harga</th>
                      <th scope="col">Jumlah</th>
                      <th scope="col">Foto</th>
                      <th scope="col" class="text-center">Aksi</th>
                  </tr>
              </thead>
              <tbody>
                  <?php foreach ($products as $index => $produk) : ?>
                      <tr>
                          <th scope="row"><?php echo $index + 1 ?></th>
                          <td><strong><?php echo esc($produk['nama']) ?></strong></td>
                          <td><?php echo number_to_currency($produk['harga'], 'IDR') ?></td>
                          <td><?php echo $produk['jumlah'] ?></td>
                          <td>
                              <?php if ($produk['foto'] != '' && file_exists("img/" . $produk['foto'])) : ?>
                                  <img src="<?php echo base_url('img/' . $produk['foto']) ?>" width="80" class="rounded shadow-sm">
                              <?php else : ?>
                                  <span class="text-muted fst-italic">Tidak ada foto</span>
                              <?php endif; ?>
                          </td>
                          <td class="text-center">
                            <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal-<?= $produk['id'] ?>">
                              <i class="bi bi-pencil-square"></i> Ubah
                            </button>
                            <a href="<?= base_url('produk/delete/' . $produk['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus produk ini?')">
                              <i class="bi bi-trash"></i> Hapus
                            </a>
                          </td>
                      </tr>
                  <?php endforeach ?>
              </tbody>
            </table>
          </div>
          <!-- End Table -->

        </div>
      </div>

    </div>
  </div>
</section>

<!-- Include Modals -->
<?= $this->include('produk/modal_add') ?>
<?= $this->include('produk/modal_edit') ?>

<?= $this->endSection() ?>
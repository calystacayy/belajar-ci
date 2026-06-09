<?php
$this->extend('layouts/main');
$this->section('content');
?>
<?php
if (session()->getFlashData('success')) {
?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= session()->getFlashData('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php
}
?>
<div class="pagetitle">
  <h1>Home</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?= base_url('/'); ?>">Dashboard</a></li>
      <li class="breadcrumb-item active">Home</li>
    </ol>
  </nav>
</div><!-- End Page Title -->

<section class="section">
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="row">
                    <?php foreach ($products as $key => $item) : ?>
                        <div class="col-lg-6">
                            <?= form_open('keranjang') ?>
                                <?php
                                echo form_hidden('id', $item['id']);
                                echo form_hidden('nama', $item['nama']);
                                echo form_hidden('harga', $item['harga']);
                                echo form_hidden('foto', $item['foto']);
                                ?>

                            <div class="card">
                                <div class="card-body">
                                    <img src="<?= base_url() . "img/" . $item['foto'] ?>" alt="..." width="50%">
                                    <h5 class="card-title">
                                        <?= $item['nama'] ?><br>
                                        <?= $item['harga'] ?><?php echo number_to_currency($item['harga'], 'IDR') ?>
                                    </h5>
                                    <button type="submit" class="btn btn-info rounded-pill">Beli</button>
                                </div>
                            </div>

                            <?= form_close() ?>
                        </div>
                    <?php endforeach ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php $this->endSection(); ?>

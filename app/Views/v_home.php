<?php
$this->extend('layouts/main');
$this->section('content');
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
                            <div class="card">
                                <div class="card-body">
                                    <img src="<?= base_url() . "img/" . $item['foto'] ?>" alt="..." width="50%">
                                    <h5 class="card-title">
                                        <?= $item['nama'] ?><br>
                                        <?= $item['harga'] ?>
                                    </h5>
                                </div>
                            </div>
                        </div>
                    <?php endforeach ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php $this->endSection(); ?>

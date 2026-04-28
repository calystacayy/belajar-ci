<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title><?= $title ?? 'NiceAdmin - Dashboard'; ?></title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- ======= Favicons ======= -->
  <link href="<?= base_url('assets/img/favicon.png'); ?>" rel="icon">
  <link href="<?= base_url('assets/img/apple-touch-icon.png'); ?>" rel="apple-touch-icon">
  <!-- End Favicons -->

  <!-- ======= Google Fonts ======= -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">
  <!-- End Google Fonts -->

  <!-- ======= Vendor CSS Files ======= -->
  <link href="<?= base_url('assets/vendor/bootstrap/css/bootstrap.min.css'); ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/bootstrap-icons/bootstrap-icons.css'); ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/boxicons/css/boxicons.min.css'); ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/quill/quill.snow.css'); ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/quill/quill.bubble.css'); ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/remixicon/remixicon.css'); ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/simple-datatables/style.css'); ?>" rel="stylesheet">
  <!-- End Vendor CSS Files -->

  <!-- ======= Template Main CSS File ======= -->
  <link href="<?= base_url('assets/css/style.css'); ?>" rel="stylesheet">
  <!-- End Template Main CSS File -->

  <!-- ======= Additional CSS ======= -->
  <?= isset($additionalCSS) ? $additionalCSS : ''; ?>
  <!-- End Additional CSS -->
</head>

<body>

  <!-- ======= Header ======= -->
  <?= view('partials/header'); ?>
  <!-- End Header -->

  <!-- ======= Sidebar ======= -->
  <?= view('partials/sidebar'); ?>
  <!-- End Sidebar -->

  <!-- ======= Main Content ======= -->
  <main id="main" class="main">
    <?= $this->renderSection('content'); ?>
  </main><!-- End #main -->
  <!-- End Main Content -->

  <!-- ======= Footer ======= -->
  <?= view('partials/footer'); ?>

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- ======= Vendor JS Files ======= -->
  <script src="<?= base_url('assets/vendor/apexcharts/apexcharts.min.js'); ?>"></script>
  <script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>
  <script src="<?= base_url('assets/vendor/chart.js/chart.umd.js'); ?>"></script>
  <script src="<?= base_url('assets/vendor/echarts/echarts.min.js'); ?>"></script>
  <script src="<?= base_url('assets/vendor/quill/quill.min.js'); ?>"></script>
  <script src="<?= base_url('assets/vendor/simple-datatables/simple-datatables.js'); ?>"></script>
  <script src="<?= base_url('assets/vendor/tinymce/tinymce.min.js'); ?>"></script>
  <script src="<?= base_url('assets/vendor/php-email-form/validate.js'); ?>"></script>
  <!-- End Vendor JS Files -->

  <!-- ======= Template Main JS File ======= -->
  <script src="<?= base_url('assets/js/main.js'); ?>"></script>
  <!-- End Template Main JS File -->

  <!-- ======= Additional JS ======= -->
  <?= isset($additionalJS) ? $additionalJS : ''; ?>
  <!-- End Additional JS -->

</body>

</html>

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title ?? 'Dashboard') ?> | Portal Mahasiswa</title>

  <!-- Font -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
  <!-- Aset AdminLTE (lokal): OverlayScrollbars, Bootstrap Icons, AdminLTE + Bootstrap 5 -->
  <link rel="stylesheet" href="<?= base_url('assets/vendor/overlayscrollbars/css/overlayscrollbars.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap-icons/bootstrap-icons.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/adminlte.min.css') ?>">
  <!-- Tema ungu kustom (menimpa warna & tampilan bawaan AdminLTE) -->
  <link rel="stylesheet" href="<?= base_url('assets/css/tema-ungu.css') ?>">
  <?= $this->renderSection('styles') ?>
</head>

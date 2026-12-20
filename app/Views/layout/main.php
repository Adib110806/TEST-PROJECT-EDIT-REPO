<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<?= $this->include('layout/header') ?>

<body class="layout-fixed sidebar-expand-lg">
<div class="app-wrapper">

  <?= $this->include('layout/topbar') ?>
  <?= $this->include('layout/sidebar') ?>

  <main class="app-main">
    <div class="app-content-header">
      <div class="container-fluid">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-2">
          <div>
            <p class="eyebrow mb-1">Portal Mahasiswa</p>
            <h3 class="page-title mb-0"><?= esc($page_heading ?? 'Dashboard') ?></h3>
          </div>
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
              <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Beranda</a></li>
              <li class="breadcrumb-item active" aria-current="page"><?= esc($page_heading ?? 'Dashboard') ?></li>
            </ol>
          </nav>
        </div>
      </div>
    </div>

    <div class="app-content">
      <div class="container-fluid">
        <?php if (isset($dari_db) && ! $dari_db): ?>
          <div class="alert alert-ungu d-flex align-items-start gap-2" role="alert">
            <i class="bi bi-database-exclamation fs-5"></i>
            <div>
              <strong>Database belum terhubung.</strong>
              Halaman memakai data contoh. Import <code>sql/db_ci4_ipul.sql</code> lewat phpMyAdmin agar data tampil dari database.
            </div>
          </div>
        <?php endif; ?>

        <!-- Isi halaman (diisi oleh view yang meng-extend layout ini) -->
        <?= $this->renderSection('content') ?>
      </div>
    </div>
  </main>

  <?= $this->include('layout/footer') ?>

</div>
</body>
</html>

<!-- Topbar: tombol menu, sapaan, profil user -->
<?php $inisial = strtoupper(mb_substr($mahasiswa['nama'], 0, 1)); ?>
<nav class="app-header navbar navbar-expand topbar-ungu">
  <div class="container-fluid">
    <ul class="navbar-nav align-items-center">
      <li class="nav-item">
        <a class="nav-link btn-toggle" data-lte-toggle="sidebar" href="#" role="button" aria-label="Buka/tutup menu">
          <i class="bi bi-layout-sidebar-inset"></i>
        </a>
      </li>
      <li class="nav-item d-none d-md-block ms-2">
        <span class="sapaan">Halo, <strong><?= esc($mahasiswa['nama']) ?></strong> <span class="wave">👋</span></span>
      </li>
    </ul>

    <ul class="navbar-nav ms-auto align-items-center gap-1">
      <li class="nav-item d-none d-sm-block">
        <span class="chip-tanggal"><i class="bi bi-calendar3"></i> <?= date('d M Y') ?></span>
      </li>
      <li class="nav-item dropdown user-menu">
        <a href="#" class="nav-link d-flex align-items-center gap-2" data-bs-toggle="dropdown" aria-expanded="false">
          <span class="avatar-ungu avatar-sm"><?= esc($inisial) ?></span>
          <span class="d-none d-md-inline lh-sm text-start">
            <span class="d-block fw-semibold"><?= esc($mahasiswa['nama']) ?></span>
            <small class="text-secondary">NIM <?= esc($mahasiswa['nim']) ?></small>
          </span>
          <i class="bi bi-chevron-down small"></i>
        </a>
        <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2">
          <li class="px-3 py-2">
            <div class="fw-semibold"><?= esc($mahasiswa['nama']) ?></div>
            <small class="text-secondary"><?= esc($mahasiswa['prodi']) ?></small>
          </li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item rounded" href="<?= base_url('profil') ?>"><i class="bi bi-person-circle me-2"></i>Profil Saya</a></li>
          <li><a class="dropdown-item rounded" href="<?= base_url('/') ?>"><i class="bi bi-grid-1x2 me-2"></i>Dashboard</a></li>
        </ul>
      </li>
    </ul>
  </div>
</nav>

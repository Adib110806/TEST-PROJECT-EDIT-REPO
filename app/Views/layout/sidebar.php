<!-- Sidebar: menu navigasi samping -->
<aside class="app-sidebar sidebar-ungu" data-bs-theme="dark">
  <div class="sidebar-brand">
    <a href="<?= base_url('/') ?>" class="brand-link">
      <span class="brand-logo"><i class="bi bi-mortarboard-fill"></i></span>
      <span class="brand-text">Portal<b>Mhs</b></span>
    </a>
  </div>

  <div class="sidebar-wrapper">
    <nav class="mt-3">
      <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation" aria-label="Menu utama" data-accordion="false">
        <li class="nav-header">NAVIGASI</li>
        <li class="nav-item">
          <a href="<?= base_url('/') ?>" class="nav-link <?= ($active_menu ?? '') === 'dashboard' ? 'active' : '' ?>">
            <i class="nav-icon bi bi-grid-1x2-fill"></i>
            <p>Dashboard</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?= base_url('profil') ?>" class="nav-link <?= ($active_menu ?? '') === 'profil' ? 'active' : '' ?>">
            <i class="nav-icon bi bi-person-badge-fill"></i>
            <p>Profil Mahasiswa</p>
          </a>
        </li>
      </ul>
    </nav>
  </div>

  <div class="sidebar-card d-none d-lg-block">
    <i class="bi bi-stars"></i>
    <div class="small fw-semibold"><?= esc($mahasiswa['prodi']) ?></div>
    <div class="small opacity-75">Semester <?= esc($mahasiswa['semester']) ?></div>
  </div>
</aside>

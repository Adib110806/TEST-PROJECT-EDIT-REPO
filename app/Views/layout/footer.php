<!-- Footer: copyright + pemanggilan JS -->
<footer class="app-footer footer-ungu">
  <div class="float-end d-none d-sm-inline text-secondary">Dibangun dengan CodeIgniter <?= \CodeIgniter\CodeIgniter::CI_VERSION ?></div>
  <span>&copy; <?= date('Y') ?> <strong>Portal Mahasiswa</strong> &middot; <?= esc($mahasiswa['nama']) ?>. Hak cipta dilindungi.</span>
</footer>

<!-- JavaScript -->
<script src="<?= base_url('assets/vendor/overlayscrollbars/js/overlayscrollbars.browser.es6.min.js') ?>"></script>
<script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/js/adminlte.min.js') ?>"></script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    var sidebarWrapper = document.querySelector('.sidebar-wrapper');
    if (sidebarWrapper && typeof OverlayScrollbarsGlobal !== 'undefined' && OverlayScrollbarsGlobal.OverlayScrollbars) {
      OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
        scrollbars: { theme: 'os-theme-light', autoHide: 'leave', clickScroll: true }
      });
    }
  });
</script>
<?= $this->renderSection('scripts') ?>

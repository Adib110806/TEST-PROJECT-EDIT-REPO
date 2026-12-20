<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php $inisial = strtoupper(mb_substr($mahasiswa['nama'], 0, 1)); ?>

<div class="row g-4">
  <!-- Kartu identitas -->
  <div class="col-lg-4">
    <div class="card card-ungu profil-card text-center">
      <div class="profil-cover"></div>
      <div class="card-body pt-0">
        <div class="avatar-ungu avatar-xl mx-auto"><?= esc($inisial) ?></div>
        <h3 class="fs-4 fw-bold mt-3 mb-1"><?= esc($mahasiswa['nama']) ?></h3>
        <p class="text-secondary mb-3">NIM <?= esc($mahasiswa['nim']) ?></p>
        <span class="badge-soft"><?= esc($mahasiswa['prodi']) ?></span>

        <div class="row g-2 mt-4">
          <div class="col-6"><div class="mini-stat"><b><?= esc($mahasiswa['semester']) ?></b><span>Semester</span></div></div>
          <div class="col-6"><div class="mini-stat"><b><?= esc($mahasiswa['ipk']) ?></b><span>IPK</span></div></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Biodata -->
  <div class="col-lg-8">
    <div class="card card-ungu h-100">
      <div class="card-header"><h3 class="card-title mb-0"><i class="bi bi-person-lines-fill me-2"></i>Biodata Akademik</h3></div>
      <div class="card-body">
        <dl class="biodata">
          <div><dt><i class="bi bi-person"></i> Nama Lengkap</dt><dd><?= esc($mahasiswa['nama']) ?></dd></div>
          <div><dt><i class="bi bi-hash"></i> NIM</dt><dd><?= esc($mahasiswa['nim']) ?></dd></div>
          <div><dt><i class="bi bi-braces"></i> Program Studi</dt><dd><?= esc($mahasiswa['prodi']) ?></dd></div>
          <div><dt><i class="bi bi-bar-chart-steps"></i> Semester</dt><dd><?= esc($mahasiswa['semester']) ?></dd></div>
          <div><dt><i class="bi bi-building"></i> Institusi</dt><dd><?= esc($mahasiswa['instansi']) ?></dd></div>
          <div><dt><i class="bi bi-envelope"></i> Email</dt><dd><?= esc($mahasiswa['email']) ?></dd></div>
          <div><dt><i class="bi bi-geo-alt"></i> Domisili</dt><dd><?= esc($mahasiswa['kota']) ?></dd></div>
        </dl>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

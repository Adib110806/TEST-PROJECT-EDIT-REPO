<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$kotak = [
    ['nilai' => $ringkasan['mata_kuliah'],   'label' => 'Mata Kuliah',   'icon' => 'bi-journal-bookmark-fill', 'tone' => 't1'],
    ['nilai' => $ringkasan['sks_aktif'],     'label' => 'Total SKS',     'icon' => 'bi-layers-fill',           'tone' => 't2'],
    ['nilai' => $ringkasan['tugas_selesai'], 'label' => 'Tugas Selesai', 'icon' => 'bi-check2-circle',         'tone' => 't3'],
    ['nilai' => $ringkasan['ipk'],           'label' => 'IPK Sementara', 'icon' => 'bi-trophy-fill',           'tone' => 't4'],
];
$inisial = strtoupper(mb_substr($mahasiswa['nama'], 0, 1));
?>

<!-- Hero -->
<section class="hero-ungu mb-4">
  <div class="hero-text">
    <span class="badge-soft">Semester <?= esc($mahasiswa['semester']) ?> &middot; <?= esc($mahasiswa['prodi']) ?></span>
    <h2 class="mt-3 mb-2">Selamat datang, <?= esc($mahasiswa['nama']) ?>!</h2>
    <p class="mb-3">Pantau jadwal kuliah dan perkembangan studimu di satu tempat.
      NIM <strong><?= esc($mahasiswa['nim']) ?></strong> &middot; <?= esc($mahasiswa['instansi']) ?>.</p>
    <a href="<?= base_url('profil') ?>" class="btn btn-light btn-pill">Lihat Profil <i class="bi bi-arrow-right ms-1"></i></a>
  </div>
  <div class="hero-avatar d-none d-md-flex"><?= esc($inisial) ?></div>
</section>

<!-- Ringkasan -->
<div class="row g-3 mb-4">
  <?php foreach ($kotak as $k): ?>
    <div class="col-xl-3 col-sm-6">
      <div class="stat-card <?= $k['tone'] ?>">
        <div class="stat-icon"><i class="bi <?= $k['icon'] ?>"></i></div>
        <div>
          <div class="stat-value"><?= esc($k['nilai']) ?></div>
          <div class="stat-label"><?= esc($k['label']) ?></div>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<!-- Jadwal -->
<div class="card card-ungu">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h3 class="card-title mb-0"><i class="bi bi-calendar-week me-2"></i>Jadwal Kuliah Pekan Ini</h3>
    <span class="badge-soft"><?= count($jadwal) ?> mata kuliah</span>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-ungu align-middle mb-0">
        <thead>
          <tr><th>Mata Kuliah</th><th>Hari</th><th>Jam</th><th>Ruang</th><th class="text-center">SKS</th></tr>
        </thead>
        <tbody>
          <?php foreach ($jadwal as $j): ?>
            <tr>
              <td class="fw-semibold"><?= esc($j['mata_kuliah']) ?></td>
              <td><span class="pill-hari"><?= esc($j['hari']) ?></span></td>
              <td class="text-nowrap"><?= esc(substr($j['jam_mulai'], 0, 5)) ?> &ndash; <?= esc(substr($j['jam_selesai'], 0, 5)) ?></td>
              <td><?= esc($j['ruang']) ?></td>
              <td class="text-center"><?= esc($j['sks']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

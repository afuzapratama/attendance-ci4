<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<?php if (session()->getFlashdata('success')): ?>
  <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" action="/settings/save" class="card">
  <?= csrf_field() ?>
  <div class="card-body">
    <div class="mb-3">
      <label class="form-label">Nama Sekolah</label>
      <input name="school_name" class="form-control" value="<?= esc($school_name) ?>">
    </div>

    <div class="mb-3">
      <label class="form-label">Logo Sekolah (opsional)</label>
      <input type="file" name="school_logo" class="form-control" accept="image/*">
      <?php if ($school_logo): ?>
        <div class="mt-2">
          <small class="text-muted d-block">Saat ini:</small>
          <?php if (!empty($school_logo)): ?>
            <img src="<?= base_url($school_logo) ?>" alt="Logo" style="max-height:60px">
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>

    <div class="row g-3">
      <div class="col-md-4">
        <label class="form-label">Format Tanggal</label>
        <select name="date_format" class="form-select">
          <option value="Y-m-d" <?= $date_format==='Y-m-d'?'selected':'' ?>>YYYY-MM-DD (2025-01-31)</option>
          <option value="d/m/Y" <?= $date_format==='d/m/Y'?'selected':'' ?>>DD/MM/YYYY (31/01/2025)</option>
        </select>
      </div>
    </div>

    <hr class="my-4">

    <h2 class="h6">Bobot Kehadiran</h2>
    <div class="row g-3">
      <div class="col-md-3">
        <label class="form-label">Hadir (H)</label>
        <input type="number" step="0.01" name="weight_h" class="form-control" value="<?= esc($weight_h) ?>">
      </div>
      <div class="col-md-3">
        <label class="form-label">Izin (I)</label>
        <input type="number" step="0.01" name="weight_i" class="form-control" value="<?= esc($weight_i) ?>">
      </div>
      <div class="col-md-3">
        <label class="form-label">Sakit (S)</label>
        <input type="number" step="0.01" name="weight_s" class="form-control" value="<?= esc($weight_s) ?>">
      </div>
      <div class="col-md-3">
        <label class="form-label">Alpa (A)</label>
        <input type="number" step="0.01" name="weight_a" class="form-control" value="<?= esc($weight_a) ?>">
      </div>
    </div>
  </div>
  <div class="card-footer d-flex gap-2">
    <button class="btn btn-primary">Simpan</button>
    <a class="btn btn-outline-secondary" href="/">Kembali</a>
  </div>
</form>
<?= $this->endSection() ?>

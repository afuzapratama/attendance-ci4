<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<h1 class="h4 mb-3">Tambah Kelas</h1>
<form method="post" action="/classes/store">
  <?= csrf_field() ?>
  <div class="mb-3">
    <label class="form-label">Nama Kelas</label>
    <input name="name" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Kode Kelas (unik, untuk CSV)</label>
    <input name="code" class="form-control" placeholder="mis. XI-TKJ-1">
    <small class="text-muted">Jika kosong, akan diisi otomatis (KLS001, KLS002, ...)</small>
  </div>
  <button class="btn btn-primary">Simpan</button>
  <a class="btn btn-secondary" href="/classes">Batal</a>
</form>
<?= $this->endSection() ?>

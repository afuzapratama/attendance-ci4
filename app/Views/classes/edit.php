<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<h1 class="h4 mb-3">Edit Kelas</h1>
<form method="post" action="/classes/<?= $class['id'] ?>/update">
  <?= csrf_field() ?>
  <div class="mb-3">
    <label class="form-label">Nama Kelas</label>
    <input name="name" class="form-control" required value="<?= esc($class['name']) ?>">
  </div>
  <div class="mb-3">
    <label class="form-label">Kode Kelas (unik)</label>
    <input name="code" class="form-control" value="<?= esc($class['code'] ?? '') ?>">
  </div>
  <button class="btn btn-primary">Update</button>
  <a class="btn btn-secondary" href="/classes">Batal</a>
</form>
<?= $this->endSection() ?>

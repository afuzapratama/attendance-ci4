<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<h1 class="h4 mb-3">Tambah Siswa</h1>
<form method="post" action="/students/store">
  <?= csrf_field() ?>
  <div class="mb-3">
    <label class="form-label">Nama</label>
    <input name="name" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">NIS</label>
    <input name="nis" class="form-control">
  </div>
  <div class="mb-3">
    <label class="form-label">Kelas</label>
    <select name="class_id" class="form-select" required>
      <option value="">- pilih -</option>
      <?php foreach ($classes as $c): ?>
        <option value="<?= $c['id'] ?>"><?= esc($c['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <button class="btn btn-primary">Simpan</button>
  <a class="btn btn-secondary" href="/students">Batal</a>
</form>
<?= $this->endSection() ?>

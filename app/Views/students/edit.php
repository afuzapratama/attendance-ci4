<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<h1 class="h4 mb-3">Edit Siswa</h1>
<form method="post" action="/students/<?= $student['id'] ?>/update">
  <?= csrf_field() ?>
  <div class="mb-3">
    <label class="form-label">Nama</label>
    <input name="name" class="form-control" required value="<?= esc($student['name']) ?>">
  </div>
  <div class="mb-3">
    <label class="form-label">NIS</label>
    <input name="nis" class="form-control" value="<?= esc($student['nis']) ?>">
  </div>
  <div class="mb-3">
    <label class="form-label">Kelas</label>
    <select name="class_id" class="form-select" required>
      <?php foreach ($classes as $c): ?>
        <option value="<?= $c['id'] ?>" <?= $student['class_id']==$c['id']?'selected':'' ?>><?= esc($c['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <button class="btn btn-primary">Update</button>
  <a class="btn btn-secondary" href="/students">Batal</a>
</form>
<?= $this->endSection() ?>

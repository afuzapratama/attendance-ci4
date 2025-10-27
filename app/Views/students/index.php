<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4 mb-0">Siswa</h1>
  <div>
    <a class="btn btn-outline-secondary me-2" href="/students/export<?= $selectedClassId ? '?class_id='.$selectedClassId : '' ?>">Export CSV</a>
    <a class="btn btn-primary" href="/students/create">Tambah Siswa</a>
  </div>
</div>

<div class="card mb-3">
  <div class="card-body">
    <form method="post" enctype="multipart/form-data" action="/students/import">
      <?= csrf_field() ?>
      <div class="row g-2 align-items-center">
        <div class="col-auto"><strong>Import CSV:</strong></div>
        <div class="col"><input class="form-control" type="file" name="csv" accept=".csv" required></div>
        <div class="col-auto"><button class="btn btn-success">Import</button></div>
      </div>
      <small class="text-muted d-block mt-2">Kolom: <code>name, nis, class_code</code> (utama) atau <code>class_id</code>. Nama otomatis HURUF BESAR.</small>
    </form>
  </div>
</div>

<div class="card mb-4"><div class="card-body">
  <form method="get" action="/students" class="row g-2">
    <div class="col-md-4">
      <label class="form-label">Silakan pilih kelas untuk menampilkan siswa</label>
      <select class="form-select" name="class_id" onchange="this.form.submit()" required>
        <option value="">- pilih kelas -</option>
        <?php foreach ($classes as $c): ?>
          <option value="<?= $c['id'] ?>" <?= $selectedClassId==$c['id']?'selected':'' ?>><?= esc($c['name']) ?> (<?= esc($c['code']) ?>)</option>
        <?php endforeach; ?>
      </select>
    </div>
  </form>
</div></div>

<?php if (!$selectedClassId): ?>
  <div class="alert alert-info">Pilih kelas untuk melihat daftar siswa.</div>
<?php else: ?>
<table class="table table-striped">
  <thead><tr><th>#</th><th>Nama</th><th>NIS</th><th>Kelas</th><th>Kode</th><th>Aksi</th></tr></thead>
  <tbody>
  <?php foreach ($students as $i => $s): ?>
    <tr>
      <td><?= $i+1 ?></td><td><?= esc($s['name']) ?></td><td><?= esc($s['nis']) ?></td>
      <td><?= esc($s['class_name']) ?></td><td><code><?= esc($s['class_code']) ?></code></td>
      <td><a class="btn btn-sm btn-warning" href="/students/<?= $s['id'] ?>/edit">Edit</a>
          <a class="btn btn-sm btn-danger" href="/students/<?= $s['id'] ?>/delete" onclick="return confirm('Hapus?')">Hapus</a></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>
<?= $this->endSection() ?>

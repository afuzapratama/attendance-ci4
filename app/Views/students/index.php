<?php $this->extend('layout'); ?>
<?php $this->section('content'); ?>


<div class="card mb-3">
  <div class="card-body">
    <div class="row g-3 align-items-end">
      <div class="col-md-4">
        <label class="form-label">Pilih Kelas untuk menampilkan data siswa</label>
        <select id="classSelect" class="form-select">
        <option value="">- pilih kelas -</option>
        <?php foreach ($classes as $c): ?>
          <option value="<?= $c['id'] ?>" <?= ($classId ?? null)==$c['id']?'selected':'' ?>>
            <?= esc($c['name']) ?> (<?= esc($c['code']) ?>)
          </option>
        <?php endforeach; ?>
      </select>
      </div>

      <div class="col-md-2">
        <label class="form-label d-block">&nbsp;</label>
        <a id="exportBtn" href="/students/export<?= ($classId?'?class_id='.$classId:'') ?>" class="btn btn-outline-secondary w-100">Export CSV</a>
      </div>

      <div class="col-md-3">
        <label class="form-label">Import CSV (format: name,nis,class_code)</label>
        <form id="importForm" enctype="multipart/form-data">
          <?= csrf_field() ?>
          <input type="file" name="csv" class="form-control">
        </form>
      </div>

      <div class="col-md-3">
        <label class="form-label d-block">&nbsp;</label>
        <button id="uploadBtn" class="btn btn-primary w-100">Upload</button>
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-body">
    
<div class="mb-3">
  <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#studentModal">Tambah Siswa</button>
</div>
    <div class="table-responsive">
      <table class="table table-sm table-striped align-middle">
      <thead>
        <tr>
          <th style="width:40px">#</th>
          <th>Nama</th>
          <th style="width:160px">NIS</th>
          <th style="width:160px">Kelas</th>
          <th style="width:160px">Kode</th>
          <th style="width:140px">Aksi</th>
        </tr>
      </thead>
        <tbody id="studentRows">
          <?= view('students/_rows_compact', ['students'=>$students]) ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal tambah siswa -->
<div class="modal fade" id="studentModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="studentForm" class="modal-content" action="/students/store" method="post">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Siswa</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <input type="hidden" name="id" id="student_id">
      <div class="modal-body">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label">Nama</label>
          <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">NIS</label>
          <input type="text" name="nis" class="form-control">
        </div>
        <div class="mb-3">
          <label class="form-label">Kelas</label>
          <select name="class_id" class="form-select" required>
            <option value="">- pilih kelas -</option>
            <?php foreach ($classes as $c): ?>
              <option value="<?= $c['id'] ?>"><?= esc($c['name']) ?> (<?= esc($c['code']) ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button id="studentSaveBtn" type="button" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

<script src="/assets/js/students.js"></script>
<?php $this->endSection(); ?>

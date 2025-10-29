<?php $this->extend('layout'); ?>
<?php $this->section('content'); ?>


<div class="card">
  <div class="card-body">
    <div class="mb-3">
      <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#subjectModal">Tambah Mapel</button>
    </div>
    <div class="table-responsive">
      <table class="table table-sm table-striped align-middle">
        <thead>
          <tr>
            <th style="width:30px">#</th>
            <th>Nama Mapel</th>
            <th>Kelas</th>
            <th style="width:100px">Aksi</th>
          </tr>
        </thead>
        <tbody id="subjectRows">
          <?= view('subjects/_rows_compact', ['rows' => $subjects]) ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal Add/Edit -->
<div class="modal fade" id="subjectModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="subjectForm" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="subjectModalTitle">Tambah Mapel</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <?= csrf_field() ?>
        <input type="hidden" id="subject_id">
        <div class="mb-3">
          <label class="form-label">Nama Mapel</label>
          <input type="text" id="subject_name" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Kelas</label>
          <select id="subject_classes" name="class_ids[]" class="form-select" size="6" multiple>
            <?php foreach ($classes as $c): ?>
              <option value="<?= $c['id'] ?>"><?= esc($c['name']) ?> (<?= esc($c['code']) ?>)</option>
            <?php endforeach; ?>
          </select>
          <small class="text-muted">Pilih satu atau beberapa kelas.</small>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button id="subjectSaveBtn" type="button" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

<script src="/assets/js/subjects.js"></script>
<?php $this->endSection(); ?>
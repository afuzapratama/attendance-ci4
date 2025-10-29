<?php $this->extend('layout'); ?>
<?php $this->section('content'); ?>

<div class="card">
  <div class="card-body">
    <div class="mb-3">
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#classModal">Tambah Kelas</button>
</div>
    <div class="table-responsive">
      <table class="table table-sm table-striped align-middle">
        <thead>
          <tr>
            <th style="width:30px">#</th>
            <th>Nama</th>
            <th style="width:80px">Kode</th>
            <th style="width:150px">Aksi</th>
          </tr>
        </thead>

        <tbody id="classRows">
          <?= view('classes/_rows_compact', ['classes'=>$classes]) ?>
        </tbody>

      </table>
    </div>
  </div>
</div>

<!-- Modal re-usable -->
<div class="modal fade" id="classModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="classForm" class="modal-content" action="/classes/ajax-store" method="post">
      <div class="modal-header">
        <h5 class="modal-title" id="classModalTitle">Tambah Kelas</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <?= csrf_field() ?>
        <input type="hidden" name="id" id="class_id">
        <div class="mb-3">
          <label class="form-label">Nama</label>
          <input type="text" class="form-control" name="name" id="class_name" required>
          <small class="text-muted">Akan disimpan sebagai HURUF BESAR.</small>
        </div>
        <div class="mb-3">
          <label class="form-label">Kode (opsional)</label>
          <input type="text" class="form-control" name="code" id="class_code" placeholder="contoh: XI-TKJ-1">
          <small class="text-muted">Kosongkan untuk auto-generate.</small>
        </div>
      </div>
      <div class="modal-footer">
        <button id="classSaveBtn" type="button" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- JS halaman ini -->
<script src="/assets/js/classes.js"></script>

<?php $this->endSection(); ?>

<?php $this->extend('layout'); ?>
<?php $this->section('content'); ?>

<?php if (!empty($notice)): ?>
  <div class="alert alert-warning my-3">
    <?= esc($notice) ?>
  </div>
<?php endif; ?>

<div class="card">
  <div class="card-body">

    <form id="sessionForm">
      <?= csrf_field() ?>
      <div class="row g-3">
        <div class="col-md-3">
          <label class="form-label">Tanggal</label>
          <input type="date" class="form-control" name="date" value="<?= esc($today ?? date('Y-m-d')) ?>" required>
        </div>
        <div class="col-md-3">
          <label class="form-label">Kelas</label>
          <select class="form-select" name="class_id" required>
            <option value="">- pilih -</option>
            <?php foreach ($classes as $c): ?>
              <option value="<?= $c['id'] ?>"><?= esc($c['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Mapel</label>
          <select class="form-select" name="subject_id">
            <option value="">- pilih -</option>
            <?php foreach ($subjects as $s): ?>
              <option value="<?= $s['id'] ?>"><?= esc($s['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-3 d-flex align-items-end">
          <button class="btn btn-primary w-100" type="submit">Go</button>
        </div>
      </div>
    </form>

    <div id="attendanceArea" class="card mt-4 d-none">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div>
            <div><strong>Tanggal:</strong> <span id="infoDate">-</span></div>
            <div><strong>Kelas:</strong> <span id="infoClass">-</span></div>
            <div><strong>Mapel:</strong> <span id="infoSubject">-</span></div>
          </div>
        </div>

        <div class="table-responsive">
          <table class="table table-sm table-striped align-middle">
            <thead>
              <tr>
                <th>#</th>
                <th>Nama</th>
                <th class="text-center">H</th>
                <th class="text-center">I</th>
                <th class="text-center">S</th>
                <th class="text-center">A</th>
                <th>Catatan</th>
              </tr>
            </thead>
            <tbody id="attendanceTableBody"></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="/js/attendance.js"></script>

<?php $this->endSection(); ?>
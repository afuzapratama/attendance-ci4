<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<h1 class="h4 mb-3">Absensi</h1>

<div class="card mb-4">
  <div class="card-body">
    <form id="sessionForm">
      <?= csrf_field() ?>
      <div class="row g-3">
        <div class="col-md-3">
          <label class="form-label">Tanggal</label>
          <input type="date" class="form-control" name="date" value="<?= esc($today) ?>" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Kelas</label>
          <select class="form-select" name="class_id" required>
            <option value="">- pilih -</option>
            <?php foreach ($classes as $c): ?>
              <option value="<?= $c['id'] ?>"><?= esc($c['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">Mapel</label>
          <select class="form-select" name="subject_id" required>
            <option value="">- pilih -</option>
            <?php foreach ($subjects as $s): ?>
              <option value="<?= $s['id'] ?>"><?= esc($s['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-1 d-flex align-items-end">
          <button class="btn btn-primary w-100" type="submit">Go</button>
        </div>
      </div>
    </form>
  </div>
</div>

<div id="attendanceArea" class="d-none">
  <div class="d-flex justify-content-between align-items-center mb-2">
    <div>
      <strong>Tanggal:</strong> <span id="infoDate"></span> |
      <strong>Kelas:</strong> <span id="infoClass"></span> |
      <strong>Mapel:</strong> <span id="infoSubject"></span>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered align-middle">
      <thead class="table-light">
        <tr>
          <th style="width:50px;">#</th>
          <th>Nama Siswa</th>
          <th class="text-center" style="width:80px;">H</th>
          <th class="text-center" style="width:80px;">I</th>
          <th class="text-center" style="width:80px;">S</th>
          <th class="text-center" style="width:80px;">A</th>
          <th style="width:180px;">Catatan (I/S)</th>
        </tr>
      </thead>
      <tbody id="attendanceTableBody"></tbody>
    </table>
  </div>
</div>

<script src="/assets/js/attendance.js"></script>
<?= $this->endSection() ?>

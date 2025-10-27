<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<h1 class="h4 mb-3">Rekap Kehadiran</h1>
<div class="card mb-3">
  <div class="card-body">
    <form class="row g-3" method="get" action="/reports">
      <div class="col-md-3"><label class="form-label">Mulai</label><input type="date" class="form-control" name="start" value="<?= esc($q['start']) ?>"></div>
      <div class="col-md-3"><label class="form-label">Selesai</label><input type="date" class="form-control" name="end" value="<?= esc($q['end']) ?>"></div>
      <div class="col-md-3">
        <label class="form-label">Kelas</label>
        <select class="form-select" name="class_id" required>
          <option value="">- pilih kelas -</option>
          <?php foreach ($classes as $c): ?>
          <option value="<?= $c['id'] ?>" <?= $q['class_id']==$c['id']?'selected':'' ?>><?= esc($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label">Mapel</label>
        <select class="form-select" name="subject_id" required>
          <option value="">- pilih mapel -</option>
          <?php foreach ($subjects as $s): ?>
          <option value="<?= $s['id'] ?>" <?= $q['subject_id']==$s['id']?'selected':'' ?>><?= esc($s['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-12 d-flex gap-2">
        <button class="btn btn-primary">Tampilkan</button>
        <?php if (!empty($rows)): ?>
          <a class="btn btn-outline-secondary" href="/reports/export?start=<?= $q['start'] ?>&end=<?= $q['end'] ?>&class_id=<?= $q['class_id'] ?>&subject_id=<?= $q['subject_id'] ?>">Export CSV</a>
          <a class="btn btn-outline-secondary" href="/reports/export-pdf?start=<?= $q['start'] ?>&end=<?= $q['end'] ?>&class_id=<?= $q['class_id'] ?>&subject_id=<?= $q['subject_id'] ?>">Export PDF</a>
        <?php endif; ?>
      </div>
    </form>
  </div>
</div>
<?php if (!empty($rows)): ?>
  <div class="table-responsive">
    <table class="table table-bordered align-middle">
      <thead class="table-light">
        <tr><th>#</th><th>Nama</th><th class="text-center">H</th><th class="text-center">I</th><th class="text-center">S</th><th class="text-center">A</th><th class="text-center">Total</th><th class="text-center">% Kehadiran</th></tr>
      </thead>
      <tbody>
      <?php foreach ($rows as $i => $r): ?>
        <tr>
          <td><?= $i+1 ?></td><td><?= esc($r['name']) ?></td>
          <td class="text-center"><?= $r['H'] ?></td><td class="text-center"><?= $r['I'] ?></td><td class="text-center"><?= $r['S'] ?></td><td class="text-center"><?= $r['A'] ?></td>
          <td class="text-center"><?= $r['H']+$r['I']+$r['S']+$r['A'] ?></td>
          <td class="text-center"><?= $r['rate'] ?>%</td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php else: ?>
  <div class="alert alert-info">Pilih parameter dan klik Tampilkan.</div>
<?php endif; ?>
<?= $this->endSection() ?>

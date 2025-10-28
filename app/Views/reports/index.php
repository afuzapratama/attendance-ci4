<?php $this->extend('layout'); ?>
<?php $this->section('content'); ?>

<?php $q = $q ?? ['start' => '', 'end' => '', 'class_id' => '', 'subject_id' => '']; ?>
<?php $rows = $rows ?? []; ?>

<?php if (!empty($notice)): ?>
  <div class="alert alert-warning"><?= esc($notice) ?></div>
<?php endif; ?>

<div class="card mb-3">
  <div class="card-body">
    <form id="reportForm" class="row g-3" method="get" action="/reports">
      <div class="col-md-3">
        <label class="form-label">Mulai</label>
        <input type="date" class="form-control" name="start" value="<?= esc($q['start']) ?>">
      </div>
      <div class="col-md-3">
        <label class="form-label">Selesai</label>
        <input type="date" class="form-control" name="end" value="<?= esc($q['end']) ?>">
      </div>
      <div class="col-md-3">
        <label class="form-label">Kelas</label>
        <select class="form-select" name="class_id">
          <option value="">- pilih kelas -</option>
          <?php foreach ($classes as $c): ?>
            <option value="<?= $c['id'] ?>" <?= ((string)$q['class_id'] === (string)$c['id']) ? 'selected' : '' ?>>
              <?= esc($c['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label">Mapel</label>
        <select class="form-select" name="subject_id">
          <option value="">- pilih mapel -</option>
          <?php foreach ($subjects as $s): ?>
            <option value="<?= $s['id'] ?>" <?= ((string)$q['subject_id'] === (string)$s['id']) ? 'selected' : '' ?>>
              <?= esc($s['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-12">
        <button class="btn btn-primary me-2" type="submit">Terapkan</button>

        <a id="csvBtn" class="btn btn-outline-secondary me-2" href="#">Export CSV</a>
        <a id="pdfBtn" class="btn btn-outline-secondary" href="#">Export PDF</a>
      </div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <?php if (empty($rows)): ?>
      <div class="alert alert-info mb-0">Belum ada data untuk filter yang dipilih.</div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-sm table-striped align-middle">
          <thead>
            <tr>
              <th>Nama Siswa</th>
              <th class="text-center">H</th>
              <th class="text-center">I</th>
              <th class="text-center">S</th>
              <th class="text-center">A</th>
              <th class="text-center">Total</th>
              <th class="text-center">%</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($rows as $r): ?>
              <tr>
                <td><?= esc($r['name']) ?></td>
                <td class="text-center"><?= (int)$r['H'] ?></td>
                <td class="text-center"><?= (int)$r['I'] ?></td>
                <td class="text-center"><?= (int)$r['S'] ?></td>
                <td class="text-center"><?= (int)$r['A'] ?></td>
                <td class="text-center"><?= (int)($r['total'] ?? 0) ?></td>
                <td class="text-center"><?= number_format($r['rate'] ?? 0, 2) ?>%</td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<script>
  // sinkronkan link export dengan nilai filter saat ini
  (function() {
    const form = document.getElementById('reportForm');
    const csv = document.getElementById('csvBtn');
    const pdf = document.getElementById('pdfBtn');

    function q(p) {
      return encodeURIComponent(p || '');
    }

    function updateLinks() {
      const fd = new FormData(form);
      const qs = `start=${q(fd.get('start'))}&end=${q(fd.get('end'))}&class_id=${q(fd.get('class_id'))}&subject_id=${q(fd.get('subject_id'))}`;
      csv.href = `/reports/export?${qs}`;
      pdf.href = `/reports/export-pdf?${qs}`;
    }
    form.addEventListener('change', updateLinks);
    updateLinks();
  })();
</script>

<?php $this->endSection(); ?>
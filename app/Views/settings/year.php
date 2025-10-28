<?php $this->extend('layout'); ?>
<?php $this->section('content'); ?>

<div class="row g-3">
  <div class="col-md-6">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Daftar Tahun Ajaran</h5>
        <div class="table-responsive">
          <table class="table table-sm table-striped align-middle">
            <thead><tr><th>#</th><th>Nama</th><th>Periode</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
              <?php foreach ($years as $i=>$y): ?>
              <tr>
                <td><?= $i+1 ?></td>
                <td><?= esc($y['name']) ?></td>
                <td><?= esc($y['start_date'] ?? '-') ?> s/d <?= esc($y['end_date'] ?? '-') ?></td>
                <td><?= $y['is_active'] ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-secondary">Nonaktif</span>' ?></td>
                <td>
                  <?php if (!$y['is_active']): ?>
                  <form method="post" action="/settings/year/activate/<?= $y['id'] ?>" class="d-inline">
                    <?= csrf_field() ?>
                    <button class="btn btn-sm btn-outline-primary" onclick="return confirm('Aktifkan TA ini?')">Aktifkan</button>
                  </form>
                  <?php endif; ?>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <div class="card mb-3">
      <div class="card-body">
        <h5 class="card-title">Tambah Tahun Ajaran</h5>
        <form method="post" action="/settings/year/save">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" class="form-control" name="name" placeholder="contoh: 2025/2026" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Mulai</label>
            <input type="date" class="form-control" name="start_date">
          </div>
          <div class="mb-3">
            <label class="form-label">Selesai</label>
            <input type="date" class="form-control" name="end_date">
          </div>
          <button class="btn btn-primary">Simpan</button>
        </form>
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Duplikasi Kelas dari TA Lain</h5>
        <form method="post" action="/settings/year/copy-classes">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label">ID TA Sumber</label>
            <input type="number" class="form-control" name="src_year_id" placeholder="ID tahun ajaran sumber" required>
            <small class="text-muted">TA aktif (tujuan) akan otomatis terpakai.</small>
          </div>
          <button class="btn btn-outline-secondary">Duplikasi</button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php $this->endSection(); ?>

<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="p-3 bg-light rounded border mb-3">
  <h1 class="h5 mb-1">Dashboard (<?= esc($start) ?> s/d <?= esc($end) ?>)</h1>
  <div class="row g-3 mt-1">
    <div class="col-md-3"><div class="p-3 bg-white border rounded"><div class="text-muted">Hadir</div><div class="h4 mb-0"><?= (int)$sum['H'] ?></div></div></div>
    <div class="col-md-3"><div class="p-3 bg-white border rounded"><div class="text-muted">Izin</div><div class="h4 mb-0"><?= (int)$sum['I'] ?></div></div></div>
    <div class="col-md-3"><div class="p-3 bg-white border rounded"><div class="text-muted">Sakit</div><div class="h4 mb-0"><?= (int)$sum['S'] ?></div></div></div>
    <div class="col-md-3"><div class="p-3 bg-white border rounded"><div class="text-muted">Alpa</div><div class="h4 mb-0"><?= (int)$sum['A'] ?></div></div></div>
  </div>
</div>
<div class="card"><div class="card-body">
  <h2 class="h6 mb-3">Top 5 Alpa Bulan Ini</h2>
  <table class="table table-striped"><thead><tr><th>#</th><th>Nama</th><th>Alpa</th></tr></thead><tbody>
  <?php if (!empty($topA)): foreach ($topA as $i => $r): ?>
    <tr><td><?= $i+1 ?></td><td><?= esc($r['name']) ?></td><td><?= (int)$r['Acount'] ?></td></tr>
  <?php endforeach; else: ?><tr><td colspan="3" class="text-muted">Belum ada data.</td></tr><?php endif; ?>
  </tbody></table>
</div></div>
<?= $this->endSection() ?>

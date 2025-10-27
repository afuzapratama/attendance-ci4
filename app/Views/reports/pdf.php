<!DOCTYPE html>
<html><head><meta charset="utf-8">
<style>
body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; }
table { width: 100%; border-collapse: collapse; }
th, td { border: 1px solid #000; padding: 6px; text-align: left; }
th { background: #eee; }
h1 { font-size: 18px; margin-bottom: 8px; }
</style></head><body>
<h1>Rekap Kehadiran</h1>
<p>Periode: <?= esc($start) ?> s/d <?= esc($end) ?></p>
<table>
  <thead><tr><th>#</th><th>Nama</th><th>H</th><th>I</th><th>S</th><th>A</th><th>Total</th><th>% Kehadiran</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $i => $r): ?>
  <tr>
    <td><?= $i+1 ?></td><td><?= esc($r['name']) ?></td>
    <td><?= (int)$r['H'] ?></td><td><?= (int)$r['I'] ?></td><td><?= (int)$r['S'] ?></td><td><?= (int)$r['A'] ?></td>
    <td><?= (int)($r['H']+$r['I']+$r['S']+$r['A']) ?></td><td><?= $r['rate'] ?>%</td>
  </tr>
  <?php endforeach; ?></tbody></table>
<p style="margin-top:24px">Mengetahui,</p>
<p style="margin-top:60px">__________________________</p>
</body></html>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; }
table { width: 100%; border-collapse: collapse; }
th, td { border: 1px solid #000; padding: 6px; text-align: left; }
th { background: #eee; }
h1 { font-size: 18px; margin-bottom: 8px; text-align:center }
.header { display:flex; align-items:center; gap:12px; margin-bottom:8px; }
.header img { max-height:60px; }
.header .title { font-weight:bold; font-size:16px; }
</style>
</head>
<body>

<?php if (!empty($schoolLogo) || !empty($schoolName)): ?>
<div class="header">
  <?php if (!empty($schoolLogo)): ?><img src="<?= $schoolLogo ?>"><?php endif; ?>
  <?php if (!empty($schoolName)): ?><div class="title"><?= esc($schoolName) ?></div><?php endif; ?>
</div>
<?php endif; ?>

<h1>Rekap Kehadiran</h1>
<p>Periode: <?= esc($start) ?> s/d <?= esc($end) ?></p>

<table>
  <thead>
    <tr>
      <th>#</th>
      <th>Nama</th>
      <th>H</th><th>I</th><th>S</th><th>A</th>
      <th>Total</th>
      <th>% Kehadiran</th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($rows as $i => $r): ?>
    <tr>
      <td><?= $i+1 ?></td>
      <td><?= esc($r['name']) ?></td>
      <td><?= (int)$r['H'] ?></td>
      <td><?= (int)$r['I'] ?></td>
      <td><?= (int)$r['S'] ?></td>
      <td><?= (int)$r['A'] ?></td>
      <td><?= (int)($r['H']+$r['I']+$r['S']+$r['A']) ?></td>
      <td><?= number_format((float)$r['rate'], 2) ?>%</td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>

<p style="margin-top:24px">Mengetahui,</p>
<p style="margin-top:60px">__________________________</p>
</body>
</html>

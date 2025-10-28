<?php if (empty($students)): ?>
  <tr>
    <td colspan="6" class="text-center text-muted">Belum ada data.</td>
  </tr>
<?php else: ?>
  <?php foreach ($students as $i => $s): ?>
    <tr>
      <td><?= $i + 1 ?></td>
      <td><?= esc($s['name']) ?></td>
      <td><?= esc($s['nis'] ?? '') ?></td>
      <td><?= esc($s['class_name'] ?? '') ?></td>
      <td><?= esc($s['class_code'] ?? '') ?></td>
      <td>
        <div class="btn-group">
          <button type="button"
            class="btn btn-sm btn-outline-secondary btn-edit-stu"
            data-id="<?= $s['id'] ?>"
            data-name="<?= esc($s['name'], 'attr') ?>"
            data-nis="<?= esc($s['nis'] ?? '', 'attr') ?>"
            data-class_id="<?= esc($s['class_id'] ?? '', 'attr') ?>">Edit</button>

          <button type="button"
            class="btn btn-sm btn-outline-danger btn-del-stu"
            data-id="<?= $s['id'] ?>">Hapus</button>
        </div>
      </td>
    </tr>
  <?php endforeach; ?>
<?php endif; ?>
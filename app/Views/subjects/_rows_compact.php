<?php $i=1; foreach ($rows as $r): ?>
<tr>
  <td><?= $i++ ?></td>
  <td><?= esc($r['name']) ?></td>
  <td><?= esc($r['classes_line']) ?></td>
  <td>
    <div class="btn-group">
      <button type="button"
        class="btn btn-sm btn-outline-secondary btn-edit-sub"
        data-bs-toggle="modal" data-bs-target="#subjectModal"
        data-id="<?= $r['id'] ?>"
        data-name="<?= esc($r['name']) ?>"
        data-classes="<?= esc($r['class_ids']) ?>">
        Edit
      </button>
      <button type="button" class="btn btn-sm btn-outline-danger btn-del-sub" data-id="<?= $r['id'] ?>">Hapus</button>
    </div>
  </td>
</tr>
<?php endforeach; ?>

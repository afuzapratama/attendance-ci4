<?php foreach ($classes as $i => $c): ?>
<tr>
  <td><?= $i+1 ?></td>
  <td data-col="name"><?= esc($c['name']) ?></td>
  <td><?= esc($c['code']) ?></td>
  <td>
    <div class="btn-group">
      <button type="button"
              class="btn btn-sm btn-outline-secondary btn-edit-class"
              data-bs-toggle="modal" data-bs-target="#classModal"
              data-id="<?= $c['id'] ?>"
              data-name="<?= esc($c['name']) ?>"
              data-code="<?= esc($c['code']) ?>">
        Edit
      </button>
      <a href="/classes/<?= $c['id'] ?>/delete"
         class="btn btn-sm btn-outline-danger btn-delete-class">Hapus</a>
    </div>
  </td>
</tr>
<?php endforeach; ?>

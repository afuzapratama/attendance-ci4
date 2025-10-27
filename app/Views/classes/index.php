<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4 mb-0">Kelas</h1>
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#classModal">Tambah Kelas</button>
</div>

<table class="table table-striped">
  <thead><tr><th>#</th><th>Kode</th><th>Nama Kelas</th><th>Aksi</th></tr></thead>
  <tbody>
    <?php foreach ($classes as $i => $c): ?>
    <tr data-id="<?= $c['id'] ?>" data-name="<?= esc($c['name']) ?>" data-code="<?= esc($c['code'] ?? '') ?>">
      <td><?= $i+1 ?></td>
      <td><code class="cls-code"><?= esc($c['code'] ?? '') ?></code></td>
      <td class="cls-name"><?= esc($c['name']) ?></td>
      <td>
        <button class="btn btn-sm btn-warning btn-edit">Edit</button>
        <a class="btn btn-sm btn-danger" href="/classes/<?= $c['id'] ?>/delete" onclick="return confirm('Hapus?')">Hapus</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<div class="modal fade" id="classModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" id="classForm">
      <?= csrf_field() ?>
      <div class="modal-header">
        <h5 class="modal-title">Tambah Kelas</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Nama Kelas</label>
          <input name="name" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Kode (kosongkan untuk otomatis)</label>
          <input name="code" class="form-control" placeholder="mis. XI-TKJ-1">
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Batal</button>
        <button class="btn btn-primary" type="submit">Simpan</button>
      </div>
    </form>
  </div>
</div>

<script>
let editId = null;
const form = document.getElementById('classForm');
const modal = document.getElementById('classModal');
modal.addEventListener('hidden.bs.modal', () => { form.reset(); editId = null; modal.querySelector('.modal-title').innerText='Tambah Kelas'; });

document.querySelectorAll('.btn-edit').forEach(btn => {
  btn.addEventListener('click', e => {
    const tr = e.target.closest('tr');
    editId = tr.dataset.id;
    modal.querySelector('.modal-title').innerText='Edit Kelas';
    form.name.value = tr.querySelector('.cls-name').textContent.trim();
    form.code.value = tr.querySelector('.cls-code').textContent.trim();
    new bootstrap.Modal(modal).show();
  });
});

form.addEventListener('submit', async (e) => {
  e.preventDefault();
  const fd = new FormData(form);
  const url = editId ? `/classes/${editId}/ajax-update` : '/classes/ajax-store';
  const res = await fetch(url, { method: 'POST', body: fd, headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content} });
  if (res.ok) location.reload();
  else alert('Gagal menyimpan kelas');
});
</script>
<?= $this->endSection() ?>

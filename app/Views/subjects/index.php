<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4 mb-0">Mata Pelajaran</h1>
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#subjectModal">Tambah Mapel</button>
</div>

<div class="table-responsive">
  <table class="table table-striped align-middle">
    <thead><tr><th>#</th><th>Nama Mapel</th><th>Kelas</th><th>Aksi</th></tr></thead>
    <tbody>
      <?php foreach ($subjects as $i => $s): ?>
      <tr data-id="<?= $s['id'] ?>" data-name="<?= esc($s['name']) ?>">
        <td><?= $i+1 ?></td>
        <td class="sub-name"><?= esc($s['name']) ?></td>
        <td class="sub-classes">
          <?php $names = $classMap[$s['id']] ?? []; ?>
          <?= esc($names ? implode(', ', $names) : '-') ?>
        </td>
        <td>
          <button class="btn btn-sm btn-warning btn-edit" data-id="<?= $s['id'] ?>">Edit</button>
          <a class="btn btn-sm btn-danger" href="/subjects/<?= $s['id'] ?>/delete" onclick="return confirm('Hapus mapel?')">Hapus</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<div class="modal fade" id="subjectModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form class="modal-content" id="subjectForm">
      <?= csrf_field() ?>
      <div class="modal-header">
        <h5 class="modal-title">Tambah Mapel</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Nama Mapel</label>
          <input name="name" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Kelas</label>
          <select name="class_ids[]" class="form-select" multiple size="8">
            <?php foreach ($classes as $c): ?>
              <option value="<?= $c['id'] ?>"><?= esc($c['name']) ?> (<?= esc($c['code'] ?? '') ?>)</option>
            <?php endforeach; ?>
          </select>
          <small class="text-muted">Pilih satu atau beberapa kelas.</small>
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
const form = document.getElementById('subjectForm');
const modal = document.getElementById('subjectModal');
modal.addEventListener('hidden.bs.modal', () => { form.reset(); editId = null; modal.querySelector('.modal-title').innerText='Tambah Mapel'; });

document.querySelectorAll('.btn-edit').forEach(btn => {
  btn.addEventListener('click', e => {
    const tr = e.target.closest('tr');
    editId = tr.dataset.id;
    modal.querySelector('.modal-title').innerText = 'Edit Mapel';
    form.name.value = tr.querySelector('.sub-name').textContent.trim();
    const names = tr.querySelector('.sub-classes').textContent.split(',').map(s => s.trim());
    for (const opt of form.querySelectorAll('select option')) {
      opt.selected = names.includes(opt.text.split(' (')[0]);
    }
    new bootstrap.Modal(modal).show();
  });
});

form.addEventListener('submit', async (e) => {
  e.preventDefault();
  const fd = new FormData(form);
  const url = editId ? `/subjects/${editId}/ajax-update` : '/subjects/ajax-store';
  const res = await fetch(url, { method: 'POST', body: fd, headers:{'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content} });
  if (res.ok) location.reload();
  else alert('Gagal menyimpan');
});
</script>
<?= $this->endSection() ?>

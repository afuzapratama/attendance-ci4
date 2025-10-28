(() => {
  const rowsEl   = document.getElementById('subjectRows');
  const form     = document.getElementById('subjectForm');
  const saveBtn  = document.getElementById('subjectSaveBtn');
  const modalEl  = document.getElementById('subjectModal');
  const modal    = bootstrap.Modal.getOrCreateInstance(modalEl);

  const titleEl  = document.getElementById('subjectModalTitle');
  const idEl     = document.getElementById('subject_id');
  const nameEl   = document.getElementById('subject_name');
  const clsEl    = document.getElementById('subject_classes');

  const csrfMeta = document.querySelector('meta[name="csrf-token"]');
  const getHeaders = () => {
    const token = csrfMeta ? csrfMeta.getAttribute('content') : null;
    return token ? { 'X-CSRF-TOKEN': token } : {};
  };
  const touchCsrf = (data) => {
    if (data && data.csrf && csrfMeta) csrfMeta.setAttribute('content', data.csrf);
  };

  async function refreshRows() {
    const res = await fetch('/subjects?partial=1', { headers: { 'X-Requested-With': 'XMLHttpRequest' }});
    rowsEl.innerHTML = await res.text();
    bindRowButtons(); // re-bind events setelah partial render
  }

  function openCreate() {
    titleEl.textContent = 'Tambah Mapel';
    idEl.value = '';
    form.reset();
    // clear multi select
    [...clsEl.options].forEach(o => o.selected = false);
  }

  function openEdit(btn) {
    titleEl.textContent = 'Edit Mapel';
    idEl.value = btn.dataset.id || '';
    nameEl.value = btn.dataset.name || '';
    const picked = (btn.dataset.classes || '')
      .split(',').map(s => parseInt(s,10)).filter(Boolean);
    [...clsEl.options].forEach(o => o.selected = picked.includes(parseInt(o.value,10)));
  }

  // open modal (create/edit)
  modalEl.addEventListener('show.bs.modal', ev => {
    const btn = ev.relatedTarget;
    if (btn && btn.classList.contains('btn-edit-sub')) openEdit(btn);
    else openCreate();
  });

  // SAVE
  saveBtn?.addEventListener('click', async () => {
    const id   = idEl.value.trim();
    const url  = id ? `/subjects/${id}/ajax-update` : '/subjects/ajax-store';

    // normalisasi nama
    if (nameEl) nameEl.value = (nameEl.value || '').toString().trim().toUpperCase();

    const fd = new FormData(form); // otomatis menyertakan class_ids[] yang selected
    try {
      const res  = await fetch(url, { method: 'POST', headers: getHeaders(), body: fd });
      const json = await res.json();
      touchCsrf(json);
      if (!json.ok) throw new Error(json.msg || 'Gagal menyimpan');
      await refreshRows();
      modal.hide();
      Swal.fire({ icon:'success', title:'Tersimpan', timer:1000, showConfirmButton:false });
    } catch (e) {
      Swal.fire({ icon:'error', title:'Gagal', text: e.message || 'Tidak bisa menyimpan' });
    }
  });

  // DELETE
  function bindRowButtons() {
    document.querySelectorAll('.btn-del-sub').forEach(btn => {
      btn.onclick = async () => {
        const ok = await Swal.fire({
          icon:'warning', title:'Hapus mapel?', text:'Tindakan ini tidak dapat dibatalkan.',
          showCancelButton:true, confirmButtonText:'Hapus', cancelButtonText:'Batal'
        }).then(r => r.isConfirmed);
        if (!ok) return;

        try {
          const res  = await fetch(`/subjects/${btn.dataset.id}/delete`, { headers: getHeaders() });
          const json = await res.json().catch(()=>({ok:true})); // fallback jika non-JSON
          touchCsrf(json);
          await refreshRows();
          Swal.fire({ icon:'success', title:'Terhapus', timer:900, showConfirmButton:false });
        } catch {
          Swal.fire({ icon:'error', title:'Gagal', text:'Tidak bisa menghapus' });
        }
      };
    });
  }

  // first bind
  bindRowButtons();

  // safety: bersihkan form saat modal ditutup agar add berikutnya tidak “nempel”
  modalEl.addEventListener('hidden.bs.modal', () => { openCreate(); });
})();

(() => {
  const form    = document.getElementById('classForm');
  const saveBtn = document.getElementById('classSaveBtn');
  const modalEl = document.getElementById('classModal');
  const modal   = bootstrap.Modal.getOrCreateInstance(modalEl);
  const rowsEl  = document.getElementById('classRows');

  const titleEl = document.getElementById('classModalTitle');
  const idEl    = document.getElementById('class_id');
  const nameEl  = document.getElementById('class_name');
  const codeEl  = document.getElementById('class_code');

  const csrfMeta = document.querySelector('meta[name="csrf-token"]');
  let csrf = csrfMeta ? csrfMeta.getAttribute('content') : null;
  const headers = () => (csrf ? {'X-CSRF-TOKEN': csrf} : {});

  async function refreshTable() {
    const res  = await fetch('/classes?partial=1', {
      headers: {'X-Requested-With':'XMLHttpRequest'}
    });
    const html = await res.text();
    rowsEl.innerHTML = html;
  }

  // Saat modal dibuka -> tentukan mode create/edit dari tombol pemicu
  modalEl.addEventListener('show.bs.modal', (ev) => {
    const btn = ev.relatedTarget;
    if (btn && btn.classList.contains('btn-edit-class')) {
      titleEl.textContent = 'Edit Kelas';
      form.action = `/classes/${btn.dataset.id}/ajax-update`;
      idEl.value   = btn.dataset.id || '';
      nameEl.value = btn.dataset.name || '';
      codeEl.value = btn.dataset.code || '';
    } else {
      titleEl.textContent = 'Tambah Kelas';
      form.action = '/classes/ajax-store';
      idEl.value = '';
      nameEl.value = '';
      codeEl.value = '';
    }
  });

  // Simpan (SweetAlert feedback)
  saveBtn.addEventListener('click', async () => {
    const fd = new FormData(form);
    // normalisasi ke UPPER sebelum kirim (konsisten dengan backend)
    const nm = (fd.get('name') || '').toString().trim();
    fd.set('name', nm.toUpperCase());

    try {
      const res  = await fetch(form.action, { method:'POST', headers: headers(), body: fd });
      const json = await res.json();

      if (!json.ok) {
        await Swal.fire({ icon:'error', title:'Gagal', text: json.msg || 'Tidak bisa menyimpan.' });
        return;
      }

      // update CSRF jika server kirim (opsional)
      if (json.csrf && csrfMeta) { csrf = json.csrf; csrfMeta.setAttribute('content', csrf); }

      await refreshTable();
      modal.hide();
      Swal.fire({ icon:'success', title:'Tersimpan', timer:1200, showConfirmButton:false });

    } catch (e) {
      console.error(e);
      Swal.fire({ icon:'error', title:'Gagal', text:'Terjadi kesalahan jaringan.' });
    }
  });

  // Delegasi: hapus
  rowsEl.addEventListener('click', async (e) => {
    const a = e.target.closest('.btn-delete-class');
    if (!a) return;
    e.preventDefault();

    const ask = await Swal.fire({
      icon: 'warning',
      title: 'Hapus kelas ini?',
      showCancelButton: true,
      confirmButtonText: 'Hapus',
      cancelButtonText: 'Batal'
    });
    if (!ask.isConfirmed) return;

    try {
      const res  = await fetch(a.getAttribute('href'), { headers: headers() });
      const json = await res.json();

      if (!json.ok) throw new Error('delete failed');

      await refreshTable();
      Swal.fire({ icon:'success', title:'Terhapus', timer:1000, showConfirmButton:false });

    } catch (err) {
      console.error(err);
      Swal.fire({ icon:'error', title:'Gagal', text:'Tidak bisa menghapus.' });
    }
  });

})();

// public/assets/js/students.js
(() => {
  // ---- Elemen utama
  const classSelect = document.getElementById('classSelect');
  const rowsEl      = document.getElementById('studentRows');
  const exportBtn   = document.getElementById('exportBtn');

  const studentForm   = document.getElementById('studentForm');
  const studentSaveBtn= document.getElementById('studentSaveBtn');
  const studentModalEl= document.getElementById('studentModal');
  const studentModal  = (window.bootstrap?.Modal)
      ? window.bootstrap.Modal.getOrCreateInstance(studentModalEl)
      : null;

  // field di modal
  const nameEl  = studentForm?.querySelector('input[name="name"]');
  const nisEl   = studentForm?.querySelector('input[name="nis"]');
  const formClassEl = studentForm?.querySelector('select[name="class_id"]');

  // CSRF
  const csrfMeta = document.querySelector('meta[name="csrf-token"]'); // optional
  let csrf = csrfMeta ? csrfMeta.getAttribute('content') : null;


  studentModalEl.addEventListener('hidden.bs.modal', () => {
    editingId = null;                  // kembali ke mode create
    if (studentForm) studentForm.reset();
    // jaga UX: default class di modal ikut dropdown filter di halaman
    if (formClassEl && classSelect?.value) formClassEl.value = classSelect.value;
  });

  // kalau butuh ambil pasangan nama-token dari hidden input (csrf_field())
  function getCsrfPair() {
    if (!studentForm) return null;
    const inp = studentForm.querySelector('input[name^="csrf"]');
    if (!inp) return null;
    return { name: inp.name, value: inp.value };
  }

  function ajaxHeaders(json=false) {
    const h = { 'X-Requested-With': 'XMLHttpRequest' };
    if (csrf) h['X-CSRF-TOKEN'] = csrf;     // banyak setup CI4 menerima ini
    if (json) h['Accept'] = 'application/json';
    return h;
  }

  // ---- Util kecil
  function setExportLink() {
    if (!exportBtn) return;
    const cid = classSelect?.value || '';
    exportBtn.href = '/students/export' + (cid ? ('?class_id='+encodeURIComponent(cid)) : '');
  }

  async function refreshRows() {
    if (!rowsEl) return;
    const cid = classSelect?.value || '';
    const url = '/students?partial=1' + (cid ? ('&class_id='+encodeURIComponent(cid)) : '');
    const res = await fetch(url, { headers: ajaxHeaders() });
    rowsEl.innerHTML = await res.text();
    // tidak perlu rebind kalau pakai delegasi; tapi untuk aman:
    // (delegasi dipasang sekali di bawah)
  }

  // ---- State untuk edit
  let editingId = null; // null=create, number=update

  // Buka modal create
  function openCreate() {
    editingId = null;
    if (nameEl) nameEl.value = '';
    if (nisEl)  nisEl.value  = '';
    // set default class di modal = pilihan filter saat ini jika ada
    if (formClassEl) {
      if (classSelect && classSelect.value) formClassEl.value = classSelect.value;
      else formClassEl.selectedIndex = 0;
    }
    studentModal?.show();
  }

  // Buka modal edit (isi dari data-*)
  function openEdit(btn) {
    editingId = btn.dataset.id || null;
    if (nameEl) nameEl.value = btn.dataset.name || '';
    if (nisEl)  nisEl.value  = btn.dataset.nis  || '';
    if (formClassEl) formClassEl.value = btn.dataset.class_id || '';
    studentModal?.show();
  }

  // ---- Simpan (create / update)
  async function saveStudent() {
    if (!studentForm) return;

    const fd = new FormData(studentForm);

    // normalisasi nama -> HURUF BESAR biar konsisten
    const nm = (fd.get('name') || '').toString().trim().toUpperCase();
    fd.set('name', nm);

    // kalau user lupa milih kelas di modal, gunakan kelas dari filter atas
    if ((!fd.get('class_id') || fd.get('class_id') === '') && classSelect?.value) {
      fd.set('class_id', classSelect.value);
    }

    // pastikan token juga terkirim via body (untuk endpoint yang butuh field, bukan header)
    const pair = getCsrfPair();
    if (pair && !fd.get(pair.name)) fd.append(pair.name, pair.value);

    const url = editingId ? `/students/${encodeURIComponent(editingId)}/update`
                          : `/students/store`;

    try {
      studentSaveBtn && (studentSaveBtn.disabled = true);

      const res  = await fetch(url, { method:'POST', headers: ajaxHeaders(true), body: fd });
      const json = await res.json().catch(() => null);

      // update csrf dari server kalau ada
      if (json && json.csrf && csrfMeta) { csrf = json.csrf; csrfMeta.setAttribute('content', csrf); }

      if (!res.ok || !json || json.ok !== true) {
        throw new Error((json && (json.message || json.msg)) || 'Gagal menyimpan');
      }

      await refreshRows();
      studentModal?.hide();

      if (window.Swal) Swal.fire({ icon:'success', title: editingId ? 'Perubahan disimpan' : 'Siswa ditambahkan', timer:1200, showConfirmButton:false });
      else alert('Tersimpan');

    } catch (e) {
      console.error(e);
      if (window.Swal) Swal.fire({ icon:'error', title:'Gagal', text: e.message || 'Tidak bisa menyimpan' });
      else alert('Gagal menyimpan');
    } finally {
      studentSaveBtn && (studentSaveBtn.disabled = false);
    }
  }

  // ---- Hapus
  async function deleteStudent(id) {
    const go = !window.Swal
      ? confirm('Hapus siswa ini?')
      : (await Swal.fire({ icon:'warning', title:'Hapus siswa?', showCancelButton:true, confirmButtonText:'Hapus', cancelButtonText:'Batal' })).isConfirmed;

    if (!go) return;

    // kirim token via body karena ini bukan FormData dari form
    const fd = new FormData();
    const pair = getCsrfPair();
    if (pair) fd.append(pair.name, pair.value);

    try {
      const res  = await fetch(`/students/${encodeURIComponent(id)}/delete`, { method:'POST', headers: ajaxHeaders(true), body: fd });
      const json = await res.json().catch(() => null);

      if (!res.ok || !json || json.ok !== true) {
        throw new Error((json && (json.message || json.msg)) || 'Gagal menghapus');
      }

      await refreshRows();
      if (window.Swal) Swal.fire({ icon:'success', title:'Siswa dihapus', timer:1000, showConfirmButton:false });
      else alert('Siswa dihapus');
    } catch (e) {
      console.error(e);
      if (window.Swal) Swal.fire({ icon:'error', title:'Gagal', text: e.message || 'Tidak bisa menghapus' });
      else alert('Gagal menghapus');
    }
  }

  // ---- Delegasi klik di tbody (agar tidak perlu re-bind setelah refreshRows)
  rowsEl?.addEventListener('click', (e) => {
    const editBtn = e.target.closest('.btn-edit-stu');
    if (editBtn) {
      e.preventDefault();
      openEdit(editBtn);
      return;
    }
    const delBtn = e.target.closest('.btn-del-stu');
    if (delBtn) {
      e.preventDefault();
      deleteStudent(delBtn.dataset.id);
      return;
    }
  });

  // ---- Tombol tambah (kalau mau trigger manual, selain data-bs*)
  // contoh: <button id="addStudentBtn" ...>Tambah</button>
  const addBtn = document.getElementById('addStudentBtn');
  addBtn && addBtn.addEventListener('click', (e) => { e.preventDefault(); openCreate(); });

  // ---- Simpan
  studentSaveBtn?.addEventListener('click', (e) => {
    e.preventDefault();
    saveStudent();
  });

  // ---- Ubah kelas -> refresh list & export link
  classSelect?.addEventListener('change', async () => {
    setExportLink();
    await refreshRows();
  });

  // ---- Import CSV
  const uploadBtn = document.getElementById('uploadBtn');
  const importForm= document.getElementById('importForm');

  uploadBtn?.addEventListener('click', async (e) => {
    e.preventDefault();
    if (!importForm) return;

    const fd = new FormData(importForm);
    const pair = getCsrfPair();
    if (pair && !fd.get(pair.name)) fd.append(pair.name, pair.value);

    try {
      uploadBtn.disabled = true;
      const res  = await fetch('/students/import', { method:'POST', headers: ajaxHeaders(true), body: fd });
      const json = await res.json().catch(()=>null);
      if (!res.ok || !json || json.ok !== true) throw new Error((json && (json.msg || json.message)) || 'Import gagal');

      await refreshRows();
      if (window.Swal) Swal.fire({ icon:'success', title:`Import sukses (${json.count||0})`, timer:1400, showConfirmButton:false });
      else alert('Import sukses');
    } catch (err) {
      console.error(err);
      if (window.Swal) Swal.fire({ icon:'error', title:'Gagal', text: err.message || 'Tidak bisa mengunggah CSV' });
      else alert('Import gagal');
    } finally {
      uploadBtn.disabled = false;
    }
  });

  // ---- Init
  setExportLink();
  // optional: auto-refresh bila sudah pilih kelas saat load
  if (classSelect && classSelect.value) {
    refreshRows().catch(console.error);
  }
})();


document.querySelectorAll('[data-bs-target="#studentModal"]').forEach(btn => {
  if (!btn.classList.contains('btn-edit-stu')) {
    btn.addEventListener('click', () => {
      editingId = null;
      if (nameEl) nameEl.value = '';
      if (nisEl)  nisEl.value  = '';
      if (formClassEl) {
        formClassEl.value = classSelect?.value || ''; // default ke kelas terpilih
      }
    });
  }
});
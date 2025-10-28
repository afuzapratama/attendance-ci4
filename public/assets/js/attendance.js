(function () {
  const form = document.getElementById('sessionForm');
  if (!form) return; // kalau script ikut ke halaman lain, biar aman

  const area       = document.getElementById('attendanceArea');
  const body       = document.getElementById('attendanceTableBody');
  const infoDate   = document.getElementById('infoDate');
  const infoClass  = document.getElementById('infoClass');
  const infoSubject= document.getElementById('infoSubject');

  // ===== CSRF helpers =====
  const csrfMeta  = document.querySelector('meta[name="csrf-token"]');
  let   csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : null;
  const getCsrfHeaders = () => (csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {});
  const updateCsrf = (token) => {
    if (!token) return;
    csrfToken = token;
    if (csrfMeta) csrfMeta.setAttribute('content', token);
  };
  const notify = (msg) => {
    if (window.toast) return window.toast(msg);
    Swal.fire({ toast:true, position:'top-end', timer:1300, showConfirmButton:false, icon:'success', title: msg });
  };

  let sessionId  = null;
  let notesCache = {};

  // ===== Load session (Go) =====
  form.addEventListener('submit', async function (e) {
    e.preventDefault();
    const fd = new FormData(form);

    try {
      const res  = await fetch('/attendance/session', {
        method: 'POST',
        headers: getCsrfHeaders(),
        body: fd // sudah include csrf_field() dari form
      });
      if (!res.ok) throw new Error('create session failed');
      const data = await res.json();
      updateCsrf(data.csrf);
      sessionId = data.session_id;

      const selClass   = form.querySelector('select[name="class_id"]');
      const selSubject = form.querySelector('select[name="subject_id"]');
      infoDate.textContent   = fd.get('date') || '';
      infoClass.textContent  = selClass   ? selClass.options[selClass.selectedIndex].text   : '';
      infoSubject.textContent= selSubject ? selSubject.options[selSubject.selectedIndex].text: '';

      body.innerHTML = '';
      notesCache = data.notes || {};

      (data.students || []).forEach((stu, idx) => {
        const tr = document.createElement('tr');
        const hasNote = notesCache[stu.id] && notesCache[stu.id].note;

        tr.innerHTML = `
          <td>${idx + 1}</td>
          <td>${stu.name} ${hasNote ? '<span class="badge bg-info ms-1">Catatan</span>' : ''}</td>
          <td class="text-center status-cell"><input type="checkbox" data-status="H"></td>
          <td class="text-center status-cell"><input type="checkbox" data-status="I"></td>
          <td class="text-center status-cell"><input type="checkbox" data-status="S"></td>
          <td class="text-center status-cell"><input type="checkbox" data-status="A"></td>
          <td>
            <div class="btn-group">
              <button class="btn btn-sm btn-outline-secondary note-btn" type="button">T/P</button>
              <button class="btn btn-sm btn-outline-info view-note-btn" type="button">Lihat</button>
            </div>
          </td>
        `;
        tr.dataset.studentId = stu.id;
        body.appendChild(tr);

        // set status sebelumnya (kalau ada)
        const cur = (data.records || {})[stu.id];
        if (cur) tr.querySelector(`input[data-status="${cur}"]`).checked = true;
        // jika belum ada record: biarkan KOSONG (tidak auto H)

        updateNoteButtons(tr);
        tr.querySelectorAll('input[type="checkbox"]').forEach(cb => cb.addEventListener('change', onChange));
        tr.querySelector('.note-btn').addEventListener('click', onNoteClick);
        tr.querySelector('.view-note-btn').addEventListener('click', onViewNoteClick);
      });

      area.classList.remove('d-none');
    } catch (err) {
      console.error(err);
      Swal.fire('Gagal', 'Tidak bisa memuat sesi. Coba lagi.', 'error');
    }
  });

  function updateNoteButtons(row) {
    const isI = row.querySelector('input[data-status="I"]').checked;
    const isS = row.querySelector('input[data-status="S"]').checked;
    row.querySelector('.note-btn').disabled = !(isI || isS);
  }

  // ===== Save status (H/I/S/A) =====
  async function onChange(e) {
    const cb   = e.target;
    const row  = cb.closest('tr');
    const id   = row.dataset.studentId;
    const stat = cb.dataset.status;

    // jadikan single-choice
    row.querySelectorAll('input[type="checkbox"]').forEach(x => { if (x !== cb) x.checked = false; });
    cb.checked = true;

    const fd = new FormData();
    fd.append('session_id', sessionId);
    fd.append('student_id', id);
    fd.append('status', stat);
    if (csrfToken) fd.append('csrf_token', csrfToken);

    try {
      const res  = await fetch('/attendance/save', { method:'POST', headers: getCsrfHeaders(), body: fd });
      if (!res.ok) throw new Error('save failed');
      const data = await res.json();
      updateCsrf(data.csrf);

      notify('Tersimpan');
      updateNoteButtons(row);

      if (stat === 'I' || stat === 'S') {
        onNoteClick.call(row.querySelector('.note-btn'), { target: row.querySelector('.note-btn') });
      }
    } catch (err) {
      console.error(err);
      Swal.fire('Gagal', 'Tidak bisa menyimpan. Coba lagi.', 'error');
    }
  }

  // ===== Save note (+ file) =====
  async function onNoteClick(e) {
    const row = e.target.closest('tr');
    const id  = row.dataset.studentId;
    const prev = notesCache[id] || {};

    const { value: formValues } = await Swal.fire({
      title: 'Catatan & Bukti (opsional)',
      html:
        `<textarea id="swal-note" class="form-control" rows="4" placeholder="Tulis alasan...">${prev.note || ''}</textarea>` +
        '<div class="mt-2"><input id="swal-file" type="file" class="form-control" accept=".png,.jpg,.jpeg,.gif,.pdf"></div>' +
        (prev.file_url ? `<div class="mt-2">File sebelumnya: <a href="${prev.file_url}" target="_blank">Download</a></div>` : ''),
      focusConfirm: false,
      showCancelButton: true,
      confirmButtonText: 'Simpan',
      preConfirm: () => ({
        note: document.getElementById('swal-note').value,
        file: document.getElementById('swal-file').files[0] || null
      })
    });
    if (!formValues) return;

    const fd = new FormData();
    fd.append('session_id', sessionId);
    fd.append('student_id', id);
    fd.append('note', formValues.note || '');
    if (formValues.file) fd.append('file', formValues.file);
    if (csrfToken) fd.append('csrf_token', csrfToken);

    try {
      const res  = await fetch('/attendance/note', { method:'POST', headers: getCsrfHeaders(), body: fd });
      if (!res.ok) throw new Error('note failed');
      const data = await res.json();
      updateCsrf(data.csrf);

      notify('Catatan disimpan');

      const j = await (await fetch(`/attendance/note/preview?session_id=${sessionId}&student_id=${id}`)).json();
      notesCache[id] = j.note ? { note: j.note.text, file_url: j.note.file_url } : {};
      const nameCell = row.children[1];
      if (notesCache[id] && notesCache[id].note) {
        if (!nameCell.querySelector('.badge')) nameCell.innerHTML += ' <span class="badge bg-info ms-1">Catatan</span>';
      }
    } catch (err) {
      console.error(err);
      Swal.fire('Gagal', 'Tidak bisa menyimpan catatan.', 'error');
    }
  }

  // ===== View note =====
  async function onViewNoteClick(e) {
    const row = e.target.closest('tr');
    const id  = row.dataset.studentId;

    try {
      const j = await (await fetch(`/attendance/note/preview?session_id=${sessionId}&student_id=${id}`)).json();
      if (!j.note) { Swal.fire('Tidak ada catatan'); return; }

      const url = j.note.file_url || '';
      let preview = '';
      if (/\.(png|jpe?g|gif)$/i.test(url)) {
        preview = `<div class="mt-2"><img src="${url}" style="max-width:100%"></div>`;
      } else if (/\.pdf$/i.test(url)) {
        preview = `<div class="mt-2"><iframe src="${url}#view=FitH" style="width:100%;height:70vh"></iframe></div>`;
      }
      const link = url ? `<div class="mt-2"><a href="${url}" target="_blank">Download Bukti</a></div>` : '';
      Swal.fire({ title:'Catatan', html:`<div style="text-align:left; white-space:pre-wrap;">${(j.note.text||'').replace(/</g,'&lt;')}</div>${preview}${link}` });
    } catch (err) {
      console.error(err);
      Swal.fire('Gagal', 'Tidak bisa memuat catatan.', 'error');
    }
  }
})();

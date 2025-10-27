(function() {
  const form = document.getElementById('sessionForm');
  const area = document.getElementById('attendanceArea');
  const body = document.getElementById('attendanceTableBody');
  const infoDate = document.getElementById('infoDate');
  const infoClass = document.getElementById('infoClass');
  const infoSubject = document.getElementById('infoSubject');
  const meta = document.querySelector('meta[name="csrf-token"]');

  let sessionId = null;
  let notesCache = {};

  form.addEventListener('submit', async function(e) {
    e.preventDefault();
    const fd = new FormData(form);

    const res = await fetch('/attendance/session', {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': meta.content },
      body: fd
    });
    const data = await res.json();
    meta.content = data.csrf;
    sessionId = data.session_id;

    infoDate.textContent = fd.get('date');
    infoClass.textContent = form.class_id.options[form.class_id.selectedIndex].text;
    infoSubject.textContent = form.subject_id.options[form.subject_id.selectedIndex].text;

    body.innerHTML = '';
    notesCache = data.notes || {};

    data.students.forEach((stu, idx) => {
      const tr = document.createElement('tr');
      const hasNote = notesCache[stu.id] && notesCache[stu.id].note;
      tr.innerHTML = `
        <td>${idx+1}</td>
        <td>${stu.name} ${hasNote ? '<span class="badge bg-info ms-1">Catatan</span>' : ''}</td>
        <td class="text-center status-cell"><input type="checkbox" data-status="H"></td>
        <td class="text-center status-cell"><input type="checkbox" data-status="I"></td>
        <td class="text-center status-cell"><input type="checkbox" data-status="S"></td>
        <td class="text-center status-cell"><input type="checkbox" data-status="A"></td>
        <td>
          <div class="btn-group">
            <button class="btn btn-sm btn-outline-secondary note-btn" type="button">Tambah/Perbarui</button>
            <button class="btn btn-sm btn-outline-info view-note-btn" type="button">Lihat</button>
          </div>
        </td>
      `;
      tr.dataset.studentId = stu.id;
      body.appendChild(tr);

      const cur = data.records[stu.id];
      if (cur) tr.querySelector(`input[data-status="${cur}"]`).checked = true;
      else tr.querySelector('input[data-status="H"]').checked = true;

      updateNoteButtons(tr);
      tr.querySelectorAll('input[type="checkbox"]').forEach(cb => cb.addEventListener('change', onChange));
      tr.querySelector('.note-btn').addEventListener('click', onNoteClick);
      tr.querySelector('.view-note-btn').addEventListener('click', onViewNoteClick);
    });

    area.classList.remove('d-none');
  });

  function updateNoteButtons(row) {
    const isI = row.querySelector('input[data-status="I"]').checked;
    const isS = row.querySelector('input[data-status="S"]').checked;
    row.querySelector('.note-btn').disabled = !(isI || isS);
  }

  async function onChange(e) {
    const cb = e.target;
    const row = cb.closest('tr');
    const studentId = row.dataset.studentId;
    const status = cb.dataset.status;
    row.querySelectorAll('input[type="checkbox"]').forEach(x => { if (x !== cb) x.checked = false; });
    cb.checked = true;

    const fd = new FormData();
    fd.append('session_id', sessionId);
    fd.append('student_id', studentId);
    fd.append('status', status);
    fd.append('csrf_token', meta.content);

    try {
      const res = await fetch('/attendance/save', { method: 'POST', headers: {'X-CSRF-TOKEN': meta.content}, body: fd });
      if (!res.ok) throw new Error();
      const data = await res.json(); meta.content = data.csrf;
      toast('Tersimpan'); updateNoteButtons(row);
      if (status === 'I' || status === 'S') onNoteClick.call(row.querySelector('.note-btn'), {target: row.querySelector('.note-btn')});
    } catch {
      Swal.fire('Gagal', 'Tidak bisa menyimpan. Coba lagi.', 'error');
    }
  }

  async function onNoteClick(e) {
    const row = e.target.closest('tr');
    const studentId = row.dataset.studentId;
    const prev = notesCache[studentId] || {};
    const { value: formValues } = await Swal.fire({
      title: 'Catatan & Bukti (opsional)',
      html:
        `<textarea id="swal-note" class="form-control" rows="4" placeholder="Tulis alasan...">${prev.note||''}</textarea>` +
        '<div class="mt-2"><input id="swal-file" type="file" class="form-control"></div>' + 
        (prev.file_url ? `<div class="mt-2">File sebelumnya: <a href="${prev.file_url}" target="_blank">Download</a></div>` : ''),
      focusConfirm: false,
      showCancelButton: true,
      confirmButtonText: 'Simpan',
      preConfirm: () => ({ note: document.getElementById('swal-note').value, file: document.getElementById('swal-file').files[0] || null })
    });
    if (!formValues) return;

    const fd = new FormData();
    fd.append('session_id', sessionId);
    fd.append('student_id', studentId);
    fd.append('note', formValues.note || '');
    if (formValues.file) fd.append('file', formValues.file);
    fd.append('csrf_token', meta.content);

    try {
      const res = await fetch('/attendance/note', { method: 'POST', headers:{'X-CSRF-TOKEN': meta.content}, body: fd });
      if (!res.ok) throw new Error();
      const data = await res.json(); meta.content = data.csrf;
      toast('Catatan disimpan');
      const j = await (await fetch(`/attendance/note/preview?session_id=${sessionId}&student_id=${studentId}`)).json();
      notesCache[studentId] = j.note ? {note: j.note.text, file_url: j.note.file_url} : {};
      const nameCell = row.children[1];
      if (notesCache[studentId] && notesCache[studentId].note) {
        if (!nameCell.querySelector('.badge')) nameCell.innerHTML += ' <span class="badge bg-info ms-1">Catatan</span>';
      }
    } catch {
      Swal.fire('Gagal', 'Tidak bisa menyimpan catatan.', 'error');
    }
  }

  async function onViewNoteClick(e) {
    const row = e.target.closest('tr');
    const studentId = row.dataset.studentId;
    const j = await (await fetch(`/attendance/note/preview?session_id=${sessionId}&student_id=${studentId}`)).json();
    if (!j.note) { Swal.fire('Tidak ada catatan'); return; }
    const link = j.note.file_url ? `<div class="mt-2"><a href="${j.note.file_url}" target="_blank">Download Bukti</a></div>` : '';
    Swal.fire({ title: 'Catatan', html: `<div style="text-align:left; white-space:pre-wrap;">${(j.note.text||'').replace(/</g,'&lt;')}</div>${link}` });
  }
})();

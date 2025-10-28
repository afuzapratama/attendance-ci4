<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="/">Absensi</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nv">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nv">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link <?= service('uri')->getSegment(1)==='classes' ? 'active':'' ?>" href="/classes">Kelas</a></li>
        <li class="nav-item"><a class="nav-link <?= service('uri')->getSegment(1)==='students' ? 'active':'' ?>" href="/students">Siswa</a></li>
        <li class="nav-item"><a class="nav-link <?= service('uri')->getSegment(1)==='subjects' ? 'active':'' ?>" href="/subjects">Mapel</a></li>
        <li class="nav-item"><a class="nav-link <?= service('uri')->getSegment(1)==='attendance' ? 'active':'' ?>" href="/attendance">Absensi</a></li>
        <li class="nav-item"><a class="nav-link <?= service('uri')->getSegment(1)==='reports' ? 'active':'' ?>" href="/reports">Reports</a></li>
        <li class="nav-item"><a class="nav-link <?= service('uri')->getSegment(1)==='settings' ? 'active':'' ?>" href="/settings">Settings</a></li>
        <li class="nav-item"><a class="nav-link <?= service('uri')->getSegment(1)==='settings' && service('uri')->getSegment(2)==='year' ? 'active':'' ?>" href="/settings/year">Tahun Ajaran</a></li>

      </ul>
      <div class="text-white-50 small">Hi</div>
      <form action="/logout" method="post" class="d-inline">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn-sm btn-outline-light">Logout</button>
    </form>
    </div>
  </div>
</nav>
<main class="container py-4">
  <?= $this->renderSection('content') ?>
</main>
<!-- Bootstrap 5 bundle (WAJIB, sudah termasuk Popper) -->
<script>
window.toast = (msg) => Swal.fire({toast:true, position:'top-end', timer:1300, showConfirmButton:false, icon:'success', title: msg});
</script>
</body>
</html>

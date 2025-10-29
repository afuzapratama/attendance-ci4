<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Absensi Afuza</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <?= csrf_meta() ?>
  <style>
    /* (1) CSS UNTUK TAMPILAN DESKTOP */
    @media (min-width: 768px) {
      body {
        display: flex;
        min-height: 100vh;
        flex-direction: row;
      }

      .sidebar {
        width: 280px;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        z-index: 1000;
      }

      .main-content {
        flex-grow: 1;
        overflow-y: auto;
        background-color: #f8f9fa;
      }
    }

    /* Styling Sidebar Desktop */
    .sidebar .nav-link {
      font-size: 0.95rem;
      padding: 0.75rem 1.5rem;
      color: #333;
      transition: all 0.2s ease-in-out;
    }

    .sidebar .nav-link:hover {
      background-color: #e9ecef;
      color: #000;
    }

    .sidebar .nav-link.active {
      background-color: #0d6efd;
      color: #fff;
      font-weight: 500;
    }

    .sidebar .nav-link .bi {
      margin-right: 0.75rem;
      font-size: 1.1rem;
    }

    /* Topbar (header di dalam konten) */
    .topbar {
      background-color: #fff;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
      z-index: 1020;
    }

    /* (2) CSS UNTUK TAMPILAN MOBILE */
    @media (max-width: 767.98px) {
      .main-content {
        padding-bottom: 80px;
      }

      html{
        font-size: 13px;
      }

      .table-responsive .table td {
        white-space: normal;
        /* Ini kuncinya! */
        vertical-align: middle;
        /* Bonus: Biar teksnya di tengah (vertikal) */
      }

      td,
      th {
        font-size: 10px;
      }
    }

    /* Mobile Bottom Navigation Bar */
    .mobile-bottom-nav {
      position: fixed;
      bottom: 0;
      left: 0;
      right: 0;
      z-index: 1030;
      height: 65px;
      background-color: #ffffff;
      box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
      align-items: center;
    }

    .mobile-bottom-nav .nav-item {
      flex-grow: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      color: #6c757d;
      padding: 5px 0;
      transition: color 0.2s ease;
    }

    .mobile-bottom-nav .nav-text {
      font-size: 0.7rem;
      /* Kembali ke 5 item, jadi ukuran ini pas */
    }

    .mobile-bottom-nav .nav-item .bi {
      font-size: 1.4rem;
    }

    .mobile-bottom-nav .nav-item.active {
      color: #0d6efd;
      font-weight: 500;
    }

    /* Styling untuk link di Offcanvas */
    .offcanvas-body .nav-link {
      display: flex;
      align-items: center;
      font-size: 1rem;
      padding: 0.8rem 1rem;
      color: #333;
      transition: all 0.2s ease-in-out;
    }

    .offcanvas-body .nav-link:hover {
      background-color: #f8f9fa;
    }

    .offcanvas-body .nav-link .bi {
      margin-right: 1rem;
      font-size: 1.2rem;
    }
  </style>
  <!-- <meta name="csrf-token" content="<?= csrf_hash() ?>"> -->
</head>

<body>

  <div class="sidebar d-none d-md-flex flex-column p-3 bg-white">
    <a href="#" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto link-dark text-decoration-none">
      <i class="bi bi-calendar-check fs-4 me-2"></i>
      <span class="fs-4 fw-bold">Absensi</span>
    </a>
    <hr>

    <ul class="nav nav-pills flex-column mb-auto">
      <li class="nav-item"><a href="/dashboard" class="nav-link <?= service('uri')->getSegment(1) === 'dashboard' ? 'active' : '' ?>" aria-current="page"><i class="bi bi-grid-fill"></i>Dashboard</a></li>
      <li><a href="/classes" class="nav-link  <?= service('uri')->getSegment(1) === 'classes' ? 'active' : '' ?>"><i class="bi bi-easel-fill"></i>Kelas</a></li>
      <li><a href="/students" class="nav-link  <?= service('uri')->getSegment(1) === 'students' ? 'active' : '' ?>"><i class="bi bi-people-fill"></i>Siswa</a></li>
      <li><a href="/subjects" class="nav-link  <?= service('uri')->getSegment(1) === 'subjects' ? 'active' : '' ?>"><i class="bi bi-book-fill"></i>Mapel</a></li>
      <li><a href="/attendance" class="nav-link  <?= service('uri')->getSegment(1) === 'attendance' ? 'active' : '' ?>"><i class="bi bi-check-circle-fill"></i>Absensi</a></li>

    </ul>
    <hr>
    <div class="small">Masuk sebagai: <strong>natama</strong></div>
  </div>

  <div class="main-content d-flex flex-column">

    <nav class="navbar navbar-expand navbar-light bg-white p-3 topbar">
      <div class="container-fluid">
        <span class="navbar-brand h5 mb-0 text-uppercase"><?= $title ?></span>
        <button class="btn btn-light" type="button" data-bs-toggle="offcanvas" data-bs-target="#userOffcanvas" aria-controls="userOffcanvas">
          <i class="bi bi-list fs-5"></i>
        </button>
      </div>
    </nav>

    <div class="container-fluid p-3 p-md-4">

      <?= $this->renderSection('content') ?>

    </div>
  </div>

  <nav class="mobile-bottom-nav d-flex d-md-none">
    <a href="/" class="nav-item <?= service('uri')->getSegment(1) === 'dashboard' ? 'active' : '' ?>" aria-current="page"><i class="bi bi-grid-fill"></i><span class="nav-text">Dashboard</span></a>
    <a href="/classes" class="nav-item <?= service('uri')->getSegment(1) === 'classes' ? 'active' : '' ?>"><i class="bi bi-easel-fill"></i><span class="nav-text">Kelas</span></a>
    <a href="/students" class="nav-item <?= service('uri')->getSegment(1) === 'students' ? 'active' : '' ?>"><i class="bi bi-people-fill"></i><span class="nav-text">Siswa</span></a>
    <a href="/subjects" class="nav-item <?= service('uri')->getSegment(1) === 'subjects' ? 'active' : '' ?>"><i class="bi bi-book-fill"></i><span class="nav-text">Mapel</span></a>
    <a href="/attendance" class="nav-item <?= service('uri')->getSegment(1) === 'attendance' ? 'active' : '' ?>"><i class="bi bi-check-circle-fill"></i><span class="nav-text">Absensi</span></a>
  </nav>


  <div class="offcanvas offcanvas-end" tabindex="-1" id="userOffcanvas" aria-labelledby="userOffcanvasLabel">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="userOffcanvasLabel">
        <i class="bi bi-person-circle me-2"></i>
        Hi,
      </h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>

    <div class="offcanvas-body">
      <p>Kelola akun dan lihat laporan di sini.</p>
      <hr>
      <ul class="nav nav-pills flex-column">
        <li class="nav-item mb-2">
          <a class="nav-link" href="/settings/year">
            <i class="bi bi-person-fill me-2"></i>
            Tahun Ajaran
          </a>
        </li>
        <li class="nav-item mb-2">
          <a class="nav-link" href="/settings">
            <i class="bi bi-gear-fill me-2"></i>
            Pengaturan
          </a>
        </li>

        <li class="nav-item mb-2">
          <a class="nav-link" href="/reports">
            <i class="bi bi-file-earmark-bar-graph-fill me-2"></i>
            Reports
          </a>
        </li>

        <li class="nav-item mt-3">
          <hr>
          <form action="/logout" method="post" class="d-inline">
            <?= csrf_field() ?>
            <!-- Tambahkan 'onclick' di sini -->
            <a class="nav-link text-danger" href="#" onclick="this.closest('form').submit(); return false;">
              <i class="bi bi-box-arrow-right me-2"></i>
              Logout
            </a>
          </form>

        </li>
      </ul>
    </div>
  </div>


  <script>
    window.toast = (msg) => Swal.fire({
      toast: true,
      position: 'top-end',
      timer: 1300,
      showConfirmButton: false,
      icon: 'success',
      title: msg
    });
  </script>
</body>

</html>
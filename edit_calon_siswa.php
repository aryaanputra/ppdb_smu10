<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'koneksi.php';

$id_calon_siswa = $_GET['id_calon_siswa'];

$query = mysqli_query($koneksi,
    "SELECT * FROM calon_siswa WHERE id_calon_siswa='$id_calon_siswa'");

$user = mysqli_fetch_assoc($query);
$jenis_kelamin = $user['jenis_kelamin'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="adminHMD professional admin dashboard template">
  <title>Calon Siswa | SMUU 10</title>

  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/vendors/bootstrap-icons/bootstrap-icons.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
  <div class="admin-shell">
    <div class="sidebar-backdrop" data-sidebar-close></div>

    <aside class="admin-sidebar" id="adminSidebar" aria-label="Main navigation">
      <div class="sidebar-header">
        <a class="brand-mark" href="index.html" aria-label="adminHMD dashboard">
          <span class="brand-icon"><i class="bi bi-grid-1x2-fill" aria-hidden="true"></i></span>
          <span class="brand-copy">
            <span class="brand-title">SMU 10</span>
            <span class="brand-subtitle">Unggul, Cerdas</span>
          </span>
        </a>
      </div>

      <nav class="sidebar-nav">
        <a class="nav-link active" href="index.php" aria-current="page">
          <span class="nav-icon"><i class="bi bi-speedometer2" aria-hidden="true"></i></span>
          <span class="nav-text">Dashboard</span>
        </a>
        <a class="nav-link" href="pengguna.php">
          <span class="nav-icon"><i class="bi bi-people" aria-hidden="true"></i></span>
          <span class="nav-text">Pengguna</span>
        </a>
        <a class="nav-link" href="jurusan.php">
          <span class="nav-icon"><i class="bi bi-bar-chart-line" aria-hidden="true"></i></span>
          <span class="nav-text">Jurusan</span>
        </a>
        <a class="nav-link" href="jalur_pendaftaran.php">
          <span class="nav-icon"><i class="bi bi-table" aria-hidden="true"></i></span>
          <span class="nav-text">Jalur Pendaftaran</span>
        </a>
        <a class="nav-link" href="calon_siswa.php">
          <span class="nav-icon"><i class="bi bi-person-badge" aria-hidden="true"></i></span>
          <span class="nav-text">Calon Siswa</span>
        </a>
        <a class="nav-link" href="pengumuman.php">
          <span class="nav-icon"><i class="bi bi-ui-checks-grid" aria-hidden="true"></i></span>
          <span class="nav-text">Pengumuman</span>
        </a>
      </nav>
    </aside>

    <div class="admin-main">
      <nav class="navbar admin-navbar navbar-expand bg-white">
        <div class="container-fluid px-3 px-lg-4">
          <button class="sidebar-toggle" type="button" data-sidebar-toggle aria-controls="adminSidebar" aria-expanded="true" aria-label="Toggle sidebar">
            <span></span>
            <span></span>
            <span></span>
          </button>

          <form class="d-none d-md-flex ms-3 flex-grow-1" role="search">
            <input class="form-control search-input" type="search" placeholder="Search users, orders, reports" aria-label="Search">
          </form>

          <div class="navbar-actions ms-auto">
            <button class="icon-button theme-toggle" type="button" data-theme-toggle aria-label="Switch color theme" title="Switch color theme">
              <i class="bi bi-moon-stars" data-theme-icon aria-hidden="true"></i>
            </button>
            <div class="dropdown">
              <button class="icon-button" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications">
                <span class="notification-dot"></span>
                <i class="bi bi-bell" aria-hidden="true"></i>
              </button>
              <div class="dropdown-menu dropdown-menu-end notification-menu">
                <div class="dropdown-header fw-bold text-body">Notifications</div>
                <a class="dropdown-item" href="users.html">
                  <span class="notification-title">New user registered</span>
                  <span class="notification-time">4 minutes ago</span>
                </a>
                <a class="dropdown-item" href="charts.html">
                  <span class="notification-title">Revenue target reached</span>
                  <span class="notification-time">32 minutes ago</span>
                </a>
                <a class="dropdown-item" href="settings.html">
                  <span class="notification-title">Security review completed</span>
                  <span class="notification-time">1 hour ago</span>
                </a>
              </div>
            </div>

            <div class="dropdown">
              <button class="profile-button dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <img class="avatar-img avatar-sm" src="assets/images/avatar/avatar.jpg" alt="Admin Hasan">
                <span class="profile-name d-none d-sm-inline">Admin Hasan</span>
              </button>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="profile.html">Profile</a></li>
                <li><a class="dropdown-item" href="settings.html">Account settings</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="login.html">Sign out</a></li>
              </ul>
            </div>
          </div>
        </div>
      </nav>

      <main class="dashboard-content">
        <div class="container-fluid px-3 px-lg-4 py-4">
          <div class="page-heading">
            <div class="page-heading-copy">
              <span class="page-icon"><i class="bi bi-person-plus" aria-hidden="true"></i></span>
              <div>
                <p class="eyebrow mb-1">Edit</p>
                <h1 class="h3 mb-1">Data Calon Siswa</h1>
                <p class="text-muted mb-0">Update an data of student candidate.</p>
              </div>
            </div>
            <div class="heading-actions"><a class="btn btn-outline-secondary btn-sm" href="calon_siswa.php"><i class="bi bi-arrow-left" aria-hidden="true"></i> Kembali</a></div>
          </div>

          <section class="row g-3">
            <div class="col-12 col-xl-8">
              <form class="panel needs-validation" method="POST" action="proses_edit_data_calon_siswa.php" enctype="multipart/form-data" novalidate>
                <input type="hidden" name="id_calon_siswa" value="<?= $user['id_calon_siswa']; ?>">
                    <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">NISN</label>
                        <input class="form-control" type="text" id="nisn" name="nisn" value="<?= $user['nisn']; ?>" disabled>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">NIK</label>
                        <input class="form-control" type="text" id="nik" name="nik" value="<?= $user['nik']; ?>" disabled>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nama Lengkap</label>
                        <input class="form-control" type="text" id="nama_lengkap" name="nama_lengkap" value="<?= $user['nama_lengkap']; ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tempat Lahir</label>
                        <input class="form-control" type="text" id="tempat_lahir" name="tempat_lahir" value="<?= $user['tempat_lahir']; ?>" disabled>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Lahir</label>
                        <input class="form-control" type="date" id="tanggal_lahir" name="tanggal_lahir" value="<?= $user['tanggal_lahir']; ?>" disabled>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Jenis Kelamin</label>
                        <div class="d-flex gap-4">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="jenis_kelamin" value="L" <?= ($jenis_kelamin == "L") ? "checked" : "" ?> >
                                <label class="form-check-label" for="jenis_kelamin">Laki-Laki</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="jenis_kelamin" value="P" <?= ($jenis_kelamin == "P") ? "checked" : "" ?> disabled>
                                <label class="form-check-label">Perempuan</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Agama</label>
                        <select class="form-select" id="agama" name="agama" disabled>
                            <option value="Islam"
                                <?= $user['agama']=='Islam' ? 'selected' : ''; ?>>
                                Islam
                            </option>
                            <option value="Islam"
                                <?= $user['agama']=='Islam' ? 'selected' : ''; ?>>
                                Islam
                            </option>
                            <option value="Katolik"
                                <?= $user['agama']=='Katolik' ? 'selected' : ''; ?>>
                                Katolik
                            </option>
                            <option value="Protestan"
                                <?= $user['agama']=='Protestan' ? 'selected' : ''; ?>>
                                Protestan
                            </option>
                            <option value="Hindu"
                                <?= $user['agama']=='Hindu' ? 'selected' : ''; ?>>
                                Hindu
                            </option>
                            <option value="Buddha"
                                <?= $user['agama']=='Buddha' ? 'selected' : ''; ?>>
                                Buddha
                            </option>
                            <option value="Konghucu"
                                <?= $user['agama']=='Konghucu' ? 'selected' : ''; ?>>
                                Konghucu
                            </option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Alamat</label>
                        <input class="form-control" type="text" id="alamat" name="alamat" value="<?= $user['alamat']; ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">No Telepon</label>
                        <input class="form-control" type="number" id="no_hp" name="no_hp" value="<?= $user['no_hp']; ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">No Telepon</label>
                        <input class="form-control" type="number" id="no_hp" name="no_hp" value="<?= $user['no_hp']; ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input class="form-control" type="email" id="email" name="email" value="<?= $user['email']; ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Asal Sekolah</label>
                        <input class="form-control" type="text" id="asal_sekolah" name="asal_sekolah" value="<?= $user['asal_sekolah']; ?>" disabled>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tahun Lulus</label>
                        <input class="form-control" type="number" id="tahun_lulus" name="tahun_lulus" value="<?= $user['tahun_lulus']; ?>" disabled>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Pasfoto</label>
                        <input class="form-control" type="text" id="foto" name="foto" value="<?= $user['foto']; ?>" disabled>
                    </div>
                    <div class="d-flex flex-wrap justify-content-end gap-2 mt-4">
                    <a class="btn btn-outline-secondary" href="calon_siswa.php">Batal</a>

                    <button class="btn btn-primary" type="submit">
                        Ubah Data
                    </button>
                </div>
                </div>
                

                </form>
            </div>
            <div class="col-12 col-xl-4">
              <div class="panel h-100">
                <h2 class="h5 mb-3 section-title"><i class="bi bi-list-check" aria-hidden="true"></i><span>Access Checklist</span></h2>
                <div class="activity-list">
                  <div class="activity-item"><span class="activity-dot bg-success"></span><div><p class="mb-1 fw-semibold">Assign role</p><p class="text-muted small mb-0">Start with the least privileged role.</p></div></div>
                  <div class="activity-item"><span class="activity-dot bg-primary"></span><div><p class="mb-1 fw-semibold">Add team</p><p class="text-muted small mb-0">Team ownership controls dashboards.</p></div></div>
                  <div class="activity-item"><span class="activity-dot bg-warning"></span><div><p class="mb-1 fw-semibold">Send invite</p><p class="text-muted small mb-0">Users receive activation by email.</p></div></div>
                </div>
              </div>
            </div>
          </section>
        </div>
      </main>

      <footer class="admin-footer">
        <div class="container-fluid px-3 px-lg-4">
          <span>Copyright 2026 adminHMD. <br> Developed by <a target="_blank" class="fw-bold text-success" href="https://github.com/HasanMahmudDev">Md. Hasan Mahmud</a> • Distributed by <a target="_blank" class="fw-bold text-success" href="https://themewagon.com">ThemeWagon</a> </span>
          <span>Professional dashboard template.</span>
          <span>Validated user creation form.</span>
        </div>
      </footer>
    </div>
  </div>

  <script src="assets/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/main.js"></script>
</body>
</html>

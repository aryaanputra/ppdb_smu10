<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include "koneksi.php";

$id = $_GET['id'];

$query = mysqli_query($koneksi, "SELECT * FROM calon_siswa WHERE id_calon_siswa='$id'");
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
  <script src="assets/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/main.js"></script>
</body>
</html>

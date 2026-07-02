<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="adminHMD professional admin dashboard template">
  <title>Calon Siswa | SMU 10</title>

  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/vendors/bootstrap-icons/bootstrap-icons.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
              <form class="panel needs-validation" method="POST" action="proses_tambah_data_calon_siswa.php" enctype="multipart/form-data" novalidate>
                <div class="row g-3">
                    <p class="text-muted mb-0"><b><i>Data Siswa</i></b></p>
                    <div class="col-md-6">
                        <label class="form-label">NISN</label>
                        <input class="form-control" type="text" id="nisn" name="nisn" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">NIK</label>
                        <input class="form-control" type="text" id="nik" name="nik" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nama Lengkap</label>
                        <input class="form-control" type="text" id="nama_lengkap" name="nama_lengkap" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tempat Lahir</label>
                        <input class="form-control" type="text" id="tempat_lahir" name="tempat_lahir" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Lahir</label>
                        <input class="form-control" type="date" id="tanggal_lahir" name="tanggal_lahir" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Jenis Kelamin</label>
                        <div class="d-flex gap-4">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="jenis_kelamin" id="jenis_kelamin" value="L" required>
                                <label class="form-check-label" for="jenis_kelamin"> Laki-Laki </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="jenis_kelamin" id="jenis_kelamin" value="P" required>
                                <label class="form-check-label" for="jenis_kelamin"> Perempuan </label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Agama</label>
                        <select class="form-select" id="agama" name="agama" required>
                            <option value="">-</option>
                            <option value="Islam">Islam</option>
                            <option value="Katolik">Katolik</option>
                            <option value="Protestan">Protestan</option>
                            <option value="Hindu">Hindu</option>
                            <option value="Buddha">Buddha</option>
                            <option value="Konghucu">Konghucu</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Alamat</label>
                        <input class="form-control" type="text" id="alamat" name="alamat" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">No Telepon</label>
                        <input class="form-control" type="number" id="no_hp" name="no_hp" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input class="form-control" type="email" id="email" name="email" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Asal Sekolah</label>
                        <input class="form-control" type="text" id="asal_sekolah" name="asal_sekolah" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tahun Lulus</label>
                        <input class="form-control" type="number" id="tahun_lulus" name="tahun_lulus" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Foto</label>
                        <input class="form-control" type="file" id="foto" name="foto" required>
                    </div>
                </div>
                <div class="d-flex flex-wrap justify-content-end gap-2 mt-4">
                    <a class="btn btn-outline-secondary" href="calon_siswa.php">Batal</a>

                    <button class="btn btn-primary" type="submit">
                        Simpan Data
                    </button>
                </div>
                </form>
  <script src="assets/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/main.js"></script>
</body>
</html>

<?php
include "koneksi.php";

$id = $_GET['id'];

$query = mysqli_query($koneksi, "SELECT * FROM jalur_pendaftaran WHERE id_jalur='$id'");
$user = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="adminHMD professional admin dashboard template">
  <title>Jalur Pendaftaran | SMU 10</title>

  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/vendors/bootstrap-icons/bootstrap-icons.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
              <form class="panel needs-validation" method="POST" action="proses_edit_data_jalur_pendaftaran.php" novalidate>
                <input type="hidden" name="id_jalur" value="<?= $user['id_jalur']; ?>">
                    <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Jalur</label>
                        <input class="form-control" type="text" id="nama_jalur" name="nama_jalur" value="<?= $user['nama_jalur']; ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kuota</label>
                        <input class="form-control" type="text" id="kuota" name="kuota" value="<?= $user['kuota']; ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Keterangan</label>
                        <input class="form-control" type="text" id="keterangan" name="keterangan" value="<?= $user['keterangan']; ?>" required>
                    </div>
                </div>
                <div class="d-flex flex-wrap justify-content-end gap-2 mt-4">
                    <a class="btn btn-outline-secondary" href="jalur_pendaftaran.php">Batal</a>

                    <button class="btn btn-primary" type="submit">
                        Ubah Data
                    </button>
                </div>

                </form>
  <script src="assets/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/main.js"></script>
</body>
</html>

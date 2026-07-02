<?php
include 'koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($koneksi,
    "SELECT * FROM jurusan WHERE id_jurusan='$id'");

$user = mysqli_fetch_assoc($query);
?>
              <form class="panel needs-validation" method="POST" action="proses_edit_data_jurusan.php" novalidate>
                <input type="hidden" name="id_jurusan" value="<?= $user['id_jurusan']; ?>">
                    <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Jurusan</label>
                        <input class="form-control" type="text" id="nama_jurusan" name="nama_jurusan" value="<?= $user['nama_jurusan']; ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Deskripsi</label>
                        <input class="form-control" type="text" id="deskripsi" name="deskripsi" value="<?= $user['deskripsi']; ?>" required>
                    </div>
                </div>
                <div class="d-flex flex-wrap justify-content-end gap-2 mt-4">
                    <a class="btn btn-outline-secondary" href="pengguna.php">Batal</a>

                    <button class="btn btn-primary" type="submit">
                        Ubah Data
                    </button>
                </div>

                </form>
  <script src="assets/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/main.js"></script>
</body>
</html>

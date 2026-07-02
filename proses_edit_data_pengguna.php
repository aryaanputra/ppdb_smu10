<?php
include "koneksi.php";

$id = $_POST['id_user'];
$nama = $_POST['nama_user'];
$email = $_POST['email'];
$telp = $_POST['no_telp'];
$username = $_POST['username'];

$query = mysqli_query($koneksi, "
    UPDATE users SET
    nama_user='$nama',
    email='$email',
    no_telp='$telp',
    username='$username'
    WHERE id_user='$id'
");

if ($query) {
    echo "<script>
        alert('Data berhasil diupdate');
        window.location.href='pengguna.php';
    </script>";
} else {
    echo mysqli_error($koneksi);
}
?>
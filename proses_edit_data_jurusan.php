<?php
include 'koneksi.php';

$id_jurusan   = $_POST['id_jurusan'];
$nama_jurusan = $_POST['nama_jurusan'];
$deskripsi     = $_POST['deskripsi'];

mysqli_query($koneksi,"UPDATE jurusan SET nama_jurusan='$nama_jurusan', deskripsi='$deskripsi' WHERE id_jurusan='$id_jurusan'");

header("Location: jurusan.php");
exit;
?>
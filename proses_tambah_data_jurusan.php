<?php
include 'koneksi.php';

$nama_jurusan = $_POST['nama_jurusan'];
$deskripsi     = $_POST['deskripsi'];

mysqli_query($koneksi,"
    INSERT INTO jurusan
    (nama_jurusan,deskripsi)
    VALUES
    ('$nama_jurusan','$deskripsi')
");

header("Location: jurusan.php");
exit;
?>
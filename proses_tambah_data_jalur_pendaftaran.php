<?php
include 'koneksi.php';

$nama_jalur = $_POST['nama_jalur'];
$kuota     = $_POST['kuota'];
$keterangan     = $_POST['keterangan'];

mysqli_query($koneksi,"
    INSERT INTO jalur_pendaftaran
    (nama_jalur,kuota, keterangan)
    VALUES
    ('$nama_jalur','$kuota', '$keterangan')
");

header("Location: jalur_pendaftaran.php");
exit;
?>
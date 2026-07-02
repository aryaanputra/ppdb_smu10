<?php
include 'koneksi.php';

$id_jalur       = $_POST['id_jalur'];
$nama_jalur     = $_POST['nama_jalur'];
$kuota          = $_POST['kuota'];
$keterangan     = $_POST['keterangan'];

mysqli_query($koneksi,"UPDATE jalur_pendaftaran SET nama_jalur='$nama_jalur', kuota='$kuota', keterangan='$keterangan' WHERE id_jalur='$id_jalur'");

header("Location: jalur_pendaftaran.php");
exit;
?>
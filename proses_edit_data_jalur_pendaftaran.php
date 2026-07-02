<?php
include "koneksi.php";

$id = $_POST['id_jalur'];
$nama_jalur = $_POST['nama_jalur'];
$kuota = $_POST['kuota'];
$keterangan = $_POST['keterangan'];

$query = mysqli_query($koneksi, "
    UPDATE jalur_pendaftaran SET
    nama_jalur='$nama_jalur',
    kuota='$kuota',
    keterangan='$keterangan'
    WHERE id_jalur='$id'
");

if ($query) {
    echo "<script>
        alert('Data berhasil diupdate');
        window.location.href='jalur_pendaftaran.php';
    </script>";
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>
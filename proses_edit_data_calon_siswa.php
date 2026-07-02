<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'koneksi.php';

$id_calon_siswa = $_POST['id_calon_siswa'];
$nama_lengkap   = $_POST['nama_lengkap'];
$jenis_kelamin  = $_POST['jenis_kelamin'];
$alamat         = $_POST['alamat'];
$no_hp          = $_POST['no_hp'];
$email          = $_POST['email'];

$foto = $_FILES['foto']['name'];
$tmp  = $_FILES['foto']['tmp_name'];

if ($foto != "") {
    $folder = "uploads/foto_siswa/";
    $nama_baru = time() . "_" . $foto;
    move_uploaded_file($tmp, $folder . $nama_baru);
    mysqli_query($koneksi, "UPDATE calon_siswa SET 
        nama_lengkap='$nama_lengkap',
        jenis_kelamin='$jenis_kelamin',
        alamat='$alamat',
        no_hp='$no_hp',
        email='$email',
        foto='$nama_baru'
        WHERE id_calon_siswa='$id_calon_siswa'
    ");

} else {
    mysqli_query($koneksi, "UPDATE calon_siswa SET 
        nama_lengkap='$nama_lengkap',
        jenis_kelamin='$jenis_kelamin',
        alamat='$alamat',
        no_hp='$no_hp',
        email='$email'
        WHERE id_calon_siswa='$id_calon_siswa'
    ");
}

header("Location: calon_siswa.php");
exit;
?>
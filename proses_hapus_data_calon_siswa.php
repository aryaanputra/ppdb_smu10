<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'koneksi.php';

if (!isset($_GET['id_calon_siswa'])) {
    die("ID Calon Siswa tidak ditemukan.");
}

$id_calon_siswa = $_GET['id_calon_siswa'];

$query = mysqli_query($koneksi,
    "DELETE FROM calon_siswa WHERE id_calon_siswa = '$id_calon_siswa'"
);

if (!$query) {
    die("Gagal menghapus data: " . mysqli_error($koneksi));
}

header("Location: calon_siswa.php");
exit;
?>
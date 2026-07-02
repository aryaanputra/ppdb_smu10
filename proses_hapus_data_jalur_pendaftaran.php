<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'koneksi.php';

if (!isset($_GET['id_jalur'])) {
    die("ID Jalur Pendaftaran tidak ditemukan.");
}

$id_jalur = $_GET['id_jalur'];

$query = mysqli_query($koneksi,
    "DELETE FROM jalur_pendaftaran WHERE id_jalur = '$id_jalur'"
);

if (!$query) {
    die("Gagal menghapus data: " . mysqli_error($koneksi));
}

header("Location: jalur_pendaftaran.php");
exit;
?>
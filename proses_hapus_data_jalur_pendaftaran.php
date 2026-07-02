<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "koneksi.php";

// Cek apakah ID dikirim
if (!isset($_POST['id']) || empty($_POST['id'])) {
    echo "ID tidak ditemukan";
    exit;
}

$id = mysqli_real_escape_string($koneksi, $_POST['id']);

// Hapus data
$query = mysqli_query($koneksi, "DELETE FROM jalur_pendaftaran WHERE id_jalur = '$id'");

if ($query) {
    echo "success";
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>
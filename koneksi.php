<?php

$host     = "localhost";
$username = "root";
$password = "";
$database = "ppdb_smu10";

$koneksi = mysqli_connect($host, $username, $password, $database);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// echo "Koneksi berhasil";
?>
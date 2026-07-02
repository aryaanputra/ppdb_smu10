<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'koneksi.php';

$nisn           = $_POST['nisn'];
$nik            = $_POST['nik'];
$nama_lengkap   = $_POST['nama_lengkap'];
$jenis_kelamin  = $_POST['jenis_kelamin'];
$tempat_lahir   = $_POST['tempat_lahir'];
$tanggal_lahir  = $_POST['tanggal_lahir'];
$agama          = $_POST['agama'];
$alamat         = $_POST['alamat'];
$no_hp          = $_POST['no_hp'];
$email          = $_POST['email'];
$asal_sekolah   = $_POST['asal_sekolah'];
$tahun_lulus    = $_POST['tahun_lulus'];

$foto = '';

if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0){

    $nama_foto = time().'_'.$_FILES['foto']['name'];

$target = __DIR__ . '/uploads/foto_siswa/' . $nama_foto;

if(move_uploaded_file($_FILES['foto']['tmp_name'], $target)){
    echo "Upload berhasil";
} else {
    echo "Upload gagal";
}

    $foto = $nama_foto;
}

$query = mysqli_query($koneksi,"
    INSERT INTO calon_siswa
    (
        nik,
        nisn,
        nama_lengkap,
        jenis_kelamin,
        tempat_lahir,
        tanggal_lahir,
        agama,
        alamat,
        no_hp,
        email,
        asal_sekolah,
        tahun_lulus,
        foto
    )
    VALUES
    (
        '$nik',
        '$nisn',
        '$nama_lengkap',
        '$jenis_kelamin',
        '$tempat_lahir',
        '$tanggal_lahir',
        '$agama',
        '$alamat',
        '$no_hp',
        '$email',
        '$asal_sekolah',
        '$tahun_lulus',
        '$foto'
    )
");

if(!$query){
    die("Gagal menyimpan data: ".mysqli_error($koneksi));
}

header("Location: calon_siswa.php");
exit;
?>
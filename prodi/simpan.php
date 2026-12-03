<?php
require '../koneksi.php';

$kode_prodi = mysqli_real_escape_string($conn, trim($_POST['kode_prodi']));
$prodi      = mysqli_real_escape_string($conn, $_POST['prodi']);

if (empty($kode_prodi) || empty($prodi)) {
    die("Data tidak lengkap. <a href='tambah.php'>Kembali</a>");
}

// Cek kode_prodi sudah ada atau belum (primary key)
$cek = mysqli_query($conn, "SELECT kode_prodi FROM prodi WHERE kode_prodi='$kode_prodi'");
if (mysqli_num_rows($cek) > 0) {
    die("Kode Prodi sudah digunakan. <a href='tambah.php'>Kembali</a>");
}

$q = "INSERT INTO prodi (kode_prodi, prodi) VALUES ('$kode_prodi', '$prodi')";
mysqli_query($conn, $q);

header("Location: prodi.php");
exit;
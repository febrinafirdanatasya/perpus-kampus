<?php
require '../koneksi.php';

$nama_kategori = mysqli_real_escape_string($conn, $_POST['nama_kategori']);
$deskripsi     = mysqli_real_escape_string($conn, $_POST['deskripsi']);
$rak_lokasi    = mysqli_real_escape_string($conn, $_POST['rak_lokasi']);

if (empty($nama_kategori)) {
    die("Nama kategori wajib diisi. <a href='tambah.php'>Kembali</a>");
}

$q = "INSERT INTO kategori (nama_kategori, deskripsi, rak_lokasi) 
      VALUES ('$nama_kategori', '$deskripsi', '$rak_lokasi')";
mysqli_query($conn, $q);

header("Location: kategori.php");
exit;
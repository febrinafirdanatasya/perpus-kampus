<?php
require '../koneksi.php';

$id_kategori   = (int) $_POST['id_kategori'];
$nama_kategori = mysqli_real_escape_string($conn, $_POST['nama_kategori']);
$deskripsi     = mysqli_real_escape_string($conn, $_POST['deskripsi']);
$rak_lokasi    = mysqli_real_escape_string($conn, $_POST['rak_lokasi']);

$q = "UPDATE kategori 
      SET nama_kategori='$nama_kategori', deskripsi='$deskripsi', rak_lokasi='$rak_lokasi'
      WHERE id_kategori=$id_kategori";
mysqli_query($conn, $q);

header("Location: kategori.php");
exit;
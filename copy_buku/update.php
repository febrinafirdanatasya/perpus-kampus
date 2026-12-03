<?php
require '../koneksi.php';

$kode_copy_buku = mysqli_real_escape_string($conn, $_POST['kode_copy_buku']);
$id_buku        = (int) $_POST['id_buku'];
$kondisi        = mysqli_real_escape_string($conn, $_POST['kondisi']);

$q = "UPDATE copy_buku 
      SET id_buku=$id_buku, kondisi='$kondisi'
      WHERE kode_copy_buku='$kode_copy_buku'";
mysqli_query($conn, $q);

header("Location: copy_buku.php");
exit;
<?php
require '../koneksi.php';

$id_buku    = (int) $_POST['id_buku'];
$judul      = mysqli_real_escape_string($conn, $_POST['judul']);
$pengarang  = mysqli_real_escape_string($conn, $_POST['pengarang']);
$penerbit   = mysqli_real_escape_string($conn, $_POST['penerbit']);
$id_kategori = (int) $_POST['id_kategori'];
$rak_lokasi = mysqli_real_escape_string($conn, $_POST['rak_lokasi']);

$q = "UPDATE buku 
      SET judul='$judul', pengarang='$pengarang', penerbit='$penerbit', 
          id_kategori=$id_kategori, rak_lokasi='$rak_lokasi'
      WHERE id_buku=$id_buku";
mysqli_query($conn, $q);

header("Location: buku.php");
exit;
<?php
require '../koneksi.php';

$judul      = mysqli_real_escape_string($conn, $_POST['judul']);
$pengarang  = mysqli_real_escape_string($conn, $_POST['pengarang']);
$penerbit   = mysqli_real_escape_string($conn, $_POST['penerbit']);
$id_kategori = (int) $_POST['id_kategori'];
$rak_lokasi = mysqli_real_escape_string($conn, $_POST['rak_lokasi']);

if (empty($judul) || empty($id_kategori)) {
    die("Data tidak lengkap. <a href='tambah.php'>Kembali</a>");
}

$q = "INSERT INTO buku (judul, pengarang, penerbit, id_kategori, rak_lokasi) 
      VALUES ('$judul', '$pengarang', '$penerbit', $id_kategori, '$rak_lokasi')";
mysqli_query($conn, $q);

header("Location: buku.php");
exit;
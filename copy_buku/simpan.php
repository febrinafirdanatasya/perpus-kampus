<?php
require '../koneksi.php';

$kode_copy_buku = mysqli_real_escape_string($conn, trim($_POST['kode_copy_buku']));
$id_buku        = (int) $_POST['id_buku'];
$kondisi        = mysqli_real_escape_string($conn, $_POST['kondisi']);

if (empty($kode_copy_buku) || empty($id_buku)) {
    die("Data tidak lengkap. <a href='tambah.php'>Kembali</a>");
}

// Cek kode_copy_buku sudah ada atau belum (primary key)
$cek = mysqli_query($conn, "SELECT kode_copy_buku FROM copy_buku WHERE kode_copy_buku='$kode_copy_buku'");
if (mysqli_num_rows($cek) > 0) {
    die("Kode Copy sudah digunakan. <a href='tambah.php'>Kembali</a>");
}

$q = "INSERT INTO copy_buku (kode_copy_buku, id_buku, kondisi) 
      VALUES ('$kode_copy_buku', $id_buku, '$kondisi')";
mysqli_query($conn, $q);

header("Location: copy_buku.php");
exit;
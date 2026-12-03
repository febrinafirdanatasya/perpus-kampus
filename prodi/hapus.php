<?php
require '../koneksi.php';

$kode = mysqli_real_escape_string($conn, $_GET['kode']);

$cek = mysqli_query($conn, "SELECT COUNT(*) total FROM mahasiswa WHERE kode_prodi='$kode'");
$jumlah = mysqli_fetch_assoc($cek)['total'];

if ($jumlah > 0) {
    die("Prodi ini masih digunakan oleh $jumlah mahasiswa, tidak bisa dihapus. <a href='prodi.php'>Kembali</a>");
}

mysqli_query($conn, "DELETE FROM prodi WHERE kode_prodi='$kode'");

header("Location: prodi.php");
exit;
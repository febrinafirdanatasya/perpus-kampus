<?php
require '../koneksi.php';

$id_pinjam      = (int) $_POST['id_pinjam'];
$kode_copy_buku = mysqli_real_escape_string($conn, $_POST['kode_copy_buku']);
$jumlah         = (int) $_POST['jumlah'];
$denda          = (int) $_POST['denda'];

if (empty($id_pinjam) || empty($kode_copy_buku)) {
    die("Data tidak lengkap. <a href='tambah.php'>Kembali</a>");
}

$q = "INSERT INTO detail_peminjaman (id_pinjam, kode_copy_buku, jumlah, denda) 
      VALUES ($id_pinjam, '$kode_copy_buku', $jumlah, $denda)";
mysqli_query($conn, $q);

header("Location: detail.php");
exit;
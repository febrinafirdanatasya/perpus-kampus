<?php
require '../koneksi.php';

$id_pinjam   = (int) $_POST['id_pinjam'];
$id_detail   = (int) $_POST['id_detail'];
$tgl_pinjam  = mysqli_real_escape_string($conn, $_POST['tgl_pinjam']);
$tgl_kembali = mysqli_real_escape_string($conn, $_POST['tgl_kembali']);
$status      = mysqli_real_escape_string($conn, $_POST['status']);
$denda       = (int) $_POST['denda'];

// Update tabel peminjaman
$q1 = "UPDATE peminjaman 
       SET tgl_pinjam='$tgl_pinjam', tgl_kembali='$tgl_kembali', status='$status' 
       WHERE id_pinjam=$id_pinjam";
mysqli_query($conn, $q1);

// Update denda di detail_peminjaman
$q2 = "UPDATE detail_peminjaman SET denda=$denda WHERE id_detail=$id_detail";
mysqli_query($conn, $q2);

header("Location: peminjaman.php");
exit;
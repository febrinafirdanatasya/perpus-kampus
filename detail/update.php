<?php
require '../koneksi.php';

$id_detail = (int) $_POST['id_detail'];
$jumlah    = (int) $_POST['jumlah'];
$denda     = (int) $_POST['denda'];

$q = "UPDATE detail_peminjaman SET jumlah=$jumlah, denda=$denda WHERE id_detail=$id_detail";
mysqli_query($conn, $q);

header("Location: detail.php");
exit;
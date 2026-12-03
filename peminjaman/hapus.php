<?php
require '../koneksi.php';

$id = (int) $_GET['id'];

// Gunakan PROCEDURE hapus_peminjaman
mysqli_query($conn, "CALL hapus_peminjaman($id)");

header("Location: peminjaman.php");
exit;
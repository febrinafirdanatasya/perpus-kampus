<?php
require '../koneksi.php';

$nim = mysqli_real_escape_string($conn, $_GET['nim']);

// Hapus detail_peminjaman milik mahasiswa ini
mysqli_query($conn, "
    DELETE dp FROM detail_peminjaman dp
    JOIN peminjaman p ON p.id_pinjam = dp.id_pinjam
    WHERE p.nim='$nim'
");

// Hapus peminjaman milik mahasiswa ini
mysqli_query($conn, "DELETE FROM peminjaman WHERE nim='$nim'");

// Hapus data mahasiswa
mysqli_query($conn, "DELETE FROM mahasiswa WHERE nim='$nim'");

header("Location: mahasiswa.php");
exit;
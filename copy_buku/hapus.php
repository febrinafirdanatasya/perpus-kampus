<?php
require '../koneksi.php';

$kode = mysqli_real_escape_string($conn, $_GET['kode']);

// Cek apakah sedang dipinjam/terlambat
$cek = mysqli_query($conn, "
    SELECT p.status FROM detail_peminjaman dp
    JOIN peminjaman p ON p.id_pinjam = dp.id_pinjam
    WHERE dp.kode_copy_buku = '$kode' AND p.status IN ('dipinjam','terlambat')
");

if (mysqli_num_rows($cek) > 0) {
    die("Copy buku ini sedang dipinjam, tidak bisa dihapus. <a href='copy_buku.php'>Kembali</a>");
}

// Hapus riwayat detail_peminjaman (yang sudah 'kembali') terkait copy ini
mysqli_query($conn, "DELETE FROM detail_peminjaman WHERE kode_copy_buku='$kode'");

// Hapus copy buku
mysqli_query($conn, "DELETE FROM copy_buku WHERE kode_copy_buku='$kode'");

header("Location: copy_buku.php");
exit;
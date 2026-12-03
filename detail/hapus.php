<?php
require '../koneksi.php';

$id = (int) $_GET['id'];

// Cari id_pinjam dari detail ini
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id_pinjam FROM detail_peminjaman WHERE id_detail=$id"));
if (!$row) die("Data tidak ditemukan. <a href='detail.php'>Kembali</a>");

$id_pinjam = $row['id_pinjam'];

// Cek apakah ini satu-satunya detail untuk transaksi ini
$cek = mysqli_query($conn, "SELECT COUNT(*) total FROM detail_peminjaman WHERE id_pinjam=$id_pinjam");
$jumlah = mysqli_fetch_assoc($cek)['total'];

if ($jumlah <= 1) {
    die("Ini adalah satu-satunya buku dalam transaksi #$id_pinjam. Hapus seluruh transaksi melalui menu Peminjaman jika ingin menghapusnya. <a href='detail.php'>Kembali</a>");
}

mysqli_query($conn, "DELETE FROM detail_peminjaman WHERE id_detail=$id");

header("Location: detail.php");
exit;
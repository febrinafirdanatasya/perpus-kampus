<?php
require '../koneksi.php';

$id = (int) $_GET['id'];

// Cek apakah masih ada buku dengan kategori ini
$cek = mysqli_query($conn, "SELECT COUNT(*) total FROM buku WHERE id_kategori=$id");
$jumlah = mysqli_fetch_assoc($cek)['total'];

if ($jumlah > 0) {
    die("Kategori ini masih digunakan oleh $jumlah buku, tidak bisa dihapus. <a href='kategori.php'>Kembali</a>");
}

mysqli_query($conn, "DELETE FROM kategori WHERE id_kategori=$id");

header("Location: kategori.php");
exit;
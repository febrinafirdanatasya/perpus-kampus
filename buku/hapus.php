<?php
require '../koneksi.php';

$id = (int) $_GET['id'];

// Hapus detail_peminjaman yang merujuk ke copy_buku dari buku ini
mysqli_query($conn, "
    DELETE dp FROM detail_peminjaman dp
    JOIN copy_buku c ON c.kode_copy_buku = dp.kode_copy_buku
    WHERE c.id_buku = $id
");

// Hapus copy_buku milik buku ini
mysqli_query($conn, "DELETE FROM copy_buku WHERE id_buku = $id");

// Hapus data buku
mysqli_query($conn, "DELETE FROM buku WHERE id_buku = $id");

header("Location: buku.php");
exit;
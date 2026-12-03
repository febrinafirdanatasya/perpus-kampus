<?php
require '../koneksi.php';

$nim            = mysqli_real_escape_string($conn, $_POST['nim']);
$kode_copy_buku = mysqli_real_escape_string($conn, $_POST['kode_copy_buku']);
$tgl_pinjam     = mysqli_real_escape_string($conn, $_POST['tgl_pinjam']);
$tgl_kembali    = mysqli_real_escape_string($conn, $_POST['tgl_kembali']);

if (empty($nim) || empty($kode_copy_buku)) {
    die("Data tidak lengkap. <a href='tambah.php'>Kembali</a>");
}

// Insert ke tabel peminjaman
$q1 = "INSERT INTO peminjaman (nim, tgl_pinjam, tgl_kembali, status) 
       VALUES ('$nim', '$tgl_pinjam', '$tgl_kembali', 'dipinjam')";
mysqli_query($conn, $q1);

$id_pinjam = mysqli_insert_id($conn);

// Insert ke tabel detail_peminjaman
$q2 = "INSERT INTO detail_peminjaman (id_pinjam, kode_copy_buku, jumlah, denda) 
       VALUES ($id_pinjam, '$kode_copy_buku', 1, 0)";
mysqli_query($conn, $q2);

header("Location: peminjaman.php");
exit;
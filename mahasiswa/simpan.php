<?php
require '../koneksi.php';

$nim        = mysqli_real_escape_string($conn, $_POST['nim']);
$nama       = mysqli_real_escape_string($conn, $_POST['nama']);
$email      = mysqli_real_escape_string($conn, $_POST['email']);
$no_telp    = mysqli_real_escape_string($conn, $_POST['no_telp']);
$kode_prodi = mysqli_real_escape_string($conn, $_POST['kode_prodi']);
$angkatan   = (int) $_POST['angkatan'];

if (empty($nim) || empty($nama) || empty($kode_prodi)) {
    die("Data tidak lengkap. <a href='tambah.php'>Kembali</a>");
}

// Cek NIM sudah ada atau belum
$cek = mysqli_query($conn, "SELECT nim FROM mahasiswa WHERE nim='$nim'");
if (mysqli_num_rows($cek) > 0) {
    die("NIM sudah terdaftar. <a href='tambah.php'>Kembali</a>");
}

$q = "INSERT INTO mahasiswa (nim, nama, email, no_telp, kode_prodi, angkatan) 
      VALUES ('$nim', '$nama', '$email', '$no_telp', '$kode_prodi', $angkatan)";
mysqli_query($conn, $q);

header("Location: mahasiswa.php");
exit;
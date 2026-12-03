<?php
require '../koneksi.php';

$nim_lama   = mysqli_real_escape_string($conn, $_POST['nim_lama']);
$nim        = mysqli_real_escape_string($conn, $_POST['nim']);
$nama       = mysqli_real_escape_string($conn, $_POST['nama']);
$email      = mysqli_real_escape_string($conn, $_POST['email']);
$no_telp    = mysqli_real_escape_string($conn, $_POST['no_telp']);
$kode_prodi = mysqli_real_escape_string($conn, $_POST['kode_prodi']);
$angkatan   = (int) $_POST['angkatan'];

// Jika NIM diubah, cek dulu apakah NIM baru sudah dipakai mahasiswa lain
if ($nim !== $nim_lama) {
    $cek = mysqli_query($conn, "SELECT nim FROM mahasiswa WHERE nim='$nim'");
    if (mysqli_num_rows($cek) > 0) {
        die("NIM baru sudah dipakai mahasiswa lain. <a href='edit.php?nim=".urlencode($nim_lama)."'>Kembali</a>");
    }
}

$q = "UPDATE mahasiswa 
      SET nim='$nim', nama='$nama', email='$email', no_telp='$no_telp', 
          kode_prodi='$kode_prodi', angkatan=$angkatan
      WHERE nim='$nim_lama'";
mysqli_query($conn, $q);

header("Location: mahasiswa.php");
exit;
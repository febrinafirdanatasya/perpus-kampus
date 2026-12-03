<?php
require '../koneksi.php';

$kode_prodi = mysqli_real_escape_string($conn, $_POST['kode_prodi']);
$prodi      = mysqli_real_escape_string($conn, $_POST['prodi']);

$q = "UPDATE prodi SET prodi='$prodi' WHERE kode_prodi='$kode_prodi'";
mysqli_query($conn, $q);

header("Location: prodi.php");
exit;
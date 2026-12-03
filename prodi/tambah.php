<?php
require '../koneksi.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Prodi</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<h1>Tambah Program Studi</h1>

<form action="simpan.php" method="post">

    <label>Kode Prodi</label>
    <input type="text" name="kode_prodi" maxlength="10" placeholder="Contoh: 16" required>

    <label>Nama Prodi</label>
    <input type="text" name="prodi" maxlength="100" required>

    <button type="submit">Simpan</button>
</form>

<p><a href="prodi.php">Kembali</a></p>

</body>
</html>
<?php
require '../koneksi.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kategori</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<h1>Tambah Kategori</h1>

<form action="simpan.php" method="post">

    <label>Nama Kategori</label>
    <input type="text" name="nama_kategori" maxlength="100" required>

    <label>Deskripsi</label>
    <input type="text" name="deskripsi" placeholder="Opsional">

    <label>Rak Lokasi</label>
    <input type="text" name="rak_lokasi" maxlength="50" placeholder="Contoh: A1">

    <button type="submit">Simpan</button>
</form>

<p><a href="kategori.php">Kembali</a></p>

</body>
</html>
<?php
require '../koneksi.php';

$id = (int) $_GET['id'];

$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM kategori WHERE id_kategori=$id"));
if (!$row) die("Data tidak ditemukan. <a href='kategori.php'>Kembali</a>");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Kategori</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<h1>Edit Kategori</h1>

<form action="update.php" method="post">
    <input type="hidden" name="id_kategori" value="<?= $row['id_kategori'] ?>">

    <label>Nama Kategori</label>
    <input type="text" name="nama_kategori" maxlength="100" value="<?= htmlspecialchars($row['nama_kategori']) ?>" required>

    <label>Deskripsi</label>
    <input type="text" name="deskripsi" value="<?= htmlspecialchars($row['deskripsi']) ?>">

    <label>Rak Lokasi</label>
    <input type="text" name="rak_lokasi" maxlength="50" value="<?= htmlspecialchars($row['rak_lokasi']) ?>">

    <button type="submit">Update</button>
</form>

<p><a href="kategori.php">Kembali</a></p>

</body>
</html>
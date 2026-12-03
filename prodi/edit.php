<?php
require '../koneksi.php';

$kode = mysqli_real_escape_string($conn, $_GET['kode']);

$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM prodi WHERE kode_prodi='$kode'"));
if (!$row) die("Data tidak ditemukan. <a href='prodi.php'>Kembali</a>");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Prodi</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<h1>Edit Program Studi</h1>

<form action="update.php" method="post">
    <input type="hidden" name="kode_prodi" value="<?= htmlspecialchars($row['kode_prodi']) ?>">

    <label>Kode Prodi</label>
    <div class="readonly"><?= htmlspecialchars($row['kode_prodi']) ?></div>

    <label>Nama Prodi</label>
    <input type="text" name="prodi" maxlength="100" value="<?= htmlspecialchars($row['prodi']) ?>" required>

    <button type="submit">Update</button>
</form>

<p><a href="prodi.php">Kembali</a></p>

</body>
</html>
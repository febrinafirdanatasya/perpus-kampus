<?php
require '../koneksi.php';

$id = (int) $_GET['id'];

$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM buku WHERE id_buku=$id"));
if (!$row) die("Data tidak ditemukan. <a href='buku.php'>Kembali</a>");

$kategori = mysqli_query($conn, "SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<h1>Edit Buku</h1>

<form action="update.php" method="post">
    <input type="hidden" name="id_buku" value="<?= $row['id_buku'] ?>">

    <label>Judul</label>
    <input type="text" name="judul" maxlength="150" value="<?= htmlspecialchars($row['judul']) ?>" required>

    <label>Pengarang</label>
    <input type="text" name="pengarang" maxlength="100" value="<?= htmlspecialchars($row['pengarang']) ?>" required>

    <label>Penerbit</label>
    <input type="text" name="penerbit" maxlength="100" value="<?= htmlspecialchars($row['penerbit']) ?>" required>

    <label>Kategori</label>
    <select name="id_kategori" required>
        <?php while ($k = mysqli_fetch_assoc($kategori)) { ?>
            <option value="<?= $k['id_kategori'] ?>" <?= $k['id_kategori']==$row['id_kategori'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($k['nama_kategori']) ?>
            </option>
        <?php } ?>
    </select>

    <label>Rak Lokasi</label>
    <input type="text" name="rak_lokasi" maxlength="50" value="<?= htmlspecialchars($row['rak_lokasi']) ?>" required>

    <button type="submit">Update</button>
</form>

<p><a href="buku.php">Kembali</a></p>

</body>
</html>
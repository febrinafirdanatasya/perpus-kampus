<?php
require '../koneksi.php';

$kategori = mysqli_query($conn, "SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Buku</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<h1>Tambah Buku</h1>

<form action="simpan.php" method="post">

    <label>Judul</label>
    <input type="text" name="judul" maxlength="150" required>

    <label>Pengarang</label>
    <input type="text" name="pengarang" maxlength="100" required>

    <label>Penerbit</label>
    <input type="text" name="penerbit" maxlength="100" required>

    <label>Kategori</label>
    <select name="id_kategori" required>
        <option value="">-- Pilih Kategori --</option>
        <?php while ($k = mysqli_fetch_assoc($kategori)) { ?>
            <option value="<?= $k['id_kategori'] ?>"><?= htmlspecialchars($k['nama_kategori']) ?></option>
        <?php } ?>
    </select>

    <label>Rak Lokasi</label>
    <input type="text" name="rak_lokasi" maxlength="50" placeholder="Contoh: A1" required>

    <button type="submit">Simpan</button>
</form>

<p><a href="buku.php">Kembali</a></p>

</body>
</html>
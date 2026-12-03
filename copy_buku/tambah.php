<?php
require '../koneksi.php';

$buku = mysqli_query($conn, "SELECT id_buku, judul FROM buku ORDER BY judul");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Copy Buku</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<h1>Tambah Copy Buku</h1>

<form action="simpan.php" method="post">

    <label>Kode Copy</label>
    <input type="text" name="kode_copy_buku" maxlength="20" placeholder="Contoh: CB006" required>

    <label>Judul Buku</label>
    <select name="id_buku" required>
        <option value="">-- Pilih Buku --</option>
        <?php while ($b = mysqli_fetch_assoc($buku)) { ?>
            <option value="<?= $b['id_buku'] ?>"><?= htmlspecialchars($b['judul']) ?></option>
        <?php } ?>
    </select>

    <label>Kondisi</label>
    <select name="kondisi" required>
        <option value="Baik">Baik</option>
        <option value="Rusak Ringan">Rusak Ringan</option>
        <option value="Rusak Berat">Rusak Berat</option>
        <option value="Hilang">Hilang</option>
    </select>

    <button type="submit">Simpan</button>
</form>

<p><a href="copy_buku.php">Kembali</a></p>

</body>
</html>
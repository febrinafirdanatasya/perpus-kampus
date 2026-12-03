<?php
require '../koneksi.php';

$kode = mysqli_real_escape_string($conn, $_GET['kode']);

$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM copy_buku WHERE kode_copy_buku='$kode'"));
if (!$row) die("Data tidak ditemukan. <a href='copy_buku.php'>Kembali</a>");

$buku = mysqli_query($conn, "SELECT id_buku, judul FROM buku ORDER BY judul");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Copy Buku</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<h1>Edit Copy Buku</h1>

<form action="update.php" method="post">
    <input type="hidden" name="kode_copy_buku" value="<?= htmlspecialchars($row['kode_copy_buku']) ?>">

    <label>Kode Copy</label>
    <div class="readonly"><?= htmlspecialchars($row['kode_copy_buku']) ?></div>

    <label>Judul Buku</label>
    <select name="id_buku" required>
        <?php while ($b = mysqli_fetch_assoc($buku)) { ?>
            <option value="<?= $b['id_buku'] ?>" <?= $b['id_buku']==$row['id_buku'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($b['judul']) ?>
            </option>
        <?php } ?>
    </select>

    <label>Kondisi</label>
    <select name="kondisi" required>
        <?php foreach (['Baik','Rusak Ringan','Rusak Berat','Hilang'] as $opt) { ?>
            <option value="<?= $opt ?>" <?= $row['kondisi']==$opt ? 'selected' : '' ?>><?= $opt ?></option>
        <?php } ?>
    </select>

    <button type="submit">Update</button>
</form>

<p><a href="copy_buku.php">Kembali</a></p>

</body>
</html>
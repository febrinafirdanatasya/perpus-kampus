<?php
require '../koneksi.php';

$nim = mysqli_real_escape_string($conn, $_GET['nim']);

$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM mahasiswa WHERE nim='$nim'"));
if (!$row) die("Data tidak ditemukan. <a href='mahasiswa.php'>Kembali</a>");

$prodi = mysqli_query($conn, "SELECT kode_prodi, prodi FROM prodi ORDER BY prodi");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<h1>Edit Mahasiswa</h1>

<form action="update.php" method="post">
    <input type="hidden" name="nim_lama" value="<?= htmlspecialchars($row['nim']) ?>">

    <label>NIM</label>
    <input type="text" name="nim" maxlength="15" value="<?= htmlspecialchars($row['nim']) ?>" required>

    <label>Nama</label>
    <input type="text" name="nama" maxlength="100" value="<?= htmlspecialchars($row['nama']) ?>" required>

    <label>Email</label>
    <input type="email" name="email" maxlength="100" value="<?= htmlspecialchars($row['email']) ?>" required>

    <label>No. Telp</label>
    <input type="text" name="no_telp" maxlength="15" value="<?= htmlspecialchars($row['no_telp']) ?>" required>

    <label>Program Studi</label>
    <select name="kode_prodi" required>
        <?php while ($p = mysqli_fetch_assoc($prodi)) { ?>
            <option value="<?= $p['kode_prodi'] ?>" <?= $p['kode_prodi']==$row['kode_prodi'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($p['prodi']) ?>
            </option>
        <?php } ?>
    </select>

    <label>Angkatan</label>
    <input type="number" name="angkatan" min="2000" max="2100" value="<?= $row['angkatan'] ?>" required>

    <button type="submit">Update</button>
</form>

<p><a href="mahasiswa.php">Kembali</a></p>

</body>
</html>
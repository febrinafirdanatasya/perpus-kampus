<?php
require '../koneksi.php';

$prodi = mysqli_query($conn, "SELECT kode_prodi, prodi FROM prodi ORDER BY prodi");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mahasiswa</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<h1>Tambah Mahasiswa</h1>

<form action="simpan.php" method="post">

    <label>NIM</label>
    <input type="text" name="nim" maxlength="15" required>

    <label>Nama</label>
    <input type="text" name="nama" maxlength="100" required>

    <label>Email</label>
    <input type="email" name="email" maxlength="100" required>

    <label>No. Telp</label>
    <input type="text" name="no_telp" maxlength="15" required>

    <label>Program Studi</label>
    <select name="kode_prodi" required>
        <option value="">-- Pilih Prodi --</option>
        <?php while ($p = mysqli_fetch_assoc($prodi)) { ?>
            <option value="<?= $p['kode_prodi'] ?>"><?= htmlspecialchars($p['prodi']) ?></option>
        <?php } ?>
    </select>

    <label>Angkatan</label>
    <input type="number" name="angkatan" min="2000" max="2100" value="<?= date('Y') ?>" required>

    <button type="submit">Simpan</button>
</form>

<p><a href="mahasiswa.php">Kembali</a></p>

</body>
</html>
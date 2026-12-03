<?php
require '../koneksi.php';

$id = (int) $_GET['id'];

$row = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT dp.*, m.nama, b.judul, p.tgl_pinjam, p.status
    FROM detail_peminjaman dp
    JOIN peminjaman p ON p.id_pinjam = dp.id_pinjam
    JOIN mahasiswa m ON m.nim = p.nim
    JOIN copy_buku c ON c.kode_copy_buku = dp.kode_copy_buku
    JOIN buku b ON b.id_buku = c.id_buku
    WHERE dp.id_detail = $id
"));

if (!$row) die("Data tidak ditemukan. <a href='detail.php'>Kembali</a>");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Detail Peminjaman</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<h1>Edit Detail Peminjaman</h1>

<form action="update.php" method="post">
    <input type="hidden" name="id_detail" value="<?= $row['id_detail'] ?>">

    <label>Transaksi</label>
    <div class="readonly">#<?= $row['id_pinjam'] ?> - <?= htmlspecialchars($row['nama']) ?> (<?= $row['tgl_pinjam'] ?>, <?= ucfirst($row['status']) ?>)</div>

    <label>Buku</label>
    <div class="readonly"><?= htmlspecialchars($row['judul']) ?> (<?= htmlspecialchars($row['kode_copy_buku']) ?>)</div>

    <label>Jumlah</label>
    <input type="number" name="jumlah" min="1" value="<?= $row['jumlah'] ?>" required>

    <label>Denda (Rp)</label>
    <input type="number" name="denda" min="0" value="<?= $row['denda'] ?>" required>

    <button type="submit">Update</button>
</form>

<p><a href="detail.php">Kembali</a></p>

</body>
</html>
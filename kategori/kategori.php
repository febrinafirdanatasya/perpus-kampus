<?php
require '../koneksi.php';

$query = "
    SELECT k.id_kategori, k.nama_kategori, k.deskripsi, k.rak_lokasi,
           (SELECT COUNT(*) FROM buku b WHERE b.id_kategori = k.id_kategori) AS jumlah_buku
    FROM kategori k
    ORDER BY k.nama_kategori
";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Kategori</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<h1>Data Kategori</h1>
<p>
    <a href="tambah.php" class="btn btn-add">+ Tambah Kategori</a>
    <a href="../dashboard.php" class="nav-link">Kembali ke Dashboard</a>
</p>

<table>
    <tr>
        <th>No</th>
        <th>Nama Kategori</th>
        <th>Deskripsi</th>
        <th>Rak Lokasi</th>
        <th>Jumlah Buku</th>
        <th>Aksi</th>
    </tr>
    <?php $no = 1; while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($row['nama_kategori']) ?></td>
        <td><?= htmlspecialchars($row['deskripsi']) ?></td>
        <td><?= htmlspecialchars($row['rak_lokasi']) ?></td>
        <td><?= $row['jumlah_buku'] ?></td>
        <td>
            <a href="edit.php?id=<?= $row['id_kategori'] ?>" class="btn btn-edit">Edit</a>
            <a href="hapus.php?id=<?= $row['id_kategori'] ?>" class="btn btn-hapus" onclick="return confirm('Hapus kategori ini?')">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
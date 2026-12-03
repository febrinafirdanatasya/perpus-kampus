<?php
require '../koneksi.php';

$query = "
    SELECT b.id_buku, b.judul, b.pengarang, b.penerbit, b.rak_lokasi, 
           k.nama_kategori,
           (SELECT COUNT(*) FROM copy_buku c WHERE c.id_buku = b.id_buku) AS jumlah_copy
    FROM buku b
    JOIN kategori k ON k.id_kategori = b.id_kategori
    ORDER BY b.judul
";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Buku</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<h1>Data Buku</h1>
<p>
    <a href="tambah.php" class="btn btn-add">+ Tambah Buku</a>
    <a href="../dashboard.php" class="nav-link">Kembali ke Dashboard</a>
</p>

<table>
    <tr>
        <th>No</th>
        <th>Judul</th>
        <th>Pengarang</th>
        <th>Penerbit</th>
        <th>Kategori</th>
        <th>Rak Lokasi</th>
        <th>Jumlah Copy</th>
        <th>Aksi</th>
    </tr>
    <?php $no = 1; while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($row['judul']) ?></td>
        <td><?= htmlspecialchars($row['pengarang']) ?></td>
        <td><?= htmlspecialchars($row['penerbit']) ?></td>
        <td><?= htmlspecialchars($row['nama_kategori']) ?></td>
        <td><?= htmlspecialchars($row['rak_lokasi']) ?></td>
        <td><?= $row['jumlah_copy'] ?></td>
        <td>
            <a href="edit.php?id=<?= $row['id_buku'] ?>" class="btn btn-edit">Edit</a>
            <a href="hapus.php?id=<?= $row['id_buku'] ?>" class="btn btn-hapus" onclick="return confirm('Hapus buku ini? Semua data copy buku dan riwayat peminjaman terkait juga akan terhapus.')">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
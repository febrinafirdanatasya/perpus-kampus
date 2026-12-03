<?php
require '../koneksi.php';

$query = "
    SELECT pr.kode_prodi, pr.prodi,
           (SELECT COUNT(*) FROM mahasiswa m WHERE m.kode_prodi = pr.kode_prodi) AS jumlah_mahasiswa
    FROM prodi pr
    ORDER BY pr.prodi
";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Program Studi</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<h1>Data Program Studi</h1>
<p>
    <a href="tambah.php" class="btn btn-add">+ Tambah Prodi</a>
    <a href="../dashboard.php" class="nav-link">Kembali ke Dashboard</a>
</p>

<table>
    <tr>
        <th>No</th>
        <th>Kode Prodi</th>
        <th>Nama Prodi</th>
        <th>Jumlah Mahasiswa</th>
        <th>Aksi</th>
    </tr>
    <?php $no = 1; while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($row['kode_prodi']) ?></td>
        <td><?= htmlspecialchars($row['prodi']) ?></td>
        <td><?= $row['jumlah_mahasiswa'] ?></td>
        <td>
            <a href="edit.php?kode=<?= urlencode($row['kode_prodi']) ?>" class="btn btn-edit">Edit</a>
            <a href="hapus.php?kode=<?= urlencode($row['kode_prodi']) ?>" class="btn btn-hapus" onclick="return confirm('Hapus prodi ini?')">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
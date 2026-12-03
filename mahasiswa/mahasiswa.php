<?php
require '../koneksi.php';

$query = "
    SELECT m.nim, m.nama, m.email, m.no_telp, m.kode_prodi, m.angkatan, pr.prodi,
           jumlah_pinjam_mhs(m.nim) AS total_pinjam
    FROM mahasiswa m
    JOIN prodi pr ON pr.kode_prodi = m.kode_prodi
    ORDER BY m.nim
";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<h1>Data Mahasiswa</h1>
<p>
    <a href="tambah.php" class="btn btn-add">Tambah Mahasiswa</a>
    <a href="../dashboard.php" class="nav-link">Kembali ke Dashboard</a>
</p>

<table>
    <tr>
        <th>No</th>
        <th>NIM</th>
        <th>Nama</th>
        <th>Email</th>
        <th>No. Telp</th>
        <th>Prodi</th>
        <th>Angkatan</th>
        <th>Total Pinjam</th>
        <th>Aksi</th>
    </tr>
    <?php $no = 1; while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($row['nim']) ?></td>
        <td><?= htmlspecialchars($row['nama']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td><?= htmlspecialchars($row['no_telp']) ?></td>
        <td><?= htmlspecialchars($row['prodi']) ?></td>
        <td><?= htmlspecialchars($row['angkatan']) ?></td>
        <td><?= $row['total_pinjam'] ?> buku</td>
        <td>
            <a href="edit.php?nim=<?= urlencode($row['nim']) ?>" class="btn btn-edit">Edit</a>
            <a href="hapus.php?nim=<?= urlencode($row['nim']) ?>" class="btn btn-hapus" onclick="return confirm('Hapus data mahasiswa ini? Data peminjaman terkait juga akan terhapus.')">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
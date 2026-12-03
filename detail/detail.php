<?php
require '../koneksi.php';

$query = "
    SELECT dp.id_detail, dp.id_pinjam, dp.kode_copy_buku, dp.jumlah, dp.denda,
           m.nama, b.judul, p.status, p.tgl_pinjam, p.tgl_kembali
    FROM detail_peminjaman dp
    JOIN peminjaman p ON p.id_pinjam = dp.id_pinjam
    JOIN mahasiswa m ON m.nim = p.nim
    JOIN copy_buku c ON c.kode_copy_buku = dp.kode_copy_buku
    JOIN buku b ON b.id_buku = c.id_buku
    ORDER BY dp.id_pinjam DESC, dp.id_detail ASC
";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Detail Peminjaman</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<h1>Detail Peminjaman</h1>
<p>
    <a href="tambah.php" class="btn btn-add">+ Tambah Detail</a>
    <a href="../peminjaman/peminjaman.php" class="nav-link">Kelola Data Peminjaman</a>
    <a href="../dashboard.php" class="nav-link">Kembali ke Dashboard</a>
</p>

<table>
    <tr>
        <th>No</th>
        <th>ID Pinjam</th>
        <th>Mahasiswa</th>
        <th>Judul Buku</th>
        <th>Kode Copy</th>
        <th>Jumlah</th>
        <th>Denda</th>
        <th>Status Peminjaman</th>
        <th>Aksi</th>
    </tr>
    <?php $no = 1; while ($row = mysqli_fetch_assoc($result)) { 
        $statusClass = 'status-' . strtolower($row['status']);
    ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['id_pinjam'] ?></td>
        <td><?= htmlspecialchars($row['nama']) ?></td>
        <td><?= htmlspecialchars($row['judul']) ?></td>
        <td><?= htmlspecialchars($row['kode_copy_buku']) ?></td>
        <td><?= $row['jumlah'] ?></td>
        <td>Rp <?= number_format($row['denda'], 0, ',', '.') ?></td>
        <td><span class="<?= $statusClass ?>"><?= ucfirst($row['status']) ?></span></td>
        <td>
            <a href="edit.php?id=<?= $row['id_detail'] ?>" class="btn btn-edit">Edit</a>
            <a href="hapus.php?id=<?= $row['id_detail'] ?>" class="btn btn-hapus" onclick="return confirm('Hapus detail peminjaman ini?')">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
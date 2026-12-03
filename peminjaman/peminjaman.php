<?php
require '../koneksi.php';

$query = "
    SELECT p.id_pinjam, m.nama, pr.prodi, b.judul, dp.kode_copy_buku,
           p.tgl_pinjam, p.tgl_kembali, p.status, dp.denda,
           hitung_lama_pinjam(p.tgl_kembali, p.tgl_pinjam) AS lama_pinjam,
           hitung_denda(p.id_pinjam) AS denda_otomatis
    FROM peminjaman p
    JOIN mahasiswa m ON m.nim = p.nim
    JOIN prodi pr ON pr.kode_prodi = m.kode_prodi
    JOIN detail_peminjaman dp ON dp.id_pinjam = p.id_pinjam
    JOIN copy_buku c ON c.kode_copy_buku = dp.kode_copy_buku
    JOIN buku b ON b.id_buku = c.id_buku
    ORDER BY p.id_pinjam DESC
";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Peminjaman</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<h1>Data Peminjaman</h1>
<p>
    <a href="tambah.php" class="btn btn-add">Tambah Peminjaman</a>
    <a href="../dashboard.php" class="nav-link">Kembali ke Dashboard</a>
</p>

<table>
    <tr>
        <th>No</th>
        <th>Mahasiswa</th>
        <th>Prodi</th>
        <th>Judul Buku</th>
        <th>Kode Copy</th>
        <th>Tgl Pinjam</th>
        <th>Tgl Kembali</th>
        <th>Status</th>
        <th>Denda</th>
        <th>Aksi</th>
    </tr>
    <?php $no = 1; while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($row['nama']) ?></td>
        <td><?= htmlspecialchars($row['prodi']) ?></td>
        <td><?= htmlspecialchars($row['judul']) ?></td>
        <td><?= htmlspecialchars($row['kode_copy_buku']) ?></td>
        <td><?= $row['tgl_pinjam'] ?></td>
        <td><?= $row['tgl_kembali'] ?></td>
        <td class="status-<?= strtolower($row['status']) ?>"><?= ucfirst($row['status']) ?></td>
        <td>Rp <?= number_format($row['denda'], 0, ',', '.') ?></td>
        <td>
            <a href="edit.php?id=<?= $row['id_pinjam'] ?>" class="btn btn-edit">Edit</a>
            <a href="hapus.php?id=<?= $row['id_pinjam'] ?>" class="btn btn-hapus" onclick="return confirm('Hapus data peminjaman ini?')">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
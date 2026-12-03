<?php
require '../koneksi.php';

$filter_buku = $_GET['id_buku'] ?? '';
$where = '';
if ($filter_buku !== '') {
    $where = "WHERE c.id_buku = " . (int)$filter_buku;
}

$query = "
    SELECT c.kode_copy_buku, c.id_buku, c.kondisi, b.judul,
           (SELECT p.status 
            FROM detail_peminjaman dp 
            JOIN peminjaman p ON p.id_pinjam = dp.id_pinjam
            WHERE dp.kode_copy_buku = c.kode_copy_buku
            ORDER BY p.tgl_pinjam DESC LIMIT 1) AS status_pinjam
    FROM copy_buku c
    JOIN buku b ON b.id_buku = c.id_buku
    $where
    ORDER BY b.judul, c.kode_copy_buku
";
$result = mysqli_query($conn, $query);

$bukuList = mysqli_query($conn, "SELECT id_buku, judul FROM buku ORDER BY judul");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Copy Buku</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<h1>Data Copy Buku</h1>
<p>
    <a href="tambah.php" class="btn btn-add">+ Tambah Copy Buku</a>
    <a href="../buku/buku.php" class="nav-link">Kelola Data Buku</a>
    <a href="../dashboard.php" class="nav-link">Kembali ke Dashboard</a>
</p>

<form method="get" class="inline-filter">
    <div>
        <label>Filter Buku</label>
        <select name="id_buku">
            <option value="">-- Semua Buku --</option>
            <?php
            mysqli_data_seek($bukuList, 0);
            while ($b = mysqli_fetch_assoc($bukuList)) {
                $sel = ($filter_buku == $b['id_buku']) ? 'selected' : '';
                echo "<option value='{$b['id_buku']}' $sel>".htmlspecialchars($b['judul'])."</option>";
            }
            ?>
        </select>
    </div>
    <div style="align-self: flex-end;">
        <button type="submit">Filter</button>
        <a href="copy_buku.php" class="btn" style="background:#6c757d; color:#fff;">Reset</a>
    </div>
</form>

<table>
    <tr>
        <th>No</th>
        <th>Kode Copy</th>
        <th>Judul Buku</th>
        <th>Kondisi</th>
        <th>Status Pinjam</th>
        <th>Aksi</th>
    </tr>
    <?php $no = 1; while ($row = mysqli_fetch_assoc($result)) { 
        $status = $row['status_pinjam'] ?? null;
        if ($status == 'dipinjam') { $statusClass = 'status-dipinjam'; $statusLabel = 'Dipinjam'; }
        elseif ($status == 'terlambat') { $statusClass = 'status-terlambat'; $statusLabel = 'Terlambat'; }
        else { $statusClass = 'status-baik'; $statusLabel = 'Tersedia'; }
    ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($row['kode_copy_buku']) ?></td>
        <td><?= htmlspecialchars($row['judul']) ?></td>
        <td><span class="status-<?= strtolower($row['kondisi']) ?>"><?= htmlspecialchars($row['kondisi']) ?></span></td>
        <td><span class="<?= $statusClass ?>"><?= $statusLabel ?></span></td>
        <td>
            <a href="edit.php?kode=<?= urlencode($row['kode_copy_buku']) ?>" class="btn btn-edit">Edit</a>
            <a href="hapus.php?kode=<?= urlencode($row['kode_copy_buku']) ?>" class="btn btn-hapus" onclick="return confirm('Hapus copy buku ini?')">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
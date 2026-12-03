<?php
require '../koneksi.php';

$id = $_GET['id'];

// Ambil data peminjaman
$data = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT p.id_pinjam, m.nama, b.judul, p.tgl_pinjam, p.tgl_kembali, p.status, dp.denda
    FROM peminjaman p
    JOIN mahasiswa m ON m.nim = p.nim
    JOIN detail_peminjaman dp ON dp.id_pinjam = p.id_pinjam
    JOIN copy_buku c ON c.kode_copy_buku = dp.kode_copy_buku
    JOIN buku b ON b.id_buku = c.id_buku
    WHERE p.id_pinjam = $id
"));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'];
    $denda  = $_POST['denda'];

    mysqli_query($conn, "CALL update_status_peminjaman($id, '$status', $denda)");

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Peminjaman</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<h1>Edit Peminjaman</h1>

<form method="POST">
    <label>Mahasiswa</label>
    <input type="text" value="<?= htmlspecialchars($data['nama']) ?>" disabled>

    <label>Judul Buku</label>
    <input type="text" value="<?= htmlspecialchars($data['judul']) ?>" disabled>

    <label>Tanggal Pinjam</label>
    <input type="text" value="<?= $data['tgl_pinjam'] ?>" disabled>

    <label>Tanggal Kembali</label>
    <input type="text" value="<?= $data['tgl_kembali'] ?>" disabled>

    <label>Status</label>
    <select name="status" required>
        <option value="dipinjam"   <?= $data['status'] === 'dipinjam'   ? 'selected' : '' ?>>Dipinjam</option>
        <option value="dikembalikan" <?= $data['status'] === 'dikembalikan' ? 'selected' : '' ?>>Dikembalikan</option>
        <option value="terlambat"  <?= $data['status'] === 'terlambat'  ? 'selected' : '' ?>>Terlambat</option>
    </select>

    <label>Denda (Rp)</label>
    <input type="number" name="denda" value="<?= $data['denda'] ?>" min="0">

    <button type="submit" class="btn btn-edit">Update</button>
    <a href="index.php" class="btn btn-hapus">Batal</a>
</form>
</body>
</html>
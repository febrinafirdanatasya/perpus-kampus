<?php
require '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim          = $_POST['nim'];
    $tgl_pinjam   = $_POST['tgl_pinjam'];
    $tgl_kembali  = $_POST['tgl_kembali'];
    $kode_copy    = $_POST['kode_copy_buku'];

    mysqli_query($conn, "CALL tambah_peminjaman('$nim', '$tgl_pinjam', '$tgl_kembali', '$kode_copy')");

    header("Location: index.php");
    exit;
}

// Ambil data untuk dropdown
$mahasiswa = mysqli_query($conn, "SELECT nim, nama FROM mahasiswa ORDER BY nama");
$copy_buku = mysqli_query($conn, "SELECT kode_copy_buku FROM copy_buku WHERE status = 'tersedia'");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Peminjaman</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<h1>Tambah Peminjaman</h1>

<form method="POST">
    <label>Mahasiswa</label>
    <select name="nim" required>
        <option value="">-- Pilih Mahasiswa --</option>
        <?php while ($row = mysqli_fetch_assoc($mahasiswa)): ?>
        <option value="<?= $row['nim'] ?>"><?= $row['nim'] ?> - <?= htmlspecialchars($row['nama']) ?></option>
        <?php endwhile; ?>
    </select>

    <label>Kode Copy Buku</label>
    <select name="kode_copy_buku" required>
        <option value="">-- Pilih Buku --</option>
        <?php while ($row = mysqli_fetch_assoc($copy_buku)): ?>
        <option value="<?= $row['kode_copy_buku'] ?>"><?= $row['kode_copy_buku'] ?></option>
        <?php endwhile; ?>
    </select>

    <label>Tanggal Pinjam</label>
    <input type="date" name="tgl_pinjam" required>

    <label>Tanggal Kembali</label>
    <input type="date" name="tgl_kembali" required>

    <button type="submit" class="btn btn-add">Simpan</button>
    <a href="index.php" class="btn btn-hapus">Batal</a>
</form>
</body>
</html>
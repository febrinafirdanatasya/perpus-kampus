<?php
require '../koneksi.php';

// Daftar peminjaman (transaksi)
$peminjaman = mysqli_query($conn, "
    SELECT p.id_pinjam, m.nama, p.tgl_pinjam, p.status
    FROM peminjaman p
    JOIN mahasiswa m ON m.nim = p.nim
    ORDER BY p.id_pinjam DESC
");

// Copy buku yang tersedia (tidak sedang dipinjam/terlambat & kondisi bukan Hilang)
$copyBuku = mysqli_query($conn, "
    SELECT c.kode_copy_buku, b.judul, c.kondisi
    FROM copy_buku c
    JOIN buku b ON b.id_buku = c.id_buku
    WHERE c.kondisi != 'Hilang'
    AND c.kode_copy_buku NOT IN (
        SELECT dp.kode_copy_buku
        FROM detail_peminjaman dp
        JOIN peminjaman p ON p.id_pinjam = dp.id_pinjam
        WHERE p.status IN ('dipinjam','terlambat')
    )
    ORDER BY b.judul
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Detail Peminjaman</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<h1>Tambah Detail Peminjaman</h1>
<p class="info">Gunakan form ini untuk menambahkan buku lain ke transaksi peminjaman yang sudah ada (1 transaksi bisa berisi beberapa buku).</p>

<form action="simpan.php" method="post">

    <label>Transaksi Peminjaman</label>
    <select name="id_pinjam" required>
        <option value="">-- Pilih Transaksi --</option>
        <?php while ($p = mysqli_fetch_assoc($peminjaman)) { ?>
            <option value="<?= $p['id_pinjam'] ?>">
                #<?= $p['id_pinjam'] ?> - <?= htmlspecialchars($p['nama']) ?> (<?= $p['tgl_pinjam'] ?>, <?= ucfirst($p['status']) ?>)
            </option>
        <?php } ?>
    </select>

    <label>Buku (Copy Tersedia)</label>
    <select name="kode_copy_buku" required>
        <option value="">-- Pilih Buku --</option>
        <?php
        $ada = false;
        while ($c = mysqli_fetch_assoc($copyBuku)) {
            $ada = true;
        ?>
            <option value="<?= $c['kode_copy_buku'] ?>">
                <?= htmlspecialchars($c['judul'].' ('.$c['kode_copy_buku'].') - Kondisi: '.$c['kondisi']) ?>
            </option>
        <?php }
        if (!$ada) echo "<option value=''>-- Tidak ada buku tersedia --</option>";
        ?>
    </select>

    <label>Jumlah</label>
    <input type="number" name="jumlah" min="1" value="1" required>

    <label>Denda (Rp)</label>
    <input type="number" name="denda" min="0" value="0">

    <button type="submit">Simpan</button>
</form>

<p><a href="detail.php">Kembali</a></p>

</body>
</html>
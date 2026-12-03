<?php
require 'koneksi.php';
$koneksi = $conn;

// ====== FILTER PEMINJAMAN AKTIF ======
$filter_status = $_GET['status'] ?? '';
$filter_prodi  = $_GET['prodi'] ?? '';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Perpustakaan</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <div style="display: flex; gap: 10px; margin-bottom: 20px;">
    <p>
    <a href="mahasiswa/mahasiswa.php" class="nav-link">Mahasiswa</a>
    <a href="prodi/prodi.php" class="nav-link">Prodi</a>
    <a href="peminjaman/peminjaman.php" class="nav-link">Peminjaman</a>
    <a href="buku/buku.php" class="nav-link">Buku</a>
    <a href="copy_buku/copy_buku.php" class="nav-link">Copy Buku</a>
    <a href="kategori/kategori.php" class="nav-link">Kategori</a>
    <a href="detail/detail.php" class="nav-link">Detail Peminjaman</a>
    </p>
  </div>
</body>
<!-- ====== BAGIAN BUKU (FOKUS UTAMA) ====== -->
<h2>Daftar Buku & Status</h2>
<form method="GET" action="">
    <div style="display: flex; gap: 10px; align-items: center; margin-bottom: 15px;">
        <label>Filter Kategori:</label>
        <select name="filter_kategori" style="padding: 6px 12px; border-radius: 5px; border: 1px solid #ccc;">
            <option value="">-- Semua --</option>
            <option value="Pendidikan" <?= isset($_GET['filter_kategori']) && $_GET['filter_kategori'] == 'Pendidikan' ? 'selected' : '' ?>>Pendidikan</option>
            <option value="Manajemen" <?= isset($_GET['filter_kategori']) && $_GET['filter_kategori'] == 'Manajemen' ? 'selected' : '' ?>>Manajemen</option>
            <option value="Olahraga" <?= isset($_GET['filter_kategori']) && $_GET['filter_kategori'] == 'Olahraga' ? 'selected' : '' ?>>Olahraga</option>
        </select>

        <label>Filter Kondisi:</label>
        <select name="filter_kondisi" style="padding: 6px 12px; border-radius: 5px; border: 1px solid #ccc;">
            <option value="">-- Semua --</option>
            <option value="Baik" <?= isset($_GET['filter_kondisi']) && $_GET['filter_kondisi'] == 'Baik' ? 'selected' : '' ?>>Baik</option>
            <option value="Rusak Ringan" <?= isset($_GET['filter_kondisi']) && $_GET['filter_kondisi'] == 'Rusak Ringan' ? 'selected' : '' ?>>Rusak Ringan</option>
            <option value="hilang" <?= isset($_GET['filter_kondisi']) && $_GET['filter_kondisi'] == 'hilang' ? 'selected' : '' ?>>Hilang</option>
        </select>

        <button type="submit" style="background-color: #4a90d9; color: white; padding: 6px 20px; border-radius: 5px; border: none; cursor: pointer; font-size: 14px; line-height: 1.5; vertical-align: middle;">Filter</button>
        <a href="dashboard.php" style="background-color: #6c757d; color: white; padding: 6px 20px; border-radius: 5px; text-decoration: none; display: inline-block; font-size: 14px; line-height: 1.5; vertical-align: middle;">Reset</a>
    </div>
</form>

<table>
    <tr>
        <th>No</th>
        <th>Judul</th>
        <th>Pengarang</th>
        <th>Penerbit</th>
        <th>Kategori</th>
        <th>Rak Lokasi</th>
        <th>Kode Copy</th>
        <th>Kondisi</th>
        <th>Status Pinjam</th>
    </tr>
    <?php
    $no = 1;
    $where = [];
    $filter_kategori = $_GET['filter_kategori'] ?? '';
    $filter_kondisi = $_GET['filter_kondisi'] ?? '';

    $query = "SELECT * FROM buku b JOIN copy_buku c ON b.id_buku = c.id_buku WHERE 1=1";

    if ($filter_kategori) {
    $query .= " AND b.kategori = '$filter_kategori'";
    }
    if ($filter_kondisi) {
    $query .= " AND c.kondisi = '$filter_kondisi'";
    }

    $qBuku = "
        SELECT b.judul, b.pengarang, b.penerbit, k.nama_kategori, b.rak_lokasi,
               c.kode_copy_buku, c.kondisi,
               (SELECT p.status 
                FROM detail_peminjaman dp 
                JOIN peminjaman p ON p.id_pinjam = dp.id_pinjam
                WHERE dp.kode_copy_buku = c.kode_copy_buku
                ORDER BY p.tgl_pinjam DESC LIMIT 1) AS status_pinjam
        FROM buku b
        JOIN kategori k ON k.id_kategori = b.id_kategori
        LEFT JOIN copy_buku c ON c.id_buku = b.id_buku
        ORDER BY b.judul, c.kode_copy_buku
    ";
    $resBuku = mysqli_query($koneksi, $qBuku);
    while ($row = mysqli_fetch_assoc($resBuku)) {
        $status = $row['status_pinjam'] ?? 'Tersedia';
        if ($status == 'dipinjam') $statusClass = 'status-dipinjam';
        elseif ($status == 'terlambat') $statusClass = 'status-terlambat';
        elseif ($status == 'kembali') $statusClass = 'status-kembali';
        else $statusClass = 'status-baik';
        $tampilStatus = ($status == 'kembali') ? 'Tersedia' : ucfirst($status);
        if ($status == 'Tersedia' || $status == 'kembali') $tampilStatus = 'Tersedia';
    ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($row['judul']) ?></td>
        <td><?= htmlspecialchars($row['pengarang']) ?></td>
        <td><?= htmlspecialchars($row['penerbit']) ?></td>
        <td><?= htmlspecialchars($row['nama_kategori']) ?></td>
        <td><?= htmlspecialchars($row['rak_lokasi']) ?></td>
        <td><?= htmlspecialchars($row['kode_copy_buku'] ?? '-') ?></td>
        <td><span class="status-<?= strtolower($row['kondisi'] ?? 'baik') ?>"><?= htmlspecialchars($row['kondisi'] ?? '-') ?></span></td>
        <td><span class="<?= $statusClass ?>"><?= $tampilStatus ?></span></td>
    </tr>
    <?php } ?>
</table>

<!-- ====== BAGIAN PEMINJAMAN AKTIF (DENGAN FILTER) ====== -->
<h2>Peminjaman Aktif</h2>
<form method="get" class="inline-filter">
    Filter Status:
    <select name="status">
        <option value="">-- Semua --</option>
        <option value="dipinjam" <?= $filter_status=='dipinjam'?'selected':'' ?>>Dipinjam</option>
        <option value="terlambat" <?= $filter_status=='terlambat'?'selected':'' ?>>Terlambat</option>
        <option value="kembali" <?= $filter_status=='kembali'?'selected':'' ?>>Dikembalikan</option>
    </select>

    Filter Prodi:
    <select name="prodi">
        <option value="">-- Semua --</option>
        <?php
        $resProdi = mysqli_query($koneksi, "SELECT kode_prodi, prodi FROM prodi");
        while ($p = mysqli_fetch_assoc($resProdi)) {
            $sel = ($filter_prodi == $p['kode_prodi']) ? 'selected' : '';
            echo "<option value='{$p['kode_prodi']}' $sel>".htmlspecialchars($p['prodi'])."</option>";
        }
        ?>
    </select>

    <button type="submit" style="background-color: #4a90d9; color: white; padding: 8px 20px; border-radius: 5px; border: none; cursor: pointer; font-size: 14px; line-height: 1.5; vertical-align: middle;">Filter</button>
<a href="dashboard.php" style="background-color: #6c757d; color: white; padding: 8px 20px; border-radius: 5px; text-decoration: none; display: inline-block; font-size: 14px; line-height: 1.5; vertical-align: middle;">Reset</a>
</form>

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
    </tr>
    <?php
    $no = 1;
    $where = [];
    if ($filter_status != '') $where[] = "p.status = '".mysqli_real_escape_string($koneksi, $filter_status)."'";
    if ($filter_prodi != '') $where[] = "m.kode_prodi = '".mysqli_real_escape_string($koneksi, $filter_prodi)."'";
    $whereSql = count($where) ? "WHERE ".implode(" AND ", $where) : "";

    $qPinjam = "
        SELECT p.id_pinjam, m.nama, pr.prodi, b.judul, dp.kode_copy_buku,
               p.tgl_pinjam, p.tgl_kembali, p.status, dp.denda
        FROM peminjaman p
        JOIN mahasiswa m ON m.nim = p.nim
        JOIN prodi pr ON pr.kode_prodi = m.kode_prodi
        JOIN detail_peminjaman dp ON dp.id_pinjam = p.id_pinjam
        JOIN copy_buku c ON c.kode_copy_buku = dp.kode_copy_buku
        JOIN buku b ON b.id_buku = c.id_buku
        $whereSql
        ORDER BY p.tgl_pinjam DESC
    ";
    $resPinjam = mysqli_query($koneksi, $qPinjam);
    while ($row = mysqli_fetch_assoc($resPinjam)) {
        $statusClass = 'status-'.strtolower($row['status']);
    ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($row['nama']) ?></td>
        <td><?= htmlspecialchars($row['prodi']) ?></td>
        <td><?= htmlspecialchars($row['judul']) ?></td>
        <td><?= htmlspecialchars($row['kode_copy_buku']) ?></td>
        <td><?= $row['tgl_pinjam'] ?></td>
        <td><?= $row['tgl_kembali'] ?></td>
        <td class="<?= $statusClass ?>"><?= ucfirst($row['status']) ?></td>
        <td>Rp <?= number_format($row['denda'],0,',','.') ?></td>
    </tr>
    <?php } ?>
</table>

<!-- ====== REKAP PER BULAN (PENGGANTI RIWAYAT) ====== -->
<h2>Rekapan Peminjaman Per Bulan</h2>
<form method="GET" action="">
    <div style="display: flex; gap: 10px; align-items: center; margin-bottom: 15px;">
        <label>Filter Tahun:</label>
        <select name="filter_tahun" style="padding: 6px 12px; border-radius: 5px; border: 1px solid #ccc;">
            <option value="">-- Semua --</option>
            <option value="2024" <?= isset($_GET['filter_tahun']) && $_GET['filter_tahun'] == '2024' ? 'selected' : '' ?>>2024</option>
            <option value="2025" <?= isset($_GET['filter_tahun']) && $_GET['filter_tahun'] == '2025' ? 'selected' : '' ?>>2025</option>
        </select>

        <label>Filter Bulan:</label>
        <select name="filter_bulan" style="padding: 6px 12px; border-radius: 5px; border: 1px solid #ccc;">
            <option value="">-- Semua --</option>
            <?php
            $bulan_list = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
            foreach ($bulan_list as $i => $b) {
                $num = str_pad($i+1, 2, '0', STR_PAD_LEFT);
                $selected = isset($_GET['filter_bulan']) && $_GET['filter_bulan'] == $num ? 'selected' : '';
                echo "<option value='$num' $selected>$b</option>";
            }
            ?>
        </select>

        <button type="submit" style="background-color: #4a90d9; color: white; padding: 6px 20px; border-radius: 5px; border: none; cursor: pointer; font-size: 14px; line-height: 1.5; vertical-align: middle;">Filter</button>
        <a href="dashboard.php" style="background-color: #6c757d; color: white; padding: 6px 20px; border-radius: 5px; text-decoration: none; display: inline-block; font-size: 14px; line-height: 1.5; vertical-align: middle;">Reset</a>
    </div>
</form>

<table>
    <tr>
        <th>Bulan</th>
        <th>Total Peminjaman</th>
        <th>Dipinjam</th>
        <th>Terlambat</th>
        <th>Dikembalikan</th>
        <th>Total Denda</th>
    </tr>
    <?php

    $filter_tahun = $_GET['filter_tahun'] ?? '';
    $filter_bulan = $_GET['filter_bulan'] ?? '';

    $query_rekap = "SELECT 
    DATE_FORMAT(tgl_pinjam, '%M %Y') as bulan,
    COUNT(*) as total,
    SUM(status = 'Dipinjam') as dipinjam,
    SUM(status = 'Terlambat') as terlambat,
    SUM(status = 'Kembali') as dikembalikan,
    SUM(denda) as total_denda
    FROM peminjaman WHERE 1=1";

    if ($filter_tahun) {
    $query_rekap .= " AND YEAR(tgl_pinjam) = '$filter_tahun'";
    }
    if ($filter_bulan) {
    $query_rekap .= " AND MONTH(tgl_pinjam) = '$filter_bulan'";
    }

$query_rekap .= " GROUP BY YEAR(tgl_pinjam), MONTH(tgl_pinjam) ORDER BY tgl_pinjam DESC";

    $qRekap = "
        SELECT 
            DATE_FORMAT(p.tgl_pinjam, '%Y-%m') AS bulan,
            COUNT(*) AS total,
            SUM(p.status='dipinjam') AS dipinjam,
            SUM(p.status='terlambat') AS terlambat,
            SUM(p.status='kembali') AS dikembalikan,
            COALESCE(SUM(dp.denda),0) AS total_denda
        FROM peminjaman p
        JOIN detail_peminjaman dp ON dp.id_pinjam = p.id_pinjam
        GROUP BY bulan
        ORDER BY bulan DESC
    ";
    $resRekap = mysqli_query($koneksi, $qRekap);
    while ($row = mysqli_fetch_assoc($resRekap)) {
        // ubah format YYYY-MM jadi nama bulan
        $tanggal = DateTime::createFromFormat('Y-m', $row['bulan']);
        $namaBulan = $tanggal->format('F Y');
    ?>
    <tr>
        <td><?= $namaBulan ?></td>
        <td><?= $row['total'] ?></td>
        <td><?= $row['dipinjam'] ?></td>
        <td><?= $row['terlambat'] ?></td>
        <td><?= $row['dikembalikan'] ?></td>
        <td>Rp <?= number_format($row['total_denda'],0,',','.') ?></td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location: ../auth/login.php");
    exit;
}
include "../config/db.php";

// FILTER TANGGAL
$where = "";
if(!empty($_GET['dari']) && !empty($_GET['sampai'])){
    $dari   = $_GET['dari'];
    $sampai = $_GET['sampai'];
    $where  = "WHERE p.tanggal_pinjam BETWEEN '$dari' AND '$sampai'";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>DATA PEMINJAMAN</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="app">

<!-- SIDEBAR -->
<aside class="sidebar">
    <h2>E-LIBRARY</h2>

    <div class="user">
        <?= $_SESSION['nama']; ?><br>
        <small><?= $_SESSION['role']; ?></small>
    </div>

    <nav>
        <a href="../dashboard.php">Dashboard</a>
        <a href="../buku/index.php">Data Buku</a>
        <a href="../pelanggan/index.php">Pelanggan</a>
        <a href="index.php" class="active">Peminjaman</a>

        <?php if($_SESSION['role'] == 'admin'): ?>
            <a href="../pegawai/index.php">Pegawai</a>
        <?php endif; ?>

        <a href="../auth/logout.php" class="logout">Logout</a>
    </nav>
</aside>

<!-- CONTENT -->
<main class="content">
    <h1>PEMINJAMAN</h1>
    <p class="subtitle">Transaksi peminjaman buku</p>

    <div style="display:flex; gap:12px; flex-wrap:wrap;">
        <a href="tambah.php" class="btn" style="max-width:200px;">+ Pinjam Buku</a>
        <a href="laporan.php" target="_blank" class="btn" style="max-width:220px;">🖨 Cetak Laporan</a>
    </div>

    <br>

    <!-- FILTER -->
    <form method="get" style="display:flex; gap:12px; flex-wrap:wrap; max-width:500px;">
       <input type="date" name="dari" value="<?php echo isset($_GET['dari']) ? $_GET['dari'] : ''; ?>">

        <input type="date" name="sampai" value="<?php echo isset($_GET['sampai']) ? $_GET['sampai'] : ''; ?>">

        <button class="btn" style="max-width:120px;">Filter</button>
    </form>

    <br>

    <!-- TABLE -->
    <div class="table-wrapper">
    <table>
        <tr>
            <th>No</th>
            <th>Pelanggan</th>
            <th>Buku</th>
            <th>tanggal Pinjam</th>
            <th>tanggal Kembali</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        $q = mysqli_query($conn,"
            SELECT p.*, pl.nama AS pelanggan, b.judul AS buku
            FROM peminjaman p
            JOIN pelanggan pl ON p.id_pelanggan = pl.id
            JOIN buku b ON p.id_buku = b.id
            $where
            ORDER BY p.id DESC
        ");

        while($d = mysqli_fetch_assoc($q)){
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $d['pelanggan'] ?></td>
            <td><?= $d['buku'] ?></td>
            <td><?= $d['tanggal_pinjam'] ?></td>
            <td>
        <?php
        echo (!empty($d['tanggal_kembali']))
            ? $d['tanggal_kembali']
            : '-';
        ?>
    </td>
            <td>
                <span class="status <?= $d['status']=='dipinjam'?'dipinjam':'kembali' ?>">
                    <?= $d['status'] ?>
                </span>
            </td>
            <td>
                <?php if($d['status']=='dipinjam'): ?>
                    <a href="kembali.php?id=<?= $d['id'] ?>"
                       class="status kembali"
                       onclick="return confirm('Kembalikan buku?')">
                       Kembalikan
                    </a>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
        </tr>
        <?php } ?>
    </table>
    </div>

</main>
</div>

</body>
</html>

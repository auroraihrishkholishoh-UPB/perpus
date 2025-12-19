<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location: auth/login.php");
    exit;
}

include "config/db.php";

$nama = $_SESSION['nama'];
$role = $_SESSION['role'];

// hitung jumlah buku
$qBuku = mysqli_query($conn, "SELECT COUNT(*) AS total FROM buku");
$dBuku = mysqli_fetch_assoc($qBuku);

// hitung jumlah pelanggan
$qPelanggan = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pelanggan");
$dPelanggan = mysqli_fetch_assoc($qPelanggan);

// hitung jumlah peminjaman
$qPinjam = mysqli_query($conn, "SELECT COUNT(*) AS total FROM peminjaman");
$dPinjam = mysqli_fetch_assoc($qPinjam);

// hitung pegawai (khusus admin)
if($role == 'admin'){
    $qPegawai = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
    $dPegawai = mysqli_fetch_assoc($qPegawai);
}
// peminjaman hari ini
$qHariIni = mysqli_query($conn, 
    "SELECT COUNT(*) AS total 
     FROM peminjaman 
     WHERE tanggal_pinjam = CURDATE()");
$dHariIni = mysqli_fetch_assoc($qHariIni);

// aktivitas peminjaman terakhir
$qAktivitas = mysqli_query($conn, 
    "SELECT pelanggan.nama, buku.judul, peminjaman.tanggal_pinjam
     FROM peminjaman
     JOIN pelanggan ON peminjaman.id_pelanggan = pelanggan.id
     JOIN buku ON peminjaman.id_buku = buku.id
     ORDER BY peminjaman.id DESC
     LIMIT 5");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>DASHBOARD | PERPUSTAKAAN</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="app">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <h2>E-LIBRARY</h2>

        <div class="user">
            Halo,<br>
            <strong><?= $nama ?></strong><br>
            <small><?= $role ?></small>
        </div>

        <nav>
            <a href="dashboard.php" class="active">Dashboard</a>
            <a href="buku/index.php">Data Buku</a>
            <a href="pelanggan/index.php">Data Pelanggan</a>
            <a href="peminjaman/index.php">Peminjaman</a>

            <?php if($role == 'admin'): ?>
                <a href="pegawai/index.php">Data Pegawai</a>
            <?php endif; ?>

            <a href="auth/logout.php" class="logout">Logout</a>
        </nav>
    </aside>

    <!-- CONTENT -->
    <main class="content">
        <h1>DASHBOARD</h1>
        <p class="subtitle">SISTEM INFORMASI PERPUSTAKAAN</p>

        <div class="cards">

    <div class="card">
        <h3>📖 DATA BUKU</h3>
        <h2><?= $dBuku['total'] ?></h2>
        <p>Total Buku</p>
    </div>

    <div class="card">
        <h3>👥 PELANGGAN</h3>
        <h2><?= $dPelanggan['total'] ?></h2>
        <p>Total Pelanggan</p>
    </div>

    <div class="card">
        <h3>🔄 PEMINJAMAN</h3>
        <h2><?= $dPinjam['total'] ?></h2>
        <p>Total Transaksi</p>
    </div>
    <div class="card">
    <h3>📅 HARI INI</h3>
    <h2><?= $dHariIni['total'] ?></h2>
    <p>Peminjaman</p>
</div>


    <?php if($role == 'admin'): ?>
    <div class="card admin">
        <h3>🛠 PEGAWAI</h3>
        <h2><?= $dPegawai['total'] ?></h2>
        <p>Total Pegawai</p>
    </div>
    <?php endif; ?>

</div>
<h2 style="margin-top:40px;" class="section-title">📌 Aktivitas Peminjaman Terakhir</h2>

<table class="table-wrapper">
    <tr>
        <th>No</th>
        <th>Nama Pelanggan</th>
        <th>Judul Buku</th>
        <th>Tanggal</th>
    </tr>

    <?php 
    $no = 1;
    while($row = mysqli_fetch_assoc($qAktivitas)): ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['nama'] ?></td>
        <td><?= $row['judul'] ?></td>
        <td><?= $row['tanggal_pinjam'] ?></td>
    </tr>
    <?php endwhile; ?>
</table>


    </main>

</div>

</body>
</html>

<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location: ../auth/login.php");
    exit;
}
include "../config/db.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>DATA BUKU</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="app">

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
            <a href="index.php/" class="active">Data Buku</a>
            <a href="../pelanggan/index.php">Pelanggan</a>
            <a href="../peminjaman/index.php">Peminjaman</a>

            <?php if($_SESSION['role'] == 'admin'): ?>
                <a href="../pegawai/index.php">Pegawai</a>
            <?php endif; ?>

            <a href="../auth/logout.php" class="logout">Logout</a>
        </nav>
    </aside>


<main class="content">
    <h1>DATA BUKU</h1>
    <p class="subtitle">Daftar koleksi buku perpustakaan</p>

    <a href="tambah.php" class="btn">+ Tambah Buku</a>

    <div class="table-wrapper">
        <table>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Penerbit</th>
                <th>Tahun</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>

            <?php
            $no = 1;
            $q = mysqli_query($conn,"SELECT * FROM buku");
            while($b = mysqli_fetch_assoc($q)){
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $b['judul'] ?></td>
                <td><?= $b['pengarang'] ?></td>
                <td><?= $b['penerbit'] ?></td>
                <td><?= $b['tahun'] ?></td>
                <td><?= $b['stok'] ?></td>
                <td>
                    <a href="edit.php?id=<?= $b['id'] ?>" class="status pinjam">Edit</a>
                    <a href="hapus.php?id=<?= $b['id'] ?>" 
                       onclick="return confirm('Hapus buku ini?')" 
                       class="status kembali">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>

</main>
</div>
</body>
</html>

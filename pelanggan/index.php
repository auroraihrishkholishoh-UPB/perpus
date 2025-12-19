<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location: ../auth/login.php");
    exit;
}
include "../config/db.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>DATA PELANGGAN</title>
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
            <a href="index.php" class="active">Pelanggan</a>
            <a href="../peminjaman/index.php">Peminjaman</a>

            <?php if($_SESSION['role'] == 'admin'): ?>
                <a href="../pegawai/index.php">Pegawai</a>
            <?php endif; ?>

            <a href="../auth/logout.php" class="logout">Logout</a>
        </nav>
    </aside>

    <!-- CONTENT -->
    <main class="content">
        <h1>DATA PELANGGAN</h1>
        <p class="subtitle">Daftar pelanggan perpustakaan</p>

        <a href="tambah.php" class="btn" style="max-width:220px;">+ Tambah Pelanggan</a>

        <br><br>

        <table>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>telepon</th>
                <th>Aksi</th>
            </tr>

            <?php
            $no = 1;
            $q = mysqli_query($conn,"SELECT * FROM pelanggan");
            while($p = mysqli_fetch_assoc($q)){
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $p['nama'] ?></td>
                <td><?= $p['alamat'] ?></td>
                <td><?= $p['no_hp'] ?></td>
                <td>
                    <a href="edit.php?id=<?= $p['id'] ?>" class="status pinjam">Edit</a>
                    <a href="hapus.php?id=<?= $p['id'] ?>"
                       class="status kembali"
                       onclick="return confirm('Yakin hapus pelanggan?')">
                       Hapus
                    </a>
                </td>
            </tr>
            <?php } ?>
        </table>

        <br>
        <a href="../dashboard.php" class="status pinjam">← Kembali ke Dashboard</a>
    </main>

</div>

</body>
</html>

<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}
include "../config/db.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pegawai</title>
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
            <a href="../peminjaman/index.php">Peminjaman</a>

            <?php if($_SESSION['role'] == 'admin'): ?>
                <a href="index.php" class="active">Pegawai</a>
            <?php endif; ?>

            <a href="../auth/logout.php" class="logout">Logout</a>
        </nav>
    </aside>
<div class="content">
    <h1>DATA PEGAWAI</h1>

    <a href="tambah.php" class="btn" style="max-width:200px;">+ Tambah Pegawai</a>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $no = 1;
            $q = mysqli_query($conn, "SELECT * FROM users");
            while ($u = mysqli_fetch_assoc($q)) {
            ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($u['nama']) ?></td>
                    <td><?= htmlspecialchars($u['username']) ?></td>
                    <td><?= htmlspecialchars($u['role']) ?></td>
                    <td>
                        <a href="edit.php?id=<?= $u['id'] ?>" class="status pinjam">Edit</a>
                        <a href="hapus.php?id=<?= $u['id'] ?>"
                           class="status kembali"
                           onclick="return confirm('Yakin hapus pegawai?')">
                           Hapus
                        </a>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>

    <br>
    <a href="../dashboard.php">← Kembali ke Dashboard</a>
</div>

</body>
</html>

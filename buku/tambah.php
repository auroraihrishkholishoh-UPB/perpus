<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location: ../auth/login.php");
    exit;
}
include "../config/db.php";

if(isset($_POST['simpan'])){
    mysqli_query($conn,"INSERT INTO buku VALUES(
        NULL,
        '$_POST[judul]',
        '$_POST[pengarang]',
        '$_POST[penerbit]',
        '$_POST[tahun]',
        '$_POST[stok]'
    )");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Buku</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="login-wrapper">
<div class="glass-card">
    <h2>Tambah Buku</h2>

    <form method="post">
        <label>Judul</label>
        <input type="text" name="judul" required>

        <label>Penulis</label>
        <input type="text" name="pengarang" required>

        <label>Penerbit</label>
        <input type="text" name="penerbit" required>

        <label>Tahun</label>
        <input type="number" name="tahun" required>

        <label>Stok</label>
        <input type="number" name="stok" required>

        <button class="btn" name="simpan">Simpan</button>
    </form>
</div>
</div>

</body>
</html>

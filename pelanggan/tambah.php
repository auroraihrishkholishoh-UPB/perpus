<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location: ../auth/login.php");
    exit;
}
include "../config/db.php";

if(isset($_POST['simpan'])){
    $nama    = $_POST['nama'];
    $alamat  = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];

    mysqli_query($conn,"INSERT INTO pelanggan VALUES (NULL,'$nama','$alamat','$no_hp')");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pelanggan</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="login-wrapper">
    <div class="glass-card">
        <h2>Tambah Pelanggan</h2>
        <p class="subtitle">Masukkan data pelanggan baru</p>

        <form method="POST">
            <label>Nama Pelanggan</label>
            <input type="text" name="nama" placeholder="Nama lengkap" required>

            <label>Alamat</label>
            <input type="text" name="alamat" placeholder="Alamat pelanggan">

            <label>Nomer hp</label>
            <input type="text" name="no_hp" placeholder="08xxxxxxxx">

            <button type="submit" name="simpan" class="btn">Simpan</button>
        </form>

        <br>
        <a href="index.php" class="status pinjam">← Kembali</a>
    </div>
</div>

</body>
</html>

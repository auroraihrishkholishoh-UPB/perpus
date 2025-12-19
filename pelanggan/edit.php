<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location: ../auth/login.php");
    exit;
}
include "../config/db.php";

$id = $_GET['id'];
$q  = mysqli_query($conn,"SELECT * FROM pelanggan WHERE id='$id'");
$p  = mysqli_fetch_assoc($q);

if(isset($_POST['update'])){
    $nama    = $_POST['nama'];
    $alamat  = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];

    mysqli_query($conn,"UPDATE pelanggan SET 
        nama='$nama',
        alamat='$alamat',
        no_hp='$no_hp'
        WHERE id='$id'
    ");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pelanggan</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="login-wrapper">
    <div class="glass-card">
        <h2>Edit Pelanggan</h2>
        <p class="subtitle">Perbarui data pelanggan</p>

        <form method="POST">
            <label>Nama Pelanggan</label>
            <input type="text" name="nama" value="<?= $p['nama'] ?>" required>

            <label>Alamat</label>
            <input type="text" name="alamat" value="<?= $p['alamat'] ?>">

            <label>Nomer HP</label>
            <input type="text" name="no_hp" value="<?= $p['no_hp'] ?>">

            <button type="submit" name="update" class="btn">Update</button>
        </form>

        <br>
        <a href="index.php" class="status pinjam">← Kembali</a>
    </div>
</div>

</body>
</html>

<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location: ../auth/login.php");
    exit;
}
include "../config/db.php";

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM buku WHERE id='$id'"));

if(isset($_POST['update'])){
    mysqli_query($conn,"UPDATE buku SET
        judul='$_POST[judul]',
        pengarang='$_POST[pengarang]',
        penerbit='$_POST[penerbit]',
        tahun='$_POST[tahun]',
        stok='$_POST[stok]'
        WHERE id='$id'
    ");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="login-wrapper">
<div class="glass-card">
    <h2>Edit Buku</h2>

    <form method="post">
        <label>Judul</label>
        <input type="text" name="judul" value="<?= $data['judul'] ?>" required>

        <label>Penulis</label>
        <input type="text" name="pengarang" value="<?= $data['pengarang'] ?>" required>

        <label>Penerbit</label>
        <input type="text" name="penerbit" value="<?= $data['penerbit'] ?>" required>

        <label>Tahun</label>
        <input type="number" name="tahun" value="<?= $data['tahun'] ?>" required>

        <label>Stok</label>
        <input type="number" name="stok" value="<?= $data['stok'] ?>" required>

        <button class="btn" name="update">Update</button>
    </form>
</div>
</div>

</body>
</html>

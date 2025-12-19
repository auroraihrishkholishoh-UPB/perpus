<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location: ../auth/login.php");
    exit;
}
include "../config/db.php";

if(isset($_POST['simpan'])){
    $pelanggan = $_POST['pelanggan'];
    $buku      = $_POST['buku'];
    $tanggal       = date('Y-m-d');

    // cek stok buku
    $cek = mysqli_query($conn, "SELECT stok FROM buku WHERE id='$buku'");
    $data = mysqli_fetch_assoc($cek);

    if($data && $data['stok'] > 0){

        // simpan peminjaman
        mysqli_query($conn,"
            INSERT INTO peminjaman
            (id_pelanggan, id_buku, tanggal_pinjam, tanggal_kembali, status)
            VALUES
            ('$pelanggan','$buku','$tanggal',NULL,'dipinjam')
        ");

        // kurangi stok
        mysqli_query($conn,"
            UPDATE buku
            SET stok = stok - 1
            WHERE id='$buku'
        ");

        header("Location: index.php");
        exit;
    } else {
        echo "<script>alert('Stok buku habis!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pinjam Buku</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="login-wrapper">
    <div class="glass-card">
        <h2>📖 Pinjam Buku</h2>
        <p class="subtitle">Input transaksi peminjaman</p>

        <form method="post">

            <label>Pelanggan</label>
            <select name="pelanggan" required>
                <option value="">-- Pilih Pelanggan --</option>
                <?php
                $p = mysqli_query($conn,"SELECT * FROM pelanggan");
                while($pl = mysqli_fetch_assoc($p)){
                    echo "<option value='{$pl['id']}'>{$pl['nama']}</option>";
                }
                ?>
            </select>

            <label>Buku</label>
            <select name="buku" required>
                <option value="">-- Pilih Buku --</option>
                <?php
                $b = mysqli_query($conn,"SELECT * FROM buku WHERE stok > 0");
                while($bk = mysqli_fetch_assoc($b)){
                    echo "<option value='{$bk['id']}'>
                        {$bk['judul']} (stok: {$bk['stok']})
                    </option>";
                }
                ?>
            </select>

            <button class="btn" name="simpan">💾 Simpan</button>

            <br><br>
            <a href="index.php" class="status dipinjam">← Kembali</a>
        </form>
    </div>
</div>

</body>
</html>

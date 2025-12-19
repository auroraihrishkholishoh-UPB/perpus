<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}
include "../config/db.php";

$error = "";

if (isset($_POST['simpan'])) {
    $nama     = htmlspecialchars($_POST['nama']);
    $username = htmlspecialchars($_POST['username']);
    $role     = $_POST['role'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // cek username
    $cek = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $cek->bind_param("s", $username);
    $cek->execute();
    $cek->store_result();

    if ($cek->num_rows > 0) {
        $error = "Username sudah digunakan!";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO users (nama, username, password, role)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $username, $password, $role);

        if ($stmt->execute()) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal menyimpan data pegawai!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pegawai</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="login-wrapper">
    <div class="glass-card">
        <h2>Tambah Pegawai</h2>
        <p class="subtitle">Masukkan data pegawai baru</p>

        <?php if ($error): ?>
            <p style="color:#fecaca; font-size:13px; margin-bottom:10px;">
                <?= $error ?>
            </p>
        <?php endif; ?>

        <form method="POST">
            <label>Nama Pegawai</label>
            <input type="text" name="nama" placeholder="Nama lengkap" required>

            <label>Username</label>
            <input type="text" name="username" placeholder="username login" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="password" required>

            <label>Role</label>
            <select name="role" required>
                <option value="">-- Pilih Role --</option>
                <option value="admin">Admin</option>
                <option value="pegawai">Pegawai</option>
            </select>

            <button type="submit" name="simpan" class="btn">Simpan</button>
        </form>

        <br>
        <a href="index.php" class="status pinjam">← Kembali</a>
    </div>
</div>

</body>
</html>

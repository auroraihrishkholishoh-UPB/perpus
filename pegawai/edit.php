<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/db.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// ambil data
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    header("Location: index.php");
    exit;
}

$error = "";

if (isset($_POST['update'])) {
    $nama     = htmlspecialchars($_POST['nama']);
    $username = htmlspecialchars($_POST['username']);
    $role     = $_POST['role'];

    // cek username dipakai user lain
    $cek = $conn->prepare(
        "SELECT id FROM users WHERE username = ? AND id != ?"
    );
    $cek->bind_param("si", $username, $id);
    $cek->execute();
    $cek->store_result();

    if ($cek->num_rows > 0) {
        $error = "Username sudah digunakan!";
    } else {
        $update = $conn->prepare(
            "UPDATE users SET nama=?, username=?, role=? WHERE id=?"
        );
        $update->bind_param("sssi", $nama, $username, $role, $id);

        if ($update->execute()) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal mengupdate data!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pegawai</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="login-wrapper">
    <div class="glass-card">
        <h2>Edit Pegawai</h2>
        <p class="subtitle">Perbarui data pegawai</p>

        <?php if ($error): ?>
            <p style="color:#fecaca; font-size:13px; margin-bottom:10px;">
                <?= $error ?>
            </p>
        <?php endif; ?>

        <form method="POST">
            <label>Nama Pegawai</label>
            <input type="text" name="nama"
                   value="<?= $data['nama'] ?>" required>

            <label>Username</label>
            <input type="text" name="username"
                   value="<?= $data['username'] ?>" required>

            <label>Role</label>
            <select name="role" required>
                <option value="admin"
                    <?= $data['role']=="admin" ? "selected" : "" ?>>
                    Admin
                </option>
                <option value="pegawai"
                    <?= $data['role']=="pegawai" ? "selected" : "" ?>>
                    Pegawai
                </option>
            </select>

            <button type="submit" name="update" class="btn">
                Update
            </button>
        </form>

        <br>
        <a href="index.php" class="status pinjam">← Kembali</a>
    </div>
</div>

</body>
</html>

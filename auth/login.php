<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Login | Perpustakaan</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="login-wrapper">
    <div class="glass-card">
        <h2>Perpustakaan</h2>
        <p class="subtitle">Silakan login untuk melanjutkan</p>

        <?php if(isset($_SESSION['error'])): ?>
            <div class="alert-error">
                <?= $_SESSION['error']; ?>
            </div>
        <?php unset($_SESSION['error']); endif; ?>

        <form method="POST" action="login_process.php">
            <label>Username</label>
            <input type="text" name="username" placeholder="Masukkan username" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="••••••••" required>

            <button class="btn">Login</button>
        </form>
    </div>
</div>

</body>
</html>

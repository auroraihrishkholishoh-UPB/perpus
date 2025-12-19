<?php
session_start();
include "../config/db.php";

$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = $_POST['password'];

$q = mysqli_query($conn,"SELECT * FROM users WHERE username='$username'");
$data = mysqli_fetch_assoc($q);

if($data && password_verify($password, $data['password'])){
    $_SESSION['login'] = true;
    $_SESSION['user_id'] = $data['idUtama'];
    $_SESSION['nama'] = $data['nama'];
    $_SESSION['role'] = $data['role'];

    header("Location: ../dashboard.php");
    exit;
}else{
    $_SESSION['error'] = "Username atau password salah";
    header("Location: login.php");
    exit;
}

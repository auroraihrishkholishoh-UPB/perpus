<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location: ../auth/login.php");
}
include "../config/db.php";

$id = $_GET['id'];
mysqli_query($conn,"DELETE FROM pelanggan WHERE id='$id'");

header("Location: index.php");

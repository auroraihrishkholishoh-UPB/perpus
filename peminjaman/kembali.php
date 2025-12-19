<?php
include "../config/db.php";

$id = $_GET['id'];

// ambil data peminjaman
$p = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM peminjaman WHERE id='$id'"));

// update peminjaman
mysqli_query($conn,"UPDATE peminjaman SET
    status='kembali',
    tanggal_kembali=CURDATE()
    WHERE id='$id'
");

// tambah stok buku
mysqli_query($conn,"UPDATE buku SET stok = stok + 1 WHERE id='$p[id_buku]'");

header("Location: index.php");

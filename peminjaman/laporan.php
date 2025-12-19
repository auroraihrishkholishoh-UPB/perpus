<?php
include "../config/db.php";
?>
<!DOCTYPE html>
<html>
<head>
<title>Laporan Peminjaman</title>
<style>
body{font-family:Arial}
table{width:100%;border-collapse:collapse}
th,td{border:1px solid #000;padding:8px}
th{background:#eee}
</style>
</head>
<body onload="window.print()">

<h2>LAPORAN PEMINJAMAN BUKU</h2>
<p>Tanggal cetak: <?= date('d-m-Y') ?></p>

<table>
<tr>
    <th>No</th>
    <th>Pelanggan</th>
    <th>Buku</th>
    <th>Tgl Pinjam</th>
    <th>Tgl Kembali</th>
    <th>Status</th>
</tr>

<?php
$no=1;
$q=mysqli_query($conn,"
SELECT p.*,pl.nama,b.judul 
FROM peminjaman p
JOIN pelanggan pl ON p.id_pelanggan=pl.id
JOIN buku b ON p.id_buku=b.id
");
while($d=mysqli_fetch_assoc($q)){
?>
<tr>
<td><?= $no++ ?></td>
<td><?= $d['nama'] ?></td>
<td><?= $d['judul'] ?></td>
<td><?= $d['tanggal_pinjam'] ?></td>
<td>
        <?php
        echo (!empty($d['tanggal_kembali']))
            ? $d['tanggal_kembali']
            : '-';
        ?>
    </td>
<td><?= $d['status'] ?></td>
</tr>
<?php } ?>
</table>

</body>
</html>

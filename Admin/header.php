<?php
include "../koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin - Header</title>
</head>
<body>
    <header style="margin-top:0; display:flex; justify-content:space-between; align-items:center; background:#BADFDB; padding:15px 30px;">
        <label style="font-size:26px;">Admin</label>
        <nav>
            <a href="index.php" style="margin-left:10px; text-decoration:none; color:black;">Restok</a>
            <a href="../transaksi/index.php" style="margin-left:10px; text-decoration:none; color:black;">Transaksi</a>
            <a href="../laporan.php" style="margin-left:10px; text-decoration:none; color:black;">Laporan</a>
            <a href="tambah.php" style="margin-left:10px; text-decoration:none; color:black;">Tambah Produk</a>
            <a href="../logout.php" style="margin-left:10px; text-decoration:none; color:black;">Logout</a>
        </nav>
    </header>
</body>
</html>

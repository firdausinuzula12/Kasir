<?php
include "../koneksi.php";

// Pastikan user sudah login
if (!isset($_SESSION['level'])) {
    header("Location: ../login.php");
    exit;
}

// Tentukan link kembali berdasarkan level user
if ($_SESSION['level'] == 'Admin') {
    $link_kembali = "../Admin/index.php";
} else {
    $link_kembali = "../Kasir/index.php";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi</title>
</head>
<body>
<header style="margin-top:0; display:flex; justify-content:space-between; align-items:center; background:#BADFDB; padding:15px 30px;">
    <label style="font-size:26px;">Transaksi</label>    
    <nav>
        <!-- Link kembali sesuai level -->
        <a href="<?= $link_kembali; ?>" style="margin-left:10px; text-decoration:none; color:black;">Kembali</a>

        <!-- Link lain -->
        <a href="../transaksi/index.php" style="margin-left:10px; text-decoration:none; color:black;">Transaksi</a>
        <a href="../laporan.php" style="margin-left:10px; text-decoration:none; color:black;">Laporan</a>
        <a href="../logout.php" style="margin-left:10px; text-decoration:none; color:black;">Logout</a>
    </nav>
</header>
</body>
</html>

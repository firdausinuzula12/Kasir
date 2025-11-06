<?php
include "../koneksi.php";

$id_transaksi = $_GET['id_transaksi'] ?? null;
if (!$id_transaksi) die("Transaksi tidak ditemukan.");

//untuk mengambil data transaksi
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT * FROM kasir_transaksi WHERE id_transaksi='$id_transaksi'
"));

//mengambil daftar barang yang dibeli
$barang = mysqli_query($koneksi, "
    SELECT nama_produk, jumlah, total_kos 
    FROM kasir_barang 
    WHERE id_transaksi='$id_transaksi'
");

//untuk menghitung total keseluruhan
$sum = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT SUM(jumlah) AS total_jumlah, SUM(total_kos) AS total_harga 
    FROM kasir_barang 
    WHERE id_transaksi='$id_transaksi'
"));
$total_jumlah = $sum['total_jumlah'] ?? 0;
$total_harga = $sum['total_harga'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota.. <?= $id_transaksi; ?></title>
</head>
<body onload="window.print()">
<center>
    <h2>Nota Pembayaran</h2>
    <p>ID Transaksi: <?= $id_transaksi; ?><br>
    Tanggal: <?= $data['tanggal']; ?></p>

    <table border="1" cellspacing="0" cellpadding="6" width="60%">
        <tr bgcolor="#f2f2f2">
            <th>Nama Produk</th>
            <th>Jumlah</th>
            <th>Total</th>
        </tr>
        <?php while ($d2 = mysqli_fetch_assoc($barang)) { ?>
        <tr>
            <td><?= $d2['nama_produk']; ?></td>
            <td align="center"><?= $d2['jumlah']; ?></td>
            <td>Rp <?= number_format($d2['total_kos']); ?></td>
        </tr>
        <?php } ?>
    </table>

    <h3>Total: Rp <?= number_format($total_harga); ?></h3>
    <p>Uang Cash: Rp <?= number_format($data['uang_cash']); ?><br>
    Kembalian: Rp <?= number_format($data['kembalian']); ?></p>
    <p><b>Terima Kasih!</b></p>
</center>
</body>
</html>

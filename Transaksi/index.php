<?php
session_start();
include "../koneksi.php";
include "header.php";

// Ambil level dari session
$level = $_SESSION['level'] ?? 'User'; // default kasir biar aman

// Ambil semua transaksi
$query = mysqli_query($koneksi, "SELECT * FROM kasir_transaksi ORDER BY id_transaksi DESC");

// Pencarian
if (isset($_POST['cari'])) {
    $keyword = mysqli_real_escape_string($koneksi, $_POST['keyword']);
    $query = mysqli_query($koneksi, "
        SELECT * FROM kasir_transaksi 
        WHERE id_transaksi LIKE '%$keyword%' 
        OR tanggal LIKE '%$keyword%'
        ORDER BY id_transaksi DESC
    ");
}
?>

<h2 align="center">Daftar Transaksi</h2>
<br>

<form method="POST" align="center">
    <input type="text" name="keyword" placeholder="Cari transaksi...">
    <button type="submit" name="cari" style="background-color:#41A67E; color:white;">Cari</button>
</form>
<br>

<?php while ($data = mysqli_fetch_assoc($query)) :
    $id_transaksi = $data['id_transaksi'];
    $barang = mysqli_query($koneksi, "SELECT * FROM kasir_barang WHERE id_transaksi='$id_transaksi'");
    $sum = mysqli_fetch_assoc(mysqli_query($koneksi, "
        SELECT SUM(jumlah) AS total_jumlah, SUM(total_kos) AS total_harga 
        FROM kasir_barang WHERE id_transaksi='$id_transaksi'
    "));
?>
    <table border="1" cellpadding="6" cellspacing="0" width="80%" align="center" style="margin-bottom:20px;">
        <tr bgcolor="#BADFDB">
            <td colspan="2">
                <b>ID Transaksi:</b> <?= $data['id_transaksi']; ?>
                <span style="float:right;">
                    <a href="print.php?id_transaksi=<?= $data['id_transaksi']; ?>">Cetak</a>

                    <?php if ($level === 'Admin') : ?>
                        &nbsp;|&nbsp;
                        <a href="hapus.php?id_transaksi=<?= $data['id_transaksi']; ?>" 
                           style="color:red;">Hapus</a>
                    <?php endif; ?>
                </span>
            </td>
        </tr>
        <tr>
            <td><b>Tanggal Pembelian</b></td>
            <td><?= $data['tanggal']; ?></td>
        </tr>
        <tr>
            <td><b>Nama Produk</b></td>
            <td>
                <ul>
                    <?php while ($p = mysqli_fetch_assoc($barang)) : ?>
                        <li><?= $p['nama_produk']; ?> (<?= $p['jumlah']; ?> pcs)</li>
                    <?php endwhile; ?>
                </ul>
            </td>
        </tr>
        <tr>
            <td><b>Jumlah Barang</b></td>
            <td><?= $sum['total_jumlah'] ?? 0; ?> pcs</td>
        </tr>
        <tr>
            <td><b>Total Harga</b></td>
            <td>Rp <?= number_format($sum['total_harga'] ?? 0, 0, ',', '.'); ?></td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                <?php if ($data['uang_cash'] == 0): ?>
                    <a href="tambah_produk.php?id_transaksi=<?= $id_transaksi; ?>">
                        <button style="background-color:#41A67E; color:white;">Tambah Produk</button>
                    </a>
                    &nbsp;
                    <a href="bayar.php?id_transaksi=<?= $id_transaksi; ?>">
                        <button style="background-color:#41A67E; color:white;">Bayar</button>
                    </a>
                <?php else: ?>
                    <b>Total Bayar:</b> Rp <?= number_format($data['uang_cash'], 0, ',', '.'); ?><br>
                    <b>Kembalian:</b> Rp <?= number_format($data['kembalian'], 0, ',', '.'); ?>
                <?php endif; ?>
            </td>
        </tr>
    </table>
<?php endwhile; ?>

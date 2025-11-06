<?php
session_start();
include "../koneksi.php";

if (!isset($_GET['id_transaksi'])) {
    echo "<script>alert('Transaksi tidak ditemukan.');location='index.php';</script>";
    exit;
}

$level = $_SESSION['level'];
$id_transaksi = $_GET['id_transaksi'];

// ambil data transaksi
$transaksi = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT * FROM kasir_transaksi WHERE id_transaksi='$id_transaksi'
"));
if (!$transaksi) {
    echo "<script>alert('Data transaksi tidak ditemukan.');location='index.php';</script>";
    exit;
}

// ambil daftar barang dalam transaksi
$barang_query = mysqli_query($koneksi, "
    SELECT b.*, p.stokNR 
    FROM kasir_barang b 
    LEFT JOIN kasir_produk p ON b.id_produk = p.id_produk
    WHERE b.id_transaksi='$id_transaksi'
");

// hitung total
$total = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT SUM(total_kos) AS total_harga 
    FROM kasir_barang 
    WHERE id_transaksi='$id_transaksi'
"));
$total_harga = $total['total_harga'] ?? 0;

// proses pembayaran
if (isset($_POST['bayar'])) {
    $uang_cash = (float) $_POST['uang_cash'];
    $kembalian = $uang_cash - $total_harga;

    if ($uang_cash < $total_harga) {
        echo "<script>alert('Uang tidak cukup untuk membayar!');history.back();</script>";
        exit;
    }

    // ambil semua barang dan gabungkan jadi satu baris
    $barang_result = mysqli_query($koneksi, "
        SELECT id_produk, nama_produk, hargaPCS, jumlah 
        FROM kasir_barang 
        WHERE id_transaksi='$id_transaksi'
    ");

    $id_produk_list = [];
    $nama_produk_list = [];
    $harga_list = [];
    $jumlah_list = [];

    while ($b = mysqli_fetch_assoc($barang_result)) {
        $id_produk_list[] = $b['id_produk'];
        $nama_produk_list[] = $b['nama_produk'];
        $harga_list[] = $b['hargaPCS'];
        $jumlah_list[] = $b['jumlah'];
    }

    // ubah jadi string dengan koma
    $id_produk_str = implode(', ', $id_produk_list);
    $nama_produk_str = implode(', ', $nama_produk_list);
    $harga_str = implode(', ', $harga_list);
    $jumlah_str = implode(', ', $jumlah_list);

    // update semua kolom di kasir_transaksi
    mysqli_query($koneksi, "
        UPDATE kasir_transaksi 
        SET id_produk='$id_produk_str',
            nama_produk='$nama_produk_str',
            hargaPCS='$harga_str',
            jumlah='$jumlah_str',
            total_kos='$total_harga',
            uang_cash='$uang_cash',
            kembalian='$kembalian'
        WHERE id_transaksi='$id_transaksi'
    ");

    // kurangi stok tiap produk
    $barang_stok = mysqli_query($koneksi, "SELECT id_produk, jumlah FROM kasir_barang WHERE id_transaksi='$id_transaksi'");
    while ($b = mysqli_fetch_assoc($barang_stok)) {
        mysqli_query($koneksi, "
            UPDATE kasir_produk 
            SET stokNR = stokNR - {$b['jumlah']} 
            WHERE id_produk='{$b['id_produk']}'
        ");
    }

    echo "<script>alert('Pembayaran berhasil! Semua produk telah disimpan ke kasir_transaksi.');location='index.php';</script>";
    exit;
}
?>

<h2 align="center">Pembayaran Transaksi</h2>
<br>

<table border="1" cellpadding="6" cellspacing="0" width="70%" align="center">
    <tr bgcolor="#BADFDB">
        <th colspan="4">Detail Transaksi ID: <?= $id_transaksi; ?></th>
    </tr>
    <tr>
        <th>Nama Produk</th>
        <th>Jumlah</th>
        <th>Harga / pcs</th>
        <th>Total</th>
    </tr>
    <?php while ($b = mysqli_fetch_assoc($barang_query)) : ?>
        <tr align="center">
            <td><?= htmlspecialchars($b['nama_produk']); ?></td>
            <td><?= $b['jumlah']; ?></td>
            <td>Rp <?= number_format($b['hargaPCS'], 0, ',', '.'); ?></td>
            <td>Rp <?= number_format($b['total_kos'], 0, ',', '.'); ?></td>
        </tr>
    <?php endwhile; ?>
    <tr bgcolor="#E3F1EF">
        <td colspan="3" align="right"><b>Total Harga:</b></td>
        <td><b>Rp <?= number_format($total_harga, 0, ',', '.'); ?></b></td>
    </tr>
</table>

<br>

<form method="POST" align="center">
    <label><b>Masukkan Uang Pembeli:</b></label><br>
    <input type="number" name="uang_cash" min="<?= $total_harga; ?>" required><br><br>
    <button type="submit" name="bayar" style="background-color:#41A67E; color:white;">Bayar Sekarang</button>
    &nbsp;
    <a href="index.php"><button type="button" style="background-color:gray; color:white;">Batal</button></a>
</form>

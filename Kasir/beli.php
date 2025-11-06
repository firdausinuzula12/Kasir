<?php
session_start();
include "../koneksi.php";

if (!isset($_GET['id_produk'])) {
    echo "<script>alert('Produk tidak ditemukan.');location='tambah_produk.php';</script>";
    exit;
}

$id_produk = $_GET['id_produk'];
$produk = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM kasir_produk WHERE id_produk='$id_produk'"));
if (!$produk) {
    echo "<script>alert('Produk tidak ditemukan di database.');location='tambah_produk.php';</script>";
    exit;
}

if (isset($_POST['beli'])) {
    $jumlah = (int)$_POST['jumlah'];
    if ($jumlah <= 0 || $jumlah > $produk['stokNR']) {
        echo "<script>alert('Jumlah tidak valid.');history.back();</script>";
        exit;
    }

    $id_produk = $produk['id_produk'];
    $nama_produk = $produk['nama_produk'];
    $hargaPCS = $produk['harga_br'];
    $total = $hargaPCS * $jumlah;
    $tanggal = date("Y-m-d");
    $id_user = $_SESSION['id_user'];
    $username = $_SESSION['username'];
    $level =$_SESSION['level'];

    // cari transaksi aktif (uang_cash = 0)
    $cek_transaksi = mysqli_fetch_assoc(mysqli_query($koneksi, "
        SELECT * FROM kasir_transaksi WHERE uang_cash=0 ORDER BY id_transaksi DESC LIMIT 1
    "));

    if ($cek_transaksi) {
        $id_transaksi = $cek_transaksi['id_transaksi'];
    } else {
        // buat transaksi baru
        mysqli_query($koneksi, "
            INSERT INTO kasir_transaksi (id_user, id_produk, nama_produk, jumlah, username, tanggal, uang_cash, kembalian, total_kos,level)
            VALUES ('$id_user', '$id_produk', '$nama_produk', '$jumlah', '$username', '$tanggal', 0, 0, 0, '$level')
        ");
        $id_transaksi = mysqli_insert_id($koneksi);
    }

    // masukkan detail ke kasir_barang
    $insert = mysqli_query($koneksi, "
        INSERT INTO kasir_barang (id_transaksi, id_produk, nama_produk, hargaPCS, jumlah, total_kos, tanggal)
        VALUES ('$id_transaksi', '$id_produk', '$nama_produk', '$hargaPCS', '$jumlah', '$total', '$tanggal')
    ");

    if ($insert) {
        // kurangi stok produk
        mysqli_query($koneksi, "
            UPDATE kasir_produk SET stokNR = stokNR - $jumlah WHERE id_produk='$id_produk'
        ");

        // update total transaksi
        mysqli_query($koneksi, "
            UPDATE kasir_transaksi 
            SET total_kos = (SELECT SUM(total_kos) FROM kasir_barang WHERE id_transaksi='$id_transaksi')
            WHERE id_transaksi='$id_transaksi'
        ");

        echo "<script>alert('Produk berhasil ditambahkan ke transaksi!');location='../Transaksi/index.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal menyimpan transaksi.');history.back();</script>";
    }
}
?>

<h2 align="center">Konfirmasi Pembelian</h2>

<form method="POST" align="center">
    <table border="1" cellpadding="6" cellspacing="0" width="70%" align="center">
        <tr bgcolor="#BADFDB">
            <th>ID Produk</th><th>Nama Produk</th><th>Harga / pcs</th><th>Stok</th>
        </tr>
        <tr align="center">
            <td><?= $produk['id_produk']; ?></td>
            <td><?= $produk['nama_produk']; ?></td>
            <td>Rp <?= number_format($produk['harga_br'], 0, ',', '.'); ?></td>
            <td><?= $produk['stokNR']; ?> pcs</td>
        </tr>
    </table>
    <br>
    <label><b>Jumlah Beli:</b></label><br>
    <input type="number" name="jumlah" min="1" max="<?= $produk['stokNR']; ?>" required><br><br>
    <button type="submit" name="beli" style="background-color:#41A67E; color:white;">Selanjutnya</button>
</form>

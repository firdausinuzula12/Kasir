<?php 
session_start();
include "../koneksi.php";

// Pastikan user sudah login terlebih dahulu
$id_user = $_SESSION['id_user'] ?? null;
if (!$id_user) {
    echo "<script>alert('Silakan login terlebih dahulu');location='../index.php';</script>";
    exit;
}

// Mengambil semua data produk secara default
$query = mysqli_query($koneksi, "SELECT * FROM kasir_produk ORDER BY id_produk DESC");

// Jika dilakukan pencarian produk
if (isset($_POST['cari'])) {
    $keyword = mysqli_real_escape_string($koneksi, $_POST['keyword']);
    $query = mysqli_query($koneksi, "
        SELECT * FROM kasir_produk 
        WHERE nama_produk LIKE '%$keyword%' 
        OR id_produk LIKE '%$keyword%' 
        ORDER BY id_produk DESC
    ");
}
?>

<h2 align="center">Tambah Produk ke Keranjang</h2>
<p align="center">
    <a href="index.php">
        <button style="background-color:#41A67E; color:white;">
            selesai
        </button>
    </a>
</p>

<form method="POST" align="center">
    <input type="text" name="keyword" placeholder="Cari produk...">
    <button type="submit" name="cari" style="background-color:#41A67E; color:white;">
        Cari
    </button>
</form>
<br>

<table border="1" cellpadding="6" cellspacing="0" width="90%" align="center">
    <tr bgcolor="#BADFDB">
        <th>ID Produk</th>
        <th>Foto</th>
        <th>Nama Produk</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>

    <?php while ($data = mysqli_fetch_assoc($query)) { ?>
    <tr>
        <td align="center"><?= $data['id_produk']; ?></td>
        <td align="center">
            <?php if (!empty($data['foto']) && file_exists("../img/".$data['foto'])): ?>
                <img src="../img/<?= $data['foto']; ?>" width="80">
            <?php else: ?>
                (No Foto)
            <?php endif; ?>
        </td>

        <td><?= htmlspecialchars($data['nama_produk']); ?></td>

        <td>Rp <?= number_format($data['harga_br'], 0, ',', '.'); ?></td>
        <td align="center"><?= $data['stokNR']; ?></td>
        <td align="center">
            <a href="../Kasir/beli.php?id_produk=<?= $data['id_produk']; ?>">
                <button type="button" style="background-color:#41A67E; color:white;">
                    Tambah
                </button>
            </a>
        </td>
    </tr>
    <?php } ?>
</table>

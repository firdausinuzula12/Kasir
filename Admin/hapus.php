<?php
include '../koneksi.php';
include 'header.php';

//untuk cek apakah ada id_produk di URL
if (!isset($_GET['id_produk']) || $_GET['id_produk'] === '') {
    echo "<script>alert('ID produk tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

$id_produk = mysqli_real_escape_string($koneksi, $_GET['id_produk']);

// mengambil data produk berdasarkan id_produk
$query = mysqli_query($koneksi, "SELECT * FROM kasir_produk WHERE id_produk='$id_produk'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>alert('Produk tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

// jika tombol hapus ditekan
if (isset($_POST['hapus'])) {
    // hapus file foto jika ada
    if (!empty($data['foto']) && file_exists("../img/" . $data['foto'])) {
        unlink("../img/" . $data['foto']);
    }

    // untuk menghapus dari database
    $delete = mysqli_query($koneksi, "DELETE FROM kasir_produk WHERE id_produk='$id_produk'");

    if ($delete) {
        echo "<script>alert('Produk berhasil dihapus!'); window.location='index.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal menghapus produk: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin - Hapus</title>
</head>
<body>
<h2 align="center">Hapus Produk</h2>
<table border="1" cellpadding="8" cellspacing="0" width="60%" align="center">
    <thead bgcolor="#BADFDB">
        <tr>
            <th>ID Produk</th>
            <th>Foto</th>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Stok</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td align="center"><?= htmlspecialchars($data['id_produk']) ?></td>
            <td align="center">
                <?php if (!empty($data['foto']) && file_exists("../img/" . $data['foto'])): ?>
                    <img src="../img/<?= htmlspecialchars($data['foto']) ?>" alt="<?= htmlspecialchars($data['nama_produk']) ?>" width="80" height="80">
                <?php else: ?>
                    (Tidak ada foto)
                <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($data['nama_produk']) ?></td>
            <td align="right">Rp <?= number_format($data['harga_br'], 0, ',', '.') ?></td>
            <td align="center"><?= htmlspecialchars($data['stokNR']) ?></td>
        </tr>
    </tbody>
</table>
<br>

<!-- konfirmasi sebelum hapus -->
<form method="POST" align="center" onsubmit="return confirm('Yakin ingin menghapus produk ini? Data tidak bisa dikembalikan.');">
    <button type="submit" name="hapus" style="background-color:#C0392B; color:white; padding:6px 15px;">Hapus Produk</button>
    <a href="index.php"><button type="button" style="background-color:#41A67E; color:white; padding:6px 15px;">Batal</button></a>
</form>
</body>
</html>

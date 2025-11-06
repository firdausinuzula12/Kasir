<?php
include '../koneksi.php'; 
include 'header.php';

// memastikan id_produk dikirim lewat URL 
if (!isset($_GET['id_produk']) || $_GET['id_produk'] === '') {
    echo "<script>alert('ID produk tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

$id_produk = mysqli_real_escape_string($koneksi, $_GET['id_produk']);

//mengambil data produk berdasarkan id_produk
$query = mysqli_query($koneksi, "SELECT * FROM kasir_produk WHERE id_produk='$id_produk'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>alert('Produk tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

//untuk proses jika form disubmit
if (isset($_POST['submit'])) {
    $stok_tambah = intval($_POST['stok_tambah']);

    if ($stok_tambah > 0) {
        $stok_baru = $data['stokNR'] + $stok_tambah;
        $update = mysqli_query($koneksi, "UPDATE kasir_produk SET stokNR='$stok_baru' WHERE id_produk='$id_produk'");
        if ($update) {
            echo "<script>alert('Stok berhasil ditambahkan!'); window.location='index.php';</script>";
            exit;
        } else {
            echo "<script>alert('Gagal memperbarui stok: " . mysqli_error($koneksi) . "');</script>";
        }
    } else {
        echo "<script>alert('Jumlah restok harus lebih dari 0');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin - Restok</title>
</head>
<body>

<h2 align="center">Restok Produk</h2>

<table border="1" cellpadding="8" cellspacing="0" width="60%" align="center">
    <thead bgcolor="#BADFDB">
        <tr>
            <th>ID Produk</th>
            <th>Foto</th>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Stok Saat Ini</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td align="center"><?= htmlspecialchars($data['id_produk']) ?></td>
            <td align="center">
                <img src="../img/<?= htmlspecialchars($data['foto']) ?>" alt="<?= htmlspecialchars($data['nama_produk']) ?>" width="80" height="80">
            </td>
            <td><?= htmlspecialchars($data['nama_produk']) ?></td>
            <td align="right">Rp <?= number_format($data['harga_br']) ?></td>
            <td align="center"><?= htmlspecialchars($data['stokNR']) ?></td>
        </tr>
    </tbody>
</table>
<br>

<form method="POST" align="center">
    <label>Tambah Stok:</label><br>
    <input type="number" name="stok_tambah" min="1" required><br><br>
    <button type="submit" name="submit" style="background-color:#41A67E; color:white;">Simpan stok</button>
    <a href="hapus.php?id_produk=<?= $data['id_produk']; ?>"><button type="button" style="background-color:#41A67E; color:white;">Hapus produk</button></a>
</form>
</body>
</html>

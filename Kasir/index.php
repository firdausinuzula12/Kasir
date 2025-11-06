<?php
include '../koneksi.php';
include 'header.php';

//untuk menginisialisasi variabel agar tidak undefined
$keyword = "";

//untuk cek pencarian lewat POST
if (isset($_POST['cari'])) {
    $keyword = mysqli_real_escape_string($koneksi, $_POST['keyword']);
    $query = "SELECT * FROM kasir_produk WHERE nama_produk LIKE '%$keyword%'";
}
//untuk cek pencarian lewat GET (input)
elseif (isset($_GET['keyword']) && $_GET['keyword'] !== '') {
    $keyword = mysqli_real_escape_string($koneksi, $_GET['keyword']);
    $query = "SELECT * FROM kasir_produk WHERE nama_produk LIKE '%$keyword%'";
}
//jika tidak ada pencarian
else {
    $query = "SELECT * FROM kasir_produk";
}

//untuk menjalankan query setelah semua kondisi di atas selesai
$hasil = mysqli_query($koneksi, $query);
if (!$hasil) {
    die("Query error: " . mysqli_error($koneksi));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir - Produk</title>
</head>
<body>
    <h2 align="center">Daftar Produk</h2>

    <form method="POST" align="center" style="margin-top: 10px; margin-bottom: 30px;">
        Cari Produk: 
        <input type="text" name="keyword" placeholder="Cari produk..." value="<?= htmlspecialchars($keyword) ?>">
        <input type="submit" name="cari" value="Cari" style="margin-left: 5px; background-color: #41A67E; color:white;"><br><br>
    </form>

    <?php if (!empty($keyword)): ?>
        <p align="center">Hasil pencarian untuk: <b><?= htmlspecialchars($keyword) ?></b></p>
    <?php endif; ?>

    <table border="1" cellpadding="8" cellspacing="0" width="80%" align="center">
        <thead>
            <tr bgcolor="#BADFDB">
                <th width="5%">No</th> 
                <th>Foto</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            if (mysqli_num_rows($hasil) > 0) {
                while ($data = mysqli_fetch_assoc($hasil)) { 
            ?> 
            <tr>
                <td align="center"><?= $no++ ?></td> 
                <td align="center">
                    <?php if (!empty($data['foto']) && file_exists("../img/" . $data['foto'])): ?>
                        <img src="../img/<?= htmlspecialchars($data['foto']) ?>" alt="<?= htmlspecialchars($data['nama_produk']) ?>" width="80" height="80">
                    <?php else: ?>
                        <span style="color:gray;">(Tidak ada foto)</span>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($data['nama_produk']) ?></td>
                <td align="right">Rp <?= number_format($data['harga_br'], 0, ',', '.') ?></td>
                <td align="center"><?= htmlspecialchars($data['stokNR']) ?></td>
                <td align="center">
                    <a href="beli.php?id_produk=<?= urlencode($data['id_produk']) ?>"> 
                        <button style="background-color:#41A67E; color:white;">Beli</button>
                    </a>
                </td>
            </tr>
            <?php 
                } 
            } else { 
            ?>
            <tr>
                <td colspan="6" align="center">Produk tidak ditemukan.</td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>

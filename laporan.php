<?php
include "koneksi.php";
session_start();

//menentukan link kembali berdasarkan level user
$kembali_link = "#";
if (isset($_SESSION['level'])) {
    if ($_SESSION['level'] == 'Admin') {
        $kembali_link = "Admin/index.php";
    } elseif ($_SESSION['level'] == 'User' || $_SESSION['level'] == 'User') {
        $kembali_link = "Kasir/index.php";
    }
}

$query = "SELECT * FROM kasir_produk";
//untuk pencarian 
if (isset($_POST['cari'])) {
    $keyword = mysqli_real_escape_string($koneksi, $_POST['keyword']);
    $query .= " WHERE nama_produk LIKE '%$keyword%'";
}

//mengurutkan stok
if (isset($_POST['stok_banyak'])) {
    $query .= " ORDER BY stokNR DESC";
} elseif (isset($_POST['stok_sedikit'])) {
    $query .= " ORDER BY stokNR ASC";
}
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Produk</title>
</head>
<body>
    <nav style="background-color:#BADFDB; padding:15px;">
        <a href="<?= $kembali_link ?>" style="color:black; text-decoration:none; font-weight:bold;">Kembali
        </a>
    </nav>
    <h2 align="center" style="margin-top: 25px;">Laporan Produk</h2>

    <!-- Form Pencarian-->
    <form method="POST" align="center" style="margin-top: 10px; margin-bottom: 30px;">
        Cari Produk: 
        <input type="text" name="keyword" placeholder="Nama produk">
        <input type="submit" name="cari" value="Cari" style="margin-left: 5px; background-color: #41A67E; color:white;"><br><br>

        <input type="submit" name="stok_banyak" value="Stok Terbanyak" style="margin: 5px; background-color:#41A67E; color:white;">
        <input type="submit" name="stok_sedikit" value="Stok Tersedikit" style="margin: 5px; background-color:#41A67E; color:white;">
        <?php if (isset($_SESSION['level']) && $_SESSION['level'] == 'Admin'): ?>
            <input type="submit" name="lihat_transaksi" value="Lihat Transaksi" style="margin: 5px; background-color:#41A67E; color:white;">
        <?php endif; ?>
    </form>

    <table border="1" width="80%" align="center" cellpadding="8" cellspacing="0" style="margin-bottom: 20px;">
        <thead>
            <tr bgcolor="#BADFDB">
                <th>No</th>
                <th>ID Produk</th>
                <th>Nama Produk</th>
                <th>Harga /pcs</th>
                <th>Stok Tersedia</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            if (mysqli_num_rows($result) > 0) {
                while ($data = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                            <td align='center'>{$no}</td>
                            <td>{$data['id_produk']}</td>
                            <td>{$data['nama_produk']}</td>
                            <td>Rp " . number_format($data['harga_br'], 0, ',', '.') . "</td>
                            <td align='center'>{$data['stokNR']} pcs</td>
                          </tr>";
                    $no++;
                }
            } else {
                echo "<tr><td colspan='5' align='center'><b>Tidak ada data produk.</b></td></tr>";
            }
            ?>
        </tbody>
    </table>

    <!-- Data Transaksi (hanya jika tombol ditekan) -->
    <?php if (isset($_POST['lihat_transaksi'])): ?>
        <h2 align="center" style="margin-top: 40px;">Data Transaksi</h2>

        <table border="1" width="80%" align="center" cellpadding="8" cellspacing="0" style="margin-top: 15px;">
            <thead>
                <tr bgcolor="#BADFDB">
                    <th>No</th>
                    <th>ID Transaksi</th>
                    <th>Nama Produk</th>
                    <th>Jumlah</th>
                    <th>Total Harga</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query_transaksi = "
                    SELECT t.id_transaksi, p.nama_produk, t.jumlah, t.total_kos AS total_harga, t.tanggal 
                    FROM kasir_transaksi t
                    JOIN kasir_produk p ON t.id_produk = p.id_produk
                    ORDER BY t.tanggal DESC
                ";
                $result_transaksi = mysqli_query($koneksi, $query_transaksi);
                $no = 1;
                if (mysqli_num_rows($result_transaksi) > 0) {
                    while ($transaksi = mysqli_fetch_assoc($result_transaksi)) {
                        echo "<tr>
                                <td align='center'>{$no}</td>
                                <td>{$transaksi['id_transaksi']}</td>
                                <td>{$transaksi['nama_produk']}</td>
                                <td align='center'>{$transaksi['jumlah']}</td>
                                <td>Rp " . number_format($transaksi['total_harga'], 0, ',', '.') . "</td>
                                <td align='center'>" . date('d-m-Y', strtotime($transaksi['tanggal'])) . "</td>
                              </tr>";
                        $no++;
                    }
                } else {
                    echo "<tr><td colspan='6' align='center'><b>Belum ada transaksi.</b></td></tr>";
                }
                ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>

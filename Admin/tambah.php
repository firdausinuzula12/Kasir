<?php
include "../koneksi.php";

//untuk proses menambah produk
if (isset($_POST['submit'])) {
    $nama_produk = trim($_POST['nama_produk']);
    $harga_br    = trim($_POST['harga_br']);
    $stokNR      = trim($_POST['stok']);
    $tanggal_bepp = date("Y-m-d");

    $foto = $_FILES['foto']['name'];
    $tmpFoto = $_FILES['foto']['tmp_name'];
    $namaFoto = $nama_produk . '-' . $foto;

    $ekstensiValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = strtolower(pathinfo($namaFoto, PATHINFO_EXTENSION));

    if (in_array($ekstensiGambar, $ekstensiValid)) {
        $lokasiUpload = '../img/';
        move_uploaded_file($tmpFoto, $lokasiUpload . $namaFoto);

        //menambah data produk ke dalam kasir_produk
        $query = mysqli_query($koneksi, "
            INSERT INTO kasir_produk (nama_produk, harga_br, stokNR, tanggal_bepp, foto)
            VALUES ('$nama_produk', '$harga_br', '$stokNR', '$tanggal_bepp', '$namaFoto')
        ");

        if ($query) {
            echo "<script>
                alert('Produk berhasil ditambahkan!');
                location='index.php';
            </script>";
        } else {
            echo "<script>
                alert('Gagal menambahkan produk!');
                location='tambah.php';
            </script>";
        }
    } else {
        echo "<script>
            alert('Ekstensi gambar tidak diperbolehkan (harus JPG, JPEG, atau PNG)!');
            location='tambah.php';
        </script>";
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin - Tambah</title>
</head>
<body>

    <!-- Header sederhana -->
    <header style="background: #BADFDB; padding:15px;">
        <a href="index.php" style="text-decoration:none; color:black; font-weight:bold;">Kembali</a>
    </header>
    <h2 align="center" style="margin-top:30px;">Tambah Produk</h2>

    <form method="POST" enctype="multipart/form-data" align="center">
        <table cellpadding="6" cellspacing="0" align="center">
            <tr>
                <td>Nama Produk</td>
                <td><input type="text" name="nama_produk" required></td>
            </tr>
            <tr>
                <td>Harga</td>
                <td><input type="number" name="harga_br" required></td>
            </tr>
            <tr>
                <td>Jumlah Stok</td>
                <td><input type="number" name="stok" required></td>
            </tr>
            <tr>
                <td>Foto Produk</td>
                <td><input type="file" name="foto" accept="image/*" required></td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <button type="submit" name="submit">Tambah Produk</button>
                    <a href="index.php"><button type="button">Batal</button></a>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>

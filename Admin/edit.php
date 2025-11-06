<?php
include "../koneksi.php";

$id_produk = $_GET['id_produk'];

// Ambil data produk berdasarkan id
$query = mysqli_query($koneksi, "SELECT * FROM kasir_produk WHERE id_produk = '$id_produk'");
$data = mysqli_fetch_assoc($query);

// Jika tombol update diklik
if (isset($_POST['update'])) {
    $nama_produk = $_POST['nama_produk'];
    $harga = $_POST['harga_br'];
    $stok = $_POST['stok'];

    // Cek apakah ada foto baru diupload
    if ($_FILES['foto']['name'] != "") {
        $foto = $_FILES['foto']['name'];
        $tmp = $_FILES['foto']['tmp_name'];
        $folder = "../img/" . $foto;

        // Upload foto baru
        if (move_uploaded_file($tmp, $folder)) {
            // Hapus foto lama jika ada dan berbeda
            if ($data['foto'] && file_exists("../img/" . $data['foto'])) {
                unlink("../img/" . $data['foto']);
            }

            // Update data + foto
            $query_update = "UPDATE kasir_produk 
                             SET nama_produk='$nama_produk', harga_br='$harga', stokNR='$stok', foto='$foto'
                             WHERE id_produk='$id_produk'";
        } else {
            echo "<script>alert('Gagal mengupload foto baru.');</script>";
            exit;
        }
    } else {
        // Jika tidak ganti foto
        $query_update = "UPDATE kasir_produk 
                         SET nama_produk='$nama_produk', harga_br='$harga', stokNR='$stok'
                         WHERE id_produk='$id_produk'";
    }

    // Eksekusi query update
    $update = mysqli_query($koneksi, $query_update);

    if ($update) {
        echo "<script>
                alert('Produk berhasil diperbarui!');
                window.location.href='index.php';
              </script>";
    } else {
        echo "<script>alert('Gagal memperbarui produk!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin - Edit</title>
</head>
<body>
    <h2 align="center">Edit Produk</h2>

    <form method="POST" enctype="multipart/form-data" style="width: 40%; margin: auto; display: flex; flex-direction: column; gap: 10px;">
        <label>Nama Produk:</label>
        <input type="text" name="nama_produk" value="<?= htmlspecialchars($data['nama_produk']) ?>" required>

        <label>Harga (Rp):</label>
        <input type="number" name="harga" value="<?= htmlspecialchars($data['harga_br']) ?>" required>

        <label>Stok:</label>
        <input type="number" name="stok" value="<?= htmlspecialchars($data['stokNR']) ?>" required>

        <label>Foto Produk Saat Ini:</label>
        <img src="../img/<?= htmlspecialchars($data['foto']) ?>" alt="<?= htmlspecialchars($data['nama_produk']) ?>" width="120" height="120">

        <label>Ganti Foto (opsional):</label>
        <input type="file" name="foto" accept="image/*">

        <div style="display: flex; justify-content: space-between; margin-top: 10px;">
            <button type="submit" name="update">Simpan Perubahan</button>
            <a href="index.php"><button type="button">Batal</button></a>
        </div>
    </form>
</body>
</html>

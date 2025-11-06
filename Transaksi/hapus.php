<?php
session_start();
include "../koneksi.php";

// Pastikan hanya admin yang bisa menghapus
if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'Admin') {
    echo "<script>
        alert('Akses ditolak! Hanya admin yang bisa menghapus transaksi.');
        window.location.href = 'index.php';
    </script>";
    exit;
}

// Pastikan ada id_transaksi yang dikirim
if (!isset($_GET['id_transaksi'])) {
    echo "<script>
        alert('ID Transaksi tidak ditemukan!');
        window.location.href = 'index.php';
    </script>";
    exit;
}

$id_transaksi = mysqli_real_escape_string($koneksi, $_GET['id_transaksi']);

// Hapus dulu data barang berdasarkan id_transaksi
$hapus_barang = mysqli_query($koneksi, "DELETE FROM kasir_barang WHERE id_transaksi = '$id_transaksi'");

// Hapus data utama di tabel kasir_transaksi
$hapus_transaksi = mysqli_query($koneksi, "DELETE FROM kasir_transaksi WHERE id_transaksi = '$id_transaksi'");

if ($hapus_transaksi) {
    echo "<script>
        alert('Transaksi dengan ID $id_transaksi berhasil dihapus!');
        window.location.href = 'index.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal menghapus transaksi!');
        window.location.href = 'index.php';
    </script>";
}
?>

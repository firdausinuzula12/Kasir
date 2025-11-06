-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 13, 2025 at 08:40 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kasir_project`
--

-- --------------------------------------------------------

--
-- Table structure for table `kasir_barang`
--

CREATE TABLE `kasir_barang` (
  `id_barang` int(11) NOT NULL,
  `id_transaksi` int(11) NOT NULL,
  `id_produk` int(11) DEFAULT NULL,
  `nama_produk` varchar(255) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `hargaPCS` double DEFAULT NULL,
  `total_kos` double NOT NULL,
  `tanggal` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kasir_barang`
--

INSERT INTO `kasir_barang` (`id_barang`, `id_transaksi`, `id_produk`, `nama_produk`, `jumlah`, `hargaPCS`, `total_kos`, `tanggal`) VALUES
(1, 1, 2, 'Donat Crispy', 1, 8000, 8000, '2025-10-12'),
(2, 0, 4, 'Choco Mint Cookies', 1, 5000, 5000, '2025-10-12'),
(3, 0, 5, 'Chocolate Lava Cake', 1, 25000, 25000, '2025-10-12'),
(4, 0, 5, 'Chocolate Lava Cake', 1, 25000, 25000, '2025-10-12'),
(5, 1, 5, 'Chocolate Lava Cake', 1, 25000, 25000, '2025-10-12'),
(6, 1, 1, 'Croissant', 3, 15000, 45000, '2025-10-12'),
(7, 2, 2, 'Donat Crispy', 1, 8000, 8000, '2025-10-12'),
(8, 2, 5, 'Chocolate Lava Cake', 1, 25000, 25000, '2025-10-12'),
(9, 2, 4, 'Choco Mint Cookies', 1, 5000, 5000, '2025-10-12'),
(10, 2, 1, 'Croissant', 1, 15000, 15000, '2025-10-12'),
(11, 3, 2, 'Donat Crispy', 3, 8000, 24000, '2025-10-12'),
(12, 3, 2, 'Donat Crispy', 2, 8000, 16000, '2025-10-12'),
(13, 4, 1, 'Croissant', 1, 15000, 15000, '2025-10-12'),
(14, 4, 5, 'Chocolate Lava Cake', 3, 25000, 75000, '2025-10-12'),
(15, 5, 4, 'Choco Mint Cookies', 2, 5000, 10000, '2025-10-12'),
(16, 5, 2, 'Donat Crispy', 2, 8000, 16000, '2025-10-12'),
(17, 6, 1, 'Croissant', 2, 15000, 30000, '2025-10-12'),
(18, 6, 4, 'Choco Mint Cookies', 2, 5000, 10000, '2025-10-12'),
(19, 6, 2, 'Donat Crispy', 3, 8000, 24000, '2025-10-12'),
(20, 7, 5, 'Chocolate Lava Cake', 2, 25000, 50000, '2025-10-12'),
(21, 7, 4, 'Choco Mint Cookies', 1, 5000, 5000, '2025-10-12'),
(22, 7, 2, 'Donat Crispy', 1, 8000, 8000, '2025-10-12'),
(23, 8, 2, 'Donat Crispy', 1, 8000, 8000, '2025-10-12'),
(24, 8, 2, 'Donat Crispy', 1, 8000, 8000, '2025-10-12'),
(25, 9, 1, 'Croissant', 1, 15000, 15000, '2025-10-12'),
(26, 9, 4, 'Choco Mint Cookies', 1, 5000, 5000, '2025-10-12'),
(27, 10, 2, 'Donat Crispy', 2, 8000, 16000, '2025-10-12'),
(28, 10, 0, 'Donat Crispy', 1, 8000, 8000, '2025-10-12'),
(29, 11, 2, 'Donat Crispy', 1, 8000, 8000, '2025-10-12'),
(30, 11, 0, 'Choco Mint Cookies', 1, 5000, 5000, '2025-10-12'),
(31, 12, 2, 'Donat Crispy', 4, 8000, 32000, '2025-10-12'),
(32, 13, 5, 'Chocolate Lava Cake', 3, 25000, 75000, '2025-10-12'),
(33, 13, 1, 'Croissant', 1, 15000, 15000, '2025-10-12'),
(34, 13, 0, 'Donat Crispy', 1, 8000, 8000, '2025-10-12'),
(35, 13, 0, 'Choco Mint Cookies', 2, 5000, 10000, '2025-10-12'),
(36, 14, 1, 'Croissant', 1, 15000, 15000, '2025-10-12'),
(37, 14, 0, 'Choco Mint Cookies', 1, 5000, 5000, '2025-10-12'),
(38, 15, 2, 'Donat Crispy', 1, 8000, 8000, '2025-10-12'),
(39, 15, 5, 'Chocolate Lava Cake', 1, 25000, 25000, '2025-10-12'),
(40, 16, 2, 'Donat Crispy', 1, 8000, 8000, '2025-10-12'),
(41, 16, 1, 'Croissant', 1, 15000, 15000, '2025-10-12'),
(42, 16, 5, 'Chocolate Lava Cake', 1, 25000, 25000, '2025-10-12'),
(43, 17, 2, 'Donat Crispy', 1, 8000, 8000, '2025-10-13'),
(44, 17, 5, 'Chocolate Lava Cake', 1, 25000, 25000, '2025-10-13'),
(45, 17, 1, 'Croissant', 1, 15000, 15000, '2025-10-13'),
(46, 18, 2, 'Donat Crispy', 1, 8000, 8000, '2025-10-13'),
(47, 18, 2, 'Donat Crispy', 1, 8000, 8000, '2025-10-13'),
(48, 18, 4, 'Choco Mint Cookies', 1, 5000, 5000, '2025-10-13'),
(49, 18, 5, 'Chocolate Lava Cake', 1, 25000, 25000, '2025-10-13'),
(50, 19, 5, 'Chocolate Lava Cake', 1, 25000, 25000, '2025-10-13'),
(51, 19, 4, 'Choco Mint Cookies', 1, 5000, 5000, '2025-10-13'),
(52, 22, 1, 'Croissant', 1, 15000, 15000, '2025-10-13'),
(53, 22, 1, 'Croissant', 1, 15000, 15000, '2025-10-13'),
(54, 22, 5, 'Chocolate Lava Cake', 1, 25000, 25000, '2025-10-13'),
(55, 23, 4, 'Choco Mint Cookies', 1, 5000, 5000, '2025-10-13'),
(56, 23, 5, 'Chocolate Lava Cake', 1, 25000, 25000, '2025-10-13'),
(57, 24, 2, 'Donat Crispy', 1, 8000, 8000, '2025-10-13'),
(58, 24, 2, 'Donat Crispy', 1, 8000, 8000, '2025-10-13'),
(59, 24, 5, 'Chocolate Lava Cake', 1, 25000, 25000, '2025-10-13'),
(60, 25, 1, 'Croissant', 1, 15000, 15000, '2025-10-13'),
(61, 25, 4, 'Choco Mint Cookies', 1, 5000, 5000, '2025-10-13'),
(62, 26, 1, 'Croissant', 1, 15000, 15000, '2025-10-13');

-- --------------------------------------------------------

--
-- Table structure for table `kasir_produk`
--

CREATE TABLE `kasir_produk` (
  `id_produk` int(11) NOT NULL,
  `nama_produk` varchar(255) DEFAULT NULL,
  `harga_br` double DEFAULT NULL,
  `stokNR` int(11) DEFAULT NULL,
  `tanggal_bepp` date DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kasir_produk`
--

INSERT INTO `kasir_produk` (`id_produk`, `nama_produk`, `harga_br`, `stokNR`, `tanggal_bepp`, `foto`) VALUES
(1, 'Croissant', 15000, 16, '2025-10-10', 'Croissant.jpg'),
(2, 'Donat Crispy', 8000, 16, '2025-10-10', 'Donat Crispy.jpeg'),
(4, 'Choco Mint Cookies', 5000, 18, '2025-10-11', 'Choco Mint Cookies-Choco Mint Cookies.jpeg'),
(5, 'Chocolate Lava Cake', 25000, 18, '2025-10-11', 'Chocolate Lava Cake-Chocolate Lava-coklat-lava.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `kasir_transaksi`
--

CREATE TABLE `kasir_transaksi` (
  `id_transaksi` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `nama_produk` varchar(255) NOT NULL,
  `hargaPCS` double NOT NULL,
  `jumlah` int(11) NOT NULL,
  `total_kos` double NOT NULL,
  `uang_cash` double NOT NULL,
  `kembalian` double NOT NULL,
  `tanggal` date NOT NULL,
  `id_user` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `level` enum('Admin','User') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kasir_transaksi`
--

INSERT INTO `kasir_transaksi` (`id_transaksi`, `id_produk`, `nama_produk`, `hargaPCS`, `jumlah`, `total_kos`, `uang_cash`, `kembalian`, `tanggal`, `id_user`, `username`, `level`) VALUES
(1, 0, '', 0, 0, 78000, 100000, 22000, '2025-10-12', 2, 'kasir', 'User'),
(2, 0, '', 0, 0, 53000, 55000, 2000, '2025-10-12', 2, 'kasir', 'User'),
(3, 2, 'Donat Crispy', 8000, 2, 40000, 100000, 60000, '2025-10-12', 2, 'kasir', 'User'),
(4, 5, 'Chocolate Lava Cake', 25000, 3, 90000, 100000, 10000, '2025-10-12', 2, 'kasir', 'Admin'),
(5, 2, 'Donat Crispy', 8000, 2, 26000, 50000, 24000, '2025-10-12', 2, 'kasir', 'Admin'),
(6, 2, 'Donat Crispy', 8000, 3, 64000, 100000, 36000, '2025-10-12', 2, 'kasir', 'Admin'),
(7, 0, '', 0, 0, 63000, 100000, 37000, '2025-10-12', 2, 'kasir', 'Admin'),
(8, 0, '', 0, 0, 16000, 20000, 4000, '2025-10-12', 2, 'kasir', 'Admin'),
(9, 0, 'Choco Mint Cookies', 0, 0, 20000, 50000, 30000, '2025-10-12', 2, 'kasir', 'Admin'),
(10, 0, '', 0, 0, 24000, 30000, 6000, '2025-10-12', 2, 'kasir', 'Admin'),
(11, 1, 'Croissant, Croissant', 15000, 1, 13000, 14000, 1000, '2025-10-12', 2, 'kasir', 'Admin'),
(13, 0, '', 0, 0, 108000, 110000, 2000, '2025-10-12', 2, 'kasir', 'Admin'),
(14, 0, '', 0, 0, 20000, 20000, 0, '2025-10-12', 2, 'kasir', 'Admin'),
(15, 0, '', 0, 0, 33000, 35000, 2000, '2025-10-12', 2, 'kasir', 'Admin'),
(16, 0, '', 0, 0, 48000, 50000, 2000, '2025-10-12', 2, 'kasir', 'Admin'),
(17, 0, '', 0, 0, 48000, 100000, 52000, '2025-10-13', 2, 'kasir', 'Admin'),
(18, 2, 'Donat Crispy', 0, 1, 46000, 100000, 54000, '2025-10-13', 2, 'kasir', 'Admin'),
(19, 5, 'Chocolate Lava Cake', 0, 1, 30000, 50000, 20000, '2025-10-13', 2, 'kasir', 'Admin'),
(22, 1, 'Croissant', 0, 1, 55000, 55000, 0, '2025-10-13', 2, 'kasir', 'Admin'),
(23, 4, 'Choco Mint Cookies, Chocolate Lava Cake', 5000, 1, 30000, 50000, 20000, '2025-10-13', 2, 'kasir', 'Admin'),
(24, 2, 'Donat Crispy, Donat Crispy, Chocolate Lava Cake', 8000, 1, 41000, 50000, 9000, '2025-10-13', 2, 'kasir', 'Admin'),
(25, 1, 'Croissant, Choco Mint Cookies', 15000, 1, 20000, 20000, 0, '2025-10-13', 2, 'kasir', 'Admin'),
(26, 1, 'Croissant', 15000, 1, 15000, 20000, 5000, '2025-10-13', 2, 'kasir', 'User');

-- --------------------------------------------------------

--
-- Table structure for table `kasir_user`
--

CREATE TABLE `kasir_user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `level` enum('Admin','User') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kasir_user`
--

INSERT INTO `kasir_user` (`id_user`, `username`, `password`, `level`) VALUES
(1, 'admin', 'admin12', 'Admin'),
(2, 'kasir', 'kasir12', 'User');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kasir_barang`
--
ALTER TABLE `kasir_barang`
  ADD PRIMARY KEY (`id_barang`);

--
-- Indexes for table `kasir_produk`
--
ALTER TABLE `kasir_produk`
  ADD PRIMARY KEY (`id_produk`);

--
-- Indexes for table `kasir_transaksi`
--
ALTER TABLE `kasir_transaksi`
  ADD PRIMARY KEY (`id_transaksi`);

--
-- Indexes for table `kasir_user`
--
ALTER TABLE `kasir_user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kasir_barang`
--
ALTER TABLE `kasir_barang`
  MODIFY `id_barang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `kasir_produk`
--
ALTER TABLE `kasir_produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `kasir_transaksi`
--
ALTER TABLE `kasir_transaksi`
  MODIFY `id_transaksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `kasir_user`
--
ALTER TABLE `kasir_user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

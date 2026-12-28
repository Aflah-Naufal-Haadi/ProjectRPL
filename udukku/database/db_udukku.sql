-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 28, 2026 at 04:49 PM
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
-- Database: `db_udukku`
--

-- --------------------------------------------------------

--
-- Table structure for table `bahan_baku`
--

CREATE TABLE `bahan_baku` (
  `id_bahan` int(11) NOT NULL,
  `nama_bahan` varchar(100) NOT NULL,
  `jumlah_stok` double NOT NULL DEFAULT 0,
  `satuan` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bahan_baku`
--

INSERT INTO `bahan_baku` (`id_bahan`, `nama_bahan`, `jumlah_stok`, `satuan`) VALUES
(1, 'Beras', 1, 'Kg'),
(2, 'ayam', 2, 'Kg'),
(3, 'Bayam', 2, 'Ikat');

-- --------------------------------------------------------

--
-- Table structure for table `checklist_belanja`
--

CREATE TABLE `checklist_belanja` (
  `id_checklist` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `id_pengguna` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `checklist_belanja`
--

INSERT INTO `checklist_belanja` (`id_checklist`, `tanggal`, `id_pengguna`) VALUES
(1, '2026-12-18', 5),
(2, '2026-12-19', 5),
(3, '2026-12-20', 5);

-- --------------------------------------------------------

--
-- Table structure for table `item_checklist`
--

CREATE TABLE `item_checklist` (
  `id_item` int(11) NOT NULL,
  `id_checklist` int(11) NOT NULL,
  `id_bahan` int(11) DEFAULT NULL,
  `nama_item` varchar(100) NOT NULL,
  `jumlah_dibutuhkan` double NOT NULL,
  `satuan` varchar(30) DEFAULT NULL,
  `sudah_dibeli` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `item_checklist`
--

INSERT INTO `item_checklist` (`id_item`, `id_checklist`, `id_bahan`, `nama_item`, `jumlah_dibutuhkan`, `satuan`, `sudah_dibeli`) VALUES
(1, 1, NULL, 'santan kelapa', 1, NULL, 1),
(2, 1, 1, 'Beras', 2, NULL, 1),
(5, 3, 2, 'ayam', 6, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int(11) NOT NULL,
  `id_penjualan` int(11) NOT NULL,
  `metode_pembayaran` enum('Tunai','QRIS','Transfer Bank') NOT NULL,
  `status_pembayaran` enum('Terkonfirmasi/Lunas','Menunggu Konfirmasi') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `id_pengguna` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `peran` enum('Pemilik','Anak Pemilik') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`id_pengguna`, `nama`, `email`, `password`, `peran`) VALUES
(5, 'Mpok Ideh', 'mpokideh@gmail.com', '12345\r\n', 'Pemilik'),
(6, 'Zahra', 'zahra@gmail.com', '12345', 'Anak Pemilik');

-- --------------------------------------------------------

--
-- Table structure for table `penjualan`
--

CREATE TABLE `penjualan` (
  `id_penjualan` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `kanal_penjualan` enum('Onsite','WhatsApp','GoFood','Lainnya') NOT NULL,
  `detail_pesanan` text NOT NULL,
  `total_nominal` double NOT NULL,
  `id_pengguna` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `penjualan`
--

INSERT INTO `penjualan` (`id_penjualan`, `tanggal`, `kanal_penjualan`, `detail_pesanan`, `total_nominal`, `id_pengguna`) VALUES
(17, '2026-12-18', 'Onsite', 'Nasi Uduk (x1) - Tunai', 10000, 5),
(18, '2026-12-18', 'Onsite', 'Nasi Uduk (x1) - Tunai', 12000, 5);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bahan_baku`
--
ALTER TABLE `bahan_baku`
  ADD PRIMARY KEY (`id_bahan`);

--
-- Indexes for table `checklist_belanja`
--
ALTER TABLE `checklist_belanja`
  ADD PRIMARY KEY (`id_checklist`),
  ADD KEY `id_pengguna` (`id_pengguna`);

--
-- Indexes for table `item_checklist`
--
ALTER TABLE `item_checklist`
  ADD PRIMARY KEY (`id_item`),
  ADD KEY `id_checklist` (`id_checklist`),
  ADD KEY `id_bahan` (`id_bahan`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `id_penjualan` (`id_penjualan`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id_pengguna`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `penjualan`
--
ALTER TABLE `penjualan`
  ADD PRIMARY KEY (`id_penjualan`),
  ADD KEY `id_pengguna` (`id_pengguna`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bahan_baku`
--
ALTER TABLE `bahan_baku`
  MODIFY `id_bahan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `checklist_belanja`
--
ALTER TABLE `checklist_belanja`
  MODIFY `id_checklist` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `item_checklist`
--
ALTER TABLE `item_checklist`
  MODIFY `id_item` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id_pengguna` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `penjualan`
--
ALTER TABLE `penjualan`
  MODIFY `id_penjualan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `checklist_belanja`
--
ALTER TABLE `checklist_belanja`
  ADD CONSTRAINT `checklist_belanja_ibfk_1` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `item_checklist`
--
ALTER TABLE `item_checklist`
  ADD CONSTRAINT `item_checklist_ibfk_1` FOREIGN KEY (`id_checklist`) REFERENCES `checklist_belanja` (`id_checklist`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `item_checklist_ibfk_2` FOREIGN KEY (`id_bahan`) REFERENCES `bahan_baku` (`id_bahan`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`id_penjualan`) REFERENCES `penjualan` (`id_penjualan`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `penjualan`
--
ALTER TABLE `penjualan`
  ADD CONSTRAINT `penjualan_ibfk_1` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

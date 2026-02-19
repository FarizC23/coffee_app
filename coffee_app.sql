-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Feb 19, 2026 at 01:16 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `coffee_app`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `id` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `stok` int DEFAULT '0',
  `satuan` varchar(20) DEFAULT 'pcs'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`id`, `nama`, `stok`, `satuan`) VALUES
(1, 'Kopi Arabica', 50, 'kg'),
(2, 'Kopi Robusta', 30, 'kg'),
(3, 'Susu UHT Full Cream', 100, 'liter'),
(4, 'Susu Kental Manis', 20, 'kaleng'),
(5, 'Gula Pasir', 80, 'kg'),
(6, 'Gula Aren', 15, 'kg'),
(7, 'Coklat Bubuk', 25, 'kg'),
(8, 'Sirup Vanila', 12, 'botol'),
(9, 'Es Batu', 500, 'kg'),
(10, 'Cangkir Kertas', 1000, 'pcs');

-- --------------------------------------------------------

--
-- Table structure for table `pengajuan`
--

CREATE TABLE `pengajuan` (
  `id` int NOT NULL,
  `diajukan_oleh` varchar(50) NOT NULL,
  `lokasi` varchar(100) DEFAULT NULL,
  `total_item` int DEFAULT '0',
  `status` enum('diajukan','disetujui','sedang diproses','sedang dikirim','terkirim','diterima') DEFAULT 'diajukan',
  `alasan` text,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pengajuan`
--

INSERT INTO `pengajuan` (`id`, `diajukan_oleh`, `lokasi`, `total_item`, `status`, `alasan`, `foto`, `created_at`) VALUES
(1, 'barista1', 'Cirebon', 1, 'diterima', '', '6981fbafd71cf_Screenshot (302).png', '2026-02-03 13:44:15'),
(2, 'barista1', 'Cirebon', 1, 'diterima', '', NULL, '2026-02-03 13:45:08'),
(3, 'barista1', 'Cirebon', 2, 'diterima', '', '69868de00dfc1_Screenshot (301).png', '2026-02-07 00:57:04'),
(5, 'barista1', 'Cirebon', 2, 'diterima', '', '698694a88c2ba_Screenshot (301).png', '2026-02-07 01:26:00'),
(6, 'barista1', 'Cirebon', 3, 'diterima', '', NULL, '2026-02-07 01:29:23'),
(7, 'barista1', 'Cirebon', 1, 'terkirim', '', NULL, '2026-02-07 01:36:02');

-- --------------------------------------------------------

--
-- Table structure for table `pengajuan_detail`
--

CREATE TABLE `pengajuan_detail` (
  `id` int NOT NULL,
  `pengajuan_id` int NOT NULL,
  `barang_id` int NOT NULL,
  `jumlah` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pengajuan_detail`
--

INSERT INTO `pengajuan_detail` (`id`, `pengajuan_id`, `barang_id`, `jumlah`) VALUES
(1, 1, 7, 1),
(2, 2, 10, 1),
(3, 3, 7, 1),
(4, 3, 2, 1),
(6, 5, 10, 8),
(7, 5, 7, 5),
(8, 6, 7, 1),
(9, 6, 9, 1),
(10, 6, 10, 1),
(11, 7, 9, 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','am','barista','gudang') NOT NULL,
  `lokasi` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `lokasi`) VALUES
(4, 'barista2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'barista', 'Jakarta'),
(6, 'admin', '$2y$10$NiGGItWDSCiYzbSSOxHWM.CHwQVRw0DtBwN8OINh5fVU4pQic6mDO', 'admin', NULL),
(7, 'am', '$2y$10$G9f0IUjXLz5XKNI4oYQzqePpMwIo.s98unj1t2tnQeqelqWH4CkoC', 'am', NULL),
(8, 'barista1', '$2y$10$6I0f6sTnqAh88TuS0/O/EObhVjqh84/oEyrRxr9PUvpAx1yLF5ixq', 'barista', 'Cirebon'),
(9, 'gudang', '$2y$10$hi.W3ehYSaTbzuOlrYsK7ukkRYmw/tuI7lcJYAE7vhcMFNg85L3Dq', 'gudang', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengajuan`
--
ALTER TABLE `pengajuan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengajuan_detail`
--
ALTER TABLE `pengajuan_detail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pengajuan_id` (`pengajuan_id`),
  ADD KEY `barang_id` (`barang_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barang`
--
ALTER TABLE `barang`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `pengajuan`
--
ALTER TABLE `pengajuan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pengajuan_detail`
--
ALTER TABLE `pengajuan_detail`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pengajuan_detail`
--
ALTER TABLE `pengajuan_detail`
  ADD CONSTRAINT `pengajuan_detail_ibfk_1` FOREIGN KEY (`pengajuan_id`) REFERENCES `pengajuan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pengajuan_detail_ibfk_2` FOREIGN KEY (`barang_id`) REFERENCES `barang` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

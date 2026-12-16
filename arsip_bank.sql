-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 10, 2026 at 02:23 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `arsip_bank`
--

-- --------------------------------------------------------

--
-- Table structure for table `bank_keluar`
--

CREATE TABLE `bank_keluar` (
  `id_bk` int(11) NOT NULL,
  `nama_bk` varchar(150) NOT NULL,
  `nama_bank` varchar(150) NOT NULL,
  `bulan` varchar(20) NOT NULL,
  `nomor_urut` varchar(30) DEFAULT NULL,
  `tahun` year(4) NOT NULL,
  `id_admin` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bank_keluar`
--

INSERT INTO `bank_keluar` (`id_bk`, `nama_bk`, `nama_bank`, `bulan`, `nomor_urut`, `tahun`, `id_admin`) VALUES
(1, 'BK', 'M7003', 'JANUARI - DESEMBER', '-', '2025', 1),
(2, 'BK', 'M7003', 'JANUARI - DESEMBER', '-', '2026', 1),
(3, 'BK', 'BRI309', 'JANUARI - DESEMBER', '-', '2025', 1),
(4, 'BK', 'BRI309', 'JANUARI - DESEMBER', '-', '2026', 1),
(5, 'BK', 'BCA399', 'JANUARI - DESEMBER', '-', '2025', 1),
(6, 'BK', 'BCA399', 'JANUARI - DESEMBER', '-', '2026', 1),
(7, 'BK', 'M044', 'JANUARI - DESEMBER', '-', '2025', 1),
(8, 'BK', 'M044', 'JANUARI - DESEMBER', '-', '2026', 1),
(9, 'BK', 'M5003', 'JANUARI - DESEMBER', '-', '2025', 1),
(10, 'BK', 'M5003', 'JANUARI - DESEMBER', '-', '2026', 1),
(11, 'BKK', 'KAS BF', 'JANUARI - DESEMBER', '-', '2025', 1),
(12, 'BKK', 'KAS BF', 'JANUARI - DESEMBER', '-', '2026', 1),
(13, 'BK', 'M0051', 'JANUARI - DESEMBER', '-', '2025', 1),
(14, 'BK', 'M0051', 'JANUARI - DESEMBER', '-', '2026', 1),
(15, 'BK', 'M344', 'JANUARI - DESEMBER', '-', '2025', 1),
(16, 'BK', 'M344', 'JANUARI - DESEMBER', '-', '2026', 1),
(17, 'BK', 'BCA009', 'JANUARI - DESEMBER', '-', '2025', 1),
(18, 'BK', 'BCA009', 'JANUARI - DESEMBER', '-', '2026', 1),
(19, 'BK', 'M099', 'JANUARI - DESEMBER', '-', '2025', 1),
(20, 'BK', 'BCA009', 'JANUARI - DESEMBER', '-', '2026', 1);

-- --------------------------------------------------------

--
-- Table structure for table `bank_masuk`
--

CREATE TABLE `bank_masuk` (
  `id_bm` int(11) NOT NULL,
  `nama_bm` varchar(150) NOT NULL,
  `nama_bank` varchar(150) NOT NULL,
  `bulan` varchar(20) NOT NULL,
  `nomor_urut` varchar(30) DEFAULT NULL,
  `tahun` year(4) NOT NULL,
  `id_admin` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bank_masuk`
--

INSERT INTO `bank_masuk` (`id_bm`, `nama_bm`, `nama_bank`, `bulan`, `nomor_urut`, `tahun`, `id_admin`) VALUES
(1, 'BM', 'M7003', 'JANUARI - DESEMBER', '-', '2025', 1),
(2, 'BM', 'M7003', 'JANUARI - DESEMBER', '-', '2026', 1),
(3, 'BM', 'BRI309', 'JANUARI - DESEMBER', '-', '2025', 1),
(4, 'BM', 'BRI309', 'JANUARI - DESEMBER', '-', '2026', 1),
(5, 'BM', 'BCA399', 'JANUARI - DESEMBER', '-', '2025', 1),
(6, 'BM', 'BCA399', 'JANUARI - DESEMBER', '-', '2026', 1),
(7, 'BM', 'M044', 'JANUARI - DESEMBER', '-', '2025', 1),
(8, 'BM', 'M044', 'JANUARI - DESEMBER', '-', '2026', 1),
(9, 'BM', 'M5003', 'JANUARI - DESEMBER', '-', '2025', 1),
(10, 'BM', 'M5003', 'JANUARI - DESEMBER', '-', '2026', 1),
(11, 'BKM', 'KAS BF', 'JANUARI - DESEMBER', '-', '2025', 1),
(12, 'BKM', 'KAS BF', 'JANUARI - DESEMBER', '-', '2026', 1),
(13, 'BM', 'M0051', 'JANUARI - DESEMBER', '-', '2025', 1),
(14, 'BM', 'M0051', 'JANUARI - DESEMBER', '-', '2026', 1),
(15, 'BM', 'M344', 'JANUARI - DESEMBER', '-', '2025', 1),
(16, 'BM', 'M344', 'JANUARI - DESEMBER', '-', '2026', 1),
(17, 'BM', 'BCA009', 'JANUARI - DESEMBER', '-', '2025', 1),
(18, 'BM', 'BCA009', 'JANUARI - DESEMBER', '-', '2026', 1),
(19, 'BM', 'M099', 'JANUARI - DESEMBER', '-', '2025', 1),
(20, 'BM', 'M099', 'JANUARI - DESEMBER', '-', '2026', 1),
(21, 'BM', 'KAS HB', 'JANUARI', '-', '2026', 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','pimpinan') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama`, `username`, `password`, `role`) VALUES
(1, 'Administrator', 'admin', '123', 'admin'),
(2, 'pimpinan', 'pimpinan', '456', 'pimpinan');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bank_keluar`
--
ALTER TABLE `bank_keluar`
  ADD PRIMARY KEY (`id_bk`),
  ADD KEY `fk_bk_user` (`id_admin`);

--
-- Indexes for table `bank_masuk`
--
ALTER TABLE `bank_masuk`
  ADD PRIMARY KEY (`id_bm`),
  ADD KEY `id_admin` (`id_admin`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bank_keluar`
--
ALTER TABLE `bank_keluar`
  MODIFY `id_bk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `bank_masuk`
--
ALTER TABLE `bank_masuk`
  MODIFY `id_bm` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bank_keluar`
--
ALTER TABLE `bank_keluar`
  ADD CONSTRAINT `fk_bk_user` FOREIGN KEY (`id_admin`) REFERENCES `users` (`id_user`) ON DELETE SET NULL;

--
-- Constraints for table `bank_masuk`
--
ALTER TABLE `bank_masuk`
  ADD CONSTRAINT `fk_bm_user` FOREIGN KEY (`id_admin`) REFERENCES `users` (`id_user`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

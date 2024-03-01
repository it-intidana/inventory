-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 27, 2024 at 09:58 AM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 8.1.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `abs`
--

-- --------------------------------------------------------

--
-- Table structure for table `t_surat_internal`
--

CREATE TABLE `t_surat_internal` (
  `tsi_id` int(11) NOT NULL,
  `tsi_nomor` varchar(30) DEFAULT NULL,
  `tsi_perihal` varchar(255) NOT NULL,
  `tsi_diminta_oleh` varchar(255) NOT NULL,
  `tsi_divisi` varchar(5) NOT NULL,
  `tsi_status` int(1) NOT NULL,
  `tsi_created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `tsi_updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `tsi_deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `t_surat_internal`
--

INSERT INTO `t_surat_internal` (`tsi_id`, `tsi_nomor`, `tsi_perihal`, `tsi_diminta_oleh`, `tsi_divisi`, `tsi_status`, `tsi_created_at`, `tsi_updated_at`, `tsi_deleted_at`) VALUES
(1, '0986', 'Memo pengeluaran untuk meeting', 'Ridha Aulia', '0009', 3, '2024-02-23 15:41:58', '2024-02-26 15:33:23', NULL),
(2, '0988', 'Beli mobil', 'Lucas Felix', '0009', 2, '2024-02-23 15:49:37', '2024-02-26 15:32:56', NULL),
(3, '0985', 'Beli somay', 'Faris Ahmad', '0010', 2, '2024-02-23 15:50:22', '2024-02-26 14:21:03', NULL),
(4, '0985', 'Memo', 'Lucas', '0014', 1, '2024-02-23 15:58:39', '2024-02-26 15:24:00', NULL),
(5, '0988', 'Memo', 'Faris', '0011', 2, '2024-02-23 15:58:52', '2024-02-26 15:18:53', NULL),
(6, NULL, 'Makan', 'Ridha', '0000', 2, '2024-02-25 19:15:37', '2024-02-26 15:21:29', NULL),
(7, NULL, 'makan', 'Ridha', '0000', 0, '2024-02-26 14:25:56', '2024-02-26 15:22:41', '2024-02-26 15:22:41'),
(8, '0986', 'Makn', 'Halo', '0000', 2, '2024-02-26 15:26:00', '2024-02-27 15:56:27', NULL),
(9, NULL, 'Sample', 'Faris', '0001', 0, '2024-02-27 15:55:21', '2024-02-27 15:55:21', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `t_surat_internal`
--
ALTER TABLE `t_surat_internal`
  ADD PRIMARY KEY (`tsi_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `t_surat_internal`
--
ALTER TABLE `t_surat_internal`
  MODIFY `tsi_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

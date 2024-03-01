-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 28 Feb 2024 pada 09.23
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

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
-- Struktur dari tabel `t_surat_internal`
--

CREATE TABLE `t_surat_internal` (
  `tsi_id` int(11) NOT NULL,
  `tsi_nomor` varchar(30) DEFAULT NULL,
  `tsi_perihal` varchar(255) NOT NULL,
  `tsi_diminta_oleh` varchar(255) NOT NULL,
  `tsi_divisi` varchar(5) NOT NULL,
  `tsi_status` int(1) NOT NULL,
  `tsi_date` datetime NOT NULL DEFAULT current_timestamp(),
  `tsi_created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `tsi_updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `tsi_deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data untuk tabel `t_surat_internal`
--

INSERT INTO `t_surat_internal` (`tsi_id`, `tsi_nomor`, `tsi_perihal`, `tsi_diminta_oleh`, `tsi_divisi`, `tsi_status`, `tsi_date`, `tsi_created_at`, `tsi_updated_at`, `tsi_deleted_at`) VALUES
(17, '0987', 'sample', 'anto', '0002', 2, '2024-02-28 00:00:00', '2024-02-28 13:20:27', '2024-02-28 13:28:11', NULL),
(18, '0988', 'makan', 'ridha', '0001', 1, '2024-02-28 00:00:00', '2024-02-28 13:31:46', '2024-02-28 13:43:15', NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `t_surat_internal`
--
ALTER TABLE `t_surat_internal`
  ADD PRIMARY KEY (`tsi_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `t_surat_internal`
--
ALTER TABLE `t_surat_internal`
  MODIFY `tsi_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

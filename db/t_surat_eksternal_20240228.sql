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
-- Struktur dari tabel `t_surat_eksternal`
--

CREATE TABLE `t_surat_eksternal` (
  `tse_id` int(11) NOT NULL,
  `tse_nomor` varchar(20) DEFAULT NULL,
  `tse_perihal` varchar(255) NOT NULL,
  `tse_diminta_oleh` varchar(255) NOT NULL,
  `tse_divisi` varchar(5) NOT NULL,
  `tse_status` int(1) NOT NULL,
  `tse_date` datetime NOT NULL DEFAULT current_timestamp(),
  `tse_created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `tse_updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `tse_deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data untuk tabel `t_surat_eksternal`
--

INSERT INTO `t_surat_eksternal` (`tse_id`, `tse_nomor`, `tse_perihal`, `tse_diminta_oleh`, `tse_divisi`, `tse_status`, `tse_date`, `tse_created_at`, `tse_updated_at`, `tse_deleted_at`) VALUES
(7, '0988', 'makan', 'far', '0009', 1, '2024-02-05 00:00:00', '2024-02-28 13:45:31', '2024-02-28 13:47:42', NULL),
(8, '0989', 'llll', 'lukas', '0010', 2, '2024-02-28 00:00:00', '2024-02-28 14:23:19', '2024-02-28 14:23:53', NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `t_surat_eksternal`
--
ALTER TABLE `t_surat_eksternal`
  ADD PRIMARY KEY (`tse_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `t_surat_eksternal`
--
ALTER TABLE `t_surat_eksternal`
  MODIFY `tse_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

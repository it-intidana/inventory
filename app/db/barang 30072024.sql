-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 30 Jul 2024 pada 08.29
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
-- Database: `barang`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `h_inventaris`
--

CREATE TABLE `h_inventaris` (
  `hi_id` int(11) NOT NULL,
  `tbi_id` int(11) NOT NULL,
  `hi_keterangan` varchar(255) NOT NULL,
  `hi_username` varchar(255) NOT NULL,
  `hi_created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(42, '2024-02-02-125252', 'App\\Database\\Migrations\\HTTransactionTable', 'default', 'App', 1707990825, 1),
(43, '2024-02-02-131045', 'App\\Database\\Migrations\\PBranchTable', 'default', 'App', 1707990826, 1),
(44, '2024-02-02-131635', 'App\\Database\\Migrations\\PCommonTable', 'default', 'App', 1707990826, 1),
(45, '2024-02-02-132027', 'App\\Database\\Migrations\\PCommonFraudTable', 'default', 'App', 1707990826, 1),
(46, '2024-02-02-132432', 'App\\Database\\Migrations\\PFraudMbTable', 'default', 'App', 1707990826, 1),
(47, '2024-02-02-134149', 'App\\Database\\Migrations\\TAktivitasNasabahTable', 'default', 'App', 1707990826, 1),
(48, '2024-02-02-144618', 'App\\Database\\Migrations\\TCoreBankingTable', 'default', 'App', 1707990826, 1),
(49, '2024-02-02-145855', 'App\\Database\\Migrations\\TLogPeminjamMobil', 'default', 'App', 1707990826, 1),
(50, '2024-02-02-152005', 'App\\Database\\Migrations\\TLogPeminjamRoomTable', 'default', 'App', 1707990826, 1),
(52, '2024-02-02-153343', 'App\\Database\\Migrations\\TLogSuratInternal', 'default', 'App', 1707990827, 1),
(53, '2024-02-02-154247', 'App\\Database\\Migrations\\TMeetingRoomTable', 'default', 'App', 1707990827, 1),
(54, '2024-02-02-154851', 'App\\Database\\Migrations\\TmobilTable', 'default', 'App', 1707990827, 1),
(55, '2024-02-02-155328', 'App\\Database\\Migrations\\TMobileBankingTable', 'default', 'App', 1707990827, 1),
(56, '2024-02-03-162602', 'App\\Database\\Migrations\\TPeminjamMobilTable', 'default', 'App', 1707990827, 1),
(57, '2024-02-03-165517', 'App\\Database\\Migrations\\TPeminjamRoomTable', 'default', 'App', 1707990827, 1),
(58, '2024-02-03-170736', 'App\\Database\\Migrations\\TSuratEksternalTable', 'default', 'App', 1707990827, 1),
(59, '2024-02-03-171434', 'App\\Database\\Migrations\\TSuratInternal', 'default', 'App', 1707990827, 1),
(60, '2024-02-03-172027', 'App\\Database\\Migrations\\TTransactionTable', 'default', 'App', 1707990827, 1),
(61, '2024-02-03-172502', 'App\\Database\\Migrations\\TUsersTable', 'default', 'App', 1707990827, 1),
(62, '2024-02-12-014901', 'App\\Database\\Migrations\\TAkses', 'default', 'App', 1707990827, 1),
(63, '2024-02-17-013053', 'App\\Database\\Migrations\\MMenu', 'default', 'App', 1709221316, 2),
(64, '2024-02-17-013112', 'App\\Database\\Migrations\\MSubMenu', 'default', 'App', 1709221316, 2),
(65, '2024-02-19-012404', 'App\\Database\\Migrations\\Tpermission', 'default', 'App', 1709221317, 2),
(66, '2024-02-02-153005', 'App\\Database\\Migrations\\TLogSuratEksternal', 'default', 'App', 1709627161, 3),
(67, '2024-03-18-033609', 'App\\Database\\Migrations\\TLogPeminjamDocument', 'default', 'App', 1711002503, 4),
(69, '2024-03-18-034729', 'App\\Database\\Migrations\\TPeminjamDocumentTable', 'default', 'App', 1711002503, 4),
(72, '2024-03-18-034258', 'App\\Database\\Migrations\\TDocumentTable', 'default', 'App', 1711607233, 5),
(73, '2024-04-05-041342', 'App\\Database\\Migrations\\TSertifikat', 'default', 'App', 1712297165, 6),
(74, '2024-04-17-010552', 'App\\Database\\Migrations\\TFiles', 'default', 'App', 1713316582, 7),
(75, '2024-05-20-035726', 'App\\Database\\Migrations\\ModuleDepartLevel', 'default', 'App', 1716177645, 8),
(76, '2024-05-30-062429', 'App\\Database\\Migrations\\TBarang', 'default', 'App', 1717052941, 9),
(95, '2024-05-30-062438', 'App\\Database\\Migrations\\TBarangMasuk', 'default', 'App', 1721356332, 10),
(96, '2024-05-30-062443', 'App\\Database\\Migrations\\TBarangKeluar', 'default', 'App', 1721356332, 10),
(97, '2024-05-30-062519', 'App\\Database\\Migrations\\TPeminjamBarang', 'default', 'App', 1721356332, 10),
(98, '2024-05-30-064016', 'App\\Database\\Migrations\\TLogBarang', 'default', 'App', 1721356332, 10),
(99, '2024-05-30-064113', 'App\\Database\\Migrations\\TLogBarangMasuk', 'default', 'App', 1721356332, 10),
(100, '2024-05-30-064132', 'App\\Database\\Migrations\\TLogBarangKeluar', 'default', 'App', 1721356332, 10),
(101, '2024-05-30-064344', 'App\\Database\\Migrations\\TLogPeminjamBarang', 'default', 'App', 1721356332, 10),
(102, '2024-06-04-032337', 'App\\Database\\Migrations\\TBarangInventaris', 'default', 'App', 1721356332, 10),
(103, '2024-07-12-034243', 'App\\Database\\Migrations\\HInventaris', 'default', 'App', 1721356332, 10);

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_barang`
--

CREATE TABLE `m_barang` (
  `tb_id` int(11) NOT NULL,
  `tb_name` varchar(50) NOT NULL,
  `tb_desc` text NOT NULL,
  `tb_category` varchar(50) NOT NULL,
  `tb_kode` varchar(50) NOT NULL,
  `tb_jenis` varchar(50) NOT NULL,
  `tb_stok` int(11) NOT NULL DEFAULT 0,
  `tb_dipinjam` int(11) NOT NULL DEFAULT 0,
  `tb_minstok` int(11) NOT NULL,
  `tb_useride` int(11) NOT NULL,
  `tb_userupde` int(11) DEFAULT NULL,
  `tb_created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `tb_updated_at` timestamp NULL DEFAULT NULL,
  `tb_deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data untuk tabel `m_barang`
--

INSERT INTO `m_barang` (`tb_id`, `tb_name`, `tb_desc`, `tb_category`, `tb_kode`, `tb_jenis`, `tb_stok`, `tb_dipinjam`, `tb_minstok`, `tb_useride`, `tb_userupde`, `tb_created_at`, `tb_updated_at`, `tb_deleted_at`) VALUES
(1, 'AC', 'untuk pendingin ruangan', 'Elektronik', 'PK', 'NON - ATK', 0, 0, 0, 1, NULL, '2024-07-25 06:14:18', NULL, NULL),
(2, 'Kertas HVS', '-', 'Barang Cetakan', 'PK', 'ATK - ART', 0, 0, 1, 1, NULL, '2024-07-25 06:16:45', NULL, NULL),
(3, 'TV', '-', 'Elektronik', 'PK', 'NON - ATK', 0, 0, 0, 1, NULL, '2024-07-25 06:18:52', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_depart_level`
--

CREATE TABLE `m_depart_level` (
  `mdl_id` int(11) NOT NULL,
  `mdl_depart_id` varchar(50) NOT NULL,
  `mdl_level_id` varchar(50) NOT NULL,
  `mdl_created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data untuk tabel `m_depart_level`
--

INSERT INTO `m_depart_level` (`mdl_id`, `mdl_depart_id`, `mdl_level_id`, `mdl_created_at`) VALUES
(1, '0001', 'L03', '2024-07-30 11:20:38'),
(2, '0002', 'L03', '2024-07-30 11:20:38'),
(3, '0003', 'L03', '2024-07-30 11:20:38'),
(4, '0004', 'L03', '2024-07-30 11:20:38'),
(5, '0005', 'L03', '2024-07-30 11:20:38'),
(6, '0006', 'L03', '2024-07-30 11:20:38'),
(7, '0007', 'L03', '2024-07-30 11:20:38'),
(8, '0008', 'L03', '2024-07-30 11:20:38'),
(9, '0009', 'L03', '2024-07-30 11:20:38'),
(10, '0010', 'L03', '2024-07-30 11:20:38'),
(11, '0011', 'L03', '2024-07-30 11:20:38'),
(12, '0012', 'L03', '2024-07-30 11:20:38'),
(13, '0013', 'L03', '2024-07-30 11:20:38'),
(14, '0014', 'L03', '2024-07-30 11:20:38'),
(15, '0015', 'L03', '2024-07-30 11:20:38'),
(16, '0016', 'L03', '2024-07-30 11:20:38'),
(17, '0017', 'L03', '2024-07-30 11:20:38'),
(18, '0018', 'L03', '2024-07-30 11:20:38'),
(19, '0019', 'L03', '2024-07-30 11:20:38'),
(20, '0020', 'L03', '2024-07-30 11:20:38'),
(21, '0021', 'L03', '2024-07-30 11:20:38'),
(22, '0022', 'L03', '2024-07-30 11:20:38'),
(23, '0023', 'L03', '2024-07-30 11:20:38'),
(24, '0024', 'L03', '2024-07-30 11:20:38'),
(25, '0025', 'L03', '2024-07-30 11:20:38'),
(26, '0026', 'L03', '2024-07-30 11:20:38'),
(27, '0027', 'L03', '2024-07-30 11:20:38'),
(28, '0028', 'L03', '2024-07-30 11:20:38'),
(29, '0029', 'L03', '2024-07-30 11:20:38'),
(30, '0030', 'L03', '2024-07-30 11:20:38'),
(31, '0001', 'L10', '2024-07-30 11:20:52'),
(32, '0002', 'L10', '2024-07-30 11:20:52'),
(33, '0003', 'L10', '2024-07-30 11:20:52'),
(34, '0004', 'L10', '2024-07-30 11:20:52'),
(35, '0005', 'L10', '2024-07-30 11:20:52'),
(36, '0006', 'L10', '2024-07-30 11:20:52'),
(37, '0007', 'L10', '2024-07-30 11:20:52'),
(38, '0008', 'L10', '2024-07-30 11:20:52'),
(39, '0009', 'L10', '2024-07-30 11:20:52'),
(40, '0010', 'L10', '2024-07-30 11:20:52'),
(41, '0011', 'L10', '2024-07-30 11:20:52'),
(42, '0012', 'L10', '2024-07-30 11:20:52'),
(43, '0013', 'L10', '2024-07-30 11:20:52'),
(44, '0014', 'L10', '2024-07-30 11:20:52'),
(45, '0015', 'L10', '2024-07-30 11:20:52'),
(46, '0016', 'L10', '2024-07-30 11:20:52'),
(47, '0017', 'L10', '2024-07-30 11:20:52'),
(48, '0018', 'L10', '2024-07-30 11:20:52'),
(49, '0019', 'L10', '2024-07-30 11:20:52'),
(50, '0020', 'L10', '2024-07-30 11:20:52'),
(51, '0021', 'L10', '2024-07-30 11:20:52'),
(52, '0022', 'L10', '2024-07-30 11:20:52'),
(53, '0023', 'L10', '2024-07-30 11:20:52'),
(54, '0024', 'L10', '2024-07-30 11:20:52'),
(55, '0025', 'L10', '2024-07-30 11:20:52'),
(56, '0026', 'L10', '2024-07-30 11:20:52'),
(57, '0027', 'L10', '2024-07-30 11:20:52'),
(58, '0028', 'L10', '2024-07-30 11:20:52'),
(59, '0029', 'L10', '2024-07-30 11:20:52'),
(60, '0030', 'L10', '2024-07-30 11:20:52');

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_menu`
--

CREATE TABLE `m_menu` (
  `m_id` int(11) NOT NULL,
  `m_name` varchar(255) NOT NULL,
  `m_url` varchar(255) NOT NULL,
  `m_icon` varchar(255) NOT NULL,
  `m_module_id` varchar(50) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT '2024-02-29 22:41:55',
  `updated_at` datetime NOT NULL DEFAULT '2024-02-29 22:41:55'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data untuk tabel `m_menu`
--

INSERT INTO `m_menu` (`m_id`, `m_name`, `m_url`, `m_icon`, `m_module_id`, `created_at`, `updated_at`) VALUES
(1, 'Dashboard', 'dashboard', 'ti ti-device-desktop-analytics', 'MD1', '2024-02-29 22:41:55', '2024-02-29 22:41:55'),
(2, 'Peminjaman Barang', 'pinjam', 'ti ti-package', 'MD4', '2024-02-29 22:41:55', '2024-02-29 22:41:55'),
(3, 'Managemen Barang', 'barang', 'ti ti-package', 'MD2', '2024-02-29 22:41:55', '2024-02-29 22:41:55'),
(4, 'Nomor Inventaris', 'barang/inventaris', 'ti ti-book', 'MD2', '2024-02-29 22:41:55', '2024-02-29 22:41:55'),
(5, 'Barang Masuk', 'barangmasuk', 'ti ti-package', 'MD2', '2024-02-29 22:41:55', '2024-02-29 22:41:55'),
(6, 'Barang Keluar', 'barangkeluar', 'ti ti-package', 'MD2', '2024-02-29 22:41:55', '2024-02-29 22:41:55'),
(7, 'Laporan Barang', 'laporan', 'ti ti-folder', 'MD2', '2024-02-29 22:41:55', '2024-02-29 22:41:55'),
(8, 'Menu', 'menu', 'ti ti-adjustments-horizontal', 'MD2', '2024-02-29 22:41:55', '2024-02-29 22:41:55'),
(9, 'Akses', 'user/permission', 'ti ti-license', 'MD2', '2024-02-29 22:41:55', '2024-02-29 22:41:55'),
(10, 'User', 'user', 'ti ti-scale', 'MD2', '2024-02-29 22:41:55', '2024-02-29 22:41:55'),
(11, 'Ubah Password', '\'user/edit/\' . session()->get(\'user_id\')', 'ti ti-lock-access', 'MD2', '2024-02-29 22:41:55', '2024-02-29 22:41:55'),
(12, 'Logout', 'logout', 'ti ti-logout', 'MD2', '2024-02-29 22:41:55', '2024-02-29 22:41:55');

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_sub_menu`
--

CREATE TABLE `m_sub_menu` (
  `ms_id` int(11) NOT NULL,
  `ms_name` varchar(255) NOT NULL,
  `ms_url` varchar(255) NOT NULL,
  `ms_menu_id` int(11) NOT NULL,
  `ms_order` int(2) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT '2024-02-29 22:41:56',
  `updated_at` datetime NOT NULL DEFAULT '2024-02-29 22:41:56'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data untuk tabel `m_sub_menu`
--

INSERT INTO `m_sub_menu` (`ms_id`, `ms_name`, `ms_url`, `ms_menu_id`, `ms_order`, `created_at`, `updated_at`) VALUES
(1, 'List Request Peminjaman', 'pinjam/list', 2, 1, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(2, '[A] Persetujuan Level 1', 'pinjam/setuju', 2, 2, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(3, '[A] Persetujuan Level 2', 'pinjam/setuju/ga', 2, 3, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(4, '[E] Barang Masuk', 'barang/masuk', 5, 1, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(5, '[A] Barang Masuk', 'barang/masuk/setuju', 5, 2, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(6, 'Pengembalian Barang', 'barang/masuk/pengembalian', 5, 3, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(7, '[E] Barang Keluar', 'barang/keluar', 6, 1, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(8, '[A] Barang Keluar', 'barang/keluar/setuju', 6, 2, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(9, 'Barang Masuk', 'barang/masuk/laporan', 7, 1, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(10, 'Barang Keluar', 'barang/keluar/laporan', 7, 2, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(11, 'Peminjaman Barang', 'pinjam/laporan', 7, 3, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(12, 'List User', 'user', 10, 1, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(13, 'Register User', 'user/register', 10, 2, '2024-02-29 22:41:56', '2024-02-29 22:41:56');

-- --------------------------------------------------------

--
-- Struktur dari tabel `p_branch`
--

CREATE TABLE `p_branch` (
  `pb_brncd` char(6) NOT NULL,
  `pb_brnnm` varchar(50) NOT NULL,
  `pb_address` varchar(110) NOT NULL,
  `pb_ctrlbrncd` varchar(100) NOT NULL,
  `pb_shrtnm` varchar(50) DEFAULT NULL,
  `pb_useride` varchar(10) NOT NULL,
  `pb_updatedte` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data untuk tabel `p_branch`
--

INSERT INTO `p_branch` (`pb_brncd`, `pb_brnnm`, `pb_address`, `pb_ctrlbrncd`, `pb_shrtnm`, `pb_useride`, `pb_updatedte`) VALUES
('001', 'KANTOR PUSAT', 'Jl. Tiang Bendera II No. 92,Jakarta Barat 11230', 'ALL', '1.KP', 'SYSTEM', '2017-06-06 13:21:36'),
('001_1', 'Komersil - 1 (Rudy)', 'Jl. Tiang Bendera II No. 92,Jakarta Barat 11230', 'SME', NULL, '', NULL),
('001_2', 'Komersil - 2 (Jerry)', 'Jl. Tiang Bendera II No. 92,Jakarta Barat 11230', 'SME', NULL, '', NULL),
('001_3', 'Komersil - 3 (Armed)', 'Jl. Tiang Bendera II No. 92,Jakarta Barat 11230', 'SME', NULL, '', NULL),
('001_6', 'Komersil - 6 (Petrus)', '', 'SME', NULL, '', NULL),
('002', 'KC FATMAWATI', 'Jl. Fatmawati No. 8A, Gandaria Selatan,Cilandak, Jakarta Selatan - 12420', 'UMKM', '2.FM', 'SYSTEM', '2017-06-06 13:21:36'),
('002_1', 'KK CIPULIR', '', 'UMKM', '2.CP', '', NULL),
('003', 'KC CABANG MATRAMAN', 'Rukan Mitra Matraman, JI. Matraman Raya No. 148, Blok A2, No. 8, Jakarta Timur - 13150', 'UMKM', '3.MT', 'SYSTEM', '2017-06-06 13:21:36'),
('004', 'KC TANGERANG', 'Jl. MH Thamrin No. 8C-D, Kel. Panunggangan, Kec. Pinang, Kota Tangerang - 15143', 'UMKM', '4.TR', 'SYSTEM', '2017-06-06 13:21:36'),
('004_1', 'KK CIMONE', '', 'UMKM', '4.CM', '', NULL),
('005', 'KC CIBINONG', 'Jl. Raya Tegar Beriman Ruko Cibinong City Center Blok A, No. 32, Bogor - 16916', 'UMKM', '5.CB', 'SYSTEM', '2017-06-06 13:21:36'),
('006', 'KC BEKASI - KALIMALANG', 'JI. Inspeksi Kalimalang Ruko Hexa Green Blok A4, Jatimulya Bekasi - 17510', 'UMKM', '6.BK', 'SYSTEM', '2017-06-06 13:21:36'),
('007', 'KC PANTAI INDAH KAPUK', 'Jl. Pantai Indah Utara 2 No. 8 - CR Metro Broadway - The Gallery, Jakarta Utara - 14460', 'UMKM', '7.PIK', 'SYSTEM', '2017-06-06 13:21:36'),
('007_1', 'Komersil - 4 (PIK)', 'Jl. Pantai Indah Utara 2 No. 8 - CR Metro Broadway - The Gallery, Jakarta Utara - 14460', 'SME', NULL, '', NULL),
('008', 'KC BEKASI - AHMAD YANI', 'Ruko Bekasi Mas Blok D No. 1 Jl. Jendral Ahmad Yani, Bekasi - 17141', 'UMKM', '8.BA', 'SYSTEM', '2017-06-06 13:21:36');

-- --------------------------------------------------------

--
-- Struktur dari tabel `p_common`
--

CREATE TABLE `p_common` (
  `pc_fieldnm` varchar(15) NOT NULL,
  `pc_fieldcd` varchar(6) NOT NULL,
  `pc_descrip` varchar(100) NOT NULL,
  `pc_useride` varchar(20) NOT NULL,
  `pc_updatedte` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data untuk tabel `p_common`
--

INSERT INTO `p_common` (`pc_fieldnm`, `pc_fieldcd`, `pc_descrip`, `pc_useride`, `pc_updatedte`) VALUES
('DEPARTMENT', '0000', 'Administrator', 'SYSTEM', '2017-06-09 08:48:32'),
('DEPARTMENT', '0001', 'Dewan Komisaris', 'SYSTEM', '2017-06-09 08:41:26'),
('DEPARTMENT', '0002', 'Direktur Utama', 'SYSTEM', '2017-06-09 08:41:26'),
('DEPARTMENT', '0003', 'Direktur', 'SYSTEM', '2017-06-09 08:41:26'),
('DEPARTMENT', '0004', 'Marketing & Collection', 'SYSTEM', '2017-06-09 08:41:27'),
('DEPARTMENT', '0005', 'Collection & Remedial', 'SYSTEM', '2017-06-09 08:41:27'),
('DEPARTMENT', '0006', 'HR', 'SYSTEM', '2017-06-09 08:41:27'),
('DEPARTMENT', '0007', 'Operasional', 'SYSTEM', '2017-06-09 08:41:27'),
('DEPARTMENT', '0008', 'Audit Intern', 'SYSTEM', '2017-06-09 08:41:27'),
('DEPARTMENT', '0009', 'Information Technology', 'SYSTEM', '2017-06-09 08:41:27'),
('DEPARTMENT', '0010', 'Kepatuhan & Manajemen Risiko', 'SYSTEM', '2017-06-09 08:41:27'),
('DEPARTMENT', '0011', 'Accounting, FI & MIS', 'SYSTEM', '2017-06-09 08:41:27'),
('DEPARTMENT', '0012', 'Marketing Funding', 'SYSTEM', '2017-06-09 08:41:27'),
('DEPARTMENT', '0013', 'Marketing Lending', 'SYSTEM', '2017-06-09 08:41:27'),
('DEPARTMENT', '0014', 'Teller', 'SYSTEM', '2017-06-09 08:41:27'),
('DEPARTMENT', '0015', 'Customer Service', 'SYSTEM', '2017-06-09 08:41:27'),
('DEPARTMENT', '0016', 'Back Office', 'SYSTEM', '2017-06-09 08:41:27'),
('DEPARTMENT', '0017', 'Admin Kredit', 'SYSTEM', '2017-06-09 08:41:27'),
('DEPARTMENT', '0018', 'Legal', 'SYSTEM', '2017-06-09 08:41:27'),
('DEPARTMENT', '0019', 'Jaminan', 'SYSTEM', '2017-06-09 08:41:27'),
('DEPARTMENT', '0020', 'Kredit BIC', 'GALIH', '2018-08-02 10:40:13'),
('DEPARTMENT', '0021', 'Branch Head', 'SYSTEM', '2023-03-20 14:24:33'),
('DEPARTMENT', '0022', 'Regional Business Manager', 'SYSTEM', '2023-03-20 14:25:17'),
('DEPARTMENT', '0023', 'Credit Analyst', 'SYSTEM', '2023-03-20 14:25:34'),
('DEPARTMENT', '0024', 'Kepala Bisnis Cabang 1', 'SYSTEM', '2023-04-17 13:23:02'),
('DEPARTMENT', '0025', 'Kepala Wilayah', 'SYSTEM', '2023-04-17 13:23:02'),
('DEPARTMENT', '0026', 'Admin Lending', 'SYSTEM', '2023-05-12 10:32:18'),
('DEPARTMENT', '0027', 'Kepala Komersil', 'SYSTEM', '2023-05-12 11:02:48'),
('DEPARTMENT', '0028', 'Team Leader', 'SYSTEM', '2024-02-29 21:03:23'),
('DEPARTMENT', '0029', 'GA', 'SYSTEM', '2024-02-29 21:04:15'),
('DEPARTMENT', '0030', 'SECURITY', 'SYSTEM', '2024-02-29 21:30:29'),
('AKSESBARANG', 'AB1', '[\"0000\",\"0029\"]', 'SYSTEM', '2024-06-19 10:05:13'),
('AKSESKADIV', 'AK1', '[\"L03\"]', 'SYSTEM', '2024-07-10 22:35:14'),
('CATEGORYITEM', 'CI1', 'Elektronik', 'SYSTEM', '2024-05-08 13:43:38'),
('CATEGORYITEM', 'CI2', 'Kebersihan', 'SYSTEM', '2024-05-08 13:43:38'),
('CATEGORYITEM', 'CI3', 'Barang Cetakan', 'SYSTEM', '2024-05-08 13:43:38'),
('CATEGORYITEM', 'CI4', 'Alat Tulis', 'SYSTEM', '2024-05-16 08:41:50'),
('CATEGORYITEM', 'CT5', 'Buku Tabungan', 'SYSTEM', '2024-07-11 13:44:43'),
('CATEGORYITEM', 'CT6', 'Bilyet Deposito', 'SYSTEM', '2024-07-11 13:44:43'),
('CATEGORYITEM', 'CT7', 'Souvenir', 'SYSTEM', '2024-07-11 14:06:41'),
('KODEINV', 'HW', 'Hardware', 'SYSTEM', '2024-06-13 15:35:58'),
('JENISBARANG', 'JB1', 'ATK - ART', 'SYSTEM', '2024-07-11 14:08:52'),
('JENISBARANG', 'JB2', 'NON - ATK', 'SYSTEM', '2024-07-11 14:08:52'),
('LEVEL', 'L01', 'Director', 'SYSTEM', '2017-06-09 13:21:42'),
('LEVEL', 'L02', 'General Manager', 'ADMIN', '2022-12-28 15:04:48'),
('LEVEL', 'L03', 'Division Head', 'SYSTEM', '2017-06-09 13:21:42'),
('LEVEL', 'L04', 'Department Head', 'SYSTEM', '2017-06-09 13:21:42'),
('LEVEL', 'L05', 'Sub Department Head', 'SYSTEM', '2017-06-09 13:21:42'),
('LEVEL', 'L06', 'Section Head', 'SYSTEM', '2017-06-09 13:21:42'),
('LEVEL', 'L07', 'Supervisor', 'SYSTEM', '2017-06-09 13:21:42'),
('LEVEL', 'L08', 'Operator', 'SYSTEM', '2017-06-09 13:21:42'),
('LEVEL', 'L09', 'Commissioner', 'SYSTEM', '2017-06-09 13:21:42'),
('LEVEL', 'L10', 'Staff', 'SYSTEM', '2024-05-03 13:22:20'),
('LIMIT', 'LM', '15', 'SYSTEM', '2024-07-19 15:03:53'),
('MODULE', 'MD1', 'Main', 'SYSTEM', '2024-03-03 17:25:16'),
('MODULE', 'MD2', 'Master', 'SYSTEM', '2024-03-03 17:27:44'),
('MODULE', 'MD3', 'Credit Scoring', 'SYSTEM', '2024-03-03 17:26:12'),
('MODULE', 'MD4', 'Laporan', 'SYSTEM', '2024-03-03 17:26:50'),
('MEREK', 'MR1', 'Daikin', 'SYSTEM', '2024-07-04 08:42:22'),
('MEREK', 'MR10', 'Powerlogic', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR11', 'Simbadda', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR12', 'Sim V', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR13', 'Sim X', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR14', 'Dell', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR15', 'Sanken', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR16', 'Gea Halley', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR17', 'Sharp', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR18', 'Panasonic', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR19', 'Lion', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR2', 'Mitsubishi', 'SYSTEM', '2024-07-04 08:42:46'),
('MEREK', 'MR20', 'Brother', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR21', 'Xiaomi', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR22', 'Lenovo', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR23', 'Infinix', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR24', 'Samsung', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR25', 'Logitech', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR26', 'Pansonic', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR27', 'Samsung', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR28', 'Sharp', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR29', 'LG', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR3', 'Panasonic', 'SYSTEM', '2024-07-04 08:43:11'),
('MEREK', 'MR30', 'Futura', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR31', 'Chairman', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR32', 'Indachi', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR33', 'Ergotec', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR34', 'Pexio', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR35', 'Alforwork', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR36', 'Lenovo', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR37', 'Asus', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR38', 'HP', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR39', 'Dell', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR4', 'Paper One', 'SYSTEM', '2024-07-04 08:44:45'),
('MEREK', 'MR40', 'Acer', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR41', 'Apple', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR42', 'MSI', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR43', 'Lion', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR44', 'DataScrip', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR45', 'Dino', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR46', 'Orbitrend', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR47', 'Uno', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR48', 'Versaguna', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR49', 'Glory GNH', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR5', 'Priority', 'SYSTEM', '2024-07-04 08:45:00'),
('MEREK', 'MR50', 'Kozure', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR51', 'Benq', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR52', 'Dell', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR53', 'LG', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR54', 'Philips', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR55', 'Asus', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR56', 'Lenovo', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR57', 'Logitech', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR58', 'Epson', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR59', 'HP Laserjet', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR6', 'Chubb', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR60', 'Epson', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR61', 'Plustek', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR62', 'Canon', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR63', 'Artech', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR64', 'Sony', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR65', 'Panasonic', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR66', 'Xiaomi', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR67', 'TCL', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR68', 'Panasonic', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR69', 'LG', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR7', 'ABAKA', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR70', 'Prolink', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR71', 'APC', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR72', 'Krisbow', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR8', 'Ichiban', 'Admin', '2024-07-25 09:47:53'),
('MEREK', 'MR9', 'Hiksvision', 'Admin', '2024-07-25 09:47:53'),
('KODEINV', 'PK', 'Peralatan Kantor', 'SYSTEM', '2024-06-13 15:36:47'),
('KODEINV', 'SW', 'Software', 'SYSTEM', '2024-06-13 15:36:47'),
('VENDOR', 'VD1', 'Sarinah', 'SYSTEM', '2024-07-20 19:50:11'),
('VENDOR', 'VD10', 'Versaguna', '', '2024-07-22 11:10:30'),
('VENDOR', 'VD11', 'Subur', '', '2024-07-22 11:10:30'),
('VENDOR', 'VD12', 'Pexio', '', '2024-07-22 11:10:30'),
('VENDOR', 'VD13', 'All For Work', '', '2024-07-22 11:10:30'),
('VENDOR', 'VD14', 'Sinar Abadi', '', '2024-07-22 11:10:30'),
('VENDOR', 'VD15', 'Mecosuprin Secure Printing', '', '2024-07-22 11:10:30'),
('VENDOR', 'VD16', 'Sandy Jaya Printing', '', '2024-07-22 11:10:30'),
('VENDOR', 'VD17', 'Jaket', '', '2024-07-22 11:10:30'),
('VENDOR', 'VD18', 'Cahaya Kurnia', '', '2024-07-22 11:10:30'),
('VENDOR', 'VD19', 'Citramas', '', '2024-07-22 11:10:30'),
('VENDOR', 'VD2', 'VP Sarinah', 'SYSTEM', '2024-07-20 19:50:11'),
('VENDOR', 'VD20', 'Imajiner', '', '2024-07-22 11:10:30'),
('VENDOR', 'VD21', 'Tokopedia', '', '2024-07-26 08:46:29'),
('VENDOR', 'VD22', 'Shopee', '', '2024-07-26 08:46:29'),
('VENDOR', 'VD3', 'MC BCA Kak Jay', '', '2024-07-22 11:10:30'),
('VENDOR', 'VD4', 'Band Mas Rama', '', '2024-07-22 11:10:30'),
('VENDOR', 'VD5', 'Plakat', '', '2024-07-22 11:10:30'),
('VENDOR', 'VD6', 'RD Elektronik', '', '2024-07-22 11:10:30'),
('VENDOR', 'VD7', 'PT Bumen Redja Abadi', '', '2024-07-22 11:10:30'),
('VENDOR', 'VD8', 'Fastcom', '', '2024-07-22 11:10:30'),
('VENDOR', 'VD9', 'MOK', '', '2024-07-22 11:10:30');

-- --------------------------------------------------------

--
-- Struktur dari tabel `t_barang_inventaris`
--

CREATE TABLE `t_barang_inventaris` (
  `tbi_id` int(11) NOT NULL,
  `tbi_tb_id` int(11) DEFAULT NULL,
  `tbi_tbm_id` int(11) DEFAULT NULL,
  `tbi_tbk_id` int(11) DEFAULT NULL,
  `tbi_user_at` int(11) DEFAULT NULL,
  `tbi_noinv` varchar(50) NOT NULL DEFAULT '-',
  `tbi_namainv` varchar(50) NOT NULL,
  `tbi_kondisi` varchar(50) NOT NULL,
  `tbi_noseri` varchar(50) DEFAULT '-',
  `tbi_nomor` varchar(50) NOT NULL,
  `tbi_progress` int(11) NOT NULL DEFAULT 0,
  `tbi_active` int(11) NOT NULL DEFAULT 0,
  `tbi_status` varchar(50) NOT NULL,
  `tbi_created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `t_barang_keluar`
--

CREATE TABLE `t_barang_keluar` (
  `tbk_id` int(11) NOT NULL,
  `tb_id` int(11) NOT NULL,
  `tbi_id` varchar(50) DEFAULT NULL,
  `tbk_date` date NOT NULL,
  `tbk_selesai` date DEFAULT NULL,
  `tbk_jumlahkeluar` int(11) NOT NULL,
  `tbk_keperluan` text NOT NULL DEFAULT '-',
  `tbk_progress` int(11) NOT NULL DEFAULT 0,
  `tbk_status` varchar(50) NOT NULL,
  `tbk_user` varchar(50) DEFAULT NULL,
  `tbk_useride` int(11) NOT NULL,
  `tbk_userupde` int(11) DEFAULT NULL,
  `tbk_created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `tbk_updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `t_barang_masuk`
--

CREATE TABLE `t_barang_masuk` (
  `tbm_id` int(11) NOT NULL,
  `tb_id` int(11) NOT NULL,
  `tbm_merek` varchar(50) DEFAULT NULL,
  `tbm_kantor` varchar(50) DEFAULT NULL,
  `tbm_noorder` varchar(50) DEFAULT NULL,
  `tbm_vendor` varchar(50) DEFAULT NULL,
  `tbm_date` date NOT NULL,
  `tbm_satuan` int(11) NOT NULL,
  `tbm_jumlahharga` int(11) NOT NULL,
  `tbm_jumlahmasuk` int(11) NOT NULL,
  `tbm_keterangan` text NOT NULL DEFAULT '-',
  `tbm_progress` int(11) NOT NULL DEFAULT 0,
  `tbm_status` varchar(50) NOT NULL,
  `tbm_useride` int(11) NOT NULL,
  `tbm_userupde` int(11) DEFAULT NULL,
  `tbm_created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `tbm_updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `t_log_barang`
--

CREATE TABLE `t_log_barang` (
  `tlb_id` int(11) NOT NULL,
  `tb_id` int(11) NOT NULL,
  `tlb_username` varchar(50) NOT NULL,
  `tlb_keterangan` text NOT NULL,
  `tlb_status` varchar(50) NOT NULL,
  `tlb_created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `t_log_barang_keluar`
--

CREATE TABLE `t_log_barang_keluar` (
  `tlbk_id` int(11) NOT NULL,
  `tbk_id` int(11) NOT NULL,
  `tlbk_username` varchar(50) NOT NULL,
  `tlbk_keterangan` text NOT NULL,
  `tlbk_status` varchar(50) NOT NULL,
  `tlbk_created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `t_log_barang_masuk`
--

CREATE TABLE `t_log_barang_masuk` (
  `tlbm_id` int(11) NOT NULL,
  `tbm_id` int(11) NOT NULL,
  `tlbm_username` varchar(50) NOT NULL,
  `tlbm_keterangan` text NOT NULL,
  `tlbm_created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `t_log_peminjam_barang`
--

CREATE TABLE `t_log_peminjam_barang` (
  `tlpb_id` int(11) NOT NULL,
  `tpb_id` int(11) NOT NULL,
  `tlpb_username` varchar(50) NOT NULL,
  `tlpb_keterangan` text NOT NULL,
  `tlpb_created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `t_peminjam_barang`
--

CREATE TABLE `t_peminjam_barang` (
  `tpb_id` int(11) NOT NULL,
  `tb_id` int(11) NOT NULL,
  `tbi_id` varchar(50) DEFAULT NULL,
  `tpb_nama` varchar(50) NOT NULL,
  `tpb_nip` varchar(50) DEFAULT NULL,
  `tpb_divisi` varchar(30) NOT NULL,
  `tpb_jumlah` int(11) NOT NULL,
  `tpb_keperluan` text NOT NULL,
  `tpb_start_date` date NOT NULL,
  `tpb_end_date` date DEFAULT NULL,
  `tpb_progress` int(1) NOT NULL,
  `tpb_active` int(1) NOT NULL,
  `tpb_status` varchar(25) NOT NULL,
  `tpb_useride` int(11) NOT NULL,
  `tpb_userupde` int(11) DEFAULT NULL,
  `tpb_created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `tpb_updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `t_permission`
--

CREATE TABLE `t_permission` (
  `tp_id` int(11) NOT NULL,
  `tp_mdl_id` int(11) DEFAULT NULL,
  `tp_menu_id` int(11) DEFAULT NULL,
  `tp_submenu_id` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `t_permission`
--

INSERT INTO `t_permission` (`tp_id`, `tp_mdl_id`, `tp_menu_id`, `tp_submenu_id`, `created_at`, `updated_at`) VALUES
(1, 29, 2, 3, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(2, 29, 3, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(3, 29, 4, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(4, 29, 5, 4, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(5, 29, 5, 5, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(6, 29, 5, 6, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(7, 29, 6, 7, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(8, 29, 6, 8, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(9, 29, 7, 9, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(10, 29, 7, 10, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(11, 59, 2, 3, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(12, 59, 3, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(13, 59, 4, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(14, 59, 5, 4, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(15, 59, 6, 7, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(16, 59, 7, 9, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(17, 59, 7, 10, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(18, 59, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(19, 41, 4, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(20, 41, 7, 9, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(21, 41, 7, 10, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(22, 41, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(23, 31, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(24, 31, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(25, 31, 2, 2, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(26, 31, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(27, 31, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(28, 31, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(29, 32, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(30, 32, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(31, 32, 2, 2, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(32, 32, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(33, 32, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(34, 32, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(35, 33, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(36, 33, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(37, 33, 2, 2, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(38, 33, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(39, 33, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(40, 33, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(41, 34, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(42, 34, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(43, 34, 2, 2, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(44, 34, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(45, 34, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(46, 34, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(47, 35, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(48, 35, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(49, 35, 2, 2, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(50, 35, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(51, 35, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(52, 35, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(53, 36, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(54, 36, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(55, 36, 2, 2, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(56, 36, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(57, 36, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(58, 36, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(59, 37, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(60, 37, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(61, 37, 2, 2, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(62, 37, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(63, 37, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(64, 37, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(65, 38, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(66, 38, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(67, 38, 2, 2, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(68, 38, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(69, 38, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(70, 38, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(71, 39, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(72, 39, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(73, 39, 2, 2, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(74, 39, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(75, 39, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(76, 39, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(77, 40, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(78, 40, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(79, 40, 2, 2, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(80, 40, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(81, 40, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(82, 40, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(83, 41, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(84, 41, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(85, 41, 2, 2, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(86, 41, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(87, 41, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(88, 41, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(89, 42, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(90, 42, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(91, 42, 2, 2, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(92, 42, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(93, 42, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(94, 42, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(95, 43, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(96, 43, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(97, 43, 2, 2, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(98, 43, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(99, 43, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(100, 43, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(101, 44, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(102, 44, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(103, 44, 2, 2, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(104, 44, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(105, 44, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(106, 44, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(107, 45, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(108, 45, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(109, 45, 2, 2, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(110, 45, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(111, 45, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(112, 45, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(113, 46, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(114, 46, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(115, 46, 2, 2, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(116, 46, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(117, 46, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(118, 46, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(119, 47, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(120, 47, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(121, 47, 2, 2, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(122, 47, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(123, 47, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(124, 47, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(125, 48, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(126, 48, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(127, 48, 2, 2, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(128, 48, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(129, 48, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(130, 48, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(131, 49, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(132, 49, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(133, 49, 2, 2, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(134, 49, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(135, 49, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(136, 49, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(137, 50, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(138, 50, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(139, 50, 2, 2, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(140, 50, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(141, 50, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(142, 50, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(143, 51, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(144, 51, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(145, 51, 2, 2, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(146, 51, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(147, 51, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(148, 51, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(149, 52, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(150, 52, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(151, 52, 2, 2, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(152, 52, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(153, 52, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(154, 52, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(155, 53, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(156, 53, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(157, 53, 2, 2, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(158, 53, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(159, 53, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(160, 53, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(161, 54, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(162, 54, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(163, 54, 2, 2, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(164, 54, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(165, 54, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(166, 54, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(167, 55, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(168, 55, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(169, 55, 2, 2, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(170, 55, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(171, 55, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(172, 55, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(173, 56, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(174, 56, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(175, 56, 2, 2, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(176, 56, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(177, 56, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(178, 56, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(179, 57, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(180, 57, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(181, 57, 2, 2, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(182, 57, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(183, 57, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(184, 57, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(185, 58, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(186, 58, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(187, 58, 2, 2, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(188, 58, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(189, 58, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(190, 58, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(191, 59, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(192, 59, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(193, 59, 2, 2, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(194, 59, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(195, 59, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(196, 59, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(197, 60, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(198, 60, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(199, 60, 2, 2, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(200, 60, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(201, 60, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(202, 60, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(203, 1, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(204, 1, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(205, 1, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(206, 1, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(207, 1, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(208, 2, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(209, 2, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(210, 2, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(211, 2, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(212, 2, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(213, 3, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(214, 3, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(215, 3, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(216, 3, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(217, 3, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(218, 4, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(219, 4, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(220, 4, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(221, 4, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(222, 4, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(223, 5, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(224, 5, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(225, 5, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(226, 5, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(227, 5, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(228, 6, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(229, 6, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(230, 6, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(231, 6, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(232, 6, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(233, 7, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(234, 7, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(235, 7, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(236, 7, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(237, 7, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(238, 8, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(239, 8, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(240, 8, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(241, 8, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(242, 8, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(243, 9, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(244, 9, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(245, 9, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(246, 9, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(247, 9, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(248, 10, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(249, 10, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(250, 10, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(251, 10, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(252, 10, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(253, 11, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(254, 11, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(255, 11, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(256, 11, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(257, 11, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(258, 12, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(259, 12, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(260, 12, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(261, 12, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(262, 12, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(263, 13, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(264, 13, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(265, 13, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(266, 13, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(267, 13, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(268, 14, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(269, 14, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(270, 14, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(271, 14, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(272, 14, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(273, 15, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(274, 15, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(275, 15, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(276, 15, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(277, 15, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(278, 16, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(279, 16, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(280, 16, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(281, 16, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(282, 16, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(283, 17, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(284, 17, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(285, 17, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(286, 17, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(287, 17, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(288, 18, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(289, 18, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(290, 18, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(291, 18, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(292, 18, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(293, 19, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(294, 19, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(295, 19, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(296, 19, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(297, 19, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(298, 20, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(299, 20, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(300, 20, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(301, 20, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(302, 20, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(303, 21, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(304, 21, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(305, 21, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(306, 21, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(307, 21, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(308, 22, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(309, 22, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(310, 22, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(311, 22, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(312, 22, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(313, 23, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(314, 23, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(315, 23, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(316, 23, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(317, 23, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(318, 24, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(319, 24, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(320, 24, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(321, 24, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(322, 24, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(323, 25, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(324, 25, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(325, 25, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(326, 25, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(327, 25, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(328, 26, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(329, 26, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(330, 26, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(331, 26, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(332, 26, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(333, 27, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(334, 27, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(335, 27, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(336, 27, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(337, 27, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(338, 28, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(339, 28, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(340, 28, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(341, 28, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(342, 28, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(343, 29, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(344, 29, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(345, 29, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(346, 29, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(347, 29, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(348, 30, 1, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(349, 30, 2, 1, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(350, 30, 7, 11, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(351, 30, 11, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41'),
(352, 30, 12, NULL, '2024-07-30 12:01:41', '2024-07-30 12:01:41');

-- --------------------------------------------------------

--
-- Struktur dari tabel `t_users`
--

CREATE TABLE `t_users` (
  `tu_id` bigint(20) UNSIGNED NOT NULL,
  `tu_password` varchar(255) NOT NULL,
  `tu_nama` varchar(50) NOT NULL,
  `tu_employee_id` varchar(30) NOT NULL,
  `tu_email` varchar(50) NOT NULL,
  `tu_department_id` varchar(5) DEFAULT NULL,
  `tu_kode_cabang` varchar(5) DEFAULT NULL,
  `tu_level` varchar(11) NOT NULL,
  `tu_status` int(1) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `tu_last_login` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data untuk tabel `t_users`
--

INSERT INTO `t_users` (`tu_id`, `tu_password`, `tu_nama`, `tu_employee_id`, `tu_email`, `tu_department_id`, `tu_kode_cabang`, `tu_level`, `tu_status`, `created_at`, `updated_at`, `tu_last_login`) VALUES
(1, '$2y$10$YpVCjOMQNJriib5ahKJYDej2Y.zvw/l5Ndg.gKf3rqnGIFg7qaVAC', 'Admin', '0000', 'superadmin', '0000', '001', '0', 0, '2024-02-15 16:53:56', '2024-07-30 09:15:28', '2024-07-30 09:15:28'),
(5, '$2y$10$ePP8.C4sZXZR3ww8ujEMHOjVRaSZTCIMj3k1tC4iKg2uYrxPP1CZ6', 'lukas', '10102', 'LUKAS', '0009', '001', 'L10', 0, '2024-03-26 09:19:56', '2024-07-19 08:42:06', '2024-07-19 08:42:06'),
(8, '$2y$10$7C58/m63m23N1.q2nDvwveaD63Vjk4.IBRaiLZIjJUID50OxT8GNq', 'fares', '001123', 'FARES', '0029', '001', 'L10', 0, '2024-06-24 08:24:23', '2024-07-10 13:06:52', '2024-07-10 13:06:52'),
(11, '$2y$10$EBlON54kZg.rVqoCIArb4OjAGxLvI/seMPZb.Kvez0pYLIsd9ODCm', 'Tarisya', 'tarisya', 'TARISYA', '0009', '001', 'L03', 0, '2024-07-10 22:26:43', '2024-07-11 11:42:36', '2024-07-11 11:42:36'),
(12, '$2y$10$FvSHCPpUEq1fzSkR66NV5.mEWwy27NCgHN5/CaMEbP7mgF5un/uoq', 'Will', 'will', 'WILL', '0009', '001', 'L10', 0, '2024-07-10 22:42:43', '2024-07-10 22:56:47', '2024-07-10 22:56:47');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `h_inventaris`
--
ALTER TABLE `h_inventaris`
  ADD PRIMARY KEY (`hi_id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `m_barang`
--
ALTER TABLE `m_barang`
  ADD PRIMARY KEY (`tb_id`);

--
-- Indeks untuk tabel `m_depart_level`
--
ALTER TABLE `m_depart_level`
  ADD PRIMARY KEY (`mdl_id`);

--
-- Indeks untuk tabel `m_menu`
--
ALTER TABLE `m_menu`
  ADD PRIMARY KEY (`m_id`);

--
-- Indeks untuk tabel `m_sub_menu`
--
ALTER TABLE `m_sub_menu`
  ADD PRIMARY KEY (`ms_id`);

--
-- Indeks untuk tabel `p_branch`
--
ALTER TABLE `p_branch`
  ADD PRIMARY KEY (`pb_brncd`);

--
-- Indeks untuk tabel `p_common`
--
ALTER TABLE `p_common`
  ADD PRIMARY KEY (`pc_fieldcd`);

--
-- Indeks untuk tabel `t_barang_inventaris`
--
ALTER TABLE `t_barang_inventaris`
  ADD PRIMARY KEY (`tbi_id`);

--
-- Indeks untuk tabel `t_barang_keluar`
--
ALTER TABLE `t_barang_keluar`
  ADD PRIMARY KEY (`tbk_id`);

--
-- Indeks untuk tabel `t_barang_masuk`
--
ALTER TABLE `t_barang_masuk`
  ADD PRIMARY KEY (`tbm_id`);

--
-- Indeks untuk tabel `t_log_barang`
--
ALTER TABLE `t_log_barang`
  ADD PRIMARY KEY (`tlb_id`);

--
-- Indeks untuk tabel `t_log_barang_keluar`
--
ALTER TABLE `t_log_barang_keluar`
  ADD PRIMARY KEY (`tlbk_id`);

--
-- Indeks untuk tabel `t_log_barang_masuk`
--
ALTER TABLE `t_log_barang_masuk`
  ADD PRIMARY KEY (`tlbm_id`);

--
-- Indeks untuk tabel `t_log_peminjam_barang`
--
ALTER TABLE `t_log_peminjam_barang`
  ADD PRIMARY KEY (`tlpb_id`);

--
-- Indeks untuk tabel `t_peminjam_barang`
--
ALTER TABLE `t_peminjam_barang`
  ADD PRIMARY KEY (`tpb_id`);

--
-- Indeks untuk tabel `t_permission`
--
ALTER TABLE `t_permission`
  ADD PRIMARY KEY (`tp_id`);

--
-- Indeks untuk tabel `t_users`
--
ALTER TABLE `t_users`
  ADD PRIMARY KEY (`tu_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `h_inventaris`
--
ALTER TABLE `h_inventaris`
  MODIFY `hi_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=104;

--
-- AUTO_INCREMENT untuk tabel `m_barang`
--
ALTER TABLE `m_barang`
  MODIFY `tb_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `m_depart_level`
--
ALTER TABLE `m_depart_level`
  MODIFY `mdl_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT untuk tabel `m_menu`
--
ALTER TABLE `m_menu`
  MODIFY `m_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `m_sub_menu`
--
ALTER TABLE `m_sub_menu`
  MODIFY `ms_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `t_barang_inventaris`
--
ALTER TABLE `t_barang_inventaris`
  MODIFY `tbi_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `t_barang_keluar`
--
ALTER TABLE `t_barang_keluar`
  MODIFY `tbk_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `t_barang_masuk`
--
ALTER TABLE `t_barang_masuk`
  MODIFY `tbm_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `t_log_barang`
--
ALTER TABLE `t_log_barang`
  MODIFY `tlb_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `t_log_barang_keluar`
--
ALTER TABLE `t_log_barang_keluar`
  MODIFY `tlbk_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `t_log_barang_masuk`
--
ALTER TABLE `t_log_barang_masuk`
  MODIFY `tlbm_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `t_log_peminjam_barang`
--
ALTER TABLE `t_log_peminjam_barang`
  MODIFY `tlpb_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `t_peminjam_barang`
--
ALTER TABLE `t_peminjam_barang`
  MODIFY `tpb_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `t_permission`
--
ALTER TABLE `t_permission`
  MODIFY `tp_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=353;

--
-- AUTO_INCREMENT untuk tabel `t_users`
--
ALTER TABLE `t_users`
  MODIFY `tu_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

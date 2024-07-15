-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 15 Jul 2024 pada 11.18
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
-- Struktur dari tabel `h_log_inventaris`
--

CREATE TABLE `h_log_inventaris` (
  `hli_id` int(11) NOT NULL,
  `tbi_id` int(11) NOT NULL,
  `hli_keterangan` varchar(255) NOT NULL,
  `hli_username` varchar(255) NOT NULL,
  `hli_created_at` datetime NOT NULL DEFAULT current_timestamp()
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
(86, '2024-05-30-062438', 'App\\Database\\Migrations\\TBarangMasuk', 'default', 'App', 1720591499, 10),
(87, '2024-05-30-062443', 'App\\Database\\Migrations\\TBarangKeluar', 'default', 'App', 1720591499, 10),
(88, '2024-05-30-062519', 'App\\Database\\Migrations\\TPeminjamBarang', 'default', 'App', 1720591499, 10),
(89, '2024-05-30-064016', 'App\\Database\\Migrations\\TLogBarang', 'default', 'App', 1720591499, 10),
(90, '2024-05-30-064113', 'App\\Database\\Migrations\\TLogBarangMasuk', 'default', 'App', 1720591499, 10),
(91, '2024-05-30-064132', 'App\\Database\\Migrations\\TLogBarangKeluar', 'default', 'App', 1720591499, 10),
(92, '2024-05-30-064344', 'App\\Database\\Migrations\\TLogPeminjamBarang', 'default', 'App', 1720591499, 10),
(93, '2024-06-04-032337', 'App\\Database\\Migrations\\TBarangInventaris', 'default', 'App', 1720591499, 10),
(94, '2024-07-12-034243', 'App\\Database\\Migrations\\TLogInventaris', 'default', 'App', 1720766423, 11);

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
(1, '0001', 'L10', '2024-05-31 10:25:26'),
(2, '0002', 'L10', '2024-05-31 10:25:26'),
(3, '0003', 'L10', '2024-05-31 10:25:26'),
(4, '0004', 'L10', '2024-05-31 10:25:26'),
(5, '0005', 'L10', '2024-05-31 10:25:26'),
(6, '0006', 'L10', '2024-05-31 10:25:26'),
(7, '0007', 'L10', '2024-05-31 10:25:26'),
(8, '0008', 'L10', '2024-05-31 10:25:26'),
(9, '0009', 'L10', '2024-05-31 10:25:26'),
(10, '0010', 'L10', '2024-05-31 10:25:26'),
(11, '0011', 'L10', '2024-05-31 10:25:26'),
(12, '0012', 'L10', '2024-05-31 10:25:26'),
(13, '0013', 'L10', '2024-05-31 10:25:26'),
(14, '0014', 'L10', '2024-05-31 10:25:26'),
(15, '0015', 'L10', '2024-05-31 10:25:26'),
(16, '0016', 'L10', '2024-05-31 10:25:26'),
(17, '0017', 'L10', '2024-05-31 10:25:26'),
(18, '0018', 'L10', '2024-05-31 10:25:26'),
(19, '0019', 'L10', '2024-05-31 10:25:26'),
(20, '0020', 'L10', '2024-05-31 10:25:26'),
(21, '0021', 'L10', '2024-05-31 10:25:26'),
(22, '0022', 'L10', '2024-05-31 10:25:26'),
(23, '0023', 'L10', '2024-05-31 10:25:26'),
(24, '0024', 'L10', '2024-05-31 10:25:26'),
(25, '0025', 'L10', '2024-05-31 10:25:26'),
(26, '0026', 'L10', '2024-05-31 10:25:26'),
(27, '0027', 'L10', '2024-05-31 10:25:26'),
(28, '0028', 'L10', '2024-05-31 10:25:26'),
(29, '0029', 'L10', '2024-05-31 10:25:26'),
(30, '0030', 'L10', '2024-05-31 10:25:26'),
(31, '0009', 'L01', '2024-06-23 16:29:05'),
(32, '0009', 'L03', '2024-07-10 22:44:44');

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
(2, 'Permintaan Barang', 'minta', 'ti ti-truck', 'MD3', '2024-02-29 22:41:55', '2024-02-29 22:41:55'),
(3, 'Peminjaman Barang', 'pinjam', 'ti ti-package', 'MD4', '2024-02-29 22:41:55', '2024-02-29 22:41:55'),
(4, 'Mutasi Barang', 'mutasi', 'ti ti-package', 'MD4', '2024-02-29 22:41:55', '2024-02-29 22:41:55'),
(5, 'Pemusnahan Barang', 'musnah', 'ti ti-package', 'MD4', '2024-02-29 22:41:55', '2024-02-29 22:41:55'),
(6, 'Kehilangan Barang', 'hilang', 'ti ti-package', 'MD5', '2024-02-29 22:41:55', '2024-02-29 22:41:55'),
(7, 'Managemen Barang', 'barang', 'ti ti-package', 'MD2', '2024-02-29 22:41:55', '2024-02-29 22:41:55'),
(8, 'Barang Masuk', 'barangmasuk', 'ti ti-package', 'MD2', '2024-02-29 22:41:55', '2024-02-29 22:41:55'),
(9, 'Barang Keluar', 'barangkeluar', 'ti ti-package', 'MD2', '2024-02-29 22:41:55', '2024-02-29 22:41:55'),
(10, 'Menu', 'menu', 'ti ti-adjustments-horizontal', 'MD2', '2024-02-29 22:41:55', '2024-02-29 22:41:55'),
(11, 'Akses', 'user/permission', 'ti ti-license', 'MD2', '2024-02-29 22:41:55', '2024-02-29 22:41:55'),
(12, 'User', 'user', 'ti ti-scale', 'MD2', '2024-02-29 22:41:55', '2024-02-29 22:41:55'),
(13, 'Ubah Password', '\'user/edit/\' . session()->get(\'user_id\')', 'ti ti-lock-access', 'MD2', '2024-02-29 22:41:55', '2024-02-29 22:41:55'),
(14, 'Logout', 'logout', 'ti ti-logout', 'MD2', '2024-02-29 22:41:55', '2024-02-29 22:41:55');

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
(1, 'List Barang', 'pinjam/listBarang', 3, 1, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(2, 'List Request Peminjaman', 'pinjam/list', 3, 2, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(3, 'Persetujuan Kadiv', 'pinjam/setuju', 3, 3, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(4, 'Persetujuan GA', 'pinjam/setuju/ga', 3, 4, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(5, 'Laporan Peminjaman Barang', 'pinjam/laporan', 3, 5, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(7, 'Request Mutasi Barang', 'mutasi/form', 4, 1, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(8, 'List Request Mutasi', 'mutasi/list', 4, 2, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(9, 'Persetujuan Kadiv', 'mutasi/setuju', 4, 3, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(10, 'Persetujuan Ketua Operasional', 'mutasi/setuju-cabang', 4, 4, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(11, 'List Mutasi Barang', 'mutasi/list-mutasi', 4, 5, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(12, 'Laporan Peminjaman Barang', 'mutasi/laporan', 4, 6, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(13, 'Request Pemusnahan Barang', 'musnah/form', 5, 1, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(14, 'List Request Pemusnahan', 'musnah/list', 5, 2, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(15, 'List Barang Musnah', 'musnah/list-musnah', 5, 3, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(16, 'Persetujuan Direksi', 'musnah/setuju', 5, 4, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(17, 'Laporan Pemusnahan Barang', 'musnah/laporan', 5, 5, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(18, 'Request Kehilangan Barang', 'hilang/form', 6, 1, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(19, 'List Request Kehilangan', 'hilang/list', 6, 2, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(20, 'Memo Barang Hilang', 'hilang/memo', 6, 3, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(21, 'Persetujuan Direksi', 'hilang/setuju', 6, 4, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(22, 'Nilai Inventaris Barang', 'hilang/nilai-inventaris', 6, 5, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(23, 'Laporan Kehilangan Barang', 'hilang/laporan', 6, 6, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(24, 'List Barang', 'barang', 7, 1, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(25, 'Inventaris Barang', 'barang/inventaris', 7, 2, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(26, 'Laporan Barang', 'barang/laporan', 7, 3, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(27, 'List Barang Masuk', 'barang/masuk', 8, 1, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(28, 'Persetujuan Barang Masuk', 'barang/masuk/setuju', 8, 2, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(29, 'Pengembalian Barang', 'barang/masuk/pengembalian', 8, 3, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(30, 'Laporan Barang Masuk', 'barang/masuk/laporan', 8, 4, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(31, 'List Barang Keluar', 'barang/keluar', 9, 1, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(32, 'Persetujuan Barang Keluar', 'barang/keluar/setuju', 9, 2, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(33, 'Laporan Barang Keluar', 'barang/keluar/laporan', 9, 3, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(34, 'List User', 'user', 12, 1, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(35, 'Register User', 'user/register', 12, 2, '2024-02-29 22:41:56', '2024-02-29 22:41:56');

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
('MODULE', 'MD1', 'Main', 'SYSTEM', '2024-03-03 17:25:16'),
('MODULE', 'MD2', 'Master', 'SYSTEM', '2024-03-03 17:27:44'),
('MODULE', 'MD3', 'Credit Scoring', 'SYSTEM', '2024-03-03 17:26:12'),
('MODULE', 'MD4', 'Laporan', 'SYSTEM', '2024-03-03 17:26:50'),
('MEREK', 'MR1', 'TCL', 'SYSTEM', '2024-07-04 08:42:22'),
('MEREK', 'MR2', 'Lenovo', 'SYSTEM', '2024-07-04 08:42:46'),
('MEREK', 'MR3', 'Infinix', 'SYSTEM', '2024-07-04 08:43:11'),
('MEREK', 'MR4', 'Paper One', 'SYSTEM', '2024-07-04 08:44:45'),
('MEREK', 'MR5', 'Atlas', 'SYSTEM', '2024-07-04 08:45:00'),
('KODEINV', 'PK', 'Peralatan Kantor', 'SYSTEM', '2024-06-13 15:36:47'),
('KODEINV', 'SW', 'Software', 'SYSTEM', '2024-06-13 15:36:47');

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
  `tbi_noseri` varchar(50) NOT NULL,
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
  `tb_id` varchar(50) DEFAULT NULL,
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
(38, 6, 1, NULL, '2024-06-24 08:25:15', '2024-06-24 08:25:15'),
(39, 6, 3, 1, '2024-06-24 08:25:15', '2024-06-24 08:25:15'),
(40, 6, 3, 2, '2024-06-24 08:25:15', '2024-06-24 08:25:15'),
(41, 6, 3, 5, '2024-06-24 08:25:15', '2024-06-24 08:25:15'),
(42, 6, 3, 6, '2024-06-24 08:25:15', '2024-06-24 08:25:15'),
(43, 6, 13, NULL, '2024-06-24 08:25:15', '2024-06-24 08:25:15'),
(44, 6, 14, NULL, '2024-06-24 08:25:15', '2024-06-24 08:25:15'),
(45, 29, 1, NULL, '2024-07-01 08:23:09', '2024-07-01 08:23:09'),
(46, 29, 3, 1, '2024-07-01 08:23:09', '2024-07-01 08:23:09'),
(47, 29, 3, 2, '2024-07-01 08:23:09', '2024-07-01 08:23:09'),
(48, 29, 3, 3, '2024-07-01 08:23:09', '2024-07-01 08:23:09'),
(49, 29, 3, 4, '2024-07-01 08:23:09', '2024-07-01 08:23:09'),
(50, 29, 3, 5, '2024-07-01 08:23:09', '2024-07-01 08:23:09'),
(51, 29, 3, 6, '2024-07-01 08:23:09', '2024-07-01 08:23:09'),
(52, 29, 7, 24, '2024-07-01 08:23:09', '2024-07-01 08:23:09'),
(53, 29, 7, 25, '2024-07-01 08:23:09', '2024-07-01 08:23:09'),
(54, 29, 7, 26, '2024-07-01 08:23:09', '2024-07-01 08:23:09'),
(55, 29, 8, 27, '2024-07-01 08:23:09', '2024-07-01 08:23:09'),
(56, 29, 8, 28, '2024-07-01 08:23:09', '2024-07-01 08:23:09'),
(57, 29, 8, 29, '2024-07-01 08:23:09', '2024-07-01 08:23:09'),
(58, 29, 8, 30, '2024-07-01 08:23:09', '2024-07-01 08:23:09'),
(59, 29, 9, 31, '2024-07-01 08:23:09', '2024-07-01 08:23:09'),
(60, 29, 9, 32, '2024-07-01 08:23:09', '2024-07-01 08:23:09'),
(61, 29, 9, 33, '2024-07-01 08:23:09', '2024-07-01 08:23:09'),
(62, 29, 13, NULL, '2024-07-01 08:23:09', '2024-07-01 08:23:09'),
(63, 29, 14, NULL, '2024-07-01 08:23:09', '2024-07-01 08:23:09'),
(64, 9, 1, NULL, '2024-07-10 11:25:35', '2024-07-10 11:25:35'),
(65, 9, 3, 1, '2024-07-10 11:25:35', '2024-07-10 11:25:35'),
(66, 9, 3, 2, '2024-07-10 11:25:35', '2024-07-10 11:25:35'),
(67, 9, 3, 5, '2024-07-10 11:25:35', '2024-07-10 11:25:35'),
(68, 9, 13, NULL, '2024-07-10 11:25:35', '2024-07-10 11:25:35'),
(69, 9, 14, NULL, '2024-07-10 11:25:35', '2024-07-10 11:25:35'),
(70, 32, 1, NULL, '2024-07-10 22:44:44', '2024-07-10 22:44:44'),
(71, 32, 3, 1, '2024-07-10 22:44:44', '2024-07-10 22:44:44'),
(72, 32, 3, 2, '2024-07-10 22:44:44', '2024-07-10 22:44:44'),
(73, 32, 3, 3, '2024-07-10 22:44:44', '2024-07-10 22:44:44'),
(74, 32, 3, 5, '2024-07-10 22:44:44', '2024-07-10 22:44:44'),
(75, 32, 13, NULL, '2024-07-10 22:44:44', '2024-07-10 22:44:44'),
(76, 32, 14, NULL, '2024-07-10 22:44:44', '2024-07-10 22:44:44');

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
(1, '$2y$10$YpVCjOMQNJriib5ahKJYDej2Y.zvw/l5Ndg.gKf3rqnGIFg7qaVAC', 'Admin', '0000', 'superadmin', '0000', '001', '0', 0, '2024-02-15 16:53:56', '2024-07-15 15:54:15', '2024-07-15 15:54:15'),
(5, '$2y$10$ePP8.C4sZXZR3ww8ujEMHOjVRaSZTCIMj3k1tC4iKg2uYrxPP1CZ6', 'lukas', '10102', 'LUKAS', '0009', '001', 'L10', 0, '2024-03-26 09:19:56', '2024-07-11 11:42:07', '2024-07-11 11:42:07'),
(8, '$2y$10$7C58/m63m23N1.q2nDvwveaD63Vjk4.IBRaiLZIjJUID50OxT8GNq', 'fares', '001123', 'FARES', '0029', '001', 'L10', 0, '2024-06-24 08:24:23', '2024-07-10 13:06:52', '2024-07-10 13:06:52'),
(11, '$2y$10$EBlON54kZg.rVqoCIArb4OjAGxLvI/seMPZb.Kvez0pYLIsd9ODCm', 'Tarisya', 'tarisya', 'TARISYA', '0009', '001', 'L03', 0, '2024-07-10 22:26:43', '2024-07-11 11:42:36', '2024-07-11 11:42:36'),
(12, '$2y$10$FvSHCPpUEq1fzSkR66NV5.mEWwy27NCgHN5/CaMEbP7mgF5un/uoq', 'Will', 'will', 'WILL', '0009', '001', 'L10', 0, '2024-07-10 22:42:43', '2024-07-10 22:56:47', '2024-07-10 22:56:47');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `h_log_inventaris`
--
ALTER TABLE `h_log_inventaris`
  ADD PRIMARY KEY (`hli_id`);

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
-- AUTO_INCREMENT untuk tabel `h_log_inventaris`
--
ALTER TABLE `h_log_inventaris`
  MODIFY `hli_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=95;

--
-- AUTO_INCREMENT untuk tabel `m_barang`
--
ALTER TABLE `m_barang`
  MODIFY `tb_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `m_depart_level`
--
ALTER TABLE `m_depart_level`
  MODIFY `mdl_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT untuk tabel `m_menu`
--
ALTER TABLE `m_menu`
  MODIFY `m_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `m_sub_menu`
--
ALTER TABLE `m_sub_menu`
  MODIFY `ms_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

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
  MODIFY `tp_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- AUTO_INCREMENT untuk tabel `t_users`
--
ALTER TABLE `t_users`
  MODIFY `tu_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

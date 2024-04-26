-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 26, 2024 at 11:29 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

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
-- Table structure for table `h_t_transaction`
--

CREATE TABLE `h_t_transaction` (
  `htr_id` bigint(20) NOT NULL,
  `htr_no_rekening` varchar(30) NOT NULL,
  `htr_user_id` varchar(30) NOT NULL,
  `htr_tujuan` varchar(30) NOT NULL,
  `htr_nama_pelanggan` varchar(30) NOT NULL,
  `htr_harga_pokok` bigint(20) NOT NULL,
  `htr_biaya_admin` bigint(20) NOT NULL,
  `htr_jumlah` bigint(20) NOT NULL,
  `htr_no_reff` varchar(30) NOT NULL,
  `htr_tgl_eksekusi` datetime NOT NULL,
  `htr_status` varchar(20) NOT NULL,
  `htr_tgl_transaksi` date DEFAULT NULL,
  `ttr_useride` varchar(15) NOT NULL,
  `ttr_update_dte` datetime NOT NULL,
  `htr_update_dte` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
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
-- Dumping data for table `migrations`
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
(51, '2024-02-02-153005', 'App\\Database\\Migrations\\TLogSuratEksternal', 'default', 'App', 1707990827, 1),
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
(62, '2024-02-12-014901', 'App\\Database\\Migrations\\TAkses', 'default', 'App', 1707990827, 1);

-- --------------------------------------------------------

--
-- Table structure for table `m_menu`
--

CREATE TABLE `m_menu` (
  `m_id` int(11) NOT NULL,
  `m_module_id` varchar(10) NOT NULL,
  `m_name` varchar(255) NOT NULL,
  `m_url` varchar(255) DEFAULT NULL,
  `m_icon` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT '2024-02-29 19:43:50',
  `updated_at` datetime NOT NULL DEFAULT '2024-02-29 19:43:50'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `m_menu`
--

INSERT INTO `m_menu` (`m_id`, `m_module_id`, `m_name`, `m_url`, `m_icon`, `created_at`, `updated_at`) VALUES
(1, 'MD1', 'Dashboard', 'dashboard', 'ti ti-device-desktop-analytics', '2024-02-29 22:41:55', '2024-02-29 22:41:55'),
(2, 'MD1', 'Rekonsiliasi', 'rekonsiliasi', 'ti ti-scale', '2024-02-29 22:41:55', '2024-02-29 22:41:55'),
(3, 'MD1', 'FDS', 'fds', 'ti ti-shield-check', '2024-02-29 22:41:55', '2024-02-29 22:41:55'),
(4, 'MD3', 'Mobil', 'mobil', 'ti ti-calendar-time', '2024-02-29 22:41:55', '2024-02-29 22:41:55'),
(5, 'MD3', 'Ruangan Meeting', 'ruanganmeeting', 'ti ti-calendar-time', '2024-02-29 22:41:55', '2024-02-29 22:41:55'),
(6, 'MD4', 'Penomoran Surat', 'surat', 'ti ti-clipboard-list', '2024-02-29 22:41:55', '2024-02-29 22:41:55'),
(7, 'MD2', 'Menu', 'menu', 'ti ti-adjustments-horizontal', '2024-02-29 22:41:55', '2024-02-29 22:41:55'),
(8, 'MD2', 'Permission', 'user/permission', 'ti ti-license', '2024-02-29 22:41:55', '2024-02-29 22:41:55'),
(9, 'MD2', 'User', 'user', 'ti ti-scale', '2024-02-29 22:41:55', '2024-02-29 22:41:55'),
(10, 'MD2', 'Mobil', 'mobil', 'ti ti-car', '2024-02-29 22:41:55', '2024-02-29 22:41:55'),
(11, 'MD2', 'Ruangan Meeting', 'room', 'ti ti-home', '2024-02-29 22:41:55', '2024-02-29 22:41:55'),
(12, 'MD2', 'Ubah Password', '\'user/edit/\' . session()->get(\'user_id\')', 'ti ti-lock-access', '2024-02-29 22:41:55', '2024-02-29 22:41:55'),
(13, 'MD2', 'Logout', 'logout', 'ti ti-logout', '2024-02-29 22:41:55', '2024-02-29 22:41:55');

-- --------------------------------------------------------

--
-- Table structure for table `m_sub_menu`
--

CREATE TABLE `m_sub_menu` (
  `ms_id` int(11) NOT NULL,
  `ms_name` varchar(255) NOT NULL,
  `ms_url` varchar(255) NOT NULL,
  `ms_menu_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT '2024-02-29 19:43:50',
  `updated_at` datetime NOT NULL DEFAULT '2024-02-29 19:43:50'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `m_sub_menu`
--

INSERT INTO `m_sub_menu` (`ms_id`, `ms_name`, `ms_url`, `ms_menu_id`, `created_at`, `updated_at`) VALUES
(1, 'Import Rekonsiliasi', 'rekonsiliasi/import', 2, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(2, 'Laporan Rekonsiliasi', 'rekonsiliasi', 2, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(3, 'Import Dokumen', 'fds/import', 3, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(4, 'Laporan Fraud', 'fds', 3, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(5, 'Import Aktivitas Nasabah', 'aktivitas-nasabah/import', 3, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(6, 'Laporan Aktivitas Nasabah', 'aktivitas-nasabah/result', 3, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(7, 'Request Mobil', 'booking-mobil/find-form', 4, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(8, 'List Peminjaman', 'booking-mobil/list', 4, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(9, 'Approval Peminjaman', 'approval-mobil', 4, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(10, 'Pengembalian Peminjaman', 'pengembalian-mobil', 4, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(11, 'Laporan Peminjaman', 'mobil/history', 4, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(12, 'List Ruangan', 'room/meeting', 5, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(13, 'List Peminjaman', 'room/list', 5, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(14, 'Approval Peminjaman', 'room/approval', 5, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(15, 'Konfirmasi Selesai', 'room/konfirmasi-selesai', 5, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(16, 'Laporan Peminjaman', 'room/laporan-peminjaman', 5, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(17, 'Request Nomor Surat', 'surat/request', 6, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(18, 'List Request Internal', 'surat/internal', 6, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(19, 'List Request Eksternal', 'surat/eksternal', 6, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(20, 'Laporan Surat Internal', 'surat/laporanInternal', 6, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(21, 'Laporan Surat Eksternal', 'surat/laporanEksternal', 6, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(22, 'List User', 'user', 9, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(23, 'Register User', 'user/register', 9, '2024-02-29 22:41:56', '2024-02-29 22:41:56'),
(24, 'Tidak ada Submenu', '#', 14, '2024-02-29 22:41:56', '2024-02-29 22:41:56');

-- --------------------------------------------------------

--
-- Table structure for table `p_branch`
--

CREATE TABLE `p_branch` (
  `pb_brncd` char(6) NOT NULL,
  `pb_brnnm` varchar(50) NOT NULL,
  `pb_address` varchar(110) NOT NULL,
  `pb_ctrlbrncd` varchar(100) NOT NULL,
  `pb_target` double(16,2) DEFAULT NULL,
  `pb_target_ia` double(16,2) NOT NULL,
  `pb_target_bia_p` double(16,2) DEFAULT NULL,
  `pb_target_ia_p` double(16,2) DEFAULT NULL,
  `pb_useride` varchar(10) NOT NULL,
  `pb_updatedte` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `p_branch`
--

INSERT INTO `p_branch` (`pb_brncd`, `pb_brnnm`, `pb_address`, `pb_ctrlbrncd`, `pb_target`, `pb_target_ia`, `pb_target_bia_p`, `pb_target_ia_p`, `pb_useride`, `pb_updatedte`) VALUES
('001', 'KANTOR PUSAT', 'Jl. Tiang Bendera II No. 92,Jakarta Barat 11230', 'ALL', 1000000.00, 20.00, 3000000.00, 10.00, 'SYSTEM', '2017-06-06 13:21:36'),
('001_1', 'Komersil - 1 (Rudy)', 'Jl. Tiang Bendera II No. 92,Jakarta Barat 11230', 'SME', 2000000.00, 10.00, 4000000.00, 20.00, '', NULL),
('001_2', 'Komersil - 2 (Jerry)', 'Jl. Tiang Bendera II No. 92,Jakarta Barat 11230', 'SME', NULL, 0.00, NULL, NULL, '', NULL),
('001_3', 'Komersil - 3 (Armed)', 'Jl. Tiang Bendera II No. 92,Jakarta Barat 11230', 'SME', NULL, 0.00, NULL, NULL, '', NULL),
('001_6', 'Komersil - 6 (Petrus)', '', 'SME', NULL, 0.00, NULL, NULL, '', NULL),
('002', 'KC FATMAWATI', 'Jl. Fatmawati No. 8A, Gandaria Selatan,Cilandak, Jakarta Selatan - 12420', 'UMKM', 3000000.00, 0.00, NULL, NULL, 'SYSTEM', '2017-06-06 13:21:36'),
('002_1', 'KK CIPULIR', '', 'UMKM', NULL, 0.00, NULL, NULL, '', NULL),
('003', 'KC CABANG MATRAMAN', 'Rukan Mitra Matraman, JI. Matraman Raya No. 148, Blok A2, No. 8, Jakarta Timur - 13150', 'UMKM', 0.00, 0.00, NULL, NULL, 'SYSTEM', '2017-06-06 13:21:36'),
('004', 'KC TANGERANG', 'Jl. MH Thamrin No. 8C-D, Kel. Panunggangan, Kec. Pinang, Kota Tangerang - 15143', 'UMKM', 0.00, 0.00, NULL, NULL, 'SYSTEM', '2017-06-06 13:21:36'),
('004_1', 'KK CIMONE', '', 'UMKM', NULL, 0.00, NULL, NULL, '', NULL),
('005', 'KC CIBINONG', 'Jl. Raya Tegar Beriman Ruko Cibinong City Center Blok A, No. 32, Bogor - 16916', 'UMKM', 0.00, 0.00, NULL, NULL, 'SYSTEM', '2017-06-06 13:21:36'),
('006', 'KC BEKASI - KALIMALANG', 'JI. Inspeksi Kalimalang Ruko Hexa Green Blok A4, Jatimulya Bekasi - 17510', 'UMKM', 0.00, 0.00, NULL, NULL, 'SYSTEM', '2017-06-06 13:21:36'),
('007', 'KC PANTAI INDAH KAPUK', 'Jl. Pantai Indah Utara 2 No. 8 - CR Metro Broadway - The Gallery, Jakarta Utara - 14460', 'UMKM', 0.00, 0.00, NULL, NULL, 'SYSTEM', '2017-06-06 13:21:36'),
('007_1', 'Komersil - 4 (PIK)', 'Jl. Pantai Indah Utara 2 No. 8 - CR Metro Broadway - The Gallery, Jakarta Utara - 14460', 'SME', NULL, 0.00, NULL, NULL, '', NULL),
('008', 'KC BEKASI - AHMAD YANI', 'Ruko Bekasi Mas Blok D No. 1 Jl. Jendral Ahmad Yani, Bekasi - 17141', 'UMKM', 0.00, 0.00, NULL, NULL, 'SYSTEM', '2017-06-06 13:21:36');

-- --------------------------------------------------------

--
-- Table structure for table `p_common`
--

CREATE TABLE `p_common` (
  `pc_fieldnm` varchar(15) NOT NULL,
  `pc_fieldcd` varchar(6) NOT NULL,
  `pc_descrip` varchar(100) NOT NULL,
  `pc_useride` varchar(20) NOT NULL,
  `pc_updatedte` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `p_common`
--

INSERT INTO `p_common` (`pc_fieldnm`, `pc_fieldcd`, `pc_descrip`, `pc_useride`, `pc_updatedte`) VALUES
('DEPARTMENT', '0000', 'Administrator', 'SYSTEM', '2017-06-09 08:48:32'),
('STATUS_CREDIT', '00001', 'NTB‐MKI', 'SYSTEM', '2023-03-21 08:54:29'),
('STATUS_CREDIT', '00002', 'NTB', 'SYSTEM', '2023-03-21 08:54:29'),
('STATUS_CREDIT', '00003', 'Top Up fas 2', 'SYSTEM', '2023-03-21 08:54:29'),
('DEPARTMENT', '0001', 'Dewan Komisaris', 'SYSTEM', '2017-06-09 08:41:26'),
('DEPARTMENT', '0002', 'Direktur Utama', 'SYSTEM', '2017-06-09 08:41:26'),
('DEPARTMENT', '0003', 'Direktur', 'SYSTEM', '2017-06-09 08:41:26'),
('DEPARTMENT', '0004', 'Marketing & Collection', 'SYSTEM', '2017-06-09 08:41:27'),
('DEPARTMENT', '0005', 'Collection & Remedial', 'SYSTEM', '2017-06-09 08:41:27'),
('DEPARTMENT', '0006', 'HR', 'SYSTEM', '2017-06-09 08:41:27'),
('DEPARTMENT', '0007', 'Operasional', 'SYSTEM', '2017-06-09 08:41:27'),
('DEPARTMENT', '0008', 'Audit Intern', 'SYSTEM', '2017-06-09 08:41:27'),
('DEPARTMENT', '0009', 'Information Technology', 'SYSTEM', '2017-06-09 08:41:27'),
('JENIS_KREDIT', '001', 'Installment', 'SYSTEM', '2015-05-04 19:37:53'),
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
('JENIS_KREDIT', '002', 'Demand Loan', 'SYSTEM', '2015-05-04 19:37:53'),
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
('DEPARTMENT', '0030', 'Security', 'SYSTEM', '2024-03-01 09:02:01'),
('JENIS_USAHA', '01', 'Perdagangan Besar', 'SYSTEM', '2023-03-21 08:44:16'),
('JENIS_USAHA', '010', 'Distributor Minyak Goreng', 'SYSTEM', '2023-03-21 08:50:05'),
('PURCHASE', '0100', 'GO-PAY', 'SYSTEM', '2023-09-29 15:07:23'),
('PURCHASE', '0101', 'VOUCHER', 'SYSTEM', '2023-09-29 15:07:23'),
('JENIS_USAHA', '011', 'Jasa Penginapan', 'SYSTEM', '2023-03-21 08:50:05'),
('JENIS_USAHA', '012', 'Jasa Transportasi', 'SYSTEM', '2023-03-21 08:50:05'),
('JENIS_USAHA', '013', 'Developer Property', 'SYSTEM', '2023-03-21 08:50:05'),
('JENIS_USAHA', '014', 'Jasa Kontruks', 'SYSTEM', '2023-03-21 08:50:05'),
('JENIS_USAHA', '015', 'PNS', 'SYSTEM', '2023-03-21 08:50:05'),
('JENIS_USAHA', '016', 'Ayam Potong Sutar', 'SYSTEM', '2023-03-21 08:50:05'),
('JENIS_USAHA', '02', 'Wedding Organizer & Café', 'SYSTEM', '2023-03-21 08:50:05'),
('JENIS_USAHA', '03', 'Developer Property', 'SYSTEM', '2023-03-21 08:50:05'),
('JENIS_USAHA', '04', 'Jasa', 'SYSTEM', '2023-03-21 08:50:05'),
('JENIS_USAHA', '05', 'Jasa Catering', 'SYSTEM', '2023-03-21 08:50:05'),
('JENIS_USAHA', '06', 'Desain interior', 'SYSTEM', '2023-03-21 08:50:05'),
('JENIS_USAHA', '07', 'Jasa Pengelolaan Properti', 'SYSTEM', '2023-03-21 08:50:05'),
('JENIS_USAHA', '08', 'Kuliner & karywan swasta', 'SYSTEM', '2023-03-21 08:50:05'),
('JENIS_USAHA', '09', 'Perdagangan Barang & Jasa', 'SYSTEM', '2023-03-21 08:50:05'),
('LEVEL', '1', 'Director', 'SYSTEM', '2017-06-09 13:21:42'),
('LEVEL', '2', 'General Manager', 'ADMIN', '2022-12-28 15:04:48'),
('LEVEL', '3', 'Division Head', 'SYSTEM', '2017-06-09 13:21:42'),
('LEVEL', '4', 'Department Head', 'SYSTEM', '2017-06-09 13:21:42'),
('LEVEL', '5', 'Sub Department Head', 'SYSTEM', '2017-06-09 13:21:42'),
('LEVEL', '505', 'Admin', 'SYSTEM', '2024-02-16 15:18:33'),
('LEVEL', '6', 'Section Head', 'SYSTEM', '2017-06-09 13:21:42'),
('LEVEL', '7', 'Supervisor', 'SYSTEM', '2017-06-09 13:21:42'),
('LEVEL', '8', 'Operator', 'SYSTEM', '2017-06-09 13:21:42'),
('LEVEL', '9', 'Commissioner', 'SYSTEM', '2017-06-09 13:21:42'),
('MODULE', 'MD1', 'Main', 'SYSTEM', '2024-03-01 11:06:56'),
('MODULE', 'MD2', 'Master', 'SYSTEM', '2024-03-01 11:07:11'),
('MODULE', 'MD3', 'Booking', 'SYSTEM', '2024-03-01 11:07:23'),
('MODULE', 'MD4', 'Surat', 'SYSTEM', '2024-03-01 11:07:35');

-- --------------------------------------------------------

--
-- Table structure for table `p_common_fraud`
--

CREATE TABLE `p_common_fraud` (
  `pcf_id` bigint(20) NOT NULL,
  `pf_id` bigint(20) NOT NULL,
  `pcf_descrip` varchar(50) NOT NULL,
  `pcf_value` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `p_common_fraud`
--

INSERT INTO `p_common_fraud` (`pcf_id`, `pf_id`, `pcf_descrip`, `pcf_value`) VALUES
(1, 1, 'ttr_tujuan', '008'),
(2, 2, 'ttr_tujuan', '001'),
(3, 3, 'ttr_nama_pelanggan', 'GOPAY'),
(4, 4, 'ttr_tujuan', '88888'),
(5, 3, 'ttr_nama_pelanggan', 'Voucher');

-- --------------------------------------------------------

--
-- Table structure for table `p_fraud_mb`
--

CREATE TABLE `p_fraud_mb` (
  `pf_id` bigint(20) NOT NULL,
  `pf_fieldcd` varchar(30) NOT NULL,
  `pf_parameter` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `p_fraud_mb`
--

INSERT INTO `p_fraud_mb` (`pf_id`, `pf_fieldcd`, `pf_parameter`) VALUES
(1, 'MAX_OFF_US', 10000000),
(2, 'MAX_ON_US', 25000000),
(3, 'MAX_PURCHASE', 5000000),
(4, 'MAX_PAYMENT', 5000000),
(5, 'FREQUENCY_TRANSACTION', 10),
(6, 'FREQUENCY_TRANSACTION_TIME', 300);

-- --------------------------------------------------------

--
-- Table structure for table `t_akses`
--

CREATE TABLE `t_akses` (
  `ta_id` int(11) NOT NULL,
  `ta_karyawan` varchar(255) NOT NULL,
  `ta_department` varchar(255) NOT NULL,
  `ta_department_id` varchar(255) NOT NULL,
  `ta_level` varchar(255) NOT NULL,
  `ta_user_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT '2024-02-15 16:53:47',
  `updated_at` datetime NOT NULL DEFAULT '2024-02-15 16:53:47'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `t_akses`
--

INSERT INTO `t_akses` (`ta_id`, `ta_karyawan`, `ta_department`, `ta_department_id`, `ta_level`, `ta_user_id`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'Dewan Komisaris', '0001', '505', 1, '2024-02-16 15:18:40', '2024-02-16 15:18:40');

-- --------------------------------------------------------

--
-- Table structure for table `t_aktivitas_nasabah`
--

CREATE TABLE `t_aktivitas_nasabah` (
  `tan_id` bigint(11) NOT NULL,
  `tan_user_id` varchar(50) NOT NULL,
  `tan_type` varchar(30) NOT NULL,
  `tan_info` text NOT NULL,
  `tan_useride` varchar(50) NOT NULL,
  `tan_update_dte` timestamp NOT NULL DEFAULT current_timestamp(),
  `tan_date` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `t_core_banking`
--

CREATE TABLE `t_core_banking` (
  `tcb_id` bigint(20) NOT NULL,
  `cb_no_reff` varchar(30) DEFAULT NULL,
  `cb_tgl_transaksi` date NOT NULL,
  `cb_ghstat` int(3) NOT NULL,
  `cb_ghseqn` int(3) NOT NULL,
  `cb_ghwico` int(3) NOT NULL,
  `cb_ghbrco` int(3) NOT NULL,
  `cb_ghglco` int(10) NOT NULL,
  `cb_ghcyco` varchar(5) NOT NULL,
  `cb_ghcost` varchar(10) NOT NULL,
  `cb_ghdtpo` date NOT NULL,
  `cb_ghdtvl` date NOT NULL,
  `cb_ghrefn` varchar(35) NOT NULL,
  `cb_ghdesc` varchar(200) NOT NULL,
  `cb_ghdept` varchar(20) NOT NULL,
  `cb_ghamnt` bigint(20) NOT NULL,
  `cb_ghameq` int(11) NOT NULL,
  `cb_ghprog` int(11) NOT NULL,
  `cb_ghmodu` varchar(10) NOT NULL,
  `cb_ghuser` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `t_log_peminjam_mobil`
--

CREATE TABLE `t_log_peminjam_mobil` (
  `tlpm_id` int(11) NOT NULL,
  `tpm_id` int(11) NOT NULL,
  `tlpm_useride` varchar(50) NOT NULL,
  `tlpm_message` varchar(255) NOT NULL,
  `tlpm_created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `t_log_peminjam_mobil`
--

INSERT INTO `t_log_peminjam_mobil` (`tlpm_id`, `tpm_id`, `tlpm_useride`, `tlpm_message`, `tlpm_created_at`) VALUES
(1, 9, 'Lucas', 'Update Pemakaian Mobil', '2024-03-14 16:02:17'),
(2, 9, 'Admin', 'Approve Peminjaman Mobil', '2024-03-14 16:03:23'),
(3, 9, 'Lucas', 'Batal Pemakaian Mobil', '2024-03-14 16:03:42'),
(4, 10, 'Lucas', 'Request Pemakaian Mobil', '2024-03-14 16:06:29'),
(5, 10, 'Lucas', 'Batal Pemakaian Mobil', '2024-03-14 16:06:34'),
(6, 11, 'Admin', 'Request Pemakaian Mobil', '2024-03-18 10:55:49'),
(7, 11, 'Admin', 'Approve Peminjaman Mobil', '2024-03-18 10:56:07'),
(8, 11, 'Admin', 'Batal Pemakaian Mobil', '2024-03-18 10:56:23'),
(9, 12, 'Lucas', 'Request Pemakaian Mobil', '2024-03-18 10:56:50'),
(10, 12, 'Admin', 'Approve Peminjaman Mobil', '2024-03-18 10:57:02'),
(11, 13, 'Admin', 'Request Pemakaian Mobil', '2024-04-26 15:35:44');

-- --------------------------------------------------------

--
-- Table structure for table `t_log_peminjam_room`
--

CREATE TABLE `t_log_peminjam_room` (
  `tlpr_id` int(11) NOT NULL,
  `tpr_id` int(11) NOT NULL,
  `tlpr_useride` varchar(50) NOT NULL,
  `tlpr_keterangan` varchar(255) NOT NULL,
  `tlpr_created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `t_log_peminjam_room`
--

INSERT INTO `t_log_peminjam_room` (`tlpr_id`, `tpr_id`, `tlpr_useride`, `tlpr_keterangan`, `tlpr_created_at`) VALUES
(1, 1, 'Lucas', 'Request Pemakaian Ruangan', '2024-03-15 13:24:29'),
(2, 1, 'Lucas', 'Update Pemakaian Ruangan', '2024-03-15 13:26:27'),
(3, 1, 'Admin', 'Approve Peminjaman Ruangan', '2024-03-15 13:26:44'),
(4, 2, 'Lucas', 'Request Pemakaian Ruangan', '2024-03-15 13:27:36'),
(5, 2, 'Lucas', 'Batal Pemakaian Ruangan', '2024-03-15 13:27:48'),
(6, 3, 'Lucas', 'Request Pemakaian Ruangan', '2024-03-15 13:28:54'),
(7, 3, 'Admin', 'Reject Peminjaman Ruangan', '2024-03-15 13:32:29'),
(8, 1, 'Admin', 'Approval Selesai Pemakaian Ruangan', '2024-03-15 13:32:58'),
(9, 4, 'Lucas', 'Request Pemakaian Ruangan', '2024-03-18 08:24:55'),
(10, 4, 'Admin', 'Approve Peminjaman Ruangan', '2024-03-18 08:25:19'),
(11, 4, 'Admin', 'Approval Selesai Pemakaian Ruangan', '2024-03-18 08:40:52'),
(12, 5, 'Admin', 'Request Pemakaian Ruangan', '2024-03-18 09:22:25'),
(13, 6, 'Lucas', 'Request Pemakaian Ruangan', '2024-03-18 09:22:43'),
(14, 6, 'Admin', 'Batal Pemakaian Ruangan', '2024-03-18 09:25:33'),
(15, 5, 'Admin', 'Batal Pemakaian Ruangan', '2024-03-18 09:25:40'),
(16, 7, 'Admin', 'Request Pemakaian Ruangan', '2024-03-18 10:33:54'),
(17, 7, 'Admin', 'Batal Pemakaian Ruangan', '2024-03-18 10:39:36'),
(18, 8, 'Lucas', 'Request Pemakaian Ruangan', '2024-03-18 10:40:01'),
(19, 8, 'Admin', 'Approve Peminjaman Ruangan', '2024-03-18 11:00:53'),
(20, 8, 'Lucas', 'Approval Selesai Pemakaian Ruangan', '2024-03-26 15:12:16'),
(21, 9, 'Admin', 'Request Pemakaian Ruangan', '2024-04-26 14:47:54'),
(22, 9, 'Admin', 'Approve Peminjaman Ruangan', '2024-04-26 14:58:27'),
(23, 9, 'Admin', 'Approval Selesai Pemakaian Ruangan', '2024-04-26 15:00:30'),
(24, 10, 'Admin', 'Request Pemakaian Ruangan', '2024-04-26 15:01:05'),
(25, 10, 'Admin', 'Approve Peminjaman Ruangan', '2024-04-26 15:02:31'),
(26, 11, 'Admin', 'Request Pemakaian Ruangan', '2024-04-26 15:13:46');

-- --------------------------------------------------------

--
-- Table structure for table `t_log_surat_eksternal`
--

CREATE TABLE `t_log_surat_eksternal` (
  `tlse_id` int(11) NOT NULL,
  `tse_id` int(11) NOT NULL,
  `tlse_useride` varchar(50) NOT NULL,
  `tlse_keterangan` varchar(255) NOT NULL,
  `tlse_created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `t_log_surat_eksternal`
--

INSERT INTO `t_log_surat_eksternal` (`tlse_id`, `tse_id`, `tlse_useride`, `tlse_keterangan`, `tlse_created_at`) VALUES
(1, 1, 'Admin', 'Update Pemberian Request Penomoran Surat', '2024-03-15 14:39:47'),
(2, 1, 'Admin', 'Update Pemberian Request Penomoran Surat', '2024-03-15 14:40:16'),
(3, 1, 'Admin', 'Update Pemberian Request Penomoran Surat', '2024-03-15 14:40:20'),
(4, 1, 'Admin', 'Update Pemberian Request Penomoran Surat', '2024-03-15 14:40:40');

-- --------------------------------------------------------

--
-- Table structure for table `t_log_surat_internal`
--

CREATE TABLE `t_log_surat_internal` (
  `tlsi_id` int(11) NOT NULL,
  `tsi_id` int(11) NOT NULL,
  `tlsi_useride` varchar(50) NOT NULL,
  `tlsi_keterangan` varchar(255) NOT NULL,
  `tlsi_created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `t_meeting_room`
--

CREATE TABLE `t_meeting_room` (
  `tmr_id` int(11) NOT NULL,
  `tmr_nama` varchar(50) NOT NULL,
  `tmr_lantai` varchar(25) NOT NULL,
  `tmr_seat` int(11) NOT NULL,
  `tmr_fasilitas` text NOT NULL,
  `tmr_is_booked` int(2) NOT NULL,
  `tmr_deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `t_meeting_room`
--

INSERT INTO `t_meeting_room` (`tmr_id`, `tmr_nama`, `tmr_lantai`, `tmr_seat`, `tmr_fasilitas`, `tmr_is_booked`, `tmr_deleted_at`) VALUES
(1, 'lukas', 'LT-7', 10, 'ac', 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `t_mobil`
--

CREATE TABLE `t_mobil` (
  `tm_id` int(11) NOT NULL,
  `tm_merk` varchar(50) NOT NULL,
  `tm_model` varchar(50) NOT NULL,
  `tm_nomor_polisi` varchar(25) NOT NULL,
  `tm_ganjil_genap` int(2) DEFAULT NULL,
  `tm_bbm` double(16,2) DEFAULT NULL,
  `tm_km` int(10) DEFAULT NULL,
  `tm_status` int(1) DEFAULT NULL,
  `tm_is_booked` int(1) DEFAULT NULL,
  `tm_deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `t_mobil`
--

INSERT INTO `t_mobil` (`tm_id`, `tm_merk`, `tm_model`, `tm_nomor_polisi`, `tm_ganjil_genap`, `tm_bbm`, `tm_km`, `tm_status`, `tm_is_booked`, `tm_deleted_at`) VALUES
(1, 'Lamborghini', 'Gallardo', 'M 4H4 L4', 2, 100.00, 500, NULL, 1, NULL),
(2, 'yamaha', 'xmax', 'JA K35L123', 2, 25.00, 8, NULL, 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `t_mobile_banking`
--

CREATE TABLE `t_mobile_banking` (
  `tmb_id` bigint(20) NOT NULL,
  `mb_no_rekening` varchar(30) DEFAULT NULL,
  `mb_user_id` varchar(30) DEFAULT NULL,
  `mb_tujuan` varchar(30) NOT NULL,
  `mb_nama_pelanggan` varchar(30) NOT NULL,
  `mb_harga_pokok` bigint(20) NOT NULL,
  `mb_biaya_admin` bigint(20) NOT NULL,
  `mb_jumlah` bigint(20) NOT NULL,
  `mb_no_reff` varchar(30) NOT NULL,
  `mb_tgl_eksekusi` datetime NOT NULL,
  `mb_status` varchar(20) DEFAULT NULL,
  `mb_tgl_transaksi` date DEFAULT NULL,
  `mb_useride` varchar(15) DEFAULT NULL,
  `mb_update_dte` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `t_peminjam_mobil`
--

CREATE TABLE `t_peminjam_mobil` (
  `tpm_id` int(11) NOT NULL,
  `tm_id` int(11) NOT NULL,
  `tpm_nama` varchar(50) NOT NULL,
  `tpm_divisi` varchar(30) DEFAULT NULL,
  `tpm_posisi` varchar(50) NOT NULL,
  `tpm_keperluan` text NOT NULL,
  `tpm_start_date` datetime NOT NULL,
  `tpm_end_date` datetime NOT NULL,
  `tpm_start_km` int(10) DEFAULT NULL,
  `tpm_end_km` int(10) DEFAULT NULL,
  `tpm_actual_start` datetime DEFAULT NULL,
  `tpm_actual_end` datetime DEFAULT NULL,
  `tpm_start_bbm` double(16,2) DEFAULT NULL,
  `tpm_start_bbm_path` varchar(255) DEFAULT NULL,
  `tpm_end_bbm_path` varchar(255) DEFAULT NULL,
  `tpm_end_bbm` double(16,2) DEFAULT NULL,
  `tpm_user_id` int(11) DEFAULT NULL,
  `tpm_progress` varchar(5) DEFAULT NULL,
  `tpm_is_active` int(1) NOT NULL,
  `tpm_status` varchar(25) DEFAULT NULL,
  `tpm_updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `t_peminjam_mobil`
--

INSERT INTO `t_peminjam_mobil` (`tpm_id`, `tm_id`, `tpm_nama`, `tpm_divisi`, `tpm_posisi`, `tpm_keperluan`, `tpm_start_date`, `tpm_end_date`, `tpm_start_km`, `tpm_end_km`, `tpm_actual_start`, `tpm_actual_end`, `tpm_start_bbm`, `tpm_start_bbm_path`, `tpm_end_bbm_path`, `tpm_end_bbm`, `tpm_user_id`, `tpm_progress`, `tpm_is_active`, `tpm_status`, `tpm_updated_at`) VALUES
(1, 1, 'lucas felix', '0009', 'It intern', ' beli makan malam', '2024-03-14 15:00:00', '2024-03-14 16:30:00', 898798, NULL, '2024-03-14 15:26:00', NULL, 75.00, '1710404814_97d3c27869da73476bd5.png', NULL, NULL, 4, '1', 0, 'Dibatalkan', '2024-03-14 15:27:44'),
(2, 2, 'Lucas', '0009', 'It intern', ' beli makan', '2024-03-14 15:00:00', '2024-03-14 16:30:00', 6, NULL, '2024-03-14 15:30:00', NULL, 25.00, '1710405030_f38f79d51aae8e3b810d.png', NULL, NULL, 4, '1', 0, 'Dibatalkan', '2024-03-14 15:30:39'),
(3, 1, 'Lucas', '0009', 'It intern', ' beli makan', '2024-03-14 15:00:00', '2024-03-14 16:30:00', 9, NULL, '2024-03-14 15:36:00', NULL, 75.00, '1710405402_d2e0e0d9a30c998d389d.jpeg', NULL, NULL, 4, '1', 0, 'Dibatalkan', '2024-03-14 15:37:31'),
(4, 2, 'Lucas', '0003', 'a', ' a', '2024-03-14 15:00:00', '2024-03-14 16:30:00', 8, NULL, '2024-03-14 15:38:00', NULL, 25.00, '1710405534_9be56bb976af63293348.png', NULL, NULL, 4, '1', 0, 'Dibatalkan', '2024-03-14 15:39:04'),
(5, 1, 'lucas felix', '0009', 'It intern', ' beli makan', '2024-03-14 15:00:00', '2024-03-14 16:30:00', 1500, 6, '2024-03-14 15:40:00', '2024-03-14 15:40:00', 75.00, '1710405616_58c67e344925cc51cdf7.png', '1710405654_3fb735f2f8f6847e3f2b.jpg', 75.00, 4, '2', 0, 'Selesai', '2024-03-14 15:40:54'),
(6, 1, 'a', '0005', 'a', ' a', '2024-03-14 14:41:00', '2024-03-14 15:46:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, '1', 0, 'Dibatalkan', '2024-03-14 15:42:17'),
(7, 1, 'lucas felix', '0009', 'It intern', ' beli makan', '2024-03-14 15:00:00', '2024-03-14 15:30:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, '1', 0, 'Reject', '2024-03-14 15:43:54'),
(8, 1, 'lucas felix', '0009', 'It intern', 'beli makan ', '2024-03-14 15:00:00', '2024-03-14 16:30:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, '0', 0, 'Dibatalkan', '2024-03-14 15:47:11'),
(9, 1, 'lucas felix ro', '0009', 'It intern', ' beli makan malam', '2024-03-14 16:00:00', '2024-03-14 17:00:00', 9, NULL, '2024-03-14 16:03:00', NULL, 75.00, '1710407003_f3d3e7e54fe5a4a20495.png', NULL, NULL, 4, '1', 0, 'Dibatalkan', '2024-03-14 16:03:42'),
(10, 1, 'a', '0003', 'a', ' a', '2024-03-14 16:07:00', '2024-03-14 18:06:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, '0', 0, 'Dibatalkan', '2024-03-14 16:06:34'),
(11, 1, 'lucas felix', '0009', 'It intern', ' Beli makan', '2024-03-18 10:55:00', '2024-03-18 11:55:00', 500, NULL, '2024-03-18 10:55:00', NULL, 100.00, '1710734167_3d369092a2609c24e14e.png', NULL, NULL, 1, '1', 0, 'Dibatalkan', '2024-03-18 10:56:23'),
(12, 1, 'lucas felix', '0009', 'It intern', ' Beli makan', '2024-03-18 10:56:00', '2024-03-18 11:56:00', 500, NULL, '2024-03-18 10:56:00', NULL, 100.00, '1710734222_265b7655554f9fbf08b1.png', NULL, NULL, 4, '1', 1, 'Dipakai', '2024-03-18 10:57:02'),
(13, 2, 'Ridh', '0000', 'staff', 'makan\r\n ', '2024-04-30 15:35:00', '2024-04-30 17:35:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '0', 1, 'Menunggu', '2024-04-26 15:35:44');

-- --------------------------------------------------------

--
-- Table structure for table `t_peminjam_room`
--

CREATE TABLE `t_peminjam_room` (
  `tpr_id` int(11) NOT NULL,
  `tmr_id` int(11) NOT NULL,
  `tpr_nama` varchar(50) NOT NULL,
  `tpr_divisi` varchar(25) NOT NULL,
  `tpr_posisi` varchar(50) NOT NULL,
  `tpr_keperluan` text NOT NULL,
  `tpr_start_date` datetime NOT NULL,
  `tpr_end_date` datetime NOT NULL,
  `tpr_actual_start` datetime DEFAULT NULL,
  `tpr_actual_end` datetime DEFAULT NULL,
  `tpr_user_id` int(11) NOT NULL,
  `tpr_progress` varchar(5) NOT NULL,
  `tpr_is_active` int(1) NOT NULL,
  `tpr_status` varchar(25) NOT NULL,
  `tpr_updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `t_peminjam_room`
--

INSERT INTO `t_peminjam_room` (`tpr_id`, `tmr_id`, `tpr_nama`, `tpr_divisi`, `tpr_posisi`, `tpr_keperluan`, `tpr_start_date`, `tpr_end_date`, `tpr_actual_start`, `tpr_actual_end`, `tpr_user_id`, `tpr_progress`, `tpr_is_active`, `tpr_status`, `tpr_updated_at`) VALUES
(1, 1, 'lucas felix', '0009', 'It intern bpr', 'bahas web ini terbaru', '2024-03-15 13:20:00', '2024-03-15 13:30:00', '2024-03-15 13:26:00', '2024-03-15 13:32:00', 4, '2', 0, 'Selesai', '2024-03-15 13:32:58'),
(2, 1, 'lucas asd', '0013', 'HR', 'sadasdsaadsads', '2024-03-15 17:27:00', '2024-03-15 18:27:00', NULL, NULL, 4, '0', 0, 'Dibatalkan', '2024-03-15 13:27:48'),
(3, 1, 'lucas', '0009', 'USER', 'meeting', '2024-03-16 13:28:00', '2024-03-16 16:28:00', NULL, NULL, 4, '1', 0, 'Reject', '2024-03-15 13:32:29'),
(4, 1, 'lucas', '0009', 'It intern', 'bahas web ini', '2024-03-18 08:24:00', '2024-03-18 09:24:00', '2024-03-18 08:25:00', '2024-03-18 08:40:00', 4, '2', 0, 'Selesai', '2024-03-18 08:40:52'),
(5, 1, 'Panji', '0029', 'karyawan', 'meeting', '2024-03-18 09:21:00', '2024-03-18 10:21:00', NULL, NULL, 1, '0', 0, 'Dibatalkan', '2024-03-18 09:25:40'),
(6, 1, 'lucas', '0009', 'It intern', 'bahas web ini', '2024-03-18 11:22:00', '2024-03-18 12:22:00', NULL, NULL, 4, '0', 0, 'Dibatalkan', '2024-03-18 09:25:33'),
(7, 1, 'lucas', '0009', 'It intern', 'bahas web ini', '2024-03-18 10:33:00', '2024-03-18 11:33:00', NULL, NULL, 1, '0', 0, 'Dibatalkan', '2024-03-18 10:39:36'),
(8, 1, 'lucas', '0009', 'It intern', 'bahas web ini', '2024-03-18 10:39:00', '2024-03-18 11:39:00', '2024-03-18 11:00:00', '2024-03-26 15:12:00', 4, '2', 0, 'Selesai', '2024-03-26 15:12:16'),
(9, 1, 'jhion', '0000', 'stf', 'bbb', '2024-04-26 14:47:00', '2024-04-27 14:47:00', '2024-04-26 14:58:00', '2024-04-26 15:00:00', 1, '2', 0, 'Selesai', '2024-04-26 15:00:30'),
(10, 1, 'a', '0000', 'a', 'aa', '2024-04-26 15:00:00', '2024-04-26 15:05:00', '2024-04-26 15:02:00', NULL, 1, '1', 1, 'Dipakai', '2024-04-26 15:02:31'),
(11, 1, 'lukas', '0002', 'Direktur', 'sex bebas', '2024-04-26 16:13:00', '2024-04-26 16:15:00', NULL, NULL, 1, '0', 1, 'Menunggu', '2024-04-26 15:13:46');

-- --------------------------------------------------------

--
-- Table structure for table `t_permission`
--

CREATE TABLE `t_permission` (
  `tp_id` int(11) NOT NULL,
  `tp_department_id` varchar(255) NOT NULL,
  `tp_level_id` varchar(255) NOT NULL,
  `tp_menu_id` varchar(255) NOT NULL,
  `tp_submenu_id` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT '2024-02-29 19:43:50',
  `updated_at` datetime NOT NULL DEFAULT '2024-02-29 19:43:50'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `t_permission`
--

INSERT INTO `t_permission` (`tp_id`, `tp_department_id`, `tp_level_id`, `tp_menu_id`, `tp_submenu_id`, `created_at`, `updated_at`) VALUES
(1, '0029', '8', '4', '9', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(2, '0029', '8', '4', '10', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(3, '0029', '8', '5', '14', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(4, '0029', '8', '5', '15', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(5, '0029', '8', '10', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(6, '0029', '8', '11', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(7, '0030', '8', '4', '9', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(8, '0030', '8', '4', '10', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(9, '0030', '8', '5', '14', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(10, '0030', '8', '5', '15', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(11, '0001', '8', '1', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(12, '0001', '8', '4', '7', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(13, '0001', '8', '4', '8', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(14, '0001', '8', '4', '11', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(15, '0001', '8', '5', '12', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(16, '0001', '8', '5', '13', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(17, '0001', '8', '5', '16', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(18, '0001', '8', '6', '17', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(19, '0001', '8', '6', '18', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(20, '0001', '8', '6', '19', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(21, '0001', '8', '6', '20', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(22, '0001', '8', '6', '21', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(23, '0001', '8', '12', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(24, '0001', '8', '13', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(25, '0002', '8', '1', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(26, '0002', '8', '4', '7', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(27, '0002', '8', '4', '8', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(28, '0002', '8', '4', '11', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(29, '0002', '8', '5', '12', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(30, '0002', '8', '5', '13', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(31, '0002', '8', '5', '16', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(32, '0002', '8', '6', '17', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(33, '0002', '8', '6', '18', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(34, '0002', '8', '6', '19', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(35, '0002', '8', '6', '20', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(36, '0002', '8', '6', '21', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(37, '0002', '8', '12', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(38, '0002', '8', '13', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(39, '0003', '8', '1', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(40, '0003', '8', '4', '7', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(41, '0003', '8', '4', '8', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(42, '0003', '8', '4', '11', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(43, '0003', '8', '5', '12', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(44, '0003', '8', '5', '13', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(45, '0003', '8', '5', '16', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(46, '0003', '8', '6', '17', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(47, '0003', '8', '6', '18', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(48, '0003', '8', '6', '19', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(49, '0003', '8', '6', '20', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(50, '0003', '8', '6', '21', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(51, '0003', '8', '12', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(52, '0003', '8', '13', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(53, '0004', '8', '1', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(54, '0004', '8', '4', '7', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(55, '0004', '8', '4', '8', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(56, '0004', '8', '4', '11', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(57, '0004', '8', '5', '12', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(58, '0004', '8', '5', '13', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(59, '0004', '8', '5', '16', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(60, '0004', '8', '6', '17', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(61, '0004', '8', '6', '18', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(62, '0004', '8', '6', '19', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(63, '0004', '8', '6', '20', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(64, '0004', '8', '6', '21', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(65, '0004', '8', '12', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(66, '0004', '8', '13', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(67, '0005', '8', '1', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(68, '0005', '8', '4', '7', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(69, '0005', '8', '4', '8', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(70, '0005', '8', '4', '11', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(71, '0005', '8', '5', '12', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(72, '0005', '8', '5', '13', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(73, '0005', '8', '5', '16', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(74, '0005', '8', '6', '17', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(75, '0005', '8', '6', '18', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(76, '0005', '8', '6', '19', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(77, '0005', '8', '6', '20', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(78, '0005', '8', '6', '21', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(79, '0005', '8', '12', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(80, '0005', '8', '13', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(81, '0006', '8', '1', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(82, '0006', '8', '4', '7', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(83, '0006', '8', '4', '8', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(84, '0006', '8', '4', '11', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(85, '0006', '8', '5', '12', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(86, '0006', '8', '5', '13', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(87, '0006', '8', '5', '16', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(88, '0006', '8', '6', '17', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(89, '0006', '8', '6', '18', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(90, '0006', '8', '6', '19', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(91, '0006', '8', '6', '20', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(92, '0006', '8', '6', '21', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(93, '0006', '8', '12', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(94, '0006', '8', '13', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(95, '0007', '8', '1', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(96, '0007', '8', '4', '7', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(97, '0007', '8', '4', '8', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(98, '0007', '8', '4', '11', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(99, '0007', '8', '5', '12', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(100, '0007', '8', '5', '13', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(101, '0007', '8', '5', '16', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(102, '0007', '8', '6', '17', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(103, '0007', '8', '6', '18', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(104, '0007', '8', '6', '19', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(105, '0007', '8', '6', '20', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(106, '0007', '8', '6', '21', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(107, '0007', '8', '12', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(108, '0007', '8', '13', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(109, '0008', '8', '1', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(110, '0008', '8', '4', '7', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(111, '0008', '8', '4', '8', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(112, '0008', '8', '4', '11', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(113, '0008', '8', '5', '12', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(114, '0008', '8', '5', '13', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(115, '0008', '8', '5', '16', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(116, '0008', '8', '6', '17', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(117, '0008', '8', '6', '18', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(118, '0008', '8', '6', '19', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(119, '0008', '8', '6', '20', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(120, '0008', '8', '6', '21', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(121, '0008', '8', '12', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(122, '0008', '8', '13', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(123, '0009', '8', '1', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(124, '0009', '8', '4', '7', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(125, '0009', '8', '4', '8', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(126, '0009', '8', '4', '11', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(127, '0009', '8', '5', '12', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(128, '0009', '8', '5', '13', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(129, '0009', '8', '5', '16', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(130, '0009', '8', '6', '17', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(131, '0009', '8', '6', '18', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(132, '0009', '8', '6', '19', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(133, '0009', '8', '6', '20', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(134, '0009', '8', '6', '21', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(135, '0009', '8', '12', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(136, '0009', '8', '13', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(137, '0010', '8', '1', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(138, '0010', '8', '4', '7', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(139, '0010', '8', '4', '8', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(140, '0010', '8', '4', '11', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(141, '0010', '8', '5', '12', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(142, '0010', '8', '5', '13', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(143, '0010', '8', '5', '16', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(144, '0010', '8', '6', '17', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(145, '0010', '8', '6', '18', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(146, '0010', '8', '6', '19', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(147, '0010', '8', '6', '20', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(148, '0010', '8', '6', '21', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(149, '0010', '8', '12', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(150, '0010', '8', '13', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(151, '0011', '8', '1', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(152, '0011', '8', '4', '7', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(153, '0011', '8', '4', '8', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(154, '0011', '8', '4', '11', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(155, '0011', '8', '5', '12', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(156, '0011', '8', '5', '13', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(157, '0011', '8', '5', '16', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(158, '0011', '8', '6', '17', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(159, '0011', '8', '6', '18', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(160, '0011', '8', '6', '19', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(161, '0011', '8', '6', '20', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(162, '0011', '8', '6', '21', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(163, '0011', '8', '12', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(164, '0011', '8', '13', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(165, '0012', '8', '1', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(166, '0012', '8', '4', '7', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(167, '0012', '8', '4', '8', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(168, '0012', '8', '4', '11', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(169, '0012', '8', '5', '12', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(170, '0012', '8', '5', '13', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(171, '0012', '8', '5', '16', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(172, '0012', '8', '6', '17', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(173, '0012', '8', '6', '18', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(174, '0012', '8', '6', '19', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(175, '0012', '8', '6', '20', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(176, '0012', '8', '6', '21', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(177, '0012', '8', '12', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(178, '0012', '8', '13', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(179, '0013', '8', '1', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(180, '0013', '8', '4', '7', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(181, '0013', '8', '4', '8', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(182, '0013', '8', '4', '11', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(183, '0013', '8', '5', '12', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(184, '0013', '8', '5', '13', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(185, '0013', '8', '5', '16', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(186, '0013', '8', '6', '17', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(187, '0013', '8', '6', '18', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(188, '0013', '8', '6', '19', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(189, '0013', '8', '6', '20', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(190, '0013', '8', '6', '21', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(191, '0013', '8', '12', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(192, '0013', '8', '13', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(193, '0014', '8', '1', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(194, '0014', '8', '4', '7', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(195, '0014', '8', '4', '8', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(196, '0014', '8', '4', '11', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(197, '0014', '8', '5', '12', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(198, '0014', '8', '5', '13', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(199, '0014', '8', '5', '16', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(200, '0014', '8', '6', '17', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(201, '0014', '8', '6', '18', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(202, '0014', '8', '6', '19', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(203, '0014', '8', '6', '20', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(204, '0014', '8', '6', '21', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(205, '0014', '8', '12', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(206, '0014', '8', '13', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(207, '0015', '8', '1', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(208, '0015', '8', '4', '7', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(209, '0015', '8', '4', '8', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(210, '0015', '8', '4', '11', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(211, '0015', '8', '5', '12', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(212, '0015', '8', '5', '13', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(213, '0015', '8', '5', '16', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(214, '0015', '8', '6', '17', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(215, '0015', '8', '6', '18', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(216, '0015', '8', '6', '19', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(217, '0015', '8', '6', '20', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(218, '0015', '8', '6', '21', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(219, '0015', '8', '12', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(220, '0015', '8', '13', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(221, '0016', '8', '1', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(222, '0016', '8', '4', '7', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(223, '0016', '8', '4', '8', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(224, '0016', '8', '4', '11', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(225, '0016', '8', '5', '12', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(226, '0016', '8', '5', '13', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(227, '0016', '8', '5', '16', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(228, '0016', '8', '6', '17', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(229, '0016', '8', '6', '18', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(230, '0016', '8', '6', '19', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(231, '0016', '8', '6', '20', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(232, '0016', '8', '6', '21', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(233, '0016', '8', '12', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(234, '0016', '8', '13', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(235, '0017', '8', '1', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(236, '0017', '8', '4', '7', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(237, '0017', '8', '4', '8', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(238, '0017', '8', '4', '11', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(239, '0017', '8', '5', '12', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(240, '0017', '8', '5', '13', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(241, '0017', '8', '5', '16', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(242, '0017', '8', '6', '17', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(243, '0017', '8', '6', '18', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(244, '0017', '8', '6', '19', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(245, '0017', '8', '6', '20', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(246, '0017', '8', '6', '21', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(247, '0017', '8', '12', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(248, '0017', '8', '13', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(249, '0018', '8', '1', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(250, '0018', '8', '4', '7', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(251, '0018', '8', '4', '8', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(252, '0018', '8', '4', '11', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(253, '0018', '8', '5', '12', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(254, '0018', '8', '5', '13', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(255, '0018', '8', '5', '16', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(256, '0018', '8', '6', '17', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(257, '0018', '8', '6', '18', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(258, '0018', '8', '6', '19', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(259, '0018', '8', '6', '20', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(260, '0018', '8', '6', '21', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(261, '0018', '8', '12', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(262, '0018', '8', '13', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(263, '0019', '8', '1', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(264, '0019', '8', '4', '7', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(265, '0019', '8', '4', '8', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(266, '0019', '8', '4', '11', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(267, '0019', '8', '5', '12', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(268, '0019', '8', '5', '13', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(269, '0019', '8', '5', '16', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(270, '0019', '8', '6', '17', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(271, '0019', '8', '6', '18', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(272, '0019', '8', '6', '19', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(273, '0019', '8', '6', '20', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(274, '0019', '8', '6', '21', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(275, '0019', '8', '12', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(276, '0019', '8', '13', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(277, '0020', '8', '1', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(278, '0020', '8', '4', '7', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(279, '0020', '8', '4', '8', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(280, '0020', '8', '4', '11', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(281, '0020', '8', '5', '12', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(282, '0020', '8', '5', '13', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(283, '0020', '8', '5', '16', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(284, '0020', '8', '6', '17', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(285, '0020', '8', '6', '18', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(286, '0020', '8', '6', '19', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(287, '0020', '8', '6', '20', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(288, '0020', '8', '6', '21', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(289, '0020', '8', '12', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(290, '0020', '8', '13', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(291, '0021', '8', '1', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(292, '0021', '8', '4', '7', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(293, '0021', '8', '4', '8', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(294, '0021', '8', '4', '11', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(295, '0021', '8', '5', '12', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(296, '0021', '8', '5', '13', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(297, '0021', '8', '5', '16', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(298, '0021', '8', '6', '17', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(299, '0021', '8', '6', '18', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(300, '0021', '8', '6', '19', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(301, '0021', '8', '6', '20', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(302, '0021', '8', '6', '21', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(303, '0021', '8', '12', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(304, '0021', '8', '13', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(305, '0022', '8', '1', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(306, '0022', '8', '4', '7', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(307, '0022', '8', '4', '8', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(308, '0022', '8', '4', '11', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(309, '0022', '8', '5', '12', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(310, '0022', '8', '5', '13', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(311, '0022', '8', '5', '16', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(312, '0022', '8', '6', '17', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(313, '0022', '8', '6', '18', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(314, '0022', '8', '6', '19', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(315, '0022', '8', '6', '20', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(316, '0022', '8', '6', '21', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(317, '0022', '8', '12', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(318, '0022', '8', '13', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(319, '0023', '8', '1', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(320, '0023', '8', '4', '7', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(321, '0023', '8', '4', '8', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(322, '0023', '8', '4', '11', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(323, '0023', '8', '5', '12', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(324, '0023', '8', '5', '13', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(325, '0023', '8', '5', '16', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(326, '0023', '8', '6', '17', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(327, '0023', '8', '6', '18', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(328, '0023', '8', '6', '19', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(329, '0023', '8', '6', '20', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(330, '0023', '8', '6', '21', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(331, '0023', '8', '12', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(332, '0023', '8', '13', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(333, '0024', '8', '1', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(334, '0024', '8', '4', '7', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(335, '0024', '8', '4', '8', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(336, '0024', '8', '4', '11', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(337, '0024', '8', '5', '12', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(338, '0024', '8', '5', '13', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(339, '0024', '8', '5', '16', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(340, '0024', '8', '6', '17', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(341, '0024', '8', '6', '18', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(342, '0024', '8', '6', '19', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(343, '0024', '8', '6', '20', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(344, '0024', '8', '6', '21', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(345, '0024', '8', '12', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(346, '0024', '8', '13', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(347, '0025', '8', '1', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(348, '0025', '8', '4', '7', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(349, '0025', '8', '4', '8', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(350, '0025', '8', '4', '11', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(351, '0025', '8', '5', '12', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(352, '0025', '8', '5', '13', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(353, '0025', '8', '5', '16', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(354, '0025', '8', '6', '17', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(355, '0025', '8', '6', '18', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(356, '0025', '8', '6', '19', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(357, '0025', '8', '6', '20', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(358, '0025', '8', '6', '21', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(359, '0025', '8', '12', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(360, '0025', '8', '13', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(361, '0026', '8', '1', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(362, '0026', '8', '4', '7', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(363, '0026', '8', '4', '8', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(364, '0026', '8', '4', '11', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(365, '0026', '8', '5', '12', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(366, '0026', '8', '5', '13', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(367, '0026', '8', '5', '16', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(368, '0026', '8', '6', '17', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(369, '0026', '8', '6', '18', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(370, '0026', '8', '6', '19', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(371, '0026', '8', '6', '20', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(372, '0026', '8', '6', '21', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(373, '0026', '8', '12', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(374, '0026', '8', '13', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(375, '0027', '8', '1', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(376, '0027', '8', '4', '7', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(377, '0027', '8', '4', '8', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(378, '0027', '8', '4', '11', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(379, '0027', '8', '5', '12', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(380, '0027', '8', '5', '13', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(381, '0027', '8', '5', '16', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(382, '0027', '8', '6', '17', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(383, '0027', '8', '6', '18', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(384, '0027', '8', '6', '19', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(385, '0027', '8', '6', '20', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(386, '0027', '8', '6', '21', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(387, '0027', '8', '12', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(388, '0027', '8', '13', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(389, '0028', '8', '1', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(390, '0028', '8', '4', '7', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(391, '0028', '8', '4', '8', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(392, '0028', '8', '4', '11', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(393, '0028', '8', '5', '12', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(394, '0028', '8', '5', '13', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(395, '0028', '8', '5', '16', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(396, '0028', '8', '6', '17', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(397, '0028', '8', '6', '18', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(398, '0028', '8', '6', '19', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(399, '0028', '8', '6', '20', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(400, '0028', '8', '6', '21', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(401, '0028', '8', '12', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(402, '0028', '8', '13', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(403, '0029', '8', '1', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(404, '0029', '8', '4', '7', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(405, '0029', '8', '4', '8', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(406, '0029', '8', '4', '11', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(407, '0029', '8', '5', '12', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(408, '0029', '8', '5', '13', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(409, '0029', '8', '5', '16', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(410, '0029', '8', '6', '17', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(411, '0029', '8', '6', '18', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(412, '0029', '8', '6', '19', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(413, '0029', '8', '6', '20', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(414, '0029', '8', '6', '21', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(415, '0029', '8', '12', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(416, '0029', '8', '13', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(417, '0030', '8', '1', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(418, '0030', '8', '4', '7', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(419, '0030', '8', '4', '8', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(420, '0030', '8', '4', '11', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(421, '0030', '8', '5', '12', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(422, '0030', '8', '5', '13', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(423, '0030', '8', '5', '16', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(424, '0030', '8', '6', '17', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(425, '0030', '8', '6', '18', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(426, '0030', '8', '6', '19', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(427, '0030', '8', '6', '20', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(428, '0030', '8', '6', '21', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(429, '0030', '8', '12', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(430, '0030', '8', '13', '24', '2024-03-01 08:51:41', '2024-03-01 08:51:41'),
(431, '0031', '', '1', '24', '2024-02-29 19:43:50', '2024-02-29 19:43:50'),
(432, '0031', '', '4', '7', '2024-02-29 19:43:50', '2024-02-29 19:43:50'),
(433, '0031', '', '4', '8', '2024-02-29 19:43:50', '2024-02-29 19:43:50'),
(434, '0031', '', '4', '11', '2024-02-29 19:43:50', '2024-02-29 19:43:50'),
(435, '0031', '', '5', '12', '2024-02-29 19:43:50', '2024-02-29 19:43:50'),
(436, '0031', '', '5', '13', '2024-02-29 19:43:50', '2024-02-29 19:43:50'),
(437, '0031', '', '5', '16', '2024-02-29 19:43:50', '2024-02-29 19:43:50'),
(438, '0031', '', '6', '17', '2024-02-29 19:43:50', '2024-02-29 19:43:50'),
(439, '0031', '', '6', '18', '2024-02-29 19:43:50', '2024-02-29 19:43:50'),
(440, '0031', '', '6', '19', '2024-02-29 19:43:50', '2024-02-29 19:43:50'),
(441, '0031', '', '6', '20', '2024-02-29 19:43:50', '2024-02-29 19:43:50'),
(442, '0031', '', '6', '21', '2024-02-29 19:43:50', '2024-02-29 19:43:50'),
(443, '0031', '', '12', '24', '2024-02-29 19:43:50', '2024-02-29 19:43:50'),
(444, '0031', '', '13', '24', '2024-02-29 19:43:50', '2024-02-29 19:43:50'),
(445, '0030', '', '5', '15', '2024-03-26 13:30:46', '2024-03-26 13:30:46'),
(446, '0001', '', '5', '15', '2024-03-26 13:30:46', '2024-03-26 13:30:46'),
(447, '0002', '', '5', '15', '2024-03-26 13:30:46', '2024-03-26 13:30:46'),
(448, '0003', '', '5', '15', '2024-03-26 13:30:46', '2024-03-26 13:30:46'),
(449, '0004', '', '5', '15', '2024-03-26 13:30:46', '2024-03-26 13:30:46'),
(450, '0005', '', '5', '15', '2024-03-26 13:30:46', '2024-03-26 13:30:46'),
(451, '0006', '', '5', '15', '2024-03-26 13:30:46', '2024-03-26 13:30:46'),
(452, '0007', '', '5', '15', '2024-03-26 13:30:46', '2024-03-26 13:30:46'),
(453, '0008', '', '5', '15', '2024-03-26 13:30:46', '2024-03-26 13:30:46'),
(454, '0009', '', '5', '15', '2024-03-26 13:30:46', '2024-03-26 13:30:46'),
(455, '0010', '', '5', '15', '2024-03-26 13:30:46', '2024-03-26 13:30:46'),
(456, '0011', '', '5', '15', '2024-03-26 13:30:46', '2024-03-26 13:30:46'),
(457, '0012', '', '5', '15', '2024-03-26 13:30:46', '2024-03-26 13:30:46'),
(458, '0013', '', '5', '15', '2024-03-26 13:30:46', '2024-03-26 13:30:46'),
(459, '0014', '', '5', '15', '2024-03-26 13:30:46', '2024-03-26 13:30:46'),
(460, '0015', '', '5', '15', '2024-03-26 13:30:46', '2024-03-26 13:30:46'),
(461, '0016', '', '5', '15', '2024-03-26 13:30:46', '2024-03-26 13:30:46'),
(462, '0017', '', '5', '15', '2024-03-26 13:30:46', '2024-03-26 13:30:46'),
(463, '0018', '', '5', '15', '2024-03-26 13:30:46', '2024-03-26 13:30:46'),
(464, '0019', '', '5', '15', '2024-03-26 13:30:46', '2024-03-26 13:30:46'),
(465, '0020', '', '5', '15', '2024-03-26 13:30:46', '2024-03-26 13:30:46'),
(466, '0021', '', '5', '15', '2024-03-26 13:30:46', '2024-03-26 13:30:46'),
(467, '0022', '', '5', '15', '2024-03-26 13:30:46', '2024-03-26 13:30:46'),
(468, '0023', '', '5', '15', '2024-03-26 13:30:46', '2024-03-26 13:30:46'),
(469, '0024', '', '5', '15', '2024-03-26 13:30:46', '2024-03-26 13:30:46'),
(470, '0025', '', '5', '15', '2024-03-26 13:30:46', '2024-03-26 13:30:46'),
(471, '0026', '', '5', '15', '2024-03-26 13:30:46', '2024-03-26 13:30:46'),
(472, '0027', '', '5', '15', '2024-03-26 13:30:46', '2024-03-26 13:30:46'),
(473, '0028', '', '5', '15', '2024-03-26 13:30:46', '2024-03-26 13:30:46'),
(474, '0029', '', '5', '15', '2024-03-26 13:30:46', '2024-03-26 13:30:46'),
(475, '0030', '', '5', '15', '2024-03-26 13:30:46', '2024-03-26 13:30:46');

-- --------------------------------------------------------

--
-- Table structure for table `t_surat_eksternal`
--

CREATE TABLE `t_surat_eksternal` (
  `tse_id` int(11) NOT NULL,
  `tse_nomor` varchar(20) DEFAULT NULL,
  `tse_perihal` varchar(255) NOT NULL,
  `tse_diminta_oleh` varchar(255) NOT NULL,
  `tse_divisi` varchar(5) NOT NULL,
  `tse_status` int(1) NOT NULL,
  `tse_user_id` bigint(20) NOT NULL,
  `tse_date` datetime DEFAULT current_timestamp(),
  `tse_created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `tse_updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `tse_deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `t_surat_eksternal`
--

INSERT INTO `t_surat_eksternal` (`tse_id`, `tse_nomor`, `tse_perihal`, `tse_diminta_oleh`, `tse_divisi`, `tse_status`, `tse_user_id`, `tse_date`, `tse_created_at`, `tse_updated_at`, `tse_deleted_at`) VALUES
(1, '555', 'edit memo', 'lucas felix', '0009', 1, 4, '2024-03-14 11:29:02', '2024-03-14 11:29:02', '2024-03-15 14:40:40', NULL),
(2, '0556', 'memo', 'Faris', '0009', 3, 4, '2024-03-14 11:37:47', '2024-03-14 11:37:47', '2024-03-14 12:42:19', NULL),
(3, '0556', 'a', 'a', '0001', 3, 4, '2024-03-14 12:41:18', '2024-03-14 12:41:18', '2024-03-14 12:42:11', NULL);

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
  `tsi_date` datetime DEFAULT current_timestamp(),
  `tsi_user_id` bigint(20) NOT NULL,
  `tsi_created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `tsi_updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `tsi_deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `t_surat_internal`
--

INSERT INTO `t_surat_internal` (`tsi_id`, `tsi_nomor`, `tsi_perihal`, `tsi_diminta_oleh`, `tsi_divisi`, `tsi_status`, `tsi_date`, `tsi_user_id`, `tsi_created_at`, `tsi_updated_at`, `tsi_deleted_at`) VALUES
(1, '0001', 'edit memo', 'lucas felix', '0009', 2, '2024-03-14 00:00:00', 4, '2024-03-14 11:06:43', '2024-03-14 11:12:55', NULL),
(2, '0002', 'memo', 'lucas', '0009', 1, '2024-03-14 00:00:00', 4, '2024-03-14 11:13:21', '2024-03-14 11:15:14', NULL),
(3, NULL, 'edit memo', 'lucas felix', '0009', 0, '2024-03-14 11:39:55', 4, '2024-03-14 11:39:55', '2024-03-14 11:40:40', '2024-03-14 11:40:40');

-- --------------------------------------------------------

--
-- Table structure for table `t_transaction`
--

CREATE TABLE `t_transaction` (
  `ttr_id` bigint(20) NOT NULL,
  `ttr_no_rekening` varchar(30) NOT NULL,
  `ttr_user_id` varchar(30) NOT NULL,
  `ttr_tujuan` varchar(30) NOT NULL,
  `ttr_nama_pelanggan` varchar(255) NOT NULL,
  `ttr_harga_pokok` bigint(20) NOT NULL,
  `ttr_biaya_admin` bigint(20) NOT NULL,
  `ttr_jumlah` bigint(20) NOT NULL,
  `ttr_no_reff` varchar(30) NOT NULL,
  `ttr_tgl_eksekusi` datetime NOT NULL,
  `ttr_status` varchar(20) DEFAULT NULL,
  `ttr_tgl_transaksi` date DEFAULT NULL,
  `ttr_useride` varchar(15) DEFAULT NULL,
  `ttr_update_dte` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `t_users`
--

CREATE TABLE `t_users` (
  `tu_id` bigint(20) UNSIGNED NOT NULL,
  `tu_password` varchar(255) NOT NULL,
  `tu_nama` varchar(50) NOT NULL,
  `tu_employee_id` varchar(30) NOT NULL,
  `tu_email` varchar(50) NOT NULL,
  `tu_department_id` varchar(5) DEFAULT NULL,
  `tu_kode_cabang` varchar(5) DEFAULT NULL,
  `tu_level` int(11) NOT NULL,
  `tu_status` int(1) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `tu_last_login` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `t_users`
--

INSERT INTO `t_users` (`tu_id`, `tu_password`, `tu_nama`, `tu_employee_id`, `tu_email`, `tu_department_id`, `tu_kode_cabang`, `tu_level`, `tu_status`, `created_at`, `updated_at`, `tu_last_login`) VALUES
(1, '$2y$10$YpVCjOMQNJriib5ahKJYDej2Y.zvw/l5Ndg.gKf3rqnGIFg7qaVAC', 'Admin', '1293', 'superadmin', '0000', '001', 0, 0, '2024-02-15 16:53:56', '2024-04-26 15:01:11', '2024-04-26 15:01:11'),
(2, '$2y$10$p9Scfzegw3ZAK31m.dPE..g/kmwOIKb84plBOw/3XJY0CSp2H6sHW', 'Ridha', '009123', 'RIDHA', '0009', '001', 0, 0, '2024-03-14 10:21:55', '2024-03-14 10:32:40', '2024-03-14 10:32:40'),
(3, '$2y$10$2ov35MfFR66QHsaAPuLUIuJ6.p160lU34d9B1Cln9j4JalEM6MeJq', 'HR Demo', '01902930', 'HR', '0006', '001', 0, 0, '2024-03-14 10:22:54', '2024-03-14 10:22:54', NULL),
(4, '$2y$10$3Mj7.hHjjz73N1S5N/Ciy.KoJKax0T8tg2tWKEajvER.ByJll1.oe', 'Lucas', '01239012', 'LUCAS', '0009', '001', 0, 0, '2024-03-14 10:53:37', '2024-03-26 15:12:05', '2024-03-26 15:12:05'),
(5, '$2y$10$M9UIc6l6BxeL3hA.Cs0D7uTVsd1g9mPMqRj7B45RSI400Dyiwjzhe', 'lukas', '0001', 'LUKAS', '0030', '001', 0, 0, '2024-03-14 13:52:44', '2024-03-14 13:52:44', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `h_t_transaction`
--
ALTER TABLE `h_t_transaction`
  ADD PRIMARY KEY (`htr_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `m_menu`
--
ALTER TABLE `m_menu`
  ADD PRIMARY KEY (`m_id`);

--
-- Indexes for table `m_sub_menu`
--
ALTER TABLE `m_sub_menu`
  ADD PRIMARY KEY (`ms_id`);

--
-- Indexes for table `p_branch`
--
ALTER TABLE `p_branch`
  ADD PRIMARY KEY (`pb_brncd`);

--
-- Indexes for table `p_common`
--
ALTER TABLE `p_common`
  ADD PRIMARY KEY (`pc_fieldcd`);

--
-- Indexes for table `p_common_fraud`
--
ALTER TABLE `p_common_fraud`
  ADD PRIMARY KEY (`pcf_id`);

--
-- Indexes for table `p_fraud_mb`
--
ALTER TABLE `p_fraud_mb`
  ADD PRIMARY KEY (`pf_id`);

--
-- Indexes for table `t_akses`
--
ALTER TABLE `t_akses`
  ADD PRIMARY KEY (`ta_id`);

--
-- Indexes for table `t_aktivitas_nasabah`
--
ALTER TABLE `t_aktivitas_nasabah`
  ADD PRIMARY KEY (`tan_id`);

--
-- Indexes for table `t_core_banking`
--
ALTER TABLE `t_core_banking`
  ADD PRIMARY KEY (`tcb_id`);

--
-- Indexes for table `t_log_peminjam_mobil`
--
ALTER TABLE `t_log_peminjam_mobil`
  ADD PRIMARY KEY (`tlpm_id`);

--
-- Indexes for table `t_log_peminjam_room`
--
ALTER TABLE `t_log_peminjam_room`
  ADD PRIMARY KEY (`tlpr_id`);

--
-- Indexes for table `t_log_surat_eksternal`
--
ALTER TABLE `t_log_surat_eksternal`
  ADD PRIMARY KEY (`tlse_id`);

--
-- Indexes for table `t_log_surat_internal`
--
ALTER TABLE `t_log_surat_internal`
  ADD PRIMARY KEY (`tlsi_id`);

--
-- Indexes for table `t_meeting_room`
--
ALTER TABLE `t_meeting_room`
  ADD PRIMARY KEY (`tmr_id`);

--
-- Indexes for table `t_mobil`
--
ALTER TABLE `t_mobil`
  ADD PRIMARY KEY (`tm_id`);

--
-- Indexes for table `t_mobile_banking`
--
ALTER TABLE `t_mobile_banking`
  ADD PRIMARY KEY (`tmb_id`);

--
-- Indexes for table `t_peminjam_mobil`
--
ALTER TABLE `t_peminjam_mobil`
  ADD PRIMARY KEY (`tpm_id`);

--
-- Indexes for table `t_peminjam_room`
--
ALTER TABLE `t_peminjam_room`
  ADD PRIMARY KEY (`tpr_id`);

--
-- Indexes for table `t_permission`
--
ALTER TABLE `t_permission`
  ADD PRIMARY KEY (`tp_id`);

--
-- Indexes for table `t_surat_eksternal`
--
ALTER TABLE `t_surat_eksternal`
  ADD PRIMARY KEY (`tse_id`);

--
-- Indexes for table `t_surat_internal`
--
ALTER TABLE `t_surat_internal`
  ADD PRIMARY KEY (`tsi_id`);

--
-- Indexes for table `t_transaction`
--
ALTER TABLE `t_transaction`
  ADD PRIMARY KEY (`ttr_id`);

--
-- Indexes for table `t_users`
--
ALTER TABLE `t_users`
  ADD PRIMARY KEY (`tu_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `h_t_transaction`
--
ALTER TABLE `h_t_transaction`
  MODIFY `htr_id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `m_menu`
--
ALTER TABLE `m_menu`
  MODIFY `m_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `m_sub_menu`
--
ALTER TABLE `m_sub_menu`
  MODIFY `ms_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `p_common_fraud`
--
ALTER TABLE `p_common_fraud`
  MODIFY `pcf_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `p_fraud_mb`
--
ALTER TABLE `p_fraud_mb`
  MODIFY `pf_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `t_akses`
--
ALTER TABLE `t_akses`
  MODIFY `ta_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `t_aktivitas_nasabah`
--
ALTER TABLE `t_aktivitas_nasabah`
  MODIFY `tan_id` bigint(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `t_core_banking`
--
ALTER TABLE `t_core_banking`
  MODIFY `tcb_id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `t_log_peminjam_mobil`
--
ALTER TABLE `t_log_peminjam_mobil`
  MODIFY `tlpm_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `t_log_peminjam_room`
--
ALTER TABLE `t_log_peminjam_room`
  MODIFY `tlpr_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `t_log_surat_eksternal`
--
ALTER TABLE `t_log_surat_eksternal`
  MODIFY `tlse_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `t_log_surat_internal`
--
ALTER TABLE `t_log_surat_internal`
  MODIFY `tlsi_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `t_meeting_room`
--
ALTER TABLE `t_meeting_room`
  MODIFY `tmr_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `t_mobil`
--
ALTER TABLE `t_mobil`
  MODIFY `tm_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `t_mobile_banking`
--
ALTER TABLE `t_mobile_banking`
  MODIFY `tmb_id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `t_peminjam_mobil`
--
ALTER TABLE `t_peminjam_mobil`
  MODIFY `tpm_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `t_peminjam_room`
--
ALTER TABLE `t_peminjam_room`
  MODIFY `tpr_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `t_permission`
--
ALTER TABLE `t_permission`
  MODIFY `tp_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=476;

--
-- AUTO_INCREMENT for table `t_surat_eksternal`
--
ALTER TABLE `t_surat_eksternal`
  MODIFY `tse_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `t_surat_internal`
--
ALTER TABLE `t_surat_internal`
  MODIFY `tsi_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `t_transaction`
--
ALTER TABLE `t_transaction`
  MODIFY `ttr_id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `t_users`
--
ALTER TABLE `t_users`
  MODIFY `tu_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

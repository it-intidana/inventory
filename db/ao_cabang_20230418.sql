-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 18, 2023 at 03:59 PM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 7.4.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ibi-2`
--

-- --------------------------------------------------------

--
-- Table structure for table `ao_cabang`
--

CREATE TABLE `ao_cabang` (
  `ac_id` bigint(20) UNSIGNED NOT NULL,
  `ac_kode_cabang` varchar(5) NOT NULL,
  `ac_employee_id` varchar(30) NOT NULL,
  `ac_nama_ao` varchar(125) NOT NULL,
  `ac_businesscd` varchar(3) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `ac_delete_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `ao_cabang`
--

INSERT INTO `ao_cabang` (`ac_id`, `ac_kode_cabang`, `ac_employee_id`, `ac_nama_ao`, `ac_businesscd`, `created_at`, `updated_at`, `ac_delete_at`) VALUES
(1, '001', '1465-0414', 'Dede Herdiyana', 'K', '2023-04-06 12:42:20', '2023-04-10 09:50:49', NULL),
(2, '001_1', '2390-0121', 'Cahya Raynaldo', 'S', '2023-04-06 12:42:21', NULL, NULL),
(3, '001', '1242-0613', 'Ade Irma Suryani', 'K', '2023-04-06 12:42:21', NULL, NULL),
(4, '002', '1854-0116', 'Mohamad Irama Hadi', 'K', '2023-04-06 12:42:21', NULL, NULL),
(5, '001', '2284-0619', 'Endang Purwaningsih', 'K', '2023-04-06 12:42:21', NULL, NULL),
(6, '007', '2360-0820', 'Sally Nataleo', 'K', '2023-04-06 12:42:21', NULL, NULL),
(7, '001', '2173-0618', 'Reny Sumiati', 'K', '2023-04-06 12:42:21', NULL, NULL),
(8, '007', '2361-0820', 'Yoan Eka setiasari', 'K', '2023-04-06 12:42:21', NULL, NULL),
(9, '002', '2019-0317', 'Zainal', 'K', '2023-04-06 12:42:21', NULL, NULL),
(10, '002', '2164-0418', 'Hendra Hermawan', 'K', '2023-04-06 12:42:21', NULL, NULL),
(11, '002', '2183-0718', 'Suryaningsih', 'K', '2023-04-06 12:42:21', NULL, NULL),
(12, '002', '2418-0721', 'Feri Suheri Harta sasmita', 'K', '2023-04-06 12:42:21', NULL, NULL),
(13, '004', '1015-1012', 'Cip Hartono', 'K', '2023-04-06 12:42:21', NULL, NULL),
(14, '004', '2051-0717', 'Maryati', 'K', '2023-04-06 12:42:21', NULL, NULL),
(15, '002', '1761-0815', 'Syarif Lukman Hakim', 'K', '2023-04-06 12:42:21', NULL, NULL),
(16, '004', '2213-1018', 'Grandy W Tehusalawany', 'K', '2023-04-06 12:42:21', NULL, NULL),
(17, '003', '1244-0613', 'Yonky Yolando', 'K', '2023-04-06 12:42:21', NULL, NULL),
(18, '003', '1782-0915', 'Irwan Hardiyana', 'K', '2023-04-06 12:42:21', NULL, NULL),
(19, '003', '2041-0517', 'Ardiansyach Gobel', 'K', '2023-04-06 12:42:21', NULL, NULL),
(20, '003', '1729-0615', 'Johon Kepler Lumbantoruan', 'K', '2023-04-06 12:42:21', NULL, NULL),
(21, '003', '1762-0815', 'Bina Maruli Nababan', 'K', '2023-04-06 12:42:21', NULL, NULL),
(22, '003', '2034-0417', 'Pramono Nurseptyo Aji', 'K', '2023-04-06 12:42:21', NULL, NULL),
(23, '003', '2227-1218', 'Aris Santoso', 'K', '2023-04-06 12:42:21', NULL, NULL),
(24, '003', '2310-0819', 'Djoko Iman Santoso', 'K', '2023-04-06 12:42:21', NULL, NULL),
(25, '003', '2392-0221', 'Tommy Saputra', 'K', '2023-04-06 12:42:21', NULL, NULL),
(26, '003', '1209-0413', 'Teguh Daryono', 'K', '2023-04-06 12:42:21', NULL, NULL),
(27, '003', '2054-0717', 'Ariston Sigiro', 'K', '2023-04-06 12:42:21', NULL, NULL),
(28, '003', '2391-0221', 'Sarwo Edi wibowo', 'K', '2023-04-06 12:42:21', NULL, NULL),
(29, '003', '1892-0316', 'Ujang Abdulrahman', 'K', '2023-04-06 12:42:21', NULL, NULL),
(30, '005', '847-0112', 'Doresqi', 'K', '2023-04-06 12:42:21', NULL, NULL),
(31, '004', '631-0910', 'ahmad gunawan', 'K', '2023-04-06 12:42:21', NULL, NULL),
(32, '004', '1152-0113', 'Sohari', 'K', '2023-04-06 12:42:21', NULL, NULL),
(33, '004', '590-0510', 'Awan Suharyo', 'K', '2023-04-06 12:42:21', NULL, NULL),
(34, '004', '2002-0217', 'Eko Darmawan', 'K', '2023-04-06 12:42:21', NULL, NULL),
(35, '004', '1537-0814', 'Febri Ferdiansyah', 'K', '2023-04-06 12:42:21', NULL, NULL),
(36, '004', '1825-1015', 'Rizki Agung', 'K', '2023-04-06 12:42:21', NULL, NULL),
(37, '004', '1143-0113', 'Denny Wijaya', 'K', '2023-04-06 12:42:21', NULL, NULL),
(38, '004', '1089-1212', 'Amjani', 'K', '2023-04-06 12:42:21', NULL, NULL),
(39, '002', '1981-1216', 'Haris Maulana', 'K', '2023-04-06 12:42:21', NULL, NULL),
(40, '004_1', '1496-0614', 'Yayat Maryatno', 'K', '2023-04-06 12:42:21', NULL, NULL),
(41, '004_1', '1525-0814', 'Silvia Maya Rahmida', 'K', '2023-04-06 12:42:21', NULL, NULL),
(42, '004_1', '2194-0818', 'Onasis Teguh Sagala', 'K', '2023-04-06 12:42:21', NULL, NULL),
(43, '002_1', '2147-0318', 'Rheza Soerjadi', 'K', '2023-04-06 12:42:21', NULL, NULL),
(44, '005', '1760-0815', 'Sri Murti', 'K', '2023-04-06 12:42:22', NULL, NULL),
(45, '005', '2308-0819', 'Fajar Maesaputra', 'K', '2023-04-06 12:42:22', NULL, NULL),
(46, '005', '1619-0115', 'Reza Firdaus', 'K', '2023-04-06 12:42:22', NULL, NULL),
(47, '006', '1471-0514', 'Nurjaman', 'K', '2023-04-06 12:42:22', NULL, NULL),
(48, '006', '1431-0314', 'Asnawi', 'K', '2023-04-06 12:42:22', NULL, NULL),
(49, '001_1', '2326-0418', 'Rudi', 'S', '2023-04-06 12:42:22', '2023-04-10 17:07:47', NULL),
(50, '001', '2318-1019', 'Meisyah', 'K', '2023-04-06 12:42:22', NULL, NULL),
(51, '007', '2387-0121', 'Paskalis Maria', 'K', '2023-04-06 12:42:22', NULL, NULL),
(52, '008', '398-0609', 'Nurul Hilal', 'K', '2023-04-06 12:42:22', NULL, NULL),
(53, '008', '2405-0321', 'Saprizal', 'K', '2023-04-06 12:42:22', NULL, NULL),
(54, '008', '2411-0521', 'Rizky Raditya', 'K', '2023-04-06 12:42:22', NULL, NULL),
(55, '008', '2412-0521', 'Halasson Trianto Sitinjak', 'K', '2023-04-06 12:42:22', NULL, NULL),
(56, '002', '1939-0916', 'Agus Salim', 'K', '2023-04-06 12:42:22', NULL, NULL),
(57, '002', '2179-0718', 'Tri Purwanto', 'K', '2023-04-06 12:42:22', NULL, NULL),
(58, '003', '1949-1016', 'Septiyanto', 'K', '2023-04-06 12:42:22', NULL, NULL),
(59, '003', '2417-0621', 'Taufik Qurohman', 'K', '2023-04-06 12:42:22', NULL, NULL),
(60, '004_1', '2414-0521', 'Devantri', 'K', '2023-04-06 12:42:22', NULL, NULL),
(61, '004_1', '2415-0521', 'Anggit Purba wasiso', 'K', '2023-04-06 12:42:22', NULL, NULL),
(62, '001_2', '1787-0915', 'Bonaventura Nandita Satya Adhi', 'S', '2023-04-06 12:42:22', NULL, NULL),
(63, '003', '2434-1121', 'Purwono', 'K', '2023-04-06 12:42:22', NULL, NULL),
(64, '003', '2441-1221', 'Muhammad Ikbal Djalaludin', 'K', '2023-04-06 12:42:22', NULL, NULL),
(65, '008', '2438-1121', 'Rahmawati', 'K', '2023-04-06 12:42:22', NULL, NULL),
(66, '006', '2439-1121', 'Arief Fahmi', 'K', '2023-04-06 12:42:22', NULL, NULL),
(67, '007', '2446-1221', 'Linda Yuliana Tan', 'K', '2023-04-06 12:42:22', NULL, NULL),
(68, '003', '2444-1221', 'Ari Susilo', 'K', '2023-04-06 12:42:22', NULL, NULL),
(69, '006', '2451-0122', 'Muhammad Saka Jumena Handan', 'K', '2023-04-06 12:42:22', NULL, NULL),
(70, '004_1', '2468-0422', 'Achmad Mumin', 'K', '2023-04-06 12:42:22', NULL, NULL),
(71, '001_2', '2469-0422', 'Jerry', 'S', '2023-04-06 12:42:22', NULL, NULL),
(72, '001_3', '2474-0522', 'Ris Adiyanto Kurniawan', 'S', '2023-04-06 12:42:22', NULL, NULL),
(73, '001_3', '2479-0522', 'Novis Mediansyah', 'S', '2023-04-06 12:42:22', NULL, NULL),
(74, '001', '2488-0622', 'Armed Buyung Nawawi', 'K', '2023-04-06 12:42:22', NULL, NULL),
(75, '005', '2489-0622', 'Haikin Rahmat', 'K', '2023-04-06 12:42:22', NULL, NULL),
(76, '003', '2492-0622', 'Muslih', 'K', '2023-04-06 12:42:22', NULL, NULL),
(77, '005', '2496-0722', 'Bimo Sekti Wibowo', 'K', '2023-04-06 12:42:22', NULL, NULL),
(78, '007', '2502-0822', 'Catherine', 'K', '2023-04-06 12:42:22', NULL, NULL),
(79, '001_3', '2504-0822', 'H Yarri Septa Priyari S.I.P', 'S', '2023-04-06 12:42:22', NULL, NULL),
(80, '001_3', '2506-0922', 'Melani Puspasari', 'S', '2023-04-06 12:42:22', NULL, NULL),
(81, '001_2', '2507-0922', 'Patricia Cheryl Prawiro', 'S', '2023-04-06 12:42:22', NULL, NULL),
(82, '001', '2508-0922', 'Johan Bagus Danianta', 'K', '2023-04-06 12:42:22', NULL, NULL),
(83, '001_3', '2509-0922', 'Jefron Maruhum Silaen', 'S', '2023-04-06 12:42:22', NULL, NULL),
(84, '007', '2512-0922', 'Roosmiati', 'K', '2023-04-06 12:42:22', NULL, NULL),
(85, '001_2', '2526-0123', 'Petrus Murano', 'S', '2023-04-06 12:42:22', NULL, NULL),
(86, '001', '2528-0123', 'Ruddy Branianda', 'K', '2023-04-06 12:42:22', NULL, NULL),
(87, '007', '2529-0123', 'Nita', 'K', '2023-04-06 12:42:22', NULL, NULL),
(88, '006', '2530-0123', 'Nunu Nurdiansyah', 'K', '2023-04-06 12:42:22', NULL, NULL),
(89, '001_3', '2534-0223', 'Bungaran Situmorang', 'S', '2023-04-06 12:42:22', NULL, NULL),
(90, '001_3', '2541-0323', 'Eduard', 'S', '2023-04-06 12:42:22', NULL, NULL),
(91, '001_5', '2542-0323', 'Oktafanedi', 'S', '2023-04-06 12:42:22', NULL, NULL),
(92, '002_1', '2543-0323', 'Nanang Andrian', 'K', '2023-04-06 12:42:22', NULL, NULL),
(93, '007_1', '2547-0323', 'Hendra Hadi', 'S', '2023-04-06 12:42:22', NULL, NULL),
(94, '007_1', '2548-0323', 'Hendriyanto Wijaya', 'S', '2023-04-06 12:42:22', NULL, NULL),
(95, '007_1', '2546-0323', 'Purbasari Tjakra', 'S', '2023-04-06 12:42:22', NULL, NULL),
(96, '002_1', '2544-0323', 'Dony Boy', 'K', '2023-04-06 12:42:22', NULL, NULL),
(97, '001_3', '2549-0323', 'Fahrurozi', 'S', '2023-04-06 12:42:22', NULL, NULL),
(98, '006', '2551-0323', 'Agung Joyo Waskito', 'K', '2023-04-06 12:42:22', NULL, NULL),
(99, '004', '2552-0323', 'Yulizar Chaerurachman', 'K', '2023-04-06 12:42:22', NULL, NULL),
(100, '001_3', '2553-0323', 'Zulfa Hardana', 'S', '2023-04-06 12:42:22', NULL, NULL),
(101, '007_1', '2556-0323', 'Prima Hartanto', 'S', '2023-04-06 12:42:22', NULL, NULL),
(102, '008', '2557-0323', 'Raymond Simanjuntak', 'K', '2023-04-06 12:42:22', NULL, NULL),
(103, '005', '2558-0423', 'Daulat Nababan', 'K', '2023-04-06 12:42:22', NULL, NULL),
(104, '001_4', '2561-0423', 'Harri', 'S', '2023-04-06 12:42:22', NULL, NULL),
(105, '007_4', '2560-0423', 'Lucyana Suryapranata', 'S', '2023-04-06 12:42:22', NULL, NULL),
(106, '007_4', '2559-0423', 'Liliana Lukman', 'S', '2023-04-06 12:42:22', NULL, NULL),
(107, '002_1', '976-0912', 'Astria Rosliana Dewi', 'K', '2023-04-18 15:38:36', NULL, NULL),
(108, '002_1', '2543-0323', 'Nanang Andrian', 'K', '2023-04-18 15:38:36', NULL, NULL),
(109, '002_1', '2544-0323', 'Dony Boy', 'K', '2023-04-18 15:38:36', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ao_cabang`
--
ALTER TABLE `ao_cabang`
  ADD PRIMARY KEY (`ac_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ao_cabang`
--
ALTER TABLE `ao_cabang`
  MODIFY `ac_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=110;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

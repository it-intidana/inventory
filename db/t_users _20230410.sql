-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 13, 2023 at 08:17 AM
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
-- Table structure for table `t_users`
--

CREATE TABLE `t_users` (
  `tu_id` bigint(20) UNSIGNED NOT NULL,
  `tu_nama` varchar(50) NOT NULL,
  `tu_employee_id` varchar(30) NOT NULL,
  `tu_email` varchar(50) NOT NULL,
  `tu_password` varchar(255) NOT NULL,
  `tu_department_id` varchar(5) DEFAULT NULL,
  `tu_kode_cabang` varchar(5) DEFAULT NULL,
  `tu_last_login` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `t_users`
--

INSERT INTO `t_users` (`tu_id`, `tu_nama`, `tu_employee_id`, `tu_email`, `tu_password`, `tu_department_id`, `tu_kode_cabang`, `tu_last_login`, `created_at`, `updated_at`) VALUES
(1, 'Admin IT', '0000-0000', 'admin@mail.com', '$2y$10$XS8cjsEzdZqsajqEil5ikeyrXcf3ePI35pD3Vs8Ejmguofw78C2xu', '0000', '001', '2023-04-12 15:12:51', '2023-03-20 14:26:25', '2023-04-12 15:12:51'),
(2, 'AO', '0000-0001', 'ridha@mail.com', '$2y$10$CYJrOq8o7Rok3edqRV7PyO/4LgbGjbQzrX1K7/C82wIeq1cEeM6Km', '0013', '002', '2023-04-12 14:58:40', '2023-03-20 14:40:12', '2023-04-12 14:58:40');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `t_users`
--
ALTER TABLE `t_users`
  ADD PRIMARY KEY (`tu_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `t_users`
--
ALTER TABLE `t_users`
  MODIFY `tu_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

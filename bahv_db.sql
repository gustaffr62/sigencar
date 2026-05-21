-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 25, 2026 at 12:35 PM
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
-- Database: `bahv_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `fktp`
--

CREATE TABLE `fktp` (
  `id` int(11) UNSIGNED NOT NULL,
  `nama_fktp` varchar(255) NOT NULL,
  `kepala_fktp` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fktp`
--

INSERT INTO `fktp` (`id`, `nama_fktp`, `kepala_fktp`, `created_at`, `updated_at`) VALUES
(3, 'Klinik BMC', 'Kholilah Al Qash, STr.Keb', NULL, NULL),
(4, 'Klinik Cahaya Kebagusan', 'dra. Syamsiah Yunus', NULL, NULL),
(5, 'Klinik Cahaya Murni', 'dra. Syamsiah Yunus', NULL, NULL),
(6, 'Klinik Dakota Lakespa Saryanto ', 'dr. Noviana Rustyandari', NULL, NULL),
(7, 'Klinik Dokter Dewy', 'dr. Dewy Mismarita M. MKM', NULL, NULL),
(8, 'Klinik Fakhira ', 'Dr. Wahyu Laksono', NULL, NULL),
(9, 'Klinik Fakhira Al Barkah', 'dr. Fajriah Suliestyoreni, MARS', NULL, NULL),
(10, 'Klinik Fakhira Kebon Baru', 'dr. Fajriah Suliestyoreni, MARS', NULL, NULL),
(11, 'Klinik Kimia Farma Keb. Lama', 'Bambang Yuniarto', NULL, NULL),
(12, 'Klinik Nouvelle', 'dr. Dewi Triana', NULL, NULL),
(13, 'Klinik Opheni', 'dr. Prizan Keni Idris', NULL, NULL),
(14, 'Klinik Permata Medika', 'dr. Pungki Widyawan Wibowo', NULL, NULL),
(15, 'Klinik PISO MEDIKA', 'dr. Elma Einar', NULL, NULL),
(16, 'Klinik Pratama RI ARAS', 'dr. Seri Anni Nasution', NULL, NULL),
(17, 'Klinik Restu Ibu', 'Marsuci Farida', NULL, NULL),
(18, 'Klinik RHC', 'Dewi Setyowati', NULL, NULL),
(19, 'Klinik Salamat', 'dr. Mailani Salfiyanti', NULL, NULL),
(20, 'Klinik Sibroh Malisi', 'drg. Indah Lailatul Azizah', NULL, NULL),
(21, 'Puskesmas Cilandak', 'Sunersi Handayani, SKM, M.K.M', NULL, NULL),
(22, 'Puskesmas Kebayoran Lama', 'dr.Santayana, MPH', NULL, NULL),
(23, 'Puskesmas Kecamatan Kebayoran Baru', 'dr. Tresia Arthati, MPH', NULL, NULL),
(24, 'Puskesmas Mampang Prapatan', 'dr. Sri Lenita, M.A.R.S', NULL, NULL),
(25, 'Puskesmas Pesanggrahan', 'dr. Sri Rejeki Amelia, MARS', NULL, NULL),
(26, 'Puskesmas Setiabudi', 'dr. Tresia Arthati, MPH', NULL, NULL),
(27, 'Puskesmas Tebet', 'dr. Tresia Arthati, MPH', NULL, NULL),
(28, 'Klinik Cahaya Madani', 'dr. Mas’ud, MM.,AAK', '2026-01-25 11:27:50', '2026-01-25 11:27:50'),
(29, 'Puskesmas Pasar Minggu', 'drg. Ma\'mun', '2026-01-25 11:28:23', '2026-01-25 11:28:23');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2026-01-24-000001', 'App\\Database\\Migrations\\CreateFktpTable', 'default', 'App', 1769245165, 1),
(2, '2026-01-24-000002', 'App\\Database\\Migrations\\CreateUsersTable', 'default', 'App', 1769247928, 2);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `last_login` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama`, `is_active`, `last_login`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$10$q2aaDkXPf4UDLRXR3dA5tOJGOShC7xR/u.voyGEvgJN3JbsyH9sta', 'Administrator', 1, NULL, '2026-01-24 09:45:28', '2026-01-24 09:45:28');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `fktp`
--
ALTER TABLE `fktp`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `fktp`
--
ALTER TABLE `fktp`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

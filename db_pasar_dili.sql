-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 09, 2026 at 07:51 AM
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
-- Database: `db_pasar_dili`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `nama`, `created_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', '2026-04-14 15:02:36');

-- --------------------------------------------------------

--
-- Table structure for table `kontak_mensajen`
--

CREATE TABLE `kontak_mensajen` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subjek` varchar(200) NOT NULL,
  `pesan` text NOT NULL,
  `dibaca` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kontak_mensajen`
--

INSERT INTO `kontak_mensajen` (`id`, `nama`, `email`, `subjek`, `pesan`, `dibaca`, `created_at`) VALUES
(1, 'Francisco Sarmento', 'akitudoutel24@gmail.com', 'Seguransa', 'Seguransa Sistema', 1, '2026-06-01 11:18:20');

-- --------------------------------------------------------

--
-- Table structure for table `pasar`
--

CREATE TABLE `pasar` (
  `id` int(11) NOT NULL,
  `nama_pasar` varchar(100) NOT NULL,
  `jenis` enum('tradisional','modern') NOT NULL DEFAULT 'tradisional',
  `alamat` text NOT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `jam_buka` varchar(50) DEFAULT '06:00 - 18:00',
  `deskripsi` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pasar`
--

INSERT INTO `pasar` (`id`, `nama_pasar`, `jenis`, `alamat`, `latitude`, `longitude`, `jam_buka`, `deskripsi`, `foto`, `created_at`, `updated_at`) VALUES
(7, 'Tais Market', 'tradisional', 'Colmera', -8.5550200, 125.5700700, '06:00 - 18:00', '', '1780313051_6a1d6bdb9d618.png', '2026-04-14 16:26:11', '2026-06-01 11:24:11'),
(8, 'Mercado Manleuana', 'tradisional', 'Comoro', -8.5708700, 125.5354800, '06:00 - 18:00', '', '1777006838_69eaf8f617fff.jpeg', '2026-04-14 16:29:46', '2026-04-24 05:00:38'),
(9, 'Taibesi Market', 'tradisional', 'Taibesi', -8.5659200, 125.5934000, '06:00 - 18:00', '', '1780313896_6a1d6f28c6b30.jpg', '2026-04-14 16:32:13', '2026-06-01 11:38:16'),
(10, 'Merkadu Comoro', 'tradisional', 'Comoro', -8.5528000, 125.5479900, '06:00 - 18:00', '', '1777006877_69eaf91d74165.jpg', '2026-04-14 16:42:46', '2026-04-24 05:01:17'),
(11, 'Merkadu Lases(Camea)', 'tradisional', 'Camea', -8.5681100, 125.6156400, '06:00 - 18:00', '', '1777006892_69eaf92ca5ba5.jpg', '2026-04-14 17:06:41', '2026-04-24 05:01:32'),
(12, 'Mercado Becora', 'tradisional', 'Becora', -8.5589600, 125.5975300, '06:00 - 18:30', '', '1776688050_69e61bb21945c.png', '2026-04-14 17:07:53', '2026-05-12 07:37:15'),
(13, 'Merkadu Bairro-Pite', 'tradisional', 'Bairro-Pite', -8.5619300, 125.5610700, '06:00 - 18:00', '', '1777006864_69eaf910c64bc.jpg', '2026-04-14 17:20:58', '2026-04-24 05:01:04'),
(14, 'Timor Plaza', 'modern', 'Timor Plaza', -8.5531858, 125.5415433, '06:00 - 18:00', '', '1780894029_6a26494db260b.jpg', '2026-06-08 04:33:08', '2026-06-08 04:47:09'),
(15, 'Golgota Mall', 'modern', 'Comoro', -8.5548344, 125.5201317, '06:00 - 18:00', '', '1780893553_6a264771653c2.jpeg', '2026-06-08 04:39:13', '2026-06-08 04:40:24'),
(16, 'Pateo', 'tradisional', 'Pateo (supermarket and restaurant)', -8.5551809, 125.5756339, '06:00 - 18:00', '', '1780893778_6a264852b8e31.jpeg', '2026-06-08 04:42:58', '2026-06-08 04:42:58'),
(17, 'Colmera Shopping Center', 'modern', 'Colmera Shopping Center', -8.5555194, 125.5712392, '06:00 - 18:00', '', '1780893988_6a2649244a561.jpeg', '2026-06-08 04:46:28', '2026-06-08 04:46:28');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `kontak_mensajen`
--
ALTER TABLE `kontak_mensajen`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pasar`
--
ALTER TABLE `pasar`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `kontak_mensajen`
--
ALTER TABLE `kontak_mensajen`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pasar`
--
ALTER TABLE `pasar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

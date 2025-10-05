-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:8889
-- Generation Time: Oct 05, 2025 at 05:20 AM
-- Server version: 8.0.40
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_spk_jurusan`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int NOT NULL,
  `username` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `nama_lengkap` varchar(150) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `username`, `password`, `nama_lengkap`) VALUES
(1, 'admin', 'admin123', 'Administrator');

-- --------------------------------------------------------

--
-- Table structure for table `jurusan`
--

CREATE TABLE `jurusan` (
  `id_jurusan` int NOT NULL,
  `nama_jurusan` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `fakultas` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_general_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jurusan`
--

INSERT INTO `jurusan` (`id_jurusan`, `nama_jurusan`, `fakultas`, `deskripsi`) VALUES
(1, 'Pendidikan Bahasa dan Sastra Indonesia', 'Fakultas Keguruan dan Ilmu Pendidikan', NULL),
(2, 'Pendidikan Guru Sekolah Dasar', 'Fakultas Keguruan dan Ilmu Pendidikan', NULL),
(3, 'Akuntansi', 'Fakultas Ekonomi dan Bisnis', NULL),
(4, 'Manajemen', 'Fakultas Ekonomi dan Bisnis', NULL),
(5, 'Teknik Informatika', 'Fakultas Teknik', NULL),
(6, 'Teknik Sipil', 'Fakultas Teknik', NULL),
(7, 'Farmasi', 'Fakultas Ilmu Kesehatan', NULL),
(8, 'Agribisnis', 'Fakultas Pertanian', NULL),
(9, 'Agroteknologi', 'Fakultas Pertanian', NULL),
(10, 'Peternakan', 'Fakultas Pertanian', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `kriteria`
--

CREATE TABLE `kriteria` (
  `id_kriteria` int NOT NULL,
  `kode_kriteria` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `nama_kriteria` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `tipe` enum('benefit','cost') COLLATE utf8mb4_general_ci NOT NULL,
  `keterangan` text COLLATE utf8mb4_general_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kriteria`
--

INSERT INTO `kriteria` (`id_kriteria`, `kode_kriteria`, `nama_kriteria`, `tipe`, `keterangan`) VALUES
(14, 'C1', 'Prospek Karir', 'benefit', NULL),
(15, 'C2', 'Kebutuhan Biaya Tambahan', 'cost', NULL),
(16, 'C3', 'Tingkat Persaingan Masuk', 'cost', NULL),
(17, 'C4', 'Kecocokan Nilai Akademik', 'benefit', NULL),
(21, 'C5', 'Kecocokan Minat Analitis & Teknis', 'benefit', NULL),
(22, 'C6', 'Kecocokan Minat Sosial & Kreatif', 'benefit', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `mapel_jurusan`
--

CREATE TABLE `mapel_jurusan` (
  `id_mapel_jurusan` int NOT NULL,
  `id_jurusan` int NOT NULL,
  `nama_mapel` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `bobot_mapel` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mapel_jurusan`
--

INSERT INTO `mapel_jurusan` (`id_mapel_jurusan`, `id_jurusan`, `nama_mapel`, `bobot_mapel`) VALUES
(1, 1, 'bahasa_inggris', 100),
(2, 2, 'matematika', 50),
(3, 2, 'bahasa_inggris', 50),
(4, 3, 'ekonomi', 60),
(5, 3, 'matematika', 40),
(6, 4, 'ekonomi', 60),
(7, 4, 'matematika', 40),
(8, 5, 'matematika', 60),
(9, 5, 'fisika', 20),
(10, 5, 'bahasa_inggris', 20),
(11, 6, 'matematika', 50),
(12, 6, 'fisika', 50),
(13, 7, 'matematika', 50),
(14, 7, 'fisika', 50),
(15, 8, 'ekonomi', 50),
(16, 8, 'matematika', 50),
(17, 9, 'fisika', 50),
(18, 9, 'matematika', 50),
(19, 10, 'fisika', 40),
(20, 10, 'matematika', 60);

-- --------------------------------------------------------

--
-- Table structure for table `nilai_matriks`
--

CREATE TABLE `nilai_matriks` (
  `id_nilai` int NOT NULL,
  `id_jurusan` int NOT NULL,
  `id_kriteria` int NOT NULL,
  `nilai` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nilai_matriks`
--

INSERT INTO `nilai_matriks` (`id_nilai`, `id_jurusan`, `id_kriteria`, `nilai`) VALUES
(93, 1, 14, 85),
(94, 1, 15, 1),
(95, 1, 16, 30),
(96, 1, 21, 60),
(97, 1, 22, 90),
(98, 2, 14, 90),
(99, 2, 15, 1),
(100, 2, 16, 55),
(101, 2, 21, 70),
(102, 2, 22, 85),
(103, 3, 14, 94),
(104, 3, 15, 1),
(105, 3, 16, 60),
(106, 3, 21, 98),
(107, 3, 22, 65),
(108, 4, 14, 92),
(109, 4, 15, 1),
(110, 4, 16, 55),
(111, 4, 21, 75),
(112, 4, 22, 85),
(113, 5, 14, 95),
(114, 5, 15, 3),
(115, 5, 16, 50),
(116, 5, 21, 98),
(117, 5, 22, 45),
(118, 6, 14, 90),
(119, 6, 15, 4),
(120, 6, 16, 40),
(121, 6, 21, 95),
(122, 6, 22, 50),
(123, 7, 14, 96),
(124, 7, 15, 5),
(125, 7, 16, 65),
(126, 7, 21, 99),
(127, 7, 22, 30),
(128, 8, 14, 88),
(129, 8, 15, 3),
(130, 8, 16, 35),
(131, 8, 21, 80),
(132, 8, 22, 70),
(133, 9, 14, 87),
(134, 9, 15, 4),
(135, 9, 16, 30),
(136, 9, 21, 90),
(137, 9, 22, 40),
(138, 10, 14, 86),
(139, 10, 15, 4),
(140, 10, 16, 28),
(141, 10, 21, 85),
(142, 10, 22, 40);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `jurusan`
--
ALTER TABLE `jurusan`
  ADD PRIMARY KEY (`id_jurusan`);

--
-- Indexes for table `kriteria`
--
ALTER TABLE `kriteria`
  ADD PRIMARY KEY (`id_kriteria`),
  ADD UNIQUE KEY `kode_kriteria` (`kode_kriteria`);

--
-- Indexes for table `mapel_jurusan`
--
ALTER TABLE `mapel_jurusan`
  ADD PRIMARY KEY (`id_mapel_jurusan`),
  ADD KEY `id_jurusan` (`id_jurusan`);

--
-- Indexes for table `nilai_matriks`
--
ALTER TABLE `nilai_matriks`
  ADD PRIMARY KEY (`id_nilai`),
  ADD UNIQUE KEY `idx_jurusan_kriteria` (`id_jurusan`,`id_kriteria`),
  ADD KEY `id_jurusan` (`id_jurusan`),
  ADD KEY `id_kriteria` (`id_kriteria`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `jurusan`
--
ALTER TABLE `jurusan`
  MODIFY `id_jurusan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `kriteria`
--
ALTER TABLE `kriteria`
  MODIFY `id_kriteria` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `mapel_jurusan`
--
ALTER TABLE `mapel_jurusan`
  MODIFY `id_mapel_jurusan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `nilai_matriks`
--
ALTER TABLE `nilai_matriks`
  MODIFY `id_nilai` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=143;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `mapel_jurusan`
--
ALTER TABLE `mapel_jurusan`
  ADD CONSTRAINT `mapel_jurusan_ibfk_1` FOREIGN KEY (`id_jurusan`) REFERENCES `jurusan` (`id_jurusan`) ON DELETE CASCADE;

--
-- Constraints for table `nilai_matriks`
--
ALTER TABLE `nilai_matriks`
  ADD CONSTRAINT `nilai_matriks_ibfk_1` FOREIGN KEY (`id_jurusan`) REFERENCES `jurusan` (`id_jurusan`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `nilai_matriks_ibfk_2` FOREIGN KEY (`id_kriteria`) REFERENCES `kriteria` (`id_kriteria`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

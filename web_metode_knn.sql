-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 17, 2024 at 04:04 PM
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
-- Database: `web_metode_knn`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_akun`
--

CREATE TABLE `tbl_akun` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_akun`
--

INSERT INTO `tbl_akun` (`id`, `name`, `email`, `password`) VALUES
(2, 'putri iqlima', 'putri@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_alternatif`
--

CREATE TABLE `tbl_alternatif` (
  `kode_alternatif` int(11) NOT NULL,
  `kode_training` varchar(20) NOT NULL,
  `nama_lengkap` varchar(50) NOT NULL,
  `kategori` varchar(30) NOT NULL,
  `distance` double NOT NULL,
  `ranking` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_alternatif`
--

INSERT INTO `tbl_alternatif` (`kode_alternatif`, `kode_training`, `nama_lengkap`, `kategori`, `distance`, `ranking`) VALUES
(1, '1', 'Putri Iqlima', 'Risiko Maag', 2.2360679774998, ''),
(2, '2', 'Fauzan Akbar Arvisyah', 'Risiko Maag', 2, ''),
(3, '3', 'Cut siti Rohana', 'Risiko Maag', 3, ''),
(4, '4', 'Aulia Fitri', 'Risiko Maag', 2.4494897427832, ''),
(5, '5', 'M. Ridzky anugrah Hrp', 'Risiko Maag', 4.1231056256177, ''),
(6, '6', 'Rosita Saputri', 'Risiko Maag', 3.3166247903554, ''),
(7, '7', 'Rikarni', 'Risiko Maag', 1, ''),
(8, '8', 'Alwi Hasyimi', 'Risiko Maag', 4.5825756949558, ''),
(9, '9', 'juwita saharani', 'Risiko Maag', 2.4494897427832, ''),
(10, '10', 'Nurul Anita', 'Risiko Maag', 3.1622776601684, ''),
(11, '11', 'Dwi Nur Zaina Suarifa', 'Risiko Maag', 3.7416573867739, ''),
(12, '12', 'Nazira Thahira', 'Risiko Maag', 2, ''),
(13, '13', 'Ulya Liana', 'Risiko Maag', 2.2360679774998, ''),
(14, '14', 'Arda', 'Risiko Maag', 5.0990195135928, ''),
(15, '15', 'afzani alysia sahri', 'Risiko Maag', 3.7416573867739, ''),
(16, '16', 'Lisda Khairani', 'Risiko Maag', 2.6457513110646, ''),
(17, '17', 'Tjut siti hajar', 'Risiko Maag', 5.8309518948453, ''),
(18, '18', 'serli defrianti', 'Risiko Maag', 2.4494897427832, ''),
(19, '19', 'Nadia Aristha Manday', 'Risiko Maag', 3.3166247903554, ''),
(20, '20', 'Siti Ikhlisa Azzahwa', 'Risiko Maag', 5.4772255750517, ''),
(21, '21', 'Nadila septia putri nasution', 'Tidak Beresiko', 5, ''),
(22, '22', 'Rhoma rajani Saragih', 'Risiko Maag', 2.8284271247462, ''),
(23, '23', 'nisa', 'Tidak Beresiko', 5.3851648071345, ''),
(24, '24', 'Sri Puja Dewi Simbolon', 'Risiko Maag', 2, ''),
(25, '25', 'Puspita Hidayah', 'Risiko Maag', 2.2360679774998, ''),
(26, '26', 'Naila Dwiwana', 'Tidak Beresiko', 3.605551275464, ''),
(27, '27', 'Meiliza Ariska', 'Tidak Beresiko', 3.4641016151378, ''),
(28, '28', 'Atika Pratiwi Harahap', 'Risiko Maag', 3, ''),
(29, '29', 'izza abdullah', 'Tidak Beresiko', 4.4721359549996, ''),
(30, '30', 'Dela Rosnizar', 'Risiko Maag', 3.4641016151378, ''),
(31, '31', 'Jasmiati', 'Risiko Maag', 2, ''),
(32, '32', 'Rio Adian Juandana', 'Risiko Maag', 3.605551275464, ''),
(33, '33', 'Popy Khairunnisa', 'Risiko Maag', 2.4494897427832, ''),
(34, '34', 'Elin Ardina', 'Risiko Maag', 2.4494897427832, ''),
(35, '35', 'Rezkia Putri Andrias', 'Risiko Maag', 1.7320508075689, ''),
(36, '36', 'Zhuhra Mauritania Ardani', 'Tidak Beresiko', 4.6904157598234, ''),
(37, '37', 'Khil dania', 'Risiko Maag', 2, ''),
(38, '38', 'Dea Ismawati', 'Risiko Maag', 2.6457513110646, ''),
(39, '39', 'Dwi Agustiawati', 'Tidak Beresiko', 3.1622776601684, ''),
(40, '40', 'Delia Fitri Anggriani Lubis', 'Risiko Maag', 4.6904157598234, ''),
(41, '41', 'Rahmadani Hasibuan', 'Risiko Maag', 4, ''),
(42, '42', 'Elvira Maulida', 'Risiko Maag', 3.605551275464, ''),
(43, '43', 'Nawang Wulandari', 'Risiko Maag', 1.7320508075689, ''),
(44, '44', 'Helfrida Kusuma Wardani Lubis', 'Risiko Maag', 5.4772255750517, ''),
(45, '45', 'Huril Aini Amri', 'Risiko Maag', 2, ''),
(46, '46', 'Ellysa Auliyani', 'Risiko Maag', 1.7320508075689, ''),
(47, '47', 'Yessa', 'Risiko Maag', 1.7320508075689, ''),
(48, '48', 'Shaffanisa Auliarizky', 'Risiko Maag', 2.8284271247462, ''),
(49, '49', 'Nelly', 'Risiko Maag', 2.6457513110646, '');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_hasil`
--

CREATE TABLE `tbl_hasil` (
  `kode_hasil` int(11) NOT NULL,
  `nama_lengkap` varchar(50) NOT NULL,
  `kategori` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_hasil`
--

INSERT INTO `tbl_hasil` (`kode_hasil`, `nama_lengkap`, `kategori`) VALUES
(1, 'Ima', 'RISIKO MAAG'),
(2, 'Indah', 'RISIKO MAAG'),
(3, 'Yola Veronika', 'RISIKO MAAG');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_testing`
--

CREATE TABLE `tbl_testing` (
  `kode_testing` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `usia` varchar(20) NOT NULL,
  `jenis_kelamin` varchar(20) NOT NULL,
  `frekuensi_makan` varchar(20) NOT NULL,
  `durasi_tidur` varchar(20) NOT NULL,
  `tingkat_stres` varchar(20) NOT NULL,
  `riwayat_maag` varchar(20) NOT NULL,
  `kafein` varchar(20) NOT NULL,
  `merokok` varchar(20) NOT NULL,
  `olahraga` varchar(20) NOT NULL,
  `kategori` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_testing`
--

INSERT INTO `tbl_testing` (`kode_testing`, `nama_lengkap`, `usia`, `jenis_kelamin`, `frekuensi_makan`, `durasi_tidur`, `tingkat_stres`, `riwayat_maag`, `kafein`, `merokok`, `olahraga`, `kategori`) VALUES
(4, 'Yola Veronika', '20', '0', '3', '6', '5', '0', '0', '0', '0', '');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_training`
--

CREATE TABLE `tbl_training` (
  `kode_training` int(11) NOT NULL,
  `nama_lengkap` varchar(50) NOT NULL,
  `usia` varchar(20) NOT NULL,
  `jenis_kelamin` varchar(20) NOT NULL,
  `frekuensi_makan` varchar(20) NOT NULL,
  `durasi_tidur` varchar(20) NOT NULL,
  `tingkat_stres` varchar(20) NOT NULL,
  `riwayat_maag` varchar(20) NOT NULL,
  `kafein` varchar(20) NOT NULL,
  `merokok` varchar(20) NOT NULL,
  `olahraga` varchar(20) NOT NULL,
  `kategori` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_training`
--

INSERT INTO `tbl_training` (`kode_training`, `nama_lengkap`, `usia`, `jenis_kelamin`, `frekuensi_makan`, `durasi_tidur`, `tingkat_stres`, `riwayat_maag`, `kafein`, `merokok`, `olahraga`, `kategori`) VALUES
(1, 'Putri Iqlima', '20', '0', '2', '6', '3', '0', '0', '0', '0', 'Risiko Maag'),
(2, 'Fauzan Akbar Arvisyah', '19', '1', '3', '6', '4', '0', '0', '0', '1', 'Risiko Maag'),
(3, 'Cut siti Rohana', '20', '0', '3', '9', '5', '0', '0', '0', '0', 'Risiko Maag'),
(4, 'Aulia Fitri', '20', '0', '2', '7', '3', '0', '0', '0', '0', 'Risiko Maag'),
(5, 'M. Ridzky anugrah Hrp', '23', '1', '2', '6', '3', '1', '0', '1', '0', 'Risiko Maag'),
(6, 'Rosita Saputri', '20', '0', '2', '6', '5', '1', '0', '0', '3', 'Risiko Maag'),
(7, 'Rikarni', '20', '0', '3', '6', '4', '0', '0', '0', '0', 'Risiko Maag'),
(8, 'Alwi Hasyimi', '20', '1', '2', '3', '4', '0', '0', '0', '3', 'Risiko Maag'),
(9, 'juwita saharani', '19', '0', '2', '6', '4', '1', '1', '0', '1', 'Risiko Maag'),
(10, 'Nurul Anita', '20', '0', '3', '6', '2', '1', '0', '0', '0', 'Risiko Maag'),
(11, 'Dwi Nur Zaina Suarifa', '18', '0', '2', '8', '3', '0', '0', '0', '1', 'Risiko Maag'),
(12, 'Nazira Thahira', '19', '0', '2', '5', '5', '0', '1', '0', '0', 'Risiko Maag'),
(13, 'Ulya Liana', '22', '0', '3', '5', '5', '0', '0', '0', '0', 'Risiko Maag'),
(14, 'Arda', '20', '1', '3', '9', '1', '0', '0', '0', '0', 'Risiko Maag'),
(15, 'afzani alysia sahri', '18', '0', '2', '6', '2', '0', '0', '0', '0', 'Risiko Maag'),
(16, 'Lisda Khairani', '20', '0', '3', '5', '3', '1', '0', '0', '1', 'Risiko Maag'),
(17, 'Tjut siti hajar', '20', '0', '1', '4', '5', '0', '5', '0', '1', 'Risiko Maag'),
(18, 'serli defrianti', '20', '0', '2', '7', '3', '0', '0', '0', '0', 'Risiko Maag'),
(19, 'Nadia Aristha Manday', '20', '0', '2', '7', '2', '0', '0', '0', '0', 'Risiko Maag'),
(20, 'Siti Ikhlisa Azzahwa', '20', '0', '2', '10', '2', '0', '2', '0', '0', 'Risiko Maag'),
(21, 'Nadila septia putri nasution', '18', '0', '3', '8', '1', '0', '0', '0', '1', 'Tidak Beresiko'),
(22, 'Rhoma rajani Saragih', '20', '1', '2', '6', '3', '0', '1', '0', '1', 'Risiko Maag'),
(23, 'nisa', '20', '0', '3', '8', '1', '0', '0', '0', '3', 'Tidak Beresiko'),
(24, 'Sri Puja Dewi Simbolon', '21', '0', '3', '7', '4', '1', '0', '0', '0', 'Risiko Maag'),
(25, 'Puspita Hidayah', '19', '0', '2', '7', '4', '1', '0', '0', '0', 'Risiko Maag'),
(26, 'Naila Dwiwana', '19', '0', '3', '7', '2', '1', '0', '0', '1', 'Tidak Beresiko'),
(27, 'Meiliza Ariska', '19', '0', '3', '7', '2', '0', '0', '0', '1', 'Tidak Beresiko'),
(28, 'Atika Pratiwi Harahap', '20', '0', '3', '8', '3', '0', '0', '1', '0', 'Risiko Maag'),
(29, 'izza abdullah', '19', '1', '3', '6', '1', '0', '1', '0', '1', 'Tidak Beresiko'),
(30, 'Dela Rosnizar', '20', '0', '2', '8', '3', '1', '1', '0', '1', 'Risiko Maag'),
(31, 'Jasmiati', '20', '0', '3', '7', '4', '1', '1', '0', '0', 'Risiko Maag'),
(32, 'Rio Adian Juandana', '20', '1', '2', '7', '2', '0', '0', '0', '1', 'Risiko Maag'),
(33, 'Popy Khairunnisa', '19', '0', '3', '7', '3', '0', '0', '0', '0', 'Risiko Maag'),
(34, 'Elin Ardina', '20', '0', '2', '7', '3', '0', '0', '0', '0', 'Risiko Maag'),
(35, 'Rezkia Putri Andrias', '20', '0', '2', '7', '5', '1', '0', '0', '0', 'Risiko Maag'),
(36, 'Zhuhra Mauritania Ardani', '20', '0', '3', '8', '1', '1', '0', '0', '1', 'Tidak Beresiko'),
(37, 'Khil dania', '20', '0', '2', '7', '4', '1', '0', '0', '0', 'Risiko Maag'),
(38, 'Dea Ismawati', '20', '0', '3', '5', '3', '1', '0', '0', '1', 'Risiko Maag'),
(39, 'Dwi Agustiawati', '20', '0', '3', '8', '3', '1', '0', '0', '1', 'Tidak Beresiko'),
(40, 'Delia Fitri Anggriani Lubis', '21', '0', '3', '10', '3', '1', '0', '0', '0', 'Risiko Maag'),
(41, 'Rahmadani Hasibuan', '22', '0', '2', '7', '2', '0', '0', '0', '1', 'Risiko Maag'),
(42, 'Elvira Maulida', '20', '0', '3', '8', '2', '0', '0', '0', '0', 'Risiko Maag'),
(43, 'Nawang Wulandari', '19', '0', '3', '5', '4', '0', '0', '0', '0', 'Risiko Maag'),
(44, 'Helfrida Kusuma Wardani Lubis', '23', '0', '1', '7', '1', '0', '0', '0', '0', 'Risiko Maag'),
(45, 'Huril Aini Amri', '19', '0', '2', '6', '5', '1', '0', '0', '1', 'Risiko Maag'),
(46, 'Ellysa Auliyani', '20', '0', '2', '6', '4', '1', '0', '0', '0', 'Risiko Maag'),
(47, 'Yessa', '21', '0', '3', '6', '4', '1', '0', '0', '0', 'Risiko Maag'),
(48, 'Shaffanisa Auliarizky', '20', '0', '2', '8', '4', '1', '0', '0', '1', 'Risiko Maag'),
(49, 'Nelly', '21', '0', '2', '7', '3', '0', '0', '0', '0', 'Risiko Maag'),
(50, 'Wahyu Indra Syahputra', '19', '1', '2', '6', '3', '0', '0', '1', '0', 'Risiko Maag'),
(51, 'Farhan Ismail', '21', '1', '2', '4', '4', '0', '4', '0', '0', 'Risiko Maag'),
(52, 'Kharel firza ariansyaf', '19', '1', '3', '3', '2', '1', '0', '0', '1', 'Risiko Maag'),
(53, 'Syerli Nurindah', '20', '0', '3', '8', '2', '1', '0', '0', '0', 'Risiko Maag'),
(54, 'jenny silviana', '21', '0', '3', '5', '4', '0', '0', '0', '1', 'Risiko Maag'),
(55, 'Cika', '21', '0', '3', '6', '5', '1', '0', '1', '0', 'Risiko Maag'),
(56, 'Wahlul Azmi', '23', '1', '2', '6', '2', '0', '3', '0', '1', 'Risiko Maag'),
(57, 'Maulana Fikri Saputra', '20', '1', '2', '5', '1', '0', '0', '0', '0', 'Risiko Maag'),
(58, 'Putri Naila Oktavia', '21', '0', '2', '9', '3', '1', '0', '0', '1', 'Risiko Maag'),
(59, 'Rati purwasih', '20', '0', '1', '4', '3', '1', '0', '0', '1', 'Risiko Maag'),
(60, 'Najwa Alifah', '18', '0', '2', '8', '2', '1', '3', '0', '0', 'Risiko Maag'),
(61, 'Laila Syakira', '21', '0', '2', '6', '3', '0', '0', '0', '0', 'Risiko Maag'),
(62, 'Dinda Lestari', '20', '0', '2', '6', '1', '1', '2', '0', '0', 'Risiko Maag'),
(63, 'Putri Sri Delviani', '20', '0', '2', '7', '2', '1', '0', '0', '0', 'Risiko Maag'),
(64, 'Anggi Dwi Mentari Matondang', '21', '0', '2', '5', '4', '1', '0', '0', '0', 'Risiko Maag'),
(65, 'Dhiva Salsabila', '20', '0', '3', '7', '1', '0', '0', '0', '1', 'Tidak Beresiko'),
(66, 'Shifa rahmadani', '20', '0', '2', '8', '4', '0', '0', '0', '1', 'Risiko Maag'),
(67, 'Az Zahra Alfansuri Rambe', '19', '0', '2', '7', '3', '0', '0', '0', '0', 'Risiko Maag'),
(68, 'Dika', '20', '1', '2', '6', '5', '0', '0', '0', '1', 'Risiko Maag'),
(69, 'Nur Azila Tariga', '19', '0', '2', '8', '2', '0', '0', '0', '0', 'Risiko Maag'),
(70, 'Alifa', '22', '0', '1', '5', '4', '1', '1', '0', '1', 'Risiko Maag'),
(71, 'Falah Maulana ikhsan', '18', '1', '2', '11', '1', '1', '0', '0', '1', 'Risiko Maag'),
(72, 'Sri sauzi amalia', '21', '0', '2', '8', '4', '0', '0', '0', '0', 'Risiko Maag'),
(73, 'Novilia J Saragih', '21', '0', '2', '4', '5', '1', '0', '0', '0', 'Risiko Maag'),
(74, 'Sartika', '19', '0', '3', '8', '2', '1', '0', '0', '0', 'Risiko Maag'),
(75, 'Nailul authar', '20', '0', '3', '10', '5', '1', '1', '0', '1', 'Risiko Maag'),
(76, 'Shadriati Zikra', '23', '0', '2', '8', '2', '1', '0', '0', '0', 'Risiko Maag'),
(77, 'Shabrina Arifah', '19', '0', '2', '7', '5', '1', '2', '0', '1', 'Risiko Maag'),
(78, 'Evi Yuliyanti', '19', '0', '3', '8', '4', '1', '0', '0', '0', 'Risiko Maag'),
(79, 'raihanah', '19', '0', '2', '9', '3', '0', '0', '0', '1', 'Risiko Maag'),
(80, 'Fatur Rahman Maulana', '22', '1', '2', '8', '3', '0', '1', '0', '1', 'Risiko Maag'),
(81, 'Raudhatul Jannah', '21', '0', '2', '6', '4', '1', '0', '0', '0', 'Risiko Maag'),
(82, 'Siti Nadifa Ramadhani', '19', '0', '2', '7', '2', '0', '0', '0', '1', 'Risiko Maag'),
(83, 'Muhammad yani fadhil', '21', '1', '2', '6', '4', '1', '1', '1', '1', 'Risiko Maag'),
(84, 'Putri Kenangan Br Berutu', '20', '0', '2', '8', '5', '1', '2', '0', '0', 'Risiko Maag'),
(85, 'Yulita Hafizh', '18', '0', '3', '6', '5', '0', '0', '0', '0', 'Risiko Maag'),
(86, 'Insyira Fayani', '18', '0', '3', '6', '3', '1', '0', '0', '0', 'Risiko Maag'),
(87, 'Ardi Andika Pratama', '20', '1', '2', '6', '1', '1', '1', '0', '1', 'Risiko Maag'),
(88, 'Aliza ramadani lubis', '20', '0', '2', '7', '3', '0', '0', '0', '1', 'Risiko Maag'),
(89, 'Silvia Amanda', '20', '0', '2', '6', '5', '1', '0', '0', '0', 'Risiko Maag'),
(90, 'Riva Askhia', '18', '0', '2', '7', '1', '1', '0', '0', '0', 'Risiko Maag'),
(91, 'Suci Shalsabila', '19', '0', '2', '5', '5', '0', '0', '0', '0', 'Risiko Maag'),
(92, 'Zuraidah Putri', '20', '0', '2', '8', '5', '0', '0', '0', '0', 'Risiko Maag'),
(93, 'Serina solin', '21', '0', '1', '5', '5', '1', '0', '0', '0', 'Risiko Maag'),
(94, 'Intan kausari', '21', '0', '3', '7', '3', '1', '0', '0', '0', 'Risiko Maag'),
(95, 'Rijal Sagala', '22', '1', '3', '5', '1', '0', '0', '0', '0', 'Risiko Maag'),
(96, 'Rosmida', '20', '0', '2', '6', '4', '0', '0', '0', '0', 'Risiko Maag'),
(97, 'Ulfia Maulida', '21', '0', '2', '6', '4', '0', '1', '0', '0', 'Risiko Maag'),
(98, 'najwa rahma', '20', '0', '2', '6', '2', '1', '2', '0', '1', 'Risiko Maag'),
(99, 'Delvia monica', '20', '0', '2', '7', '3', '1', '0', '0', '0', 'Risiko Maag'),
(100, 'Rizka', '21', '0', '3', '7', '2', '0', '0', '0', '0', 'Risiko Maag'),
(101, 'Zihni Tamara', '19', '0', '2', '6', '4', '0', '0', '0', '0', 'Risiko Maag'),
(102, 'Dwiza Faatihathu Maghrifa', '19', '0', '1', '5', '4', '1', '1', '0', '1', 'Risiko Maag'),
(103, 'M RIDHO', '21', '1', '2', '8', '3', '0', '1', '1', '1', 'Risiko Maag'),
(104, 'mala sari', '20', '0', '2', '7', '4', '1', '0', '0', '0', 'Risiko Maag'),
(105, 'Eka muliana sari', '19', '0', '3', '7', '2', '0', '1', '0', '2', 'Tidak Beresiko'),
(106, 'Nabila Rahmadanisa', '21', '0', '2', '5', '4', '1', '1', '0', '0', 'Risiko Maag'),
(107, 'Muhammad Ghaffar Shidqi', '24', '1', '2', '8', '3', '0', '0', '0', '1', 'Risiko Maag'),
(108, 'Mirza Winanda', '19', '1', '2', '7', '5', '1', '1', '0', '0', 'Risiko Maag'),
(109, 'putri hasanah siregar', '21', '0', '1', '8', '5', '1', '2', '0', '0', 'Risiko Maag'),
(110, 'Ayu Wulan Sari', '19', '0', '3', '7', '3', '1', '0', '0', '0', 'Risiko Maag'),
(111, 'Rezeki putri maha', '20', '0', '3', '8', '3', '1', '0', '0', '0', 'Risiko Maag'),
(112, 'Aisyah', '21', '0', '2', '7', '3', '0', '0', '1', '0', 'Risiko Maag'),
(113, 'Elsy Suryani Hasibuan', '20', '0', '3', '5', '3', '0', '0', '0', '1', 'Risiko Maag'),
(114, 'Reci Anggraini', '20', '0', '2', '8', '2', '0', '0', '0', '3', 'Risiko Maag'),
(115, 'nada dwi aprilia', '19', '0', '3', '7', '3', '1', '0', '0', '0', 'Risiko Maag'),
(116, 'Suhaiza', '21', '0', '3', '9', '3', '0', '0', '0', '2', 'Tidak Beresiko'),
(117, 'Irpandi', '19', '1', '2', '6', '1', '0', '0', '0', '1', 'Risiko Maag'),
(118, 'Khairun Nisa', '18', '0', '3', '7', '3', '0', '0', '0', '0', 'Risiko Maag'),
(119, 'Zahra Zam Zam Bil', '20', '0', '3', '8', '2', '1', '0', '0', '1', 'Tidak Beresiko'),
(120, 'Khairul Amri', '23', '1', '2', '5', '4', '0', '3', '0', '0', 'Risiko Maag'),
(121, 'Zahra Adela Nasution', '19', '0', '2', '6', '3', '1', '1', '0', '0', 'Risiko Maag'),
(122, 'Dea damanik', '19', '0', '2', '7', '3', '1', '0', '0', '1', 'Risiko Maag'),
(123, 'Sulistia Ananda', '18', '0', '2', '6', '3', '1', '1', '0', '1', 'Risiko Maag'),
(124, 'Tari Ramadani', '20', '0', '3', '6', '2', '1', '0', '0', '0', 'Risiko Maag'),
(125, 'ain azzura', '19', '0', '3', '6', '1', '0', '0', '0', '0', 'Risiko Maag'),
(126, 'Ainul Marziah', '20', '0', '2', '5', '5', '1', '0', '0', '0', 'Risiko Maag'),
(127, 'Siti nursila', '20', '0', '3', '5', '2', '0', '0', '0', '0', 'Risiko Maag'),
(128, 'Ardi Firmansyah', '19', '1', '2', '5', '2', '1', '2', '0', '1', 'Risiko Maag'),
(129, 'Irgi Ahmad Fahrezi', '20', '1', '2', '7', '4', '1', '0', '0', '1', 'Risiko Maag'),
(130, 'Ahmad Alfarisyi', '21', '1', '2', '7', '4', '0', '0', '0', '0', 'Risiko Maag'),
(131, 'Nada Fazira', '20', '0', '2', '6', '3', '1', '1', '0', '0', 'Risiko Maag'),
(132, 'Hasrina Latifani Nst', '19', '0', '3', '6', '3', '1', '2', '0', '2', 'Risiko Maag'),
(133, 'M Frizky Seftyawan Gultom', '20', '0', '2', '5', '1', '0', '0', '0', '2', 'Risiko Maag'),
(134, 'milhan Hasibuan', '24', '1', '2', '8', '5', '0', '2', '1', '0', 'Risiko Maag'),
(135, 'Muhammad hafiz tarangga', '21', '1', '3', '4', '2', '1', '1', '0', '0', 'Risiko Maag'),
(136, 'Putri Humaira', '20', '0', '2', '5', '3', '0', '0', '0', '0', 'Risiko Maag'),
(137, 'Silfa Maharani Br Padang', '22', '0', '2', '7', '1', '0', '0', '0', '0', 'Risiko Maag'),
(138, 'Diwa rizky', '21', '1', '3', '10', '1', '0', '0', '0', '1', 'Tidak Beresiko'),
(139, 'RIO SETIAWAN', '20', '1', '3', '7', '3', '0', '0', '0', '1', 'Tidak Beresiko'),
(140, 'Paulina Permatasari Simbolon', '20', '0', '3', '8', '2', '1', '0', '0', '0', 'Risiko Maag'),
(141, 'Dealova Adisti Putri', '18', '0', '3', '5', '5', '1', '1', '0', '1', 'Risiko Maag'),
(142, 'Purnama Sari', '21', '0', '2', '7', '2', '0', '0', '0', '0', 'Risiko Maag'),
(143, 'Muhammad Farre', '19', '1', '3', '7', '4', '1', '2', '0', '1', 'Risiko Maag'),
(144, 'Lalandra Yuda, ST', '30', '1', '3', '5', '4', '0', '0', '1', '1', 'Risiko Maag'),
(145, 'Alya Musnida', '21', '0', '3', '12', '1', '0', '0', '0', '1', 'Tidak Beresiko'),
(146, 'Rahmah Akifina', '18', '0', '4', '5', '2', '0', '0', '0', '0', 'Risiko Maag'),
(147, 'nayya maghfirah', '20', '0', '2', '4', '2', '0', '1', '0', '1', 'Risiko Maag'),
(148, 'Dilla puspita sari', '20', '0', '2', '7', '2', '0', '0', '0', '0', 'Risiko Maag'),
(149, 'Wulan nabila', '19', '0', '2', '6', '3', '0', '0', '0', '1', 'Risiko Maag'),
(150, 'Rifqy Azka Refaldan Lubis', '20', '1', '3', '8', '3', '0', '2', '0', '0', 'Risiko Maag'),
(151, 'KHAIRATU NIZA', '20', '0', '2', '6', '3', '1', '1', '0', '0', 'Risiko Maag'),
(152, 'assaida ibka ptri', '19', '0', '2', '6', '5', '1', '1', '0', '0', 'Risiko Maag'),
(153, 'Ajuirai', '20', '1', '3', '6', '1', '0', '0', '0', '3', 'Tidak Beresiko'),
(154, 'Rafila Khansa', '20', '0', '2', '9', '3', '1', '0', '0', '0', 'Risiko Maag'),
(155, 'Jerehantike Siahaan', '22', '1', '2', '5', '1', '0', '1', '1', '0', 'Risiko Maag'),
(156, 'Andina Putri', '20', '0', '3', '9', '2', '0', '0', '0', '0', 'Risiko Maag'),
(157, 'Abdillah Akbar Harahap', '20', '1', '2', '6', '5', '1', '0', '1', '2', 'Risiko Maag'),
(158, 'M Fredyansyah Siregar', '20', '1', '3', '5', '3', '0', '1', '0', '2', 'Risiko Maag'),
(159, 'Alfiya Balqis', '20', '0', '2', '6', '3', '1', '0', '0', '0', 'Risiko Maag'),
(160, 'Si Cantik Indah Nur Fadilah', '20', '0', '3', '8', '2', '1', '0', '0', '0', 'Risiko Maag'),
(161, 'alfitanaya', '20', '0', '1', '8', '3', '0', '1', '0', '1', 'Risiko Maag'),
(162, 'Rijal Arrasyid', '20', '1', '3', '7', '3', '0', '0', '0', '0', 'Risiko Maag'),
(163, 'Mardhatillah', '20', '0', '3', '4', '1', '1', '0', '0', '1', 'Risiko Maag'),
(164, 'Amanda Nurhafitri', '20', '0', '3', '6', '4', '1', '1', '0', '0', 'Risiko Maag'),
(165, 'hanna amani fadilah saragih', '20', '0', '2', '5', '5', '0', '1', '0', '2', 'Risiko Maag');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_akun`
--
ALTER TABLE `tbl_akun`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_alternatif`
--
ALTER TABLE `tbl_alternatif`
  ADD PRIMARY KEY (`kode_alternatif`);

--
-- Indexes for table `tbl_hasil`
--
ALTER TABLE `tbl_hasil`
  ADD PRIMARY KEY (`kode_hasil`);

--
-- Indexes for table `tbl_testing`
--
ALTER TABLE `tbl_testing`
  ADD PRIMARY KEY (`kode_testing`);

--
-- Indexes for table `tbl_training`
--
ALTER TABLE `tbl_training`
  ADD PRIMARY KEY (`kode_training`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_akun`
--
ALTER TABLE `tbl_akun`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_alternatif`
--
ALTER TABLE `tbl_alternatif`
  MODIFY `kode_alternatif` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `tbl_hasil`
--
ALTER TABLE `tbl_hasil`
  MODIFY `kode_hasil` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_testing`
--
ALTER TABLE `tbl_testing`
  MODIFY `kode_testing` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_training`
--
ALTER TABLE `tbl_training`
  MODIFY `kode_training` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=176;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

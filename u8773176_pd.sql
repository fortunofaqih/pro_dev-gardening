-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 08, 2025 at 02:17 PM
-- Server version: 10.11.14-MariaDB-cll-lve
-- PHP Version: 8.4.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u8773176_pd`
--

-- --------------------------------------------------------

--
-- Table structure for table `laporan_harian`
--

CREATE TABLE `laporan_harian` (
  `id` int(50) NOT NULL,
  `pekerjaan` varchar(100) NOT NULL,
  `lokasi` varchar(100) NOT NULL,
  `tanggal` varchar(100) NOT NULL,
  `hari_ke` varchar(100) NOT NULL,
  `waktu_pelaksanaan` varchar(100) NOT NULL,
  `sisa_waktu` varchar(100) NOT NULL,
  `jumlah_tukang` varchar(100) NOT NULL,
  `nama_tukang` varchar(100) NOT NULL,
  `jumlah_pembantu_tukang` varchar(100) NOT NULL,
  `nama_pembantu_tukang` varchar(100) NOT NULL,
  `kendala_lapangan` text NOT NULL,
  `jenis_pekerjaan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `laporan_harian`
--

INSERT INTO `laporan_harian` (`id`, `pekerjaan`, `lokasi`, `tanggal`, `hari_ke`, `waktu_pelaksanaan`, `sisa_waktu`, `jumlah_tukang`, `nama_tukang`, `jumlah_pembantu_tukang`, `nama_pembantu_tukang`, `kendala_lapangan`, `jenis_pekerjaan`) VALUES
(19, 'Perbiakan nahok kandang primata (sisi utara)', 'Primata', '2025-05-26', '1', '4', '3', '1', 'Mijan', '1', 'Ach Dwi Riwanto', '-', 'Perbaikan tempat tidur');

-- --------------------------------------------------------

--
-- Table structure for table `stok_transaksi`
--

CREATE TABLE `stok_transaksi` (
  `id` int(11) NOT NULL,
  `tanggal_transaksi` date DEFAULT NULL,
  `tanggal_keluar` date DEFAULT NULL,
  `nomor_surat` varchar(50) DEFAULT NULL,
  `perihal` varchar(100) DEFAULT NULL,
  `nama_barang` varchar(100) DEFAULT NULL,
  `satuan` varchar(20) DEFAULT NULL,
  `jumlah_masuk` int(11) DEFAULT 0,
  `jumlah_keluar` int(11) DEFAULT 0,
  `diambil_oleh` varchar(50) DEFAULT NULL,
  `keperluan` varchar(100) DEFAULT NULL,
  `status` enum('pinjam','ambil','') DEFAULT '',
  `approved` tinyint(1) DEFAULT 0,
  `approved_by_kadept_danang` tinyint(1) DEFAULT 0,
  `approved_by_staff_eng_briant` tinyint(1) DEFAULT 0,
  `approved_by_staff_eng_iqbal` tinyint(1) DEFAULT 0,
  `approved_by_staff_eng_khodir` tinyint(1) DEFAULT 0,
  `approved_by_staff_eng_nikade` tinyint(1) DEFAULT 0,
  `approved_by_staff_eng_aldo` tinyint(1) DEFAULT 0,
  `approved_by_staff_eng_sulkan` tinyint(1) DEFAULT 0,
  `approved_by_staff_spi_dinda` tinyint(1) DEFAULT 0,
  `approved_masuk_by_kadept_danang` tinyint(1) DEFAULT 0,
  `approved_masuk_by_staff_eng_briant` tinyint(1) DEFAULT 0,
  `approved_masuk_by_staff_eng_iqbal` tinyint(1) DEFAULT 0,
  `approved_masuk_by_staff_eng_khodir` tinyint(1) DEFAULT 0,
  `approved_masuk_by_staff_eng_nikade` tinyint(1) DEFAULT 0,
  `approved_masuk_by_staff_eng_aldo` tinyint(1) DEFAULT 0,
  `approved_masuk_by_staff_eng_sulkan` tinyint(1) DEFAULT 0,
  `approved_masuk_by_staff_spi_dinda` tinyint(1) DEFAULT 0,
  `approved_keluar_by_kadept_danang` tinyint(1) DEFAULT 0,
  `approved_keluar_by_staff_eng_briant` tinyint(1) DEFAULT 0,
  `approved_keluar_by_staff_eng_iqbal` tinyint(1) DEFAULT 0,
  `approved_keluar_by_staff_eng_khodir` tinyint(1) DEFAULT 0,
  `approved_keluar_by_staff_eng_nikade` tinyint(1) DEFAULT 0,
  `approved_keluar_by_staff_eng_aldo` tinyint(1) DEFAULT 0,
  `approved_keluar_by_staff_eng_sulkan` tinyint(1) DEFAULT 0,
  `approved_keluar_by_staff_spi_dinda` tinyint(1) DEFAULT 0,
  `approved_index_by_kadept_danang` tinyint(1) DEFAULT 0,
  `approved_index_by_staff_eng_briant` tinyint(1) DEFAULT 0,
  `approved_index_by_staff_eng_iqbal` tinyint(1) DEFAULT 0,
  `approved_index_by_staff_eng_khodir` tinyint(1) DEFAULT 0,
  `approved_index_by_staff_eng_nikade` tinyint(1) DEFAULT 0,
  `approved_index_by_staff_eng_aldo` tinyint(1) DEFAULT 0,
  `approved_index_by_staff_eng_sulkan` tinyint(1) DEFAULT 0,
  `approved_index_by_spi_dinda` tinyint(1) DEFAULT 0,
  `approved_index_by_spi_yanti` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stok_transaksi`
--

INSERT INTO `stok_transaksi` (`id`, `tanggal_transaksi`, `tanggal_keluar`, `nomor_surat`, `perihal`, `nama_barang`, `satuan`, `jumlah_masuk`, `jumlah_keluar`, `diambil_oleh`, `keperluan`, `status`, `approved`, `approved_by_kadept_danang`, `approved_by_staff_eng_briant`, `approved_by_staff_eng_iqbal`, `approved_by_staff_eng_khodir`, `approved_by_staff_eng_nikade`, `approved_by_staff_eng_aldo`, `approved_by_staff_eng_sulkan`, `approved_by_staff_spi_dinda`, `approved_masuk_by_kadept_danang`, `approved_masuk_by_staff_eng_briant`, `approved_masuk_by_staff_eng_iqbal`, `approved_masuk_by_staff_eng_khodir`, `approved_masuk_by_staff_eng_nikade`, `approved_masuk_by_staff_eng_aldo`, `approved_masuk_by_staff_eng_sulkan`, `approved_masuk_by_staff_spi_dinda`, `approved_keluar_by_kadept_danang`, `approved_keluar_by_staff_eng_briant`, `approved_keluar_by_staff_eng_iqbal`, `approved_keluar_by_staff_eng_khodir`, `approved_keluar_by_staff_eng_nikade`, `approved_keluar_by_staff_eng_aldo`, `approved_keluar_by_staff_eng_sulkan`, `approved_keluar_by_staff_spi_dinda`, `approved_index_by_kadept_danang`, `approved_index_by_staff_eng_briant`, `approved_index_by_staff_eng_iqbal`, `approved_index_by_staff_eng_khodir`, `approved_index_by_staff_eng_nikade`, `approved_index_by_staff_eng_aldo`, `approved_index_by_staff_eng_sulkan`, `approved_index_by_spi_dinda`, `approved_index_by_spi_yanti`) VALUES
(27, '2025-05-19', NULL, '149/Int-EP/PDTS-KBS/V/2025', 'Pengajuan Perbaikan Pintu Membrane (Pagar Hitam)', 'Hollow 50 x 50 t = 1,6 mm', 'btg', 8, 0, NULL, NULL, '', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(28, '2025-05-19', NULL, '149/Int-EP/PDTS-KBS/V/2025', 'Pengajuan Perbaikan Pintu Membrane (Pagar Hitam)', 'Baut baja M16', 'biji', 8, 0, NULL, NULL, '', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(29, '2025-05-19', NULL, '149/Int-EP/PDTS-KBS/V/2025', 'Pengajuan Perbaikan Pintu Membrane (Pagar Hitam)', 'Kawat las RD-260 2.0 mm', 'kg', 6, 0, NULL, NULL, '', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(30, '2025-05-19', NULL, '149/Int-EP/PDTS-KBS/V/2025', 'Pengajuan Perbaikan Pintu Membrane (Pagar Hitam)', 'Mata potong WD 4\"', 'box', 4, 0, NULL, NULL, '', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(31, '2025-05-19', NULL, '149/Int-EP/PDTS-KBS/V/2025', 'Pengajuan Perbaikan Pintu Membrane (Pagar Hitam)', 'Cat bodelac 2 in 1 (hitam)', 'klg', 1, 0, NULL, NULL, '', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(32, '2025-05-19', NULL, '149/Int-EP/PDTS-KBS/V/2025', 'Pengajuan Perbaikan Pintu Membrane (Pagar Hitam)', 'Thiner B ', 'klg', 1, 0, NULL, NULL, '', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(33, '2025-05-19', NULL, '149/Int-EP/PDTS-KBS/V/2025', 'Pengajuan Perbaikan Pintu Membrane (Pagar Hitam)', 'Sikat baja', 'pcs', 1, 0, NULL, NULL, '', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(34, '2025-01-29', NULL, '130/Int-EP/PDTS-KBS/I/2025', 'Pengajuan Perbaikan Atap Kantor Direksi', 'Aquaproof waterprofing @5 kg', 'klg', 1, 0, NULL, NULL, '', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(35, '2025-01-29', NULL, '130/Int-EP/PDTS-KBS/I/2025', 'Pengajuan Perbaikan Atap Kantor Direksi', 'Serabut serat fiber aquaproof', 'lbr', 10, 0, NULL, NULL, '', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(36, '2025-01-29', NULL, '130/Int-EP/PDTS-KBS/I/2025', 'Pengajuan Perbaikan Atap Kantor Direksi', 'Paku payung', 'kg', 5, 0, NULL, NULL, '', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(37, '2025-01-29', NULL, '130/Int-EP/PDTS-KBS/I/2025', 'Pengajuan Perbaikan Atap Kantor Direksi', 'Paku 5 cm', 'kg', 5, 0, NULL, NULL, '', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(38, '2025-01-29', NULL, '130/Int-EP/PDTS-KBS/I/2025', 'Pengajuan Perbaikan Atap Kantor Direksi', 'Kayu meranti 3 x 5', 'ikat', 4, 0, NULL, NULL, '', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(39, '2025-01-29', NULL, '130/Int-EP/PDTS-KBS/I/2025', 'Pengajuan Perbaikan Atap Kantor Direksi', 'Papan triplek 5 mm', 'lbr', 15, 0, NULL, NULL, '', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(40, '2025-01-29', NULL, '130/Int-EP/PDTS-KBS/I/2025', 'Pengajuan Perbaikan Atap Kantor Direksi', 'Kuas rol', 'pcs', 2, 0, NULL, NULL, '', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(41, '2025-01-29', NULL, '130/Int-EP/PDTS-KBS/I/2025', 'Pengajuan Perbaikan Atap Kantor Direksi', 'Cat paragon putif @20 kg', 'pail', 1, 0, NULL, NULL, '', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tukang`
--

CREATE TABLE `tukang` (
  `id` int(50) NOT NULL,
  `namaTukang` varchar(100) NOT NULL,
  `statusTukang` varchar(100) NOT NULL,
  `asalTukang` varchar(100) NOT NULL,
  `hariKerja` varchar(100) NOT NULL,
  `awalBekerja` varchar(100) NOT NULL,
  `selesaiBekerja` varchar(100) NOT NULL,
  `pekerjaan` text NOT NULL,
  `material` text NOT NULL,
  `kendalaLapangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tukang`
--

INSERT INTO `tukang` (`id`, `namaTukang`, `statusTukang`, `asalTukang`, `hariKerja`, `awalBekerja`, `selesaiBekerja`, `pekerjaan`, `material`, `kendalaLapangan`) VALUES
(45, 'Ach. Dwi Riwanto', 'Pembantu Tukang', 'EP', '2025-05-26', '08:00', '16:00', 'Perbiakan nahok kandang primata (sisi utara)', 'Besi siku, Papan kayu', '-'),
(46, 'Mijan', 'Tukang', 'PU', '2025-05-26', '08:00', '16:00', 'Perbiakan nahok kandang primata (sisi utara)', '-', '-'),
(47, 'Mijan', 'Tukang', 'PU', '2025-05-27', '08:00', '16:00', 'Perbiakan nahok kandang primata (sisi utara)', '-', '-'),
(48, 'Ach. Dwi Riwanto', 'Pembantu Tukang', 'EP', '2025-05-27', '08:00', '16:00', 'Perbiakan nahok kandang primata (sisi utara)', '-', '-'),
(49, 'Mijan', 'Tukang', 'PU', '2025-05-28', '08:00', '16:00', 'Perbiakan nahok kandang primata (sisi utara)', '-', '-'),
(50, 'Ach. Dwi Riwanto', 'Pembantu Tukang', 'EP', '2025-05-28', '08:00', '16:00', 'Perbiakan nahok kandang primata (sisi utara)', '-', '-'),
(51, 'Mijan', 'Tukang', 'PU', '2025-05-29', '08:00', '16:00', 'Perbiakan nahok kandang primata (sisi utara)', '-', '-'),
(52, 'Ach. Dwi Riwanto', 'Pembantu Tukang', 'EP', '2025-05-29', '08:00', '16:00', 'Perbiakan nahok kandang primata (sisi utara)', '-', '-'),
(53, 'Mijan', 'Tukang', 'PU', '2025-05-30', '08:00', '16:00', 'Pekerjaan perbaiakan gerobak primata, perbaikan pagar kandang rusa, perbaikan pelan tunggang onta', '-', '-'),
(54, 'Ach. Dwi Riwanto', 'Pembantu Tukang', 'EP', '2025-05-30', '08:00', '16:00', 'Pekerjaan perbaiakan gerobak primata, perbaikan pagar kandang rusa, perbaikan pelan tunggang onta', '-', '-');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','guest','staf') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'admin', '0192023a7bbd73250516f069df18b500', 'admin', '2025-03-22 03:28:31'),
(2, 'guest', 'fcf41657f02f88137a1bcf068a32c0a3', 'guest', '2025-03-22 03:28:31'),
(3, 'staf', '482ad9d7f7183511bd37f6b92dab9a1b', 'staf', '2025-03-23 05:27:52');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `laporan_harian`
--
ALTER TABLE `laporan_harian`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stok_transaksi`
--
ALTER TABLE `stok_transaksi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tukang`
--
ALTER TABLE `tukang`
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
-- AUTO_INCREMENT for table `laporan_harian`
--
ALTER TABLE `laporan_harian`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `stok_transaksi`
--
ALTER TABLE `stok_transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `tukang`
--
ALTER TABLE `tukang`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

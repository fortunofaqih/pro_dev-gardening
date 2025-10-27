-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Waktu pembuatan: 17 Apr 2025 pada 05.37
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
-- Database: `db_stok_barang01`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `stok_transaksi`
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
-- Dumping data untuk tabel `stok_transaksi`
--

INSERT INTO `stok_transaksi` (`id`, `tanggal_transaksi`, `tanggal_keluar`, `nomor_surat`, `perihal`, `nama_barang`, `satuan`, `jumlah_masuk`, `jumlah_keluar`, `diambil_oleh`, `keperluan`, `status`, `approved`, `approved_by_kadept_danang`, `approved_by_staff_eng_briant`, `approved_by_staff_eng_iqbal`, `approved_by_staff_eng_khodir`, `approved_by_staff_eng_nikade`, `approved_by_staff_eng_aldo`, `approved_by_staff_eng_sulkan`, `approved_by_staff_spi_dinda`, `approved_masuk_by_kadept_danang`, `approved_masuk_by_staff_eng_briant`, `approved_masuk_by_staff_eng_iqbal`, `approved_masuk_by_staff_eng_khodir`, `approved_masuk_by_staff_eng_nikade`, `approved_masuk_by_staff_eng_aldo`, `approved_masuk_by_staff_eng_sulkan`, `approved_masuk_by_staff_spi_dinda`, `approved_keluar_by_kadept_danang`, `approved_keluar_by_staff_eng_briant`, `approved_keluar_by_staff_eng_iqbal`, `approved_keluar_by_staff_eng_khodir`, `approved_keluar_by_staff_eng_nikade`, `approved_keluar_by_staff_eng_aldo`, `approved_keluar_by_staff_eng_sulkan`, `approved_keluar_by_staff_spi_dinda`, `approved_index_by_kadept_danang`, `approved_index_by_staff_eng_briant`, `approved_index_by_staff_eng_iqbal`, `approved_index_by_staff_eng_khodir`, `approved_index_by_staff_eng_nikade`, `approved_index_by_staff_eng_aldo`, `approved_index_by_staff_eng_sulkan`, `approved_index_by_spi_dinda`, `approved_index_by_spi_yanti`) VALUES
(25, '2025-03-23', NULL, '101/cs/i/2025', 'gedung1', 'semen', 'pcs', 2, 0, NULL, NULL, '', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(26, '2025-03-23', NULL, '101/cs/i/2025', 'gedung1', 'cat', 'pcs', 2, 0, NULL, NULL, '', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `stok_transaksi`
--
ALTER TABLE `stok_transaksi`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `stok_transaksi`
--
ALTER TABLE `stok_transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 11 Nov 2024 pada 08.30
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
-- Database: `pd`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `laporan_harian`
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
-- Dumping data untuk tabel `laporan_harian`
--

INSERT INTO `laporan_harian` (`id`, `pekerjaan`, `lokasi`, `tanggal`, `hari_ke`, `waktu_pelaksanaan`, `sisa_waktu`, `jumlah_tukang`, `nama_tukang`, `jumlah_pembantu_tukang`, `nama_pembantu_tukang`, `kendala_lapangan`, `jenis_pekerjaan`) VALUES
(3, 'titit', 'depan', '2024-11-12', '1', '2', '3', '1', 'tes', '2', 'tes', 'rsrewr', 'tes');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tukang`
--

CREATE TABLE `tukang` (
  `id` int(50) NOT NULL,
  `namaTukang` varchar(100) NOT NULL,
  `hariKerja` varchar(100) NOT NULL,
  `awalBekerja` varchar(100) NOT NULL,
  `selesaiBekerja` varchar(100) NOT NULL,
  `pekerjaan` text NOT NULL,
  `material` text NOT NULL,
  `kendalaLapangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tukang`
--

INSERT INTO `tukang` (`id`, `namaTukang`, `hariKerja`, `awalBekerja`, `selesaiBekerja`, `pekerjaan`, `material`, `kendalaLapangan`) VALUES
(1, 'tes', '2024-11-09', '11:05', '11:06', 'cor', 'semen', 'luwe'),
(2, 'coba', '2024-11-11', '09:04', '09:05', 'tes', 'back', 'tes');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `laporan_harian`
--
ALTER TABLE `laporan_harian`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tukang`
--
ALTER TABLE `tukang`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `laporan_harian`
--
ALTER TABLE `laporan_harian`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `tukang`
--
ALTER TABLE `tukang`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

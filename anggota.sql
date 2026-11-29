-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Waktu pembuatan: 29 Nov 2026 pada 13.55
-- Versi server: 10.4.34-MariaDB
-- Versi PHP: 8.2.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `perpustakaan`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `anggota`
--

CREATE TABLE `anggota` (
  `id_perpus` int(11) NOT NULL,
  `kode_anggota` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jenis_kelamin` enum('laki-laki','perempuan') NOT NULL,
  `tempat_lahir` varchar(100) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `telepon` varchar(12) NOT NULL,
  `alamat` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `anggota`
--

INSERT INTO `anggota` (`id_perpus`, `kode_anggota`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `telepon`, `alamat`) VALUES
(1, 'ANG-001', 'Ahmad Fauzi', 'laki-laki', 'Banyuwangi', '2008-05-14', '081234567801', 'Jl. Ahmad Yani No. 12, Banyuwangi'),
(2, 'ANG-002', 'Siti Nurhaliza', 'perempuan', 'Denpasar', '2009-02-20', '081234567802', 'Jl. Diponegoro No. 45, Denpasar'),
(3, 'ANG-003', 'Budi Santoso', 'laki-laki', 'Surabaya', '2008-11-03', '081234567803', 'Jl. Pemuda No. 8, Surabaya'),
(4, 'ANG-004', 'Dewi Lestari', 'perempuan', 'Malang', '2009-07-19', '081234567804', 'Jl. Soekarno Hatta No. 21, Malang'),
(5, 'ANG-005', 'Rizky Pratama', 'laki-laki', 'Jember', '2008-09-28', '081234567805', 'Jl. Gajah Mada No. 33, Jember');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `anggota`
--
ALTER TABLE `anggota`
  ADD PRIMARY KEY (`id_perpus`),
  ADD UNIQUE KEY `kode_anggota` (`kode_anggota`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `anggota`
--
ALTER TABLE `anggota`
  MODIFY `id_perpus` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

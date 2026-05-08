-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 08 Bulan Mei 2026 pada 10.57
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
-- Database: `cinemas`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `films`
--

CREATE TABLE `films` (
  `filmID` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `genre` varchar(50) NOT NULL,
  `durasi` int(11) NOT NULL,
  `tayang` time NOT NULL,
  `deskripsi` varchar(100) NOT NULL,
  `harga` int(11) DEFAULT NULL,
  `gambar` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `films`
--

INSERT INTO `films` (`filmID`, `nama`, `genre`, `durasi`, `tayang`, `deskripsi`, `harga`, `gambar`) VALUES
(1, 'Mencuri Raden Saleh', 'Action', 100, '14:30:00', 'To save his father, a master forger sets out to steal an invaluable painting with the help of a motl', 55000, 'aset\\mencuriRadenSaleh.png'),
(2, '13 Bom di Jakarta', 'Action', 143, '20:30:00', 'An organization races against time to uncover the mastermind behind the placement of 13 bombs in Jak', 50000, 'aset\\13BomDiJakarta.jpg'),
(3, 'Jatuh Cinta Seperti di FIlm-Film', 'Romance', 117, '18:30:00', 'Bagus, a screenwriter, reunites with his high school friend and crush, Hana, who is still grieving f', 40000, 'aset\\JatuhCinta.jpg'),
(4, 'Pengepungan di Bukit Duri', 'Action', 118, '14:30:00', 't a special school for troubled youths, a brave teacher tries to discipline violent students. The jo', 45000, 'aset\\bukitDuri.jpeg'),
(5, 'Nanti Kita Cerita tentang Hari Ini', 'Drama', 121, '19:30:00', 'Three siblings live in happy-looking families, but one of them changes and gets warned by his parent', 40000, 'aset\\nkcthi.jpeg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pemesanan`
--

CREATE TABLE `pemesanan` (
  `pesanID` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `filmID` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `kursi` varchar(20) DEFAULT NULL,
  `pembayaran` varchar(100) DEFAULT NULL,
  `total` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pemesanan`
--

INSERT INTO `pemesanan` (`pesanID`, `nama`, `email`, `filmID`, `jumlah`, `kursi`, `pembayaran`, `total`) VALUES
(5, 'closetoyou', '124250130@student.upnyk.ac.id', 1, 1, '0', 'Qris', 0),
(6, 'Anwar Ichwanudin', 'ichwanudinanwar@gmail.com', 1, 5, '0', 'Cash', 0),
(7, 'Anwar Ichwanudin', 'ichwanudinanwar@gmail.com', 1, 5, 'D4', 'Qris', 0),
(8, 'twfdefdywefi', 'ichwanudinanwar@gmail.com', 1, 1, '123', 'Cash', 0),
(9, '777777', 'ichwanudinanwar@gmail.com', 1, 1, '123', 'Cash', 0),
(10, 'closetoyou', '124250130@student.upnyk.ac.id', 4, 1, '7777', 'Cash', 45000),
(11, 'closetoyou', '124250130@student.upnyk.ac.id', 2, 5, 'dhvwd', 'Qris', 250000),
(12, 'abc', 'abc@student.upnyk.ac.id', 3, 2, 'H5', 'Qris', 80000),
(13, 'xyzA', '124250130@student.upnyk.ac.id', 2, 1, 'A1', 'Qris', 50000),
(14, 'qwerty', 'qwerty@student.upnyk.ac.id', 5, 2, 'H4', 'Cash', 80000),
(16, 'asdfg', 'asdfg@student.upnyk.ac.id', 2, 4, 'H8', 'Qris', 200000),
(17, 'closet', '124@student.upnyk.ac.id', 3, 1, 'F&', 'Cash', 40000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `userID` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(225) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`userID`, `username`, `email`, `password`) VALUES
(1, 'closetoyou', '124250130@student.upnyk.ac.id', 'admin2112'),
(3, 'freewifi', '12425013@student.upnyk.ac.id', 'wififree');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `films`
--
ALTER TABLE `films`
  ADD PRIMARY KEY (`filmID`);

--
-- Indeks untuk tabel `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD PRIMARY KEY (`pesanID`),
  ADD KEY `fkfilm` (`filmID`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`userID`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `films`
--
ALTER TABLE `films`
  MODIFY `filmID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `pemesanan`
--
ALTER TABLE `pemesanan`
  MODIFY `pesanID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `userID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD CONSTRAINT `fkfilm` FOREIGN KEY (`filmID`) REFERENCES `films` (`filmID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

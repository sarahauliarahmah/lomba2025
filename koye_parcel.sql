-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 11 Jan 2026 pada 10.38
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
-- Database: `koye_parcel`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`admin_id`, `nama`, `username`, `password`) VALUES
(1, 'Sarah Aulia Rahmah', 'admin', 'admin'),
(2, 'Thoriq Haqqi Adha', 'admin02', 'admin');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cart`
--

CREATE TABLE `cart` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `parcel_id` varchar(10) NOT NULL,
  `harga` int(50) NOT NULL,
  `quantity` int(50) NOT NULL,
  `total_harga` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `cart`
--

INSERT INTO `cart` (`cart_id`, `user_id`, `parcel_id`, `harga`, `quantity`, `total_harga`) VALUES
(6, 3, 'pc150', 150000, 1, 150000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `checkout`
--

CREATE TABLE `checkout` (
  `checkout_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `parcel_id` text NOT NULL,
  `nama` varchar(255) NOT NULL,
  `alamat` text NOT NULL,
  `whatsapp` varchar(20) NOT NULL,
  `gmap_link` text DEFAULT NULL,
  `total_harga` int(50) NOT NULL,
  `status` enum('Menunggu Pembayaran','Parcel Sedang Dibuat','Parcel Sedang Diantar','Parcel Sudah Sampai') DEFAULT 'Menunggu Pembayaran',
  `tanggal_pesan` datetime DEFAULT current_timestamp(),
  `payment_proof` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `checkout`
--

INSERT INTO `checkout` (`checkout_id`, `user_id`, `parcel_id`, `nama`, `alamat`, `whatsapp`, `gmap_link`, `total_harga`, `status`, `tanggal_pesan`, `payment_proof`) VALUES
(1, 1, 'pc150,pc210', 'Sarah Aulia Rahmah', 'Jl. HM. Joni Gg.Semesta Nomor 7', '085668373911', 'https://maps.app.goo.gl/CY1UvtF3CUsjXGBD8', 1020000, 'Parcel Sudah Sampai', '2026-01-04 09:20:27', '1767518427_0642c84c6959a3e67509.jpg'),
(2, 1, 'pc150', 'Sarah Aulia Rahmah', 'Medan', '085668373911', 'https://maps.app.goo.gl/CY1UvtF3CUsjXGBD8', 450000, 'Parcel Sudah Sampai', '2026-01-04 09:34:10', '1767519250_3d81871584046600e9b7.jpg'),
(3, 1, 'pc210', 'SARAH AULIA RAHMAH', 'Dolok Sanggul', '085668373911', 'https://maps.app.goo.gl/CY1UvtF3CUsjXGBD8', 420000, 'Menunggu Pembayaran', '2026-01-04 09:55:08', '1767520508_78778f09e1c825fada53.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `parcel`
--

CREATE TABLE `parcel` (
  `parcel_id` varchar(10) NOT NULL,
  `nama_parcel` varchar(100) NOT NULL,
  `stock` int(100) NOT NULL,
  `harga` int(50) NOT NULL,
  `foto` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `parcel`
--

INSERT INTO `parcel` (`parcel_id`, `nama_parcel`, `stock`, `harga`, `foto`) VALUES
('pc105', 'Basic Small Snack Parcel', 20, 105000, '1767510954_8543133ba3221ab5e56a.jpg'),
('pc150', 'Basic Tall Snack Parcel', 54, 150000, '1767502810_5350649feb2b6f62a946.jpg'),
('pc210', 'Standart Tall ABC Squash', 12, 210000, '1767515704_c57062fff3acc6e5775e.jpg'),
('pc350', 'Pecah Belah Set', 12, 300000, '1767521321_fb50f8c981498e28d346.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `user_id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`user_id`, `nama`, `email`, `password`) VALUES
(3, 'SARAH AULIA RAHMAH', 'sarahauliarahmah999@gmail.com', '12345678');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indeks untuk tabel `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `parcel_id` (`parcel_id`);

--
-- Indeks untuk tabel `checkout`
--
ALTER TABLE `checkout`
  ADD PRIMARY KEY (`checkout_id`);

--
-- Indeks untuk tabel `parcel`
--
ALTER TABLE `parcel`
  ADD PRIMARY KEY (`parcel_id`),
  ADD UNIQUE KEY `harga` (`harga`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `checkout`
--
ALTER TABLE `checkout`
  MODIFY `checkout_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`),
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`parcel_id`) REFERENCES `parcel` (`parcel_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

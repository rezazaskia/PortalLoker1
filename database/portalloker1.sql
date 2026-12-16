-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 15, 2026 at 05:27 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `portalloker1`
--

-- --------------------------------------------------------

--
-- Table structure for table `lowongan`
--

CREATE TABLE `lowongan` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `nama_pekerjaan` varchar(150) NOT NULL,
  `nama_perusahaan` varchar(150) NOT NULL,
  `kategori` varchar(100) NOT NULL,
  `lokasi` varchar(200) NOT NULL,
  `deskripsi` text NOT NULL,
  `persyaratan` text NOT NULL,
  `gaji` varchar(100) DEFAULT NULL,
  `jam_kerja` varchar(100) DEFAULT NULL,
  `kontak_whatsapp` varchar(20) DEFAULT NULL,
  `status` enum('menunggu','disetujui','ditolak') DEFAULT 'menunggu',
  `catatan_admin` text DEFAULT NULL,
  `reviewed_by` int(11) DEFAULT NULL,
  `reviewed_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lowongan`
--

INSERT INTO `lowongan` (`id`, `user_id`, `nama_pekerjaan`, `nama_perusahaan`, `kategori`, `lokasi`, `deskripsi`, `persyaratan`, `gaji`, `jam_kerja`, `kontak_whatsapp`, `status`, `catatan_admin`, `reviewed_by`, `reviewed_at`, `created_at`) VALUES
(1, 4, 'barista part time', 'coffee\'Dz', 'Kuliner', 'purbalingga', 'melayani customer dan mengasiri', 'mahasiswa uin\r\ndekat dengan toko', '60.000/hari', '18.00-23.00', NULL, 'disetujui', NULL, NULL, NULL, '2026-12-11 05:52:03'),
(2, 2, 'Tentor Part Time', 'Mengajar\'s by Mahasiswa', 'Jasa', 'Conditional', 'Mengajar MTK pada anak SD/SMP/SMA dengan sistem panggilan ke rumah', '- Mengirim CV Ke nomor tertera\r\n- Dikhususkan untuk Mahasiswa Aktif yang ingin mengisi waktu luang\r\n- Mempunyai kendaraan dan SIM\r\n- Siap untuk area Purwokerto-Purbalingga', '50.000/pertemuan', '18.00-21.00', '62812345677', 'disetujui', NULL, NULL, NULL, '2026-12-11 19:16:13');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `PASSWORD` varchar(255) NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `role` enum('admin','mahasiswa','pemberi_kerja') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama_lengkap`, `username`, `email`, `PASSWORD`, `no_hp`, `role`, `created_at`) VALUES
(1, 'AdminLoker', 'admin123', 'AdminLoker123@gmail.com', '0192023a7bbd73250516f069df18b500', '081235943585', 'admin', '2026-12-11 05:12:39'),
(2, 'Reza Zaskia', 'zaskia12', 'zaskia123@gmail.com', '67c93941b5cdef893509ff0e786953f3', '0812345678', 'pemberi_kerja', '2026-12-11 05:35:48'),
(3, 'indah try', 'indah12', 'indahtry12@gmail.com', 'aff4a825d7110edfe5bbf80ed736f7eb', '089999999', 'mahasiswa', '2026-12-11 05:46:32'),
(4, 'zaskia aida', 'zaskia11', 'zaskia11@gmail.com', '084c3aba4f14c990589407950300e3f2', '08111111111', 'pemberi_kerja', '2026-12-11 05:48:27');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `lowongan`
--
ALTER TABLE `lowongan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `reviewed_by` (`reviewed_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `lowongan`
--
ALTER TABLE `lowongan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `lowongan`
--
ALTER TABLE `lowongan`
  ADD CONSTRAINT `lowongan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `lowongan_ibfk_2` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

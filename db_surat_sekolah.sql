-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 10, 2026 at 04:28 AM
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
-- Database: `db_surat_sekolah`
--

-- --------------------------------------------------------

--
-- Table structure for table `nomor_surat`
--

CREATE TABLE `nomor_surat` (
  `id` int(11) NOT NULL,
  `tahun` year(4) NOT NULL,
  `nomor_urut` int(11) NOT NULL,
  `nomor_lengkap` varchar(100) NOT NULL,
  `pengajuan_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nomor_surat`
--

INSERT INTO `nomor_surat` (`id`, `tahun`, `nomor_urut`, `nomor_lengkap`, `pengajuan_id`) VALUES
(1, '2026', 1, '421.3/001/SMK-PGRI2/XII/2026', 1),
(2, '2026', 2, '421.3/002/SMK-PGRI2/XII/2026', 2),
(3, '2026', 3, '421.3/003/SMK-PGRI2/XII/2026', 3);

-- --------------------------------------------------------

--
-- Table structure for table `pengajuan_surat`
--

CREATE TABLE `pengajuan_surat` (
  `id` int(11) NOT NULL,
  `kode_registrasi` varchar(30) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `jenis_surat` varchar(100) NOT NULL,
  `keperluan` text NOT NULL,
  `lampiran` varchar(255) DEFAULT NULL,
  `status` varchar(40) NOT NULL,
  `catatan_tu` text DEFAULT NULL,
  `catatan_pejabat` text DEFAULT NULL,
  `tanggal_pengajuan` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengajuan_surat`
--

INSERT INTO `pengajuan_surat` (`id`, `kode_registrasi`, `user_id`, `jenis_surat`, `keperluan`, `lampiran`, `status`, `catatan_tu`, `catatan_pejabat`, `tanggal_pengajuan`) VALUES
(1, 'REG-2026-0001', 1, 'Surat Pengantar Magang/PKL', 'Magang di CV DIGITAL AGENCY DEGEWEB dengan ini ingin mengajukan perhomonan izin', 'd9947fed1073b57a2ddce8adc8e6e735.jpg', 'Disetujui', '', '', '2026-12-10 08:19:31'),
(2, 'REG-2026-0002', 1, 'Surat Izin Sakit', 'sakit Izin tidak mengikuti Pembelajaran selama 3 Hari', '3c8fd2530715d1cf8ae5a58dd6b17bbe.jpg', 'Disetujui', '', '', '2026-12-10 09:19:10'),
(3, 'REG-2026-0003', 1, 'Surat Sakit', 'Sakit 3 Hari', 'dde05b1d057d35d1af1fd9840fd95f41.jpg', 'Disetujui', '', '', '2026-12-10 09:43:01');

-- --------------------------------------------------------

--
-- Table structure for table `riwayat_pengajuan`
--

CREATE TABLE `riwayat_pengajuan` (
  `id` int(11) NOT NULL,
  `pengajuan_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `status_sebelumnya` varchar(40) DEFAULT NULL,
  `status_baru` varchar(40) DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `waktu` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `riwayat_pengajuan`
--

INSERT INTO `riwayat_pengajuan` (`id`, `pengajuan_id`, `user_id`, `status_sebelumnya`, `status_baru`, `catatan`, `waktu`) VALUES
(1, 1, 1, '-', 'Menunggu Verifikasi', 'Pengajuan dibuat', '2026-12-10 08:19:31'),
(2, 1, 3, 'Menunggu Verifikasi', 'Menunggu Persetujuan', '', '2026-12-10 08:20:56'),
(3, 1, 4, 'Menunggu Persetujuan', 'Disetujui', 'Nomor surat 421.3/001/SMK-PGRI2/XII/2026', '2026-12-10 08:21:21'),
(4, 2, 1, '-', 'Menunggu Verifikasi', 'Pengajuan dibuat', '2026-12-10 09:19:10'),
(5, 2, 3, 'Menunggu Verifikasi', 'Menunggu Persetujuan', '', '2026-12-10 09:27:07'),
(6, 2, 4, 'Menunggu Persetujuan', 'Disetujui', 'Nomor surat 421.3/002/SMK-PGRI2/XII/2026', '2026-12-10 09:33:27'),
(7, 3, 1, '-', 'Menunggu Verifikasi', 'Pengajuan dibuat', '2026-12-10 09:43:01'),
(8, 3, 3, 'Menunggu Verifikasi', 'Menunggu Persetujuan', '', '2026-12-10 09:43:22'),
(9, 3, 4, 'Menunggu Persetujuan', 'Disetujui', 'Nomor surat 421.3/003/SMK-PGRI2/XII/2026', '2026-12-10 09:43:54');

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id` int(11) NOT NULL,
  `nis` varchar(30) NOT NULL,
  `nisn` varchar(20) DEFAULT NULL,
  `nama` varchar(100) NOT NULL,
  `jenis_kelamin` enum('L','P') DEFAULT NULL,
  `tempat_lahir` varchar(100) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `kelas` varchar(30) DEFAULT NULL,
  `jurusan` varchar(100) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `status` enum('aktif','lulus','pindah') DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id`, `nis`, `nisn`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `kelas`, `jurusan`, `alamat`, `no_hp`, `status`) VALUES
(1, '1001', '0012345601', 'Ahmad Fauzi', 'L', NULL, NULL, 'XII RPL 2', 'Rekayasa Perangkat Lunak', NULL, NULL, 'aktif'),
(2, '1002', '0012345602', 'Siti Nurhaliza', 'P', NULL, NULL, 'XII RPL 2', 'Rekayasa Perangkat Lunak', NULL, NULL, 'aktif');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('siswa','tu','pejabat','admin') NOT NULL,
  `siswa_id` int(11) DEFAULT NULL,
  `rfid_uid` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `username`, `password`, `role`, `siswa_id`, `rfid_uid`) VALUES
(1, 'Ahmad Fauzi', '1001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa', 1, '0009358107'),
(2, 'Siti Nurhaliza', '1002', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa', 2, NULL),
(3, 'Staf Tata Usaha', 'tu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'tu', NULL, '0087654321'),
(4, 'Drs. Budi Santoso, M.Pd', 'kepsek', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'pejabat', NULL, NULL),
(5, 'Administrator', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `nomor_surat`
--
ALTER TABLE `nomor_surat`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nomor_lengkap` (`nomor_lengkap`),
  ADD UNIQUE KEY `pengajuan_id` (`pengajuan_id`),
  ADD UNIQUE KEY `tahun` (`tahun`,`nomor_urut`);

--
-- Indexes for table `pengajuan_surat`
--
ALTER TABLE `pengajuan_surat`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_registrasi` (`kode_registrasi`),
  ADD KEY `status` (`status`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `riwayat_pengajuan`
--
ALTER TABLE `riwayat_pengajuan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pengajuan_id` (`pengajuan_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nis` (`nis`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `rfid_uid` (`rfid_uid`),
  ADD KEY `siswa_id` (`siswa_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `nomor_surat`
--
ALTER TABLE `nomor_surat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pengajuan_surat`
--
ALTER TABLE `pengajuan_surat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `riwayat_pengajuan`
--
ALTER TABLE `riwayat_pengajuan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `nomor_surat`
--
ALTER TABLE `nomor_surat`
  ADD CONSTRAINT `nomor_surat_ibfk_1` FOREIGN KEY (`pengajuan_id`) REFERENCES `pengajuan_surat` (`id`);

--
-- Constraints for table `pengajuan_surat`
--
ALTER TABLE `pengajuan_surat`
  ADD CONSTRAINT `pengajuan_surat_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `riwayat_pengajuan`
--
ALTER TABLE `riwayat_pengajuan`
  ADD CONSTRAINT `riwayat_pengajuan_ibfk_1` FOREIGN KEY (`pengajuan_id`) REFERENCES `pengajuan_surat` (`id`),
  ADD CONSTRAINT `riwayat_pengajuan_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

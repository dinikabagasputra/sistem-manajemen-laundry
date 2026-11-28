-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 03, 2026 at 12:49 PM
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
-- Database: `db_resiklaundry`
--

-- --------------------------------------------------------

--
-- Table structure for table `layanan`
--

CREATE TABLE `layanan` (
  `id` int(11) NOT NULL,
  `nama_layanan` varchar(100) NOT NULL,
  `jenis_satuan` enum('Kg','Satuan') NOT NULL DEFAULT 'Kg',
  `harga_per_satuan` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `layanan`
--

INSERT INTO `layanan` (`id`, `nama_layanan`, `jenis_satuan`, `harga_per_satuan`) VALUES
(1, 'Cuci Komplit (Cuci + Setrika)', 'Kg', 7000),
(2, 'Cuci Kering', 'Kg', 5000),
(3, 'Setrika Saja', 'Kg', 4000),
(4, 'Cuci Bed Cover', 'Satuan', 25000);

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `alamat` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id`, `nama`, `no_hp`, `alamat`, `created_at`) VALUES
(1, 'Ahmad Fadiel Kurniawan', '081233966798', 'Ganten, Kerjo, Karanganyar', '2026-10-29 10:29:14'),
(2, 'Alvareza Yasin Aqyas', '085802231152', 'Kateguhan, Tawangsari, Sukoharjo', '2026-10-30 01:53:41'),
(3, 'Fauzan Ramadhana', '087827334522', 'Barakan, Tawangmangu, Karanganyar', '2026-10-30 01:54:25'),
(4, 'Bagas', '085161683004', 'Dayu, Gondangrejo, Karanganyar', '2026-10-30 01:54:51'),
(5, 'Nina Nurcahyaningsih', '081233966798', 'Jambu, Dayu, Gondangrejo, Karanganyar', '2026-10-30 01:55:39'),
(6, 'Arjuna Jlamprong', '082198878453', 'JL. Madukara no 13, Ngamarta', '2026-11-01 05:23:52'),
(7, 'Raden Ontoseno', '081273840023', 'JL. Ngamarta No12, Surakarta', '2026-11-02 21:31:22'),
(8, 'Sadewa ', '085802231152', 'JL. Bumiretawu  No12, Ngamarta', '2026-11-02 21:32:02');

-- --------------------------------------------------------

--
-- Table structure for table `pengaturan_toko`
--

CREATE TABLE `pengaturan_toko` (
  `id` int(11) NOT NULL,
  `nama_toko` varchar(100) NOT NULL,
  `alamat_toko` text NOT NULL,
  `no_telp` varchar(20) NOT NULL,
  `pesan_nota` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengaturan_toko`
--

INSERT INTO `pengaturan_toko` (`id`, `nama_toko`, `alamat_toko`, `no_telp`, `pesan_nota`) VALUES
(1, 'Resik Laundry', 'Jl.Solo-Gemolong, Ngentak, Dayu, Gondangrejo', '085161683004', 'Terima kasih telah mempercayakan cucian Anda di Resik Laundry!');

-- --------------------------------------------------------

--
-- Table structure for table `pengeluaran`
--

CREATE TABLE `pengeluaran` (
  `id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `keterangan` varchar(255) NOT NULL,
  `jumlah_biaya` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengeluaran`
--

INSERT INTO `pengeluaran` (`id`, `tanggal`, `keterangan`, `jumlah_biaya`, `created_at`) VALUES
(1, '2026-11-02', 'pewangi 5l', 50000, '2026-11-02 21:25:12');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int(11) NOT NULL,
  `kode_transaksi` varchar(20) NOT NULL,
  `pelanggan_id` int(11) NOT NULL,
  `layanan_id` int(11) NOT NULL,
  `jumlah` double NOT NULL,
  `total_harga` int(11) NOT NULL,
  `status` enum('Baru','Proses','Selesai','Diambil') DEFAULT 'Baru',
  `tanggal_masuk` date NOT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `status_pembayaran` enum('Belum Lunas','Lunas') DEFAULT 'Belum Lunas'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id`, `kode_transaksi`, `pelanggan_id`, `layanan_id`, `jumlah`, `total_harga`, `status`, `tanggal_masuk`, `tanggal_selesai`, `status_pembayaran`) VALUES
(1, 'TRX-20261029113003', 1, 4, 3.5, 87500, 'Diambil', '2026-10-29', '2026-10-30', 'Lunas'),
(2, 'TRX-20261030025606', 2, 4, 1, 25000, 'Diambil', '2026-10-30', '2026-10-30', 'Lunas'),
(3, 'TRX-20261030025638', 4, 2, 2, 10000, 'Diambil', '2026-10-30', '2026-10-30', 'Lunas'),
(4, 'TRX-20261030025702', 3, 3, 5, 20000, 'Diambil', '2026-10-30', '2026-10-30', 'Lunas'),
(5, 'TRX-20261030025718', 5, 1, 2, 14000, 'Diambil', '2026-10-30', '2026-11-02', 'Lunas'),
(6, 'TRX-20261102223417', 6, 2, 5, 25000, 'Baru', '2026-11-02', NULL, 'Belum Lunas');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `foto` varchar(255) DEFAULT 'default.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama_lengkap`, `foto`) VALUES
(1, 'dinika', 'bagas3021', 'Admin Dinika', 'admin_1793352339.jpg'),
(2, 'bagas', 'bagas2107', 'Admin Bagas', 'admin_1793509889.jpeg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `layanan`
--
ALTER TABLE `layanan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengaturan_toko`
--
ALTER TABLE `pengaturan_toko`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengeluaran`
--
ALTER TABLE `pengeluaran`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_transaksi` (`kode_transaksi`),
  ADD KEY `pelanggan_id` (`pelanggan_id`),
  ADD KEY `layanan_id` (`layanan_id`);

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
-- AUTO_INCREMENT for table `layanan`
--
ALTER TABLE `layanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `pengaturan_toko`
--
ALTER TABLE `pengaturan_toko`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pengeluaran`
--
ALTER TABLE `pengeluaran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transaksi_ibfk_2` FOREIGN KEY (`layanan_id`) REFERENCES `layanan` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

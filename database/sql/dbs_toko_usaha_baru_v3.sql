-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 02, 2026 at 12:15 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dbs_toko_usaha_baru`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `id_barang` int(11) NOT NULL,
  `kode_barang` varchar(30) NOT NULL,
  `nama_barang` varchar(120) NOT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `merek` varchar(50) DEFAULT NULL,
  `variasi` varchar(50) DEFAULT NULL,
  `satuan` varchar(20) DEFAULT NULL,
  `stok_minimum` int(11) DEFAULT 5,
  `harga_jual` decimal(12,2) NOT NULL,
  `status_aktif` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`id_barang`, `kode_barang`, `nama_barang`, `kategori`, `merek`, `variasi`, `satuan`, `stok_minimum`, `harga_jual`, `status_aktif`) VALUES
(1, 'BRG001', 'Fertilizer NPK 16-16-16', 'Pupuk & Pertanian', NULL, NULL, 'Kg', 10, 15000.00, 1),
(2, 'BRG002', 'Beras Premium 5kg', 'Sembako', NULL, NULL, 'Sak', 5, 72000.00, 1),
(3, 'BRG003', 'Minyak Goreng 1L', 'Sembako', NULL, NULL, 'Pouch', 8, 18000.00, 1),
(4, 'BRG004', 'Benih Jagung Manis', 'Bibit & Benih', NULL, NULL, 'Bungkus', 5, 35000.00, 1);

-- --------------------------------------------------------

--
-- Table structure for table `detail_stok`
--

CREATE TABLE `detail_stok` (
  `id_detail_stok` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `periode` date NOT NULL,
  `stok_awal` int(11) DEFAULT 0,
  `total_masuk` int(11) DEFAULT 0,
  `total_keluar` int(11) DEFAULT 0,
  `stok_akhir` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_stok`
--

INSERT INTO `detail_stok` (`id_detail_stok`, `id_barang`, `periode`, `stok_awal`, `total_masuk`, `total_keluar`, `stok_akhir`) VALUES
(1, 1, '2026-11-24', 50, 0, 11, 39),
(2, 2, '2026-11-24', 10, 0, 7, 3),
(3, 3, '2026-11-24', 15, 0, 11, 4),
(4, 4, '2026-11-24', 20, 0, 10, 10);

-- --------------------------------------------------------

--
-- Table structure for table `detail_transaksi`
--

CREATE TABLE `detail_transaksi` (
  `id_detail_transaksi` int(11) NOT NULL,
  `id_transaksi` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `harga_saat_transaksi` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_transaksi`
--

INSERT INTO `detail_transaksi` (`id_detail_transaksi`, `id_transaksi`, `id_barang`, `jumlah`, `harga_saat_transaksi`, `subtotal`) VALUES
(1, 1, 1, 6, 15000.00, 90000.00),
(2, 2, 2, 1, 72000.00, 72000.00),
(3, 2, 3, 1, 18000.00, 18000.00),
(4, 2, 1, 1, 15000.00, 15000.00),
(5, 3, 4, 3, 35000.00, 105000.00),
(6, 4, 3, 1, 18000.00, 18000.00),
(7, 4, 1, 1, 15000.00, 15000.00),
(8, 4, 4, 1, 35000.00, 35000.00),
(9, 5, 4, 1, 35000.00, 35000.00),
(10, 6, 4, 1, 35000.00, 35000.00),
(11, 7, 1, 1, 15000.00, 15000.00),
(12, 8, 1, 1, 15000.00, 15000.00),
(13, 9, 1, 1, 15000.00, 15000.00),
(14, 10, 1, 1, 15000.00, 15000.00),
(15, 11, 4, 2, 35000.00, 70000.00),
(16, 12, 1, 1, 15000.00, 15000.00);

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `id_pengguna` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `kata_sandi` varchar(255) NOT NULL,
  `peran` varchar(15) NOT NULL,
  `status_aktif` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengguna`
--

-- ID-01 (id_pengguna=1) adalah Super Administrator permanen; jangan hapus atau ubah primary key ini.
INSERT INTO `pengguna` (`id_pengguna`, `nama_lengkap`, `username`, `email`, `kata_sandi`, `peran`, `status_aktif`) VALUES
(1, 'Administrator', 'admin', 'admin@usahabaru.com', 'admin123', 'admin', 1),
(2, 'Kasir', 'kasir1', 'kasir@usahabaru.com', 'kasir123', 'kasir', 1);

-- --------------------------------------------------------

--
-- Table structure for table `transaksi_penjualan`
--

CREATE TABLE `transaksi_penjualan` (
  `id_transaksi` int(11) NOT NULL,
  `id_pengguna` int(11) NOT NULL,
  `no_nota` varchar(30) NOT NULL,
  `tanggal_transaksi` datetime NOT NULL,
  `total_harga` decimal(12,2) NOT NULL,
  `jumlah_bayar` decimal(12,2) NOT NULL,
  `kembalian` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi_penjualan`
--

INSERT INTO `transaksi_penjualan` (`id_transaksi`, `id_pengguna`, `no_nota`, `tanggal_transaksi`, `total_harga`, `jumlah_bayar`, `kembalian`) VALUES
(1, 1, 'NOTA-001', '2026-11-24 19:28:03', 90000.00, 100000.00, 10000.00),
(2, 2, 'NOTA-002', '2026-11-24 19:28:03', 105000.00, 110000.00, 5000.00),
(3, 1, 'TRX-261128164721', '2026-11-28 16:47:21', 105000.00, 150000.00, 45000.00),
(4, 1, 'TRX-261128164735', '2026-11-28 16:47:35', 68000.00, 100000.00, 32000.00),
(5, 1, 'TRX-261128164828', '2026-11-28 16:48:28', 35000.00, 50000.00, 15000.00),
(6, 1, 'TRX-261128164959', '2026-11-28 16:49:59', 35000.00, 40000.00, 5000.00),
(7, 1, 'TRX-261128165128', '2026-11-28 16:51:28', 15000.00, 15000.00, 0.00),
(8, 2, 'TRX-261128165842', '2026-11-28 16:58:42', 15000.00, 20000.00, 5000.00),
(9, 1, 'TRX-261128165922', '2026-11-28 16:59:22', 15000.00, 20000.00, 5000.00),
(10, 1, 'TRX-261128170555', '2026-11-28 17:05:55', 15000.00, 20000.00, 5000.00),
(11, 1, 'TRX-261201150602', '2026-12-01 15:06:02', 70000.00, 100000.00, 30000.00),
(12, 1, 'TRX-261201155330', '2026-12-01 15:53:30', 15000.00, 20000.00, 5000.00);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id_barang`),
  ADD UNIQUE KEY `kode_barang` (`kode_barang`);

--
-- Indexes for table `detail_stok`
--
ALTER TABLE `detail_stok`
  ADD PRIMARY KEY (`id_detail_stok`),
  ADD KEY `id_barang` (`id_barang`);

--
-- Indexes for table `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD PRIMARY KEY (`id_detail_transaksi`),
  ADD KEY `id_transaksi` (`id_transaksi`),
  ADD KEY `id_barang` (`id_barang`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id_pengguna`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `transaksi_penjualan`
--
ALTER TABLE `transaksi_penjualan`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD UNIQUE KEY `no_nota` (`no_nota`),
  ADD KEY `id_pengguna` (`id_pengguna`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barang`
--
ALTER TABLE `barang`
  MODIFY `id_barang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `detail_stok`
--
ALTER TABLE `detail_stok`
  MODIFY `id_detail_stok` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  MODIFY `id_detail_transaksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id_pengguna` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `transaksi_penjualan`
--
ALTER TABLE `transaksi_penjualan`
  MODIFY `id_transaksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_stok`
--
ALTER TABLE `detail_stok`
  ADD CONSTRAINT `detail_stok_ibfk_1` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`) ON DELETE CASCADE;

--
-- Constraints for table `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD CONSTRAINT `detail_transaksi_ibfk_1` FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi_penjualan` (`id_transaksi`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_transaksi_ibfk_2` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`);

--
-- Constraints for table `transaksi_penjualan`
--
ALTER TABLE `transaksi_penjualan`
  ADD CONSTRAINT `transaksi_penjualan_ibfk_1` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;


-- =====================================================================
--  UPDATE v2 - Toko Usaha Baru
--  Jalankan SEKALI di phpMyAdmin pada database `dbs_toko_usaha_baru`
--  (tab SQL). Aman dijalankan ulang: tabel memakai IF NOT EXISTS dan
--  barang memakai INSERT IGNORE. Data lama TIDAK dihapus.
-- =====================================================================

-- 1. Distributor (FR-06 / UC-06)
CREATE TABLE IF NOT EXISTS `distributor` (
  `id_distributor` int(11) NOT NULL AUTO_INCREMENT,
  `nama_distributor` varchar(100) NOT NULL,
  `kontak` varchar(50) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `catatan` varchar(255) DEFAULT NULL,
  `status_aktif` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id_distributor`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 2. Barang masuk / pembelian dari distributor (FR-07 / UC-07, dasar laporan pengeluaran FR-12)
CREATE TABLE IF NOT EXISTS `barang_masuk` (
  `id_barang_masuk` int(11) NOT NULL AUTO_INCREMENT,
  `id_distributor` int(11) NOT NULL,
  `id_pengguna` int(11) NOT NULL,
  `no_referensi` varchar(50) DEFAULT NULL,
  `tanggal_masuk` date NOT NULL,
  `total_biaya` decimal(14,2) NOT NULL DEFAULT 0.00,
  `catatan` varchar(255) DEFAULT NULL,
  `dibuat_pada` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_barang_masuk`),
  KEY `id_distributor` (`id_distributor`),
  KEY `id_pengguna` (`id_pengguna`),
  KEY `tanggal_masuk` (`tanggal_masuk`),
  CONSTRAINT `barang_masuk_ibfk_1` FOREIGN KEY (`id_distributor`) REFERENCES `distributor` (`id_distributor`),
  CONSTRAINT `barang_masuk_ibfk_2` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `detail_barang_masuk` (
  `id_detail_masuk` int(11) NOT NULL AUTO_INCREMENT,
  `id_barang_masuk` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `harga_beli` decimal(12,2) NOT NULL,
  `subtotal` decimal(14,2) NOT NULL,
  PRIMARY KEY (`id_detail_masuk`),
  KEY `id_barang_masuk` (`id_barang_masuk`),
  KEY `id_barang` (`id_barang`),
  CONSTRAINT `detail_barang_masuk_ibfk_1` FOREIGN KEY (`id_barang_masuk`) REFERENCES `barang_masuk` (`id_barang_masuk`) ON DELETE CASCADE,
  CONSTRAINT `detail_barang_masuk_ibfk_2` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 3. Riwayat perubahan harga jual (FR-05 / UC-05)
CREATE TABLE IF NOT EXISTS `riwayat_harga` (
  `id_riwayat` int(11) NOT NULL AUTO_INCREMENT,
  `id_barang` int(11) NOT NULL,
  `id_pengguna` int(11) NOT NULL,
  `harga_lama` decimal(12,2) NOT NULL,
  `harga_baru` decimal(12,2) NOT NULL,
  `diubah_pada` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_riwayat`),
  KEY `id_barang` (`id_barang`),
  KEY `id_pengguna` (`id_pengguna`),
  CONSTRAINT `riwayat_harga_ibfk_1` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`) ON DELETE CASCADE,
  CONSTRAINT `riwayat_harga_ibfk_2` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 4. Log penyesuaian stok / opname (FR-08 / UC-08)
CREATE TABLE IF NOT EXISTS `penyesuaian_stok` (
  `id_penyesuaian` int(11) NOT NULL AUTO_INCREMENT,
  `id_barang` int(11) NOT NULL,
  `id_pengguna` int(11) NOT NULL,
  `stok_sistem` int(11) NOT NULL,
  `stok_fisik` int(11) NOT NULL,
  `selisih` int(11) NOT NULL,
  `alasan` varchar(255) NOT NULL,
  `dibuat_pada` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_penyesuaian`),
  KEY `id_barang` (`id_barang`),
  KEY `id_pengguna` (`id_pengguna`),
  CONSTRAINT `penyesuaian_stok_ibfk_1` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`) ON DELETE CASCADE,
  CONSTRAINT `penyesuaian_stok_ibfk_2` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 5. Data tambahan: daftar harga dari foto papan harga toko.
--    Barang yang harganya TIDAK TERBACA di foto diberi harga 0 dan status
--    NONAKTIF (status_aktif = 0). Lengkapi lewat menu Harga Jual lalu
--    aktifkan lewat menu Data Barang. Stok awal semua barang baru = 0
--    (isi lewat Barang Masuk atau Penyesuaian Stok).
INSERT IGNORE INTO `barang` (`kode_barang`, `nama_barang`, `kategori`, `merek`, `variasi`, `satuan`, `stok_minimum`, `harga_jual`, `status_aktif`) VALUES
('BRG005', 'Bablas', 'Obat Pertanian', NULL, NULL, 'Pcs', 5, 60000.00, 1),
('BRG006', 'Basmilang 1 Ltr', 'Obat Pertanian', NULL, NULL, 'Botol', 5, 75000.00, 1),
('BRG007', 'Boom Up', 'Obat Pertanian', NULL, NULL, 'Pcs', 5, 0.00, 0),
('BRG008', 'Crash', 'Obat Pertanian', NULL, NULL, 'Pcs', 5, 0.00, 0),
('BRG009', 'Gempur', 'Obat Pertanian', NULL, NULL, 'Pcs', 5, 70000.00, 1),
('BRG010', 'Glibas', 'Obat Pertanian', NULL, NULL, 'Pcs', 5, 0.00, 0),
('BRG011', 'Pamungkas', 'Obat Pertanian', NULL, NULL, 'Pcs', 5, 0.00, 0),
('BRG012', 'Rambo', 'Obat Pertanian', NULL, NULL, 'Pcs', 5, 90000.00, 1),
('BRG013', 'Rexroot', 'Obat Pertanian', NULL, NULL, 'Pcs', 5, 0.00, 0),
('BRG014', 'Ronda Gold', 'Obat Pertanian', NULL, NULL, 'Pcs', 5, 95000.00, 1),
('BRG015', 'Rose Up', 'Obat Pertanian', NULL, NULL, 'Pcs', 5, 0.00, 0),
('BRG016', 'Roundup 1 Ltr', 'Obat Pertanian', NULL, NULL, 'Botol', 5, 85000.00, 1),
('BRG017', 'Roundup 200 ml', 'Obat Pertanian', NULL, NULL, 'Botol', 5, 28000.00, 1),
('BRG018', 'Sapu Bersih', 'Obat Pertanian', NULL, NULL, 'Pcs', 5, 75000.00, 1),
('BRG019', 'Bravoxone', 'Obat Pertanian', NULL, NULL, 'Pcs', 5, 60000.00, 1),
('BRG020', 'Gramoxone 1 Ltr', 'Obat Pertanian', NULL, NULL, 'Botol', 5, 75000.00, 1),
('BRG021', 'Gramoxone 1/2 Ltr', 'Obat Pertanian', NULL, NULL, 'Botol', 5, 45000.00, 1),
('BRG022', 'Gramoxone 1/4 Ltr', 'Obat Pertanian', NULL, NULL, 'Botol', 5, 30000.00, 1),
('BRG023', 'Herbatop 1 Ltr', 'Obat Pertanian', NULL, NULL, 'Botol', 5, 75000.00, 1),
('BRG024', 'Herbatop 1/2 Ltr', 'Obat Pertanian', NULL, NULL, 'Botol', 5, 40000.00, 1),
('BRG025', 'Maurinho', 'Obat Pertanian', NULL, NULL, 'Pcs', 5, 70000.00, 1),
('BRG026', 'Marzone', 'Obat Pertanian', NULL, NULL, 'Pcs', 5, 80000.00, 1),
('BRG027', 'Narazone', 'Obat Pertanian', NULL, NULL, 'Pcs', 5, 80000.00, 1),
('BRG028', 'Paratop 1 Ltr', 'Obat Pertanian', NULL, NULL, 'Botol', 5, 70000.00, 1),
('BRG029', 'Paratop 1/2 Ltr', 'Obat Pertanian', NULL, NULL, 'Botol', 5, 0.00, 0),
('BRG030', 'Primaxone', 'Obat Pertanian', NULL, NULL, 'Pcs', 5, 0.00, 0),
('BRG031', 'Supretox 1 Ltr', 'Obat Pertanian', NULL, NULL, 'Botol', 5, 65000.00, 1),
('BRG032', 'Supretox 1/2 Ltr', 'Obat Pertanian', NULL, NULL, 'Botol', 5, 40000.00, 1),
('BRG033', 'Tamazone', 'Obat Pertanian', NULL, NULL, 'Pcs', 5, 70000.00, 1),
('BRG034', 'Roundup 4 Ltr', 'Obat Pertanian', NULL, NULL, 'Jerigen', 5, 330000.00, 1),
('BRG035', 'Supremo 4 Ltr', 'Obat Pertanian', NULL, NULL, 'Jerigen', 5, 290000.00, 1),
('BRG036', 'Pamungkas 4 Ltr', 'Obat Pertanian', NULL, NULL, 'Jerigen', 5, 0.00, 0),
('BRG037', 'Supretox 4 Ltr', 'Obat Pertanian', NULL, NULL, 'Jerigen', 5, 240000.00, 1),
('BRG038', 'Primaxone 5 Ltr', 'Obat Pertanian', NULL, NULL, 'Jerigen', 5, 365000.00, 1),
('BRG039', 'Maurinho 4 Ltr', 'Obat Pertanian', NULL, NULL, 'Jerigen', 5, 260000.00, 1),
('BRG040', 'Gramoxone 5 Ltr', 'Obat Pertanian', NULL, NULL, 'Jerigen', 5, 350000.00, 1),
('BRG041', 'Gempur 5 Ltr', 'Obat Pertanian', NULL, NULL, 'Jerigen', 5, 0.00, 0),
('BRG042', 'One-Up 4 Ltr', 'Obat Pertanian', NULL, NULL, 'Jerigen', 5, 300000.00, 1),
('BRG043', 'Gemaxone 4 Ltr', 'Obat Pertanian', NULL, NULL, 'Jerigen', 5, 220000.00, 1),
('BRG044', 'Lindomin 1 Ltr', 'Obat Pertanian', NULL, NULL, 'Botol', 5, 100000.00, 1),
('BRG045', 'Lindomin 400', 'Obat Pertanian', NULL, NULL, 'Botol', 5, 43000.00, 1),
('BRG046', 'Lindomin 200', 'Obat Pertanian', NULL, NULL, 'Botol', 5, 25000.00, 1),
('BRG047', 'Aladin', 'Obat Pertanian', NULL, NULL, 'Pcs', 5, 48000.00, 1),
('BRG048', 'Abolisi', 'Obat Pertanian', NULL, NULL, 'Pcs', 5, 50000.00, 1),
('BRG049', 'Vulgar 400', 'Obat Pertanian', NULL, NULL, 'Botol', 5, 40000.00, 1),
('BRG050', 'Vulgar 1 Ltr', 'Obat Pertanian', NULL, NULL, 'Botol', 5, 90000.00, 1),
('BRG051', 'Petrokum 1 Kg', 'Obat Pertanian', NULL, NULL, 'Bungkus', 5, 40000.00, 1),
('BRG052', 'Broad Plus', 'Obat Pertanian', NULL, NULL, 'Pcs', 5, 0.00, 0),
('BRG053', 'Seldene B', 'Obat Pertanian', NULL, 'B', 'Pcs', 5, 85000.00, 1),
('BRG054', 'Seldene K', 'Obat Pertanian', NULL, 'K', 'Pcs', 5, 25000.00, 1),
('BRG055', 'Sidametrin', 'Obat Pertanian', NULL, NULL, 'Pcs', 5, 35000.00, 1),
('BRG056', 'Spontan B', 'Obat Pertanian', NULL, 'B', 'Pcs', 5, 115000.00, 1),
('BRG057', 'Spontan T', 'Obat Pertanian', NULL, 'T', 'Pcs', 5, 65000.00, 1),
('BRG058', 'Spontan K', 'Obat Pertanian', NULL, 'K', 'Pcs', 5, 32000.00, 1),
('BRG059', 'Super Bionik', 'Obat Pertanian', NULL, NULL, 'Pcs', 5, 35000.00, 1),
('BRG060', 'Tamabass', 'Obat Pertanian', NULL, NULL, 'Pcs', 5, 40000.00, 1),
('BRG061', 'Termiban', 'Obat Pertanian', NULL, NULL, 'Pcs', 5, 25000.00, 1),
('BRG062', 'Top Sin B', 'Obat Pertanian', NULL, 'B', 'Pcs', 5, 80000.00, 1),
('BRG063', 'Top Sin K (200 ml)', 'Obat Pertanian', NULL, 'K', 'Botol', 5, 38000.00, 1),
('BRG064', 'Ultimax B', 'Obat Pertanian', NULL, 'B', 'Pcs', 5, 110000.00, 1),
('BRG065', 'Ultimax K', 'Obat Pertanian', NULL, 'K', 'Pcs', 5, 32000.00, 1),
('BRG066', 'Viper B', 'Obat Pertanian', NULL, 'B', 'Pcs', 5, 100000.00, 1),
('BRG067', 'Viper K', 'Obat Pertanian', NULL, 'K', 'Pcs', 5, 35000.00, 1),
('BRG068', 'Lannete Orange', 'Obat Pertanian', NULL, NULL, 'Pcs', 5, 45000.00, 1),
('BRG069', 'Bestnoid B', 'Obat Pertanian', NULL, 'B', 'Pcs', 5, 70000.00, 1),
('BRG070', 'Bestnoid K', 'Obat Pertanian', NULL, 'K', 'Pcs', 5, 38000.00, 1),
('BRG071', 'Kresnoid B', 'Obat Pertanian', NULL, 'B', 'Pcs', 5, 60000.00, 1),
('BRG072', 'Frenoid K', 'Obat Pertanian', NULL, 'K', 'Pcs', 5, 33000.00, 1),
('BRG073', 'Besistan', 'Obat Pertanian', NULL, NULL, 'Pcs', 5, 52000.00, 1),
('BRG074', 'Regent B', 'Obat Pertanian', NULL, 'B', 'Pcs', 5, 100000.00, 1),
('BRG075', 'Regent T', 'Obat Pertanian', NULL, 'T', 'Pcs', 5, 43000.00, 1),
('BRG076', 'Regent K', 'Obat Pertanian', NULL, 'K', 'Pcs', 5, 23000.00, 1),
('BRG077', 'Furadan B', 'Obat Pertanian', NULL, 'B', 'Pcs', 5, 45000.00, 1),
('BRG078', 'Furadan K', 'Obat Pertanian', NULL, 'K', 'Pcs', 5, 25000.00, 1),
('BRG079', 'Sevin', 'Obat Pertanian', NULL, NULL, 'Pcs', 5, 35000.00, 1),
('BRG080', 'Ratgon', 'Obat Pertanian', NULL, NULL, 'Pcs', 5, 48000.00, 1),
('BRG081', 'Serendy', 'Obat Pertanian', NULL, NULL, 'Pcs', 5, 28000.00, 1),
('BRG082', 'Gandasil', 'Obat Pertanian', NULL, NULL, 'Pcs', 5, 12000.00, 1),
('BRG083', 'Petrokum BZ', 'Obat Pertanian', NULL, 'BZ', 'Bungkus', 5, 45000.00, 1);

-- 6. Pastikan setiap barang punya baris stok (stok awal 0 untuk barang baru)
INSERT INTO `detail_stok` (`id_barang`, `periode`, `stok_awal`, `total_masuk`, `total_keluar`, `stok_akhir`)
SELECT b.`id_barang`, CURDATE(), 0, 0, 0, 0
FROM `barang` b
WHERE b.`id_barang` NOT IN (SELECT `id_barang` FROM `detail_stok`);


-- =====================================================================
--  UPDATE v3 - Penyesuaian dengan ERD Kelompok 1
--  Jalankan SEKALI di phpMyAdmin (tab SQL) pada database
--  `dbs_toko_usaha_baru`, SETELAH update_v2_tabel_baru.sql.
--  Memakai sintaks MariaDB (XAMPP): IF EXISTS / IF NOT EXISTS.
--  Jangan jalankan ulang update_v2 sesudah v3 (v2 membuat ulang
--  penyesuaian_stok yang sudah diganti nama menjadi log_opname).
-- =====================================================================

-- 1. Samakan nama kolom/tabel dengan ERD ------------------------------
ALTER TABLE IF EXISTS `barang_masuk`
  CHANGE COLUMN IF EXISTS `tanggal_masuk` `tanggal` date NOT NULL;
ALTER TABLE IF EXISTS `barang_masuk`
  CHANGE COLUMN IF EXISTS `total_biaya` `total_pembelian` decimal(14,2) NOT NULL DEFAULT 0.00;
ALTER TABLE IF EXISTS `riwayat_harga`
  CHANGE COLUMN IF EXISTS `diubah_pada` `tanggal_ubah` datetime NOT NULL DEFAULT current_timestamp();
ALTER TABLE IF EXISTS `penyesuaian_stok` RENAME TO `log_opname`;
ALTER TABLE IF EXISTS `log_opname`
  CHANGE COLUMN IF EXISTS `id_penyesuaian` `id_opname` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE IF EXISTS `log_opname`
  CHANGE COLUMN IF EXISTS `dibuat_pada` `tanggal` datetime NOT NULL DEFAULT current_timestamp();
ALTER TABLE `distributor` MODIFY `alamat` text DEFAULT NULL, MODIFY `catatan` text DEFAULT NULL;

-- 2. sesi_login (ERD: sesi_login) -------------------------------------
CREATE TABLE IF NOT EXISTS `sesi_login` (
  `id_sesi` int(11) NOT NULL AUTO_INCREMENT,
  `id_pengguna` int(11) NOT NULL,
  `token` varchar(255) NOT NULL,
  `waktu_login` datetime NOT NULL,
  `waktu_berakhir` datetime DEFAULT NULL,
  PRIMARY KEY (`id_sesi`),
  KEY `id_pengguna` (`id_pengguna`),
  KEY `token` (`token`(100)),
  CONSTRAINT `sesi_login_ibfk_1` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 3. Akuntansi sederhana: akun, saldo_akun, jurnal_umum, detail_jurnal ---
CREATE TABLE IF NOT EXISTS `akun` (
  `id_akun` int(11) NOT NULL AUTO_INCREMENT,
  `kode_akun` varchar(10) NOT NULL,
  `nama_akun` varchar(80) NOT NULL,
  `jenis_akun` varchar(20) NOT NULL,
  PRIMARY KEY (`id_akun`),
  UNIQUE KEY `kode_akun` (`kode_akun`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `saldo_akun` (
  `id_saldo` int(11) NOT NULL AUTO_INCREMENT,
  `id_akun` int(11) NOT NULL,
  `periode` date NOT NULL,
  `saldo_awal` decimal(14,2) NOT NULL DEFAULT 0.00,
  `total_debit` decimal(14,2) NOT NULL DEFAULT 0.00,
  `total_kredit` decimal(14,2) NOT NULL DEFAULT 0.00,
  `saldo_akhir` decimal(14,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id_saldo`),
  UNIQUE KEY `akun_periode` (`id_akun`,`periode`),
  CONSTRAINT `saldo_akun_ibfk_1` FOREIGN KEY (`id_akun`) REFERENCES `akun` (`id_akun`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `jurnal_umum` (
  `id_jurnal` int(11) NOT NULL AUTO_INCREMENT,
  `id_transaksi` int(11) DEFAULT NULL,
  `id_barang_masuk` int(11) DEFAULT NULL,
  `tanggal` date NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_jurnal`),
  UNIQUE KEY `id_transaksi` (`id_transaksi`),
  UNIQUE KEY `id_barang_masuk` (`id_barang_masuk`),
  KEY `tanggal` (`tanggal`),
  CONSTRAINT `jurnal_umum_ibfk_1` FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi_penjualan` (`id_transaksi`) ON DELETE CASCADE,
  CONSTRAINT `jurnal_umum_ibfk_2` FOREIGN KEY (`id_barang_masuk`) REFERENCES `barang_masuk` (`id_barang_masuk`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `detail_jurnal` (
  `id_detail_jurnal` int(11) NOT NULL AUTO_INCREMENT,
  `id_jurnal` int(11) NOT NULL,
  `id_akun` int(11) NOT NULL,
  `id_barang` int(11) DEFAULT NULL,
  `debit` decimal(14,2) NOT NULL DEFAULT 0.00,
  `kredit` decimal(14,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id_detail_jurnal`),
  KEY `id_jurnal` (`id_jurnal`),
  KEY `id_akun` (`id_akun`),
  KEY `id_barang` (`id_barang`),
  CONSTRAINT `detail_jurnal_ibfk_1` FOREIGN KEY (`id_jurnal`) REFERENCES `jurnal_umum` (`id_jurnal`) ON DELETE CASCADE,
  CONSTRAINT `detail_jurnal_ibfk_2` FOREIGN KEY (`id_akun`) REFERENCES `akun` (`id_akun`),
  CONSTRAINT `detail_jurnal_ibfk_3` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 4. Bagan akun dasar. Jurnal untuk transaksi/barang masuk yang sudah ada
--    dibuat otomatis oleh aplikasi saat Dashboard/Laporan admin dibuka.
INSERT IGNORE INTO `akun` (`kode_akun`, `nama_akun`, `jenis_akun`) VALUES
('1101', 'Kas', 'Aset'),
('4101', 'Pendapatan Penjualan', 'Pendapatan'),
('5101', 'Beban Pembelian', 'Beban');

-- 5. Perlindungan database untuk Super Administrator ID-01.
-- Untuk database yang sudah terpasang, file ini juga tersedia terpisah:
-- database/sql/protect_super_admin_id01.sql
DROP TRIGGER IF EXISTS `trg_protect_super_admin_id01_delete`;
DELIMITER //
CREATE TRIGGER `trg_protect_super_admin_id01_delete`
BEFORE DELETE ON `pengguna`
FOR EACH ROW
BEGIN
    IF OLD.`id_pengguna` = 1 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Akun ID-01 adalah Super Administrator dan tidak dapat dihapus.';
    END IF;
END//
DELIMITER ;

DROP TRIGGER IF EXISTS `trg_protect_super_admin_id01_update`;
DELIMITER //
CREATE TRIGGER `trg_protect_super_admin_id01_update`
BEFORE UPDATE ON `pengguna`
FOR EACH ROW
BEGIN
    IF OLD.`id_pengguna` = 1 AND (
        NEW.`id_pengguna` <> 1 OR
        NEW.`peran` <> 'admin' OR
        NEW.`status_aktif` <> 1
    ) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Identitas, peran, dan status aktif akun ID-01 tidak boleh diubah.';
    END IF;
END//
DELIMITER ;

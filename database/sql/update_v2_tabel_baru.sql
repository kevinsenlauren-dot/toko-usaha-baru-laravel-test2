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

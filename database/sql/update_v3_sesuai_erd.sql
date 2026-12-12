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

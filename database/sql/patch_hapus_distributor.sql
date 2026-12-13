-- Patch Toko Usaha Baru: izinkan penghapusan master distributor tanpa
-- menghapus riwayat barang masuk/pembelian.
-- Jalankan SATU KALI di phpMyAdmin pada database aktif.
-- Berlaku untuk skema v2/v3 yang memakai constraint barang_masuk_ibfk_1.

ALTER TABLE `barang_masuk`
    DROP FOREIGN KEY `barang_masuk_ibfk_1`;

ALTER TABLE `barang_masuk`
    MODIFY COLUMN `id_distributor` int(11) NULL;

ALTER TABLE `barang_masuk`
    ADD CONSTRAINT `barang_masuk_ibfk_1`
    FOREIGN KEY (`id_distributor`)
    REFERENCES `distributor` (`id_distributor`)
    ON DELETE SET NULL;

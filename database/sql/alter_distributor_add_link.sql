-- Jalankan SATU KALI di phpMyAdmin pada database dbs_toko_usaha_baru.
-- Menambahkan link toko online secara opsional; data distributor lama tetap aman.
ALTER TABLE `distributor`
    ADD COLUMN `link` varchar(500) DEFAULT NULL AFTER `alamat`;

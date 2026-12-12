-- Jalankan satu kali pada database dbs_toko_usaha_baru yang sudah terpasang.
-- ID-01 adalah record pengguna dengan id_pengguna = 1.
-- Trigger ini menjadi lapisan perlindungan database selain validasi controller Laravel.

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

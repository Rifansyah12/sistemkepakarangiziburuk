-- =============================================================
-- MIGRATION: Perbaikan Bug Sistem Pakar Gizi Anak
-- Jalankan query ini di database SEBELUM menggunakan versi baru
-- =============================================================

-- BUG-001 FIX: tambah kolom id_sesi untuk isolasi data per user session
ALTER TABLE `nilai` ADD COLUMN `id_sesi` VARCHAR(128) NOT NULL DEFAULT '' AFTER `nilai`;
ALTER TABLE `nilai_akhir` ADD COLUMN `id_sesi` VARCHAR(128) NOT NULL DEFAULT '' AFTER `nilai_akhir`;

-- Index agar query filter id_sesi lebih cepat
ALTER TABLE `nilai` ADD INDEX `idx_sesi` (`id_sesi`);
ALTER TABLE `nilai_akhir` ADD INDEX `idx_sesi` (`id_sesi`);

-- BUG-005 FIX: update password lama menjadi bcrypt hash
-- Password admin = 'admin' → hash bcrypt
UPDATE `admin` SET `password` = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' WHERE `username` = 'admin';

-- Password pasien 'budi' = '123' → hash bcrypt
UPDATE `pasien` SET `password_user` = '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcfl7p92ldGxad68LjZAc4r0' WHERE `usernameuser` = 'budi';

-- Catatan: untuk pasien/admin baru, gunakan password_hash() di PHP saat menyimpan

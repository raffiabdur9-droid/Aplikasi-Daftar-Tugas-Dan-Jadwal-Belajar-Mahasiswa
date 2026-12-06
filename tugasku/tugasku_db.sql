-- ============================================================
--  Database  : tugasku_db
--  Aplikasi  : Tugasku (PHP + MySQL/MariaDB)
--  Cara pakai: phpMyAdmin > Import > pilih file ini > Kirim/Go
-- ============================================================

CREATE DATABASE IF NOT EXISTS `tugasku_db`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `tugasku_db`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `jadwal`;
DROP TABLE IF EXISTS `tugas`;
DROP TABLE IF EXISTS `profil_mahasiswa`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;

-- ------------------------------------------------------------
--  Tabel users : data login (register / login / lupa password)
-- ------------------------------------------------------------
CREATE TABLE `users` (
  `id`       INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`     VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL COMMENT 'hash dari password_hash()',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_users_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
--  Tabel profil_mahasiswa : data profil (satu baris per user)
-- ------------------------------------------------------------
CREATE TABLE `profil_mahasiswa` (
  `user_id`      INT UNSIGNED NOT NULL,
  `nama_lengkap` VARCHAR(150) NOT NULL DEFAULT '',
  `nim`          VARCHAR(30)  NOT NULL DEFAULT '',
  `alamat`       VARCHAR(255) NOT NULL DEFAULT '',
  PRIMARY KEY (`user_id`),
  CONSTRAINT `fk_profil_user` FOREIGN KEY (`user_id`)
    REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
--  Tabel tugas : daftar tugas kuliah
-- ------------------------------------------------------------
CREATE TABLE `tugas` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`     INT UNSIGNED NOT NULL,
  `nama_tugas`  VARCHAR(200) NOT NULL,
  `mata_kuliah` VARCHAR(200) NOT NULL,
  `deadline`    DATE         NOT NULL,
  `status`      ENUM('Belum Selesai','Selesai') NOT NULL DEFAULT 'Belum Selesai',
  PRIMARY KEY (`id`),
  KEY `idx_tugas_user_deadline` (`user_id`, `deadline`),
  KEY `idx_tugas_user_status` (`user_id`, `status`),
  CONSTRAINT `fk_tugas_user` FOREIGN KEY (`user_id`)
    REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
--  Tabel jadwal : jadwal kuliah mingguan (Senin - Jumat)
-- ------------------------------------------------------------
CREATE TABLE `jadwal` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`     INT UNSIGNED NOT NULL,
  `hari`        ENUM('Senin','Selasa','Rabu','Kamis','Jumat') NOT NULL DEFAULT 'Senin',
  `mata_kuliah` VARCHAR(200) NOT NULL,
  `jam_mulai`   TIME         NOT NULL,
  `jam_selesai` TIME         NOT NULL,
  `ruangan`     VARCHAR(50)  NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_jadwal_user_hari` (`user_id`, `hari`, `jam_mulai`),
  CONSTRAINT `fk_jadwal_user` FOREIGN KEY (`user_id`)
    REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

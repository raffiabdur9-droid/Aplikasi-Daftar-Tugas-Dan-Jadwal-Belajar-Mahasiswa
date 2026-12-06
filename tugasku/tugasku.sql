-- Import file ini lewat phpMyAdmin (tab Import) atau: mysql -u root < tugasku.sql
CREATE DATABASE IF NOT EXISTS tugasku_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tugasku_db;

CREATE TABLE IF NOT EXISTS users (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name         VARCHAR(100) NOT NULL,
  password     VARCHAR(255) NOT NULL,
  nama_lengkap VARCHAR(150) NOT NULL DEFAULT '',
  nim          VARCHAR(30)  NOT NULL DEFAULT '',
  alamat       VARCHAR(255) NOT NULL DEFAULT '',
  UNIQUE KEY uq_users_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS tugas (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  user_id     INT UNSIGNED NOT NULL,
  nama_tugas  VARCHAR(200) NOT NULL,
  mata_kuliah VARCHAR(150) NOT NULL,
  deadline    DATE NOT NULL,
  status      ENUM('Belum Selesai','Selesai') NOT NULL DEFAULT 'Belum Selesai',
  KEY idx_tugas_user (user_id, deadline),
  CONSTRAINT fk_tugas_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS jadwal (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  user_id     INT UNSIGNED NOT NULL,
  hari        ENUM('Senin','Selasa','Rabu','Kamis','Jumat') NOT NULL,
  mata_kuliah VARCHAR(150) NOT NULL,
  jam_mulai   TIME NOT NULL,
  jam_selesai TIME NOT NULL,
  ruangan     VARCHAR(50) NOT NULL,
  KEY idx_jadwal_user (user_id, hari),
  CONSTRAINT fk_jadwal_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================================
-- SmartTone - Database Schema
-- Database: db_smarttone
-- Engine: MySQL (mysqli) - sesuai batasan teknis praktikum
-- =====================================================================

CREATE DATABASE IF NOT EXISTS db_smarttone
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE db_smarttone;

-- ---------------------------------------------------------------------
-- Tabel: users
-- Password disimpan sebagai hash MD5 (32 karakter) sesuai batasan teknis
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS users;
CREATE TABLE users (
  id_user   INT AUTO_INCREMENT PRIMARY KEY,
  username  VARCHAR(50)  NOT NULL UNIQUE,
  password  VARCHAR(32)  NOT NULL COMMENT 'MD5 hash, 32 karakter',
  role      ENUM('admin','user') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- Tabel: songs
-- Menyimpan backing track latihan vokal
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS songs;
CREATE TABLE songs (
  id_song          INT AUTO_INCREMENT PRIMARY KEY,
  title            VARCHAR(100) NOT NULL,
  artist           VARCHAR(100) NOT NULL,
  file_path        VARCHAR(255) NOT NULL,
  vocal_guide_json TEXT NULL,
  created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- Seed data users (password di-hash via MD5() bawaan MySQL)
--   admin / admin123  -> role admin
--   user  / user123   -> role user
-- ---------------------------------------------------------------------
INSERT INTO users (username, password, role) VALUES
('admin', MD5('admin123'), 'admin'),
('user',  MD5('user123'),  'user');

-- ---------------------------------------------------------------------
-- Seed data songs (file_path menunjuk folder assets/audio/)
-- Catatan: file mp3 fisik harus disediakan manual di assets/audio/
-- ---------------------------------------------------------------------
INSERT INTO songs (title, artist, file_path) VALUES
('Vocal Warmup Scale', 'SmartTone', 'assets/audio/warmup-scale.mp3'),
('Humming Drill',      'SmartTone', 'assets/audio/humming-drill.mp3');

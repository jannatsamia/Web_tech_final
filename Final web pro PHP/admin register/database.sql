-- ============================================================
-- Bhromon Sathi  |  database.sql  |  ADMIN REGISTRATION section
-- Import with phpMyAdmin (Import tab) or:  mysql -u root -p < database.sql
-- Safe to import more than once (uses IF NOT EXISTS / INSERT IGNORE).
-- ============================================================

CREATE DATABASE IF NOT EXISTS bhromon_sathi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bhromon_sathi;
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS admins (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name          VARCHAR(100) NOT NULL,
  email         VARCHAR(150) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  phone         VARCHAR(11)  NOT NULL,
  admin_code    VARCHAR(30)  NOT NULL,
  created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_admins_email (email),
  UNIQUE KEY uq_admins_code (admin_code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Admin IDs that are allowed to register (one-time use)
CREATE TABLE IF NOT EXISTS authorized_admins (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  admin_code VARCHAR(30)  NOT NULL,
  is_used    TINYINT(1)   NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  UNIQUE KEY uq_authorized_code (admin_code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO authorized_admins (admin_code) VALUES
  ('ADM-1001'), ('ADM-1002'), ('ADM-1003');

-- ============================================================
-- Bhromon Sathi  |  database.sql  |  HOTEL REGISTRATION section
-- Import with phpMyAdmin (Import tab) or:  mysql -u root -p < database.sql
-- Safe to import more than once (uses IF NOT EXISTS / INSERT IGNORE).
-- ============================================================

CREATE DATABASE IF NOT EXISTS bhromon_sathi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bhromon_sathi;
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS hotels (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  hotel_code    VARCHAR(12)  DEFAULT NULL,          -- e.g. HTL-1001 (set after insert)
  name          VARCHAR(150) NOT NULL,
  email         VARCHAR(150) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  phone         VARCHAR(11)  NOT NULL,
  website       VARCHAR(255) DEFAULT NULL,
  license_no    VARCHAR(60)  NOT NULL,
  address       TEXT         NOT NULL,
  postal_code   CHAR(4)      NOT NULL,
  status        ENUM('active','blocked') NOT NULL DEFAULT 'active',
  created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_hotels_email (email),
  UNIQUE KEY uq_hotels_license (license_no),
  UNIQUE KEY uq_hotels_code (hotel_code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

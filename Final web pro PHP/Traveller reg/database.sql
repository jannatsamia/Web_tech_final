-- ============================================================
-- Bhromon Sathi  |  database.sql  |  TRAVELLER REGISTRATION section
-- Import with phpMyAdmin (Import tab) or:  mysql -u root -p < database.sql
-- Safe to import more than once (uses IF NOT EXISTS / INSERT IGNORE).
-- ============================================================

CREATE DATABASE IF NOT EXISTS bhromon_sathi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bhromon_sathi;
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS travellers (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name          VARCHAR(100) NOT NULL,
  email         VARCHAR(150) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  nid           VARCHAR(17)  NOT NULL,
  phone         VARCHAR(11)  NOT NULL,
  dob           DATE         NOT NULL,
  gender        ENUM('Male','Female','Others') NOT NULL,
  nationality   ENUM('Bangladeshi','Foreigner') NOT NULL,
  address       TEXT         NOT NULL,
  postal_code   CHAR(4)      NOT NULL,
  status        ENUM('active','blocked') NOT NULL DEFAULT 'active',
  created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_travellers_email (email),
  UNIQUE KEY uq_travellers_nid (nid)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

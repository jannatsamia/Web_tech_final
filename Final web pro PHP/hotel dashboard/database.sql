-- ============================================================
-- Bhromon Sathi  |  database.sql  |  HOTEL DASHBOARD section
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

CREATE TABLE IF NOT EXISTS rooms (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  hotel_id    INT UNSIGNED NOT NULL,
  name        VARCHAR(100) NOT NULL,
  type        ENUM('Standard','Deluxe','Suite') NOT NULL,
  price       DECIMAL(10,2) NOT NULL,
  max_guests  TINYINT UNSIGNED NOT NULL,
  available   INT UNSIGNED NOT NULL DEFAULT 0,
  facilities  VARCHAR(255) DEFAULT NULL,           -- comma separated: AC,WiFi,Breakfast,Sea View
  description TEXT,
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_rooms_hotel (hotel_id),
  CONSTRAINT fk_rooms_hotel FOREIGN KEY (hotel_id) REFERENCES hotels(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Guest bookings for hotel rooms (shown in the hotel dashboard)
CREATE TABLE IF NOT EXISTS room_bookings (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  hotel_id     INT UNSIGNED NOT NULL,
  room_id      INT UNSIGNED NOT NULL,
  traveller_id INT UNSIGNED DEFAULT NULL,
  guest_name   VARCHAR(100) NOT NULL,
  check_in     DATE NOT NULL,
  nights       TINYINT UNSIGNED NOT NULL DEFAULT 1,
  total_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
  status       ENUM('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending',
  created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_rb_hotel (hotel_id),
  KEY idx_rb_room (room_id),
  CONSTRAINT fk_rb_hotel    FOREIGN KEY (hotel_id)     REFERENCES hotels(id)     ON DELETE CASCADE,
  CONSTRAINT fk_rb_room     FOREIGN KEY (room_id)      REFERENCES rooms(id)      ON DELETE CASCADE,
  CONSTRAINT fk_rb_traveller FOREIGN KEY (traveller_id) REFERENCES travellers(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

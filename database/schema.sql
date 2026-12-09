-- ============================================================================
-- Chacha The Ambassador Safaris & Zanzibar Tours — MySQL 8 Database Schema
-- Charset: utf8mb4 / Engine: InnoDB
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `chachatheambassadorsafaris_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `chachatheambassadorsafaris_db`;

-- 1. Admin Users (hashed passwords only; never exposed to client code)
CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(64) NOT NULL,
  `email` VARCHAR(160) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `last_login_at` DATETIME NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_admins_username` (`username`),
  UNIQUE KEY `uq_admins_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Dynamic Site Settings (brand logos, contact NAP, booking recipients)
CREATE TABLE IF NOT EXISTS `site_settings` (
  `setting_key` VARCHAR(64) NOT NULL,
  `setting_value` TEXT NOT NULL,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Tour & Safari Packages (60 SEO packages, zero keyword cannibalisation)
CREATE TABLE IF NOT EXISTS `packages` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(140) NOT NULL,
  `primary_keyword` VARCHAR(160) NOT NULL,
  `search_intent` VARCHAR(120) NOT NULL,
  `category` ENUM(
    'day-tours',
    'luxury-experiences',
    'hiking-trekking',
    'zanzibar-culture',
    'northern-circuit'
  ) NOT NULL,
  `category_label` VARCHAR(80) NOT NULL,
  `title` VARCHAR(180) NOT NULL,
  `h1` VARCHAR(190) NOT NULL,
  `meta_title` VARCHAR(160) NOT NULL,
  `meta_description` VARCHAR(260) NOT NULL,
  `aeo_answer` VARCHAR(340) NOT NULL,
  `duration` VARCHAR(64) NOT NULL,
  `price_usd` INT UNSIGNED NOT NULL,
  `parks_summary` VARCHAR(220) NOT NULL,
  `start_end` VARCHAR(140) NOT NULL,
  `best_time` VARCHAR(140) NOT NULL,
  `rating_label` VARCHAR(64) NOT NULL DEFAULT '5.0 (Verified Guests)',
  `tagline` VARCHAR(240) NOT NULL DEFAULT '',
  `body_copy` TEXT NOT NULL,
  `highlights_json` JSON NOT NULL,
  `itinerary_json` JSON NOT NULL,
  `inclusions_json` JSON NOT NULL,
  `exclusions_json` JSON NOT NULL,
  `related_slugs_json` JSON NOT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `image_alt` VARCHAR(220) NOT NULL,
  `is_published` TINYINT(1) NOT NULL DEFAULT 1,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `sort_order` INT NOT NULL DEFAULT 100,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_packages_slug` (`slug`),
  UNIQUE KEY `uq_packages_primary_keyword` (`primary_keyword`),
  KEY `idx_packages_cat_pub` (`category`, `is_published`, `sort_order`),
  KEY `idx_packages_featured` (`is_featured`, `is_published`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Blog Posts & Travel Stories
CREATE TABLE IF NOT EXISTS `stories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(140) NOT NULL,
  `primary_keyword` VARCHAR(160) NOT NULL DEFAULT '',
  `category` VARCHAR(100) NOT NULL,
  `title` VARCHAR(190) NOT NULL,
  `h1` VARCHAR(190) NOT NULL,
  `meta_title` VARCHAR(160) NOT NULL,
  `meta_description` VARCHAR(260) NOT NULL,
  `aeo_answer` VARCHAR(360) NOT NULL,
  `author_name` VARCHAR(120) NOT NULL DEFAULT 'Chacha The Ambassador Guide',
  `author_role` VARCHAR(120) NOT NULL DEFAULT 'Founder & Master Guide',
  `read_time` VARCHAR(40) NOT NULL DEFAULT '6 Min Read',
  `excerpt` TEXT NOT NULL,
  `body_blocks_json` JSON NOT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `image_alt` VARCHAR(220) NOT NULL,
  `is_published` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_stories_slug` (`slug`),
  KEY `idx_stories_pub_created` (`is_published`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Booking & Tour Inquiries
CREATE TABLE IF NOT EXISTS `inquiries` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `reference_code` VARCHAR(32) NOT NULL,
  `package_id` INT UNSIGNED NULL DEFAULT NULL,
  `package_title` VARCHAR(200) NOT NULL,
  `adults` SMALLINT UNSIGNED NOT NULL DEFAULT 2,
  `kids` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `travel_date` DATE NULL DEFAULT NULL,
  `full_name` VARCHAR(140) NOT NULL,
  `country` VARCHAR(100) NOT NULL,
  `whatsapp` VARCHAR(60) NOT NULL,
  `email` VARCHAR(160) NOT NULL,
  `message` TEXT NULL,
  `status` ENUM('unread', 'read') NOT NULL DEFAULT 'unread',
  `email_sent` TINYINT(1) NOT NULL DEFAULT 0,
  `email_error` VARCHAR(255) NULL DEFAULT NULL,
  `ip_address` VARCHAR(64) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_inquiries_ref` (`reference_code`),
  KEY `idx_inquiries_status_created` (`status`, `created_at`),
  KEY `idx_inquiries_pkg` (`package_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

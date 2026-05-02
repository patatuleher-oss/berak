-- OTPVerify Database Schema (MySQL 5.7+/8+)
-- Run via /install.php?token=...&action=migrate

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `settings` (
  `key` VARCHAR(100) NOT NULL PRIMARY KEY,
  `value` LONGTEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(190) NOT NULL UNIQUE,
  `pin_hash` VARCHAR(255) NOT NULL,
  `balance` DECIMAL(14,4) NOT NULL DEFAULT 0,
  `total_deposit` DECIMAL(14,4) NOT NULL DEFAULT 0,
  `total_orders` INT UNSIGNED NOT NULL DEFAULT 0,
  `is_admin` TINYINT(1) NOT NULL DEFAULT 0,
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  `referrer_id` BIGINT UNSIGNED NULL,
  `referral_code` VARCHAR(20) NOT NULL UNIQUE,
  `webhook_url` VARCHAR(255) NULL,
  `last_login_at` DATETIME NULL,
  `last_login_ip` VARCHAR(64) NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY (`referrer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `password_resets` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(190) NOT NULL,
  `token` VARCHAR(100) NOT NULL,
  `expires_at` DATETIME NOT NULL,
  `used` TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY (`token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `providers` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(40) NOT NULL UNIQUE,
  `name` VARCHAR(100) NOT NULL,
  `enabled` TINYINT(1) NOT NULL DEFAULT 1,
  `priority` INT NOT NULL DEFAULT 100,
  `api_key` TEXT NULL,
  `currency` VARCHAR(8) NOT NULL DEFAULT 'IDR',
  `health_score` TINYINT NOT NULL DEFAULT 100,
  `total_orders` INT NOT NULL DEFAULT 0,
  `success_orders` INT NOT NULL DEFAULT 0,
  `failed_orders` INT NOT NULL DEFAULT 0,
  `last_balance` DECIMAL(14,4) NULL,
  `last_balance_at` DATETIME NULL,
  `last_sync_at` DATETIME NULL,
  `notes` TEXT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `inventory_cache_master` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `service_slug` VARCHAR(80) NOT NULL,
  `service_name` VARCHAR(120) NOT NULL,
  `country_slug` VARCHAR(80) NOT NULL,
  `country_name` VARCHAR(120) NOT NULL,
  `provider_code` VARCHAR(40) NOT NULL,
  `operator` VARCHAR(80) NOT NULL DEFAULT 'any',
  `provider_service_id` VARCHAR(120) NULL,
  `provider_country_id` VARCHAR(120) NULL,
  `cost_idr` DECIMAL(14,4) NOT NULL DEFAULT 0,
  `cost_usd` DECIMAL(14,4) NOT NULL DEFAULT 0,
  `price_usd` DECIMAL(14,4) NOT NULL DEFAULT 0,
  `stock` INT NOT NULL DEFAULT 0,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_combo` (`provider_code`,`service_slug`,`country_slug`,`operator`),
  KEY (`service_slug`),
  KEY (`country_slug`),
  KEY (`stock`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `inventory_cache_otpcepat` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `service_id` VARCHAR(80) NOT NULL,
  `service_name` VARCHAR(190) NOT NULL,
  `country_id` VARCHAR(80) NOT NULL,
  `country_name` VARCHAR(120) NOT NULL,
  `operator_id` VARCHAR(80) NOT NULL DEFAULT 'random',
  `cost_idr` DECIMAL(14,4) NOT NULL DEFAULT 0,
  `stock` INT NOT NULL DEFAULT 0,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY (`service_id`,`country_id`,`operator_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `inventory_cache_ditznesia` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `service_id` VARCHAR(80) NOT NULL,
  `service_name` VARCHAR(190) NOT NULL,
  `country_id` VARCHAR(80) NOT NULL,
  `country_name` VARCHAR(120) NOT NULL,
  `operator_id` VARCHAR(80) NOT NULL DEFAULT 'any',
  `cost_idr` DECIMAL(14,4) NOT NULL DEFAULT 0,
  `stock` INT NOT NULL DEFAULT 0,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY (`service_id`,`country_id`,`operator_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `inventory_cache_otpku` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `service_id` VARCHAR(80) NOT NULL,
  `service_name` VARCHAR(190) NOT NULL,
  `country_id` VARCHAR(80) NOT NULL,
  `country_name` VARCHAR(120) NOT NULL,
  `operator_id` VARCHAR(80) NOT NULL DEFAULT 'any',
  `cost_idr` DECIMAL(14,4) NOT NULL DEFAULT 0,
  `stock` INT NOT NULL DEFAULT 0,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY (`service_id`,`country_id`,`operator_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `inventory_cache_herosms` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `service_id` VARCHAR(80) NOT NULL,
  `service_name` VARCHAR(190) NOT NULL,
  `country_id` VARCHAR(80) NOT NULL,
  `country_name` VARCHAR(120) NOT NULL,
  `operator_id` VARCHAR(80) NOT NULL DEFAULT 'any',
  `cost_usd` DECIMAL(14,4) NOT NULL DEFAULT 0,
  `cost_idr` DECIMAL(14,4) NOT NULL DEFAULT 0,
  `stock` INT NOT NULL DEFAULT 0,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY (`service_id`,`country_id`,`operator_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `inventory_cache_fivesim` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `product` VARCHAR(120) NOT NULL,
  `country` VARCHAR(120) NOT NULL,
  `operator` VARCHAR(80) NOT NULL DEFAULT 'any',
  `cost_usd` DECIMAL(14,4) NOT NULL DEFAULT 0,
  `stock` INT NOT NULL DEFAULT 0,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY (`product`,`country`,`operator`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `service_pin` (
  `user_id` BIGINT UNSIGNED NOT NULL,
  `service_slug` VARCHAR(80) NOT NULL,
  `country_slug` VARCHAR(80) NOT NULL,
  `provider_code` VARCHAR(40) NOT NULL,
  `pinned_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`,`service_slug`,`country_slug`,`provider_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `orders` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `provider_code` VARCHAR(40) NOT NULL,
  `provider_order_id` VARCHAR(190) NULL,
  `service_slug` VARCHAR(80) NOT NULL,
  `service_name` VARCHAR(120) NOT NULL,
  `country_slug` VARCHAR(80) NOT NULL,
  `country_name` VARCHAR(120) NOT NULL,
  `operator` VARCHAR(80) NOT NULL DEFAULT 'any',
  `phone_number` VARCHAR(40) NULL,
  `price_usd` DECIMAL(14,4) NOT NULL,
  `cost_usd` DECIMAL(14,4) NOT NULL DEFAULT 0,
  `status` ENUM('waiting','received','expired','cancelled','failed') NOT NULL DEFAULT 'waiting',
  `sms_text` TEXT NULL,
  `sms_code` VARCHAR(40) NULL,
  `debited` TINYINT(1) NOT NULL DEFAULT 0,
  `expires_at` DATETIME NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `received_at` DATETIME NULL,
  `cancellable_after` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY (`user_id`),
  KEY (`status`),
  KEY (`provider_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `deposits` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `gateway` VARCHAR(40) NOT NULL,
  `amount_usd` DECIMAL(14,4) NOT NULL,
  `link_id` VARCHAR(120) NULL,
  `payment_url` VARCHAR(500) NULL,
  `status` ENUM('pending','completed','expired','cancelled','failed') NOT NULL DEFAULT 'pending',
  `expires_at` DATETIME NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `completed_at` DATETIME NULL,
  `payload` LONGTEXT NULL,
  PRIMARY KEY (`id`),
  KEY (`user_id`),
  KEY (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `audit_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NULL,
  `type` VARCHAR(64) NOT NULL,
  `message` VARCHAR(1000) NULL,
  `context` LONGTEXT NULL,
  `ip` VARCHAR(64) NULL,
  `ua` VARCHAR(255) NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY (`type`),
  KEY (`user_id`),
  KEY (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `webhook_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `direction` ENUM('inbound','outbound') NOT NULL,
  `endpoint` VARCHAR(255) NULL,
  `status_code` INT NULL,
  `payload` LONGTEXT NULL,
  `response` LONGTEXT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `tickets` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `subject` VARCHAR(190) NOT NULL,
  `status` ENUM('open','answered','closed') NOT NULL DEFAULT 'open',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `ticket_messages` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `ticket_id` BIGINT UNSIGNED NOT NULL,
  `sender` ENUM('user','admin') NOT NULL,
  `body` LONGTEXT NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY (`ticket_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `blog_posts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(190) NOT NULL UNIQUE,
  `title` VARCHAR(190) NOT NULL,
  `excerpt` VARCHAR(500) NULL,
  `content` LONGTEXT NOT NULL,
  `meta_title` VARCHAR(190) NULL,
  `meta_description` VARCHAR(500) NULL,
  `og_image` VARCHAR(255) NULL,
  `status` ENUM('draft','published') NOT NULL DEFAULT 'draft',
  `published_at` DATETIME NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `referrals` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `referrer_id` BIGINT UNSIGNED NOT NULL,
  `referred_id` BIGINT UNSIGNED NOT NULL,
  `commission_usd` DECIMAL(14,4) NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY (`referred_id`),
  KEY (`referrer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `popup` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `enabled` TINYINT(1) NOT NULL DEFAULT 0,
  `image_url` VARCHAR(255) NULL,
  `link_url` VARCHAR(255) NULL,
  `close_button` TINYINT(1) NOT NULL DEFAULT 1,
  `dismiss_days` INT NOT NULL DEFAULT 7,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

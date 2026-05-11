-- ============================================================
-- MBG Insights Hub — Database SQL
-- Import file ini di phpMyAdmin
-- ============================================================

-- Buat database
CREATE DATABASE IF NOT EXISTS `mbg_hub` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `mbg_hub`;

-- ============================================================
-- TABEL STRUKTUR
-- ============================================================

-- 1. Users (Laravel default)
CREATE TABLE IF NOT EXISTS `users` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
    `password` VARCHAR(255) NOT NULL,
    `remember_token` VARCHAR(100) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Password Reset Tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
    `email` VARCHAR(255) NOT NULL,
    `token` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Sessions
CREATE TABLE IF NOT EXISTS `sessions` (
    `id` VARCHAR(255) NOT NULL,
    `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `ip_address` VARCHAR(45) NULL DEFAULT NULL,
    `user_agent` TEXT NULL,
    `payload` LONGTEXT NOT NULL,
    `last_activity` INT NOT NULL,
    PRIMARY KEY (`id`),
    KEY `sessions_user_id_index` (`user_id`),
    KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Cache
CREATE TABLE IF NOT EXISTS `cache` (
    `key` VARCHAR(255) NOT NULL,
    `value` MEDIUMTEXT NOT NULL,
    `expiration` INT NOT NULL,
    PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cache_locks` (
    `key` VARCHAR(255) NOT NULL,
    `owner` VARCHAR(255) NOT NULL,
    `expiration` INT NOT NULL,
    PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Jobs
CREATE TABLE IF NOT EXISTS `jobs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `queue` VARCHAR(255) NOT NULL,
    `payload` LONGTEXT NOT NULL,
    `attempts` TINYINT UNSIGNED NOT NULL,
    `reserved_at` INT UNSIGNED NULL DEFAULT NULL,
    `available_at` INT UNSIGNED NOT NULL,
    `created_at` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `job_batches` (
    `id` VARCHAR(255) NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `total_jobs` INT NOT NULL,
    `pending_jobs` INT NOT NULL,
    `failed_jobs` INT NOT NULL,
    `failed_job_ids` LONGTEXT NOT NULL,
    `options` MEDIUMTEXT NULL,
    `cancelled_at` INT NULL DEFAULT NULL,
    `created_at` INT NOT NULL,
    `finished_at` INT NULL DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `failed_jobs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `uuid` VARCHAR(255) NOT NULL,
    `connection` TEXT NOT NULL,
    `queue` TEXT NOT NULL,
    `payload` LONGTEXT NOT NULL,
    `exception` LONGTEXT NOT NULL,
    `failed_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Migrations
CREATE TABLE IF NOT EXISTS `migrations` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `migration` VARCHAR(255) NOT NULL,
    `batch` INT NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABEL MBG (Domain Tables)
-- ============================================================

-- 7. Menu Items
CREATE TABLE IF NOT EXISTS `menu_items` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(150) NOT NULL,
    `category` ENUM('Menu Utama','Pelengkap') NOT NULL,
    `calories` SMALLINT UNSIGNED NOT NULL,
    `protein` DECIMAL(5,1) NOT NULL,
    `fat` DECIMAL(5,1) NOT NULL,
    `carbs` DECIMAL(5,1) NOT NULL,
    `fiber` DECIMAL(5,1) NOT NULL,
    `description` TEXT NULL,
    `emoji` VARCHAR(10) NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Recipes
CREATE TABLE IF NOT EXISTS `recipes` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(150) NOT NULL,
    `time_minutes` SMALLINT UNSIGNED NOT NULL,
    `servings` SMALLINT UNSIGNED NOT NULL DEFAULT 50,
    `description` TEXT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Recipe Ingredients
CREATE TABLE IF NOT EXISTS `recipe_ingredients` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `recipe_id` BIGINT UNSIGNED NOT NULL,
    `name` VARCHAR(100) NOT NULL,
    `order` TINYINT UNSIGNED DEFAULT 0,
    PRIMARY KEY (`id`),
    KEY `recipe_ingredients_recipe_id_foreign` (`recipe_id`),
    CONSTRAINT `recipe_ingredients_recipe_id_foreign`
        FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Recipe Steps
CREATE TABLE IF NOT EXISTS `recipe_steps` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `recipe_id` BIGINT UNSIGNED NOT NULL,
    `instruction` TEXT NOT NULL,
    `order` TINYINT UNSIGNED DEFAULT 0,
    PRIMARY KEY (`id`),
    KEY `recipe_steps_recipe_id_foreign` (`recipe_id`),
    CONSTRAINT `recipe_steps_recipe_id_foreign`
        FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. Inventory Items
CREATE TABLE IF NOT EXISTS `inventory_items` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `sku` VARCHAR(20) NOT NULL,
    `name` VARCHAR(150) NOT NULL,
    `category` VARCHAR(80) NOT NULL,
    `supplier` VARCHAR(150) NOT NULL,
    `stock` INT UNSIGNED NOT NULL DEFAULT 0,
    `reorder_point` INT UNSIGNED NOT NULL DEFAULT 0,
    `unit_price` DECIMAL(10,2) NOT NULL,
    `currency` CHAR(3) NOT NULL DEFAULT 'IDR',
    `status` ENUM('active','backordered','discontinued') NOT NULL DEFAULT 'active',
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `inventory_items_sku_unique` (`sku`),
    KEY `inventory_items_category_index` (`category`),
    KEY `inventory_items_status_index` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 12. Contact Messages
CREATE TABLE IF NOT EXISTS `contact_messages` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(150) NOT NULL,
    `organization` VARCHAR(150) NULL,
    `type` ENUM('school','supplier','other') NOT NULL DEFAULT 'other',
    `message` TEXT NOT NULL,
    `status` ENUM('new','read','replied') NOT NULL DEFAULT 'new',
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `contact_messages_status_index` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 13. Program Stats
CREATE TABLE IF NOT EXISTS `program_stats` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `recorded_date` DATE NOT NULL,
    `schools` INT UNSIGNED NOT NULL DEFAULT 0,
    `students_per_day` INT UNSIGNED NOT NULL DEFAULT 0,
    `partners` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    `meals_served` BIGINT UNSIGNED NOT NULL DEFAULT 0,
    `portions_today` INT UNSIGNED NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `program_stats_recorded_date_unique` (`recorded_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- DATA SEED
-- ============================================================

-- Admin User (password: "password")
INSERT INTO `users` (`name`, `email`, `email_verified_at`, `password`, `created_at`, `updated_at`) VALUES
('Admin MBG', 'admin@mbg.id', NOW(), '$2y$12$LeMBFxAFv0fEbTrsGVORKu5sSXRjbJJGzB/r/YjOcKjHzcYlqN7Vm', NOW(), NOW());

-- Menu Items
INSERT INTO `menu_items` (`name`,`category`,`calories`,`protein`,`fat`,`carbs`,`fiber`,`description`,`emoji`,`is_active`,`created_at`,`updated_at`) VALUES
('Nasi Merah Organik','Menu Utama',380,8.5,2.0,78.0,3.5,'Nasi merah organik dari petani lokal, kaya serat dan mineral.','🍚',1,NOW(),NOW()),
('Ayam Bakar Bumbu Rujak','Menu Utama',450,35.0,18.0,12.0,1.0,'Ayam kampung bakar dengan bumbu rujak khas Nusantara.','🍗',1,NOW(),NOW()),
('Ikan Panggang Kecap','Menu Utama',320,28.0,12.0,8.0,0.5,'Ikan segar panggang dengan saus kecap manis, sumber omega-3.','🐟',1,NOW(),NOW()),
('Tempe Goreng Tepung','Menu Utama',280,20.0,14.0,18.0,4.0,'Tempe pilihan digoreng dengan tepung renyah. Protein nabati terbaik.','🫘',1,NOW(),NOW()),
('Sayur Bayam Jagung','Pelengkap',85,4.0,2.0,12.0,5.0,'Sayur bayam segar dengan jagung manis, kaya zat besi dan vitamin A.','🥬',1,NOW(),NOW()),
('Sup Wortel Kentang','Pelengkap',95,3.0,1.5,18.0,4.0,'Sup hangat dengan wortel dan kentang lokal. Kaya vitamin A.','🥕',1,NOW(),NOW()),
('Buah Pisang','Pelengkap',105,1.3,0.4,27.0,3.1,'Pisang segar dari kebun lokal, sumber kalium dan energi alami.','🍌',1,NOW(),NOW()),
('Sambal Matah','Pelengkap',45,0.8,3.0,4.0,1.2,'Sambal matah segar khas Bali dengan bawang merah dan serai.','🌶️',1,NOW(),NOW());

-- Recipes
INSERT INTO `recipes` (`id`,`name`,`time_minutes`,`servings`,`description`,`created_at`,`updated_at`) VALUES
(1,'Nasi Merah Organik Kukus',45,50,'Resep nasi merah organik untuk 50 porsi dengan teknik kukus.',NOW(),NOW()),
(2,'Ayam Bakar Bumbu Rujak',90,50,'Ayam kampung bakar dengan bumbu rujak pedas manis khas Nusantara.',NOW(),NOW()),
(3,'Sayur Bayam Jagung Bening',25,50,'Sayur bening bayam dan jagung manis yang segar, kaya zat besi.',NOW(),NOW()),
(4,'Tempe Goreng Tepung Renyah',35,50,'Tempe goreng tepung renyah yang kaya protein nabati.',NOW(),NOW());

-- Recipe Ingredients
INSERT INTO `recipe_ingredients` (`recipe_id`,`name`,`order`) VALUES
(1,'Beras merah organik 10 kg',1),(1,'Air bersih 15 liter',2),(1,'Garam halus 3 sdm',3),(1,'Daun pandan 10 lembar',4),
(2,'Ayam kampung potong 25 ekor',1),(2,'Cabai merah besar 500 g',2),(2,'Bawang merah 300 g',3),(2,'Bawang putih 150 g',4),(2,'Gula merah 200 g',5),(2,'Kecap manis 250 ml',6),(2,'Asam jawa 50 g',7),(2,'Garam, terasi, minyak goreng secukupnya',8),
(3,'Bayam segar 5 kg',1),(3,'Jagung manis 20 tongkol',2),(3,'Bawang merah 200 g',3),(3,'Air kaldu ayam 20 liter',4),(3,'Garam dan gula secukupnya',5),(3,'Daun salam 10 lembar',6),
(4,'Tempe segar 8 kg',1),(4,'Tepung terigu 2 kg',2),(4,'Tepung beras 500 g',3),(4,'Bawang putih bubuk 50 g',4),(4,'Ketumbar bubuk 30 g',5),(4,'Garam, kunyit bubuk secukupnya',6),(4,'Minyak goreng 5 liter',7);

-- Recipe Steps
INSERT INTO `recipe_steps` (`recipe_id`,`instruction`,`order`) VALUES
(1,'Cuci beras merah hingga air cucian jernih, rendam selama 30 menit.',1),
(1,'Tiriskan beras, masukkan ke dalam dandang kukusan besar.',2),
(1,'Tambahkan daun pandan dan garam, aduk rata.',3),
(1,'Kukus selama 35-40 menit hingga nasi merah matang sempurna.',4),
(1,'Aduk nasi setiap 15 menit agar matang merata. Sajikan hangat.',5),
(2,'Haluskan bumbu rujak: cabai, bawang merah, bawang putih, gula merah, asam jawa, terasi, dan garam.',1),
(2,'Tumis bumbu halus hingga harum, tambahkan kecap manis, aduk rata.',2),
(2,'Lumuri ayam dengan bumbu rujak, diamkan minimal 30 menit.',3),
(2,'Panggang ayam di atas bara api sedang selama 20-25 menit per sisi.',4),
(2,'Olesi sisa bumbu selama memanggang. Sajikan dengan sambal dan lalapan.',5),
(3,'Pipil jagung manis, iris bawang merah tipis.',1),
(3,'Didihkan air kaldu, masukkan jagung pipil dan daun salam. Masak 10 menit.',2),
(3,'Tambahkan bawang merah, garam, dan gula. Aduk rata.',3),
(3,'Masukkan bayam segar, masak 2-3 menit saja agar tidak layu berlebihan.',4),
(3,'Koreksi rasa, angkat dan sajikan hangat.',5),
(4,'Iris tempe tipis-tipis (ketebalan 0.5 cm), beri sedikit garam.',1),
(4,'Campur tepung terigu, tepung beras, bawang putih bubuk, ketumbar, kunyit, dan garam.',2),
(4,'Tambahkan air sedikit demi sedikit hingga adonan tepung kental.',3),
(4,'Celupkan irisan tempe ke dalam adonan tepung, goreng dalam minyak panas.',4),
(4,'Goreng hingga kuning keemasan, angkat dan tiriskan. Sajikan renyah.',5);

-- Inventory Items
INSERT INTO `inventory_items` (`sku`,`name`,`category`,`supplier`,`stock`,`reorder_point`,`unit_price`,`currency`,`status`,`created_at`,`updated_at`) VALUES
('BRS-001','Beras Merah Organik','Bahan Pokok','PT Padi Nusantara',500,100,18000.00,'IDR','active',NOW(),NOW()),
('BRS-002','Beras Putih Premium','Bahan Pokok','PT Padi Nusantara',750,150,14000.00,'IDR','active',NOW(),NOW()),
('AYM-001','Ayam Kampung Segar','Protein Hewani','CV Ternak Sehat',200,50,45000.00,'IDR','active',NOW(),NOW()),
('IKN-001','Ikan Lele Segar','Protein Hewani','Koperasi Nelayan Jaya',30,80,28000.00,'IDR','backordered',NOW(),NOW()),
('TMP-001','Tempe Segar','Protein Nabati','UD Tempe Murni',400,100,8000.00,'IDR','active',NOW(),NOW()),
('THU-001','Tahu Putih','Protein Nabati','UD Tempe Murni',350,80,6000.00,'IDR','active',NOW(),NOW()),
('SYR-001','Bayam Hijau Segar','Sayur & Buah','Tani Segar Group',150,50,12000.00,'IDR','active',NOW(),NOW()),
('SYR-002','Wortel Lokal','Sayur & Buah','Tani Segar Group',180,40,10000.00,'IDR','active',NOW(),NOW()),
('SYR-003','Jagung Manis','Sayur & Buah','Tani Segar Group',220,60,8000.00,'IDR','active',NOW(),NOW()),
('BUH-001','Pisang Cavendish','Sayur & Buah','Kebun Buah Sejahtera',300,80,15000.00,'IDR','active',NOW(),NOW()),
('BMP-001','Minyak Goreng','Bumbu & Minyak','PT Sinar Mas',100,30,22000.00,'IDR','active',NOW(),NOW()),
('BMP-002','Garam Halus','Bumbu & Minyak','PT Garam Nasional',50,20,5000.00,'IDR','active',NOW(),NOW()),
('TPG-001','Tepung Terigu','Bahan Pokok','PT Bogasari',0,50,11000.00,'IDR','discontinued',NOW(),NOW()),
('BMP-003','Kecap Manis','Bumbu & Minyak','PT ABC President',85,25,18000.00,'IDR','active',NOW(),NOW()),
('KNT-001','Kentang Lokal','Sayur & Buah','Tani Segar Group',25,60,14000.00,'IDR','active',NOW(),NOW());

-- Program Stats (7 hari terakhir)
INSERT INTO `program_stats` (`recorded_date`,`schools`,`students_per_day`,`partners`,`meals_served`,`portions_today`,`created_at`,`updated_at`) VALUES
(DATE_SUB(CURDATE(), INTERVAL 6 DAY),15234,3050000,487,47240000,3020000,NOW(),NOW()),
(DATE_SUB(CURDATE(), INTERVAL 5 DAY),15234,3120000,487,46920000,3100000,NOW(),NOW()),
(DATE_SUB(CURDATE(), INTERVAL 4 DAY),15234,2980000,487,46600000,2950000,NOW(),NOW()),
(DATE_SUB(CURDATE(), INTERVAL 3 DAY),15234,3080000,487,46280000,3060000,NOW(),NOW()),
(DATE_SUB(CURDATE(), INTERVAL 2 DAY),15234,3150000,487,45960000,3130000,NOW(),NOW()),
(DATE_SUB(CURDATE(), INTERVAL 1 DAY),15234,3010000,487,45640000,2990000,NOW(),NOW()),
(CURDATE(),15234,3100000,487,45320000,3080000,NOW(),NOW());

-- Migrations record agar Laravel tidak error
INSERT INTO `migrations` (`migration`, `batch`) VALUES
('0001_01_01_000000_create_users_table', 1),
('0001_01_01_000001_create_cache_table', 1),
('0001_01_01_000002_create_jobs_table', 1),
('0002_01_01_000001_create_menu_items_table', 2),
('0002_01_01_000002_create_recipes_table', 2),
('0002_01_01_000003_create_recipe_ingredients_table', 2),
('0002_01_01_000004_create_recipe_steps_table', 2),
('0002_01_01_000005_create_inventory_items_table', 2),
('0002_01_01_000006_create_contact_messages_table', 2),
('0002_01_01_000007_create_program_stats_table', 2);

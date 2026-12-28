-- =========================================================================
-- DATABASE SQL: SIMLAB BRMP LAHAN RAWA
-- Sistem Informasi Penerimaan dan Monitoring Sampel Berbasis Web
-- Laboratorium Pengujian BRMP Lahan Rawa
--
-- Cara Import di phpMyAdmin (XAMPP):
-- 1. Buka http://localhost/phpmyadmin
-- 2. Klik tab "Import"
-- 3. Pilih file ini (brmp_sampel.sql) -> klik "Go / Import"
--
-- Akun Demo (password semuanya: password):
-- - Admin            : admin@brmp.test
-- - Petugas Penerima : petugas@brmp.test
-- - Analis           : analis@brmp.test
-- =========================================================================

CREATE DATABASE IF NOT EXISTS `brmp_sampeldb`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `brmp_sampeldb`;

SET FOREIGN_KEY_CHECKS = 0;

-- =========================================================================
-- 1. TABEL BAWAAN LARAVEL (Users, Sessions, Cache, Jobs, Migrations)
-- =========================================================================

CREATE TABLE IF NOT EXISTS `migrations` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `migration` VARCHAR(255) NOT NULL,
    `batch` INT NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel akun petugas yang bisa login (role + path gambar tanda tangan PDF #10)
CREATE TABLE IF NOT EXISTS `users` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'petugas_penerima', 'analis') NOT NULL DEFAULT 'petugas_penerima',
    `signature_image` VARCHAR(255) NULL DEFAULT NULL,
    `remember_token` VARCHAR(100) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
    `email` VARCHAR(255) NOT NULL,
    `token` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `sessions` (
    `id` VARCHAR(255) NOT NULL,
    `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `ip_address` VARCHAR(45) NULL DEFAULT NULL,
    `user_agent` TEXT NULL DEFAULT NULL,
    `payload` LONGTEXT NOT NULL,
    `last_activity` INT NOT NULL,
    PRIMARY KEY (`id`),
    KEY `sessions_user_id_index` (`user_id`),
    KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cache` (
    `key` VARCHAR(255) NOT NULL,
    `value` MEDIUMTEXT NOT NULL,
    `expiration` INT NOT NULL,
    PRIMARY KEY (`key`),
    KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cache_locks` (
    `key` VARCHAR(255) NOT NULL,
    `owner` VARCHAR(255) NOT NULL,
    `expiration` INT NOT NULL,
    PRIMARY KEY (`key`),
    KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
    `options` MEDIUMTEXT NULL DEFAULT NULL,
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

-- =========================================================================
-- 2. TABEL UTAMA APLIKASI SIMLAB BRMP LAHAN RAWA
-- =========================================================================

-- Tabel master data pelanggan / instansi pengirim sampel
CREATE TABLE IF NOT EXISTS `customers` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `institution` VARCHAR(255) NULL DEFAULT NULL,
    `phone` VARCHAR(30) NULL DEFAULT NULL,
    `email` VARCHAR(255) NULL DEFAULT NULL,
    `address` TEXT NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel master jenis sampel (T, A, Tn, P, Pc, L)
CREATE TABLE IF NOT EXISTS `sample_types` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `code` VARCHAR(20) NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `sample_types_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel master jenis / parameter pengujian (pH, Kadar Air, N-Total, dll)
CREATE TABLE IF NOT EXISTS `test_types` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `code` VARCHAR(20) NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `unit` VARCHAR(50) NULL DEFAULT NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `test_types_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel header transaksi penerimaan sampel (No. Order: {KODE}.{NO}/Lab/BRMP-RAWA/{MM}/{YYYY})
CREATE TABLE IF NOT EXISTS `sample_registrations` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `registration_number` VARCHAR(50) NOT NULL,
    `customer_id` BIGINT UNSIGNED NOT NULL,
    `received_by` BIGINT UNSIGNED NOT NULL,
    `received_at` DATETIME NOT NULL,
    `notes` TEXT NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `sample_registrations_registration_number_unique` (`registration_number`),
    KEY `sample_registrations_received_at_index` (`received_at`),
    CONSTRAINT `sample_registrations_customer_id_foreign`
        FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE RESTRICT,
    CONSTRAINT `sample_registrations_received_by_foreign`
        FOREIGN KEY (`received_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel detail masing-masing sampel (No. Lab bertahun: 001/2026)
CREATE TABLE IF NOT EXISTS `samples` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `registration_id` BIGINT UNSIGNED NOT NULL,
    `sample_type_id` BIGINT UNSIGNED NOT NULL,
    `sample_code` VARCHAR(50) NOT NULL,
    `sample_name` VARCHAR(255) NOT NULL,
    `quantity` INT UNSIGNED NOT NULL DEFAULT 1,
    `unit` VARCHAR(30) NOT NULL DEFAULT 'kantong',
    `status` ENUM('menunggu_verifikasi', 'diterima', 'dalam_pengujian', 'selesai', 'ditolak') NOT NULL DEFAULT 'menunggu_verifikasi',
    `verified_by` BIGINT UNSIGNED NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `samples_sample_code_unique` (`sample_code`),
    KEY `samples_status_index` (`status`),
    CONSTRAINT `samples_registration_id_foreign`
        FOREIGN KEY (`registration_id`) REFERENCES `sample_registrations` (`id`) ON DELETE CASCADE,
    CONSTRAINT `samples_sample_type_id_foreign`
        FOREIGN KEY (`sample_type_id`) REFERENCES `sample_types` (`id`) ON DELETE RESTRICT,
    CONSTRAINT `samples_verified_by_foreign`
        FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel pivot (many-to-many) antara sampel dan parameter pengujian yang diminta
CREATE TABLE IF NOT EXISTS `sample_tests` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `sample_id` BIGINT UNSIGNED NOT NULL,
    `test_type_id` BIGINT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `sample_tests_sample_id_test_type_id_unique` (`sample_id`, `test_type_id`),
    CONSTRAINT `sample_tests_sample_id_foreign`
        FOREIGN KEY (`sample_id`) REFERENCES `samples` (`id`) ON DELETE CASCADE,
    CONSTRAINT `sample_tests_test_type_id_foreign`
        FOREIGN KEY (`test_type_id`) REFERENCES `test_types` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel riwayat aktivitas petugas untuk Laporan #7 (Aktivitas Petugas)
CREATE TABLE IF NOT EXISTS `sample_activity_logs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `sample_id` BIGINT UNSIGNED NOT NULL,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `action` ENUM('diterima_loket', 'diverifikasi', 'ditolak', 'mulai_uji', 'selesai') NOT NULL,
    `action_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `sample_activity_logs_user_id_action_index` (`user_id`, `action`),
    KEY `sample_activity_logs_action_at_index` (`action_at`),
    CONSTRAINT `sample_activity_logs_sample_id_foreign`
        FOREIGN KEY (`sample_id`) REFERENCES `samples` (`id`) ON DELETE CASCADE,
    CONSTRAINT `sample_activity_logs_user_id_foreign`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- =========================================================================
-- 3. DATA AWAL (SEEDER) — LANGSUNG SIAP DIPAKAI & DICOBA
-- =========================================================================

-- Catat seluruh migration Laravel agar tidak dijalankan ulang
INSERT INTO `migrations` (`migration`, `batch`) VALUES
('0001_01_01_000000_create_users_table', 1),
('0001_01_01_000001_create_cache_table', 1),
('0001_01_01_000002_create_jobs_table', 1),
('2026_12_24_000001_add_role_and_signature_to_users_table', 1),
('2026_12_24_000002_create_customers_table', 1),
('2026_12_24_000003_create_sample_types_table', 1),
('2026_12_24_000004_create_test_types_table', 1),
('2026_12_24_000005_create_sample_registrations_table', 1),
('2026_12_24_000006_create_samples_table', 1),
('2026_12_24_000007_create_sample_tests_table', 1),
('2026_12_24_000008_create_sample_activity_logs_table', 1);

-- 3 Akun Demo (password semuanya: password)
INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Admin Laboratorium', 'admin@brmp.test', '$2y$12$fIZaQUTQRt8yHyycoZogtebnDDUTWq0yTHwiTP9mJDVMlm4HhDhVC', 'admin', NOW(), NOW()),
(2, 'Petugas Penerima Loket', 'petugas@brmp.test', '$2y$12$fIZaQUTQRt8yHyycoZogtebnDDUTWq0yTHwiTP9mJDVMlm4HhDhVC', 'petugas_penerima', NOW(), NOW()),
(3, 'Analis Lab Pengujian', 'analis@brmp.test', '$2y$12$fIZaQUTQRt8yHyycoZogtebnDDUTWq0yTHwiTP9mJDVMlm4HhDhVC', 'analis', NOW(), NOW());

-- 6 Kode Jenis Sampel sesuai Buku Induk BRMP Lahan Rawa
INSERT INTO `sample_types` (`id`, `code`, `name`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'T', 'Tanah', 1, NOW(), NOW()),
(2, 'A', 'Air', 1, NOW(), NOW()),
(3, 'Tn', 'Tanaman', 1, NOW(), NOW()),
(4, 'P', 'Pupuk', 1, NOW(), NOW()),
(5, 'Pc', 'Pupuk Organik Cair', 1, NOW(), NOW()),
(6, 'L', 'Lainnya', 1, NOW(), NOW());

-- 8 Master Parameter Pengujian
INSERT INTO `test_types` (`id`, `code`, `name`, `unit`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'PH', 'pH Tanah/Air', 'pH', 1, NOW(), NOW()),
(2, 'KA', 'Kadar Air', '%', 1, NOW(), NOW()),
(3, 'NTOT', 'Nitrogen Total (N-Total)', '%', 1, NOW(), NOW()),
(4, 'P2O5', 'Fosfor (P2O5)', 'ppm', 1, NOW(), NOW()),
(5, 'K2O', 'Kalium (K2O)', 'ppm', 1, NOW(), NOW()),
(6, 'CORG', 'C-Organik', '%', 1, NOW(), NOW()),
(7, 'DHL', 'Daya Hantar Listrik (DHL)', 'mS/cm', 1, NOW(), NOW()),
(8, 'FE', 'Besi (Fe)', 'ppm', 1, NOW(), NOW());

-- 2 Contoh Pelanggan
INSERT INTO `customers` (`id`, `name`, `institution`, `phone`, `email`, `address`, `created_at`, `updated_at`) VALUES
(1, 'Budi Santoso', 'Kelompok Tani Rawa Makmur', '081234567890', 'rawamakmur@example.com', 'Banjarbaru, Kalimantan Selatan', NOW(), NOW()),
(2, 'Siti Aminah', 'Dinas Pertanian Kab. Banjar', '082198765432', 'distankabbanjar@example.com', 'Martapura, Kalimantan Selatan', NOW(), NOW());

-- 2 Contoh Transaksi Registrasi (Order #1 campuran -> L, Order #2 pupuk -> P)
INSERT INTO `sample_registrations` (`id`, `registration_number`, `customer_id`, `received_by`, `received_at`, `notes`, `created_at`, `updated_at`) VALUES
(1, 'L.01/Lab/BRMP-RAWA/12/2026', 1, 2, DATE_SUB(NOW(), INTERVAL 2 DAY), 'Sampel lahan rawa pasang surut blok A.', NOW(), NOW()),
(2, 'P.02/Lab/BRMP-RAWA/12/2026', 2, 1, DATE_SUB(NOW(), INTERVAL 1 DAY), 'Pengujian rutin pupuk organik.', NOW(), NOW());

-- 3 Contoh Detail Sampel (No. Lab bertahun: 001/2026 - 003/2026)
INSERT INTO `samples` (`id`, `registration_id`, `sample_type_id`, `sample_code`, `sample_name`, `quantity`, `unit`, `status`, `verified_by`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '001/2026', 'Tanah Gambut Kedalaman 0-20 cm', 2, 'kantong', 'selesai', 3, NOW(), NOW()),
(2, 1, 2, '002/2026', 'Air Saluran Tersier Blok A', 1, 'botol', 'dalam_pengujian', 3, NOW(), NOW()),
(3, 2, 4, '003/2026', 'Pupuk Kompos Jerami', 1, 'kg', 'menunggu_verifikasi', NULL, NOW(), NOW());

-- Relasi Parameter Pengujian per Sampel
INSERT INTO `sample_tests` (`sample_id`, `test_type_id`, `created_at`, `updated_at`) VALUES
(1, 1, NOW(), NOW()),
(1, 3, NOW(), NOW()),
(2, 1, NOW(), NOW()),
(2, 7, NOW(), NOW()),
(3, 3, NOW(), NOW());

-- Contoh Log Aktivitas Petugas
INSERT INTO `sample_activity_logs` (`sample_id`, `user_id`, `action`, `action_at`, `created_at`, `updated_at`) VALUES
(1, 2, 'diterima_loket', DATE_SUB(NOW(), INTERVAL 2 DAY), NOW(), NOW()),
(1, 3, 'diverifikasi', DATE_SUB(NOW(), INTERVAL 47 HOUR), NOW(), NOW()),
(1, 3, 'mulai_uji', DATE_SUB(NOW(), INTERVAL 1 DAY), NOW(), NOW()),
(1, 3, 'selesai', DATE_SUB(NOW(), INTERVAL 4 HOUR), NOW(), NOW()),
(2, 2, 'diterima_loket', DATE_SUB(NOW(), INTERVAL 2 DAY), NOW(), NOW()),
(2, 3, 'diverifikasi', DATE_SUB(NOW(), INTERVAL 47 HOUR), NOW(), NOW()),
(2, 3, 'mulai_uji', DATE_SUB(NOW(), INTERVAL 1 DAY), NOW(), NOW()),
(3, 1, 'diterima_loket', DATE_SUB(NOW(), INTERVAL 1 DAY), NOW(), NOW());

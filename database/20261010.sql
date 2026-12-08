-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               10.11.19-MariaDB - MariaDB Server
-- Server OS:                    Win64
-- HeidiSQL Version:             12.21.0.7344
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;



-- Dumping structure for table keuangan.categories
CREATE TABLE IF NOT EXISTS `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `family_id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table keuangan.categories: ~9 rows (approximately)
INSERT INTO `categories` (`id`, `family_id`, `nama`, `type`, `created_at`, `updated_at`) VALUES
	(2, 1, 'Gaji', 'income', '2026-10-05 07:12:16', '2026-10-05 07:12:16'),
	(3, 1, 'Kaffah Hijab', 'income', '2026-10-05 07:12:33', '2026-10-05 07:12:33'),
	(4, 1, 'Makan', 'expense', '2026-10-05 07:12:52', '2026-10-05 07:12:52'),
	(5, 1, 'Jajan', 'expense', '2026-10-05 07:13:13', '2026-10-05 07:13:40'),
	(6, 1, 'Pendidikan', 'expense', '2026-10-05 07:13:30', '2026-10-05 07:13:30'),
	(7, 1, 'Hibah', 'ownership_transfer', '2026-10-05 07:22:42', '2026-10-05 07:22:42'),
	(8, 1, 'Hibah', 'wallet_transfer', '2026-10-06 05:03:31', '2026-10-06 05:03:31'),
	(9, 1, 'Pinjaman', 'ownership_transfer', '2026-10-06 05:36:27', '2026-10-09 07:40:36'),
	(10, 1, 'PINJAMAN', 'wallet_transfer', '2026-10-06 05:36:32', '2026-10-06 05:36:32'),
	(11, 1, 'Uang Saku Anak', 'expense', '2026-10-07 04:39:36', '2026-10-07 04:39:36'),
	(12, 1, 'Hutang', 'income', '2026-10-08 08:28:38', '2026-10-08 08:28:38');

-- Dumping structure for table keuangan.debt
CREATE TABLE IF NOT EXISTS `debt` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `family_id` int(11) DEFAULT NULL,
  `transaction_id` int(11) DEFAULT NULL,
  `arah` varchar(255) DEFAULT NULL,
  `pihak_nama` varchar(255) DEFAULT NULL,
  `pihak_user_id` int(11) DEFAULT NULL,
  `is_saldo_awal` tinyint(1) NOT NULL DEFAULT 0,
  `debitur` int(11) DEFAULT NULL,
  `kreditur` int(11) DEFAULT NULL,
  `amount` int(11) NOT NULL,
  `date` date NOT NULL,
  `due_date` date DEFAULT NULL,
  `status` varchar(255) NOT NULL,
  `deskripsi` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table keuangan.debt: ~3 rows (approximately)

-- Dumping structure for table keuangan.debt_payments
CREATE TABLE IF NOT EXISTS `debt_payments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `debt_id` bigint(20) unsigned NOT NULL,
  `transaction_id` bigint(20) unsigned NOT NULL,
  `amount` int(11) NOT NULL,
  `date` date NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `debt_payments_debt_id_foreign` (`debt_id`),
  KEY `debt_payments_transaction_id_foreign` (`transaction_id`),
  CONSTRAINT `debt_payments_debt_id_foreign` FOREIGN KEY (`debt_id`) REFERENCES `debt` (`id`) ON DELETE CASCADE,
  CONSTRAINT `debt_payments_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table keuangan.debt_payments: ~1 rows (approximately)

-- Dumping structure for table keuangan.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table keuangan.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table keuangan.family
CREATE TABLE IF NOT EXISTS `family` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table keuangan.family: ~0 rows (approximately)
INSERT INTO `family` (`id`, `nama`, `status`, `created_at`, `updated_at`) VALUES
	(1, 'Arham', 1, '2026-10-04 14:18:11', '2026-10-04 14:18:12');

-- Dumping structure for table keuangan.income_plan_items
CREATE TABLE IF NOT EXISTS `income_plan_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_header` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `family_id` int(11) NOT NULL,
  `amount` int(11) NOT NULL,
  `wallet_id` int(11) NOT NULL,
  `deskripsi` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table keuangan.income_plan_items: ~1 rows (approximately)

-- Dumping structure for table keuangan.income_plans
CREATE TABLE IF NOT EXISTS `income_plans` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `family_id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `periode` date NOT NULL,
  `status` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table keuangan.income_plans: ~1 rows (approximately)

-- Dumping structure for table keuangan.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table keuangan.migrations: ~25 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '2014_10_12_000000_create_users_table', 1),
	(2, '2014_10_12_100000_create_password_resets_table', 1),
	(3, '2019_08_19_000000_create_failed_jobs_table', 1),
	(4, '2026_10_04_070034_create_family_table', 1),
	(5, '2026_10_04_070122_create_wallet_types_table', 1),
	(6, '2026_10_04_070236_create_wallets_table', 1),
	(7, '2026_10_04_070448_create_outcome_plans_table', 1),
	(8, '2026_10_04_070614_create_outcome_plan_items_table', 1),
	(9, '2026_10_04_070807_create_categories_table', 1),
	(10, '2026_10_04_070950_create_income_plans_table', 1),
	(11, '2026_10_04_071158_create_income_plan_items_table', 1),
	(12, '2026_10_04_071332_create_saving_goals_table', 1),
	(13, '2026_10_04_071628_create_saving_transactions_table', 1),
	(14, '2026_10_04_071840_create_debt_table', 1),
	(15, '2026_10_04_072251_create_transactions_table', 1),
	(16, '2026_10_04_161237_add_hutang_fields_to_transactions_table', 2),
	(17, '2026_10_04_161850_revise_debt_and_transaction_hutang_structure', 3),
	(18, '2026_10_04_163131_create_wallet_owners_and_transaction_allocations_tables', 4),
	(19, '2026_10_04_165803_add_saldo_awal_to_debt_table', 5),
	(20, '2026_10_04_170900_make_debt_parties_nullable', 6),
	(21, '2026_10_05_113643_add_category_id_to_transactions_table', 7),
	(22, '2026_10_06_111630_add_destination_wallet_id_to_transactions_table', 8),
	(23, '2026_10_08_143938_create_debt_payments_table', 9),
	(24, '2026_10_08_153957_add_new_fields_to_debt_table', 10),
	(25, '2026_10_09_155453_add_income_plan_item_id_to_transactions_table', 11);

-- Dumping structure for table keuangan.outcome_plan_items
CREATE TABLE IF NOT EXISTS `outcome_plan_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_header` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `family_id` int(11) NOT NULL,
  `amount` int(11) NOT NULL,
  `wallet_id` int(11) NOT NULL,
  `alert_percentage` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table keuangan.outcome_plan_items: ~0 rows (approximately)

-- Dumping structure for table keuangan.outcome_plans
CREATE TABLE IF NOT EXISTS `outcome_plans` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `family_id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `periode` date NOT NULL,
  `status` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table keuangan.outcome_plans: ~0 rows (approximately)

-- Dumping structure for table keuangan.password_resets
CREATE TABLE IF NOT EXISTS `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table keuangan.password_resets: ~0 rows (approximately)

-- Dumping structure for table keuangan.saving_goal_transactions
CREATE TABLE IF NOT EXISTS `saving_goal_transactions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `saving_goal_id` bigint(20) unsigned NOT NULL,
  `transaction_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `saving_goal_transactions_transaction_unique` (`transaction_id`),
  KEY `saving_goal_transactions_goal_index` (`saving_goal_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table keuangan.saving_goal_transactions: ~0 rows (approximately)

-- Dumping structure for table keuangan.saving_goals
CREATE TABLE IF NOT EXISTS `saving_goals` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `family_id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `amount` int(11) NOT NULL,
  `target_date` date NOT NULL,
  `status` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table keuangan.saving_goals: ~0 rows (approximately)

-- Dumping structure for table keuangan.saving_transactions
CREATE TABLE IF NOT EXISTS `saving_transactions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_header` int(11) NOT NULL,
  `wallet_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `amount` int(11) NOT NULL,
  `notes` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table keuangan.saving_transactions: ~0 rows (approximately)

-- Dumping structure for table keuangan.transaction_allocations
CREATE TABLE IF NOT EXISTS `transaction_allocations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `transaction_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `direction` varchar(255) NOT NULL,
  `amount` int(11) NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table keuangan.transaction_allocations: ~5 rows (approximately)

-- Dumping structure for table keuangan.transactions
CREATE TABLE IF NOT EXISTS `transactions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `wallet_id` int(11) NOT NULL,
  `destination_wallet_id` int(11) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `income_plan_item_id` bigint(20) unsigned DEFAULT NULL,
  `type` varchar(255) NOT NULL,
  `family_id` int(11) NOT NULL,
  `amount` int(11) NOT NULL,
  `date` date NOT NULL,
  `notes` varchar(255) NOT NULL,
  `is_hutang` tinyint(1) NOT NULL DEFAULT 0,
  `debitur` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `transactions_destination_wallet_id_index` (`destination_wallet_id`),
  KEY `transactions_income_plan_item_id_index` (`income_plan_item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table keuangan.transactions: ~4 rows (approximately)

-- Dumping structure for table keuangan.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `family_id` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table keuangan.users: ~1 rows (approximately)
INSERT INTO `users` (`id`, `nama`, `username`, `email`, `email_verified_at`, `password`, `family_id`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'Mufarrihin Arham', 'arham', 'farri.arham@gmail.com', '2026-10-04 16:44:42', '$2y$10$Q/eEXQ23CBaKh4zn7004e.bXe13oNmv8FZ2WyyuDASYQN5uMens5W', '1', NULL, '2026-10-04 07:14:10', '2026-10-04 07:14:10'),
	(2, 'Rily Srikandi Antika', 'rily', 'rilyummuubaidillah@gmail.com', '2026-10-04 16:44:29', '$2y$10$Q/eEXQ23CBaKh4zn7004e.bXe13oNmv8FZ2WyyuDASYQN5uMens5W', '1', NULL, NULL, NULL);

-- Dumping structure for table keuangan.wallet_owners
CREATE TABLE IF NOT EXISTS `wallet_owners` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `wallet_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `saldo_awal` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `wallet_owners_wallet_id_user_id_unique` (`wallet_id`,`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table keuangan.wallet_owners: ~7 rows (approximately)

-- Dumping structure for table keuangan.wallet_types
CREATE TABLE IF NOT EXISTS `wallet_types` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `icon` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL,
  `family_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table keuangan.wallet_types: ~0 rows (approximately)

-- Dumping structure for table keuangan.wallets
CREATE TABLE IF NOT EXISTS `wallets` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `family_id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `saldo_awal` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table keuangan.wallets: ~5 rows (approximately)

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;

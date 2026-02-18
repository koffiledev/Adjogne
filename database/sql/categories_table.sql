-- Table pour stocker les catégories de produits
-- Migration: 2026_01_20_160636_create_categories_table
-- Statut: Table déjà créée et active dans la base de données

CREATE TABLE IF NOT EXISTS `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `categories_user_id_foreign` (`user_id`),
  CONSTRAINT `categories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Index supplémentaires pour améliorer les performances (optionnel)
-- CREATE INDEX `idx_categories_user_id` ON `categories` (`user_id`);
-- CREATE INDEX `idx_categories_name` ON `categories` (`name`);

<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class InitialDemoSchema extends BaseMigration
{
    public function up(): void
    {
        foreach (['products', 'news'] as $table) {
            if ($this->hasTable($table)) {
                throw new \RuntimeException("Demo table already exists: {$table}");
            }
        }

        $this->execute(<<<'SQL'
            CREATE TABLE `products` (
              `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
              `section_id` int UNSIGNED NOT NULL,
              `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
              `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
              `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
              `price` decimal(12,2) NOT NULL DEFAULT '0.00',
              `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
              `priority` int NOT NULL DEFAULT '0',
              `is_enabled` tinyint(1) NOT NULL DEFAULT '1',
              `is_indexable` tinyint(1) NOT NULL DEFAULT '1',
              `is_in_sitemap` tinyint(1) NOT NULL DEFAULT '1',
              `meta_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
              `meta_description` varchar(510) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
              `created` datetime DEFAULT NULL,
              `modified` datetime DEFAULT NULL,
              `sitemap_changefreq` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
              `sitemap_priority` decimal(2,1) DEFAULT NULL,
              PRIMARY KEY (`id`),
              UNIQUE KEY `slug` (`slug`),
              KEY `section_id` (`section_id`),
              KEY `section_priority` (`section_id`,`priority`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL);

        $this->execute(<<<'SQL'
            CREATE TABLE `news` (
              `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
              `section_id` int UNSIGNED NOT NULL,
              `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
              `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
              `content` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
              `published` date NOT NULL,
              `is_enabled` tinyint(1) NOT NULL DEFAULT '1',
              `is_indexable` tinyint(1) NOT NULL DEFAULT '1',
              `is_in_sitemap` tinyint(1) NOT NULL DEFAULT '1',
              `meta_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
              `meta_description` varchar(510) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
              `sitemap_changefreq` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
              `sitemap_priority` decimal(2,1) DEFAULT NULL,
              `created` datetime DEFAULT NULL,
              `modified` datetime DEFAULT NULL,
              PRIMARY KEY (`id`),
              UNIQUE KEY `uq_news_slug` (`slug`),
              KEY `news_section_published` (`section_id`,`published`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            SQL);
    }

    public function down(): void
    {
        $this->execute('DROP TABLE `news`');
        $this->execute('DROP TABLE `products`');
    }
}

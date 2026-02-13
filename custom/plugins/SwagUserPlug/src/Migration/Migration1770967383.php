<?php declare(strict_types=1);

namespace SwagUserPlug\Migration;

use Doctrine\DBAL\Connection;
use Shopware\Core\Framework\Migration\MigrationStep;

/**
 * @internal
 */
class Migration1770967383 extends MigrationStep
{
    public function getCreationTimestamp(): int
    {
        return 1770967383;
    }

    public function update(Connection $connection): void
    {
        $connection->executeStatement(
        'CREATE TABLE `swag_user` (
        `id` BINARY(16) NOT NULL,
        `name` VARCHAR(255) NULL,
        `is_active` TINYINT(1) NOT NULL DEFAULT \'0\',
        `country_id` BINARY(16) NULL,
        `country_state_id` BINARY(16) NULL,
        `product_id` BINARY(16) NULL,
        `media_id` BINARY(16) NULL,
        `created_at` DATETIME(3) NOT NULL,
        `updated_at` DATETIME(3) NULL,
        PRIMARY KEY (`id`),
        KEY `fk.swag_user.country_id` (`country_id`),
        KEY `fk.swag_user.country_state_id` (`country_state_id`),
        KEY `fk.swag_user.product_id` (`product_id`),
        KEY `fk.swag_user.media_id` (`media_id`),
        CONSTRAINT `fk.swag_user.country_id` FOREIGN KEY (`country_id`) REFERENCES `country` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
        CONSTRAINT `fk.swag_user.country_state_id` FOREIGN KEY (`country_state_id`) REFERENCES `country_state` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
        CONSTRAINT `fk.swag_user.product_id` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
        CONSTRAINT `fk.swag_user.media_id` FOREIGN KEY (`media_id`) REFERENCES `media` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;'
                );
    }
}

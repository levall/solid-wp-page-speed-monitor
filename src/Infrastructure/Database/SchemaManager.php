<?php

namespace WPSpeed\Infrastructure\Database;

/**
 * Class SchemaManager
 *
 * Responsibility:
 * - Manage plugin database schema
 * - Create required tables if they do not exist
 *
 * This class isolates database structure logic
 * from the main plugin bootstrap file.
 */
class SchemaManager
{
    /**
     * Create required tables if they do not exist.
     *
     * This method should be called on plugin activation.
     *
     * @return void
     */
    public function createTables(): void
    {
        global $wpdb;

        $table_name = $wpdb->prefix . 'page_speed';

        // Check if table already exists
        $table_exists = $wpdb->get_var(
            $wpdb->prepare(
                "SHOW TABLES LIKE %s",
                $table_name
            )
        );

        if ($table_exists === $table_name) {
            return;
        }

        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE {$table_name} (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            load_time FLOAT NOT NULL,
            created_at DATETIME NOT NULL,
            PRIMARY KEY (id)
        ) {$charset_collate};";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta($sql);
    }
}
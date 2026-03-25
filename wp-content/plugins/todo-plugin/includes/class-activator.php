<?php

if (!defined('ABSPATH'))
{
    exit;
}

class Todo_Plugin_Activator
{
    public static function activate()
    {
        global $wpdb;

        $table_name = $wpdb->prefix . 'todos';
        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE {$table_name} (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            title VARCHAR(200) NOT NULL,
            content TEXT NULL,
            is_completed TINYINT(1) NOT NULL DEFAULT 0,
            user_id BIGINT UNSIGNED NULL,
            deleted_at DATETIME NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME NULL,
            PRIMARY KEY (id),
            KEY user_id (user_id),
            KEY is_completed (is_completed),
            KEY deleted_at (deleted_at)
        ) {$charset_collate};";
        
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta($sql);
    }
}
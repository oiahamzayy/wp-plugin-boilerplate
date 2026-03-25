<?php

namespace PluginBoilerplate;

defined( 'ABSPATH' ) || exit;

/**
 * Handles plugin activation and deactivation.
 */
class Installer {

    private const DB_VERSION_KEY = 'wpbp_db_version';
    private const DB_VERSION     = '1.0';

    /**
     * Run on plugin activation.
     */
    public static function activate(): void {
        self::create_tables();
        self::set_default_options();
        flush_rewrite_rules();
    }

    /**
     * Run on plugin deactivation.
     */
    public static function deactivate(): void {
        flush_rewrite_rules();
        wp_cache_flush();
    }

    /**
     * Create custom database tables if they don't exist.
     * Uses dbDelta() — safe to run on re-activation and upgrades.
     */
    private static function create_tables(): void {
        global $wpdb;

        $charset_collate = $wpdb->get_charset_collate();
        $table           = $wpdb->prefix . 'wpbp_items';

        $sql = "CREATE TABLE {$table} (
            id          BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            user_id     BIGINT(20) UNSIGNED NOT NULL DEFAULT 0,
            title       VARCHAR(255) NOT NULL DEFAULT '',
            content     LONGTEXT,
            status      VARCHAR(20) NOT NULL DEFAULT 'active',
            meta        LONGTEXT,
            created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY  (id),
            KEY user_id  (user_id),
            KEY status   (status)
        ) {$charset_collate};";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta( $sql );

        update_option( self::DB_VERSION_KEY, self::DB_VERSION );
    }

    /**
     * Set default plugin options on first activation.
     */
    private static function set_default_options(): void {
        $defaults = [
            'wpbp_enable_feature' => '1',
            'wpbp_items_per_page' => 20,
            'wpbp_cache_ttl'      => 300,
        ];

        foreach ( $defaults as $key => $value ) {
            if ( false === get_option( $key ) ) {
                add_option( $key, $value );
            }
        }
    }
}

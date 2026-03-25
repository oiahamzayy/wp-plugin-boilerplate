<?php
/**
 * Plugin Name:       WP Plugin Boilerplate
 * Plugin URI:        https://github.com/oiahamzayy/wp-plugin-boilerplate
 * Description:       Production-ready WordPress plugin boilerplate. PSR-4 autoloading, service container, admin/public separation, and PHPUnit test setup.
 * Version:           1.0.0
 * Author:            Hamza
 * Author URI:        https://github.com/oiahamzayy
 * License:           GPL-2.0+
 * Text Domain:       wpbp
 * Requires at least: 6.3
 * Requires PHP:      8.1
 */

defined( 'ABSPATH' ) || exit;

define( 'WPBP_VERSION', '1.0.0' );
define( 'WPBP_FILE', __FILE__ );
define( 'WPBP_PATH', plugin_dir_path( __FILE__ ) );
define( 'WPBP_URL', plugin_dir_url( __FILE__ ) );
define( 'WPBP_BASENAME', plugin_basename( __FILE__ ) );

if ( file_exists( WPBP_PATH . 'vendor/autoload.php' ) ) {
    require_once WPBP_PATH . 'vendor/autoload.php';
}

/**
 * Plugin activation hook — create DB tables, set defaults.
 */
register_activation_hook( __FILE__, [ \PluginBoilerplate\Installer::class, 'activate' ] );

/**
 * Plugin deactivation hook — flush rewrite rules, clear caches.
 */
register_deactivation_hook( __FILE__, [ \PluginBoilerplate\Installer::class, 'deactivate' ] );

/**
 * Boot the plugin on plugins_loaded.
 *
 * @return \PluginBoilerplate\Plugin
 */
function wpbp(): \PluginBoilerplate\Plugin {
    return \PluginBoilerplate\Plugin::instance();
}

add_action( 'plugins_loaded', 'wpbp' );

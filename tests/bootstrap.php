<?php
/**
 * PHPUnit bootstrap — load Composer autoloader and define WordPress stubs
 * so unit tests run without a full WP installation.
 */

require_once dirname( __DIR__ ) . '/vendor/autoload.php';

// Define WordPress constants used by the plugin.
defined( 'ABSPATH' )      || define( 'ABSPATH', '/' );
defined( 'WPBP_VERSION' ) || define( 'WPBP_VERSION', '1.0.0' );
defined( 'WPBP_FILE' )    || define( 'WPBP_FILE', dirname( __DIR__ ) . '/plugin-name.php' );
defined( 'WPBP_PATH' )    || define( 'WPBP_PATH', dirname( __DIR__ ) . '/' );
defined( 'WPBP_URL' )     || define( 'WPBP_URL', 'http://localhost/' );
defined( 'WPBP_BASENAME') || define( 'WPBP_BASENAME', 'wp-plugin-boilerplate/plugin-name.php' );

// Stub WP functions used in unit tests.
if ( ! function_exists( 'add_action' ) ) {
    function add_action( ...$args ) {}
    function add_filter( ...$args ) {}
    function is_admin() { return false; }
    function load_plugin_textdomain( ...$args ) {}
    function get_option( $key, $default = false ) { return $default; }
    function wp_cache_flush() {}
    function flush_rewrite_rules() {}
    function admin_url( $path = '' ) { return 'http://localhost/wp-admin/' . $path; }
    function wp_create_nonce( $action ) { return 'test_nonce'; }
}

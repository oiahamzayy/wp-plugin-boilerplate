<?php

namespace PluginBoilerplate\Admin;

defined( 'ABSPATH' ) || exit;

/**
 * Admin-side manager — menus, settings, assets, notices.
 */
class AdminManager {

    public function register(): void {
        add_action( 'admin_menu', [ $this, 'register_menu' ] );
        add_action( 'admin_init', [ $this, 'register_settings' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_assets' ] );
    }

    public function register_menu(): void {
        add_options_page(
            __( 'WP Plugin Boilerplate', 'wpbp' ),
            __( 'WP Boilerplate', 'wpbp' ),
            'manage_options',
            'wpbp-settings',
            [ $this, 'render_settings_page' ]
        );
    }

    public function register_settings(): void {
        register_setting( 'wpbp_settings', 'wpbp_enable_feature', [
            'type'              => 'boolean',
            'sanitize_callback' => 'rest_sanitize_boolean',
            'default'           => true,
        ] );

        register_setting( 'wpbp_settings', 'wpbp_items_per_page', [
            'type'              => 'integer',
            'sanitize_callback' => 'absint',
            'default'           => 20,
        ] );

        add_settings_section(
            'wpbp_general',
            __( 'General Settings', 'wpbp' ),
            '__return_false',
            'wpbp-settings'
        );

        add_settings_field(
            'wpbp_enable_feature',
            __( 'Enable Feature', 'wpbp' ),
            [ $this, 'render_checkbox_field' ],
            'wpbp-settings',
            'wpbp_general',
            [
                'label_for' => 'wpbp_enable_feature',
                'option'    => 'wpbp_enable_feature',
                'description' => __( 'Enable the main plugin feature.', 'wpbp' ),
            ]
        );

        add_settings_field(
            'wpbp_items_per_page',
            __( 'Items Per Page', 'wpbp' ),
            [ $this, 'render_number_field' ],
            'wpbp-settings',
            'wpbp_general',
            [
                'label_for' => 'wpbp_items_per_page',
                'option'    => 'wpbp_items_per_page',
                'min'       => 1,
                'max'       => 100,
            ]
        );
    }

    public function render_settings_page(): void {
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }
        ?>
        <div class="wrap">
            <h1><?php esc_html_e( 'WP Plugin Boilerplate Settings', 'wpbp' ); ?></h1>
            <form method="post" action="options.php">
                <?php
                settings_fields( 'wpbp_settings' );
                do_settings_sections( 'wpbp-settings' );
                submit_button();
                ?>
            </form>
        </div>
        <?php
    }

    public function render_checkbox_field( array $args ): void {
        $value = get_option( $args['option'] );
        ?>
        <input
            type="checkbox"
            id="<?php echo esc_attr( $args['label_for'] ); ?>"
            name="<?php echo esc_attr( $args['option'] ); ?>"
            value="1"
            <?php checked( $value, true ); ?>
        />
        <?php if ( ! empty( $args['description'] ) ) : ?>
            <p class="description"><?php echo esc_html( $args['description'] ); ?></p>
        <?php endif;
    }

    public function render_number_field( array $args ): void {
        $value = get_option( $args['option'] );
        ?>
        <input
            type="number"
            id="<?php echo esc_attr( $args['label_for'] ); ?>"
            name="<?php echo esc_attr( $args['option'] ); ?>"
            value="<?php echo esc_attr( $value ); ?>"
            min="<?php echo esc_attr( $args['min'] ?? 0 ); ?>"
            max="<?php echo esc_attr( $args['max'] ?? 999 ); ?>"
            class="small-text"
        />
        <?php
    }

    public function enqueue_assets( string $hook ): void {
        if ( 'settings_page_wpbp-settings' !== $hook ) {
            return;
        }

        wp_enqueue_style(
            'wpbp-admin',
            WPBP_URL . 'assets/css/admin.css',
            [],
            WPBP_VERSION
        );

        wp_enqueue_script(
            'wpbp-admin',
            WPBP_URL . 'assets/js/admin.js',
            [ 'jquery' ],
            WPBP_VERSION,
            true
        );

        wp_localize_script( 'wpbp-admin', 'wpbpAdmin', [
            'ajaxUrl' => admin_url( 'admin-ajax.php' ),
            'nonce'   => wp_create_nonce( 'wpbp_admin_nonce' ),
            'i18n'    => [
                'confirm_delete' => __( 'Are you sure you want to delete this item?', 'wpbp' ),
                'saved'          => __( 'Settings saved.', 'wpbp' ),
            ],
        ] );
    }
}

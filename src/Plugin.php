<?php

namespace PluginBoilerplate;

defined( 'ABSPATH' ) || exit;

/**
 * Main plugin bootstrap — singleton with a minimal service container.
 *
 * Usage:
 *   $service = wpbp()->get( SomeService::class );
 */
final class Plugin {

    private static ?Plugin $instance = null;

    /** @var array<string,object> Resolved service instances. */
    private array $container = [];

    /** @var array<string,callable> Lazy service definitions. */
    private array $bindings = [];

    private function __construct() {
        $this->register_services();
        $this->boot();
    }

    /**
     * Get or create the singleton instance.
     */
    public static function instance(): self {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Register lazy service definitions.
     */
    private function register_services(): void {
        $this->bind( Admin\AdminManager::class, fn() => new Admin\AdminManager() );
        $this->bind( Public\PublicManager::class, fn() => new Public\PublicManager() );
        $this->bind( Ajax\AjaxManager::class, fn() => new Ajax\AjaxManager() );
        $this->bind( Api\RestController::class, fn() => new Api\RestController() );
    }

    /**
     * Boot services and register WordPress hooks.
     */
    private function boot(): void {
        add_action( 'init', [ $this, 'load_textdomain' ] );

        if ( is_admin() ) {
            $this->get( Admin\AdminManager::class )->register();
        }

        $this->get( Public\PublicManager::class )->register();
        $this->get( Ajax\AjaxManager::class )->register();

        add_action( 'rest_api_init', function () {
            $this->get( Api\RestController::class )->register_routes();
        } );

        add_filter( 'plugin_action_links_' . WPBP_BASENAME, [ $this, 'add_action_links' ] );
    }

    public function load_textdomain(): void {
        load_plugin_textdomain( 'wpbp', false, dirname( WPBP_BASENAME ) . '/languages' );
    }

    /**
     * Add Settings link on the Plugins page.
     *
     * @param string[] $links Existing action links.
     * @return string[]
     */
    public function add_action_links( array $links ): array {
        $settings_link = sprintf(
            '<a href="%s">%s</a>',
            esc_url( admin_url( 'options-general.php?page=wpbp-settings' ) ),
            esc_html__( 'Settings', 'wpbp' )
        );

        return [ $settings_link, ...$links ];
    }

    // ─── Service container ────────────────────────────────────────────────────

    /**
     * Register a lazy service binding.
     *
     * @param string   $abstract Fully-qualified class name.
     * @param callable $factory  Factory that returns the service instance.
     */
    public function bind( string $abstract, callable $factory ): void {
        $this->bindings[ $abstract ] = $factory;
    }

    /**
     * Resolve a service from the container (singleton per request).
     *
     * @template T
     * @param  class-string<T> $abstract
     * @return T
     * @throws \RuntimeException
     */
    public function get( string $abstract ): object {
        if ( ! isset( $this->container[ $abstract ] ) ) {
            if ( ! isset( $this->bindings[ $abstract ] ) ) {
                throw new \RuntimeException( "Service not bound: {$abstract}" );
            }
            $this->container[ $abstract ] = ( $this->bindings[ $abstract ] )( $this );
        }

        return $this->container[ $abstract ];
    }
}

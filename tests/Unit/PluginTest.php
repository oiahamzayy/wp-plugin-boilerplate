<?php

namespace PluginBoilerplate\Tests\Unit;

use PHPUnit\Framework\TestCase;
use PluginBoilerplate\Plugin;

class PluginTest extends TestCase {

    public function test_singleton_returns_same_instance(): void {
        $a = Plugin::instance();
        $b = Plugin::instance();

        $this->assertSame( $a, $b );
    }

    public function test_get_throws_for_unbound_service(): void {
        $this->expectException( \RuntimeException::class );
        $this->expectExceptionMessage( 'Service not bound: NonExistentService' );

        Plugin::instance()->get( 'NonExistentService' );
    }

    public function test_bind_and_get_resolves_service(): void {
        $plugin = Plugin::instance();

        $plugin->bind( 'test.service', fn() => new \stdClass() );

        $service = $plugin->get( 'test.service' );
        $this->assertInstanceOf( \stdClass::class, $service );
    }

    public function test_container_returns_same_instance_on_repeated_get(): void {
        $plugin = Plugin::instance();
        $plugin->bind( 'singleton.test', fn() => new \stdClass() );

        $first  = $plugin->get( 'singleton.test' );
        $second = $plugin->get( 'singleton.test' );

        $this->assertSame( $first, $second );
    }
}

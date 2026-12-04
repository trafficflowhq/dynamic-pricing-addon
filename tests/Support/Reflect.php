<?php
/**
 * Reflection helpers for unit-testing private methods without WordPress.
 *
 * @package TFDPA\Tests
 */

declare(strict_types=1);

namespace TFDPA\Tests\Support;

final class Reflect {

	public static function instance_without_constructor( string $class_name ): object {
		return ( new \ReflectionClass( $class_name ) )->newInstanceWithoutConstructor();
	}

	/**
	 * @param object  $instance Object holding the private method.
	 * @param string  $method   Private method name.
	 * @param mixed[] $args     Arguments to pass.
	 * @return mixed
	 */
	public static function invoke_private( object $instance, string $method, array $args = array() ) {
		$reflection = new \ReflectionMethod( $instance, $method );
		$reflection->setAccessible( true );

		return $reflection->invokeArgs( $instance, $args );
	}
}

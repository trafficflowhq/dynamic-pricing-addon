<?php
/**
 * Golden-fixture parity tests for variation-name normalization.
 * The same fixtures are asserted against the JS twin in
 * tests/js/unit/pricing-core.test.js.
 *
 * @package TFDPA\Tests
 */

declare(strict_types=1);

use TFDPA\Tests\Support\GoldenFixtures;
use TFDPA\Tests\Support\Reflect;

dataset( 'normalization/chars', GoldenFixtures::cases( 'normalization/chars.json' ) );

it( 'normalizes variation names to their golden-fixture form', function ( string $input, string $expected ) {
	$frontend = Reflect::instance_without_constructor( TrafficFlow_Dynamic_Pricing_Addon_Frontend::class );

	$result = Reflect::invoke_private( $frontend, 'tfdpa_normalize_chars', array( $input ) );

	expect( $result )->toBe( $expected );
} )->with( 'normalization/chars' );

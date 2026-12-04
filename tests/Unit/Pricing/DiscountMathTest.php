<?php
/**
 * Golden-fixture parity tests for the pure discount math in
 * TrafficFlow_Dynamic_Pricing_Addon_Frontend. The JS twin
 * (tests/js/unit/pricing-core.test.js) asserts the same fixtures.
 *
 * @package TFDPA\Tests
 */

declare(strict_types=1);

use TFDPA\Tests\Support\GoldenFixtures;
use TFDPA\Tests\Support\Reflect;

dataset( 'pricing/percentage-discount', GoldenFixtures::cases( 'pricing/percentage-discount.json' ) );
dataset( 'pricing/fixed-price', GoldenFixtures::cases( 'pricing/fixed-price.json' ) );

it( 'displays the golden-fixture percentage discounts of the base price', function ( string $base, string $value, string $expected ) {
	$frontend = Reflect::instance_without_constructor( TrafficFlow_Dynamic_Pricing_Addon_Frontend::class );

	$result = Reflect::invoke_private(
		$frontend,
		'tfdpa_calculate_discount_price',
		array(
			(float) $base,
			array(
				'discount_type'  => 'percentage',
				'discount_value' => $value,
			),
		)
	);

	expect( number_format( $result, 2, '.', '' ) )->toBe( $expected );
} )->with( 'pricing/percentage-discount' );

it( 'displays the golden-fixture fixed discounts of the base price', function ( string $base, string $value, string $expected ) {
	$frontend = Reflect::instance_without_constructor( TrafficFlow_Dynamic_Pricing_Addon_Frontend::class );

	$result = Reflect::invoke_private(
		$frontend,
		'tfdpa_calculate_discount_price',
		array(
			(float) $base,
			array(
				'discount_type'  => 'fixed',
				'discount_value' => $value,
			),
		)
	);

	expect( number_format( $result, 2, '.', '' ) )->toBe( $expected );
} )->with( 'pricing/fixed-price' );

it( 'keeps the base price when the discount type is unknown', function () {
	$frontend = Reflect::instance_without_constructor( TrafficFlow_Dynamic_Pricing_Addon_Frontend::class );

	$result = Reflect::invoke_private(
		$frontend,
		'tfdpa_calculate_discount_price',
		array( 100.0, array( 'discount_type' => 'bogus' ) )
	);

	expect( $result )->toEqualWithDelta( 100.0, 1e-9 );
} );

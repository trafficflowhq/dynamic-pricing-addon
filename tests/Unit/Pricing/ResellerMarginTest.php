<?php
/**
 * Golden-fixture parity tests for the reseller margin math in
 * TrafficFlow_Dynamic_Pricing_Addon_Frontend. The JS twin
 * (tests/js/unit/pricing-core.test.js) asserts the same fixtures.
 *
 * @package TFDPA\Tests
 */

declare(strict_types=1);

use TFDPA\Tests\Support\GoldenFixtures;
use TFDPA\Tests\Support\Reflect;

dataset( 'pricing/reseller-margin', GoldenFixtures::cases( 'pricing/reseller-margin.json' ) );

it( 'computes the single-piece UVP and the maximum reseller margin from the golden fixtures', function ( array $reseller_tiers, array $endcustomer_tiers, float $expected_uvp, int $expected_max_margin_pct ) {
	$frontend = Reflect::instance_without_constructor( TrafficFlow_Dynamic_Pricing_Addon_Frontend::class );

	$result = $frontend->tfdpa_compute_max_margin( $reseller_tiers, $endcustomer_tiers );

	expect( $result )->not->toBeNull();
	expect( $result['uvp_qty1'] )->toEqualWithDelta( $expected_uvp, 1e-9 );
	expect( $result['max_margin_pct'] )->toEqualWithDelta( (float) $expected_max_margin_pct, 1e-9 );
} )->with( 'pricing/reseller-margin' );

it( 'returns null when there is no quantity-1 end-customer base', function () {
	$frontend = Reflect::instance_without_constructor( TrafficFlow_Dynamic_Pricing_Addon_Frontend::class );

	$result = $frontend->tfdpa_compute_max_margin(
		array( array( 'from' => 1, 'to' => null, 'base' => 30.0 ) ),
		array( array( 'from' => 6, 'to' => null, 'base' => 40.0 ) )
	);

	expect( $result )->toBeNull();
} );

it( 'returns null when no reseller tier yields a positive margin', function () {
	$frontend = Reflect::instance_without_constructor( TrafficFlow_Dynamic_Pricing_Addon_Frontend::class );

	$result = $frontend->tfdpa_compute_max_margin(
		array( array( 'from' => 1, 'to' => null, 'base' => 44.8 ) ),
		array( array( 'from' => 1, 'to' => null, 'base' => 44.8 ) )
	);

	expect( $result )->toBeNull();
} );

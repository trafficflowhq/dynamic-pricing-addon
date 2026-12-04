<?php
/**
 * Zone tier price tests for the TrafficFlow Dynamic Pricing Addon.
 *
 * Price Based on Country stores one entry per tier and zone: a manual amount,
 * or "exchange rate" with an empty amount, meaning the base (CHF) tier price
 * converted at the zone rate. The quantity table must show the same amounts
 * WooCommerce Dynamic Pricing charges, never an empty "0.00".
 *
 * @package TFDPA\Tests
 */

declare(strict_types=1);

use TFDPA\Tests\Support\Reflect;

function kn_test_base_rules(): array {
	return array(
		'set_58468f3abe982' => array(
			'rules' => array(
				1 => array(
					'from'   => '1',
					'to'     => '1',
					'type'   => 'fixed_price',
					'amount' => '25.90',
				),
				2 => array(
					'from'   => '2',
					'to'     => '3',
					'type'   => 'fixed_price',
					'amount' => '24.60',
				),
				3 => array(
					'from'   => '4',
					'to'     => '',
					'type'   => 'percentage_discount',
					'amount' => '10',
				),
			),
		),
	);
}

function kn_test_combine_zone_rules( array $zone_rules ): array {
	$frontend = Reflect::instance_without_constructor( TrafficFlow_Dynamic_Pricing_Addon_Frontend::class );

	return Reflect::invoke_private( $frontend, 'combine_pricing_rules_with_zone_prices', array( kn_test_base_rules(), $zone_rules ) );
}

function kn_test_tier_amounts( array $rules ): array {
	return array_map(
		static function ( array $rule ) {
			return $rule['amount'];
		},
		$rules['set_58468f3abe982']['rules']
	);
}

beforeEach( function (): void {
	$GLOBALS['kn_test_wcpbc_zone'] = new class() {
		public function get_exchange_rate_price( $price ) {
			return round( $price * 1.1, 2 );
		}
	};
} );

afterEach( function (): void {
	unset( $GLOBALS['kn_test_wcpbc_zone'] );
} );

it( 'uses the manual zone amount of a tier', function () {
	$rules = kn_test_combine_zone_rules(
		array(
			'set_58468f3abe982' => array(
				'rules' => array(
					1 => array(
						'price_method' => 'manual',
						'amount'       => '29.90',
					),
					2 => array(
						'price_method' => 'manual',
						'amount'       => '28.40',
					),
				),
			),
		)
	);

	expect( kn_test_tier_amounts( $rules ) )->toBe( array( 1 => '29.90', 2 => '28.40', 3 => '10' ) );
} );

it( 'converts the base amount of an exchange-rate tier at the zone rate', function () {
	$rules = kn_test_combine_zone_rules(
		array(
			'set_58468f3abe982' => array(
				'rules' => array(
					1 => array(
						'price_method' => 'exchange_rate',
						'amount'       => '',
					),
					2 => array(
						'price_method' => '',
						'amount'       => '',
					),
				),
			),
		)
	);

	expect( kn_test_tier_amounts( $rules ) )->toBe( array( 1 => 28.49, 2 => 27.06, 3 => '10' ) );
} );

it( 'converts a manual tier whose amount was left empty', function () {
	$rules = kn_test_combine_zone_rules(
		array(
			'set_58468f3abe982' => array(
				'rules' => array(
					1 => array(
						'price_method' => 'manual',
						'amount'       => '',
					),
				),
			),
		)
	);

	expect( kn_test_tier_amounts( $rules )[1] )->toBe( 28.49 );
} );

it( 'keeps the base amount of an exchange-rate tier when no zone is active', function () {
	unset( $GLOBALS['kn_test_wcpbc_zone'] );

	$rules = kn_test_combine_zone_rules(
		array(
			'set_58468f3abe982' => array(
				'rules' => array(
					1 => array(
						'price_method' => 'exchange_rate',
						'amount'       => '',
					),
				),
			),
		)
	);

	expect( kn_test_tier_amounts( $rules )[1] )->toBe( '25.90' );
} );

it( 'keeps the percentage of a percentage tier', function () {
	$rules = kn_test_combine_zone_rules(
		array(
			'set_58468f3abe982' => array(
				'rules' => array(
					3 => array(
						'price_method' => 'manual',
						'amount'       => '5',
					),
				),
			),
		)
	);

	expect( kn_test_tier_amounts( $rules )[3] )->toBe( '10' );
} );

it( 'keeps the base amounts of a set without zone prices', function () {
	$rules = kn_test_combine_zone_rules( array() );

	expect( kn_test_tier_amounts( $rules ) )->toBe( array( 1 => '25.90', 2 => '24.60', 3 => '10' ) );
} );

it( 'uses the zone rules of a product without base rules', function () {
	$frontend   = Reflect::instance_without_constructor( TrafficFlow_Dynamic_Pricing_Addon_Frontend::class );
	$zone_rules = kn_test_base_rules();

	expect( Reflect::invoke_private( $frontend, 'combine_pricing_rules_with_zone_prices', array( '', $zone_rules ) ) )->toBe( $zone_rules );
} );

it( 'returns no rules when a product has neither base nor zone rules', function () {
	$frontend = Reflect::instance_without_constructor( TrafficFlow_Dynamic_Pricing_Addon_Frontend::class );

	expect( Reflect::invoke_private( $frontend, 'combine_pricing_rules_with_zone_prices', array( '', '' ) ) )->toBe( array() );
} );

<?php
/**
 * Campaign windows on the addon's own role discounts: save-path validation in
 * TrafficFlow_Dynamic_Pricing_Addon_Admin and the frontend enforcement gate.
 *
 * The vendor helper wc_dynamic_pricing_is_within_date_range() is absent in unit
 * context, so the gate tests exercise the addon's own fallback.
 *
 * @package TFDPA\Tests
 */

declare(strict_types=1);

use TFDPA\Tests\Support\Reflect;

beforeEach(
	function () {
		$GLOBALS['kn_test_timezone'] = 'Europe/Zurich';
		$GLOBALS['kn_test_now']      = '2026-08-18 12:00:00';
	}
);

afterEach(
	function () {
		unset( $GLOBALS['kn_test_now'], $GLOBALS['kn_test_timezone'] );
	}
);

/**
 * Run a raw date through the admin save-path sanitizer.
 *
 * @param string $value Raw submitted value.
 * @return string
 */
function kn_sanitize_campaign_date( string $value ): string {
	$admin = Reflect::instance_without_constructor( TrafficFlow_Dynamic_Pricing_Addon_Admin::class );

	return (string) Reflect::invoke_private( $admin, 'tfdpa_sanitize_campaign_date', array( $value ) );
}

/**
 * Resolve a raw window pair through the admin save path.
 *
 * @param string $from Raw submitted start date.
 * @param string $to   Raw submitted end date.
 * @return array{date_from: string, date_to: string}
 */
function kn_resolve_campaign_window( string $from, string $to ): array {
	$admin = Reflect::instance_without_constructor( TrafficFlow_Dynamic_Pricing_Addon_Admin::class );

	return (array) Reflect::invoke_private( $admin, 'tfdpa_resolve_campaign_window', array( $from, $to ) );
}

/**
 * Evaluate a decoded discount payload through the frontend gate.
 *
 * @param mixed $discount_data Decoded discount payload.
 * @return bool
 */
function kn_discount_window_active( $discount_data ): bool {
	$frontend = Reflect::instance_without_constructor( TrafficFlow_Dynamic_Pricing_Addon_Frontend::class );

	return (bool) Reflect::invoke_private( $frontend, 'tfdpa_is_discount_window_active', array( $discount_data ) );
}

it( 'keeps a well-formed date', function () {
	expect( kn_sanitize_campaign_date( '2026-09-01' ) )->toBe( '2026-09-01' );
	expect( kn_sanitize_campaign_date( '  2026-09-01  ' ) )->toBe( '2026-09-01' );
} );

it( 'drops a date that does not match the expected format', function () {
	expect( kn_sanitize_campaign_date( '' ) )->toBe( '' );
	expect( kn_sanitize_campaign_date( '01.09.2026' ) )->toBe( '' );
	expect( kn_sanitize_campaign_date( '2026-9-1' ) )->toBe( '' );
	expect( kn_sanitize_campaign_date( 'tomorrow' ) )->toBe( '' );
	expect( kn_sanitize_campaign_date( '2026-09-01 12:00:00' ) )->toBe( '' );
} );

it( 'drops a date that is well-formed but not a real calendar day', function () {
	expect( kn_sanitize_campaign_date( '2026-02-30' ) )->toBe( '' );
	expect( kn_sanitize_campaign_date( '2026-13-01' ) )->toBe( '' );
	expect( kn_sanitize_campaign_date( '2026-00-10' ) )->toBe( '' );
} );

it( 'accepts a leap day only in a leap year', function () {
	expect( kn_sanitize_campaign_date( '2028-02-29' ) )->toBe( '2028-02-29' );
	expect( kn_sanitize_campaign_date( '2026-02-29' ) )->toBe( '' );
} );

it( 'keeps a valid window as submitted', function () {
	expect( kn_resolve_campaign_window( '2026-09-01', '2026-09-30' ) )->toBe(
		array(
			'date_from' => '2026-09-01',
			'date_to'   => '2026-09-30',
		)
	);
} );

it( 'keeps an open-ended window', function () {
	expect( kn_resolve_campaign_window( '2026-09-01', '' ) )->toBe(
		array(
			'date_from' => '2026-09-01',
			'date_to'   => '',
		)
	);

	expect( kn_resolve_campaign_window( '', '2026-09-30' ) )->toBe(
		array(
			'date_from' => '',
			'date_to'   => '2026-09-30',
		)
	);
} );

it( 'drops both bounds of an inverted range', function () {
	expect( kn_resolve_campaign_window( '2026-09-30', '2026-09-01' ) )->toBe(
		array(
			'date_from' => '',
			'date_to'   => '',
		)
	);
} );

it( 'keeps a single-day window', function () {
	expect( kn_resolve_campaign_window( '2026-09-01', '2026-09-01' ) )->toBe(
		array(
			'date_from' => '2026-09-01',
			'date_to'   => '2026-09-01',
		)
	);
} );

it( 'drops only the invalid half of a partially invalid window', function () {
	expect( kn_resolve_campaign_window( 'nonsense', '2026-09-30' ) )->toBe(
		array(
			'date_from' => '',
			'date_to'   => '2026-09-30',
		)
	);
} );

it( 'applies a discount whose window has no date keys', function () {
	expect(
		kn_discount_window_active(
			array(
				'discount_type'  => 'percentage',
				'discount_value' => 10,
			)
		)
	)->toBeTrue();
} );

it( 'applies a discount inside its campaign window', function () {
	expect(
		kn_discount_window_active(
			array(
				'discount_type'  => 'percentage',
				'discount_value' => 10,
				'date_from'      => '2026-08-01',
				'date_to'        => '2026-08-31',
			)
		)
	)->toBeTrue();
} );

it( 'suppresses a discount whose campaign window expired', function () {
	expect(
		kn_discount_window_active(
			array(
				'discount_type'  => 'percentage',
				'discount_value' => 10,
				'date_from'      => '2026-01-01',
				'date_to'        => '2026-01-31',
			)
		)
	)->toBeFalse();
} );

it( 'suppresses a discount whose campaign window has not started', function () {
	expect(
		kn_discount_window_active(
			array(
				'discount_type'  => 'percentage',
				'discount_value' => 10,
				'date_from'      => '2026-09-01',
				'date_to'        => '2026-09-30',
			)
		)
	)->toBeFalse();
} );

it( 'includes both campaign boundary days', function () {
	$starts_today = array(
		'discount_type'  => 'percentage',
		'discount_value' => 10,
		'date_from'      => '2026-08-18',
		'date_to'        => '2026-08-31',
	);
	expect( kn_discount_window_active( $starts_today ) )->toBeTrue();

	$ends_today = array(
		'discount_type'  => 'percentage',
		'discount_value' => 10,
		'date_from'      => '2026-08-01',
		'date_to'        => '2026-08-18',
	);
	expect( kn_discount_window_active( $ends_today ) )->toBeTrue();
} );

it( 'treats a non-array payload as unrestricted', function () {
	expect( kn_discount_window_active( null ) )->toBeTrue();
	expect( kn_discount_window_active( 'garbage' ) )->toBeTrue();
} );

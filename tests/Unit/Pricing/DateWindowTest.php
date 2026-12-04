<?php
/**
 * Date-window evaluation for pricing rule sets in
 * TrafficFlow_Dynamic_Pricing_Addon_Frontend.
 *
 * The vendor helper wc_dynamic_pricing_is_within_date_range() is absent in unit
 * context, so these tests pin the addon's own fallback, which mirrors it.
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
 * Evaluate a date window through the private helper.
 *
 * @param string|null $from Window start.
 * @param string|null $to   Window end.
 * @return bool
 */
function kn_is_within_window( ?string $from, ?string $to ): bool {
	$frontend = Reflect::instance_without_constructor( TrafficFlow_Dynamic_Pricing_Addon_Frontend::class );

	return (bool) Reflect::invoke_private( $frontend, 'tfdpa_is_within_date_window', array( $from, $to ) );
}

it( 'treats an absent window as always active', function () {
	expect( kn_is_within_window( '', '' ) )->toBeTrue();
	expect( kn_is_within_window( null, null ) )->toBeTrue();
} );

it( 'deactivates a window that ended before today', function () {
	expect( kn_is_within_window( '2026-01-01', '2026-01-31' ) )->toBeFalse();
} );

it( 'deactivates a window that starts after today', function () {
	expect( kn_is_within_window( '2026-09-01', '2026-09-30' ) )->toBeFalse();
} );

it( 'activates a window that contains today', function () {
	expect( kn_is_within_window( '2026-08-01', '2026-08-31' ) )->toBeTrue();
} );

it( 'includes both boundary days', function () {
	// Today is the first day of the window.
	expect( kn_is_within_window( '2026-08-18', '2026-08-31' ) )->toBeTrue();
	// Today is the last day of the window.
	expect( kn_is_within_window( '2026-08-01', '2026-08-18' ) )->toBeTrue();
	// Single-day window on today.
	expect( kn_is_within_window( '2026-08-18', '2026-08-18' ) )->toBeTrue();
} );

it( 'honours an open-ended start date', function () {
	expect( kn_is_within_window( '2026-08-01', '' ) )->toBeTrue();
	expect( kn_is_within_window( '2026-09-01', '' ) )->toBeFalse();
} );

it( 'honours an open-ended end date', function () {
	expect( kn_is_within_window( '', '2026-08-31' ) )->toBeTrue();
	expect( kn_is_within_window( '', '2026-01-31' ) )->toBeFalse();
} );

it( 'fails open on malformed dates so a typo cannot hide live pricing', function () {
	expect( kn_is_within_window( 'not-a-date', '' ) )->toBeTrue();
	expect( kn_is_within_window( '', 'garbage' ) )->toBeTrue();
	expect( kn_is_within_window( '2026-13-45', '2026-99-01' ) )->toBeTrue();
} );

it( 'evaluates the boundary in site time, not UTC', function () {
	// 00:30 site time on the first day of the window is already inside it,
	// even though the same instant is still the previous day in UTC.
	$GLOBALS['kn_test_now'] = '2026-08-18 00:30:00';
	expect( kn_is_within_window( '2026-08-18', '2026-08-31' ) )->toBeTrue();

	// 23:30 site time on the last day is still inside the window.
	$GLOBALS['kn_test_now'] = '2026-08-31 23:30:00';
	expect( kn_is_within_window( '2026-08-01', '2026-08-31' ) )->toBeTrue();

	// One minute past the 23:59 cutoff on the final day closes the window.
	$GLOBALS['kn_test_now'] = '2026-09-01 00:00:00';
	expect( kn_is_within_window( '2026-08-01', '2026-08-31' ) )->toBeFalse();
} );

it( 'reads the window from a pricing rule set', function () {
	$frontend = Reflect::instance_without_constructor( TrafficFlow_Dynamic_Pricing_Addon_Frontend::class );

	$active = Reflect::invoke_private(
		$frontend,
		'tfdpa_is_rule_set_active',
		array( array( 'date_from' => '2026-08-01', 'date_to' => '2026-08-31' ) )
	);
	expect( $active )->toBeTrue();

	$expired = Reflect::invoke_private(
		$frontend,
		'tfdpa_is_rule_set_active',
		array( array( 'date_from' => '2026-01-01', 'date_to' => '2026-01-31' ) )
	);
	expect( $expired )->toBeFalse();
} );

it( 'treats a rule set without date keys as active', function () {
	$frontend = Reflect::instance_without_constructor( TrafficFlow_Dynamic_Pricing_Addon_Frontend::class );

	$legacy = Reflect::invoke_private(
		$frontend,
		'tfdpa_is_rule_set_active',
		array( array( 'rules' => array() ) )
	);

	expect( $legacy )->toBeTrue();
} );

<?php
/**
 * Pricing panel save handlers for users who cannot see the panel.
 *
 * Dynamic Pricing hides its product panel from users without the
 * `manage_woocommerce` capability but still deletes `_pricing_rules` on their
 * saves. The addon removes that handler, and the zone-rule handler of Price
 * Based on Country Pro, for such a save. These tests pin which callbacks are
 * removed and that the walk does not depend on the vendors' priorities.
 *
 * @package TFDPA\Tests
 */

declare(strict_types=1);

use TFDPA\Tests\Support\Reflect;

if ( ! class_exists( 'woocommerce_product_pricing_rules_admin' ) ) {
	class woocommerce_product_pricing_rules_admin {}
}

if ( ! class_exists( 'WCPBC_Dynamic_Pricing_Pro' ) ) {
	class WCPBC_Dynamic_Pricing_Pro {}
}

beforeEach( function () {
	$this->admin          = Reflect::instance_without_constructor( TrafficFlow_Dynamic_Pricing_Addon_Admin::class );
	$this->dp_save        = array( new woocommerce_product_pricing_rules_admin(), 'process_meta_box' );
	$this->wcpbc_save     = array( 'WCPBC_Dynamic_Pricing_Pro', 'save_meta_data' );
	$this->discounts_save = array( $this->admin, 'tfdpa_save_product_role_discounts' );
	$this->woo_save       = 'WC_Meta_Box_Product_Data::save';

	$hook            = new WP_Hook();
	$hook->callbacks = array(
		0  => array( 'guard' => array( 'function' => array( $this->admin, 'tfdpa_keep_hidden_pricing_rules' ) ) ),
		3  => array( 'dp' => array( 'function' => $this->dp_save ) ),
		10 => array(
			'woo'       => array( 'function' => $this->woo_save ),
			'discounts' => array( 'function' => $this->discounts_save ),
		),
		12 => array( 'wcpbc' => array( 'function' => $this->wcpbc_save ) ),
	);

	$GLOBALS['wp_filter']['woocommerce_process_product_meta'] = $hook;
	$GLOBALS['kn_test_removed_actions']                        = array();
	$GLOBALS['kn_test_caps']                                   = array();
	unset( $GLOBALS['kn_test_filters'] );
} );

afterEach( function () {
	unset( $GLOBALS['wp_filter'], $GLOBALS['kn_test_removed_actions'], $GLOBALS['kn_test_caps'], $GLOBALS['kn_test_filters'] );
} );

it( 'removes both pricing panel save handlers for a user who cannot manage WooCommerce', function () {
	$this->admin->tfdpa_keep_hidden_pricing_rules();

	expect( $GLOBALS['kn_test_removed_actions'] )->toBe(
		array(
			array( 'woocommerce_process_product_meta', $this->dp_save, 3 ),
			array( 'woocommerce_process_product_meta', $this->wcpbc_save, 12 ),
		)
	);
} );

it( 'leaves the WooCommerce and role discount save handlers registered', function () {
	$this->admin->tfdpa_keep_hidden_pricing_rules();

	$removed = array_column( $GLOBALS['kn_test_removed_actions'], 1 );

	expect( $removed )->not->toContain( $this->woo_save )
		->and( $removed )->not->toContain( $this->discounts_save );
} );

it( 'keeps every handler for a user who can manage WooCommerce', function () {
	$GLOBALS['kn_test_caps'] = array( 'manage_woocommerce' );

	$this->admin->tfdpa_keep_hidden_pricing_rules();

	expect( $GLOBALS['kn_test_removed_actions'] )->toBe( array() );
} );

it( 'follows the Dynamic Pricing capability filter', function () {
	$GLOBALS['kn_test_filters'] = array( 'current_user_can_manage_dynamic_pricing' => true );

	$this->admin->tfdpa_keep_hidden_pricing_rules();

	expect( $GLOBALS['kn_test_removed_actions'] )->toBe( array() );
} );

it( 'matches the Price Based on Country handler registered with an object or a leading backslash', function ( $target ) {
	$admin   = $this->admin;
	$matcher = static fn( $callback ): bool => Reflect::invoke_private( $admin, 'tfdpa_is_pricing_panel_save', array( $callback ) );

	expect( $matcher( array( $target, 'save_meta_data' ) ) )->toBeTrue();
} )->with(
	array(
		'object'           => fn() => new WCPBC_Dynamic_Pricing_Pro(),
		'leading backslash' => '\\WCPBC_Dynamic_Pricing_Pro',
	)
);

it( 'ignores callbacks with the same method name on other classes', function () {
	$admin   = $this->admin;
	$matcher = static fn( $callback ): bool => Reflect::invoke_private( $admin, 'tfdpa_is_pricing_panel_save', array( $callback ) );

	expect( $matcher( array( new stdClass(), 'process_meta_box' ) ) )->toBeFalse()
		->and( $matcher( array( 'WC_Meta_Box_Product_Data', 'save_meta_data' ) ) )->toBeFalse()
		->and( $matcher( 'process_meta_box' ) )->toBeFalse();
} );

it( 'does nothing when the hook is not registered', function () {
	unset( $GLOBALS['wp_filter'] );

	$this->admin->tfdpa_keep_hidden_pricing_rules();

	expect( $GLOBALS['kn_test_removed_actions'] )->toBe( array() );
} );

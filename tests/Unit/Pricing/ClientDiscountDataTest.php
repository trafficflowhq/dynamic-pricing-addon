<?php
/**
 * Discount data handed to the product-page script.
 *
 * The script decides by role which discount it shows in the price above the
 * size chips. It must follow the server's own "applies to" rule, or a reseller
 * sees the full price on the product page while the cart charges the discount.
 *
 * @package TFDPA\Tests
 */

declare(strict_types=1);

use TFDPA\Tests\Support\Reflect;

/**
 * Run tfdpa_get_client_discount_data() for one product with preset caches.
 *
 * @param string[] $user_roles Roles of the current user.
 * @param array    $conditions Conditions of the product's only rule set.
 * @return array
 */
function kn_client_discount_data( array $user_roles, array $conditions ): array {
	$frontend = Reflect::instance_without_constructor( TrafficFlow_Dynamic_Pricing_Addon_Frontend::class );
	$product  = new class( 5 ) extends WC_Product {
		public function is_type( $type ): bool {
			return 'simple' === $type;
		}
	};

	Closure::bind(
		function () use ( $user_roles, $conditions ) {
			$this->tfdpa_cache_roles       = $user_roles;
			$this->tfdpa_cache_rules[5]    = array(
				'set_a' => array(
					'conditions' => $conditions,
					'rules'      => array( array( 'from' => '1', 'to' => '', 'type' => 'fixed_price', 'amount' => '26.40' ) ),
				),
			);
			$this->tfdpa_cache_discount[5] = array(
				'set_a' => array(
					'discount_type'  => 'percentage',
					'discount_value' => 33,
					'required_roles' => array( 'guest', 'customer' ),
				),
			);
		},
		$frontend,
		TrafficFlow_Dynamic_Pricing_Addon_Frontend::class
	)();

	return (array) Reflect::invoke_private( $frontend, 'tfdpa_get_client_discount_data', array( $product ) );
}

/**
 * One "applies to" condition.
 *
 * @param string   $applies_to everyone, authenticated, unauthenticated or roles.
 * @param string[] $roles      Roles for "roles".
 * @return array
 */
function kn_applies_to( string $applies_to, array $roles = array() ): array {
	return array(
		1 => array(
			'type' => 'apply_to',
			'args' => array( 'applies_to' => $applies_to, 'roles' => $roles ),
		),
	);
}

afterEach( function () {
	unset( $GLOBALS['kn_test_logged_in'] );
} );

it( 'hands a reseller the discount of a rule set for everyone', function () {
	$data = kn_client_discount_data( array( 'administrator', 'reseller' ), kn_applies_to( 'everyone' ) );

	expect( $data )->toHaveKey( 'set_a' )
		->and( $data['set_a']['required_roles'] )->toBe( array() )
		->and( $data['set_a']['discount_value'] )->toBe( 33 );
} );

it( 'keeps a role-scoped discount for the roles it names', function () {
	expect( kn_client_discount_data( array( 'reseller' ), kn_applies_to( 'roles', array( 'reseller' ) ) ) )->toHaveKey( 'set_a' )
		->and( kn_client_discount_data( array( 'customer' ), kn_applies_to( 'roles', array( 'reseller' ) ) ) )->toBe( array() );
} );

it( 'follows the login state for authenticated and unauthenticated sets', function () {
	$GLOBALS['kn_test_logged_in'] = true;

	expect( kn_client_discount_data( array( 'reseller' ), kn_applies_to( 'authenticated' ) ) )->toHaveKey( 'set_a' )
		->and( kn_client_discount_data( array( 'reseller' ), kn_applies_to( 'unauthenticated' ) ) )->toBe( array() );

	$GLOBALS['kn_test_logged_in'] = false;

	expect( kn_client_discount_data( array( 'guest' ), kn_applies_to( 'unauthenticated' ) ) )->toHaveKey( 'set_a' );
} );

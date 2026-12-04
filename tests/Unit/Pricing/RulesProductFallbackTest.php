<?php
/**
 * Pricing-rule lookup for variations whose parent cannot be loaded.
 *
 * Rules live on the parent product, so every variation lookup first loads the
 * parent. An orphaned or half-created variation has no loadable parent; the
 * lookup must fall back to the variation instead of handing `false` to the
 * typed rule reader (which made Klaviyo product webhooks fail).
 *
 * @package TFDPA\Tests
 */

declare(strict_types=1);

use TFDPA\Tests\Support\Reflect;

beforeEach( function () {
	$GLOBALS['kn_test_products'] = array();

	$this->simple = static fn( int $id ): WC_Product => new class( $id ) extends WC_Product {
		public function is_type( $type ): bool {
			return 'simple' === $type;
		}

		public function get_parent_id(): int {
			return 0;
		}
	};

	$this->variation = static fn( int $id, int $parent_id ): WC_Product_Variation => new class( $id, $parent_id ) extends WC_Product_Variation {
		public function __construct( int $id, private int $parent_id ) {
			parent::__construct( $id );
		}

		public function is_type( $type ): bool {
			return 'variation' === $type;
		}

		public function get_parent_id(): int {
			return $this->parent_id;
		}
	};

	$this->resolve = static fn( WC_Product $product ): WC_Product => Reflect::invoke_private(
		Reflect::instance_without_constructor( TrafficFlow_Dynamic_Pricing_Addon_Frontend::class ),
		'tfdpa_get_rules_product',
		array( $product )
	);
} );

afterEach( function () {
	unset( $GLOBALS['kn_test_products'] );
} );

it( 'reads pricing rules from the parent of a variation', function () {
	$parent                          = ( $this->simple )( 3 );
	$GLOBALS['kn_test_products'][3] = $parent;

	expect( ( $this->resolve )( ( $this->variation )( 7, 3 ) ) )->toBe( $parent );
} );

it( 'falls back to the variation when its parent cannot be loaded', function ( int $parent_id ) {
	$variation = ( $this->variation )( 7, $parent_id );

	expect( ( $this->resolve )( $variation ) )->toBe( $variation );
} )->with(
	array(
		'parent deleted' => array( 3 ),
		'no parent id'   => array( 0 ),
	)
);

it( 'uses a simple product as its own rule holder', function () {
	$product = ( $this->simple )( 5 );

	expect( ( $this->resolve )( $product ) )->toBe( $product );
} );

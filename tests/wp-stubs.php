<?php
/**
 * Minimal WordPress stubs so plugin class files can load without WordPress.
 * Only what runs at file-load time belongs here; anything needing more than
 * a no-op is integration-test territory, not a unit concern.
 *
 * @package TFDPA\Tests
 */

declare(strict_types=1);

if ( ! function_exists( 'add_filter' ) ) {
	function add_filter( ...$args ): bool {
		return true;
	}
}

if ( ! function_exists( 'add_action' ) ) {
	function add_action( ...$args ): bool {
		return true;
	}
}

if ( ! function_exists( 'remove_filter' ) ) {
	function remove_filter( ...$args ): bool {
		return true;
	}
}

if ( ! function_exists( 'remove_action' ) ) {
	// $GLOBALS['kn_test_removed_actions'] records every removal for assertions.
	function remove_action( $hook_name, $callback, $priority = 10 ): bool {
		$GLOBALS['kn_test_removed_actions'][] = array( $hook_name, $callback, $priority );
		return true;
	}
}

if ( ! class_exists( 'WP_Hook' ) ) {
	class WP_Hook {
		public $callbacks = array();
	}
}

if ( ! function_exists( 'add_shortcode' ) ) {
	function add_shortcode( ...$args ): bool {
		return true;
	}
}

if ( ! function_exists( 'apply_filters' ) ) {
	function apply_filters( $hook_name, $value, ...$args ) {
		if ( isset( $GLOBALS['kn_test_filters'] ) && array_key_exists( $hook_name, $GLOBALS['kn_test_filters'] ) ) {
			return $GLOBALS['kn_test_filters'][ $hook_name ];
		}
		return $value;
	}
}

if ( ! function_exists( 'wp_print_inline_script_tag' ) ) {
	function wp_print_inline_script_tag( $javascript, $attributes = array() ): void {
		$attr = '';
		foreach ( $attributes as $name => $value ) {
			$attr .= ' ' . $name . '="' . $value . '"';
		}
		echo "<script{$attr}>\n{$javascript}\n</script>\n";
	}
}

if ( ! function_exists( 'wp_parse_url' ) ) {
	function wp_parse_url( $url, $component = -1 ) {
		return parse_url( (string) $url, $component );
	}
}

if ( ! function_exists( 'is_admin' ) ) {
	function is_admin(): bool {
		return ! empty( $GLOBALS['kn_test_is_admin'] );
	}
}

if ( ! function_exists( 'is_shop' ) ) {
	function is_shop(): bool {
		return ! empty( $GLOBALS['kn_test_is_shop'] );
	}
}

if ( ! function_exists( 'wp_doing_ajax' ) ) {
	function wp_doing_ajax(): bool {
		return ! empty( $GLOBALS['kn_test_doing_ajax'] );
	}
}

if ( ! function_exists( 'wp_doing_cron' ) ) {
	function wp_doing_cron(): bool {
		return ! empty( $GLOBALS['kn_test_doing_cron'] );
	}
}

if ( ! function_exists( 'is_singular' ) ) {
	function is_singular( $post_types = '' ): bool { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.Found -- Core signature.
		return ! empty( $GLOBALS['kn_test_is_singular'] );
	}
}

if ( ! function_exists( 'esc_html' ) ) {
	function esc_html( $text ): string {
		return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' );
	}
}

if ( ! function_exists( 'esc_attr' ) ) {
	function esc_attr( $text ): string {
		return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' );
	}
}

if ( ! function_exists( 'wp_kses_post' ) ) {
	// The unit suite feeds these helpers markup it authored itself, so the stub
	// passes it through; the escaping behaviour belongs to WordPress.
	function wp_kses_post( $text ): string {
		return (string) $text;
	}
}

if ( ! function_exists( 'sanitize_title' ) ) {
	// Trimmed-down parity with WordPress core: strip tags, transliterate the
	// Latin-1 accents that appear in DE/FR/IT shop content (so 'Broschüre'
	// becomes 'broschure', as core's remove_accents() would), lowercase, then
	// collapse non-alphanumerics to hyphens. Enough to pin the slug
	// normalization the shop-exclusion query relies on.
	function sanitize_title( $title ) {
		$title = wp_strip_all_tags( (string) $title );
		$title = strtr(
			$title,
			array(
				'ä' => 'a',
				'ö' => 'o',
				'ü' => 'u',
				'Ä' => 'A',
				'Ö' => 'O',
				'Ü' => 'U',
				'ß' => 'ss',
				'à' => 'a',
				'â' => 'a',
				'é' => 'e',
				'è' => 'e',
				'ê' => 'e',
				'ë' => 'e',
				'î' => 'i',
				'ï' => 'i',
				'ô' => 'o',
				'ù' => 'u',
				'û' => 'u',
				'ç' => 'c',
			)
		);
		$title = strtolower( $title );
		$title = preg_replace( '/[^a-z0-9_]+/', '-', $title );
		return trim( (string) $title, '-' );
	}
}

if ( ! function_exists( 'wp_strip_all_tags' ) ) {
	function wp_strip_all_tags( $string ) {
		return trim( (string) preg_replace( '/<[^>]*>/', '', (string) $string ) );
	}
}

if ( ! function_exists( 'wp_make_link_relative' ) ) {
	// Verbatim from WordPress core (wp-includes/formatting.php) so the test pins
	// the real relativization the search feed relies on, not a simplification.
	function wp_make_link_relative( $link ) {
		return preg_replace( '|^(https?:)?//[^/]+(/?.*)|i', '$2', $link );
	}
}

if ( ! function_exists( 'get_current_screen' ) ) {
	function get_current_screen() {
		return $GLOBALS['kn_test_screen'] ?? null;
	}
}

if ( ! function_exists( 'wp_timezone' ) ) {
	function wp_timezone(): DateTimeZone {
		return new DateTimeZone( $GLOBALS['kn_test_timezone'] ?? 'Europe/Zurich' );
	}
}

if ( ! function_exists( 'wp_date' ) ) {
	function wp_date( $format, $timestamp = null ) {
		$date = new DateTimeImmutable( '@' . (string) ( $timestamp ?? time() ) );
		return $date->setTimezone( wp_timezone() )->format( (string) $format );
	}
}

if ( ! function_exists( 'current_datetime' ) ) {
	// $GLOBALS['kn_test_now'] pins "now" so date-window tests are not
	// wall-clock dependent.
	function current_datetime(): DateTimeImmutable {
		return new DateTimeImmutable( $GLOBALS['kn_test_now'] ?? 'now', wp_timezone() );
	}
}

if ( ! function_exists( 'current_time' ) ) {
	function current_time( $type = 'Y-m-d', $gmt = 0 ) {
		return current_datetime()->format( 'timestamp' === $type ? 'U' : (string) $type );
	}
}

if ( ! function_exists( 'absint' ) ) {
	function absint( $maybeint ): int {
		return abs( (int) $maybeint );
	}
}

if ( ! function_exists( 'sanitize_key' ) ) {
	function sanitize_key( $key ): string {
		return preg_replace( '/[^a-z0-9_\-]/', '', strtolower( (string) $key ) ) ?? '';
	}
}

if ( ! function_exists( 'wp_unslash' ) ) {
	function wp_unslash( $value ) {
		if ( is_array( $value ) ) {
			return array_map( 'wp_unslash', $value );
		}

		return is_string( $value ) ? stripslashes( $value ) : $value;
	}
}

if ( ! function_exists( 'sanitize_text_field' ) ) {
	function sanitize_text_field( $str ): string {
		return trim( wp_strip_all_tags( (string) $str ) );
	}
}

if ( ! function_exists( 'get_option' ) ) {
	// $GLOBALS['kn_test_options'] backs the option store for unit tests.
	function get_option( $option, $default_value = false ) {
		return $GLOBALS['kn_test_options'][ $option ] ?? $default_value;
	}
}

if ( ! function_exists( 'get_post_type' ) ) {
	// $GLOBALS['kn_test_post_types'] maps post ID => post type.
	function get_post_type( $post = null ) {
		$post_id = is_object( $post ) ? (int) ( $post->ID ?? 0 ) : (int) $post;
		return $GLOBALS['kn_test_post_types'][ $post_id ] ?? false;
	}
}

if ( ! function_exists( 'is_user_logged_in' ) ) {
	function is_user_logged_in(): bool {
		return ! empty( $GLOBALS['kn_test_logged_in'] );
	}
}

if ( ! function_exists( 'current_user_can' ) ) {
	// $GLOBALS['kn_test_caps'] holds the roles/capabilities of the current user.
	function current_user_can( $capability, ...$args ): bool {
		return in_array( $capability, (array) ( $GLOBALS['kn_test_caps'] ?? array() ), true );
	}
}

if ( ! function_exists( 'wp_roles' ) ) {
	// $GLOBALS['kn_test_roles'] mirrors the site's editable roles for unit tests.
	function wp_roles(): object {
		$roles = $GLOBALS['kn_test_roles'] ?? array(
			'customer' => array( 'name' => 'Kunde' ),
			'personal' => array( 'name' => 'Personal' ),
			'reseller' => array( 'name' => 'Reseller' ),
			'apotheke' => array( 'name' => 'Apotheke' ),
		);

		return (object) array( 'roles' => $roles );
	}
}

if ( ! function_exists( 'get_role' ) ) {
	function get_role( $role ): ?object {
		$roles = wp_roles()->roles;

		return isset( $roles[ $role ] ) ? (object) $roles[ $role ] : null;
	}
}

if ( ! function_exists( 'add_role' ) ) {
	// Records every registration in $GLOBALS['kn_test_added_roles'] as [slug, name, caps].
	function add_role( $role, $display_name, $capabilities = array() ): ?object {
		$GLOBALS['kn_test_added_roles'][] = array( $role, $display_name, $capabilities );

		return (object) array(
			'name'         => $display_name,
			'capabilities' => $capabilities,
		);
	}
}

if ( ! function_exists( '__' ) ) {
	// The theme's 'kingnature' text domain is never loaded, so core returns the
	// source string too; the stub mirrors that.
	function __( $text, $domain = 'default' ) {
		return (string) $text;
	}
}

if ( ! class_exists( 'WC_Order' ) ) {
	// Marker only: the theme guards on the type, the fakes supply the methods.
	class WC_Order {} // phpcs:ignore Universal.Files.SeparateFunctionsFromOO.Mixed -- Test stub.
}

if ( ! class_exists( 'WC_Order_Item' ) ) {
	// Marker only: the theme guards on the type, the fakes supply get_meta().
	class WC_Order_Item {} // phpcs:ignore Universal.Files.SeparateFunctionsFromOO.Mixed -- Test stub.
}

if ( ! class_exists( 'WC_Order_Item_Product' ) ) {
	// Marker only: the fakes supply get_product().
	class WC_Order_Item_Product extends WC_Order_Item {} // phpcs:ignore Universal.Files.SeparateFunctionsFromOO.Mixed -- Test stub.
}

if ( ! function_exists( 'get_posts' ) ) {
	// $GLOBALS['kn_test_get_posts'] is the result of every query; $GLOBALS['kn_test_get_posts_by_name']
	// maps a queried slug to its result instead.
	function get_posts( $args = null ): array {
		if ( is_array( $args ) && isset( $args['name'], $GLOBALS['kn_test_get_posts_by_name'] ) ) {
			return $GLOBALS['kn_test_get_posts_by_name'][ $args['name'] ] ?? array();
		}
		return $GLOBALS['kn_test_get_posts'] ?? array();
	}
}

if ( ! function_exists( 'get_the_title' ) ) {
	// $GLOBALS['kn_test_titles'] maps post ID => title.
	function get_the_title( $post = 0 ): string {
		return (string) ( $GLOBALS['kn_test_titles'][ (int) $post ] ?? '' );
	}
}

if ( ! function_exists( 'get_post_field' ) ) {
	// $GLOBALS['kn_test_post_fields'] maps post ID => [ field => value ]; anything else is ''.
	function get_post_field( $field, $post = null, $context = 'display' ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundAfterLastUsed -- Core signature.
		return $GLOBALS['kn_test_post_fields'][ (int) $post ][ $field ] ?? '';
	}
}

if ( ! function_exists( 'get_post_status' ) ) {
	function get_post_status( $post = null ) {
		return $GLOBALS['kn_test_post_status'][ (int) $post ] ?? 'publish';
	}
}

if ( ! function_exists( 'get_permalink' ) ) {
	// $GLOBALS['kn_test_permalinks'] maps post ID => permalink.
	function get_permalink( $post = 0 ) {
		return $GLOBALS['kn_test_permalinks'][ (int) $post ] ?? false;
	}
}

if ( ! function_exists( 'esc_url' ) ) {
	function esc_url( $url ): string {
		return str_replace( '&', '&#038;', (string) $url );
	}
}

if ( ! function_exists( 'esc_url_raw' ) ) {
	function esc_url_raw( $url ): string {
		return (string) $url;
	}
}

if ( ! class_exists( 'WC_Email' ) ) {
	// Marker plus the e-mail ID the theme's e-mail hooks read.
	class WC_Email { // phpcs:ignore Universal.Files.SeparateFunctionsFromOO.Mixed -- Test stub.
		public $id = '';
	}
}

if ( ! class_exists( 'WC_Product' ) ) {
	// Marker plus the accessors the card badge and the advantages filter read.
	class WC_Product { // phpcs:ignore Universal.Files.SeparateFunctionsFromOO.Mixed -- Test stub.
		private int $id;

		/** @var int[] */
		private array $children;

		/**
		 * @param int   $id       Product ID.
		 * @param int[] $children Variation IDs, for variable products.
		 */
		public function __construct( int $id = 0, array $children = [] ) {
			$this->id       = $id;
			$this->children = $children;
		}

		public function get_id(): int {
			return $this->id;
		}

		/**
		 * @return int[]
		 */
		public function get_children(): array {
			return $this->children;
		}
	}
}

if ( ! class_exists( 'WC_Product_Variation' ) ) {
	class WC_Product_Variation extends WC_Product {} // phpcs:ignore Universal.Files.SeparateFunctionsFromOO.Mixed -- Test stub.
}

if ( ! class_exists( 'KN_Test_Product' ) ) {
	// A product of any type with the fields the brochure and guide cards read.
	class KN_Test_Product extends WC_Product { // phpcs:ignore Universal.Files.SeparateFunctionsFromOO.Mixed -- Test stub.
		private string $type;

		/** @var array<string, mixed> */
		private array $props;

		/**
		 * @param int                  $id       Product ID.
		 * @param string               $type     simple|variable|variation|grouped|….
		 * @param array<string, mixed> $props    name, status, image_id, parent_id, default_attributes, attributes.
		 * @param int[]                $children Variation IDs, for variable products.
		 */
		public function __construct( int $id, string $type = 'simple', array $props = [], array $children = [] ) {
			parent::__construct( $id, $children );
			$this->type  = $type;
			$this->props = $props;
		}

		public function get_type(): string {
			return $this->type;
		}

		/**
		 * @param string|string[] $type Type or types.
		 */
		public function is_type( $type ): bool {
			return in_array( $this->type, (array) $type, true );
		}

		public function get_name(): string {
			return (string) ( $this->props['name'] ?? '' );
		}

		public function get_status(): string {
			return (string) ( $this->props['status'] ?? 'publish' );
		}

		public function get_image_id(): int {
			return (int) ( $this->props['image_id'] ?? 0 );
		}

		public function get_parent_id(): int {
			return (int) ( $this->props['parent_id'] ?? 0 );
		}

		/**
		 * @return array<string, string>
		 */
		public function get_default_attributes(): array {
			return (array) ( $this->props['default_attributes'] ?? [] );
		}

		/**
		 * @return array<string, string>
		 */
		public function get_attributes(): array {
			return (array) ( $this->props['attributes'] ?? [] );
		}
	}
}

if ( ! function_exists( 'pll_current_language' ) ) {
	// $GLOBALS['kn_test_language'] pins the frontend language; false mirrors
	// Polylang being unable to determine one.
	function pll_current_language( $value = 'slug' ) {
		return $GLOBALS['kn_test_language'] ?? false;
	}
}

if ( ! function_exists( 'pll_get_post' ) ) {
	// $GLOBALS['kn_test_pll_posts'] maps post ID => [ language => translation ID ];
	// unmapped posts resolve to themselves, which every caller treats as the
	// post being its own base-language version.
	function pll_get_post( $post_id, $lang = '' ) {
		return $GLOBALS['kn_test_pll_posts'][ (int) $post_id ][ $lang ] ?? (int) $post_id;
	}
}

if ( ! function_exists( 'pll_get_post_translations' ) ) {
	// $GLOBALS['kn_test_pll_translations'] maps post ID => [ language => post ID ]
	// including the post itself; unmapped posts have no translations, which every
	// caller treats like Polylang being inactive.
	function pll_get_post_translations( $post_id ): array {
		return $GLOBALS['kn_test_pll_translations'][ (int) $post_id ] ?? [];
	}
}

if ( ! function_exists( 'wc_get_price_decimals' ) ) {
	// The only WooCommerce function the ERP label helper needs; the shop runs
	// with the WooCommerce default of two decimals.
	function wc_get_price_decimals(): int {
		return $GLOBALS['kn_test_price_decimals'] ?? 2;
	}
}

if ( ! function_exists( 'untrailingslashit' ) ) {
	function untrailingslashit( $value ): string {
		return rtrim( (string) $value, '/\\' );
	}
}

if ( ! function_exists( 'trailingslashit' ) ) {
	function trailingslashit( $value ): string {
		return untrailingslashit( $value ) . '/';
	}
}

if ( ! function_exists( 'get_bloginfo' ) ) {
	// $GLOBALS['kn_test_site_url'] is the site address; defaults to WP_HOME.
	function get_bloginfo( $show = '', $filter = 'raw' ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.Found -- Core signature.
		return $GLOBALS['kn_test_site_url'] ?? WP_HOME;
	}
}

if ( ! function_exists( 'url_to_postid' ) ) {
	// $GLOBALS['kn_test_url_post_ids'] maps URL => post ID; unknown URLs resolve to 0.
	function url_to_postid( $url ): int {
		return (int) ( $GLOBALS['kn_test_url_post_ids'][ (string) $url ] ?? 0 );
	}
}

if ( ! function_exists( 'get_field' ) ) {
	// ACF is a plugin, so the theme guards every call with function_exists().
	// $GLOBALS['kn_test_acf_fields'] maps "<name>:<post_id>" (or just "<name>")
	// to the stored value.
	function get_field( $selector, $post_id = false, $format_value = true ) {
		$fields = $GLOBALS['kn_test_acf_fields'] ?? [];

		return $fields[ $selector . ':' . (string) $post_id ] ?? ( $fields[ $selector ] ?? false );
	}
}

if ( ! function_exists( 'update_field' ) ) {
	// Every ACF write lands in $GLOBALS['kn_test_acf_writes'] as
	// [ 'update'|'delete', field name, post ID, value ].
	function update_field( $selector, $value, $post_id = false ): bool {
		$GLOBALS['kn_test_acf_writes'][] = [ 'update', $selector, (int) $post_id, $value ];

		return true;
	}
}

if ( ! function_exists( 'delete_field' ) ) {
	function delete_field( $selector, $post_id = false ): bool {
		$GLOBALS['kn_test_acf_writes'][] = [ 'delete', $selector, (int) $post_id, null ];

		return true;
	}
}

if ( ! function_exists( 'get_post_meta' ) ) {
	// $GLOBALS['kn_test_post_meta'] maps post ID => [ meta key => value ].
	function get_post_meta( $post_id, $key = '', $single = false ) {
		$value = $GLOBALS['kn_test_post_meta'][ (int) $post_id ][ $key ] ?? '';

		return $single ? $value : (array) $value;
	}
}

if ( ! function_exists( 'metadata_exists' ) ) {
	function metadata_exists( $meta_type, $object_id, $meta_key ): bool { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.Found -- Core signature.
		return array_key_exists( $meta_key, $GLOBALS['kn_test_post_meta'][ (int) $object_id ] ?? [] );
	}
}

if ( ! function_exists( 'wp_slash' ) ) {
	function wp_slash( $value ) {
		return is_string( $value ) ? addslashes( $value ) : $value;
	}
}

if ( ! function_exists( 'update_post_meta' ) ) {
	function update_post_meta( $post_id, $meta_key, $meta_value ): bool {
		$GLOBALS['kn_test_post_meta'][ (int) $post_id ][ $meta_key ] = is_string( $meta_value ) ? stripslashes( $meta_value ) : $meta_value;
		return true;
	}
}

if ( ! function_exists( 'delete_post_meta' ) ) {
	function delete_post_meta( $post_id, $meta_key ): bool {
		unset( $GLOBALS['kn_test_post_meta'][ (int) $post_id ][ $meta_key ] );
		return true;
	}
}

if ( ! function_exists( 'update_meta_cache' ) ) {
	function update_meta_cache( $meta_type, $object_ids ): array { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.Found -- Core signature.
		return [];
	}
}

if ( ! function_exists( 'wc_variation_attribute_name' ) ) {
	function wc_variation_attribute_name( $attribute_name ): string {
		return 'attribute_' . sanitize_title( $attribute_name );
	}
}

if ( ! function_exists( 'pll__' ) ) {
	// $GLOBALS['kn_test_pll_strings'] maps a registered source string to its
	// translation in the pinned language; untranslated strings come back as-is,
	// which is what Polylang does before a translation is entered.
	function pll__( $string ) {
		return $GLOBALS['kn_test_pll_strings'][ $string ] ?? $string;
	}
}

if ( ! function_exists( 'is_product' ) ) {
	function is_product(): bool {
		return ! empty( $GLOBALS['kn_test_is_product'] );
	}
}

if ( ! function_exists( 'did_action' ) ) {
	// $GLOBALS['kn_test_did_actions'] maps a hook to its fire count; hooks not
	// listed count as fired once so frontend code paths run by default.
	function did_action( $hook_name ): int {
		return $GLOBALS['kn_test_did_actions'][ $hook_name ] ?? 1;
	}
}

if ( ! function_exists( 'wcpbc_the_zone' ) ) {
	// $GLOBALS['kn_test_wcpbc_zone'] holds the active Price Based on Country
	// zone; null mirrors the base country, where no zone applies.
	function wcpbc_the_zone() {
		return $GLOBALS['kn_test_wcpbc_zone'] ?? null;
	}
}

if ( ! class_exists( 'WP_Term' ) ) {
	class WP_Term { // phpcs:ignore Universal.Files.SeparateFunctionsFromOO.Mixed -- Test stub.
		public int $term_id     = 0;
		public string $name     = '';
		public string $slug     = '';
		public string $taxonomy = '';
		public int $parent      = 0;

		public function __construct( array $fields = array() ) {
			foreach ( $fields as $key => $value ) {
				$this->$key = $value;
			}
		}
	}
}

if ( ! class_exists( 'WP_Error' ) ) {
	// First code in $code; every code keeps its messages and data like core's WP_Error.
	class WP_Error { // phpcs:ignore Universal.Files.SeparateFunctionsFromOO.Mixed -- Test stub.
		public string $code = '';

		/** @var array<string, string[]> */
		public array $errors = array();

		/** @var array<string, mixed> */
		public array $error_data = array();

		public function __construct( string $code = '', string $message = '', $data = '' ) {
			$this->code = $code;

			if ( '' !== $code ) {
				$this->add( $code, $message, $data );
			}
		}

		public function add( $code, $message, $data = '' ): void {
			$this->errors[ (string) $code ][] = (string) $message;

			if ( '' !== $data ) {
				$this->error_data[ (string) $code ] = $data;
			}

			if ( '' === $this->code ) {
				$this->code = (string) $code;
			}
		}

		public function remove( $code ): void {
			unset( $this->errors[ (string) $code ], $this->error_data[ (string) $code ] );
		}

		public function get_error_codes(): array {
			return array_keys( $this->errors );
		}

		public function get_error_code() {
			return $this->get_error_codes()[0] ?? '';
		}

		public function get_error_message( $code = '' ): string {
			$code = '' === $code ? $this->get_error_code() : (string) $code;

			return $this->errors[ $code ][0] ?? '';
		}

		public function get_error_data( $code = '' ) {
			$code = '' === $code ? $this->get_error_code() : (string) $code;

			return $this->error_data[ $code ] ?? null;
		}

		public function get_error_messages(): array {
			return array_merge( ... array_values( $this->errors ) );
		}
	}
}

if ( ! function_exists( 'is_wp_error' ) ) {
	function is_wp_error( $thing ): bool {
		return $thing instanceof WP_Error;
	}
}

if ( ! function_exists( 'get_term' ) ) {
	// $GLOBALS['kn_test_terms'] maps term ID => WP_Term; anything else answers
	// with the WP_Error core returns for an empty or unknown term.
	function get_term( $term, $taxonomy = '' ) {
		return $GLOBALS['kn_test_terms'][ (int) $term ] ?? new WP_Error( 'invalid_term' );
	}
}

if ( ! function_exists( 'pll_get_term' ) ) {
	// $GLOBALS['kn_test_pll_terms'] maps term ID => [ language => translation ID ];
	// a missing translation resolves to false, as Polylang does.
	function pll_get_term( $term_id, $lang = '' ) {
		return $GLOBALS['kn_test_pll_terms'][ (int) $term_id ][ $lang ] ?? false;
	}
}

if ( ! function_exists( 'maybe_serialize' ) ) {
	function maybe_serialize( $data ) {
		return is_array( $data ) || is_object( $data ) ? serialize( $data ) : $data; // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.serialize_serialize -- Mirrors core.
	}
}

if ( ! function_exists( 'maybe_unserialize' ) ) {
	function maybe_unserialize( $data ) {
		if ( ! is_string( $data ) || '' === $data ) {
			return $data;
		}

		$value = @unserialize( $data ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.serialize_unserialize,WordPress.PHP.NoSilencedErrors.Discouraged -- Mirrors core.

		return false === $value && 'b:0;' !== $data ? $data : $value;
	}
}

if ( ! function_exists( 'get_userdata' ) ) {
	// $GLOBALS['kn_test_users'] maps user ID => user object, or => [ 'roles' => [...], 'user_email' => '...' ].
	function get_userdata( $user_id ) {
		$user = $GLOBALS['kn_test_users'][ (int) $user_id ] ?? null;

		if ( null === $user ) {
			return false;
		}

		if ( is_object( $user ) ) {
			return $user;
		}

		return (object) array_merge(
			array(
				'ID'         => (int) $user_id,
				'roles'      => array(),
				'user_email' => '',
			),
			$user
		);
	}
}

if ( ! function_exists( 'get_user_by' ) ) {
	// Only the e-mail lookup the privacy exporter and eraser use.
	function get_user_by( $field, $value ) {
		foreach ( array_keys( $GLOBALS['kn_test_users'] ?? array() ) as $user_id ) {
			$user = get_userdata( $user_id );

			if ( 'email' === $field && $user && $user->user_email === $value ) {
				return $user;
			}
		}

		return false;
	}
}

if ( ! class_exists( 'WP_REST_Response' ) ) {
	// The order response filters only read and write the public data array.
	class WP_REST_Response { // phpcs:ignore Universal.Files.SeparateFunctionsFromOO.Mixed -- Test stub.
		/** @var mixed */
		public $data;

		/**
		 * @param mixed $data Response payload.
		 */
		public function __construct( $data = null ) {
			$this->data = $data;
		}
	}
}

if ( ! function_exists( 'wc_get_order' ) ) {
	// $GLOBALS['kn_test_orders'] maps order ID => fake order.
	function wc_get_order( $order = false ) {
		if ( $order instanceof WC_Order ) {
			return $order;
		}

		return $GLOBALS['kn_test_orders'][ (int) $order ] ?? false;
	}
}

if ( ! function_exists( 'wc_get_product' ) ) {
	// $GLOBALS['kn_test_products'] maps product ID => fake product.
	function wc_get_product( $product = false ) {
		return $GLOBALS['kn_test_products'][ (int) $product ] ?? false;
	}
}

if ( ! class_exists( 'WC_Shipping_Rate' ) ) {
	// The id and label are all the delivery-estimate output reads from a rate.
	class WC_Shipping_Rate { // phpcs:ignore Universal.Files.SeparateFunctionsFromOO.Mixed -- Test stub.
		private string $id;
		private string $label;

		public function __construct( string $id = '', string $label = '' ) {
			$this->id    = $id;
			$this->label = $label;
		}

		public function get_id(): string {
			return $this->id;
		}

		public function get_label(): string {
			return $this->label;
		}
	}
}

if ( ! function_exists( 'get_current_user_id' ) ) {
	// $GLOBALS['kn_test_current_user'] holds the logged-in user ID; 0 is a guest.
	function get_current_user_id(): int {
		return (int) ( $GLOBALS['kn_test_current_user'] ?? 0 );
	}
}

if ( ! function_exists( 'get_user_meta' ) ) {
	// $GLOBALS['kn_test_user_meta'] maps user ID => [ meta key => value ].
	function get_user_meta( $user_id, $key = '', $single = false ) {
		$meta = $GLOBALS['kn_test_user_meta'][ (int) $user_id ] ?? array();

		if ( '' === $key ) {
			return $meta;
		}

		if ( ! array_key_exists( $key, $meta ) ) {
			return $single ? '' : array();
		}

		return $single ? $meta[ $key ] : array( $meta[ $key ] );
	}
}

if ( ! function_exists( 'update_user_meta' ) ) {
	function update_user_meta( $user_id, $meta_key, $meta_value, $prev_value = '' ) {
		$GLOBALS['kn_test_user_meta'][ (int) $user_id ][ $meta_key ] = $meta_value;

		return true;
	}
}

if ( ! function_exists( 'wpautop' ) ) {
	// Single-paragraph shape of core's output, enough for one-line meta values.
	function wpautop( $text, $br = true ): string { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundAfterLastUsed -- Core signature.
		return '<p>' . $text . "</p>\n";
	}
}

if ( ! function_exists( 'make_clickable' ) ) {
	function make_clickable( $text ): string {
		return (string) $text;
	}
}

if ( ! function_exists( 'get_stylesheet_directory' ) ) {
	function get_stylesheet_directory(): string {
		return dirname( __DIR__, 3 ) . '/wp-content/themes/blocksy-child';
	}
}

if ( ! function_exists( 'get_stylesheet_directory_uri' ) ) {
	function get_stylesheet_directory_uri(): string {
		return WP_HOME . '/wp-content/themes/blocksy-child';
	}
}

if ( ! function_exists( 'wp_enqueue_script' ) ) {
	// $GLOBALS['kn_test_enqueued']['scripts'] records every enqueued script.
	function wp_enqueue_script( $handle, $src = '', $deps = array(), $ver = false, $args = array() ): void {
		$GLOBALS['kn_test_enqueued']['scripts'][ $handle ] = compact( 'src', 'deps', 'ver', 'args' );
	}
}

if ( ! function_exists( 'wp_register_style' ) ) {
	function wp_register_style( $handle, $src, $deps = array(), $ver = false, $media = 'all' ): bool {
		$GLOBALS['kn_test_enqueued']['registered_styles'][ $handle ] = compact( 'src', 'deps', 'ver', 'media' );
		return true;
	}
}

if ( ! function_exists( 'delete_user_meta' ) ) {
	function delete_user_meta( $user_id, $meta_key, $meta_value = '' ): bool {
		$exists = isset( $GLOBALS['kn_test_user_meta'][ (int) $user_id ][ $meta_key ] );
		unset( $GLOBALS['kn_test_user_meta'][ (int) $user_id ][ $meta_key ] );

		return $exists;
	}
}

if ( ! function_exists( 'wp_verify_nonce' ) ) {
	// $GLOBALS['kn_test_nonces'] maps a nonce action to the one valid token.
	function wp_verify_nonce( $nonce, $action = -1 ) {
		$expected = $GLOBALS['kn_test_nonces'][ $action ] ?? null;

		return null !== $expected && $expected === $nonce ? 1 : false;
	}
}

if ( ! function_exists( 'wc_clean' ) ) {
	function wc_clean( $value ) {
		return is_array( $value ) ? array_map( 'wc_clean', $value ) : ( is_scalar( $value ) ? sanitize_text_field( $value ) : $value );
	}
}

if ( ! function_exists( 'esc_url' ) ) {
	function esc_url( $url ): string {
		return htmlspecialchars( (string) $url, ENT_QUOTES, 'UTF-8' );
	}
}

if ( ! function_exists( 'wc_get_account_endpoint_url' ) ) {
	function wc_get_account_endpoint_url( $endpoint ): string {
		return 'https://kingnature.ch/mein-konto/' . $endpoint . '/';
	}
}

if ( ! class_exists( 'WC_Customer' ) ) {
	// $GLOBALS['kn_test_customers'] maps user ID => [ prop => value ], read
	// through the WooCommerce getter names (get_billing_city() => 'billing_city')
	// and changed through the setters (set_billing_city()). save() writes the
	// props back, the meta into $GLOBALS['kn_test_user_meta'] and counts the
	// saves in $GLOBALS['kn_test_customer_saves'].
	class WC_Customer { // phpcs:ignore Universal.Files.SeparateFunctionsFromOO.Mixed -- Test stub.
		/** @var array<string, string> */
		private array $props;

		/** @var array<string, string> */
		private array $meta = array();

		private int $id;

		public function __construct( $customer = 0 ) {
			$this->id    = (int) $customer;
			$this->props = $GLOBALS['kn_test_customers'][ $this->id ] ?? array();
		}

		public function update_meta_data( $key, $value ): void {
			$this->meta[ $key ] = $value;
		}

		public function save(): int {
			$GLOBALS['kn_test_customers'][ $this->id ] = $this->props;
			foreach ( $this->meta as $key => $value ) {
				$GLOBALS['kn_test_user_meta'][ $this->id ][ $key ] = $value;
			}
			$GLOBALS['kn_test_customer_saves'][ $this->id ] = ( $GLOBALS['kn_test_customer_saves'][ $this->id ] ?? 0 ) + 1;

			return $this->id;
		}

		public function __call( string $name, array $arguments ) {
			if ( 0 === strpos( $name, 'set_' ) ) {
				$this->props[ substr( $name, 4 ) ] = (string) ( $arguments[0] ?? '' );
				return null;
			}

			return (string) ( $this->props[ substr( $name, 4 ) ] ?? '' );
		}
	}
}

if ( ! function_exists( 'is_checkout' ) ) {
	function is_checkout(): bool {
		return ! empty( $GLOBALS['kn_test_is_checkout'] );
	}
}

if ( ! function_exists( 'wp_enqueue_style' ) ) {
	function wp_enqueue_style( $handle, $src = '', $deps = array(), $ver = false, $media = 'all' ): void {
		$GLOBALS['kn_test_enqueued']['styles'][ $handle ] = compact( 'src', 'deps', 'ver', 'media' );
	}
}

if ( ! function_exists( 'wp_add_inline_style' ) ) {
	function wp_add_inline_style( $handle, $data ): bool {
		$GLOBALS['kn_test_enqueued']['inline_styles'][ $handle ][] = $data;
		return true;
	}
}

if ( ! function_exists( 'is_product_taxonomy' ) ) {
	function is_product_taxonomy(): bool {
		return ! empty( $GLOBALS['kn_test_is_product_taxonomy'] );
	}
}

if ( ! function_exists( 'is_post_type_archive' ) ) {
	function is_post_type_archive( $post_types = '' ): bool { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.Found -- Core signature.
		return ! empty( $GLOBALS['kn_test_is_post_type_archive'] );
	}
}

if ( ! function_exists( 'wp_attachment_is_image' ) ) {
	// $GLOBALS['kn_test_image_attachments'] lists the attachment IDs that are images.
	function wp_attachment_is_image( $post = null ): bool {
		return in_array( (int) $post, $GLOBALS['kn_test_image_attachments'] ?? array(), true );
	}
}

if ( ! function_exists( 'wp_get_post_parent_id' ) ) {
	// $GLOBALS['kn_test_post_parents'] maps post ID => parent ID.
	function wp_get_post_parent_id( $post = null ) {
		return $GLOBALS['kn_test_post_parents'][ (int) $post ] ?? false;
	}
}

if ( ! function_exists( 'do_action' ) ) {
	// $GLOBALS['kn_test_actions'] records every fired action as [ hook, ...args ].
	function do_action( $hook_name, ...$args ): void {
		$GLOBALS['kn_test_actions'][] = array_merge( array( $hook_name ), $args );
	}
}

if ( ! defined( 'MINUTE_IN_SECONDS' ) ) {
	define( 'MINUTE_IN_SECONDS', 60 );
}

if ( ! defined( 'HOUR_IN_SECONDS' ) ) {
	define( 'HOUR_IN_SECONDS', 3600 );
}

if ( ! function_exists( 'is_wc_endpoint_url' ) ) {
	function is_wc_endpoint_url( $endpoint = false ): bool {
		return ! empty( $GLOBALS['kn_test_wc_endpoint'] ) && $GLOBALS['kn_test_wc_endpoint'] === $endpoint;
	}
}

if ( ! function_exists( 'rest_url' ) ) {
	function rest_url( $path = '' ): string {
		return 'https://kingnature.ch/wp-json/' . ltrim( (string) $path, '/' );
	}
}

if ( ! function_exists( 'esc_url_raw' ) ) {
	function esc_url_raw( $url ): string {
		return (string) $url;
	}
}

if ( ! function_exists( 'wp_json_encode' ) ) {
	function wp_json_encode( $data ) {
		return json_encode( $data );
	}
}

if ( ! function_exists( 'wp_is_serving_rest_request' ) ) {
	function wp_is_serving_rest_request(): bool {
		return ! empty( $GLOBALS['kn_test_rest_request'] );
	}
}

if ( ! function_exists( 'update_option' ) ) {
	function update_option( $option, $value, $autoload = null ): bool { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundAfterLastUsed -- Core signature.
		$GLOBALS['kn_test_options'][ $option ] = $value;
		return true;
	}
}

if ( ! function_exists( 'wp_cache_delete' ) ) {
	// Records every evicted key in $GLOBALS['kn_test_cache_deleted'] as "group:key".
	function wp_cache_delete( $key, $group = '' ): bool {
		$GLOBALS['kn_test_cache_deleted'][] = $group . ':' . $key;
		return true;
	}
}

if ( ! function_exists( 'wp_localize_script' ) ) {
	// $GLOBALS['kn_test_enqueued']['localized'] records every localized object by handle.
	function wp_localize_script( $handle, $object_name, $l10n ): bool {
		$GLOBALS['kn_test_enqueued']['localized'][ $handle ][ $object_name ] = $l10n;
		return true;
	}
}

if ( ! function_exists( 'wp_kses' ) ) {
	// Keeps only the allowed tag names, without attributes.
	function wp_kses( $content, $allowed_html ): string {
		$tags = '';
		foreach ( array_keys( (array) $allowed_html ) as $tag ) {
			$tags .= '<' . $tag . '>';
		}

		return strip_tags( (string) $content, $tags );
	}
}

if ( ! function_exists( 'wc_price' ) ) {
	// Swiss shape of the price markup: symbol entities, no-break space, two decimals.
	function wc_price( $price, $args = array() ): string { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundAfterLastUsed -- Core signature.
		return '<span class="woocommerce-Price-amount amount"><bdi><span class="woocommerce-Price-currencySymbol">&#67;&#72;&#70;</span>&nbsp;' . number_format( (float) $price, 2, '.', '' ) . '</bdi></span>';
	}
}

if ( ! function_exists( 'is_email' ) ) {
	function is_email( $email ) {
		return is_string( $email ) && false !== filter_var( $email, FILTER_VALIDATE_EMAIL ) ? $email : false;
	}
}

if ( ! defined( 'ARRAY_A' ) ) {
	define( 'ARRAY_A', 'ARRAY_A' );
}

if ( ! function_exists( 'wc_string_to_bool' ) ) {
	function wc_string_to_bool( $string ): bool {
		return is_bool( $string ) ? $string : ( 'yes' === strtolower( (string) $string ) || 1 === $string || 'true' === strtolower( (string) $string ) || '1' === $string );
	}
}

if ( ! function_exists( 'wc_format_decimal' ) ) {
	// Only the plain-number case the free-shipping minimum needs.
	function wc_format_decimal( $number, $dp = false, $trim_zeros = false ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundAfterLastUsed -- Core signature.
		return str_replace( ',', '.', trim( (string) $number ) );
	}
}

if ( ! class_exists( 'WC_Cart' ) ) {
	// Marker; tests subclass it with the accessors they need.
	class WC_Cart {} // phpcs:ignore Universal.Files.SeparateFunctionsFromOO.Mixed -- Test stub.
}

if ( ! class_exists( 'WC_Shipping_Method' ) ) {
	// Instance id, title and rate rows; tests subclass it for method-specific accessors.
	class WC_Shipping_Method { // phpcs:ignore Universal.Files.SeparateFunctionsFromOO.Mixed -- Test stub.
		public $id;
		public $instance_id;
		private $title;
		private $rows;
		private $errors = array();

		public function __construct( string $id, int $instance_id, string $title, array $rows = array() ) {
			$this->id          = $id;
			$this->instance_id = $instance_id;
			$this->title       = $title;
			$this->rows        = $rows;
		}

		public function get_title(): string {
			return $this->title;
		}

		public function get_instance_option_key(): string {
			return 'woocommerce_' . $this->id . '_' . $this->instance_id . '_settings';
		}

		public function get_normalized_shipping_rates(): array {
			$rates = array();
			foreach ( $this->rows as $rate_id => $label ) {
				$rates[] = (object) array(
					'rate_id'    => $rate_id,
					'rate_label' => $label,
				);
			}
			return $rates;
		}

		public function add_error( $error ): void {
			$this->errors[] = $error;
		}

		public function get_errors(): array {
			return $this->errors;
		}
	}
}

if ( ! class_exists( 'WC_Shipping_Zones' ) ) {
	// $zones feeds get_zones(); $matching_zone is what get_zone_matching_package()
	// returns, and every package it is asked about lands in $matched_packages.
	class WC_Shipping_Zones { // phpcs:ignore Universal.Files.SeparateFunctionsFromOO.Mixed -- Test stub.
		public static $zones            = array();
		public static $matching_zone    = null;
		public static $matched_packages = array();

		public static function get_zones(): array {
			return self::$zones;
		}

		public static function get_zone( $zone_id ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.Found -- Core signature.
			return null;
		}

		public static function get_zone_matching_package( $package ) {
			self::$matched_packages[] = $package;

			return self::$matching_zone;
		}
	}
}


if ( ! class_exists( 'WC_Validation' ) ) {
	// WooCommerce's phone rule and the postcode lengths of the shops' countries.
	class WC_Validation { // phpcs:ignore Universal.Files.SeparateFunctionsFromOO.Mixed -- Test stub.
		public static function is_phone( $phone ): bool {
			return '' === trim( (string) preg_replace( '/[\s\#0-9_\-\+\/\(\)\.]/', '', (string) $phone ) );
		}

		public static function is_postcode( $postcode, $country ): bool {
			$patterns = array(
				'CH' => '/^\d{4}$/',
				'LI' => '/^\d{4}$/',
				'DE' => '/^\d{5}$/',
				'AT' => '/^\d{4}$/',
			);

			return ! isset( $patterns[ $country ] ) || 1 === preg_match( $patterns[ $country ], (string) $postcode );
		}
	}
}

if ( ! function_exists( 'wc_format_postcode' ) ) {
	function wc_format_postcode( $postcode, $country ): string { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundAfterLastUsed -- Core signature.
		return strtoupper( trim( (string) $postcode ) );
	}
}

if ( ! function_exists( 'sanitize_email' ) ) {
	function sanitize_email( $email ): string {
		return (string) preg_replace( '/[^a-z0-9+_.@-]/i', '', (string) $email );
	}
}

if ( ! function_exists( 'get_transient' ) ) {
	// $GLOBALS['kn_test_transients'] holds transients by name; expiry is ignored.
	function get_transient( $transient ) {
		return $GLOBALS['kn_test_transients'][ $transient ] ?? false;
	}
}

if ( ! function_exists( 'set_transient' ) ) {
	function set_transient( $transient, $value, $expiration = 0 ): bool { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundAfterLastUsed -- Core signature.
		$GLOBALS['kn_test_transients'][ $transient ] = $value;

		return true;
	}
}

if ( ! function_exists( 'delete_transient' ) ) {
	function delete_transient( $transient ): bool {
		unset( $GLOBALS['kn_test_transients'][ $transient ] );

		return true;
	}
}

if ( ! defined( 'MONTH_IN_SECONDS' ) ) {
	define( 'MONTH_IN_SECONDS', 2592000 );
}

if ( ! function_exists( 'wp_remote_head' ) ) {
	// $GLOBALS['kn_test_remote_status'] maps URL => HTTP status (default 404);
	// every request lands in $GLOBALS['kn_test_remote_requests'].
	function wp_remote_head( $url, $args = array() ): array { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundAfterLastUsed -- Core signature.
		$GLOBALS['kn_test_remote_requests'][] = $url;

		return array( 'response' => array( 'code' => $GLOBALS['kn_test_remote_status'][ $url ] ?? 404 ) );
	}
}

if ( ! function_exists( 'wp_remote_retrieve_response_code' ) ) {
	function wp_remote_retrieve_response_code( $response ) {
		return $response['response']['code'] ?? '';
	}
}

if ( ! function_exists( 'get_the_ID' ) ) {
	function get_the_ID() {
		return $GLOBALS['kn_test_current_post_id'] ?? false;
	}
}

if ( ! function_exists( 'wc_get_page_permalink' ) ) {
	function wc_get_page_permalink( $page ): string {
		return 'https://kingnature.ch/' . ( 'myaccount' === $page ? 'mein-konto' : (string) $page ) . '/';
	}
}

if ( ! function_exists( 'wc_get_endpoint_url' ) ) {
	function wc_get_endpoint_url( $endpoint, $value = '', $permalink = '' ): string {
		return rtrim( (string) $permalink, '/' ) . '/' . $endpoint . '/' . ( '' !== $value ? $value . '/' : '' );
	}
}

if ( ! function_exists( 'disabled' ) ) {
	function disabled( $disabled, $current = true, $display = true ): string {
		$result = (string) $disabled === (string) $current ? ' disabled=\'disabled\'' : '';

		if ( $display ) {
			echo $result; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}

		return $result;
	}
}

if ( ! function_exists( 'opcw_get_setting' ) ) {
	// $GLOBALS['kn_test_opcw_settings'][ slug ][ key ] holds the OnePageCheckout extension settings.
	function opcw_get_setting( string $key_or_slug, ?string $key = null ) {
		return $GLOBALS['kn_test_opcw_settings'][ $key_or_slug ][ (string) $key ] ?? null;
	}
}

if ( ! function_exists( 'kn_test_salutation' ) ) {
	// Switches "Anrede abfragen" of the kingnature tab on or off.
	function kn_test_salutation( bool $on ): void {
		$GLOBALS['kn_test_opcw_settings']['kingnature']['show_salutation'] = $on ? 1 : 0;
	}
}

if ( ! function_exists( 'pll_register_string' ) ) {
	function pll_register_string( $name, $string, $context = 'Polylang', $multiline = false ): void {
		$GLOBALS['kn_test_pll_registered'][] = [ $name, $string, $context, $multiline ];
	}
}

if ( ! function_exists( 'determine_locale' ) ) {
	// $GLOBALS['kn_test_locale'] pins the locale; WordPress falls back to the site locale.
	function determine_locale(): string {
		return $GLOBALS['kn_test_locale'] ?? 'de_DE';
	}
}

if ( ! function_exists( 'esc_html__' ) ) {
	function esc_html__( $text, $domain = 'default' ): string { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundAfterLastUsed -- Core signature.
		return esc_html( __( $text, $domain ) );
	}
}

if ( ! function_exists( 'admin_url' ) ) {
	function admin_url( $path = '' ): string {
		return WP_HOME . '/wp-admin/' . ltrim( (string) $path, '/' );
	}
}

if ( ! defined( 'DAY_IN_SECONDS' ) ) {
	define( 'DAY_IN_SECONDS', 86400 );
}

if ( ! function_exists( 'is_search' ) ) {
	function is_search(): bool {
		return ! empty( $GLOBALS['kn_test_is_search'] );
	}
}

if ( ! function_exists( 'in_the_loop' ) ) {
	function in_the_loop(): bool {
		return ! empty( $GLOBALS['kn_test_in_the_loop'] );
	}
}

if ( ! function_exists( 'is_main_query' ) ) {
	function is_main_query(): bool {
		return ! empty( $GLOBALS['kn_test_is_main_query'] );
	}
}

if ( ! function_exists( 'wc_get_loop_prop' ) ) {
	function wc_get_loop_prop( $prop, $default_value = '' ) {
		return $GLOBALS['kn_test_loop_props'][ $prop ] ?? $default_value;
	}
}

<?php
/**
 * Loader for the golden JSON fixtures shared with the JS test suites.
 *
 * @package TFDPA\Tests
 */

declare(strict_types=1);

namespace TFDPA\Tests\Support;

final class GoldenFixtures {

	/**
	 * @param string $relative_path Path below tests/fixtures/, e.g. "pricing/percentage-discount.json".
	 * @return array<string, array<int, mixed>> Case name => arguments, ready for a Pest dataset.
	 */
	public static function cases( string $relative_path ): array {
		$file = dirname( __DIR__ ) . '/fixtures/' . $relative_path;
		$data = json_decode( (string) file_get_contents( $file ), true, 512, JSON_THROW_ON_ERROR );

		$cases = array();
		foreach ( $data['cases'] as $case ) {
			$name = $case['name'];
			unset( $case['name'] );
			$cases[ $name ] = array_values( $case );
		}

		return $cases;
	}
}

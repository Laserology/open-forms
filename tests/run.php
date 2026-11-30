<?php
/**
 * Dependency-free test runner.
 *
 * Usage: php tests/run.php
 *
 * Discovers test_* functions in tests/Base and tests/WooCommerce, resets the
 * stub state before each test, and exits non-zero if anything fails.
 */

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$test_files = array_merge(
	glob( __DIR__ . '/Base/*Test.php' ) ?: array(),
	glob( __DIR__ . '/WooCommerce/*Test.php' ) ?: array()
);

sort( $test_files );

foreach ( $test_files as $file ) {
	require_once $file;
}

$functions = get_defined_functions()['user'];
$tests     = array_values(
	array_filter(
		$functions,
		static function ( string $name ): bool {
			return 0 === strpos( $name, 'test_' );
		}
	)
);

sort( $tests );

$passed   = 0;
$failed   = 0;
$failures = array();

foreach ( $tests as $test ) {
	\OpenFormsTests\TestSupport\State::reset();

	try {
		$test();
		$passed++;
		echo "PASS  {$test}\n";
	} catch ( \OpenFormsTests\TestSupport\AssertionFailed $e ) {
		$failed++;
		$failures[] = array( $test, $e->getMessage() );
		echo "FAIL  {$test}\n      {$e->getMessage()}\n";
	} catch ( \Throwable $e ) {
		$failed++;
		$message    = get_class( $e ) . ': ' . $e->getMessage() . ' @ ' . basename( $e->getFile() ) . ':' . $e->getLine();
		$failures[] = array( $test, $message );
		echo "ERROR {$test}\n      {$message}\n";
	}
}

echo "\n" . count( $tests ) . " tests, {$passed} passed, {$failed} failed\n";

if ( $failed > 0 ) {
	exit( 1 );
}

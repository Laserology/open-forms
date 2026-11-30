<?php
/**
 * Minimal assertion helpers for the dependency-free test runner.
 */

namespace OpenFormsTests\TestSupport;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AssertionFailed extends \Exception {
}

/**
 * @param mixed $value Value to render for a failure message.
 */
function export( mixed $value ): string {
	if ( is_bool( $value ) ) {
		return $value ? 'true' : 'false';
	}

	if ( null === $value ) {
		return 'null';
	}

	if ( is_string( $value ) ) {
		return '"' . $value . '"';
	}

	$encoded = json_encode( $value );

	return false === $encoded ? var_export( $value, true ) : $encoded;
}

function fail( string $message ): void {
	throw new AssertionFailed( $message );
}

function assert_same( mixed $expected, mixed $actual, string $message = '' ): void {
	if ( $expected !== $actual ) {
		fail( ( '' !== $message ? $message . ': ' : '' ) . 'expected ' . export( $expected ) . ', got ' . export( $actual ) );
	}
}

function assert_true( mixed $value, string $message = '' ): void {
	assert_same( true, $value, $message );
}

function assert_false( mixed $value, string $message = '' ): void {
	assert_same( false, $value, $message );
}

function assert_null( mixed $value, string $message = '' ): void {
	assert_same( null, $value, $message );
}

function assert_count( int $expected, array $actual, string $message = '' ): void {
	assert_same( $expected, count( $actual ), '' !== $message ? $message : 'count' );
}

function assert_contains( string $needle, string $haystack, string $message = '' ): void {
	if ( false === strpos( $haystack, $needle ) ) {
		fail( ( '' !== $message ? $message . ': ' : '' ) . 'expected to find ' . export( $needle ) . ' in ' . export( $haystack ) );
	}
}

function assert_not_contains( string $needle, string $haystack, string $message = '' ): void {
	if ( false !== strpos( $haystack, $needle ) ) {
		fail( ( '' !== $message ? $message . ': ' : '' ) . 'did not expect to find ' . export( $needle ) . ' in ' . export( $haystack ) );
	}
}

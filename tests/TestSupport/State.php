<?php
/**
 * Per-run and per-test state for the WordPress/WooCommerce stubs.
 */

namespace OpenFormsTests\TestSupport;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class State {

	/** @var array<string, array<int, array<int, array{0: callable, 1: int}>>> */
	public static array $filters = array();

	/** @var array<string, mixed> */
	public static array $options = array();

	/** @var array<int, array<string, mixed>> */
	public static array $post_meta = array();

	/** @var array<string, mixed> */
	public static array $transients = array();

	/** @var array<string, bool> */
	public static array $capabilities = array();

	/** @var array<int, string> */
	public static array $post_types = array();

	/** @var array<int, array{0: string, 1: string}> */
	public static array $notices = array();

	public static string $upload_base = '';

	/**
	 * Create the shared temporary uploads root once per run.
	 */
	public static function init(): void {
		self::$upload_base = sys_get_temp_dir() . '/openforms-tests-' . getmypid();

		if ( ! is_dir( self::$upload_base ) ) {
			mkdir( self::$upload_base, 0777, true );
		}

		register_shutdown_function(
			static function (): void {
				self::remove_tree( self::$upload_base );
			}
		);
	}

	/**
	 * Reset everything a single test may touch.
	 */
	public static function reset(): void {
		self::$filters      = array();
		self::$options      = array();
		self::$post_meta    = array();
		self::$transients   = array();
		self::$capabilities = array();
		self::$post_types   = array();
		self::$notices      = array();

		$_POST  = array();
		$_FILES = array();
		$_GET   = array();
		$_SERVER = array();

		self::remove_tree( self::$upload_base . '/openforms' );
	}

	/**
	 * Delete a directory and everything below it.
	 */
	public static function remove_tree( string $dir ): void {
		if ( ! is_dir( $dir ) ) {
			return;
		}

		$items = scandir( $dir );

		if ( false === $items ) {
			return;
		}

		foreach ( $items as $item ) {
			if ( '.' === $item || '..' === $item ) {
				continue;
			}

			$path = $dir . '/' . $item;

			if ( is_dir( $path ) && ! is_link( $path ) ) {
				self::remove_tree( $path );
			} else {
				unlink( $path );
			}
		}

		rmdir( $dir );
	}
}

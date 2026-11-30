<?php
/**
 * Shared class autoloader for the plugin namespaces.
 */

namespace OpenForms;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Maps a namespace prefix onto a src directory.
 */
class Autoloader {

	/**
	 * Register an autoloader for one namespace prefix.
	 *
	 * @param string $prefix  Namespace prefix including the trailing backslash.
	 * @param string $src_dir Absolute path to the src directory.
	 */
	public static function register( string $prefix, string $src_dir ): void {
		spl_autoload_register(
			static function ( string $class ) use ( $prefix, $src_dir ): void {
				if ( strncmp( $class, $prefix, strlen( $prefix ) ) !== 0 ) {
					return;
				}

				$relative = substr( $class, strlen( $prefix ) );
				$file     = $src_dir . DIRECTORY_SEPARATOR . str_replace( '\\', DIRECTORY_SEPARATOR, $relative ) . '.php';

				if ( is_file( $file ) ) {
					require_once $file;
				}
			}
		);
	}
}

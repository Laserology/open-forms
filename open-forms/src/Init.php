<?php
/**
 * Bootstrap: wires the plugin submodules into WordPress.
 */

namespace OpenForms;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/Autoloader.php';

class Init {

	const MODULES = array(
		Services\Download::class,
		Services\Cleanup::class,
		Blocks\GetQuote::class,
		Services\FormRegistry::class,
		Services\QuoteHandler::class,
	);

	/**
	 * Register the autoloader and boot each module.
	 */
	public static function boot(): void {
		Autoloader::register( 'OpenForms\\', __DIR__ );

		foreach ( self::MODULES as $module ) {
			new $module();
		}
	}
}

<?php
/**
 * Bootstrap: wires the WooCommerce integration submodules into WooCommerce.
 */

namespace OpenFormsWooCommerce;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Init {

	const MODULES = array(
		Admin\ProductSettings::class,
		Blocks\ProductFormPreview::class,
		Frontend\ProductForm::class,
		Services\CartHandler::class,
		DTOs\OrderFormData::class,
		Services\Cleanup::class,
		Services\DownloadAccess::class,
	);

	/**
	 * Register the autoloader and boot each module.
	 */
	public static function boot(): void {
		\OpenForms\Autoloader::register( 'OpenFormsWooCommerce\\', __DIR__ );

		foreach ( self::MODULES as $module ) {
			new $module();
		}
	}
}

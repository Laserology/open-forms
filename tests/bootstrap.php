<?php
/**
 * Bootstrap for the dependency-free test suite.
 *
 * Defines the WordPress constants/functions the plugins expect, then registers
 * both plugins' autoloaders. No WordPress install or database is required.
 */

declare(strict_types=1);

define( 'ABSPATH', __DIR__ . '/' );
define( 'MB_IN_BYTES', 1024 * 1024 );
define( 'MINUTE_IN_SECONDS', 60 );
define( 'HOUR_IN_SECONDS', 3600 );
define( 'DAY_IN_SECONDS', 86400 );
define( 'WEEK_IN_SECONDS', 604800 );

require_once __DIR__ . '/TestSupport/Assert.php';
require_once __DIR__ . '/TestSupport/State.php';
require_once __DIR__ . '/TestSupport/wordpress-stubs.php';

\OpenFormsTests\TestSupport\State::init();

$repo_root = dirname( __DIR__ );

require_once $repo_root . '/open-forms/src/Autoloader.php';

\OpenForms\Autoloader::register( 'OpenForms\\', $repo_root . '/open-forms/src' );
\OpenForms\Autoloader::register( 'OpenFormsWooCommerce\\', $repo_root . '/open-forms-for-wc/src' );

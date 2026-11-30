<?php

use OpenFormsWooCommerce\Services\DownloadAccess;
use OpenFormsTests\TestSupport\State;
use function OpenFormsTests\TestSupport\assert_false;
use function OpenFormsTests\TestSupport\assert_true;

function test_download_access_allows_shop_staff(): void {
	State::$capabilities['edit_shop_orders'] = true;

	$access = new DownloadAccess();

	assert_true( $access->allow( false, str_repeat( 'a', 32 ) ) );
}

function test_download_access_denies_without_cart_or_capability(): void {
	$access = new DownloadAccess();

	assert_false( $access->allow( false, str_repeat( 'a', 32 ) ) );
	assert_true( $access->allow( true, str_repeat( 'a', 32 ) ) );
}

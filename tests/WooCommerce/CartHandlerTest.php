<?php

use OpenFormsWooCommerce\Services\CartHandler;
use OpenFormsTests\TestSupport\State;
use function OpenFormsTests\TestSupport\assert_contains;
use function OpenFormsTests\TestSupport\assert_count;
use function OpenFormsTests\TestSupport\assert_false;
use function OpenFormsTests\TestSupport\assert_same;
use function OpenFormsTests\TestSupport\assert_true;

function configure_cart_test_product(): void {
	update_post_meta( 20, '_openforms_enabled', 'yes' );
	update_post_meta(
		20,
		'_openforms_fields',
		array( array( 'key' => 'name', 'name' => 'Name', 'type' => 'text', 'required' => 'yes' ) )
	);
}

function test_cart_validate_rejects_missing_required_field(): void {
	configure_cart_test_product();
	$_POST['openforms'] = array( 'name' => '' );

	$handler = new CartHandler();

	assert_false( $handler->validate( true, 20, 1, 0 ) );
	assert_count( 1, State::$notices );
	assert_same( 'error', State::$notices[0][1] );
}

function test_cart_validate_accepts_filled_field(): void {
	configure_cart_test_product();
	$_POST['openforms'] = array( 'name' => 'Ada' );

	$handler = new CartHandler();

	assert_true( $handler->validate( true, 20, 1, 0 ) );
	assert_count( 0, State::$notices );
}

function test_cart_item_data_stores_sanitized_json(): void {
	configure_cart_test_product();
	$_POST['openforms'] = array( 'name' => '  Ada  ' );

	$handler = new CartHandler();
	$data    = $handler->add_cart_item_data( array(), 20, 0 );

	assert_true( isset( $data['openforms_data'] ) );
	assert_same(
		array( array( 'field_name' => 'Name', 'type' => 'text', 'value' => 'Ada' ) ),
		json_decode( $data['openforms_data'], true )
	);
}

function test_cart_display_shows_values_and_file_links(): void {
	$payload = wp_json_encode(
		array(
			array( 'field_name' => 'Name', 'type' => 'text', 'value' => 'Ada' ),
			array( 'field_name' => 'File', 'type' => 'file', 'file_name' => 'a.txt', 'file_url' => 'https://example.test/a', 'file_size' => 1 ),
		)
	);

	$handler   = new CartHandler();
	$item_data = $handler->display_in_cart( array(), array( 'openforms_data' => $payload ) );

	assert_count( 2, $item_data );
	assert_same( 'Name', $item_data[0]['key'] );
	assert_same( 'Ada', $item_data[0]['value'] );
	assert_contains( 'href="https://example.test/a"', $item_data[1]['value'] );
}

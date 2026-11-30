<?php

use OpenFormsWooCommerce\DTOs\OrderFormData;
use function OpenFormsTests\TestSupport\assert_contains;
use function OpenFormsTests\TestSupport\assert_not_contains;
use function OpenFormsTests\TestSupport\assert_same;

function test_order_item_meta_renders_text_and_files(): void {
	$payload = wp_json_encode(
		array(
			array( 'field_name' => 'Name', 'type' => 'text', 'value' => 'Ada & Co' ),
			array( 'field_name' => 'File', 'type' => 'file', 'file_name' => 'a.pdf', 'file_url' => 'https://example.test/a', 'file_size' => 1 ),
		)
	);

	$handler = new OrderFormData();
	$item    = new WC_Order_Item( array( 'openforms_data' => $payload ) );

	$html = $handler->display_item_meta( '<em>existing</em>', $item, array() );

	assert_contains( '<table class="openforms-item-meta">', $html );
	assert_contains( 'Name', $html );
	assert_contains( 'Ada &amp; Co', $html );
	assert_contains( 'a.pdf', $html );
	assert_not_contains( 'href=', $html );
	assert_not_contains( '<em>existing</em>', $html );
}

function test_order_item_meta_without_data_is_unchanged(): void {
	$handler = new OrderFormData();
	$item    = new WC_Order_Item();

	assert_same( '<em>existing</em>', $handler->display_item_meta( '<em>existing</em>', $item, array() ) );
}

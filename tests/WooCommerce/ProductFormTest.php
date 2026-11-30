<?php

use OpenFormsWooCommerce\Frontend\ProductForm;
use function OpenFormsTests\TestSupport\assert_contains;

function test_product_form_html_for_simple_product(): void {
	update_post_meta( 10, '_openforms_enabled', 'yes' );
	update_post_meta( 10, '_openforms_fields', array( array( 'key' => 'size', 'name' => 'Size', 'type' => 'text' ) ) );

	$html = ProductForm::html_for( new WC_Product( 10 ) );

	assert_contains( 'class="openforms-fields"', $html );
	assert_contains( 'name="openforms[size]"', $html );
	assert_contains( 'Size', $html );
}

function test_product_form_html_for_variable_product_includes_variations(): void {
	update_post_meta( 10, '_openforms_enabled', 'yes' );
	update_post_meta( 10, '_openforms_fields', array( array( 'key' => 'size', 'name' => 'Size', 'type' => 'text' ) ) );
	update_post_meta( 11, '_openforms_enabled', 'yes' );
	update_post_meta( 11, '_openforms_fields', array( array( 'key' => 'colour', 'name' => 'Colour', 'type' => 'text' ) ) );

	$html = ProductForm::html_for( new WC_Product( 10, 'variable', array( 11 ) ) );

	assert_contains( 'openforms-variation-fields', $html );
	assert_contains( 'data-variation-id="11"', $html );
	assert_contains( 'name="openforms[11_colour]"', $html );
}

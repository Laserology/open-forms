<?php

use OpenFormsWooCommerce\ProductFields;
use function OpenFormsTests\TestSupport\assert_count;
use function OpenFormsTests\TestSupport\assert_same;
use function OpenFormsTests\TestSupport\assert_true;

function test_product_field_clean_normalises(): void {
	$field = ProductFields::clean(
		array(
			'name'     => '  Shirt <b>size</b> ',
			'type'     => 'bogus',
			'required' => 'yes',
			'default'  => ' x ',
		),
		'shirt-1'
	);

	assert_same( 'shirt-1', $field['key'] );
	assert_same( 'Shirt size', $field['name'] );
	assert_same( 'text', $field['type'] );
	assert_same( true, $field['required'] );
	assert_same( array(), $field['options'] );
	assert_same( 'x', $field['default'] );
}

function test_product_field_clean_handles_select_options(): void {
	$field = ProductFields::clean(
		array(
			'name'    => 'Colour',
			'type'    => 'select',
			'options' => array( "Red\n", "Blue\n" ),
			'default' => 'Blue',
		),
		'colour-1'
	);

	assert_same( 'select', $field['type'] );
	assert_same( array( 'Red', 'Blue' ), $field['options'] );
	assert_same( 'Blue', $field['default'] );

	$invalid = ProductFields::clean(
		array( 'name' => 'Colour', 'type' => 'select', 'options' => array( 'Red' ), 'default' => 'Green' ),
		'colour-2'
	);
	assert_same( '', $invalid['default'] );
}

function test_product_fields_for_post_requires_enabled_flag(): void {
	update_post_meta( 5, '_openforms_enabled', 'no' );
	update_post_meta( 5, '_openforms_fields', array( array( 'name' => 'Size' ) ) );

	assert_same( array(), ProductFields::for_post( 5 ) );
}

function test_product_fields_for_post_cleans_and_skips_invalid(): void {
	update_post_meta( 9, '_openforms_enabled', 'yes' );
	update_post_meta(
		9,
		'_openforms_fields',
		array(
			array( 'key' => 'size', 'name' => 'Size', 'type' => 'text', 'required' => 'yes' ),
			array( 'name' => '  ', 'type' => 'text' ),
			'not-an-array',
			array( 'name' => 'Notes', 'type' => 'textarea', 'default' => 'Hi' ),
		)
	);

	$fields = ProductFields::for_post( 9 );

	assert_count( 2, $fields );
	assert_true( isset( $fields['size'] ) );
	assert_same( true, $fields['size']['required'] );
	assert_same( 'notes', $fields['notes']['key'] );
	assert_same( 'textarea', $fields['notes']['type'] );
	assert_same( 'Hi', $fields['notes']['default'] );
}

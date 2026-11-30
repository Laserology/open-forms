<?php

use OpenForms\Services\FormRegistry;
use function OpenFormsTests\TestSupport\assert_count;
use function OpenFormsTests\TestSupport\assert_same;

function test_form_resolve_id_prefers_stored_and_falls_back(): void {
	assert_same( 'abc123', FormRegistry::resolve_id( 'abc123', 42 ) );
	assert_same( 'form-42', FormRegistry::resolve_id( '', 42 ) );
	assert_same( '', FormRegistry::resolve_id( '', 0 ) );
	assert_same( 'abc', FormRegistry::resolve_id( 'ABC !', 42 ) );
}

function test_form_field_normalises_explicit_definition(): void {
	$field = FormRegistry::field(
		array(
			'key'         => 'size',
			'label'       => 'Size',
			'type'        => 'select',
			'required'    => true,
			'options'     => array( "S\n", "M\n" ),
			'default'     => 'M',
			'placeholder' => 'Pick',
			'full'        => true,
			'preview'     => true,
		)
	);

	assert_same( 'size', $field['key'] );
	assert_same( 'Size', $field['label'] );
	assert_same( 'select', $field['type'] );
	assert_same( true, $field['required'] );
	assert_same( array( 'S', 'M' ), $field['options'] );
	assert_same( 'M', $field['default'] );
	assert_same( 'Pick', $field['placeholder'] );
	assert_same( true, $field['full'] );
	assert_same( true, $field['preview'] );
}

function test_form_field_uses_legacy_definition_when_type_missing(): void {
	$email = FormRegistry::field( array( 'key' => 'email' ) );

	assert_same( 'email', $email['type'] );
	assert_same( 'Email', $email['label'] );
	assert_same( true, $email['required'] );
	assert_same( true, $email['preview'] );

	$unknown = FormRegistry::field( array( 'key' => 'custom', 'type' => 'bogus' ) );
	assert_same( 'text', $unknown['type'] );
}

function test_form_fields_from_blocks_dedupes_keys_and_walks_nested(): void {
	$blocks = array(
		new WP_Block( 'openforms/quote-field', array( 'key' => 'name', 'type' => 'text' ) ),
		new WP_Block(
			'core/group',
			array(),
			array(
				new WP_Block( 'openforms/quote-field', array( 'key' => 'name', 'type' => 'email' ) ),
			)
		),
		new WP_Block( 'openforms/quote-field', array( 'type' => 'textarea', 'label' => 'Details' ) ),
	);

	$fields = FormRegistry::fields_from_blocks( $blocks );

	assert_count( 3, $fields );
	assert_same( 'name', $fields[0]['key'] );
	assert_same( 'name-2', $fields[1]['key'] );
	assert_same( 'details', $fields[2]['key'] );
}

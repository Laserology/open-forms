<?php

use OpenForms\FieldHelpers;
use function OpenFormsTests\TestSupport\assert_contains;
use function OpenFormsTests\TestSupport\assert_count;
use function OpenFormsTests\TestSupport\assert_false;
use function OpenFormsTests\TestSupport\assert_same;
use function OpenFormsTests\TestSupport\assert_true;

function test_field_types_include_generic_inputs(): void {
	$types = FieldHelpers::types();

	assert_true( isset( $types['text'] ) );
	assert_true( isset( $types['select'] ) );
	assert_same( 'textarea', $types['textarea']['input'] );
	assert_true( ! empty( $types['select']['options'] ) );
}

function test_field_types_can_be_extended(): void {
	add_filter(
		'openforms_field_types',
		static function ( array $types ): array {
			$types['rating'] = array( 'label' => 'Rating', 'input' => 'number' );

			return $types;
		}
	);

	$types = FieldHelpers::types();

	assert_true( isset( $types['rating'] ) );
	assert_same( 'number', $types['rating']['input'] );
}

function test_field_types_for_js_shape(): void {
	$types = array();

	foreach ( FieldHelpers::types_for_js() as $type ) {
		$types[ $type['value'] ] = $type;
	}

	assert_same( 'select', $types['select']['input'] );
	assert_true( $types['select']['options'] );
	assert_false( $types['text']['options'] );
}

function test_field_options_trim_dedupe_and_drop_empty(): void {
	assert_same( array( 'One', 'Two' ), FieldHelpers::options( " One \nTwo\n\n One \n  Two  \n" ) );
	assert_same( array( 'A', 'B' ), FieldHelpers::options( array( ' A ', 'B', 'A', '' ) ) );
}

function test_field_sanitize_is_type_aware(): void {
	assert_same( 'hello world', FieldHelpers::sanitize( 'text', "  hello\nworld  " ) );
	assert_same( "line one\nline two", FieldHelpers::sanitize( 'textarea', "line one\nline two" ) );
	assert_same( 'a@b.com', FieldHelpers::sanitize( 'email', ' a@b.com ' ) );
	assert_same( '42', FieldHelpers::sanitize( 'number', '42' ) );
	assert_same( '', FieldHelpers::sanitize( 'number', 'abc' ) );
	assert_same( '#aabbcc', FieldHelpers::sanitize( 'color', '#aabbcc' ) );
	assert_same( '', FieldHelpers::sanitize( 'color', 'red' ) );
}

function test_field_sanitize_default_matches_sanitize(): void {
	assert_same( '', FieldHelpers::sanitize_default( 'file', 'anything' ) );
	assert_same( 'B', FieldHelpers::sanitize_default( 'select', 'B', array( 'A', 'B' ) ) );
	assert_same( '', FieldHelpers::sanitize_default( 'select', 'C', array( 'A', 'B' ) ) );
	assert_same( '42', FieldHelpers::sanitize_default( 'number', '42' ) );
	assert_same( '', FieldHelpers::sanitize_default( 'number', 'nope' ) );
}

function test_field_value_error_matches_type(): void {
	$field = array( 'name' => 'Email' );

	assert_same( '', FieldHelpers::value_error( 'email', 'a@b.com', $field ) );
	assert_same( 'Email is not a valid email address.', FieldHelpers::value_error( 'email', 'nope', $field ) );
	assert_same( '', FieldHelpers::value_error( 'url', 'https://example.test', $field ) );
	assert_contains( 'URL', FieldHelpers::value_error( 'url', 'not a url', $field ) );
	assert_same( '', FieldHelpers::value_error( 'number', '3.5', $field ) );
	assert_contains( 'number', FieldHelpers::value_error( 'number', 'x', $field ) );
	assert_same( '', FieldHelpers::value_error( 'color', '#fff', $field ) );
	assert_contains( 'colour', FieldHelpers::value_error( 'color', 'red', $field ) );
	assert_same( '', FieldHelpers::value_error( 'select', 'A', array( 'name' => 'Pick', 'options' => array( 'A' ) ) ) );
	assert_contains( 'options', FieldHelpers::value_error( 'select', 'B', array( 'name' => 'Pick', 'options' => array( 'A' ) ) ) );
}

function test_field_token_validation(): void {
	assert_true( FieldHelpers::is_valid_token( str_repeat( 'a', 32 ) ) );
	assert_false( FieldHelpers::is_valid_token( str_repeat( 'g', 32 ) ) );
	assert_false( FieldHelpers::is_valid_token( 'abc' ) );
}

function test_field_files_for_token_and_delete(): void {
	$dir   = FieldHelpers::upload_dir();
	$token = str_repeat( 'a', 32 );

	file_put_contents( $dir . '/' . $token . '-one.txt', 'one' );
	file_put_contents( $dir . '/' . $token . '-two.txt', 'two' );
	file_put_contents( $dir . '/other.txt', 'keep' );

	assert_count( 2, FieldHelpers::files_for_token( $token ) );
	assert_count( 0, FieldHelpers::files_for_token( 'not-a-token' ) );

	FieldHelpers::delete_file( $token );

	assert_count( 0, FieldHelpers::files_for_token( $token ) );
	assert_true( file_exists( $dir . '/other.txt' ) );
}

function test_field_render_text_input(): void {
	$html = FieldHelpers::render(
		'name',
		array(
			'name'     => 'Name',
			'type'     => 'text',
			'required' => true,
			'default'  => 'Ada',
		)
	);

	assert_contains( 'name="openforms[name]"', $html );
	assert_contains( 'value="Ada"', $html );
	assert_contains( '<span class="required">*</span>', $html );
	assert_contains( 'Name', $html );
}

function test_field_render_select_textarea_and_file(): void {
	$select = FieldHelpers::render(
		'pick',
		array(
			'name'    => 'Pick',
			'type'    => 'select',
			'options' => array( 'A', 'B' ),
			'default' => 'B',
		)
	);
	assert_contains( '<select', $select );
	assert_contains( 'value="B" selected=\'selected\'', $select );

	$textarea = FieldHelpers::render( 'story', array( 'name' => 'Story', 'type' => 'textarea', 'default' => 'Hi' ) );
	assert_contains( '<textarea', $textarea );
	assert_contains( 'Hi', $textarea );

	$file = FieldHelpers::render( 'files', array( 'name' => 'Files', 'type' => 'file' ) );
	assert_contains( 'type="file"', $file );
	assert_contains( 'multiple', $file );
}

function test_field_validate_required_and_format(): void {
	$_POST['openforms'] = array( 'email' => 'nope', 'name' => '' );

	assert_same( array( 'Email is not a valid email address.' ), FieldHelpers::validate( 'email', array( 'name' => 'Email', 'type' => 'email' ) ) );
	assert_same( array( 'Name is required.' ), FieldHelpers::validate( 'name', array( 'name' => 'Name', 'type' => 'text', 'required' => true ) ) );
	assert_same( array(), FieldHelpers::validate( 'name', array( 'name' => 'Name', 'type' => 'text' ) ) );
}

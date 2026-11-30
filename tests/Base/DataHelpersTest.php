<?php

use OpenForms\DataHelpers;
use function OpenFormsTests\TestSupport\assert_contains;
use function OpenFormsTests\TestSupport\assert_same;

function test_data_decode_handles_valid_and_invalid(): void {
	assert_same( array( 'a' => 1 ), DataHelpers::decode( '{"a":1}' ) );
	assert_same( array(), DataHelpers::decode( 'not json' ) );
	assert_same( array(), DataHelpers::decode( '' ) );
	assert_same( array(), DataHelpers::decode( '"scalar"' ) );
}

function test_data_file_tokens_collects_keys(): void {
	$data = array(
		array( 'type' => 'text', 'value' => 'x' ),
		array( 'type' => 'file', 'file_key' => 'abc' ),
		array( 'type' => 'file', 'file_key' => 'def' ),
		array( 'type' => 'file', 'file_key' => '' ),
	);

	assert_same( array( 'abc', 'def' ), DataHelpers::file_tokens( $data ) );
}

function test_data_render_file_link_and_size(): void {
	$entry = array(
		'type'      => 'file',
		'file_name' => 'Report.pdf',
		'file_url'  => 'https://example.test/dl/abc',
		'file_size' => 2048,
	);

	assert_same( 'Report.pdf', DataHelpers::render_file( $entry, false, false ) );
	assert_same( 'Report.pdf (2 KB)', DataHelpers::render_file( $entry, false, true ) );

	$linked = DataHelpers::render_file( $entry, true, false );
	assert_contains( 'href="https://example.test/dl/abc"', $linked );
	assert_contains( '>Report.pdf</a>', $linked );
}

function test_data_render_entry_uses_file_renderer(): void {
	$file = array(
		'type'      => 'file',
		'file_name' => 'a.txt',
		'file_url'  => 'https://example.test/a',
		'file_size' => 1,
	);

	assert_contains( 'a.txt', DataHelpers::render_entry( $file, false ) );
	assert_same( 'hello &amp; bye', DataHelpers::render_entry( array( 'type' => 'text', 'value' => 'hello & bye' ) ) );
}

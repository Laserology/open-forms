<?php

use OpenForms\FieldHelpers;
use OpenForms\Services\Cleanup;
use OpenForms\Services\QuoteHandler;
use OpenFormsTests\TestSupport\State;
use function OpenFormsTests\TestSupport\assert_count;

function test_cleanup_quote_post_deletes_grouped_files(): void {
	$cleanup = new Cleanup();
	$token   = str_repeat( 'a', 32 );
	$dir     = FieldHelpers::upload_dir();

	file_put_contents( $dir . '/' . $token . '-report.pdf', 'pdf' );

	State::$post_types[30] = 'openforms_quote';
	update_post_meta( 30, QuoteHandler::FILE_META, array( 'attachment' => array( array( 'file_key' => $token ) ) ) );

	$cleanup->cleanup_quote_post( 30 );

	assert_count( 0, FieldHelpers::files_for_token( $token ) );
}

function test_cleanup_quote_post_deletes_legacy_single_file(): void {
	$cleanup = new Cleanup();
	$token   = str_repeat( 'b', 32 );
	$dir     = FieldHelpers::upload_dir();

	file_put_contents( $dir . '/' . $token . '-old.pdf', 'pdf' );

	State::$post_types[31] = 'openforms_quote';
	update_post_meta( 31, QuoteHandler::FILE_META, array( 'file_key' => $token ) );

	$cleanup->cleanup_quote_post( 31 );

	assert_count( 0, FieldHelpers::files_for_token( $token ) );
}

function test_cleanup_quote_post_ignores_other_post_types(): void {
	$cleanup = new Cleanup();
	$token   = str_repeat( 'c', 32 );
	$dir     = FieldHelpers::upload_dir();

	file_put_contents( $dir . '/' . $token . '-keep.pdf', 'pdf' );

	State::$post_types[32] = 'post';
	update_post_meta( 32, QuoteHandler::FILE_META, array( array( 'file_key' => $token ) ) );

	$cleanup->cleanup_quote_post( 32 );

	assert_count( 1, FieldHelpers::files_for_token( $token ) );
}

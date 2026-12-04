<?php

use OpenForms\Services\QuoteHandler;
use function OpenFormsTests\TestSupport\assert_contains;
use function OpenFormsTests\TestSupport\assert_false;
use function OpenFormsTests\TestSupport\assert_same;
use function OpenFormsTests\TestSupport\assert_true;

function test_quote_attachment_mimes_and_accept(): void {
	$mimes = QuoteHandler::attachment_mimes();

	assert_same( 'application/pdf', $mimes['pdf'] );
	assert_contains( '.pdf', QuoteHandler::attachment_accept() );
	assert_contains( '.docx', QuoteHandler::attachment_accept() );

	add_filter(
		'openforms_quote_attachment_mimes',
		static function ( array $mimes ): array {
			return array( 'txt' => 'text/plain' );
		}
	);

	assert_same( '.txt', QuoteHandler::attachment_accept() );
}

function test_quote_submission_interval_default_and_filters(): void {
	assert_same( 600, QuoteHandler::submission_interval() );

	add_filter(
		'openforms_quote_upload_interval',
		static function ( int $seconds ): int {
			return 30;
		}
	);
	assert_same( 30, QuoteHandler::submission_interval() );

	add_filter(
		'openforms_quote_submission_interval',
		static function ( int $seconds ): int {
			return 5;
		}
	);
	assert_same( 5, QuoteHandler::submission_interval() );
}

function test_quote_notification_size_default_and_filter(): void {
	assert_same( 10 * MB_IN_BYTES, QuoteHandler::notification_max_attachment_size() );

	add_filter(
		'openforms_quote_notification_max_attachment_size',
		static function ( int $bytes ): int {
			return 1024;
		}
	);
	assert_same( 1024, QuoteHandler::notification_max_attachment_size() );
}

function test_quote_id_for_token_returns_int(): void {
	$GLOBALS['wpdb']         = new FakeWpdb();
	$GLOBALS['wpdb']->return = '123';

	assert_same( 123, QuoteHandler::quote_id_for_token( str_repeat( 'a', 32 ) ) );

	$GLOBALS['wpdb']->return = null;

	assert_same( 0, QuoteHandler::quote_id_for_token( str_repeat( 'a', 32 ) ) );
}

function test_quote_disallowed_keys_detect_spam(): void {
	$handler = new QuoteHandler();
	$is_spam = new ReflectionMethod( QuoteHandler::class, 'is_spam' );
	$is_spam->setAccessible( true );

	$entries = array(
		array( 'key' => 'name', 'label' => 'Name', 'type' => 'text', 'value' => 'Alice', 'preview' => true ),
		array( 'key' => 'message', 'label' => 'Message', 'type' => 'textarea', 'value' => 'Cheap SEO backlinks for sale', 'preview' => false ),
		array( 'key' => 'file', 'label' => 'File', 'type' => 'file', 'value' => '', 'preview' => false ),
	);

	assert_false( $is_spam->invoke( $handler, $entries, 'alice@example.test', 'Alice' ) );

	update_option( 'disallowed_keys', "casino\nSEO backlinks" );
	assert_true( $is_spam->invoke( $handler, $entries, 'alice@example.test', 'Alice' ) );

	update_option( 'disallowed_keys', 'spam@example.test' );
	assert_true( $is_spam->invoke( $handler, $entries, 'spam@example.test', 'Alice' ) );

	update_option( 'disallowed_keys', 'unrelated-term' );
	assert_false( $is_spam->invoke( $handler, $entries, 'alice@example.test', 'Alice' ) );
}

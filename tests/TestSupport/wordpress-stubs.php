<?php
/**
 * Minimal WordPress/WooCommerce stubs for unit tests.
 *
 * These are deliberately small: only the behaviour the code under test relies
 * on is implemented. Tests that need different behaviour set State directly.
 */

use OpenFormsTests\TestSupport\State;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function add_filter( string $tag, callable $callback, int $priority = 10, int $accepted_args = 1 ): bool {
	State::$filters[ $tag ][ $priority ][] = array( $callback, $accepted_args );

	return true;
}

function add_action( string $tag, callable $callback, int $priority = 10, int $accepted_args = 1 ): bool {
	return add_filter( $tag, $callback, $priority, $accepted_args );
}

function apply_filters( string $tag, mixed $value, mixed ...$args ): mixed {
	if ( empty( State::$filters[ $tag ] ) ) {
		return $value;
	}

	$by_priority = State::$filters[ $tag ];
	ksort( $by_priority );

	foreach ( $by_priority as $callbacks ) {
		foreach ( $callbacks as $entry ) {
			list( $callback, $accepted_args ) = $entry;
			$params                          = array_slice( array_merge( array( $value ), $args ), 0, max( 1, $accepted_args ) );
			$value                           = call_user_func_array( $callback, $params );
		}
	}

	return $value;
}

function do_action( string $tag, mixed ...$args ): void {
	apply_filters( $tag, null, ...$args );
}

function remove_all_filters( string $tag ): void {
	unset( State::$filters[ $tag ] );
}

function __( string $text, string $domain = 'default' ): string {
	return $text;
}

function esc_html__( string $text, string $domain = 'default' ): string {
	return esc_html( $text );
}

function esc_attr__( string $text, string $domain = 'default' ): string {
	return esc_attr( $text );
}

function esc_html( mixed $text ): string {
	return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' );
}

function esc_attr( mixed $text ): string {
	return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' );
}

function esc_textarea( mixed $text ): string {
	return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' );
}

function esc_url( string $url ): string {
	return $url;
}

function esc_url_raw( string $url ): string {
	return $url;
}

function wp_kses_post( string $text ): string {
	return $text;
}

function wp_strip_all_tags( string $text ): string {
	return strip_tags( $text );
}

function sanitize_text_field( mixed $str ): string {
	$str = strip_tags( (string) $str );
	$str = preg_replace( '/[\r\n\t ]+/', ' ', $str );

	return trim( (string) $str );
}

function sanitize_textarea_field( mixed $str ): string {
	return trim( strip_tags( (string) $str ) );
}

function sanitize_email( mixed $email ): string {
	$email = trim( (string) $email );

	return filter_var( $email, FILTER_VALIDATE_EMAIL ) ? $email : '';
}

function sanitize_key( mixed $key ): string {
	return preg_replace( '/[^a-z0-9_\-]/', '', strtolower( (string) $key ) ) ?? '';
}

function sanitize_title( mixed $title ): string {
	$title = strtolower( (string) $title );
	$title = preg_replace( '/[^a-z0-9]+/', '-', $title );

	return trim( (string) $title, '-' );
}

function sanitize_hex_color( mixed $color ): ?string {
	$color = (string) $color;

	return preg_match( '/^#([A-Fa-f0-9]{3}|[A-Fa-f0-9]{6})$/', $color ) ? $color : null;
}

function sanitize_file_name( mixed $name ): string {
	return preg_replace( '/[^A-Za-z0-9._-]/', '-', (string) $name ) ?? '';
}

function is_email( mixed $email ): bool {
	return (bool) filter_var( (string) $email, FILTER_VALIDATE_EMAIL );
}

/** Mirrors WordPress's Disallowed Comment Keys check. */
function wp_check_comment_disallowed_list( string $author, string $email, string $url, string $comment, string $user_ip = '', string $user_agent = '' ): bool {
	$keys = trim( (string) get_option( 'disallowed_keys', '' ) );

	if ( '' === $keys ) {
		return false;
	}

	$haystacks = array( $author, $email, $url, $comment, $user_ip, $user_agent );

	foreach ( preg_split( '/\r\n|\r|\n/', $keys ) ?: array() as $key ) {
		$key = trim( $key );

		if ( '' === $key ) {
			continue;
		}

		foreach ( $haystacks as $haystack ) {
			if ( '' !== $haystack && false !== stripos( $haystack, $key ) ) {
				return true;
			}
		}
	}

	return false;
}

function wp_blacklist_check( string $author, string $email, string $url, string $comment, string $user_ip = '', string $user_agent = '' ): bool {
	return wp_check_comment_disallowed_list( $author, $email, $url, $comment, $user_ip, $user_agent );
}

function wp_unslash( mixed $value ): mixed {
	if ( is_array( $value ) ) {
		return array_map( 'wp_unslash', $value );
	}

	return is_string( $value ) ? stripslashes( $value ) : $value;
}

function absint( mixed $value ): int {
	return abs( (int) $value );
}

function wp_parse_args( mixed $args, array $defaults = array() ): array {
	if ( is_object( $args ) ) {
		$args = get_object_vars( $args );
	}

	return is_array( $args ) ? array_merge( $defaults, $args ) : $defaults;
}

function selected( mixed $selected, mixed $current = true, bool $display = true ): string {
	$result = ( (string) $selected === (string) $current ) ? " selected='selected'" : '';

	if ( $display ) {
		echo $result;
	}

	return $result;
}

function checked( mixed $checked, mixed $current = true, bool $display = true ): string {
	$result = ( (string) $checked === (string) $current ) ? " checked='checked'" : '';

	if ( $display ) {
		echo $result;
	}

	return $result;
}

function wp_json_encode( mixed $data, int $options = 0 ): string|false {
	return json_encode( $data, $options );
}

function size_format( float $bytes, int $decimals = 0 ): string {
	$units = array( 'B', 'KB', 'MB', 'GB', 'TB' );
	$index = 0;

	while ( $bytes >= 1024 && $index < count( $units ) - 1 ) {
		$bytes /= 1024;
		$index++;
	}

	return round( $bytes, $decimals ) . ' ' . $units[ $index ];
}

function wp_upload_dir(): array {
	return array(
		'basedir' => State::$upload_base,
		'baseurl' => 'https://example.test/uploads',
	);
}

function wp_mkdir_p( string $dir ): bool {
	return is_dir( $dir ) || mkdir( $dir, 0777, true );
}

function home_url( string $path = '' ): string {
	return 'https://example.test' . $path;
}

function add_query_arg( string $key, string $value, string $url ): string {
	$separator = false === strpos( $url, '?' ) ? '?' : '&';

	return $url . $separator . rawurlencode( $key ) . '=' . rawurlencode( $value );
}

function get_option( string $name, mixed $default = false ): mixed {
	return array_key_exists( $name, State::$options ) ? State::$options[ $name ] : $default;
}

function update_option( string $name, mixed $value, mixed $autoload = null ): bool {
	State::$options[ $name ] = $value;

	return true;
}

function get_post_meta( int $post_id, string $key = '', bool $single = false ): mixed {
	$meta = State::$post_meta[ $post_id ] ?? array();

	if ( '' === $key ) {
		return $single ? array() : $meta;
	}

	if ( $single ) {
		return array_key_exists( $key, $meta ) ? $meta[ $key ] : '';
	}

	return array_key_exists( $key, $meta ) ? array( $meta[ $key ] ) : array();
}

function update_post_meta( int $post_id, string $key, mixed $value ): bool {
	State::$post_meta[ $post_id ][ $key ] = $value;

	return true;
}

function get_post_type( int $post_id ): string|false {
	return State::$post_types[ $post_id ] ?? false;
}

function get_transient( string $key ): mixed {
	return State::$transients[ $key ] ?? false;
}

function set_transient( string $key, mixed $value, int $expiration = 0 ): bool {
	State::$transients[ $key ] = $value;

	return true;
}

function current_user_can( string $capability, mixed ...$args ): bool {
	return ! empty( State::$capabilities[ $capability ] );
}

function wc_add_notice( string $message, string $type = 'success' ): void {
	State::$notices[] = array( $message, $type );
}

function wp_next_scheduled( string $hook ): bool {
	return false;
}

function wp_schedule_event( int $timestamp, string $recurrence, string $hook ): bool {
	return true;
}

function wp_check_filetype_and_ext( string $file, string $filename, ?array $mimes = null ): array {
	$map = array(
		'jpg'  => 'image/jpeg',
		'jpeg' => 'image/jpeg',
		'png'  => 'image/png',
		'gif'  => 'image/gif',
		'webp' => 'image/webp',
		'pdf'  => 'application/pdf',
		'txt'  => 'text/plain',
		'zip'  => 'application/zip',
	);
	$ext  = strtolower( pathinfo( $filename, PATHINFO_EXTENSION ) );
	$type = $map[ $ext ] ?? '';

	return array(
		'ext'             => '' !== $type ? $ext : false,
		'type'            => $type,
		'proper_filename' => false,
	);
}

function wp_check_filetype( string $file ): array {
	$checked = wp_check_filetype_and_ext( $file, $file );

	return array(
		'ext'  => $checked['ext'],
		'type' => $checked['type'],
	);
}

class WP_Block {
	public string $name;
	public array $inner_blocks;
	public array $parsed_block;

	public function __construct( string $name = '', array $attributes = array(), array $inner_blocks = array() ) {
		$this->name         = $name;
		$this->parsed_block = array( 'attrs' => $attributes );
		$this->inner_blocks = $inner_blocks;
	}
}

class WC_Product {
	private int $id;
	private string $type;
	private array $children;

	public function __construct( int $id, string $type = 'simple', array $children = array() ) {
		$this->id       = $id;
		$this->type     = $type;
		$this->children = $children;
	}

	public function get_id(): int {
		return $this->id;
	}

	public function get_type(): string {
		return $this->type;
	}

	public function is_type( string $type ): bool {
		return $this->type === $type;
	}

	public function get_children(): array {
		return $this->children;
	}
}

class WC_Order_Item {
	private array $meta;

	public function __construct( array $meta = array() ) {
		$this->meta = $meta;
	}

	public function get_meta( string $key ): mixed {
		return $this->meta[ $key ] ?? '';
	}
}

class FakeWpdb {
	public string $postmeta = 'wp_postmeta';
	public string $prefix = 'wp_';
	public mixed $return = null;
	public string $last_query = '';
	public array $last_args = array();

	public function prepare( string $query, mixed ...$args ): string {
		$this->last_query = $query;
		$this->last_args  = $args;

		return $query;
	}

	public function esc_like( string $text ): string {
		return addcslashes( $text, '_%\\' );
	}

	public function get_var( ?string $query = null ): mixed {
		return $this->return;
	}
}

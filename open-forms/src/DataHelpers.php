<?php
/**
 * DataHelpers: form payload and file-entry helpers. Handles the JSON blob used
 * by the WooCommerce add-on and the display helpers used by both plugins.
 */

namespace OpenForms;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Encodes, decodes and inspects the stored form payload.
 */
class DataHelpers {

	/**
	 * Decode a stored openforms_data JSON string into an array.
	 *
	 * @param string $json Stored JSON payload.
	 * @return array
	 */
	public static function decode( string $json ): array {
		$data = json_decode( $json, true );

		return is_array( $data ) ? $data : array();
	}

	/**
	 * The file tokens referenced by a decoded openforms_data array.
	 *
	 * @param array $data Decoded openforms_data.
	 * @return array
	 */
	public static function file_tokens( array $data ): array {
		$tokens = array();

		foreach ( (array) $data as $entry ) {
			if ( isset( $entry['type'] ) && 'file' === $entry['type'] && ! empty( $entry['file_key'] ) ) {
				$tokens[] = $entry['file_key'];
			}
		}

		return $tokens;
	}

	/**
	 * Render a file entry's value: name with optional download link and size.
	 *
	 * @param array $entry     Decoded file entry.
	 * @param bool  $with_link Whether to link to the download endpoint.
	 * @param bool  $with_size Whether to append the formatted file size.
	 * @return string
	 */
	public static function render_file( array $entry, bool $with_link = true, bool $with_size = false ): string {
		$name = esc_html( $entry['file_name'] );
		$size = $with_size && ! empty( $entry['file_size'] ) ? ' (' . esc_html( size_format( $entry['file_size'] ) ) . ')' : '';

		if ( ! $with_link ) {
			return $name . $size;
		}

		return '<a href="' . esc_url( $entry['file_url'] ) . '" target="_blank" rel="noopener">' . $name . '</a>' . $size;
	}

	/**
	 * Render any entry, using the file renderer for uploaded files.
	 *
	 * @param array $entry     Decoded entry.
	 * @param bool  $with_link Whether to link a file to the download endpoint.
	 * @param bool  $with_size Whether to append a file's formatted size.
	 * @return string
	 */
	public static function render_entry( array $entry, bool $with_link = true, bool $with_size = false ): string {
		return 'file' === $entry['type'] ? self::render_file( $entry, $with_link, $with_size ) : esc_html( $entry['value'] );
	}
}

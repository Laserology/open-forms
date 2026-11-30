<?php
/**
 * ProductForm: frontend. Renders the configured fields above the add to cart button.
 */

namespace OpenFormsWooCommerce\Frontend;

use OpenForms\FieldHelpers;
use OpenFormsWooCommerce\Blocks\ProductFormPreview;
use OpenFormsWooCommerce\ProductFields;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Outputs the form fields on the single product page.
 */
class ProductForm {

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'woocommerce_before_add_to_cart_button', array( $this, 'render' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue' ) );
	}

	/**
	 * Render the fields for the current product.
	 *
	 * Stands down when the block renders them, but emits a hidden input so
	 * WooCommerce keeps its regular form submission. See fields_are_placed().
	 *
	 * @return void
	 */
	public function render(): void {
		global $product;

		if ( ! $product instanceof \WC_Product ) {
			return;
		}

		$block_template = ! empty( $GLOBALS['_wp_current_template_content'] );
		$use_hook       = ! $block_template || ! $this->fields_are_placed( $product );

		/**
		 * Filters whether the fields are printed at the add to cart hook.
		 *
		 * False when the Product Form Preview block is placed in the template
		 * being rendered.
		 *
		 * @param bool        $use_hook Whether to print at the hook.
		 * @param \WC_Product $product  Current product.
		 */
		if ( ! apply_filters( 'openforms_wc_product_form_hook', $use_hook, $product ) ) {
			// The Add to Cart + Options block only posts the product, quantity and
			// variation through the Store API. One form element here makes it use a
			// regular multipart form instead, so files and values are submitted.
			echo '<input type="hidden" name="openforms_form" value="block" />';

			return;
		}

		echo self::html_for( $product ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- FieldHelpers::render() escapes its markup.
	}

	/**
	 * Whether the Product Form Preview block is in the template being rendered.
	 *
	 * @param \WC_Product $product Current product.
	 * @return bool
	 */
	private function fields_are_placed( \WC_Product $product ): bool {
		$content = isset( $GLOBALS['_wp_current_template_content'] ) ? (string) $GLOBALS['_wp_current_template_content'] : '';

		if ( '' !== $content && $this->has_form_block( parse_blocks( $content ) ) ) {
			return true;
		}

		$part = $this->add_to_cart_template_part( $product );

		return $part && $this->has_form_block( parse_blocks( (string) $part->content ) );
	}

	/**
	 * Whether a parsed block list contains the block, following template parts.
	 *
	 * @param array $blocks Parsed blocks.
	 * @param int   $depth  Recursion depth.
	 * @return bool
	 */
	private function has_form_block( array $blocks, int $depth = 0 ): bool {
		foreach ( $blocks as $block ) {
			$name = isset( $block['blockName'] ) ? (string) $block['blockName'] : '';

			if ( ProductFormPreview::BLOCK === $name ) {
				return true;
			}

			if ( $depth > 3 ) {
				continue;
			}

			if ( 'core/template-part' === $name ) {
				$slug  = isset( $block['attrs']['slug'] ) ? (string) $block['attrs']['slug'] : '';
				$theme = isset( $block['attrs']['theme'] ) ? (string) $block['attrs']['theme'] : get_stylesheet();
				$part  = '' !== $slug ? get_block_template( $theme . '//' . $slug, 'wp_template_part' ) : null;

				if ( $part && $this->has_form_block( parse_blocks( (string) $part->content ), $depth + 1 ) ) {
					return true;
				}
			}

			if ( ! empty( $block['innerBlocks'] ) && $this->has_form_block( $block['innerBlocks'], $depth + 1 ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * The add to cart template part for a product type, as WooCommerce resolves it.
	 *
	 * @param \WC_Product $product Current product.
	 * @return \WP_Block_Template|null
	 */
	private function add_to_cart_template_part( \WC_Product $product ): ?\WP_Block_Template {
		$type = 'variation' === $product->get_type() ? 'simple' : $product->get_type();
		$slug = $type . '-product-add-to-cart-with-options';

		foreach ( array( get_stylesheet() . '//' . $slug, 'woocommerce/woocommerce//' . $slug ) as $id ) {
			$part = get_block_template( $id, 'wp_template_part' );

			if ( $part instanceof \WP_Block_Template && ! empty( $part->content ) ) {
				return $part;
			}
		}

		return null;
	}

	/**
	 * The field markup for a product, including the variation groups.
	 *
	 * @param \WC_Product $product Product.
	 * @return string
	 */
	public static function html_for( \WC_Product $product ): string {
		$html = self::field_list( ProductFields::for_post( $product->get_id() ) );

		if ( $product->is_type( 'variable' ) ) {
			foreach ( $product->get_children() as $variation_id ) {
				$html .= self::field_list( ProductFields::for_post( $variation_id ), (int) $variation_id );
			}
		}

		return $html;
	}

	/**
	 * One set of fields inside a wrapper div.
	 *
	 * @param array $fields       Fields keyed by field key.
	 * @param int   $variation_id Variation ID, or 0 for product level fields.
	 * @return string
	 */
	private static function field_list( array $fields, int $variation_id = 0 ): string {
		if ( empty( $fields ) ) {
			return '';
		}

		$class = 'openforms-fields';

		if ( $variation_id ) {
			$class .= ' openforms-variation-fields';
		}

		$html = '<div class="' . esc_attr( $class ) . '"';

		if ( $variation_id ) {
			$html .= ' data-variation-id="' . esc_attr( (string) $variation_id ) . '" style="display:none;"';
		}

		$html .= '>';

		foreach ( $fields as $key => $field ) {
			// Variation fields are prefixed so their values stay unique.
			$html .= FieldHelpers::render( $variation_id ? $variation_id . '_' . $key : $key, $field );
		}

		return $html . '</div>';
	}

	/**
	 * Enqueue the frontend assets on product pages only.
	 *
	 * @return void
	 */
	public function enqueue(): void {
		if ( ! is_product() ) {
			return;
		}

		wp_enqueue_script( 'openforms-wc-frontend', OPENFORMS_WC_URL . 'assets/js/frontend.js', array( 'jquery' ), OPENFORMS_WC_VERSION, true );
		wp_enqueue_style( 'openforms-wc-frontend', OPENFORMS_WC_URL . 'assets/css/frontend.css', array(), OPENFORMS_WC_VERSION );
	}
}

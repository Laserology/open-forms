<?php
/**
 * ProductFormPreview: block editor. Visualises the product form fields so their
 * layout and styling can be worked out in the block editor.
 */

namespace OpenFormsWooCommerce\Blocks;

use OpenForms\FieldHelpers;
use OpenFormsWooCommerce\Frontend\ProductForm;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Editor-only block that previews the product form fields and renders them on
 * the storefront where the block is placed.
 */
class ProductFormPreview {

	/**
	 * Block name. Also used by assets/js/editor.js.
	 */
	const BLOCK = 'openforms/wc-product-preview';

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'init', array( $this, 'register_block' ) );
		add_action( 'enqueue_block_editor_assets', array( $this, 'editor_assets' ) );
		add_action( 'enqueue_block_assets', array( $this, 'block_assets' ) );
	}

	/**
	 * Register the block everywhere so a saved block renders cleanly; the editor
	 * script decides where it can be inserted.
	 */
	public function register_block(): void {
		register_block_type(
			self::BLOCK,
			array(
				'title'           => __( 'Product Form Preview', 'open-forms-for-wc' ),
				'description'     => __( 'Preview and style the product option fields shown above the add to cart button. Editor only.', 'open-forms-for-wc' ),
				'category'        => 'widgets',
				'icon'            => 'cart',
				'api_version'     => 3,
				'attributes'      => array(
					// The field type the preview shows. One at a time, switched
					// from the block toolbar or the sidebar.
					'variant' => array(
						'type'    => 'string',
						'default' => 'text',
					),
				),
				'supports'        => array(
					'align'      => array( 'wide', 'full' ),
					'color'      => array(
						'text'       => true,
						'background' => true,
						'gradients'  => true,
					),
					'typography' => array(
						'fontSize'   => true,
						'lineHeight' => true,
					),
					'spacing'    => array(
						'margin'  => true,
						'padding' => true,
					),
					// The block is the container on the frontend too, so the border
					// wraps the fields rather than the inputs.
					'border'               => array(
						'color'  => true,
						'width'  => true,
						'style'  => true,
						'radius' => true,
					),
					'__experimentalBorder' => array(
						'color'  => true,
						'width'  => true,
						'style'  => true,
						'radius' => true,
					),
				),
				'render_callback' => array( $this, 'render' ),
			)
		);
	}

	/**
	 * Render the configured fields where the block sits on the frontend.
	 *
	 * @param array          $attributes Block attributes.
	 * @param string         $content    Inner content (unused).
	 * @param \WP_Block|null $block      Block instance.
	 * @return string
	 */
	public function render( array $attributes, string $content = '', ?\WP_Block $block = null ): string {
		if ( is_admin() ) {
			return '';
		}

		$product = $this->current_product();

		if ( ! $product ) {
			return '';
		}

		$fields = ProductForm::html_for( $product );

		if ( '' === $fields ) {
			return '';
		}

		// The wrapper carries the block's alignment, spacing and colour settings.
		return sprintf( '<div %s>%s</div>', get_block_wrapper_attributes(), $fields );
	}

	/**
	 * The product being viewed, or null outside a product page.
	 *
	 * @return \WC_Product|null
	 */
	private function current_product(): ?\WC_Product {
		global $product;

		// The same product the hook sees, so both paths render the same fields.
		if ( $product instanceof \WC_Product ) {
			return $product;
		}

		$id    = get_queried_object_id();
		$found = $id ? wc_get_product( $id ) : false;

		if ( $found instanceof \WC_Product ) {
			return $found;
		}

		$found = wc_get_product( get_the_ID() );

		return $found instanceof \WC_Product ? $found : null;
	}

	/**
	 * Load the editor script only where the block may be inserted: the product
	 * editor and the Site Editor (where product templates are designed).
	 */
	public function editor_assets(): void {
		if ( ! $this->is_product_screen() ) {
			return;
		}

		wp_enqueue_script( 'openforms-wc-editor', OPENFORMS_WC_URL . 'assets/js/editor.js', array( 'wp-blocks', 'wp-block-editor', 'wp-components', 'wp-element', 'wp-i18n', 'wp-data' ), OPENFORMS_WC_VERSION, true );
		wp_localize_script(
			'openforms-wc-editor',
			'openformsWcPreview',
			array(
				'fieldTypes' => $this->field_types(),
			)
		);
	}

	/**
	 * Load the preview styles.
	 *
	 * The editor canvas is an iframe, so styles must be queued on
	 * enqueue_block_assets to be collected into it.
	 */
	public function block_assets(): void {
		if ( ! is_admin() || ! $this->is_product_screen() ) {
			return;
		}

		wp_enqueue_style( 'openforms-wc-frontend', OPENFORMS_WC_URL . 'assets/css/frontend.css', array(), OPENFORMS_WC_VERSION );
		wp_enqueue_style( 'openforms-wc-editor', OPENFORMS_WC_URL . 'assets/css/editor.css', array( 'openforms-wc-frontend' ), OPENFORMS_WC_VERSION );
	}

	/**
	 * The field types the variant picker offers.
	 *
	 * @return array
	 */
	private function field_types(): array {
		$types = array();

		foreach ( FieldHelpers::types() as $slug => $config ) {
			$types[] = array(
				'value' => $slug,
				'label' => $config['label'],
				// So custom types added through the filter preview correctly.
				'input' => $config['input'],
			);
		}

		return $types;
	}

	/**
	 * Whether the current block editor screen is a product area.
	 *
	 * @return bool
	 */
	private function is_product_screen(): bool {
		global $pagenow;

		if ( isset( $pagenow ) && 'site-editor.php' === $pagenow ) {
			return true;
		}

		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

		if ( ! $screen ) {
			return false;
		}

		return 'product' === $screen->post_type || 'site-editor' === $screen->id;
	}
}

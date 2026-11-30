/**
 * Product form preview block editor.
 *
 * Mirrors the product fields in the block editor and switches which single
 * field type is shown. The preview reuses the storefront classes and
 * frontend.css; the storefront markup still comes from ProductForm.
 */
(function (wp) {
	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var registerBlockType = wp.blocks.registerBlockType;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var BlockControls = wp.blockEditor.BlockControls;
	var PanelBody = wp.components.PanelBody;
	var SelectControl = wp.components.SelectControl;
	var ToolbarDropdownMenu = wp.components.ToolbarDropdownMenu;
	var __ = wp.i18n.__;

	var BLOCK = 'openforms/wc-product-preview';
	var settings = window.openformsWcPreview || {};
	var FIELD_TYPES = settings.fieldTypes || [];
	var DEFAULT_TYPE = FIELD_TYPES.length ? FIELD_TYPES[0].value : 'text';

	// Options shown by the dropdown variant.
	var OPTIONS = [
		__('First option', 'open-forms-for-wc'),
		__('Second option', 'open-forms-for-wc'),
		__('Third option', 'open-forms-for-wc')
	];

	var registered = false;

	function typeLabel(value) {
		for (var i = 0; i < FIELD_TYPES.length; i++) {
			if (FIELD_TYPES[i].value === value) {
				return FIELD_TYPES[i].label;
			}
		}

		return __('Field', 'open-forms-for-wc');
	}

	// The native control a field type renders as, so custom types preview correctly.
	function typeInput(value) {
		for (var i = 0; i < FIELD_TYPES.length; i++) {
			if (FIELD_TYPES[i].value === value) {
				return FIELD_TYPES[i].input || 'text';
			}
		}

		return 'text';
	}

	// Falls back to the first type when the saved variant no longer exists.
	function variantType(attributes) {
		for (var i = 0; i < FIELD_TYPES.length; i++) {
			if (FIELD_TYPES[i].value === attributes.variant) {
				return attributes.variant;
			}
		}

		return DEFAULT_TYPE;
	}

	// Matches FieldHelpers::render() on the storefront.
	function sampleInput(type) {
		var input = typeInput(type);
		var inputProps = {
			className: 'openforms-input',
			tabIndex: -1
		};

		if ('textarea' === input) {
			return el('textarea', Object.assign({}, inputProps, { rows: 3 }));
		}

		if ('select' === input) {
			return el('select', Object.assign({}, inputProps, { defaultValue: '' }),
				el('option', { value: '' }, __('Select an option…', 'open-forms-for-wc')),
				OPTIONS.map(function (option) {
					return el('option', { key: option, value: option }, option);
				})
			);
		}

		if ('file' === input) {
			return el('input', Object.assign({}, inputProps, { type: 'file' }));
		}

		return el('input', Object.assign({}, inputProps, { type: input }));
	}

	function edit(props) {
		var type = variantType(props.attributes);
		var blockProps = useBlockProps();

		// Mirrors the product type selector on the Add to Cart + Options block.
		var toolbar = el(BlockControls, null,
			el(ToolbarDropdownMenu, {
				icon: 'forms',
				label: __('Variant', 'open-forms-for-wc'),
				text: typeLabel(type),
				controls: FIELD_TYPES.map(function (option) {
					return {
						title: option.label,
						isActive: option.value === type,
						onClick: function () {
							props.setAttributes({ variant: option.value });
						}
					};
				})
			})
		);

		var inspector = el(InspectorControls, null,
			el(PanelBody, { title: __('Variant', 'open-forms-for-wc') },
				el(SelectControl, {
					label: __('Field type', 'open-forms-for-wc'),
					value: type,
					options: FIELD_TYPES.map(function (option) {
						return { label: option.label, value: option.value };
					}),
					help: __('Switches the single field shown here. The product page still renders the real fields above the add to cart button.', 'open-forms-for-wc'),
					onChange: function (value) {
						props.setAttributes({ variant: value });
					}
				})
			)
		);

		return el(Fragment, null,
			inspector,
			toolbar,
			el('div', blockProps,
				el('div', { className: 'openforms-fields openforms-preview' },
					el('p', { className: 'openforms-field openforms-field-' + type },
						el('label', { className: 'openforms-label' }, typeLabel(type)),
						sampleInput(type)
					)
				)
			)
		);
	}

	function register() {
		if (registered) {
			return;
		}

		registered = true;

		try {
			registerBlockType(BLOCK, {
				title: __('Product Form Preview', 'open-forms-for-wc'),
				description: __('Preview and style the product option fields shown above the add to cart button. Editor only.', 'open-forms-for-wc'),
				keywords: [
					__('OpenForms', 'open-forms-for-wc'),
					__('product options', 'open-forms-for-wc'),
					__('form fields', 'open-forms-for-wc')
				],
				category: 'widgets',
				icon: 'cart',
				apiVersion: 3,
				attributes: {
					variant: { type: 'string', default: DEFAULT_TYPE }
				},
				supports: {
					align: ['wide', 'full'],
					color: { text: true, background: true, gradients: true },
					typography: { fontSize: true, lineHeight: true },
					spacing: { margin: true, padding: true },
					border: { color: true, width: true, style: true, radius: true },
					__experimentalBorder: { color: true, width: true, style: true, radius: true }
				},
				edit: edit,
				save: function () {
					return null;
				}
			});
		} catch (error) {
			// Make a registration failure visible instead of failing silently.
			window.console && window.console.error('[OpenForms] The product form preview block could not be registered.', error);
		}
	}

	/**
	 * Whether the open editor is a product area: the product editor, a product
	 * template, or an add to cart template part.
	 *
	 * Returns undefined while the editor has not loaded yet.
	 */
	function allowedArea() {
		var editor = wp.data.select('core/editor');

		if (!editor || !editor.getCurrentPostType) {
			return undefined;
		}

		var postType = editor.getCurrentPostType();

		if (!postType) {
			return undefined;
		}

		if ('product' === postType) {
			return true;
		}

		if ('wp_template' !== postType && 'wp_template_part' !== postType) {
			return false;
		}

		// The Site Editor reports templates by slug. Stay open when it cannot
		// resolve one; the PHP side already limits where this script loads.
		if (!editor.getEditedPostSlug) {
			return true;
		}

		var slug = String(editor.getEditedPostSlug() || '');

		if (!slug || /^\d+$/.test(slug)) {
			return true;
		}

		return /product|add-to-cart/i.test(slug);
	}

	function start() {
		if (true === allowedArea()) {
			register();
			return;
		}

		// The template loads asynchronously and can change, so keep watching until
		// a product area is open. subscribe() returns the unsubscribe function.
		var stop = wp.data.subscribe(function () {
			if (registered || true !== allowedArea()) {
				return;
			}

			if (typeof stop === 'function') {
				stop();
			}

			register();
		});
	}

	start();
})(window.wp);

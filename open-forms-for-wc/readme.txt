=== OpenForms for WooCommerce ===
Contributors: laserology
Tags: woocommerce, forms, product fields, product options, file uploads
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 8.0
Stable tag: 1.1.6
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Requires Plugins: woocommerce, open-forms

Product option forms for WooCommerce. Add configurable fields to products and variations, carry the answers through the cart, and store them on the order.

== Description ==

OpenForms for WooCommerce is the WooCommerce product integration for the OpenForms plugin. It adds a form builder to the product edit screen so store owners can attach configurable fields to any product, or to individual variations of a variable product.

Shoppers fill in the form on the product page, the answers travel with the cart item through checkout, and every submission is stored against the order for shop staff to review. Uploaded files are private and are linked only from the order and while the file is still attached to the shopper's cart.

Each field can be one of the built-in generic types: One-line text, Multi-line text, Email, URL, Phone number, Number, Password, Colour, Date, Time, Dropdown, or File upload. Every field gets its own name, default value and required flag, and dropdown fields accept their own option list. Submitted values are validated on the server.

This plugin is the WooCommerce integration only. The **OpenForms** base plugin provides the shared field engine, the private upload storage and the quote form builder, and must be installed and active.

== Installation ==

1. Install and activate WooCommerce.
2. Install and activate the **OpenForms** base plugin.
3. Install and activate **OpenForms for WooCommerce**.
4. Edit a product and open the **OpenForms** tab under **Product data** to configure its fields.

== Frequently Asked Questions ==

= Do I need the OpenForms plugin? =

Yes. This plugin is the WooCommerce integration for OpenForms and will not load without the base plugin.

= Is this an official WooCommerce plugin? =

No. OpenForms for WooCommerce is an independent plugin and is not affiliated with or endorsed by WooCommerce or Automattic.

= Where are uploaded files stored? =

Uploads are stored in the private `openforms` folder managed by the base plugin inside the WordPress uploads directory. The folder is protected from direct web access and files are served only through an authorized download endpoint.

= Can I use forms on individual variations? =

Yes. Product-level fields apply to every variation, and each variation can also have its own fields that appear when that variation is selected.

= Can I preview the fields while designing the product page? =

Yes. Insert the **Product Form Preview** block where the fields should appear, for example inside the Add to Cart + Options block. On block themes the block places the live fields at that position, so moving it inside a group or further down the template moves the real form too. A variant picker in the block toolbar or sidebar switches the single field shown in the editor, so each field type can be checked without changing the live form.

== Changelog ==

= 1.1.6 =
* Fix file upload fields (and any other submitted values) being rejected as required when the Product Form Preview block renders the fields on the Add to Cart + Options block. WooCommerce's Interactivity API submission only sends the product, quantity and variation, so the plugin now keeps the add to cart area on its regular `<form enctype="multipart/form-data">` submission whenever the block renders the fields.
* Fields placed outside the add to cart form are associated with it through the HTML `form` attribute, so they are submitted too.

= 1.1.5 =
* Only skip the `woocommerce_before_add_to_cart_button` output when the Product Form Preview block is actually in the template being rendered (the template itself, a referenced template part, or WooCommerce's add to cart template part for the product type). If the block is not there, the fields still print at the hook instead of disappearing.

= 1.1.4 =
* On block templates the Product Form Preview block now renders the real, configured fields at the position it was placed in, instead of the fields always being printed above the add to cart button.
* Skip the `woocommerce_before_add_to_cart_button` output on block templates so the fields are not duplicated. `openforms_wc_product_form_hook` can restore it.
* Variation fields keep toggling when the block and the add to cart form are separate blocks.

= 1.1.3 =
* Fix a JavaScript error that stopped the Product Form Preview block from registering once its template loaded. `wp.data` has no `unsubscribe()`; the function returned by `subscribe()` is used instead.

= 1.1.2 =
* Restrict the Product Form Preview block to product templates, the add to cart template parts and the product editor again.
* Show one field at a time, switched from the block toolbar or sidebar, instead of every field type at once.
* Match the storefront markup and styles exactly: the preview no longer uses disabled inputs, full-width overrides, a column layout or a mock add to cart button.

= 1.1.1 =
* Fix the Product Form Preview block not appearing in the Site Editor. It now registers as soon as its editor script loads, instead of guessing the edited template first. The asset version was also bumped so the corrected script is not served from cache.

= 1.1.0 =
* Add a **Product Form Preview** block for the product editor and WooCommerce product templates. It mirrors the fields shown above the add to cart button, so their layout and styling can be worked out in the block editor, with a variants picker for every field type. The block is editor only; the storefront still renders the real fields.

= 1.0.0 =
* Split the WooCommerce product option forms out of the OpenForms plugin into their own add-on.
* Adds the product data tab, the per-variation panel, the product page fields, the cart and checkout handling, the order attachments box and the order notes.

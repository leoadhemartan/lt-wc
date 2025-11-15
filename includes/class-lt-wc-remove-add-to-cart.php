<?php
/**
 * Remove Add to Cart Buttons
 *
 * @package LT_WC
 * @since 0.1
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Remove Add to Cart Buttons Class.
 */
class LT_WC_Remove_Add_To_Cart {

	/**
	 * Constructor.
	 */
	public function __construct() {
		// Apply button removal based on settings.
		add_action( 'wp', array( $this, 'maybe_remove_add_to_cart_buttons' ) );
	}

	/**
	 * Maybe remove add to cart buttons based on settings.
	 */
	public function maybe_remove_add_to_cart_buttons() {
		$options = get_option( 'lt_wc_remove_add_to_cart_options', array() );

		// Remove from shop/archive pages.
		if ( isset( $options['remove_shop_archive'] ) && 'yes' === $options['remove_shop_archive'] ) {
			if ( is_shop() || is_product_category() || is_product_tag() || is_product_taxonomy() ) {
				remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );
			}
		}

		// Remove from category and tag pages specifically.
		if ( isset( $options['remove_category_tag'] ) && 'yes' === $options['remove_category_tag'] ) {
			if ( is_product_category() || is_product_tag() ) {
				remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );
			}
		}
	}

	/**
	 * Get settings.
	 *
	 * @return array
	 */
	public static function get_settings() {
		return array(
			array(
				'title' => __( 'Remove Add to Cart Buttons', 'lt-wc' ),
				'type'  => 'title',
				'desc'  => __( 'Control where "Add to Cart" buttons appear in your WooCommerce store.', 'lt-wc' ),
				'id'    => 'lt_wc_remove_add_to_cart_section',
			),
			array(
				'title'    => __( 'Shop & Archive Pages', 'lt-wc' ),
				'desc'     => __( 'Remove "Add to Cart" buttons from shop and archive pages', 'lt-wc' ),
				'id'       => 'lt_wc_remove_add_to_cart_shop_archive',
				'type'     => 'checkbox',
				'default'  => 'no',
				'desc_tip' => __( 'When enabled, the "Add to Cart" button will be hidden on the main shop page and all product archive pages.', 'lt-wc' ),
			),
			array(
				'title'    => __( 'Category & Tag Pages', 'lt-wc' ),
				'desc'     => __( 'Remove "Add to Cart" buttons from category and tag pages', 'lt-wc' ),
				'id'       => 'lt_wc_remove_add_to_cart_category_tag',
				'type'     => 'checkbox',
				'default'  => 'no',
				'desc_tip' => __( 'When enabled, the "Add to Cart" button will be hidden on product category and tag archive pages.', 'lt-wc' ),
			),
			array(
				'type' => 'sectionend',
				'id'   => 'lt_wc_remove_add_to_cart_section',
			),
		);
	}
}

new LT_WC_Remove_Add_To_Cart();

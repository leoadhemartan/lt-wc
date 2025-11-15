<?php
/**
 * Conditional Fees Class
 *
 * @package LT_WC
 * @since 0.1
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Conditional Fees Class.
 */
class LT_WC_Conditional_Fees {

	/**
	 * Constructor.
	 */
	public function __construct() {
		// Apply conditional fees to cart.
		add_action( 'woocommerce_cart_calculate_fees', array( $this, 'apply_conditional_fees' ) );
	}

	/**
	 * Apply conditional fees to cart.
	 */
	public function apply_conditional_fees() {
		// Don't add fees in admin unless doing AJAX.
		if ( is_admin() && ! defined( 'DOING_AJAX' ) ) {
			return;
		}

		$fees = get_option( 'lt_wc_conditional_fees', array() );
		
		if ( empty( $fees ) ) {
			return;
		}

		// Parse post_data parameter which contains the form data during AJAX.
		$post_data = array();
		if ( isset( $_POST['post_data'] ) ) {
			parse_str( wp_unslash( $_POST['post_data'] ), $post_data ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		} else {
			$post_data = $_POST; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		}

		// Determine the chosen payment method.
		$chosen_gateway = '';
		if ( isset( $post_data['payment_method'] ) ) {
			$chosen_gateway = sanitize_text_field( $post_data['payment_method'] );
		} elseif ( ! empty( $_POST['payment_method'] ) ) {
			$chosen_gateway = sanitize_text_field( wp_unslash( $_POST['payment_method'] ) );
		} else {
			$chosen_gateway = WC()->session->get( 'chosen_payment_method' );
		}

		// If no payment method selected, try to get available gateways.
		if ( empty( $chosen_gateway ) ) {
			$available_gateways = WC()->payment_gateways->get_available_payment_gateways();
			
			// If only one gateway available, use it.
			if ( 1 === count( $available_gateways ) ) {
				$chosen_gateway = array_key_first( $available_gateways );
			}
		}

		// Apply fees.
		foreach ( $fees as $fee ) {
			// Skip if disabled.
			if ( 'no' === $fee['enabled'] ) {
				continue;
			}

			// Skip if no payment methods configured.
			if ( empty( $fee['payment_methods'] ) ) {
				continue;
			}

			// Check if current payment method matches.
			if ( ! empty( $chosen_gateway ) && ! in_array( $chosen_gateway, $fee['payment_methods'], true ) ) {
				continue;
			}

			// Calculate fee amount.
			$fee_amount = 0;
			$cart_total = WC()->cart->get_cart_contents_total() + WC()->cart->get_shipping_total();

			if ( 'percentage' === $fee['type'] ) {
				$percentage = floatval( $fee['amount'] ) / 100;
				$fee_amount = $cart_total * $percentage;
			} else {
				$fee_amount = floatval( $fee['amount'] );
			}

			if ( $fee_amount > 0 ) {
				WC()->cart->add_fee(
					$fee['name'],
					$fee_amount,
					'yes' === $fee['taxable'],
					''
				);
			}
		}
	}
}

new LT_WC_Conditional_Fees();

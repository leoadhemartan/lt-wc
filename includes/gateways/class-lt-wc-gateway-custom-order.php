<?php
/**
 * Custom Order Payment Gateway
 *
 * Provides a custom order payment gateway with configurable fees and messages.
 * Based on WooCommerce BACS gateway with enhanced features.
 *
 * @package LT_WC
 * @since 0.1
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Custom Order Payment Gateway Class.
 *
 * @class    LT_WC_Gateway_Custom_Order
 * @extends  WC_Payment_Gateway
 * @version  0.1
 * @package  LT_WC/Gateways
 */
class LT_WC_Gateway_Custom_Order extends WC_Payment_Gateway {

	/**
	 * Unique ID for this gateway.
	 *
	 * @var string
	 */
	const ID = 'lt_wc_custom_order';

	/**
	 * Gateway instructions that will be added to the thank you page and emails.
	 *
	 * @var string
	 */
	public $instructions;

	/**
	 * Success message to display on order completion.
	 *
	 * @var string
	 */
	public $success_message;

	/**
	 * Constructor for the gateway.
	 */
	public function __construct() {
		$this->id                 = self::ID;
		$this->icon               = apply_filters( 'lt_wc_custom_order_icon', '' );
		$this->has_fields         = false;
		$this->method_title       = __( 'Custom Order Payment', 'lt-wc' );
		$this->method_description = __( 'Accept custom order payments with configurable fees and messages.', 'lt-wc' );

		// Load the settings.
		$this->init_form_fields();
		$this->init_settings();

		// Define user set variables.
		$this->title           = $this->get_option( 'title' );
		$this->description     = $this->get_option( 'description' );
		$this->instructions    = $this->get_option( 'instructions' );
		$this->success_message = $this->get_option( 'success_message' );

		// Actions.
		add_action( 'woocommerce_update_options_payment_gateways_' . $this->id, array( $this, 'process_admin_options' ) );
		add_action( 'woocommerce_thankyou_' . $this->id, array( $this, 'thankyou_page' ) );
		add_action( 'woocommerce_email_before_order_table', array( $this, 'email_instructions' ), 10, 3 );
	}

	/**
	 * Initialise Gateway Settings Form Fields.
	 */
	public function init_form_fields() {
		$this->form_fields = array(
			'enabled'         => array(
				'title'   => __( 'Enable/Disable', 'lt-wc' ),
				'type'    => 'checkbox',
				'label'   => __( 'Enable Custom Order Payment', 'lt-wc' ),
				'default' => 'no',
			),
			'title'           => array(
				'title'       => __( 'Title', 'lt-wc' ),
				'type'        => 'safe_text',
				'description' => __( 'This controls the title which the user sees during checkout.', 'lt-wc' ),
				'default'     => __( 'Custom Order Payment', 'lt-wc' ),
				'desc_tip'    => true,
			),
			'description'     => array(
				'title'       => __( 'Description', 'lt-wc' ),
				'type'        => 'textarea',
				'description' => __( 'Payment method description that the customer will see on your checkout.', 'lt-wc' ),
				'default'     => __( 'Place your order and complete payment as instructed.', 'lt-wc' ),
				'desc_tip'    => true,
			),
			'instructions'    => array(
				'title'       => __( 'Instructions', 'lt-wc' ),
				'type'        => 'textarea',
				'description' => __( 'Instructions that will be added to the thank you page and emails.', 'lt-wc' ),
				'default'     => '',
				'desc_tip'    => true,
			),
			'success_message' => array(
				'title'       => __( 'Success Message', 'lt-wc' ),
				'type'        => 'textarea',
				'description' => __( 'Custom message to display after successful order placement.', 'lt-wc' ),
				'default'     => __( 'Thank you for your order! We will process it shortly.', 'lt-wc' ),
				'desc_tip'    => true,
			),
		);
	}

	/**
	 * Output for the order received page.
	 *
	 * @param int $order_id Order ID.
	 */
	public function thankyou_page( $order_id ) {
		// Display custom success message.
		if ( $this->success_message ) {
			echo '<div class="woocommerce-message">' . wp_kses_post( wpautop( wptexturize( $this->success_message ) ) ) . '</div>';
		}

		// Display instructions.
		if ( $this->instructions ) {
			echo '<div class="lt-wc-payment-instructions">' . wp_kses_post( wpautop( wptexturize( $this->instructions ) ) ) . '</div>';
		}
	}

	/**
	 * Add content to the WC emails.
	 *
	 * @param WC_Order $order Order object.
	 * @param bool     $sent_to_admin Sent to admin.
	 * @param bool     $plain_text Email format: plain text or HTML.
	 */
	public function email_instructions( $order, $sent_to_admin, $plain_text = false ) {
		if ( ! $sent_to_admin && $this->id === $order->get_payment_method() && $order->has_status( 'on-hold' ) ) {
			if ( $this->instructions ) {
				echo wp_kses_post( wpautop( wptexturize( $this->instructions ) ) . PHP_EOL );
			}
		}
	}

	/**
	 * Process the payment and return the result.
	 *
	 * @param int $order_id Order ID.
	 * @return array
	 */
	public function process_payment( $order_id ) {
		$order = wc_get_order( $order_id );

		if ( $order->get_total() > 0 ) {
			/**
			 * Filter the order status for custom order payment.
			 *
			 * @since 0.1
			 *
			 * @param string   $status The order status.
			 * @param WC_Order $order  The order object.
			 */
			$order_status = apply_filters( 'lt_wc_custom_order_process_payment_order_status', 'on-hold', $order );
			
			// Mark as on-hold (we're awaiting payment confirmation).
			$order->update_status(
				$order_status,
				__( 'Awaiting custom order payment confirmation', 'lt-wc' )
			);
		} else {
			$order->payment_complete();
		}

		// Reduce stock levels.
		wc_reduce_stock_levels( $order_id );

		// Remove cart.
		WC()->cart->empty_cart();

		// Return thank you redirect.
		return array(
			'result'   => 'success',
			'redirect' => $this->get_return_url( $order ),
		);
	}

	/**
	 * Check if the gateway is available for use.
	 *
	 * @return bool
	 */
	public function is_available() {
		$is_available = parent::is_available();

		/**
		 * Filter gateway availability.
		 *
		 * @since 0.1
		 *
		 * @param bool                         $is_available Whether the gateway is available.
		 * @param LT_WC_Gateway_Custom_Order   $gateway      Gateway instance.
		 */
		return apply_filters( 'lt_wc_custom_order_is_available', $is_available, $this );
	}
}

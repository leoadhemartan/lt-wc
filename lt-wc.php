<?php
/**
 * Plugin Name: LT WC
 * Plugin URI: https://ltan.dev
 * Description: Custom WooCommerce extensions and payment gateway developed by ltan.dev
 * Version: 0.1
 * Author: ltan.dev
 * Author URI: https://ltan.dev
 * Text Domain: lt-wc
 * Domain Path: /languages
 * Requires at least: 5.8
 * Requires PHP: 8.4
 * WC requires at least: 6.0
 * WC tested up to: 9.0
 * License: GPL v3 or later
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 *
 * @package LT_WC
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// Define plugin constants.
define( 'LT_WC_VERSION', '0.1' );
define( 'LT_WC_PLUGIN_FILE', __FILE__ );
define( 'LT_WC_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'LT_WC_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'LT_WC_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

/**
 * Main plugin class.
 */
final class LT_WC {
	/**
	 * Single instance of the class.
	 *
	 * @var LT_WC
	 */
	private static $instance = null;

	/**
	 * Get instance.
	 *
	 * @return LT_WC
	 */
	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		$this->init_hooks();
	}

	/**
	 * Initialize hooks.
	 */
	private function init_hooks() {
		add_action( 'plugins_loaded', array( $this, 'init' ), 11 );
		add_action( 'init', array( $this, 'load_textdomain' ) );
		add_filter( 'plugin_action_links_' . LT_WC_PLUGIN_BASENAME, array( $this, 'plugin_action_links' ) );
	}

	/**
	 * Initialize plugin.
	 */
	public function init() {
		// Check if WooCommerce is active.
		if ( ! class_exists( 'WooCommerce' ) ) {
			add_action( 'admin_notices', array( $this, 'woocommerce_missing_notice' ) );
			return;
		}

		// Load payment gateways.
		$this->load_payment_gateways();

		// Load conditional fees.
		$this->load_conditional_fees();

		// Load remove add to cart buttons.
		$this->load_remove_add_to_cart();

		// Load admin settings.
		if ( is_admin() ) {
			$this->load_admin_settings();
		}
	}

	/**
	 * Load text domain for translations.
	 */
	public function load_textdomain() {
		load_plugin_textdomain( 'lt-wc', false, dirname( LT_WC_PLUGIN_BASENAME ) . '/languages' );
	}

	/**
	 * Load payment gateway classes.
	 */
	private function load_payment_gateways() {
		if ( ! class_exists( 'WC_Payment_Gateway' ) ) {
			return;
		}

		// Include custom order payment gateway.
		require_once LT_WC_PLUGIN_DIR . 'includes/gateways/class-lt-wc-gateway-custom-order.php';

		// Register gateway with WooCommerce.
		add_filter( 'woocommerce_payment_gateways', array( $this, 'register_payment_gateways' ) );
	}

	/**
	 * Register payment gateways.
	 *
	 * @param array $gateways Existing gateways.
	 * @return array
	 */
	public function register_payment_gateways( $gateways ) {
		$gateways[] = 'LT_WC_Gateway_Custom_Order';
		return $gateways;
	}

	/**
	 * Load conditional fees.
	 */
	private function load_conditional_fees() {
		require_once LT_WC_PLUGIN_DIR . 'includes/class-lt-wc-conditional-fees.php';
	}

	/**
	 * Load remove add to cart buttons.
	 */
	private function load_remove_add_to_cart() {
		require_once LT_WC_PLUGIN_DIR . 'includes/class-lt-wc-remove-add-to-cart.php';
	}

	/**
	 * Load admin settings.
	 */
	private function load_admin_settings() {
		require_once LT_WC_PLUGIN_DIR . 'includes/admin/class-lt-wc-admin-settings.php';
	}

	/**
	 * WooCommerce missing notice.
	 */
	public function woocommerce_missing_notice() {
		?>
		<div class="error">
			<p>
				<?php
				echo wp_kses_post(
					sprintf(
						/* translators: %s: WooCommerce link */
						__( '<strong>LT WC</strong> requires WooCommerce to be installed and active. You can download %s here.', 'lt-wc' ),
						'<a href="https://woocommerce.com/" target="_blank">WooCommerce</a>'
					)
				);
				?>
			</p>
		</div>
		<?php
	}

	/**
	 * Add plugin action links.
	 *
	 * @param array $links Existing links.
	 * @return array
	 */
	public function plugin_action_links( $links ) {
		$plugin_links = array(
			'<a href="' . esc_url( admin_url( 'admin.php?page=lt-wc' ) ) . '">' . esc_html__( 'Settings', 'lt-wc' ) . '</a>',
		);
		return array_merge( $plugin_links, $links );
	}
}

/**
 * Get main plugin instance.
 *
 * @return LT_WC
 */
function lt_wc() {
	return LT_WC::instance();
}

// Initialize plugin.
lt_wc();

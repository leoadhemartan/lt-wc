<?php
/**
 * LT WC Admin Settings
 *
 * @package LT_WC
 * @since 0.1
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * LT WC Admin Settings Class.
 */
class LT_WC_Admin_Settings {

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_admin_menu' ), 56 );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
	}

	/**
	 * Add admin menu.
	 */
	public function add_admin_menu() {
		add_submenu_page(
			'woocommerce',
			__( 'LT WC', 'lt-wc' ),
			__( 'LT WC', 'lt-wc' ),
			'manage_woocommerce',
			'lt-wc',
			array( $this, 'render_admin_page' )
		);
	}

	/**
	 * Register settings.
	 */
	public function register_settings() {
		register_setting( 'lt_wc_options', 'lt_wc_conditional_fees' );
	}

	/**
	 * Render admin page.
	 */
	public function render_admin_page() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'lt-wc' ) );
		}

		// Save settings if form submitted.
		if ( isset( $_POST['lt_wc_save_settings'] ) && check_admin_referer( 'lt_wc_save_settings', 'lt_wc_nonce' ) ) {
			$this->save_conditional_fees();
			$this->save_remove_add_to_cart_settings();
			echo '<div class="updated notice is-dismissible"><p>' . esc_html__( 'Settings saved.', 'lt-wc' ) . '</p></div>';
		}

		$fees = get_option( 'lt_wc_conditional_fees', array() );
		$payment_gateways = $this->get_payment_gateways();
		$remove_atc_options = get_option( 'lt_wc_remove_add_to_cart_options', array() );
		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
			
			<form method="post" action="">
				<?php wp_nonce_field( 'lt_wc_save_settings', 'lt_wc_nonce' ); ?>
				
				<!-- Remove Add to Cart Settings -->
				<h2><?php esc_html_e( 'Remove Add to Cart Buttons', 'lt-wc' ); ?></h2>
				<p class="description">
					<?php esc_html_e( 'Control where "Add to Cart" buttons appear in your WooCommerce store.', 'lt-wc' ); ?>
				</p>

				<table class="form-table" role="presentation">
					<tbody>
						<tr>
							<th scope="row">
								<label for="lt_wc_remove_shop_archive">
									<?php esc_html_e( 'Shop & Archive Pages', 'lt-wc' ); ?>
								</label>
							</th>
							<td>
								<fieldset>
									<label>
										<input type="checkbox" name="lt_wc_remove_shop_archive" id="lt_wc_remove_shop_archive" value="yes" <?php checked( isset( $remove_atc_options['remove_shop_archive'] ) && 'yes' === $remove_atc_options['remove_shop_archive'] ); ?> />
										<?php esc_html_e( 'Remove "Add to Cart" buttons from shop and archive pages', 'lt-wc' ); ?>
									</label>
									<p class="description">
										<?php esc_html_e( 'When enabled, the "Add to Cart" button will be hidden on the main shop page and all product archive pages.', 'lt-wc' ); ?>
									</p>
								</fieldset>
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="lt_wc_remove_category_tag">
									<?php esc_html_e( 'Category & Tag Pages', 'lt-wc' ); ?>
								</label>
							</th>
							<td>
								<fieldset>
									<label>
										<input type="checkbox" name="lt_wc_remove_category_tag" id="lt_wc_remove_category_tag" value="yes" <?php checked( isset( $remove_atc_options['remove_category_tag'] ) && 'yes' === $remove_atc_options['remove_category_tag'] ); ?> />
										<?php esc_html_e( 'Remove "Add to Cart" buttons from category and tag pages', 'lt-wc' ); ?>
									</label>
									<p class="description">
										<?php esc_html_e( 'When enabled, the "Add to Cart" button will be hidden on product category and tag archive pages.', 'lt-wc' ); ?>
									</p>
								</fieldset>
							</td>
						</tr>
					</tbody>
				</table>

				<hr style="margin: 30px 0;">

				<!-- Conditional Fees Settings -->
				<h2><?php esc_html_e( 'Conditional Fees', 'lt-wc' ); ?></h2>
				<p class="description">
					<?php esc_html_e( 'Configure conditional fees based on payment methods. These fees will be automatically applied at checkout when customers select specific payment methods.', 'lt-wc' ); ?>
				</p>

				<table class="widefat wc_input_table sortable lt-wc-fees-table" style="margin-top: 20px;">
					<thead>
						<tr>
							<th class="sort" style="width: 30px;">&nbsp;</th>
							<th style="width: 80px;"><?php esc_html_e( 'Enabled', 'lt-wc' ); ?></th>
							<th><?php esc_html_e( 'Fee Name', 'lt-wc' ); ?></th>
							<th style="width: 120px;"><?php esc_html_e( 'Type', 'lt-wc' ); ?></th>
							<th style="width: 100px;"><?php esc_html_e( 'Amount', 'lt-wc' ); ?></th>
							<th><?php esc_html_e( 'Payment Methods', 'lt-wc' ); ?></th>
							<th style="width: 80px;"><?php esc_html_e( 'Taxable', 'lt-wc' ); ?></th>
							<th style="width: 80px;">&nbsp;</th>
						</tr>
					</thead>
					<tbody class="lt-wc-fees-tbody">
						<?php
						if ( ! empty( $fees ) ) {
							foreach ( $fees as $i => $fee ) {
								?>
								<tr class="fee-row">
									<td class="sort">
										<span class="dashicons dashicons-menu" style="color: #999; cursor: move;"></span>
									</td>
									<td style="text-align: center;">
										<input type="checkbox" name="lt_wc_fee_enabled[<?php echo esc_attr( $i ); ?>]" value="yes" <?php checked( isset( $fee['enabled'] ) && 'yes' === $fee['enabled'] ); ?> />
									</td>
									<td>
										<input type="text" name="lt_wc_fee_name[<?php echo esc_attr( $i ); ?>]" value="<?php echo esc_attr( $fee['name'] ?? '' ); ?>" placeholder="<?php esc_attr_e( 'Fee Name', 'lt-wc' ); ?>" class="regular-text" style="width: 100%;" />
									</td>
									<td>
										<select name="lt_wc_fee_type[<?php echo esc_attr( $i ); ?>]" style="width: 100%;">
											<option value="fixed" <?php selected( $fee['type'] ?? 'fixed', 'fixed' ); ?>><?php esc_html_e( 'Fixed', 'lt-wc' ); ?></option>
											<option value="percentage" <?php selected( $fee['type'] ?? 'fixed', 'percentage' ); ?>><?php esc_html_e( 'Percentage', 'lt-wc' ); ?></option>
										</select>
									</td>
									<td>
										<input type="text" name="lt_wc_fee_amount[<?php echo esc_attr( $i ); ?>]" value="<?php echo esc_attr( $fee['amount'] ?? '' ); ?>" placeholder="0.00" class="small-text" style="width: 100%;" />
									</td>
									<td>
										<select name="lt_wc_fee_payment_methods[<?php echo esc_attr( $i ); ?>][]" multiple="multiple" style="width: 100%; min-height: 80px;">
											<?php
											foreach ( $payment_gateways as $gateway_id => $gateway_title ) {
												$selected = isset( $fee['payment_methods'] ) && in_array( $gateway_id, $fee['payment_methods'], true );
												?>
												<option value="<?php echo esc_attr( $gateway_id ); ?>" <?php selected( $selected, true ); ?>><?php echo esc_html( $gateway_title ); ?></option>
												<?php
											}
											?>
										</select>
									</td>
									<td style="text-align: center;">
										<input type="checkbox" name="lt_wc_fee_taxable[<?php echo esc_attr( $i ); ?>]" value="yes" <?php checked( isset( $fee['taxable'] ) && 'yes' === $fee['taxable'] ); ?> />
									</td>
									<td>
										<button type="button" class="button lt-wc-remove-fee"><?php esc_html_e( 'Remove', 'lt-wc' ); ?></button>
									</td>
								</tr>
								<?php
							}
						}
						?>
					</tbody>
					<tfoot>
						<tr>
							<th colspan="8" style="text-align: left; padding: 15px 10px;">
								<button type="button" class="button button-secondary lt-wc-add-fee">
									<span class="dashicons dashicons-plus-alt" style="vertical-align: middle; margin-top: 3px;"></span>
									<?php esc_html_e( 'Add Fee', 'lt-wc' ); ?>
								</button>
								<span class="description" style="margin-left: 10px;">
									<?php esc_html_e( 'Hold Ctrl (Cmd on Mac) to select multiple payment methods.', 'lt-wc' ); ?>
								</span>
							</th>
						</tr>
					</tfoot>
				</table>

				<p class="submit">
					<button type="submit" name="lt_wc_save_settings" class="button button-primary">
						<?php esc_html_e( 'Save Changes', 'lt-wc' ); ?>
					</button>
				</p>
			</form>

			<!-- Template row for adding new fees -->
			<script type="text/html" id="lt-wc-fee-row-template">
				<tr class="fee-row">
					<td class="sort">
						<span class="dashicons dashicons-menu" style="color: #999; cursor: move;"></span>
					</td>
					<td style="text-align: center;">
						<input type="checkbox" name="lt_wc_fee_enabled[{{index}}]" value="yes" checked />
					</td>
					<td>
						<input type="text" name="lt_wc_fee_name[{{index}}]" value="" placeholder="<?php esc_attr_e( 'Fee Name', 'lt-wc' ); ?>" class="regular-text" style="width: 100%;" />
					</td>
					<td>
						<select name="lt_wc_fee_type[{{index}}]" style="width: 100%;">
							<option value="fixed"><?php esc_html_e( 'Fixed', 'lt-wc' ); ?></option>
							<option value="percentage"><?php esc_html_e( 'Percentage', 'lt-wc' ); ?></option>
						</select>
					</td>
					<td>
						<input type="text" name="lt_wc_fee_amount[{{index}}]" value="" placeholder="0.00" class="small-text" style="width: 100%;" />
					</td>
					<td>
						<select name="lt_wc_fee_payment_methods[{{index}}][]" multiple="multiple" style="width: 100%; min-height: 80px;">
							<?php
							foreach ( $payment_gateways as $gateway_id => $gateway_title ) {
								?>
								<option value="<?php echo esc_attr( $gateway_id ); ?>"><?php echo esc_html( $gateway_title ); ?></option>
								<?php
							}
							?>
						</select>
					</td>
					<td style="text-align: center;">
						<input type="checkbox" name="lt_wc_fee_taxable[{{index}}]" value="yes" />
					</td>
					<td>
						<button type="button" class="button lt-wc-remove-fee"><?php esc_html_e( 'Remove', 'lt-wc' ); ?></button>
					</td>
				</tr>
			</script>

			<style>
				.lt-wc-fees-table {
					border-collapse: collapse;
				}
				.lt-wc-fees-table th,
				.lt-wc-fees-table td {
					padding: 10px;
					vertical-align: middle;
				}
				.lt-wc-fees-table thead th {
					background: #f9f9f9;
					font-weight: 600;
				}
				.fee-row {
					background: #fff;
				}
				.fee-row:nth-child(even) {
					background: #f9f9f9;
				}
				.fee-row:hover {
					background: #f5f5f5;
				}
			</style>

			<script>
				jQuery(document).ready(function($) {
					var feeIndex = $('.fee-row').length;

					// Add fee row
					$('.lt-wc-add-fee').on('click', function() {
						var template = $('#lt-wc-fee-row-template').html();
						template = template.replace(/{{index}}/g, feeIndex);
						$('.lt-wc-fees-tbody').append(template);
						feeIndex++;
					});

					// Remove fee row
					$(document).on('click', '.lt-wc-remove-fee', function() {
						if (confirm('<?php echo esc_js( __( 'Are you sure you want to remove this fee?', 'lt-wc' ) ); ?>')) {
							$(this).closest('tr').remove();
						}
					});

					// Make rows sortable
					if ($.fn.sortable) {
						$('.lt-wc-fees-tbody').sortable({
							items: 'tr',
							cursor: 'move',
							axis: 'y',
							handle: '.sort',
							scrollSensitivity: 40
						});
					}
				});
			</script>
		</div>
		<?php
	}

	/**
	 * Get all payment gateways.
	 *
	 * @return array
	 */
	private function get_payment_gateways() {
		$gateways         = WC()->payment_gateways->payment_gateways();
		$gateway_options  = array();

		foreach ( $gateways as $gateway ) {
			if ( 'yes' === $gateway->enabled ) {
				$gateway_options[ $gateway->id ] = $gateway->get_title();
			}
		}

		return $gateway_options;
	}

	/**
	 * Save conditional fees.
	 */
	private function save_conditional_fees() {
		if ( ! isset( $_POST['lt_wc_fee_name'] ) ) {
			update_option( 'lt_wc_conditional_fees', array() );
			return;
		}

		$fees       = array();
		$fee_names  = isset( $_POST['lt_wc_fee_name'] ) ? wp_unslash( $_POST['lt_wc_fee_name'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$fee_types  = isset( $_POST['lt_wc_fee_type'] ) ? wp_unslash( $_POST['lt_wc_fee_type'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$fee_amounts = isset( $_POST['lt_wc_fee_amount'] ) ? wp_unslash( $_POST['lt_wc_fee_amount'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$fee_payment_methods = isset( $_POST['lt_wc_fee_payment_methods'] ) ? wp_unslash( $_POST['lt_wc_fee_payment_methods'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$fee_taxable = isset( $_POST['lt_wc_fee_taxable'] ) ? wp_unslash( $_POST['lt_wc_fee_taxable'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$fee_enabled = isset( $_POST['lt_wc_fee_enabled'] ) ? wp_unslash( $_POST['lt_wc_fee_enabled'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

		foreach ( $fee_names as $i => $name ) {
			if ( empty( $name ) ) {
				continue;
			}

			$fees[] = array(
				'enabled'         => isset( $fee_enabled[ $i ] ) ? 'yes' : 'no',
				'name'            => sanitize_text_field( $name ),
				'type'            => isset( $fee_types[ $i ] ) ? sanitize_text_field( $fee_types[ $i ] ) : 'fixed',
				'amount'          => isset( $fee_amounts[ $i ] ) ? sanitize_text_field( $fee_amounts[ $i ] ) : '0',
				'payment_methods' => isset( $fee_payment_methods[ $i ] ) ? array_map( 'sanitize_text_field', $fee_payment_methods[ $i ] ) : array(),
				'taxable'         => isset( $fee_taxable[ $i ] ) ? 'yes' : 'no',
			);
		}

		update_option( 'lt_wc_conditional_fees', $fees );
	}

	/**
	 * Save remove add to cart settings.
	 */
	private function save_remove_add_to_cart_settings() {
		$options = array(
			'remove_shop_archive' => isset( $_POST['lt_wc_remove_shop_archive'] ) ? 'yes' : 'no',
			'remove_category_tag' => isset( $_POST['lt_wc_remove_category_tag'] ) ? 'yes' : 'no',
		);

		update_option( 'lt_wc_remove_add_to_cart_options', $options );
	}
}

return new LT_WC_Admin_Settings();

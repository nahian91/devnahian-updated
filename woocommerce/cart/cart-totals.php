<?php
/**
 * Cart totals
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 2.3.6
 */

defined( 'ABSPATH' ) || exit;

?>

<style>
	/* ==========================================================================
	   DNTH WOOCOMMERCE CART TOTALS STYLES (LIGHT DEFAULT + DARK THEME, ZERO SHADOWS)
	   ========================================================================== */
	.dnth-cart-totals-card {
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 18px;
		padding: 26px;
		color: var(--dnth-text-body, #475569);
	}

	.dnth-cart-totals-heading {
		font-size: 18px;
		font-weight: 800;
		letter-spacing: -0.3px;
		margin: 0 0 18px;
		padding-bottom: 12px;
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
		color: var(--dnth-text-heading, #0f172a);
	}

	.dnth-cart-totals-card table.shop_table {
		width: 100%;
		border-collapse: collapse;
		margin: 0 0 22px;
		border: none;
		background: transparent;
	}

	.dnth-cart-totals-card table.shop_table tr {
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
	}

	.dnth-cart-totals-card table.shop_table tr:last-child {
		border-bottom: none;
	}

	.dnth-cart-totals-card table.shop_table th,
	.dnth-cart-totals-card table.shop_table td {
		padding: 12px 0;
		border: none;
		background: transparent;
		font-size: 14px;
		line-height: 1.5;
		vertical-align: middle;
	}

	.dnth-cart-totals-card table.shop_table th {
		color: var(--dnth-text-muted, #64748b);
		font-weight: 600;
		text-align: left;
		padding-right: 12px;
	}

	.dnth-cart-totals-card table.shop_table td {
		color: var(--dnth-text-heading, #0f172a);
		font-family: 'JetBrains Mono', monospace;
		font-size: 13.5px;
		font-weight: 700;
		text-align: right;
	}

	.dnth-cart-totals-card table.shop_table tr.cart-subtotal th {
		color: var(--dnth-text-heading, #0f172a);
		font-weight: 700;
	}

	.dnth-cart-totals-card table.shop_table tr.cart-discount td,
	.dnth-cart-totals-card table.shop_table tr.cart-discount a {
		color: #059669;
	}

	[data-dnth-theme="dark"] .dnth-cart-totals-card table.shop_table tr.cart-discount td,
	[data-dnth-theme="dark"] .dnth-cart-totals-card table.shop_table tr.cart-discount a {
		color: #34d399;
	}

	.dnth-cart-totals-card table.shop_table tr.shipping td,
	.dnth-cart-totals-card table.shop_table tr.shipping ul,
	.dnth-cart-totals-card table.shop_table tr.shipping label {
		font-family: inherit;
		font-size: 13px;
		font-weight: 500;
		color: var(--dnth-text-body, #475569);
	}

	.dnth-cart-totals-card table.shop_table tr.shipping ul {
		list-style: none;
		margin: 0;
		padding: 0;
	}

	.dnth-cart-totals-card table.shop_table tr.order-total {
		border-top: 2px solid var(--dnth-border-strong, #cbd5e1);
		border-bottom: none;
	}

	[data-dnth-theme="dark"] .dnth-cart-totals-card table.shop_table tr.order-total {
		border-top-color: rgba(255, 255, 255, 0.16);
	}

	.dnth-cart-totals-card table.shop_table tr.order-total th,
	.dnth-cart-totals-card table.shop_table tr.order-total td {
		padding-top: 16px;
		padding-bottom: 4px;
		font-size: 16px;
		font-weight: 800;
		color: var(--dnth-text-heading, #0f172a);
	}

	.dnth-cart-totals-card table.shop_table tr.order-total td .amount {
		color: var(--dnth-primary-dark, #0284c7);
	}

	[data-dnth-theme="dark"] .dnth-cart-totals-card table.shop_table tr.order-total td .amount {
		color: #38bdf8;
	}

	.dnth-cart-totals-card .wc-proceed-to-checkout {
		margin-top: 6px;
	}

	.dnth-cart-totals-card .wc-proceed-to-checkout a.checkout-button,
	.dnth-cart-totals-card .wc-proceed-to-checkout .button {
		display: flex;
		align-items: center;
		justify-content: center;
		width: 100%;
		min-height: 46px;
		padding: 12px 20px;
		border-radius: 12px;
		background: linear-gradient(135deg, #0ea5e9, #3b82f6);
		color: #ffffff !important;
		font-size: 14.5px;
		font-weight: 700;
		text-decoration: none;
		border: 1px solid transparent;
		transition: all 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-cart-totals-card .wc-proceed-to-checkout a.checkout-button:hover,
	.dnth-cart-totals-card .wc-proceed-to-checkout .button:hover {
		background: linear-gradient(135deg, #0284c7, #2563eb);
		color: #ffffff !important;
		transform: translateY(-1px);
	}

	@media (max-width: 600px) {
		.dnth-cart-totals-card {
			padding: 20px 18px;
		}
	}
</style>

<!-- Cart Total -->
<div class="dnth-cart-totals-card cart_totals <?php echo ( WC()->customer->has_calculated_shipping() ) ? 'calculated_shipping' : ''; ?>">

	<h2 class="dnth-cart-totals-heading"><?php esc_html_e( 'Cart totals', 'devnahian' ); ?></h2>

	<?php do_action( 'woocommerce_before_cart_totals' ); ?>

	<!-- Shop Table -->
	<table cellspacing="0" class="shop_table shop_table_responsive">

		<!-- Subtotal -->
		<tr class="cart-subtotal">
			<th><?php esc_html_e( 'Subtotal', 'devnahian' ); ?></th>
			<td data-title="<?php esc_attr_e( 'Subtotal', 'devnahian' ); ?>"><?php wc_cart_totals_subtotal_html(); ?></td>
		</tr>
		<!-- Subtotal /-->

		<!-- Coupon -->
		<?php foreach ( WC()->cart->get_coupons() as $code => $coupon ) : ?>
			<tr class="cart-discount coupon-<?php echo esc_attr( sanitize_title( $code ) ); ?>">
				<th><?php wc_cart_totals_coupon_label( $coupon ); ?></th>
				<td data-title="<?php echo esc_attr( wc_cart_totals_coupon_label( $coupon, false ) ); ?>"><?php wc_cart_totals_coupon_html( $coupon ); ?></td>
			</tr>
		<?php endforeach; ?>
		<!-- Coupon /-->

		<!-- Shipping -->
		<?php if ( WC()->cart->needs_shipping() && WC()->cart->show_shipping() ) : ?>

			<?php do_action( 'woocommerce_cart_totals_before_shipping' ); ?>

			<?php wc_cart_totals_shipping_html(); ?>

			<?php do_action( 'woocommerce_cart_totals_after_shipping' ); ?>

		<?php elseif ( WC()->cart->needs_shipping() && 'yes' === get_option( 'woocommerce_enable_shipping_calc' ) ) : ?>

			<tr class="shipping">
				<th><?php esc_html_e( 'Shipping', 'devnahian' ); ?></th>
				<td data-title="<?php esc_attr_e( 'Shipping', 'devnahian' ); ?>"><?php woocommerce_shipping_calculator(); ?></td>
			</tr>

		<?php endif; ?>
		<!-- Shipping /-->

		<!-- Fee -->
		<?php foreach ( WC()->cart->get_fees() as $fee ) : ?>
			<tr class="fee">
				<th><?php echo esc_html( $fee->name ); ?></th>
				<td data-title="<?php echo esc_attr( $fee->name ); ?>"><?php wc_cart_totals_fee_html( $fee ); ?></td>
			</tr>
		<?php endforeach; ?>
		<!-- Fee /-->

		<!-- Price Including Tax -->
		<?php
		if ( wc_tax_enabled() && ! WC()->cart->display_prices_including_tax() ) {
			$taxable_address = WC()->customer->get_taxable_address();
			$estimated_text  = '';

			if ( WC()->customer->is_customer_outside_base() && ! WC()->customer->has_calculated_shipping() ) {
				/* translators: %s location. */
				$estimated_text = sprintf( ' <small>' . esc_html__( '(estimated for %s)', 'devnahian' ) . '</small>', WC()->countries->estimated_for_prefix( $taxable_address[0] ) . WC()->countries->countries[ $taxable_address[0] ] );
			}

			if ( 'itemized' === get_option( 'woocommerce_tax_total_display' ) ) {
				foreach ( WC()->cart->get_tax_totals() as $code => $tax ) { // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
					?>
					<tr class="tax-rate tax-rate-<?php echo esc_attr( sanitize_title( $code ) ); ?>">
						<th><?php echo esc_html( $tax->label ) . $estimated_text; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></th>
						<td data-title="<?php echo esc_attr( $tax->label ); ?>"><?php echo wp_kses_post( $tax->formatted_amount ); ?></td>
					</tr>
					<?php
				}
			} else {
				?>
				<tr class="tax-total">
					<th><?php echo esc_html( WC()->countries->tax_or_vat() ) . $estimated_text; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></th>
					<td data-title="<?php echo esc_attr( WC()->countries->tax_or_vat() ); ?>"><?php wc_cart_totals_taxes_total_html(); ?></td>
				</tr>
				<?php
			}
		}
		?>
		<!-- Price Including Tax /-->

		<!-- Order Total -->
		<?php do_action( 'woocommerce_cart_totals_before_order_total' ); ?>
		<tr class="order-total">
			<th><?php esc_html_e( 'Total', 'devnahian' ); ?></th>
			<td data-title="<?php esc_attr_e( 'Total', 'devnahian' ); ?>"><?php wc_cart_totals_order_total_html(); ?></td>
		</tr>
		<?php do_action( 'woocommerce_cart_totals_after_order_total' ); ?>
		<!-- Order Total /-->

	</table>
	<!-- Shop Table /-->

	<div class="wc-proceed-to-checkout">
		<?php do_action( 'woocommerce_proceed_to_checkout' ); ?>
	</div>

	<?php do_action( 'woocommerce_after_cart_totals' ); ?>

</div>
<!-- Cart Total /-->
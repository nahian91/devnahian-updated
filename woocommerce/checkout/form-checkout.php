<?php
/**
 * Checkout Form
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.5.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$order_button_text = __( 'Complete Payment', 'devnahian' );
?>

<style>
	/* ==========================================================================
	   DNTH WOOCOMMERCE CHECKOUT STYLES (LIGHT DEFAULT + DARK THEME, ZERO SHADOWS)
	   ========================================================================== */
	.dnth-checkout-hero {
		position: relative;
		background: var(--dnth-bg-surface, #ffffff);
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
		padding: 46px 0 38px;
		text-align: center;
	}

	[data-dnth-theme="dark"] .dnth-checkout-hero {
		background: linear-gradient(180deg, #0b1120 0%, #050811 100%);
	}

	.dnth-checkout-breadcrumb {
		display: inline-flex;
		align-items: center;
		justify-content: center;
		flex-wrap: wrap;
		gap: 8px;
		padding: 6px 14px;
		border-radius: 999px;
		background: var(--dnth-bg-subtle, #f1f5f9);
		border: 1px solid var(--dnth-border, #e2e8f0);
		font-size: 12.5px;
		font-weight: 600;
		color: var(--dnth-text-muted, #64748b);
		margin-bottom: 12px;
	}

	.dnth-checkout-breadcrumb a {
		display: inline-flex;
		align-items: center;
		gap: 5px;
		color: var(--dnth-primary-dark, #0284c7);
		text-decoration: none;
	}

	.dnth-checkout-breadcrumb a:hover {
		color: var(--dnth-text-heading, #0f172a);
	}

	.dnth-checkout-hero h1 {
		margin: 0;
		font-size: clamp(28px, 4vw, 40px);
		font-weight: 800;
		letter-spacing: -0.8px;
		line-height: 1.15;
		color: var(--dnth-text-heading, #0f172a);
	}

	.dnth-checkout-section {
		padding: 56px 0 88px;
	}

	.dnth-checkout-notices {
		margin-bottom: 24px;
	}

	.dnth-checkout-layout {
		display: grid;
		grid-template-columns: minmax(0, 1fr) 410px;
		gap: 32px;
		align-items: start;
	}

	.dnth-checkout-panel {
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 18px;
		padding: 26px 28px;
	}

	.dnth-checkout-panel h3,
	.dnth-checkout-summary-card h2 {
		font-size: 18px;
		font-weight: 800;
		letter-spacing: -0.3px;
		margin: 0 0 18px;
		padding-bottom: 12px;
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
		color: var(--dnth-text-heading, #0f172a);
	}

	.dnth-checkout-panel .form-row label,
	.dnth-checkout-summary-card label {
		display: block;
		font-size: 13px;
		font-weight: 600;
		color: var(--dnth-text-heading, #0f172a);
		margin-bottom: 6px;
	}

	.dnth-checkout-panel input.input-text,
	.dnth-checkout-panel textarea.input-text,
	.dnth-checkout-panel select.select,
	.dnth-checkout-panel .select2-container--default .select2-selection--single {
		width: 100%;
		min-height: 42px;
		padding: 9px 13px;
		border-radius: 10px;
		background: var(--dnth-bg-subtle, #f1f5f9);
		border: 1px solid var(--dnth-border-strong, #cbd5e1);
		color: var(--dnth-text-heading, #0f172a);
		font-family: inherit;
		font-size: 14px;
		transition: border-color 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-checkout-panel input.input-text:focus,
	.dnth-checkout-panel textarea.input-text:focus,
	.dnth-checkout-panel select.select:focus {
		outline: none;
		border-color: var(--dnth-primary, #0ea5e9);
		background: var(--dnth-bg-surface, #ffffff);
	}

	.dnth-checkout-sidebar {
		position: sticky;
		top: 96px;
	}

	.dnth-checkout-summary-card {
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 18px;
		padding: 26px;
		color: var(--dnth-text-body, #475569);
	}

	.dnth-checkout-summary-card table.shop_table {
		width: 100%;
		border-collapse: collapse;
		margin: 0 0 20px;
		background: transparent;
		border: none;
	}

	.dnth-checkout-summary-card table.shop_table th,
	.dnth-checkout-summary-card table.shop_table td {
		padding: 11px 0;
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
		font-size: 13.5px;
		background: transparent;
	}

	.dnth-checkout-summary-card table.shop_table th {
		color: var(--dnth-text-muted, #64748b);
		font-weight: 600;
		text-align: left;
	}

	.dnth-checkout-summary-card table.shop_table td {
		color: var(--dnth-text-heading, #0f172a);
		font-family: 'JetBrains Mono', monospace;
		font-weight: 700;
		text-align: right;
	}

	.dnth-checkout-summary-card table.shop_table tr.order-total th,
	.dnth-checkout-summary-card table.shop_table tr.order-total td {
		padding-top: 15px;
		font-size: 15.5px;
		font-weight: 800;
		color: var(--dnth-text-heading, #0f172a);
		border-bottom: none;
	}

	.dnth-checkout-summary-card #payment {
		background: var(--dnth-bg-subtle, #f1f5f9);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 14px;
		padding: 16px;
	}

	.dnth-checkout-summary-card #payment ul.wc_payment_methods {
		list-style: none;
		margin: 0 0 16px;
		padding: 0;
	}

	.dnth-checkout-summary-card #payment .payment_box {
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 10px;
		padding: 12px 14px;
		margin: 8px 0 12px;
		font-size: 13px;
		color: var(--dnth-text-body, #475569);
	}

	.dnth-checkout-summary-card #place_order,
	.dnth-checkout-summary-card button.button.alt {
		display: flex;
		align-items: center;
		justify-content: center;
		width: 100%;
		min-height: 48px;
		padding: 12px 20px;
		border-radius: 12px;
		background: linear-gradient(135deg, #0ea5e9, #3b82f6);
		color: #ffffff !important;
		font-family: inherit;
		font-size: 14.5px;
		font-weight: 700;
		border: 1px solid transparent;
		cursor: pointer;
		transition: all 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-checkout-summary-card #place_order:hover,
	.dnth-checkout-summary-card button.button.alt:hover {
		background: linear-gradient(135deg, #0284c7, #2563eb);
		transform: translateY(-1px);
	}

	@media (max-width: 960px) {
		.dnth-checkout-layout {
			grid-template-columns: 1fr;
			gap: 28px;
		}
		.dnth-checkout-sidebar {
			position: static;
		}
	}

	@media (max-width: 600px) {
		.dnth-checkout-hero {
			padding: 36px 0 30px;
		}
		.dnth-checkout-section {
			padding: 40px 0 68px;
		}
		.dnth-checkout-panel,
		.dnth-checkout-summary-card {
			padding: 20px 18px;
		}
	}
</style>

<div class="dnth-checkout-hero">
	<div class="dnth-container">
		<nav class="dnth-checkout-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'devnahian' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
				<span><?php esc_html_e( 'Home', 'devnahian' ); ?></span>
			</a>
			<?php if ( function_exists( 'wc_get_cart_url' ) ) : ?>
				<span aria-hidden="true">/</span>
				<a href="<?php echo esc_url( wc_get_cart_url() ); ?>">
					<span><?php esc_html_e( 'Cart', 'devnahian' ); ?></span>
				</a>
			<?php endif; ?>
			<span aria-hidden="true">/</span>
			<span><?php esc_html_e( 'Checkout', 'devnahian' ); ?></span>
		</nav>
		<h1><?php esc_html_e( 'Checkout', 'devnahian' ); ?></h1>
	</div>
</div>

<section class="dnth-checkout-section checkout-area">
	<div class="dnth-container">
		<div class="dnth-checkout-notices">
			<?php
			do_action( 'woocommerce_before_checkout_form', $checkout );

			// If checkout registration is disabled and not logged in, the user cannot checkout.
			if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
				echo esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'You must be logged in to checkout.', 'devnahian' ) ) );
				echo '</div></div></section>';
				return;
			}
			?>
		</div>

		<form name="checkout" method="post" class="checkout woocommerce-checkout form-container" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data">
			<?php if ( $checkout->get_checkout_fields() ) : ?>
				<?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>

				<div class="dnth-checkout-layout">
					<div class="dnth-checkout-panel tutorstarter-checkout-container tutorstarter-cart-container">
						<div class="checkout-contents" id="customer_details">
							<div class="checkout-payment">
								<?php do_action( 'woocommerce_checkout_billing' ); ?>
								<?php do_action( 'woocommerce_checkout_shipping' ); ?>
							</div>
						</div>
					</div>

					<aside class="dnth-checkout-sidebar" aria-label="<?php esc_attr_e( 'Order Summary', 'devnahian' ); ?>">
						<div class="dnth-checkout-summary-card checkout-order-summary cart-collaterals">
							<h2 class="checkout-heading cart-page-heading"><?php esc_html_e( 'Summary', 'devnahian' ); ?></h2>

							<?php do_action( 'woocommerce_checkout_before_order_review_heading' ); ?>
							<?php do_action( 'woocommerce_checkout_before_order_review' ); ?>

							<div id="order_review" class="woocommerce-checkout-review-order">
								<?php do_action( 'woocommerce_checkout_order_review' ); ?>
							</div>

							<?php do_action( 'woocommerce_review_order_before_submit' ); ?>
							<?php do_action( 'woocommerce_checkout_after_order_review' ); ?>
							<?php do_action( 'woocommerce_review_order_after_submit' ); ?>
							<?php wp_nonce_field( 'woocommerce-process_checkout', 'woocommerce-process-checkout-nonce' ); ?>
						</div>
					</aside>
				</div>

				<?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>
			<?php endif; ?>
		</form>
	</div>
</section>

<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>
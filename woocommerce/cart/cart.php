<?php
/**
 * Cart Page
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 7.9.0
 */

defined( 'ABSPATH' ) || exit;
?>

<style>
	/* ==========================================================================
	   DNTH WOOCOMMERCE CART STYLES (LIGHT DEFAULT + DARK THEME, ZERO SHADOWS)
	   ========================================================================== */
	.dnth-cart-hero {
		position: relative;
		background: var(--dnth-bg-surface, #ffffff);
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
		padding: 46px 0 38px;
		text-align: center;
	}

	[data-dnth-theme="dark"] .dnth-cart-hero {
		background: linear-gradient(180deg, #0b1120 0%, #050811 100%);
	}

	.dnth-cart-breadcrumb {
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

	.dnth-cart-breadcrumb a {
		display: inline-flex;
		align-items: center;
		gap: 5px;
		color: var(--dnth-primary-dark, #0284c7);
		text-decoration: none;
	}

	.dnth-cart-breadcrumb a:hover {
		color: var(--dnth-text-heading, #0f172a);
	}

	.dnth-cart-hero h1 {
		margin: 0;
		font-size: clamp(28px, 4vw, 40px);
		font-weight: 800;
		letter-spacing: -0.8px;
		line-height: 1.15;
		color: var(--dnth-text-heading, #0f172a);
	}

	.dnth-cart-section {
		padding: 56px 0 88px;
	}

	.dnth-cart-layout {
		display: grid;
		grid-template-columns: minmax(0, 1fr) 380px;
		gap: 32px;
		align-items: start;
	}

	.dnth-cart-items-stack {
		display: flex;
		flex-direction: column;
		gap: 16px;
	}

	.dnth-cart-section .cart-contents-wrapper {
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 16px;
		padding: 20px;
		transition: border-color 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-cart-section .cart-contents-wrapper:hover {
		border-color: var(--dnth-primary, #0ea5e9);
	}

	.dnth-cart-section .cart-contents {
		display: flex;
		align-items: center;
		gap: 18px;
	}

	.dnth-cart-section .cart-product-image {
		width: 84px;
		height: 84px;
		border-radius: 12px;
		overflow: hidden;
		flex-shrink: 0;
		background: var(--dnth-bg-subtle, #f1f5f9);
		border: 1px solid var(--dnth-border, #e2e8f0);
	}

	.dnth-cart-section .cart-product-image img {
		width: 100%;
		height: 100%;
		object-fit: cover;
		display: block;
	}

	.dnth-cart-section .cart-product-title {
		flex: 1;
		min-width: 0;
		font-size: 16px;
		font-weight: 700;
		line-height: 1.4;
		color: var(--dnth-text-heading, #0f172a);
	}

	.dnth-cart-section .cart-product-title a {
		color: inherit;
		text-decoration: none;
		transition: color 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-cart-section .cart-product-title a:hover {
		color: var(--dnth-primary-dark, #0284c7);
	}

	.dnth-cart-section .cart-product-title dl.variation {
		margin: 6px 0 0;
		font-size: 12.5px;
		color: var(--dnth-text-muted, #64748b);
	}

	.dnth-cart-section .cart-product-title .backorder_notification {
		margin: 6px 0 0;
		font-size: 12.5px;
		font-weight: 600;
		color: #d97706;
	}

	.dnth-cart-section .cart-product-actions {
		display: flex;
		align-items: center;
		gap: 14px;
	}

	.dnth-cart-section .cart-product-price {
		font-family: 'JetBrains Mono', monospace;
		font-size: 15px;
		font-weight: 700;
		color: var(--dnth-text-heading, #0f172a);
		white-space: nowrap;
	}

	.dnth-cart-section .cart-product-remove a {
		display: inline-flex;
		align-items: center;
		justify-content: center;
		width: 34px;
		height: 34px;
		border-radius: 9px;
		background: rgba(239, 68, 68, 0.08);
		border: 1px solid rgba(239, 68, 68, 0.24);
		color: #dc2626;
		font-family: 'JetBrains Mono', monospace;
		font-size: 13px;
		font-weight: 700;
		text-decoration: none;
		transition: all 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	[data-dnth-theme="dark"] .dnth-cart-section .cart-product-remove a {
		background: rgba(239, 68, 68, 0.14);
		border-color: rgba(248, 113, 113, 0.32);
		color: #f87171;
	}

	.dnth-cart-section .cart-product-remove a:hover {
		background: #ef4444;
		border-color: #ef4444;
		color: #ffffff;
	}

	/* Cart Summary / Collaterals Card */
	.dnth-cart-section .cart-collaterals {
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 18px;
		padding: 26px;
	}

	.dnth-cart-section .cart_totals h2 {
		font-size: 18px;
		font-weight: 800;
		letter-spacing: -0.3px;
		margin: 0 0 18px;
		padding-bottom: 12px;
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
		color: var(--dnth-text-heading, #0f172a);
	}

	.dnth-cart-section .cart_totals table {
		width: 100%;
		border-collapse: collapse;
		margin-bottom: 20px;
	}

	.dnth-cart-section .cart_totals th,
	.dnth-cart-section .cart_totals td {
		padding: 11px 0;
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
		font-size: 14px;
		text-align: left;
	}

	.dnth-cart-section .cart_totals th {
		color: var(--dnth-text-muted, #64748b);
		font-weight: 600;
	}

	.dnth-cart-section .cart_totals td {
		color: var(--dnth-text-heading, #0f172a);
		font-family: 'JetBrains Mono', monospace;
		font-weight: 700;
		text-align: right;
	}

	.dnth-cart-section .wc-proceed-to-checkout a.checkout-button {
		display: flex;
		align-items: center;
		justify-content: center;
		width: 100%;
		min-height: 46px;
		padding: 12px 20px;
		border-radius: 12px;
		background: linear-gradient(135deg, #0ea5e9, #3b82f6);
		color: #ffffff;
		font-size: 14.5px;
		font-weight: 700;
		text-decoration: none;
		border: 1px solid transparent;
		transition: all 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-cart-section .wc-proceed-to-checkout a.checkout-button:hover {
		background: linear-gradient(135deg, #0284c7, #2563eb);
		color: #ffffff;
		transform: translateY(-1px);
	}

	@media (max-width: 960px) {
		.dnth-cart-layout {
			grid-template-columns: 1fr;
			gap: 28px;
		}
	}

	@media (max-width: 600px) {
		.dnth-cart-hero {
			padding: 36px 0 30px;
		}
		.dnth-cart-section {
			padding: 40px 0 68px;
		}
		.dnth-cart-section .cart-contents-wrapper {
			padding: 16px;
		}
		.dnth-cart-section .cart-contents {
			flex-wrap: wrap;
			gap: 14px;
		}
		.dnth-cart-section .cart-product-actions {
			width: 100%;
			justify-content: space-between;
			padding-top: 12px;
			border-top: 1px solid var(--dnth-border, #e2e8f0);
		}
		.dnth-cart-section .cart-collaterals {
			padding: 20px 18px;
		}
	}
</style>

<div class="dnth-cart-hero">
	<div class="dnth-container">
		<nav class="dnth-cart-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'devnahian' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
				<span><?php esc_html_e( 'Home', 'devnahian' ); ?></span>
			</a>
			<?php
			$shop_page_id = function_exists( 'wc_get_page_id' ) ? wc_get_page_id( 'shop' ) : 0;
			if ( $shop_page_id > 0 && 'publish' === get_post_status( $shop_page_id ) ) :
				?>
				<span aria-hidden="true">/</span>
				<a href="<?php echo esc_url( get_permalink( $shop_page_id ) ); ?>">
					<span><?php echo esc_html( get_the_title( $shop_page_id ) ); ?></span>
				</a>
			<?php endif; ?>
			<span aria-hidden="true">/</span>
			<span><?php esc_html_e( 'Cart', 'devnahian' ); ?></span>
		</nav>
		<h1><?php esc_html_e( 'Shopping Cart', 'devnahian' ); ?></h1>
	</div>
</div>

<?php do_action( 'woocommerce_before_cart' ); ?>

<section class="dnth-cart-section car-area">
	<div class="dnth-container">
		<div class="dnth-cart-layout">
			<div>
				<form class="woocommerce-cart-form form-container" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
					<?php do_action( 'woocommerce_before_cart_table' ); ?>

					<div class="dnth-cart-items-stack">
						<?php
						foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
							$_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
							$product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

							if ( $_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters( 'woocommerce_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
								$product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
								?>
								<!-- .cart-contents-wrapper -->
								<div class="cart-contents-wrapper">
									<?php do_action( 'woocommerce_before_cart_contents' ); ?>

									<div class="cart-contents">
										<!-- .cart-product-image -->
										<div class="cart-product-image">
											<?php
											$thumbnail = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image( 'cart-image-thumb' ), $cart_item, $cart_item_key );

											if ( ! $product_permalink ) {
												echo $thumbnail; // PHPCS: XSS ok.
											} else {
												printf( '<a href="%s">%s</a>', esc_url( $product_permalink ), $thumbnail ); // PHPCS: XSS ok.
											}
											?>
										</div>

										<!-- .cart-product-title -->
										<div class="cart-product-title">
											<?php
											if ( ! $product_permalink ) {
												echo wp_kses_post( apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key ) . '&nbsp;' );
											} else {
												echo wp_kses_post( apply_filters( 'woocommerce_cart_item_name', sprintf( '<a href="%s">%s</a>', esc_url( $product_permalink ), $_product->get_name() ), $cart_item, $cart_item_key ) );
											}

											do_action( 'woocommerce_after_cart_item_name', $cart_item, $cart_item_key );

											// Meta data.
											echo wc_get_formatted_cart_item_data( $cart_item ); // PHPCS: XSS ok.

											// Backorder notification.
											if ( $_product->backorders_require_notification() && $_product->is_on_backorder( $cart_item['quantity'] ) ) {
												echo wp_kses_post( apply_filters( 'woocommerce_cart_item_backorder_notification', '<p class="backorder_notification">' . esc_html__( 'Available on backorder', 'devnahian' ) . '</p>', $product_id ) );
											}
											?>
										</div>

										<!-- .cart-product-actions -->
										<div class="cart-product-actions">
											<!-- .cart-product-price -->
											<div class="cart-product-price">
												<?php
												echo apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key ); // PHPCS: XSS ok.
												?>
											</div>

											<!-- .cart-product-remove -->
											<div class="cart-product-remove">
												<?php
												echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
													'woocommerce_cart_item_remove_link',
													sprintf(
														'<a href="%s" aria-label="%s" data-product_id="%s" data-product_sku="%s">%s</a>',
														esc_url( wc_get_cart_remove_url( $cart_item_key ) ),
														esc_html__( 'Remove this item', 'devnahian' ),
														esc_attr( $product_id ),
														esc_attr( $_product->get_sku() ),
														esc_html__( 'X', 'devnahian' )
													),
													$cart_item_key
												);
												?>
											</div>
										</div>
									</div>
									<!-- .cart-contents -->

									<?php do_action( 'woocommerce_cart_contents' ); ?>
									<?php do_action( 'woocommerce_after_cart_contents' ); ?>
								</div>
								<!-- .cart-contents-wrapper -->
								<?php
							}
						}
						?>
					</div>

					<?php do_action( 'woocommerce_after_cart_table' ); ?>
				</form>

				<?php do_action( 'woocommerce_before_cart_collaterals' ); ?>
			</div>

			<aside class="dnth-cart-sidebar" aria-label="<?php esc_attr_e( 'Cart Summary', 'devnahian' ); ?>">
				<!-- .cart-collaterals -->
				<div class="cart-collaterals">
					<!-- .cart-summary -->
					<div class="cart-summary">
						<?php
						/**
						 * Cart collaterals hook.
						 *
						 * @hooked woocommerce_cross_sell_display
						 * @hooked woocommerce_cart_totals - 10
						 */
						do_action( 'woocommerce_cart_collaterals' );
						?>
					</div>
				</div>
			</aside>
		</div>
	</div>
</section>

<?php do_action( 'woocommerce_after_cart' ); ?>
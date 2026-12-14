<?php
/**
 * The sidebar containing the main widget area.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

if ( ! is_single() && ! is_active_sidebar( 'sidebar-1' ) ) {
	return;
}

$about_author_id = (int) get_post_field( 'post_author', get_queried_object_id() );
if ( $about_author_id <= 0 ) {
	$about_author_id = 1;
}
$about_designation = __( 'WordPress Full-Stack Developer', 'devnahian' );
$about_email       = get_theme_mod( 'dnth_contact_email', 'nahiansylhet@gmail.com' );
$about_phone       = get_theme_mod( 'dnth_contact_phone', '+880 1686-195607' );
$about_wp_org      = 'https://profiles.wordpress.org/nahian91/';
$about_wp_user     = 'profiles.wordpress.org/nahian91';

// ExonHost affiliate & 30% coupon settings.
$host_name        = get_theme_mod( 'dnth_host_partner_name', 'ExonHost' );
$host_tagline     = get_theme_mod( 'dnth_host_partner_tagline', 'Reliable high-speed hosting for WordPress & web apps.' );
$host_coupon_code = get_theme_mod( 'dnth_host_coupon_code', 'NAHIAN' );
$host_discount    = get_theme_mod( 'dnth_host_discount_label', '30% OFF' );
$host_aff_url     = get_theme_mod( 'dnth_host_affiliate_url', 'https://my.exonhost.com/affiliate?aff=4066' );
?>

<aside id="secondary" class="sidebar widget-area" aria-label="<?php esc_attr_e( 'Sidebar', 'devnahian' ); ?>">
	<div class="dnth-sidebar-inner">

		<?php if ( is_single() || is_home() ) : ?>

			<?php if ( is_single() ) : ?>
				<!-- Table of Contents Widget (Single Post Only, before About Me) -->
				<div id="dnth-toc-widget" class="dnth-widget-card" style="display:none;">
					<p class="dnth-widget-heading" style="margin-top:0;"><?php esc_html_e( 'Table of Contents', 'devnahian' ); ?></p>
					<nav id="dnth-toc-nav" aria-label="<?php esc_attr_e( 'Table of Contents', 'devnahian' ); ?>">
						<ul id="dnth-toc-list" style="list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:7px;"></ul>
					</nav>
				</div>
				<script>
					( function () {
						var widget = document.getElementById( 'dnth-toc-widget' );
						var list   = document.getElementById( 'dnth-toc-list' );
						var entry  = document.querySelector( '.entry-content, .post-content, article .dnth-single-article, main article' );

						if ( ! widget || ! list || ! entry ) {
							return;
						}

						var headings = entry.querySelectorAll( 'h2, h3' );
						if ( ! headings || headings.length < 1 ) {
							return;
						}

						var added = 0;
						headings.forEach( function ( heading, index ) {
							if ( heading.closest( '#secondary, #dnth-toc-widget' ) ) {
								return;
							}
							var text = ( heading.textContent || '' ).trim();
							if ( ! text ) {
								return;
							}

							if ( ! heading.id ) {
								var slug = text.toLowerCase()
									.replace( /[^\w\u0980-\u09FF\s-]/g, '' )
									.trim()
									.replace( /\s+/g, '-' )
									.replace( /-+/g, '-' );
								heading.id = ( slug || 'section' ) + '-' + ( index + 1 );
							}

							var li = document.createElement( 'li' );
							if ( 'H3' === heading.tagName ) {
								li.style.paddingLeft = '14px';
							}

							var a = document.createElement( 'a' );
							a.href = '#' + heading.id;
							a.textContent = text;
							a.style.display = 'block';
							a.style.fontSize = 'H3' === heading.tagName ? '12.5px' : '13px';
							a.style.fontWeight = 'H3' === heading.tagName ? '500' : '600';
							a.style.lineHeight = '1.4';
							a.style.color = '#334155';
							a.style.textDecoration = 'none';

							a.addEventListener( 'click', function ( e ) {
								e.preventDefault();
								var target = document.getElementById( heading.id );
								if ( target ) {
									target.scrollIntoView( { behavior: 'smooth', block: 'start' } );
								}
							} );

							li.appendChild( a );
							list.appendChild( li );
							added++;
						} );

						if ( added > 0 ) {
							widget.style.display = '';
						}
					} )();
				</script>
			<?php endif; ?>

			<!-- About Me Widget -->
			<div class="dnth-widget-card">
				<p class="dnth-widget-heading" style="margin-top:0;"><?php esc_html_e( 'About Me', 'devnahian' ); ?></p>
				<div class="dnth-about-card">
					<div class="dnth-about-profile">
						<div class="dnth-about-avatar">
							<?php echo wp_kses_post( get_avatar( $about_author_id, 64, '', __( 'Abdullah Nahian', 'devnahian' ), array( 'decoding' => 'async' ) ) ); ?>
						</div>
						<div class="dnth-about-identity">
							<strong class="dnth-about-name"><?php esc_html_e( 'Abdullah Nahian', 'devnahian' ); ?></strong>
							<span class="dnth-about-role"><?php echo esc_html( $about_designation ); ?></span>
						</div>
					</div>

					<ul class="dnth-about-contacts">
						<?php if ( '' !== trim( (string) $about_phone ) ) : ?>
							<li>
								<a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^+\d]/', '', (string) $about_phone ) ); ?>" class="dnth-about-contact-link">
									<svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
										<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
									</svg>
									<span><?php echo esc_html( $about_phone ); ?></span>
								</a>
							</li>
						<?php endif; ?>

						<?php if ( '' !== trim( (string) $about_email ) ) : ?>
							<li>
								<a href="<?php echo esc_url( 'mailto:' . sanitize_email( (string) $about_email ) ); ?>" class="dnth-about-contact-link">
									<svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
										<rect width="20" height="16" x="2" y="4" rx="2"/>
										<path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
									</svg>
									<span><?php echo esc_html( $about_email ); ?></span>
								</a>
							</li>
						<?php endif; ?>

						<?php if ( '' !== trim( $about_wp_org ) ) : ?>
							<li>
								<a href="<?php echo esc_url( $about_wp_org ); ?>" target="_blank" rel="noopener noreferrer me" class="dnth-about-contact-link">
									<svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
										<circle cx="12" cy="12" r="10"/>
										<path d="M4.93 19.07 9.5 7.5"/>
										<path d="m14.5 7.5 4.57 11.57"/>
										<path d="M12 12l-2.5 7.07"/>
										<path d="m12 12 2.5 7.07"/>
									</svg>
									<span><?php echo esc_html( $about_wp_user ); ?></span>
								</a>
							</li>
						<?php endif; ?>
					</ul>
				</div>
			</div>

			<!-- ExonHost Affiliate (30% Coupon) Widget -->
			<?php if ( '' !== trim( (string) $host_aff_url ) ) : ?>
				<div class="dnth-widget-card">
					<p class="dnth-widget-heading" style="margin-top:0;"><?php esc_html_e( 'Hosting Deal', 'devnahian' ); ?></p>
					<div class="dnth-host-promo-card" style="background:linear-gradient(145deg,#071324 0%,#0f2942 100%);color:#f8fafc;border-radius:12px;padding:16px;border:1px solid rgba(56,189,248,0.28);">
						<div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:8px;">
							<strong style="font-size:15px;color:#ffffff;"><?php echo esc_html( $host_name ); ?></strong>
							<span style="background:#10b981;color:#052e16;font-size:11px;font-weight:800;padding:3px 9px;border-radius:999px;"><?php echo esc_html( $host_discount ); ?></span>
						</div>
						<p style="margin:0 0 12px;font-size:12.5px;line-height:1.5;color:#cbd5e1;"><?php echo esc_html( $host_tagline ); ?></p>

						<?php if ( '' !== trim( (string) $host_coupon_code ) ) : ?>
							<div style="display:flex;align-items:center;justify-content:space-between;gap:8px;background:rgba(255,255,255,0.08);border:1px dashed rgba(125,211,252,0.55);border-radius:8px;padding:8px 10px;margin-bottom:12px;">
								<div>
									<span style="display:block;font-size:10px;text-transform:uppercase;letter-spacing:0.5px;color:#94a3b8;"><?php esc_html_e( 'Coupon Code', 'devnahian' ); ?></span>
									<code id="dnth-host-coupon-code" style="font-size:13px;font-weight:700;color:#7dd3fc;background:transparent;padding:0;"><?php echo esc_html( $host_coupon_code ); ?></code>
								</div>
								<button
									type="button"
									id="dnth-copy-host-coupon"
									data-coupon="<?php echo esc_attr( $host_coupon_code ); ?>"
									style="background:#38bdf8;color:#071324;border:0;border-radius:6px;padding:6px 10px;font-size:11.5px;font-weight:700;cursor:pointer;"
								>
									<?php esc_html_e( 'Copy', 'devnahian' ); ?>
								</button>
							</div>
						<?php endif; ?>

						<a
							href="<?php echo esc_url( $host_aff_url ); ?>"
							target="_blank"
							rel="nofollow sponsored noopener noreferrer"
							style="display:block;text-align:center;background:#0ea5e9;color:#ffffff;text-decoration:none;font-weight:700;font-size:13px;padding:9px 12px;border-radius:8px;"
						>
							<?php esc_html_e( 'Claim 30% Discount', 'devnahian' ); ?> &rarr;
						</a>
					</div>
				</div>
				<script>
					( function () {
						var btn = document.getElementById( 'dnth-copy-host-coupon' );
						if ( ! btn ) {
							return;
						}
						btn.addEventListener( 'click', function () {
							var code = btn.getAttribute( 'data-coupon' ) || '';
							if ( ! code ) {
								return;
							}
							var done = function () {
								var orig = btn.textContent;
								btn.textContent = '<?php echo esc_js( __( 'Copied!', 'devnahian' ) ); ?>';
								window.setTimeout( function () {
									btn.textContent = orig;
								}, 1600 );
							};
							if ( navigator.clipboard && navigator.clipboard.writeText ) {
								navigator.clipboard.writeText( code ).then( done ).catch( function () {} );
							}
						} );
					} )();
				</script>
			<?php endif; ?>

			<!-- Support Me Widget -->
			<div class="dnth-widget-card">
				<p class="dnth-widget-heading" style="margin-top:0;"><?php esc_html_e( 'Support Me', 'devnahian' ); ?></p>
				<div class="dnth-support-box">
					<p><?php esc_html_e( 'Enjoying the free tutorials and plugins? Consider buying me a coffee.', 'devnahian' ); ?></p>
					<a href="<?php echo esc_url( 'https://www.buymeacoffee.com/nahian' ); ?>" class="dnth-bmc-btn" target="_blank" rel="noopener noreferrer me">
						<span aria-hidden="true">☕</span>
						<span><?php esc_html_e( 'Buy Me a Coffee', 'devnahian' ); ?></span>
					</a>
				</div>
			</div>

			<!-- YouTube Channel Widget -->
			<div class="dnth-widget-card">
				<p class="dnth-widget-heading" style="margin-top:0;"><?php esc_html_e( 'Learn with Me', 'devnahian' ); ?></p>
				<a href="<?php echo esc_url( 'https://www.youtube.com/@codewithAbdullahNahian?sub_confirmation=1' ); ?>" class="dnth-yt-sub-btn" target="_blank" rel="noopener noreferrer me">
					<img src="<?php echo esc_url( 'https://upload.wikimedia.org/wikipedia/commons/0/09/YouTube_full-color_icon_%282017%29.svg' ); ?>" width="20" height="14" alt="<?php esc_attr_e( 'YouTube', 'devnahian' ); ?>" loading="lazy" decoding="async">
					<span><?php esc_html_e( 'Code with Abdullah Nahian', 'devnahian' ); ?></span>
				</a>
			</div>

			<!-- Categories Widget -->
			<nav class="dnth-widget-card" aria-label="<?php esc_attr_e( 'Categories', 'devnahian' ); ?>">
				<p class="dnth-widget-heading" style="margin-top:0;"><?php esc_html_e( 'Categories', 'devnahian' ); ?></p>
				<ul class="dnth-cat-list">
					<?php
					$categories = get_categories(
						array(
							'orderby'    => 'count',
							'order'      => 'DESC',
							'number'     => 5,
							'hide_empty' => true,
						)
					);
					if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) :
						foreach ( $categories as $cat ) :
							$cat_link = get_category_link( $cat->term_id );
							?>
							<li>
								<a href="<?php echo esc_url( $cat_link ); ?>" class="dnth-cat-link">
									<span><?php echo esc_html( $cat->name ); ?></span>
									<span class="dnth-cat-count">
										<?php
										printf(
											/* translators: %d: Number of posts in category. */
											esc_html( _n( '%d Post', '%d Posts', $cat->count, 'devnahian' ) ),
											absint( $cat->count )
										);
										?>
									</span>
								</a>
							</li>
							<?php
						endforeach;
					endif;
					?>
				</ul>
			</nav>

			<!-- Most Popular Posts Widget (Cached 1 Hour) -->
			<div class="dnth-widget-card">
				<p class="dnth-widget-heading" style="margin-top:0;"><?php esc_html_e( 'Most Popular Posts', 'devnahian' ); ?></p>
				<ul class="dnth-post-list">
					<?php
					$popular_items = get_transient( 'dnth_sidebar_popular_posts' );
					if ( false === $popular_items ) {
						$popular_items = array();
						$popular_posts = new WP_Query(
							array(
								'post_type'           => array( 'post', 'tutorial', 'themes' ),
								'post_status'         => 'publish',
								'posts_per_page'      => 5,
								'meta_key'            => 'post_views_count', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
								'orderby'             => 'meta_value_num',
								'order'               => 'DESC',
								'ignore_sticky_posts' => true,
								'no_found_rows'       => true,
							)
						);
						if ( $popular_posts->have_posts() ) {
							while ( $popular_posts->have_posts() ) {
								$popular_posts->the_post();
								$pid             = get_the_ID();
								$popular_items[] = array(
									'title' => get_the_title( $pid ),
									'url'   => get_permalink( $pid ),
									'thumb' => has_post_thumbnail( $pid ) ? (string) get_the_post_thumbnail_url( $pid, 'thumbnail' ) : '',
								);
							}
							wp_reset_postdata();
						}
						set_transient( 'dnth_sidebar_popular_posts', $popular_items, HOUR_IN_SECONDS );
					}

					if ( ! empty( $popular_items ) ) :
						foreach ( $popular_items as $p_item ) :
							?>
							<li class="dnth-post-item">
								<div class="dnth-post-thumb">
									<?php if ( ! empty( $p_item['thumb'] ) ) : ?>
										<a href="<?php echo esc_url( $p_item['url'] ); ?>" aria-label="<?php echo esc_attr( $p_item['title'] ); ?>">
											<img src="<?php echo esc_url( $p_item['thumb'] ); ?>" width="80" height="80" alt="<?php echo esc_attr( $p_item['title'] ); ?>" loading="lazy" decoding="async">
										</a>
									<?php else : ?>
										<a href="<?php echo esc_url( $p_item['url'] ); ?>" class="dnth-post-thumb-fallback" aria-label="<?php echo esc_attr( $p_item['title'] ); ?>">
											<span class="dnth-post-thumb-dots" aria-hidden="true">
												<span></span><span></span><span></span>
											</span>
											<span class="dnth-post-thumb-title"><?php echo esc_html( $p_item['title'] ); ?></span>
										</a>
									<?php endif; ?>
								</div>
								<div class="dnth-post-info">
									<p class="dnth-post-title"><a href="<?php echo esc_url( $p_item['url'] ); ?>"><?php echo esc_html( $p_item['title'] ); ?></a></p>
								</div>
							</li>
							<?php
						endforeach;
					endif;
					?>
				</ul>
			</div>

			<!-- Latest Updates Widget (Cached 1 Hour) -->
			<div class="dnth-widget-card">
				<p class="dnth-widget-heading" style="margin-top:0;"><?php esc_html_e( 'Latest Updates', 'devnahian' ); ?></p>
				<ul class="dnth-post-list">
					<?php
					$latest_items = get_transient( 'dnth_sidebar_latest_posts' );
					if ( false === $latest_items ) {
						$latest_items   = array();
						$latest_updates = new WP_Query(
							array(
								'post_type'           => 'post',
								'post_status'         => 'publish',
								'posts_per_page'      => 5,
								'orderby'             => 'date',
								'order'               => 'DESC',
								'ignore_sticky_posts' => true,
								'no_found_rows'       => true,
							)
						);
						if ( $latest_updates->have_posts() ) {
							while ( $latest_updates->have_posts() ) {
								$latest_updates->the_post();
								$pid            = get_the_ID();
								$latest_items[] = array(
									'title'    => get_the_title( $pid ),
									'url'      => get_permalink( $pid ),
									'thumb'    => has_post_thumbnail( $pid ) ? (string) get_the_post_thumbnail_url( $pid, 'thumbnail' ) : '',
									'date'     => get_the_date( '', $pid ),
									'date_iso' => get_the_date( 'c', $pid ),
								);
							}
							wp_reset_postdata();
						}
						set_transient( 'dnth_sidebar_latest_posts', $latest_items, HOUR_IN_SECONDS );
					}

					if ( ! empty( $latest_items ) ) :
						foreach ( $latest_items as $l_item ) :
							?>
							<li class="dnth-post-item">
								<div class="dnth-post-thumb">
									<?php if ( ! empty( $l_item['thumb'] ) ) : ?>
										<a href="<?php echo esc_url( $l_item['url'] ); ?>" aria-label="<?php echo esc_attr( $l_item['title'] ); ?>">
											<img src="<?php echo esc_url( $l_item['thumb'] ); ?>" width="80" height="80" alt="<?php echo esc_attr( $l_item['title'] ); ?>" loading="lazy" decoding="async">
										</a>
									<?php else : ?>
										<a href="<?php echo esc_url( $l_item['url'] ); ?>" class="dnth-post-thumb-fallback" aria-label="<?php echo esc_attr( $l_item['title'] ); ?>">
											<span class="dnth-post-thumb-dots" aria-hidden="true">
												<span></span><span></span><span></span>
											</span>
											<span class="dnth-post-thumb-title"><?php echo esc_html( $l_item['title'] ); ?></span>
										</a>
									<?php endif; ?>
								</div>
								<div class="dnth-post-info">
									<p class="dnth-post-title"><a href="<?php echo esc_url( $l_item['url'] ); ?>"><?php echo esc_html( $l_item['title'] ); ?></a></p>
									<span class="dnth-post-date">
										<svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
										<time datetime="<?php echo esc_attr( $l_item['date_iso'] ); ?>"><?php echo esc_html( $l_item['date'] ); ?></time>
									</span>
								</div>
							</li>
							<?php
						endforeach;
					endif;
					?>
				</ul>
			</div>

			<!-- Newsletter Subscription Widget (Bottom) -->
			<div class="dnth-widget-card">
				<p class="dnth-widget-heading" style="margin-top:0;"><?php esc_html_e( 'Newsletter', 'devnahian' ); ?></p>
				<div style="background:linear-gradient(145deg,#0f172a 0%,#1e293b 100%);color:#f8fafc;border-radius:12px;padding:16px;border:1px solid #334155;">
					<p style="margin:0 0 12px;font-size:13px;line-height:1.55;color:#cbd5e1;">
						<?php esc_html_e( 'Get weekly WordPress tutorials, free plugins, and code snippets straight to your inbox.', 'devnahian' ); ?>
					</p>
					<form id="dnth-sidebar-newsletter-form" novalidate style="display:flex;flex-direction:column;gap:9px;">
						<input
							type="hidden"
							name="nonce"
							value="<?php echo esc_attr( wp_create_nonce( 'dnth_newsletter_sub' ) ); ?>"
						>
						<label for="dnth-newsletter-email" class="screen-reader-text">
							<?php esc_html_e( 'Email address', 'devnahian' ); ?>
						</label>
						<input
							type="email"
							id="dnth-newsletter-email"
							name="subscriber_email"
							required
							placeholder="<?php esc_attr_e( 'you@example.com', 'devnahian' ); ?>"
							style="width:100%;padding:9px 12px;border-radius:8px;border:1px solid #475569;background:#0f172a;color:#f8fafc;font-size:13px;"
						>
						<button
							type="submit"
							id="dnth-newsletter-submit"
							style="width:100%;padding:9px 12px;border:0;border-radius:8px;background:#0ea5e9;color:#ffffff;font-size:13px;font-weight:700;cursor:pointer;"
						>
							<?php esc_html_e( 'Subscribe Free', 'devnahian' ); ?> &rarr;
						</button>
						<div id="dnth-newsletter-status" aria-live="polite" style="font-size:12px;font-weight:600;min-height:16px;"></div>
					</form>
				</div>
			</div>
			<script>
				( function () {
					var form = document.getElementById( 'dnth-sidebar-newsletter-form' );
					if ( ! form ) {
						return;
					}
					var ajaxUrl = <?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>;
					form.addEventListener( 'submit', function ( e ) {
						e.preventDefault();
						var btn    = document.getElementById( 'dnth-newsletter-submit' );
						var status = document.getElementById( 'dnth-newsletter-status' );
						var data   = new FormData( form );
						data.append( 'action', 'dnth_subscribe_newsletter' );

						if ( status ) {
							status.textContent = '';
						}
						if ( btn ) {
							btn.disabled = true;
						}

						fetch( ajaxUrl, {
							method: 'POST',
							credentials: 'same-origin',
							body: data
						} )
							.then( function ( r ) { return r.json(); } )
							.then( function ( res ) {
								if ( status ) {
									status.textContent = ( res && res.data && res.data.message ) ? res.data.message : '';
									status.style.color = ( res && res.success ) ? '#4ade80' : '#f87171';
								}
								if ( res && res.success ) {
									form.reset();
								}
							} )
							.catch( function () {
								if ( status ) {
									status.textContent = '<?php echo esc_js( __( 'Network error. Please try again.', 'devnahian' ) ); ?>';
									status.style.color = '#f87171';
								}
							} )
							.finally( function () {
								if ( btn ) {
									btn.disabled = false;
								}
							} );
					} );
				} )();
			</script>

		<?php endif; ?>

	</div>
</aside><!-- #secondary -->
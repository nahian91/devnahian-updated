<?php
/**
 * The template for displaying single theme items (HTML / WordPress, Free email delivery / Premium Buy Now, Gallery & Video Popups).
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'devnahian_handle_free_theme_email_delivery' ) ) {
	/**
	 * Handle AJAX request to send free theme download link to user's email.
	 */
	function devnahian_handle_free_theme_email_delivery() {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Verified right below.
		$post_id = isset( $_POST['post_id'] ) ? absint( wp_unslash( $_POST['post_id'] ) ) : 0;
		// phpcs:ignore WordPress.Security.NonceVerification.Missing
		$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';
		// phpcs:ignore WordPress.Security.NonceVerification.Missing
		$user_name = isset( $_POST['user_name'] ) ? sanitize_text_field( trim( wp_unslash( $_POST['user_name'] ) ) ) : '';
		// phpcs:ignore WordPress.Security.NonceVerification.Missing
		$user_email = isset( $_POST['user_email'] ) ? sanitize_email( trim( wp_unslash( $_POST['user_email'] ) ) ) : '';

		if ( ! $post_id || ! wp_verify_nonce( $nonce, 'dnth_free_theme_' . $post_id ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Security verification failed. Please refresh and try again.', 'devnahian' ) ), 403 );
		}

		if ( 'themes' !== get_post_type( $post_id ) || 'publish' !== get_post_status( $post_id ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Invalid theme item.', 'devnahian' ) ), 400 );
		}

		if ( '' === $user_name ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Please enter your name.', 'devnahian' ) ), 400 );
		}

		if ( '' === $user_email || ! is_email( $user_email ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Please enter a valid email address.', 'devnahian' ) ), 400 );
		}

		$free_link = (string) get_post_meta( $post_id, '_theme_free_link', true );
		if ( '' === trim( $free_link ) ) {
			$free_link = (string) get_post_meta( $post_id, '_theme_download_url', true );
		}

		if ( '' === trim( $free_link ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Download link is not configured yet. Please contact support.', 'devnahian' ) ), 404 );
		}

		$theme_title = wp_strip_all_tags( get_the_title( $post_id ) );
		$site_name   = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
		$subject     = sprintf(
			/* translators: 1: Theme title, 2: Site name. */
			__( 'Your Free Download Link: %1$s (%2$s)', 'devnahian' ),
			$theme_title,
			$site_name
		);

		$message = sprintf(
			/* translators: 1: Recipient name, 2: Theme title, 3: Download URL, 4: Site name. */
			__( "Hi %1\$s,\n\nThank you for downloading \"%2\$s\".\n\nHere is your direct download link:\n%3\$s\n\nBest regards,\n%4\$s", 'devnahian' ),
			$user_name,
			$theme_title,
			esc_url_raw( $free_link ),
			$site_name
		);

		$headers = array( 'Content-Type: text/plain; charset=UTF-8' );
		$sent    = wp_mail( $user_email, $subject, $message, $headers );

		if ( ! $sent ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Could not send email right now. Please try again later.', 'devnahian' ) ), 500 );
		}

		wp_send_json_success(
			array(
				'message' => esc_html__( 'Success! The download link has been sent to your email.', 'devnahian' ),
			)
		);
	}
}
add_action( 'wp_ajax_dnth_send_free_theme_link', 'devnahian_handle_free_theme_email_delivery' );
add_action( 'wp_ajax_nopriv_dnth_send_free_theme_link', 'devnahian_handle_free_theme_email_delivery' );

if ( ! function_exists( 'devnahian_get_theme_video_embed_info' ) ) {
	/**
	 * Convert a YouTube, Vimeo, or direct MP4 URL into an embeddable player configuration.
	 *
	 * @param string $raw_url Video URL.
	 * @return array{type:string,src:string}
	 */
	function devnahian_get_theme_video_embed_info( $raw_url ) {
		$raw_url = trim( (string) $raw_url );
		if ( '' === $raw_url ) {
			return array(
				'type' => '',
				'src'  => '',
			);
		}

		if ( preg_match( '#(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{6,})#i', $raw_url, $m ) ) {
			return array(
				'type' => 'iframe',
				'src'  => 'https://www.youtube.com/embed/' . rawurlencode( $m[1] ) . '?autoplay=1&rel=0',
			);
		}

		if ( preg_match( '#vimeo\.com/(?:video/)?(\d+)#i', $raw_url, $m ) ) {
			return array(
				'type' => 'iframe',
				'src'  => 'https://player.vimeo.com/video/' . rawurlencode( $m[1] ) . '?autoplay=1',
			);
		}

		return array(
			'type' => 'video',
			'src'  => esc_url_raw( $raw_url ),
		);
	}
}

if ( ! function_exists( 'devnahian_get_single_theme_palette' ) ) {
	/**
	 * Resolve a deterministic palette for single theme CSS fallback cover.
	 *
	 * @param string $seed_text Seed string.
	 * @return array{bg:string,accent:string,pill_bg:string,pill_border:string,pill_text:string}
	 */
	function devnahian_get_single_theme_palette( $seed_text ) {
		$palettes = array(
			'sky'     => array(
				'bg'          => 'radial-gradient(ellipse 75% 75% at 88% 14%, rgba(56, 189, 248, 0.30), transparent 62%), radial-gradient(ellipse 65% 65% at 12% 92%, rgba(14, 165, 233, 0.24), transparent 65%), linear-gradient(145deg, #071324 0%, #0c2d48 56%, #0f172a 100%)',
				'accent'      => 'linear-gradient(90deg, #38bdf8 0%, #0ea5e9 55%, #7dd3fc 100%)',
				'pill_bg'     => 'rgba(56, 189, 248, 0.18)',
				'pill_border' => 'rgba(56, 189, 248, 0.45)',
				'pill_text'   => '#7dd3fc',
			),
			'indigo'  => array(
				'bg'          => 'radial-gradient(ellipse 75% 75% at 88% 14%, rgba(129, 140, 248, 0.30), transparent 62%), radial-gradient(ellipse 65% 65% at 12% 92%, rgba(99, 102, 241, 0.24), transparent 65%), linear-gradient(145deg, #111633 0%, #1e1b4b 56%, #0f172a 100%)',
				'accent'      => 'linear-gradient(90deg, #818cf8 0%, #a78bfa 55%, #38bdf8 100%)',
				'pill_bg'     => 'rgba(129, 140, 248, 0.18)',
				'pill_border' => 'rgba(129, 140, 248, 0.45)',
				'pill_text'   => '#a5b4fc',
			),
			'emerald' => array(
				'bg'          => 'radial-gradient(ellipse 75% 75% at 88% 14%, rgba(52, 211, 153, 0.28), transparent 62%), radial-gradient(ellipse 65% 65% at 12% 92%, rgba(16, 185, 129, 0.22), transparent 65%), linear-gradient(145deg, #06221c 0%, #064e3b 56%, #0f172a 100%)',
				'accent'      => 'linear-gradient(90deg, #34d399 0%, #2dd4bf 55%, #38bdf8 100%)',
				'pill_bg'     => 'rgba(52, 211, 153, 0.18)',
				'pill_border' => 'rgba(52, 211, 153, 0.45)',
				'pill_text'   => '#6ee7b7',
			),
			'amber'   => array(
				'bg'          => 'radial-gradient(ellipse 75% 75% at 88% 14%, rgba(251, 191, 36, 0.26), transparent 62%), radial-gradient(ellipse 65% 65% at 12% 92%, rgba(245, 158, 11, 0.22), transparent 65%), linear-gradient(145deg, #1c1917 0%, #422006 56%, #0f172a 100%)',
				'accent'      => 'linear-gradient(90deg, #fbbf24 0%, #fb923c 55%, #fde047 100%)',
				'pill_bg'     => 'rgba(251, 191, 36, 0.18)',
				'pill_border' => 'rgba(251, 191, 36, 0.45)',
				'pill_text'   => '#fde047',
			),
		);

		$lower = strtolower( trim( (string) $seed_text ) );
		if ( false !== strpos( $lower, 'woo' ) || false !== strpos( $lower, 'shop' ) || false !== strpos( $lower, 'store' ) ) {
			return $palettes['emerald'];
		}
		if ( false !== strpos( $lower, 'tailwind' ) || false !== strpos( $lower, 'css' ) || false !== strpos( $lower, 'html' ) ) {
			return $palettes['amber'];
		}
		if ( false !== strpos( $lower, 'block' ) || false !== strpos( $lower, 'react' ) || false !== strpos( $lower, 'fse' ) ) {
			return $palettes['indigo'];
		}

		$list = array_values( $palettes );
		$idx  = abs( (int) crc32( '' !== $lower ? $lower : 'devnahian-single-theme' ) ) % count( $list );
		return $list[ $idx ];
	}
}

if ( ! function_exists( 'devnahian_enqueue_single_theme_cover_styles' ) ) {
	/**
	 * Enqueue styles for single theme cover, gallery grid, pricing/free cards, and modal popups.
	 */
	function devnahian_enqueue_single_theme_cover_styles() {
		if ( is_admin() || ! is_singular( 'themes' ) ) {
			return;
		}

		$handle = wp_style_is( 'devnahian-style', 'enqueued' ) ? 'devnahian-style' : 'devnahian-single-theme-cover';
		if ( 'devnahian-single-theme-cover' === $handle ) {
			wp_register_style( $handle, false, array(), defined( 'DEVNAHIAN_VERSION' ) ? DEVNAHIAN_VERSION : '1.0.0' );
			wp_enqueue_style( $handle );
		}

		$css = '
			.dnth-theme-badges-row {
				display: flex;
				flex-wrap: wrap;
				align-items: center;
				gap: 8px;
				margin-bottom: 12px;
			}
			.dnth-theme-badge {
				display: inline-flex;
				align-items: center;
				padding: 4px 11px;
				border-radius: 999px;
				font-size: 12px;
				font-weight: 700;
				letter-spacing: 0.2px;
			}
			.dnth-theme-badge.is-cat {
				background: #e0f2fe;
				color: #0369a1;
			}
			.dnth-theme-badge.is-free {
				background: #dcfce7;
				color: #15803d;
			}
			.dnth-theme-badge.is-premium {
				background: #fef3c7;
				color: #92400e;
			}
			.dnth-single-theme-cover-frame {
				position: relative;
				width: 100%;
				min-height: 290px;
				padding: 28px 30px;
				display: flex;
				flex-direction: column;
				justify-content: space-between;
				gap: 18px;
				background: var(--dnth-thm-bg, linear-gradient(145deg, #071324 0%, #0c2d48 56%, #0f172a 100%));
				color: #f8fafc;
				overflow: hidden;
			}
			.dnth-single-theme-cover-frame::after {
				content: "";
				position: absolute;
				left: 0;
				right: 0;
				bottom: 0;
				height: 4px;
				background: var(--dnth-thm-accent, linear-gradient(90deg, #38bdf8 0%, #0ea5e9 55%, #7dd3fc 100%));
			}
			.dnth-single-theme-cover-top {
				position: relative;
				z-index: 1;
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 12px;
			}
			.dnth-single-theme-cover-dots {
				display: inline-flex;
				align-items: center;
				gap: 6px;
			}
			.dnth-single-theme-cover-dots span {
				width: 8px;
				height: 8px;
				border-radius: 999px;
			}
			.dnth-single-theme-cover-dots span:nth-child(1) { background: rgba(248, 113, 113, 0.88); }
			.dnth-single-theme-cover-dots span:nth-child(2) { background: rgba(251, 191, 36, 0.88); }
			.dnth-single-theme-cover-dots span:nth-child(3) { background: rgba(52, 211, 153, 0.88); }
			.dnth-single-theme-cover-pill {
				font-family: "JetBrains Mono", monospace;
				font-size: 11px;
				font-weight: 700;
				padding: 4px 11px;
				border-radius: 999px;
				background: var(--dnth-thm-pill-bg, rgba(56, 189, 248, 0.18));
				border: 1px solid var(--dnth-thm-pill-border, rgba(56, 189, 248, 0.45));
				color: var(--dnth-thm-pill-text, #7dd3fc);
			}
			.dnth-single-theme-cover-heading {
				position: relative;
				z-index: 1;
				margin: 0;
				font-size: clamp(24px, 3.2vw, 34px);
				font-weight: 800;
				line-height: 1.24;
				color: #f8fafc;
			}
			.dnth-single-theme-cover-foot {
				position: relative;
				z-index: 1;
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 12px;
				padding-top: 12px;
				border-top: 1px solid rgba(255, 255, 255, 0.15);
				font-family: "JetBrains Mono", monospace;
				font-size: 11.5px;
				color: #cbd5e1;
			}

			/* Gallery Grid */
			.dnth-theme-gallery-section {
				margin-top: 26px;
			}
			.dnth-theme-gallery-grid {
				display: grid;
				grid-template-columns: repeat(auto-fill, minmax(190px, 1fr));
				gap: 14px;
				margin-top: 14px;
			}
			.dnth-theme-gallery-thumb {
				position: relative;
				display: block;
				width: 100%;
				padding: 0;
				border: 1px solid #e2e8f0;
				border-radius: 12px;
				overflow: hidden;
				background: #0f172a;
				cursor: pointer;
				aspect-ratio: 16 / 10;
				transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
			}
			.dnth-theme-gallery-thumb:hover {
				transform: translateY(-2px);
				border-color: #0284c7;
				box-shadow: 0 10px 22px rgba(15, 23, 42, 0.12);
			}
			.dnth-theme-gallery-thumb img {
				width: 100%;
				height: 100%;
				object-fit: cover;
				display: block;
			}
			.dnth-theme-gallery-zoom {
				position: absolute;
				right: 8px;
				bottom: 8px;
				background: rgba(15, 23, 42, 0.82);
				color: #ffffff;
				font-size: 11px;
				font-weight: 700;
				padding: 3px 8px;
				border-radius: 999px;
			}

			/* Sidebar Price / Free Delivery Box */
			.dnth-theme-price-box {
				display: flex;
				align-items: baseline;
				justify-content: space-between;
				gap: 10px;
				padding: 12px 14px;
				border-radius: 12px;
				background: #f8fafc;
				border: 1px solid #e2e8f0;
				margin-bottom: 14px;
			}
			.dnth-theme-price-value {
				font-size: 28px;
				font-weight: 800;
				color: #0f172a;
				line-height: 1;
			}
			.dnth-theme-price-note {
				font-size: 12px;
				font-weight: 600;
				color: #64748b;
			}

			/* Modals (Gallery, Video, Free Download Email) */
			.dnth-modal-backdrop {
				position: fixed;
				inset: 0;
				z-index: 99999;
				background: rgba(15, 23, 42, 0.82);
				display: none;
				align-items: center;
				justify-content: center;
				padding: 20px;
			}
			.dnth-modal-backdrop.is-open {
				display: flex;
			}
			.dnth-modal-dialog {
				position: relative;
				width: 100%;
				max-width: 860px;
				background: #ffffff;
				border-radius: 16px;
				padding: 22px;
				box-shadow: 0 24px 50px rgba(0, 0, 0, 0.35);
				max-height: 92vh;
				overflow-y: auto;
			}
			.dnth-modal-dialog.is-narrow {
				max-width: 460px;
			}
			.dnth-modal-header {
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 12px;
				margin-bottom: 14px;
			}
			.dnth-modal-title {
				margin: 0;
				font-size: 17px;
				font-weight: 800;
				color: #0f172a;
			}
			.dnth-modal-close {
				border: 1px solid #cbd5e1;
				background: #f8fafc;
				color: #0f172a;
				width: 34px;
				height: 34px;
				border-radius: 999px;
				font-size: 18px;
				line-height: 1;
				cursor: pointer;
			}
			.dnth-gallery-stage {
				text-align: center;
				background: #0f172a;
				border-radius: 12px;
				padding: 12px;
			}
			.dnth-gallery-stage img {
				max-width: 100%;
				max-height: 66vh;
				width: auto;
				height: auto;
				border-radius: 8px;
				display: inline-block;
			}
			.dnth-gallery-controls {
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 12px;
				margin-top: 12px;
			}
			.dnth-video-frame-wrap {
				position: relative;
				width: 100%;
				aspect-ratio: 16 / 9;
				background: #000000;
				border-radius: 12px;
				overflow: hidden;
			}
			.dnth-video-frame-wrap iframe,
			.dnth-video-frame-wrap video {
				width: 100%;
				height: 100%;
				border: 0;
				display: block;
			}
			.dnth-free-form-group {
				display: flex;
				flex-direction: column;
				gap: 6px;
				margin-bottom: 14px;
			}
			.dnth-free-form-group label {
				font-size: 13px;
				font-weight: 700;
				color: #0f172a;
			}
			.dnth-free-form-group input {
				width: 100%;
				padding: 10px 12px;
				border: 1px solid #cbd5e1;
				border-radius: 10px;
				font-size: 14px;
			}
			.dnth-free-form-status {
				margin-top: 12px;
				font-size: 13px;
				font-weight: 600;
			}
			.dnth-free-form-status.is-ok {
				color: #15803d;
			}
			.dnth-free-form-status.is-err {
				color: #b91c1c;
			}
		';

		wp_add_inline_style( $handle, $css );
	}
}
add_action( 'wp_enqueue_scripts', 'devnahian_enqueue_single_theme_cover_styles', 34 );

get_header();

$contact_phone = get_theme_mod( 'dnth_contact_phone', '+880 1686-195607' );
$contact_email = get_theme_mod( 'dnth_contact_email', 'nahiansylhet@gmail.com' );
$contact_wa    = get_theme_mod( 'dnth_contact_whatsapp', 'https://wa.me/8801686195607' );
?>

<main id="primary" class="site-main">
	<?php
	while ( have_posts() ) :
		the_post();
		$post_id      = get_the_ID();
		$cover_meta   = (string) get_post_meta( $post_id, '_theme_cover_title', true );
		$cover_title  = '' !== trim( $cover_meta ) ? trim( $cover_meta ) : get_the_title( $post_id );
		$theme_desc   = (string) get_post_meta( $post_id, '_theme_description', true );
		$license_type = (string) get_post_meta( $post_id, '_theme_license_type', true );
		if ( ! in_array( $license_type, array( 'free', 'premium' ), true ) ) {
			$license_type = 'free';
		}

		$is_premium  = ( 'premium' === $license_type );
		$theme_price = (string) get_post_meta( $post_id, '_theme_price', true );
		$buy_now_url = (string) get_post_meta( $post_id, '_theme_buy_now_url', true );
		$free_link   = (string) get_post_meta( $post_id, '_theme_free_link', true );
		$theme_dl    = (string) get_post_meta( $post_id, '_theme_download_url', true );
		$has_free_dl = ( '' !== trim( $free_link ) || '' !== trim( $theme_dl ) );

		$theme_demo   = (string) get_post_meta( $post_id, '_theme_demo_url', true );
		$video_url    = (string) get_post_meta( $post_id, '_theme_video_url', true );
		$video_info   = devnahian_get_theme_video_embed_info( $video_url );
		$theme_ver    = (string) get_post_meta( $post_id, '_theme_version', true );
		$theme_wp_ver = (string) get_post_meta( $post_id, '_theme_wp_version', true );
		$theme_stack  = get_post_meta( $post_id, '_theme_tech_stack', true );
		$theme_feats  = get_post_meta( $post_id, '_theme_features', true );
		$raw_gallery  = get_post_meta( $post_id, '_theme_gallery', true );

		$cat_terms = get_the_terms( $post_id, 'theme_category' );
		$cat_names = array();
		if ( ! empty( $cat_terms ) && ! is_wp_error( $cat_terms ) ) {
			foreach ( $cat_terms as $term_item ) {
				$cat_names[] = (string) $term_item->name;
			}
		}

		$stack_tags = array();
		if ( is_array( $theme_stack ) ) {
			foreach ( $theme_stack as $item ) {
				$trimmed = trim( (string) $item );
				if ( '' !== $trimmed ) {
					$stack_tags[] = $trimmed;
				}
			}
		}

		$clean_features = array();
		if ( is_array( $theme_feats ) ) {
			foreach ( $theme_feats as $feat ) {
				$trimmed = trim( (string) $feat );
				if ( '' !== $trimmed ) {
					$clean_features[] = $trimmed;
				}
			}
		}

		$gallery_items = array();
		if ( is_array( $raw_gallery ) ) {
			foreach ( $raw_gallery as $g_row ) {
				if ( is_array( $g_row ) && ! empty( $g_row['url'] ) ) {
					$gallery_items[] = array(
						'url'     => esc_url_raw( (string) $g_row['url'] ),
						'caption' => sanitize_text_field( (string) ( $g_row['caption'] ?? '' ) ),
					);
				} elseif ( is_string( $g_row ) && '' !== trim( $g_row ) ) {
					$gallery_items[] = array(
						'url'     => esc_url_raw( trim( $g_row ) ),
						'caption' => '',
					);
				}
			}
		}

		$primary_cat_label = ! empty( $cat_names ) ? implode( ' / ', $cat_names ) : __( 'Theme', 'devnahian' );
		$badge_text        = ! empty( $stack_tags ) ? $stack_tags[0] : $primary_cat_label;
		$palette           = devnahian_get_single_theme_palette( $primary_cat_label . ' ' . $badge_text . ' ' . $cover_title );
		$cover_style       = sprintf(
			'--dnth-thm-bg:%1$s;--dnth-thm-accent:%2$s;--dnth-thm-pill-bg:%3$s;--dnth-thm-pill-border:%4$s;--dnth-thm-pill-text:%5$s;',
			$palette['bg'],
			$palette['accent'],
			$palette['pill_bg'],
			$palette['pill_border'],
			$palette['pill_text']
		);

		$prev_post = get_previous_post();
		$next_post = get_next_post();
		?>

		<section class="dnth-single-hero" aria-label="<?php esc_attr_e( 'Theme Header and Breadcrumb', 'devnahian' ); ?>">
			<div class="dnth-container dnth-single-hero-inner">
				<nav class="dnth-single-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'devnahian' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
						<span><?php esc_html_e( 'Home', 'devnahian' ); ?></span>
					</a>
					<span aria-hidden="true">/</span>
					<span><?php esc_html_e( 'Themes', 'devnahian' ); ?></span>
					<span aria-hidden="true">/</span>
					<span><?php the_title(); ?></span>
				</nav>

				<div class="dnth-theme-badges-row">
					<?php foreach ( $cat_names as $c_name ) : ?>
						<span class="dnth-theme-badge is-cat"><?php echo esc_html( $c_name ); ?></span>
					<?php endforeach; ?>
					<?php if ( $is_premium ) : ?>
						<span class="dnth-theme-badge is-premium">
							<?php
							echo esc_html(
								'' !== trim( $theme_price )
									? sprintf( __( 'Premium • %s', 'devnahian' ), $theme_price )
									: __( 'Premium', 'devnahian' )
							);
							?>
						</span>
					<?php else : ?>
						<span class="dnth-theme-badge is-free"><?php esc_html_e( 'Free', 'devnahian' ); ?></span>
					<?php endif; ?>
				</div>

				<h1><?php the_title(); ?></h1>

				<?php if ( '' !== trim( $theme_desc ) ) : ?>
					<p class="dnth-single-lead"><?php echo esc_html( wp_trim_words( $theme_desc, 28, '...' ) ); ?></p>
				<?php endif; ?>

				<div class="dnth-single-hero-actions">
					<?php if ( '' !== trim( $theme_demo ) ) : ?>
						<a href="<?php echo esc_url( $theme_demo ); ?>" target="_blank" rel="noopener noreferrer" class="dnth-btn dnth-btn-primary">
							<?php esc_html_e( 'Live Demo', 'devnahian' ); ?> &nearr;
						</a>
					<?php endif; ?>

					<?php if ( '' !== $video_info['src'] ) : ?>
						<button type="button" id="dnth-open-video-modal" class="dnth-btn dnth-btn-outline">
							&#9654; <?php esc_html_e( 'Video Preview', 'devnahian' ); ?>
						</button>
					<?php endif; ?>

					<?php if ( $is_premium && '' !== trim( $buy_now_url ) ) : ?>
						<a href="<?php echo esc_url( $buy_now_url ); ?>" target="_blank" rel="noopener noreferrer" class="dnth-btn dnth-btn-primary">
							<?php
							echo esc_html(
								'' !== trim( $theme_price )
									? sprintf( __( 'Buy Now (%s)', 'devnahian' ), $theme_price )
									: __( 'Buy Now', 'devnahian' )
							);
							?>
						</a>
					<?php elseif ( ! $is_premium && $has_free_dl ) : ?>
						<button type="button" id="dnth-open-free-modal" class="dnth-btn dnth-btn-primary">
							<?php esc_html_e( 'Get Free Download', 'devnahian' ); ?>
						</button>
					<?php endif; ?>
				</div>
			</div>
		</section>

		<div class="dnth-single-wrap">
			<div class="dnth-container">
				<div class="dnth-single-grid">
					<div class="dnth-single-main">
						<div class="dnth-single-cover">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php echo wp_kses_post( get_the_post_thumbnail( $post_id, 'large', array( 'loading' => 'eager' ) ) ); ?>
							<?php else : ?>
								<div class="dnth-single-theme-cover-frame" style="<?php echo esc_attr( $cover_style ); ?>">
									<div class="dnth-single-theme-cover-top">
										<span class="dnth-single-theme-cover-dots" aria-hidden="true">
											<span></span><span></span><span></span>
										</span>
										<span class="dnth-single-theme-cover-pill"><?php echo esc_html( $badge_text ); ?></span>
									</div>
									<h2 class="dnth-single-theme-cover-heading"><?php echo esc_html( $cover_title ); ?></h2>
									<div class="dnth-single-theme-cover-foot">
										<span><?php echo esc_html( $primary_cat_label ); ?></span>
										<span><?php echo esc_html( '' !== trim( $theme_ver ) ? $theme_ver : get_the_date( 'Y', $post_id ) ); ?></span>
									</div>
								</div>
							<?php endif; ?>
						</div>

						<?php if ( '' !== trim( $theme_desc ) || ! empty( $clean_features ) || ! empty( $gallery_items ) ) : ?>
							<article id="post-<?php echo (int) $post_id; ?>" <?php post_class( 'dnth-single-article' ); ?>>
								<?php if ( '' !== trim( $theme_desc ) ) : ?>
									<h2><?php esc_html_e( 'About This Theme', 'devnahian' ); ?></h2>
									<p class="dnth-single-desc-text"><?php echo esc_html( $theme_desc ); ?></p>
								<?php endif; ?>

								<?php if ( ! empty( $clean_features ) ) : ?>
									<div class="dnth-single-features-block">
										<h3><?php esc_html_e( 'Key Features', 'devnahian' ); ?></h3>
										<ul class="dnth-single-features-list">
											<?php foreach ( $clean_features as $feature_item ) : ?>
												<li><?php echo esc_html( $feature_item ); ?></li>
											<?php endforeach; ?>
										</ul>
									</div>
								<?php endif; ?>

								<?php if ( ! empty( $gallery_items ) ) : ?>
									<div class="dnth-theme-gallery-section">
										<h3><?php esc_html_e( 'Screenshots Gallery', 'devnahian' ); ?></h3>
										<div class="dnth-theme-gallery-grid">
											<?php foreach ( $gallery_items as $g_idx => $g_item ) : ?>
												<button
													type="button"
													class="dnth-theme-gallery-thumb"
													data-gallery-index="<?php echo (int) $g_idx; ?>"
													aria-label="<?php echo esc_attr( '' !== $g_item['caption'] ? $g_item['caption'] : sprintf( __( 'View screenshot %d', 'devnahian' ), $g_idx + 1 ) ); ?>"
												>
													<img src="<?php echo esc_url( $g_item['url'] ); ?>" alt="<?php echo esc_attr( '' !== $g_item['caption'] ? $g_item['caption'] : get_the_title( $post_id ) ); ?>" loading="lazy">
													<span class="dnth-theme-gallery-zoom"><?php esc_html_e( 'View', 'devnahian' ); ?></span>
												</button>
											<?php endforeach; ?>
										</div>
									</div>
								<?php endif; ?>
							</article>
						<?php endif; ?>

						<?php if ( $prev_post || $next_post ) : ?>
							<nav class="dnth-post-nav" aria-label="<?php esc_attr_e( 'Theme Navigation', 'devnahian' ); ?>">
								<?php if ( $prev_post ) : ?>
									<a href="<?php echo esc_url( get_permalink( $prev_post ) ); ?>" class="dnth-post-nav-link">
										<span class="dnth-post-nav-dir">&larr; <?php esc_html_e( 'Previous Theme', 'devnahian' ); ?></span>
										<span class="dnth-post-nav-title"><?php echo esc_html( get_the_title( $prev_post ) ); ?></span>
									</a>
								<?php else : ?>
									<span></span>
								<?php endif; ?>

								<?php if ( $next_post ) : ?>
									<a href="<?php echo esc_url( get_permalink( $next_post ) ); ?>" class="dnth-post-nav-link is-next">
										<span class="dnth-post-nav-dir"><?php esc_html_e( 'Next Theme', 'devnahian' ); ?> &rarr;</span>
										<span class="dnth-post-nav-title"><?php echo esc_html( get_the_title( $next_post ) ); ?></span>
									</a>
								<?php endif; ?>
							</nav>
						<?php endif; ?>
					</div>

					<aside class="dnth-single-sidebar" aria-label="<?php esc_attr_e( 'Theme Details', 'devnahian' ); ?>">
						<!-- Pricing / Free Download Action Card -->
						<div class="dnth-single-card">
							<h2 class="dnth-single-card-title">
								<?php echo esc_html( $is_premium ? __( 'License & Purchase', 'devnahian' ) : __( 'Free Download', 'devnahian' ) ); ?>
							</h2>

							<div class="dnth-theme-price-box">
								<span class="dnth-theme-price-value">
									<?php
									if ( $is_premium ) {
										echo esc_html( '' !== trim( $theme_price ) ? $theme_price : __( 'Premium', 'devnahian' ) );
									} else {
										esc_html_e( 'Free', 'devnahian' );
									}
									?>
								</span>
								<span class="dnth-theme-price-note">
									<?php echo esc_html( $is_premium ? __( 'One-time purchase', 'devnahian' ) : __( 'Delivered via email', 'devnahian' ) ); ?>
								</span>
							</div>

							<div class="dnth-sidebar-actions">
								<?php if ( $is_premium ) : ?>
									<?php if ( '' !== trim( $buy_now_url ) ) : ?>
										<a href="<?php echo esc_url( $buy_now_url ); ?>" target="_blank" rel="noopener noreferrer" class="dnth-btn dnth-btn-primary">
											<?php esc_html_e( 'Buy Now', 'devnahian' ); ?> &rarr;
										</a>
									<?php endif; ?>
								<?php elseif ( $has_free_dl ) : ?>
									<button type="button" class="dnth-btn dnth-btn-primary dnth-js-open-free-modal">
										<?php esc_html_e( 'Send Download Link to Email', 'devnahian' ); ?>
									</button>
								<?php endif; ?>

								<?php if ( '' !== trim( $theme_demo ) ) : ?>
									<a href="<?php echo esc_url( $theme_demo ); ?>" target="_blank" rel="noopener noreferrer" class="dnth-btn dnth-btn-outline">
										<?php esc_html_e( 'Live Demo', 'devnahian' ); ?> &nearr;
									</a>
								<?php endif; ?>

								<?php if ( '' !== $video_info['src'] ) : ?>
									<button type="button" class="dnth-btn dnth-btn-outline dnth-js-open-video-modal">
										&#9654; <?php esc_html_e( 'Watch Video Preview', 'devnahian' ); ?>
									</button>
								<?php endif; ?>
							</div>
						</div>

						<!-- Overview Specs Card -->
						<div class="dnth-single-card">
							<h2 class="dnth-single-card-title"><?php esc_html_e( 'Theme Overview', 'devnahian' ); ?></h2>
							<ul class="dnth-spec-list">
								<?php if ( ! empty( $cat_names ) ) : ?>
									<li class="dnth-spec-row">
										<span class="dnth-spec-label"><?php esc_html_e( 'Category', 'devnahian' ); ?></span>
										<span class="dnth-spec-value"><?php echo esc_html( implode( ', ', $cat_names ) ); ?></span>
									</li>
								<?php endif; ?>

								<?php if ( '' !== trim( $theme_ver ) ) : ?>
									<li class="dnth-spec-row">
										<span class="dnth-spec-label"><?php esc_html_e( 'Version / Status', 'devnahian' ); ?></span>
										<span class="dnth-spec-value"><?php echo esc_html( $theme_ver ); ?></span>
									</li>
								<?php endif; ?>

								<?php if ( '' !== trim( $theme_wp_ver ) ) : ?>
									<li class="dnth-spec-row">
										<span class="dnth-spec-label"><?php esc_html_e( 'Compatibility', 'devnahian' ); ?></span>
										<span class="dnth-spec-value"><?php echo esc_html( $theme_wp_ver ); ?></span>
									</li>
								<?php endif; ?>

								<li class="dnth-spec-row">
									<span class="dnth-spec-label"><?php esc_html_e( 'Published', 'devnahian' ); ?></span>
									<span class="dnth-spec-value"><?php echo esc_html( get_the_date() ); ?></span>
								</li>
							</ul>

							<?php if ( ! empty( $stack_tags ) ) : ?>
								<div class="dnth-single-tags">
									<?php foreach ( $stack_tags as $tag_item ) : ?>
										<span class="dnth-single-tag"><?php echo esc_html( $tag_item ); ?></span>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</div>

						<!-- Custom Theme CTA -->
						<div class="dnth-single-card">
							<h2 class="dnth-single-card-title"><?php esc_html_e( 'Need a Custom Theme?', 'devnahian' ); ?></h2>
							<p class="dnth-sidebar-cta-copy">
								<?php esc_html_e( 'I build custom WordPress themes, plugins, Elementor widgets, and WooCommerce solutions tailored to your goals.', 'devnahian' ); ?>
							</p>
							<div class="dnth-sidebar-actions">
								<a href="<?php echo esc_url( $contact_wa ); ?>" target="_blank" rel="noopener noreferrer" class="dnth-btn dnth-btn-wa">
									<?php esc_html_e( 'Chat on WhatsApp', 'devnahian' ); ?>
								</a>
								<a href="mailto:<?php echo esc_attr( antispambot( $contact_email ) ); ?>" class="dnth-btn dnth-btn-outline">
									<?php esc_html_e( 'Send Email', 'devnahian' ); ?>
								</a>
								<a href="tel:<?php echo esc_attr( preg_replace( '/[^+\d]/', '', $contact_phone ) ); ?>" class="dnth-btn dnth-btn-outline">
									<?php echo esc_html( $contact_phone ); ?>
								</a>
							</div>
						</div>
					</aside>
				</div>
			</div>
		</div>

		<!-- Gallery Lightbox Modal -->
		<?php if ( ! empty( $gallery_items ) ) : ?>
			<div id="dnth-gallery-modal" class="dnth-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="dnth-gallery-modal-title">
				<div class="dnth-modal-dialog">
					<div class="dnth-modal-header">
						<h3 id="dnth-gallery-modal-title" class="dnth-modal-title"><?php the_title(); ?></h3>
						<button type="button" class="dnth-modal-close" data-close-modal="dnth-gallery-modal" aria-label="<?php esc_attr_e( 'Close', 'devnahian' ); ?>">&times;</button>
					</div>
					<div class="dnth-gallery-stage">
						<img id="dnth-gallery-modal-img" src="" alt="">
					</div>
					<div class="dnth-gallery-controls">
						<button type="button" id="dnth-gallery-prev" class="dnth-btn dnth-btn-outline">&larr; <?php esc_html_e( 'Previous', 'devnahian' ); ?></button>
						<span id="dnth-gallery-counter" style="font-size:13px;font-weight:700;color:#475569;"></span>
						<button type="button" id="dnth-gallery-next" class="dnth-btn dnth-btn-outline"><?php esc_html_e( 'Next', 'devnahian' ); ?> &rarr;</button>
					</div>
				</div>
			</div>
		<?php endif; ?>

		<!-- Video Preview Modal -->
		<?php if ( '' !== $video_info['src'] ) : ?>
			<div id="dnth-video-modal" class="dnth-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="dnth-video-modal-title">
				<div class="dnth-modal-dialog">
					<div class="dnth-modal-header">
						<h3 id="dnth-video-modal-title" class="dnth-modal-title"><?php esc_html_e( 'Video Preview', 'devnahian' ); ?> — <?php the_title(); ?></h3>
						<button type="button" class="dnth-modal-close" data-close-modal="dnth-video-modal" aria-label="<?php esc_attr_e( 'Close', 'devnahian' ); ?>">&times;</button>
					</div>
					<div id="dnth-video-stage" class="dnth-video-frame-wrap"></div>
				</div>
			</div>
		<?php endif; ?>

		<!-- Free Download Email Modal -->
		<?php if ( ! $is_premium && $has_free_dl ) : ?>
			<div id="dnth-free-modal" class="dnth-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="dnth-free-modal-title">
				<div class="dnth-modal-dialog is-narrow">
					<div class="dnth-modal-header">
						<h3 id="dnth-free-modal-title" class="dnth-modal-title"><?php esc_html_e( 'Get Free Download Link', 'devnahian' ); ?></h3>
						<button type="button" class="dnth-modal-close" data-close-modal="dnth-free-modal" aria-label="<?php esc_attr_e( 'Close', 'devnahian' ); ?>">&times;</button>
					</div>
					<p style="margin:0 0 14px;font-size:13.5px;color:#475569;">
						<?php esc_html_e( 'Enter your name and email address below. We will send the direct download link straight to your inbox.', 'devnahian' ); ?>
					</p>
					<form id="dnth-free-download-form" novalidate>
						<input type="hidden" name="post_id" value="<?php echo (int) $post_id; ?>">
						<input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'dnth_free_theme_' . $post_id ) ); ?>">

						<div class="dnth-free-form-group">
							<label for="dnth-free-user-name"><?php esc_html_e( 'Your Name', 'devnahian' ); ?></label>
							<input type="text" id="dnth-free-user-name" name="user_name" required placeholder="<?php esc_attr_e( 'Abdullah Nahian', 'devnahian' ); ?>">
						</div>

						<div class="dnth-free-form-group">
							<label for="dnth-free-user-email"><?php esc_html_e( 'Email Address', 'devnahian' ); ?></label>
							<input type="email" id="dnth-free-user-email" name="user_email" required placeholder="you@example.com">
						</div>

						<button type="submit" id="dnth-free-submit-btn" class="dnth-btn dnth-btn-primary" style="width:100%;">
							<?php esc_html_e( 'Send Download Link', 'devnahian' ); ?>
						</button>

						<div id="dnth-free-form-status" class="dnth-free-form-status" aria-live="polite"></div>
					</form>
				</div>
			</div>
		<?php endif; ?>

		<script>
			( function () {
				var galleryItems = <?php echo wp_json_encode( $gallery_items ); ?> || [];
				var videoConfig  = <?php echo wp_json_encode( $video_info ); ?> || { type: '', src: '' };
				var ajaxUrl      = <?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>;
				var currentIdx   = 0;

				function openModal( id ) {
					var el = document.getElementById( id );
					if ( el ) {
						el.classList.add( 'is-open' );
					}
				}

				function closeModal( id ) {
					var el = document.getElementById( id );
					if ( el ) {
						el.classList.remove( 'is-open' );
					}
					if ( 'dnth-video-modal' === id ) {
						var stage = document.getElementById( 'dnth-video-stage' );
						if ( stage ) {
							stage.innerHTML = '';
						}
					}
				}

				document.querySelectorAll( '[data-close-modal]' ).forEach( function ( btn ) {
					btn.addEventListener( 'click', function () {
						closeModal( btn.getAttribute( 'data-close-modal' ) );
					} );
				} );

				document.querySelectorAll( '.dnth-modal-backdrop' ).forEach( function ( backdrop ) {
					backdrop.addEventListener( 'click', function ( e ) {
						if ( e.target === backdrop ) {
							closeModal( backdrop.id );
						}
					} );
				} );

				document.addEventListener( 'keydown', function ( e ) {
					if ( 'Escape' === e.key ) {
						document.querySelectorAll( '.dnth-modal-backdrop.is-open' ).forEach( function ( openEl ) {
							closeModal( openEl.id );
						} );
					}
				} );

				// Gallery popup handlers.
				function renderGallerySlide( idx ) {
					if ( ! galleryItems.length ) {
						return;
					}
					currentIdx = ( idx + galleryItems.length ) % galleryItems.length;
					var item   = galleryItems[ currentIdx ];
					var img    = document.getElementById( 'dnth-gallery-modal-img' );
					var title  = document.getElementById( 'dnth-gallery-modal-title' );
					var count  = document.getElementById( 'dnth-gallery-counter' );

					if ( img ) {
						img.src = item.url;
						img.alt = item.caption || '';
					}
					if ( title && item.caption ) {
						title.textContent = item.caption;
					}
					if ( count ) {
						count.textContent = ( currentIdx + 1 ) + ' / ' + galleryItems.length;
					}
				}

				document.querySelectorAll( '.dnth-theme-gallery-thumb' ).forEach( function ( thumb ) {
					thumb.addEventListener( 'click', function () {
						var idx = parseInt( thumb.getAttribute( 'data-gallery-index' ) || '0', 10 );
						renderGallerySlide( idx );
						openModal( 'dnth-gallery-modal' );
					} );
				} );

				var prevBtn = document.getElementById( 'dnth-gallery-prev' );
				var nextBtn = document.getElementById( 'dnth-gallery-next' );
				if ( prevBtn ) {
					prevBtn.addEventListener( 'click', function () {
						renderGallerySlide( currentIdx - 1 );
					} );
				}
				if ( nextBtn ) {
					nextBtn.addEventListener( 'click', function () {
						renderGallerySlide( currentIdx + 1 );
					} );
				}

				// Video popup handlers.
				function openVideoPreview() {
					var stage = document.getElementById( 'dnth-video-stage' );
					if ( ! stage || ! videoConfig.src ) {
						return;
					}
					if ( 'iframe' === videoConfig.type ) {
						stage.innerHTML = '<iframe src="' + videoConfig.src + '" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>';
					} else {
						stage.innerHTML = '<video src="' + videoConfig.src + '" controls autoplay playsinline></video>';
					}
					openModal( 'dnth-video-modal' );
				}

				var heroVideoBtn = document.getElementById( 'dnth-open-video-modal' );
				if ( heroVideoBtn ) {
					heroVideoBtn.addEventListener( 'click', openVideoPreview );
				}
				document.querySelectorAll( '.dnth-js-open-video-modal' ).forEach( function ( btn ) {
					btn.addEventListener( 'click', openVideoPreview );
				} );

				// Free download modal & AJAX delivery.
				var heroFreeBtn = document.getElementById( 'dnth-open-free-modal' );
				if ( heroFreeBtn ) {
					heroFreeBtn.addEventListener( 'click', function () {
						openModal( 'dnth-free-modal' );
					} );
				}
				document.querySelectorAll( '.dnth-js-open-free-modal' ).forEach( function ( btn ) {
					btn.addEventListener( 'click', function () {
						openModal( 'dnth-free-modal' );
					} );
				} );

				var freeForm = document.getElementById( 'dnth-free-download-form' );
				if ( freeForm ) {
					freeForm.addEventListener( 'submit', function ( e ) {
						e.preventDefault();
						var statusEl  = document.getElementById( 'dnth-free-form-status' );
						var submitBtn = document.getElementById( 'dnth-free-submit-btn' );
						var formData  = new FormData( freeForm );
						formData.append( 'action', 'dnth_send_free_theme_link' );

						if ( statusEl ) {
							statusEl.textContent = '';
							statusEl.className   = 'dnth-free-form-status';
						}
						if ( submitBtn ) {
							submitBtn.disabled = true;
						}

						fetch( ajaxUrl, {
							method: 'POST',
							credentials: 'same-origin',
							body: formData
						} )
							.then( function ( res ) { return res.json(); } )
							.then( function ( json ) {
								if ( statusEl ) {
									statusEl.textContent = ( json && json.data && json.data.message ) ? json.data.message : '';
									statusEl.classList.add( json && json.success ? 'is-ok' : 'is-err' );
								}
								if ( json && json.success ) {
									freeForm.reset();
								}
							} )
							.catch( function () {
								if ( statusEl ) {
									statusEl.textContent = '<?php echo esc_js( __( 'Network error. Please try again.', 'devnahian' ) ); ?>';
									statusEl.classList.add( 'is-err' );
								}
							} )
							.finally( function () {
								if ( submitBtn ) {
									submitBtn.disabled = false;
								}
							} );
					} );
				}
			} )();
		</script>

	<?php endwhile; ?>
</main><!-- #main -->

<?php
get_footer();
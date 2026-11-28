<?php
/**
 * The template for displaying all single posts
 *
 * Optimized for:
 * - Unique post views tracking
 * - Reading time
 * - Related posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package devnahian
 */

get_header();

while ( have_posts() ) :
	the_post();

	// Track unique post views.
	if ( function_exists( 'infinity_track_unique_post_views' ) ) {
		infinity_track_unique_post_views();
	}

	$reading_time = function_exists( 'devnahian_get_post_reading_time' )
		? devnahian_get_post_reading_time( get_the_ID() )
		: 1;

	$categories = get_the_category();
	$author_id  = get_the_author_meta( 'ID' );
	?>

	<style>
		/* ==========================================================================
		   DNTH SINGLE POST STYLES (CENTERED HEADER, METADATA & CODE COPY)
		   ========================================================================== */
		.dnth-single-hero {
			position: relative;
			background:
				radial-gradient(ellipse 65% 80% at 88% 15%, rgba(14, 165, 233, 0.16), transparent 60%),
				radial-gradient(ellipse 55% 70% at 10% 90%, rgba(99, 102, 241, 0.13), transparent 60%),
				linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border-bottom: 1px solid var(--dnth-border, #e2e8f0);
			padding: 60px 0 52px;
			overflow: hidden;
		}

		[data-dnth-theme="dark"] .dnth-single-hero {
			background:
				radial-gradient(ellipse 65% 80% at 88% 15%, rgba(56, 189, 248, 0.18), transparent 60%),
				radial-gradient(ellipse 55% 70% at 10% 90%, rgba(129, 140, 248, 0.15), transparent 60%),
				linear-gradient(180deg, #0b1120 0%, #050811 100%);
		}

		.dnth-single-hero::before {
			content: "";
			position: absolute;
			inset: 0;
			background-image: radial-gradient(rgba(15, 23, 42, 0.085) 1px, transparent 1px);
			background-size: 24px 24px;
			mask-image: linear-gradient(to bottom, #000 15%, transparent 95%);
			-webkit-mask-image: linear-gradient(to bottom, #000 15%, transparent 95%);
			pointer-events: none;
		}

		[data-dnth-theme="dark"] .dnth-single-hero::before {
			background-image: radial-gradient(rgba(255, 255, 255, 0.065) 1px, transparent 1px);
		}

		.dnth-single-hero::after {
			content: "";
			position: absolute;
			left: 0;
			right: 0;
			bottom: 0;
			height: 1px;
			background: linear-gradient(90deg, transparent, rgba(14, 165, 233, 0.35), rgba(99, 102, 241, 0.35), transparent);
			pointer-events: none;
		}

		.dnth-single-hero-inner {
			position: relative;
			z-index: 2;
			max-width: 860px;
			margin: 0 auto;
			display: flex;
			flex-direction: column;
			align-items: center;
			text-align: center;
			gap: 16px;
		}

		.dnth-breadcrumb {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-wrap: wrap;
			gap: 8px;
			padding: 6px 14px;
			border-radius: 999px;
			background: var(--dnth-bg-surface, #ffffff);
			border: 1px solid var(--dnth-border, #e2e8f0);
			font-size: 12.5px;
			font-weight: 600;
			color: var(--dnth-text-muted, #64748b);
		}

		[data-dnth-theme="dark"] .dnth-breadcrumb {
			background: rgba(17, 24, 39, 0.85);
			border-color: rgba(255, 255, 255, 0.12);
		}

		.dnth-breadcrumb a {
			display: inline-flex;
			align-items: center;
			gap: 5px;
			color: var(--dnth-primary-dark, #0284c7);
			text-decoration: none;
		}

		.dnth-breadcrumb a:hover {
			color: var(--dnth-text-heading, #0f172a);
		}

		.dnth-single-cats {
			display: flex;
			flex-wrap: wrap;
			justify-content: center;
			gap: 8px;
		}

		.dnth-single-cats a {
			font-family: 'JetBrains Mono', monospace;
			font-size: 11.5px;
			font-weight: 600;
			text-transform: uppercase;
			letter-spacing: 0.5px;
			padding: 4px 11px;
			border-radius: 6px;
			background: var(--dnth-primary-soft, #e0f2fe);
			border: 1px solid var(--dnth-primary-border, #bae6fd);
			color: var(--dnth-primary-dark, #0284c7);
			text-decoration: none;
			transition: all 0.2s cubic-bezier(0.22, 1, 0.36, 1);
		}

		.dnth-single-cats a:hover {
			background: #0ea5e9;
			border-color: #0ea5e9;
			color: #ffffff;
		}

		.dnth-single-title {
			font-size: clamp(28px, 4.2vw, 44px);
			font-weight: 800;
			letter-spacing: -0.9px;
			line-height: 1.15;
			margin: 0;
			color: var(--dnth-text-heading, #0f172a);
		}

		.dnth-single-meta {
			display: flex;
			align-items: center;
			justify-content: center;
			flex-wrap: wrap;
			gap: 10px 14px;
			font-size: 13px;
			font-weight: 600;
			color: var(--dnth-text-muted, #64748b);
		}

		.dnth-single-author {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			color: var(--dnth-text-heading, #0f172a);
			text-decoration: none;
		}

		.dnth-single-author img {
			width: 28px;
			height: 28px;
			border-radius: 50%;
			border: 1px solid var(--dnth-border, #e2e8f0);
		}

		.dnth-single-author a {
			color: inherit;
			text-decoration: none;
		}

		.dnth-single-author a:hover {
			color: var(--dnth-primary-dark, #0284c7);
		}

		/* Main Post Layout */
		.dnth-single-section {
			padding: 60px 0 84px;
		}

		.dnth-single-layout {
			display: grid;
			grid-template-columns: minmax(0, 1fr) 340px;
			gap: 40px;
			align-items: start;
		}

		.dnth-article-card {
			background: var(--dnth-bg-surface, #ffffff);
			border: 1px solid var(--dnth-border, #e2e8f0);
			border-radius: 18px;
			overflow: hidden;
		}

		.dnth-article-cover {
			aspect-ratio: 16 / 9;
			background: var(--dnth-bg-subtle, #f1f5f9);
			border-bottom: 1px solid var(--dnth-border, #e2e8f0);
			overflow: hidden;
		}

		.dnth-article-cover img {
			width: 100%;
			height: 100%;
			object-fit: cover;
			display: block;
		}

		.dnth-article-body {
			padding: 32px;
			font-size: 16px;
			line-height: 1.8;
			color: var(--dnth-text-body, #475569);
		}

		.dnth-article-body h2,
		.dnth-article-body h3,
		.dnth-article-body h4 {
			color: var(--dnth-text-heading, #0f172a);
			font-weight: 800;
			letter-spacing: -0.4px;
			line-height: 1.28;
			margin: 28px 0 12px;
		}

		.dnth-article-body h2 { font-size: clamp(22px, 2.8vw, 28px); }
		.dnth-article-body h3 { font-size: clamp(18px, 2.2vw, 22px); }

		.dnth-article-body p {
			margin: 0 0 18px;
		}

		.dnth-article-body a {
			color: var(--dnth-primary-dark, #0284c7);
			text-decoration: underline;
			text-underline-offset: 3px;
		}

		/* ==========================================================================
		   PREMIUM CODE BLOCK WRAPPER & COPY BUTTON
		   ========================================================================== */
		.dnth-code-wrapper {
			margin: 24px 0;
			border-radius: 14px;
			background: #0b1120;
			border: 1px solid rgba(255, 255, 255, 0.12);
			overflow: hidden;
		}

		[data-dnth-theme="dark"] .dnth-code-wrapper {
			background: #03060e;
			border-color: rgba(255, 255, 255, 0.14);
		}

		.dnth-code-toolbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			padding: 10px 14px;
			background: rgba(255, 255, 255, 0.04);
			border-bottom: 1px solid rgba(255, 255, 255, 0.08);
		}

		.dnth-code-meta {
			display: inline-flex;
			align-items: center;
			gap: 8px;
		}

		.dnth-code-dots {
			display: inline-flex;
			align-items: center;
			gap: 5px;
		}

		.dnth-code-dots span {
			width: 8px;
			height: 8px;
			border-radius: 50%;
		}

		.dnth-code-lang {
			font-family: 'JetBrains Mono', monospace;
			font-size: 11px;
			font-weight: 600;
			text-transform: uppercase;
			letter-spacing: 0.6px;
			color: #94a3b8;
		}

		.dnth-code-copy-btn {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			padding: 5px 10px;
			border-radius: 7px;
			background: rgba(255, 255, 255, 0.07);
			border: 1px solid rgba(255, 255, 255, 0.12);
			color: #e2e8f0;
			font-family: 'JetBrains Mono', monospace;
			font-size: 11px;
			font-weight: 600;
			cursor: pointer;
			transition: all 0.2s cubic-bezier(0.22, 1, 0.36, 1);
		}

		.dnth-code-copy-btn:hover {
			background: rgba(56, 189, 248, 0.16);
			border-color: rgba(56, 189, 248, 0.45);
			color: #7dd3fc;
		}

		.dnth-code-copy-btn.dnth-copied {
			background: rgba(16, 185, 129, 0.18);
			border-color: rgba(16, 185, 129, 0.45);
			color: #34d399;
		}

		.dnth-code-wrapper pre {
			margin: 0 !important;
			padding: 18px 20px !important;
			background: transparent !important;
			border: none !important;
			border-radius: 0 !important;
			color: #e2e8f0;
			overflow-x: auto;
			font-family: 'JetBrains Mono', monospace;
			font-size: 13px;
			line-height: 1.72;
			tab-size: 4;
		}

		.dnth-article-body pre {
			background: #0b1120;
			color: #e2e8f0;
			border: 1px solid rgba(255, 255, 255, 0.12);
			border-radius: 14px;
			padding: 18px 20px;
			overflow-x: auto;
			font-family: 'JetBrains Mono', monospace;
			font-size: 13px;
			line-height: 1.72;
			margin: 22px 0;
		}

		.dnth-article-body code {
			font-family: 'JetBrains Mono', monospace;
			font-size: 0.9em;
			padding: 2px 6px;
			border-radius: 6px;
			background: var(--dnth-bg-subtle, #f1f5f9);
			color: var(--dnth-text-heading, #0f172a);
		}

		.dnth-article-body pre code {
			background: transparent;
			color: inherit;
			padding: 0;
			font-size: inherit;
		}

		.dnth-article-body blockquote {
			margin: 24px 0;
			padding: 16px 20px;
			border-left: 3.5px solid var(--dnth-primary, #0ea5e9);
			background: var(--dnth-bg-subtle, #f1f5f9);
			border-radius: 0 12px 12px 0;
			color: var(--dnth-text-heading, #0f172a);
		}

		.dnth-page-links {
			margin-top: 24px;
			padding-top: 18px;
			border-top: 1px solid var(--dnth-border, #e2e8f0);
			font-weight: 700;
			font-size: 14px;
		}

		/* Related Posts */
		.dnth-related-box {
			margin-top: 36px;
		}

		.dnth-related-heading {
			font-size: 22px;
			font-weight: 800;
			letter-spacing: -0.4px;
			margin: 0 0 20px;
			color: var(--dnth-text-heading, #0f172a);
		}

		.dnth-related-grid {
			display: grid;
			grid-template-columns: repeat(2, minmax(0, 1fr));
			gap: 22px;
		}

		.dnth-related-card {
			background: var(--dnth-bg-surface, #ffffff);
			border: 1px solid var(--dnth-border, #e2e8f0);
			border-radius: 14px;
			overflow: hidden;
			display: flex;
			flex-direction: column;
			transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.25s cubic-bezier(0.22, 1, 0.36, 1);
		}

		.dnth-related-card:hover {
			transform: translateY(-4px);
			border-color: var(--dnth-primary, #0ea5e9);
		}

		.dnth-related-cover {
			aspect-ratio: 16 / 9;
			background: linear-gradient(135deg, #0b1120, #0284c7);
			overflow: hidden;
			border-bottom: 1px solid var(--dnth-border, #e2e8f0);
		}

		.dnth-related-cover img {
			width: 100%;
			height: 100%;
			object-fit: cover;
			display: block;
		}

		.dnth-related-body {
			padding: 18px;
			display: flex;
			flex-direction: column;
			gap: 8px;
		}

		.dnth-related-cat {
			font-family: 'JetBrains Mono', monospace;
			font-size: 11px;
			font-weight: 600;
			color: var(--dnth-primary-dark, #0284c7);
			text-decoration: none;
		}

		.dnth-related-title {
			font-size: 16px;
			font-weight: 700;
			line-height: 1.38;
			margin: 0;
			color: var(--dnth-text-heading, #0f172a);
		}

		.dnth-related-title a {
			color: inherit;
			text-decoration: none;
		}

		.dnth-related-card:hover .dnth-related-title a {
			color: var(--dnth-primary-dark, #0284c7);
		}

		/* Sidebar */
		.dnth-sidebar {
			display: flex;
			flex-direction: column;
			gap: 22px;
		}

		.dnth-sidebar .widget {
			background: var(--dnth-bg-surface, #ffffff);
			border: 1px solid var(--dnth-border, #e2e8f0);
			border-radius: 16px;
			padding: 22px;
		}

		.dnth-sidebar .widget-title {
			font-size: 15.5px;
			font-weight: 700;
			letter-spacing: -0.2px;
			margin: 0 0 14px;
			padding-bottom: 10px;
			border-bottom: 1px solid var(--dnth-border, #e2e8f0);
			color: var(--dnth-text-heading, #0f172a);
		}

		.dnth-sidebar .widget ul {
			list-style: none;
			margin: 0;
			padding: 0;
			display: flex;
			flex-direction: column;
			gap: 10px;
			font-size: 14px;
		}

		.dnth-sidebar .widget a {
			color: var(--dnth-text-body, #475569);
			text-decoration: none;
		}

		.dnth-sidebar .widget a:hover {
			color: var(--dnth-primary-dark, #0284c7);
		}

		@media (max-width: 1024px) {
			.dnth-single-layout {
				grid-template-columns: 1fr;
				gap: 32px;
			}
		}

		@media (max-width: 768px) {
			.dnth-single-hero {
				padding: 44px 0 38px;
			}
			.dnth-single-section {
				padding: 44px 0 68px;
			}
			.dnth-article-body {
				padding: 22px 18px;
				font-size: 15px;
			}
		}

		@media (max-width: 600px) {
			.dnth-related-grid {
				grid-template-columns: 1fr;
			}
		}
	</style>

	<main id="primary" class="site-main">

		<section class="dnth-single-hero" aria-label="<?php esc_attr_e( 'Post header and breadcrumb', 'devnahian' ); ?>">
			<div class="dnth-container dnth-single-hero-inner">
				<nav class="dnth-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'devnahian' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
						<span><?php esc_html_e( 'Home', 'devnahian' ); ?></span>
					</a>
					<span aria-hidden="true">/</span>
					<a href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ); ?>">
						<?php esc_html_e( 'Blog', 'devnahian' ); ?>
					</a>
					<span aria-hidden="true">/</span>
					<span><?php the_title(); ?></span>
				</nav>

				<?php if ( ! empty( $categories ) ) : ?>
					<div class="dnth-single-cats">
						<?php
						foreach ( $categories as $cat ) {
							echo '<a href="' . esc_url( get_category_link( $cat->term_id ) ) . '">' . esc_html( $cat->name ) . '</a>';
						}
						?>
					</div>
				<?php endif; ?>

				<h1 class="dnth-single-title"><?php the_title(); ?></h1>

				<div class="dnth-single-meta">
					<span class="dnth-single-author">
						<?php echo wp_kses_post( get_avatar( $author_id, 56 ) ); ?>
						<a href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>">
							<?php echo esc_html( get_the_author() ); ?>
						</a>
					</span>
					<span aria-hidden="true">&bull;</span>
					<span>
						<?php
						printf(
							/* translators: %s: Post last modified date. */
							esc_html__( 'Updated: %s', 'devnahian' ),
							esc_html( get_the_modified_date() )
						);
						?>
					</span>
					<span aria-hidden="true">&bull;</span>
					<span>
						<?php
						printf(
							/* translators: %d: Estimated reading time in minutes. */
							esc_html( _n( 'Reading Time: %d min', 'Reading Time: %d mins', $reading_time, 'devnahian' ) ),
							absint( $reading_time )
						);
						?>
					</span>
				</div>
			</div>
		</section>

		<!-- Post Content -->
		<section class="dnth-single-section">
			<div class="dnth-container">
				<div class="dnth-single-layout">
					<div>
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'dnth-article-card' ); ?>>
							<?php if ( has_post_thumbnail() ) : ?>
								<div class="dnth-article-cover">
									<?php the_post_thumbnail( 'full', array( 'loading' => 'lazy' ) ); ?>
								</div>
							<?php endif; ?>

							<div class="dnth-article-body">
								<?php
								the_content();

								wp_link_pages(
									array(
										'before' => '<div class="dnth-page-links">' . esc_html__( 'Pages:', 'devnahian' ),
										'after'  => '</div>',
									)
								);
								?>
							</div>
						</article><!-- #post-<?php the_ID(); ?> -->

						<?php
						// Related Posts via standard WP_Query (WPCS compliant & object-cached).
						$current_post_id = get_the_ID();
						$category_ids    = wp_get_post_categories( $current_post_id );

						if ( ! empty( $category_ids ) ) :
							$related_query = new WP_Query(
								array(
									'post_type'           => 'post',
									'post_status'         => 'publish',
									'category__in'        => $category_ids,
									'post__not_in'        => array( $current_post_id ),
									'posts_per_page'      => 4,
									'ignore_sticky_posts' => true,
									'no_found_rows'       => true,
								)
							);

							if ( $related_query->have_posts() ) :
								?>
								<div class="dnth-related-box">
									<h3 class="dnth-related-heading"><?php esc_html_e( 'Related Posts', 'devnahian' ); ?></h3>
									<div class="dnth-related-grid">
										<?php
										while ( $related_query->have_posts() ) :
											$related_query->the_post();
											$post_categories = get_the_category();
											$first_cat       = ! empty( $post_categories ) ? $post_categories[0] : null;
											?>
											<article class="dnth-related-card">
												<div class="dnth-related-cover">
													<a href="<?php the_permalink(); ?>">
														<?php
														if ( has_post_thumbnail() ) {
															the_post_thumbnail(
																'medium_large',
																array(
																	'loading' => 'lazy',
																)
															);
														} else {
															echo '<img src="' . esc_url( get_template_directory_uri() . '/assets/img/default.jpg' ) . '" alt="' . esc_attr( get_the_title() ) . '" loading="lazy">';
														}
														?>
													</a>
												</div>
												<div class="dnth-related-body">
													<?php if ( $first_cat ) : ?>
														<a class="dnth-related-cat" href="<?php echo esc_url( get_category_link( $first_cat->term_id ) ); ?>">
															<?php echo esc_html( $first_cat->name ); ?>
														</a>
													<?php endif; ?>
													<h4 class="dnth-related-title">
														<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
													</h4>
												</div>
											</article>
											<?php
										endwhile;
										wp_reset_postdata();
										?>
									</div>
								</div>
								<?php
							endif;
						endif;
						?>
					</div>

					<aside class="dnth-sidebar" aria-label="<?php esc_attr_e( 'Post Sidebar', 'devnahian' ); ?>">
						<?php get_sidebar(); ?>
					</aside>
				</div>
			</div>
		</section>

	</main><!-- #main -->

	<script>
		document.addEventListener('DOMContentLoaded', function () {
			const articleBody = document.querySelector('.dnth-article-body');
			if (!articleBody) return;

			const copySvg = '<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>';
			const checkSvg = '<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>';

			function detectLang(preEl, codeEl) {
				const cls = ((codeEl ? codeEl.className : '') + ' ' + preEl.className).toLowerCase();
				const match = cls.match(/(?:language-|lang-)([a-z0-9_-]+)/);
				if (match && match[1]) return match[1];
				const text = (codeEl ? codeEl.textContent : preEl.textContent) || '';
				if (/<\?php/.test(text)) return 'php';
				if (/\b(const|let|var|function|=>|document\.|window\.)\b/.test(text)) return 'js';
				if (/^\s*[.#a-zA-Z0-9_-]+\s*\{[^}]*\}/m.test(text) && !/;\s*$/.test(text.trim().split('\n')[0])) return 'css';
				if (/<\/?[a-z][\s\S]*>/i.test(text)) return 'html';
				return 'code';
			}

			articleBody.querySelectorAll('pre').forEach(function (pre) {
				if (pre.closest('.dnth-code-wrapper')) return;

				const codeEl = pre.querySelector('code');
				const langLabel = detectLang(pre, codeEl);

				const wrapper = document.createElement('div');
				wrapper.className = 'dnth-code-wrapper';

				const toolbar = document.createElement('div');
				toolbar.className = 'dnth-code-toolbar';

				const meta = document.createElement('div');
				meta.className = 'dnth-code-meta';
				meta.innerHTML =
					'<span class="dnth-code-dots" aria-hidden="true">' +
						'<span style="background:#ef4444;"></span>' +
						'<span style="background:#f59e0b;"></span>' +
						'<span style="background:#10b981;"></span>' +
					'</span>' +
					'<span class="dnth-code-lang"></span>';
				meta.querySelector('.dnth-code-lang').textContent = langLabel;

				const copyBtn = document.createElement('button');
				copyBtn.type = 'button';
				copyBtn.className = 'dnth-code-copy-btn';
				copyBtn.setAttribute('aria-label', '<?php echo esc_attr__( 'Copy code to clipboard', 'devnahian' ); ?>');
				copyBtn.innerHTML = copySvg + '<span><?php echo esc_js( __( 'Copy', 'devnahian' ) ); ?></span>';

				copyBtn.addEventListener('click', function () {
					const rawCode = (codeEl ? codeEl.textContent : pre.textContent) || '';

					function onSuccess() {
						copyBtn.classList.add('dnth-copied');
						copyBtn.innerHTML = checkSvg + '<span><?php echo esc_js( __( 'Copied', 'devnahian' ) ); ?></span>';
						setTimeout(function () {
							copyBtn.classList.remove('dnth-copied');
							copyBtn.innerHTML = copySvg + '<span><?php echo esc_js( __( 'Copy', 'devnahian' ) ); ?></span>';
						}, 2000);
					}

					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(rawCode).then(onSuccess).catch(function () {
							fallbackCopy(rawCode, onSuccess);
						});
					} else {
						fallbackCopy(rawCode, onSuccess);
					}
				});

				toolbar.appendChild(meta);
				toolbar.appendChild(copyBtn);

				pre.parentNode.insertBefore(wrapper, pre);
				wrapper.appendChild(toolbar);
				wrapper.appendChild(pre);
			});

			function fallbackCopy(text, cb) {
				const ta = document.createElement('textarea');
				ta.value = text;
				ta.setAttribute('readonly', '');
				ta.style.position = 'fixed';
				ta.style.opacity = '0';
				document.body.appendChild(ta);
				ta.select();
				try {
					document.execCommand('copy');
					if (cb) cb();
				} catch (err) {}
				document.body.removeChild(ta);
			}
		});
	</script>

	<?php
endwhile;

get_footer();
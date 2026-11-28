<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package devnahian
 */

get_header();
?>

<style>
	/* ==========================================================================
	   DNTH 404 PAGE STYLES (LIGHT DEFAULT + DARK THEME, ZERO SHADOWS)
	   ========================================================================== */
	.dnth-404-section {
		position: relative;
		background:
			radial-gradient(ellipse 65% 75% at 85% 15%, rgba(14, 165, 233, 0.16), transparent 60%),
			radial-gradient(ellipse 55% 70% at 15% 88%, rgba(99, 102, 241, 0.14), transparent 60%),
			linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
		padding: 84px 0 96px;
		overflow: hidden;
	}

	[data-dnth-theme="dark"] .dnth-404-section {
		background:
			radial-gradient(ellipse 65% 75% at 85% 15%, rgba(56, 189, 248, 0.18), transparent 60%),
			radial-gradient(ellipse 55% 70% at 15% 88%, rgba(129, 140, 248, 0.16), transparent 60%),
			linear-gradient(180deg, #0b1120 0%, #050811 100%);
	}

	.dnth-404-section::before {
		content: "";
		position: absolute;
		inset: 0;
		background-image: radial-gradient(rgba(15, 23, 42, 0.085) 1px, transparent 1px);
		background-size: 24px 24px;
		mask-image: radial-gradient(ellipse at center, #000 35%, transparent 85%);
		-webkit-mask-image: radial-gradient(ellipse at center, #000 35%, transparent 85%);
		pointer-events: none;
	}

	[data-dnth-theme="dark"] .dnth-404-section::before {
		background-image: radial-gradient(rgba(255, 255, 255, 0.065) 1px, transparent 1px);
	}

	.dnth-404-card {
		position: relative;
		z-index: 2;
		max-width: 680px;
		margin: 0 auto;
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 24px;
		padding: 48px 36px;
		text-align: center;
		display: flex;
		flex-direction: column;
		align-items: center;
	}

	[data-dnth-theme="dark"] .dnth-404-card {
		background: rgba(11, 17, 32, 0.92);
		border-color: rgba(255, 255, 255, 0.12);
	}

	.dnth-404-pill {
		display: inline-flex;
		align-items: center;
		gap: 8px;
		padding: 5px 14px;
		border-radius: 999px;
		background: var(--dnth-primary-soft, #e0f2fe);
		border: 1px solid var(--dnth-primary-border, #bae6fd);
		color: var(--dnth-primary-dark, #0284c7);
		font-family: 'JetBrains Mono', monospace;
		font-size: 12px;
		font-weight: 700;
		letter-spacing: 0.4px;
		margin-bottom: 18px;
	}

	.dnth-404-dot {
		width: 7px;
		height: 7px;
		border-radius: 50%;
		background: var(--dnth-primary, #0ea5e9);
	}

	.dnth-404-code {
		font-size: clamp(64px, 12vw, 108px);
		font-weight: 800;
		line-height: 1;
		letter-spacing: -3px;
		margin: 0 0 12px;
		background: linear-gradient(95deg, #0284c7 0%, #4f46e5 55%, #9333ea 100%);
		-webkit-background-clip: text;
		-webkit-text-fill-color: transparent;
	}

	[data-dnth-theme="dark"] .dnth-404-code {
		background: linear-gradient(95deg, #38bdf8 0%, #818cf8 55%, #c084fc 100%);
		-webkit-background-clip: text;
		-webkit-text-fill-color: transparent;
	}

	.dnth-404-title {
		font-size: clamp(24px, 3.6vw, 34px);
		font-weight: 800;
		letter-spacing: -0.6px;
		line-height: 1.22;
		margin: 0 0 12px;
		color: var(--dnth-text-heading, #0f172a);
	}

	.dnth-404-text {
		font-size: 15.5px;
		line-height: 1.7;
		color: var(--dnth-text-body, #475569);
		max-width: 500px;
		margin: 0 0 28px;
	}

	/* Styled WordPress Search Form */
	.dnth-404-search {
		width: 100%;
		max-width: 480px;
		margin-bottom: 28px;
	}

	.dnth-404-search .search-form {
		display: flex;
		align-items: stretch;
		gap: 8px;
		width: 100%;
	}

	.dnth-404-search label {
		flex: 1;
		margin: 0;
		display: flex;
	}

	.dnth-404-search .search-field {
		width: 100%;
		min-height: 46px;
		padding: 10px 16px;
		border-radius: 12px;
		background: var(--dnth-bg-subtle, #f1f5f9);
		border: 1px solid var(--dnth-border-strong, #cbd5e1);
		color: var(--dnth-text-heading, #0f172a);
		font-family: inherit;
		font-size: 14px;
		font-weight: 500;
		outline: none;
		transition: border-color 0.2s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-404-search .search-field::placeholder {
		color: var(--dnth-text-muted, #64748b);
	}

	.dnth-404-search .search-field:focus {
		background: var(--dnth-bg-surface, #ffffff);
		border-color: var(--dnth-primary, #0ea5e9);
	}

	.dnth-404-search .search-submit {
		min-height: 46px;
		padding: 10px 20px;
		border-radius: 12px;
		background: linear-gradient(135deg, #0ea5e9, #3b82f6);
		color: #ffffff;
		border: 1px solid transparent;
		font-family: inherit;
		font-size: 14px;
		font-weight: 700;
		cursor: pointer;
		white-space: nowrap;
		transition: all 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-404-search .search-submit:hover {
		background: linear-gradient(135deg, #0284c7, #2563eb);
		transform: translateY(-1px);
	}

	/* Action Buttons */
	.dnth-404-actions {
		display: flex;
		align-items: center;
		justify-content: center;
		flex-wrap: wrap;
		gap: 10px;
	}

	@media (max-width: 600px) {
		.dnth-404-section {
			padding: 56px 0 72px;
		}
		.dnth-404-card {
			padding: 34px 20px;
		}
		.dnth-404-search .search-form {
			flex-direction: column;
		}
		.dnth-404-search .search-submit,
		.dnth-404-actions .dnth-btn {
			width: 100%;
		}
		.dnth-404-actions {
			width: 100%;
			flex-direction: column;
		}
	}
</style>

<main id="primary" class="site-main">
	<section class="dnth-404-section error-404 not-found">
		<div class="dnth-container">
			<div class="dnth-404-card">
				<span class="dnth-404-pill">
					<span class="dnth-404-dot" aria-hidden="true"></span>
					<span><?php esc_html_e( 'ERROR 404 • PAGE NOT FOUND', 'devnahian' ); ?></span>
				</span>

				<div class="dnth-404-code" aria-hidden="true">404</div>

				<header class="page-header">
					<h1 class="dnth-404-title"><?php esc_html_e( 'Oops! That page can’t be found.', 'devnahian' ); ?></h1>
				</header><!-- .page-header -->

				<p class="dnth-404-text">
					<?php esc_html_e( 'It looks like nothing was found at this location. Maybe try a search or jump back to one of the main sections below.', 'devnahian' ); ?>
				</p>

				<div class="dnth-404-search">
					<?php get_search_form(); ?>
				</div>

				<div class="dnth-404-actions">
					<a class="dnth-btn dnth-btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
						<span><?php esc_html_e( 'Back to Home', 'devnahian' ); ?></span>
					</a>
					<a class="dnth-btn dnth-btn-outline" href="<?php echo esc_url( home_url( '/#dnth-courses' ) ); ?>">
						<span><?php esc_html_e( 'Browse Courses', 'devnahian' ); ?></span>
					</a>
					<a class="dnth-btn dnth-btn-outline" href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ); ?>">
						<span><?php esc_html_e( 'Read Blog', 'devnahian' ); ?></span>
					</a>
				</div>
			</div>
		</div>
	</section><!-- .error-404 -->
</main><!-- #main -->

<?php
get_footer();
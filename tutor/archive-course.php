<?php
/**
 * Template for displaying courses
 *
 * @package Tutor\Templates
 * @subpackage CourseArchive
 * @author Themeum <support@themeum.com>
 * @link https://themeum.com
 * @since 1.5.8
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use TUTOR\Input;

if ( ! function_exists( 'tutor_utils' ) || ! function_exists( 'tutor_load_template' ) ) {
	get_header();
	get_footer();
	return;
}

tutor_utils()->tutor_custom_header();

$course_post_type = function_exists( 'tutor' ) ? tutor()->course_post_type : 'courses';
$course_counts    = wp_count_posts( $course_post_type );
$published_count  = isset( $course_counts->publish ) ? (int) $course_counts->publish : 0;
?>

<style>
	/* ==========================================================================
	   DNTH TUTOR LMS COURSE ARCHIVE STYLES (LIGHT DEFAULT + DARK THEME, ZERO SHADOWS)
	   ========================================================================== */
	.dnth-courses-hero {
		position: relative;
		background:
			radial-gradient(ellipse 65% 80% at 88% 15%, rgba(14, 165, 233, 0.16), transparent 60%),
			radial-gradient(ellipse 55% 70% at 10% 90%, rgba(99, 102, 241, 0.13), transparent 60%),
			linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
		padding: 60px 0 52px;
		overflow: hidden;
	}

	[data-dnth-theme="dark"] .dnth-courses-hero {
		background:
			radial-gradient(ellipse 65% 80% at 88% 15%, rgba(56, 189, 248, 0.18), transparent 60%),
			radial-gradient(ellipse 55% 70% at 10% 90%, rgba(129, 140, 248, 0.15), transparent 60%),
			linear-gradient(180deg, #0b1120 0%, #050811 100%);
	}

	.dnth-courses-hero::before {
		content: "";
		position: absolute;
		inset: 0;
		background-image: radial-gradient(rgba(15, 23, 42, 0.085) 1px, transparent 1px);
		background-size: 24px 24px;
		mask-image: linear-gradient(to bottom, #000 15%, transparent 95%);
		-webkit-mask-image: linear-gradient(to bottom, #000 15%, transparent 95%);
		pointer-events: none;
	}

	[data-dnth-theme="dark"] .dnth-courses-hero::before {
		background-image: radial-gradient(rgba(255, 255, 255, 0.065) 1px, transparent 1px);
	}

	.dnth-courses-hero::after {
		content: "";
		position: absolute;
		left: 0;
		right: 0;
		bottom: 0;
		height: 1px;
		background: linear-gradient(90deg, transparent, rgba(14, 165, 233, 0.35), rgba(99, 102, 241, 0.35), transparent);
		pointer-events: none;
	}

	.dnth-courses-hero-inner {
		position: relative;
		z-index: 2;
		max-width: 820px;
		margin: 0 auto;
		display: flex;
		flex-direction: column;
		align-items: center;
		text-align: center;
		gap: 16px;
	}

	.dnth-courses-meta-bar {
		display: inline-flex;
		align-items: center;
		justify-content: center;
		flex-wrap: wrap;
		gap: 10px;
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

	.dnth-courses-count-pill {
		font-family: 'JetBrains Mono', monospace;
		font-size: 11.5px;
		font-weight: 700;
		padding: 6px 12px;
		border-radius: 999px;
		background: var(--dnth-primary-soft, #e0f2fe);
		border: 1px solid var(--dnth-primary-border, #bae6fd);
		color: var(--dnth-primary-dark, #0284c7);
	}

	.dnth-courses-hero h1 {
		font-size: clamp(30px, 4.4vw, 46px);
		font-weight: 800;
		letter-spacing: -0.9px;
		line-height: 1.15;
		margin: 0;
		color: var(--dnth-text-heading, #0f172a);
	}

	.dnth-courses-hero p {
		margin: 0;
		max-width: 600px;
		font-size: 15.5px;
		line-height: 1.7;
		color: var(--dnth-text-body, #475569);
	}

	.dnth-course-archive-wrap {
		padding: 52px 0 84px;
	}

	.dnth-course-archive-wrap .tutor-course-archive-page,
	.dnth-course-archive-wrap .tutor-wrap {
		padding-top: 0 !important;
		padding-bottom: 0 !important;
	}

	.dnth-course-archive-wrap .tutor-course-filter-wrapper,
	.dnth-course-archive-wrap .tutor-course-grid-item .tutor-card {
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 16px;
		transition: border-color 0.2s cubic-bezier(0.22, 1, 0.36, 1), transform 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-course-archive-wrap .tutor-course-grid-item .tutor-card:hover {
		border-color: var(--dnth-primary, #0ea5e9);
		transform: translateY(-3px);
	}

	.dnth-course-archive-wrap .tutor-card-body,
	.dnth-course-archive-wrap .tutor-card-footer {
		color: var(--dnth-text-body, #475569);
	}

	.dnth-course-archive-wrap .tutor-card-body a,
	.dnth-course-archive-wrap .tutor-course-name a,
	.dnth-course-archive-wrap .tutor-color-black {
		color: var(--dnth-text-heading, #0f172a) !important;
	}

	[data-dnth-theme="dark"] .dnth-course-archive-wrap .tutor-card,
	[data-dnth-theme="dark"] .dnth-course-archive-wrap .tutor-course-filter-wrapper {
		background: var(--dnth-bg-surface, #0b1120);
		border-color: var(--dnth-border, rgba(255, 255, 255, 0.1));
	}

	@media (max-width: 768px) {
		.dnth-courses-hero {
			padding: 44px 0 38px;
		}
		.dnth-course-archive-wrap {
			padding: 36px 0 68px;
		}
	}
</style>

<main id="primary" class="site-main">

	<section class="dnth-courses-hero" aria-label="<?php esc_attr_e( 'Courses Archive Header and Breadcrumb', 'devnahian' ); ?>">
		<div class="dnth-container dnth-courses-hero-inner">
			<div class="dnth-courses-meta-bar">
				<nav class="dnth-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'devnahian' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
						<span><?php esc_html_e( 'Home', 'devnahian' ); ?></span>
					</a>
					<span aria-hidden="true">/</span>
					<span><?php esc_html_e( 'Courses', 'devnahian' ); ?></span>
				</nav>

				<?php if ( $published_count > 0 ) : ?>
					<span class="dnth-courses-count-pill">
						<?php
						printf(
							/* translators: %d: Number of published courses. */
							esc_html( _n( '%d Course', '%d Courses', $published_count, 'devnahian' ) ),
							absint( $published_count )
						);
						?>
					</span>
				<?php endif; ?>
			</div>

			<h1><?php esc_html_e( 'Courses', 'devnahian' ); ?></h1>
			<p><?php esc_html_e( 'Practical WordPress, Elementor, WooCommerce, and web development courses.', 'devnahian' ); ?></p>
		</div>
	</section>

	<div class="dnth-course-archive-wrap">
		<?php
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$get = ( isset( $_GET['course_filter'] ) && class_exists( '\TUTOR\Input' ) )
			? Input::sanitize_array( wp_unslash( $_GET ) ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			: array();

		$has_custom_filter = false;
		if ( isset( $get['course_filter'] ) && class_exists( '\Tutor\Course_Filter' ) ) {
			$filter            = ( new \Tutor\Course_Filter( false ) )->load_listing( $get, true );
			$has_custom_filter = true;
			query_posts( $filter ); // phpcs:ignore WordPress.WP.DiscouragedFunctions.query_posts_query_posts
		}

		// Load the template.
		tutor_load_template(
			'archive-course-init',
			array_merge(
				$get,
				array(
					'course_filter'     => (bool) tutor_utils()->get_option( 'course_archive_filter', false ),
					'supported_filters' => tutor_utils()->get_option( 'supported_course_filters', array() ),
					'loop_content_only' => false,
				)
			)
		);

		if ( $has_custom_filter ) {
			wp_reset_query(); // phpcs:ignore WordPress.WP.DiscouragedFunctions.wp_reset_query_wp_reset_query
		}
		?>
	</div>

</main><!-- #main -->

<?php
tutor_utils()->tutor_custom_footer();
<?php
/**
 * Template for displaying single course
 *
 * Place at: wp-content/themes/devnahian/tutor/single-course.php
 *
 * @package Tutor\Templates
 * @subpackage SingleCourse
 * @author Themeum <support@themeum.com>
 * @link https://themeum.com
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'tutor_utils' ) || ! function_exists( 'tutor_load_template' ) ) {
	get_header();
	get_footer();
	return;
}

$course_id     = get_the_ID();
$course_rating = tutor_utils()->get_course_rating( $course_id );
$is_enrolled   = tutor_utils()->is_enrolled( $course_id, get_current_user_id() );

// Prepare course template data for Tutor sub-templates.
$GLOBALS['is_enrolled'] = $is_enrolled;

tutor_utils()->tutor_custom_header();
?>

<style>
	/* ==========================================================================
	   DNTH TUTOR LMS SINGLE COURSE STYLES (LIGHT DEFAULT + DARK THEME, ZERO SHADOWS)
	   ========================================================================== */
	.dnth-course-hero {
		position: relative;
		background:
			radial-gradient(ellipse 65% 80% at 88% 15%, rgba(14, 165, 233, 0.16), transparent 60%),
			radial-gradient(ellipse 55% 70% at 10% 90%, rgba(99, 102, 241, 0.13), transparent 60%),
			linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
		padding: 60px 0 52px;
		overflow: hidden;
	}

	[data-dnth-theme="dark"] .dnth-course-hero {
		background:
			radial-gradient(ellipse 65% 80% at 88% 15%, rgba(56, 189, 248, 0.18), transparent 60%),
			radial-gradient(ellipse 55% 70% at 10% 90%, rgba(129, 140, 248, 0.15), transparent 60%),
			linear-gradient(180deg, #0b1120 0%, #050811 100%);
	}

	.dnth-course-hero::before {
		content: "";
		position: absolute;
		inset: 0;
		background-image: radial-gradient(rgba(15, 23, 42, 0.085) 1px, transparent 1px);
		background-size: 24px 24px;
		mask-image: linear-gradient(to bottom, #000 15%, transparent 95%);
		-webkit-mask-image: linear-gradient(to bottom, #000 15%, transparent 95%);
		pointer-events: none;
	}

	[data-dnth-theme="dark"] .dnth-course-hero::before {
		background-image: radial-gradient(rgba(255, 255, 255, 0.065) 1px, transparent 1px);
	}

	.dnth-course-hero::after {
		content: "";
		position: absolute;
		left: 0;
		right: 0;
		bottom: 0;
		height: 1px;
		background: linear-gradient(90deg, transparent, rgba(14, 165, 233, 0.35), rgba(99, 102, 241, 0.35), transparent);
		pointer-events: none;
	}

	.dnth-course-hero-inner {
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
		transition: color 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-breadcrumb a:hover {
		color: var(--dnth-text-heading, #0f172a);
	}

	.dnth-course-cats {
		display: flex;
		flex-wrap: wrap;
		justify-content: center;
		gap: 8px;
	}

	.dnth-course-cats a {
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

	.dnth-course-cats a:hover {
		background: #0ea5e9;
		border-color: #0ea5e9;
		color: #ffffff;
	}

	.dnth-course-title {
		font-size: clamp(28px, 4.2vw, 44px);
		font-weight: 800;
		letter-spacing: -0.9px;
		line-height: 1.15;
		margin: 0;
		color: var(--dnth-text-heading, #0f172a);
	}

	.dnth-course-hero-meta {
		display: flex;
		align-items: center;
		justify-content: center;
		flex-wrap: wrap;
		gap: 10px 16px;
		font-size: 13px;
		font-weight: 600;
		color: var(--dnth-text-muted, #64748b);
	}

	.dnth-course-instructor-chip {
		display: inline-flex;
		align-items: center;
		gap: 8px;
		color: var(--dnth-text-heading, #0f172a);
	}

	.dnth-course-instructor-chip img {
		width: 28px;
		height: 28px;
		border-radius: 50%;
		border: 1px solid var(--dnth-border, #e2e8f0);
	}

	.dnth-course-rating-pill {
		display: inline-flex;
		align-items: center;
		gap: 5px;
		padding: 3px 10px;
		border-radius: 999px;
		background: rgba(245, 158, 11, 0.14);
		border: 1px solid rgba(245, 158, 11, 0.32);
		color: #d97706;
		font-family: 'JetBrains Mono', monospace;
		font-size: 12px;
		font-weight: 700;
	}

	/* Single Course Main Wrap */
	.dnth-single-course-wrap {
		padding: 56px 0 84px;
	}

	.dnth-single-course-wrap .tutor-wrap,
	.dnth-single-course-wrap .tutor-course-details-page {
		padding-top: 0 !important;
		padding-bottom: 0 !important;
	}

	.dnth-single-course-wrap .tutor-card,
	.dnth-single-course-wrap .tutor-course-enroll-box,
	.dnth-single-course-wrap .tutor-accordion-item {
		background: var(--dnth-bg-surface, #ffffff);
		border-color: var(--dnth-border, #e2e8f0);
	}

	.dnth-single-course-wrap h1,
	.dnth-single-course-wrap h2,
	.dnth-single-course-wrap h3,
	.dnth-single-course-wrap h4,
	.dnth-single-course-wrap .tutor-color-black {
		color: var(--dnth-text-heading, #0f172a) !important;
	}

	.dnth-single-course-wrap p,
	.dnth-single-course-wrap .tutor-color-secondary {
		color: var(--dnth-text-body, #475569);
	}

	@media (max-width: 768px) {
		.dnth-course-hero {
			padding: 44px 0 38px;
		}
		.dnth-single-course-wrap {
			padding: 36px 0 68px;
		}
	}
</style>

<?php do_action( 'tutor_course/single/before/wrap', $course_id ); ?>

<main id="primary" class="site-main">

	<section class="dnth-course-hero" aria-label="<?php esc_attr_e( 'Course Header and Breadcrumb', 'devnahian' ); ?>">
		<div class="dnth-container dnth-course-hero-inner">
			<nav class="dnth-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'devnahian' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
					<span><?php esc_html_e( 'Home', 'devnahian' ); ?></span>
				</a>
				<span aria-hidden="true">/</span>
				<a href="<?php echo esc_url( get_post_type_archive_link( tutor()->course_post_type ) ); ?>">
					<?php esc_html_e( 'Courses', 'devnahian' ); ?>
				</a>
				<span aria-hidden="true">/</span>
				<span><?php the_title(); ?></span>
			</nav>

			<?php
			$course_terms = get_the_terms( $course_id, 'course-category' );
			if ( ! empty( $course_terms ) && ! is_wp_error( $course_terms ) ) :
				?>
				<div class="dnth-course-cats">
					<?php
					foreach ( $course_terms as $term ) {
						$term_link = get_term_link( $term );
						if ( ! is_wp_error( $term_link ) ) {
							echo '<a href="' . esc_url( $term_link ) . '">' . esc_html( $term->name ) . '</a>';
						}
					}
					?>
				</div>
			<?php endif; ?>

			<h1 class="dnth-course-title"><?php the_title(); ?></h1>

			<div class="dnth-course-hero-meta">
				<span class="dnth-course-instructor-chip">
					<?php echo wp_kses_post( get_avatar( get_the_author_meta( 'ID' ), 56 ) ); ?>
					<span><?php echo esc_html( get_the_author() ); ?></span>
				</span>

				<?php if ( $course_rating && isset( $course_rating->rating_avg ) && (float) $course_rating->rating_avg > 0 ) : ?>
					<span aria-hidden="true">&bull;</span>
					<span class="dnth-course-rating-pill">
						<span>&#9733;</span>
						<span><?php echo esc_html( number_format_i18n( (float) $course_rating->rating_avg, 1 ) ); ?></span>
						<?php if ( isset( $course_rating->rating_count ) && (int) $course_rating->rating_count > 0 ) : ?>
							<span>(<?php echo absint( $course_rating->rating_count ); ?>)</span>
						<?php endif; ?>
					</span>
				<?php endif; ?>

				<span aria-hidden="true">&bull;</span>
				<span>
					<?php
					printf(
						/* translators: %s: Course last updated date. */
						esc_html__( 'Updated: %s', 'devnahian' ),
						esc_html( get_the_modified_date() )
					);
					?>
				</span>
			</div>
		</div>
	</section>

	<div class="dnth-single-course-wrap tutor-wrap tutor-course-details-page tutor-container">
		<?php do_action( 'tutor_course/single/before/inner/wrap', $course_id ); ?>

		<div class="tutor-row tutor-gx-xl-5">
			<main class="tutor-col-12 tutor-col-lg-8">
				<?php do_action( 'tutor_course/single/before/content', $course_id ); ?>

				<?php tutor_load_template( 'single.course.thumbnail' ); ?>
				<?php tutor_load_template( 'single.course.course-entry-box' ); ?>
				<?php tutor_load_template( 'single.course.course-details' ); ?>
				<?php tutor_load_template( 'single.course.course-topics' ); ?>
				<?php tutor_load_template( 'single.course.course-instructors' ); ?>
				<?php tutor_load_template( 'single.course.course-target-reviews' ); ?>
				<?php tutor_load_template( 'single.course.course-announcements' ); ?>
				<?php tutor_load_template( 'single.course.course-qna' ); ?>

				<?php do_action( 'tutor_course/single/after/content', $course_id ); ?>
			</main>

			<aside class="tutor-col-12 tutor-col-lg-4" aria-label="<?php esc_attr_e( 'Course Sidebar', 'devnahian' ); ?>">
				<div class="tutor-single-course-sidebar">
					<?php do_action( 'tutor_course/single/before/sidebar', $course_id ); ?>
					<?php tutor_load_template( 'single.course.course-enroll-box' ); ?>
					<?php tutor_load_template( 'single.course.course-requirements' ); ?>
					<?php tutor_load_template( 'single.course.course-tags' ); ?>
					<?php tutor_load_template( 'single.course.course-benefits' ); ?>
					<?php tutor_load_template( 'single.course.course-related-courses' ); ?>
					<?php do_action( 'tutor_course/single/after/sidebar', $course_id ); ?>
				</div>
			</aside>
		</div>

		<?php do_action( 'tutor_course/single/after/inner/wrap', $course_id ); ?>
	</div>

</main><!-- #main -->

<?php do_action( 'tutor_course/single/after/wrap', $course_id ); ?>

<?php
tutor_utils()->tutor_custom_footer();
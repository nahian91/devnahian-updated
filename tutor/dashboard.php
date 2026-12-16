<?php
/**
 * Template for displaying frontend dashboard
 *
 * @package Tutor\Templates
 * @author Themeum <support@themeum.com>
 * @link https://themeum.com
 * @since 1.4.3
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'tutor_utils' ) || ! function_exists( 'tutor' ) ) {
	return;
}

$is_by_short_code = isset( $is_shortcode ) && true === $is_shortcode;
if ( ! $is_by_short_code && ! defined( 'OTLMS_VERSION' ) ) {
	tutor_utils()->tutor_custom_header();
}

global $wp_query;

$dashboard_page_slug = '';
$dashboard_page_name = '';
if ( isset( $wp_query->query_vars['tutor_dashboard_page'] ) && $wp_query->query_vars['tutor_dashboard_page'] ) {
	$dashboard_page_slug = sanitize_key( (string) $wp_query->query_vars['tutor_dashboard_page'] );
	$dashboard_page_name = sanitize_text_field( (string) $wp_query->query_vars['tutor_dashboard_page'] );
}

/**
 * Getting dashboard sub pages.
 */
if ( isset( $wp_query->query_vars['tutor_dashboard_sub_page'] ) && $wp_query->query_vars['tutor_dashboard_sub_page'] ) {
	$sub_page_raw        = sanitize_text_field( (string) $wp_query->query_vars['tutor_dashboard_sub_page'] );
	$dashboard_page_name = $sub_page_raw;
	if ( $dashboard_page_slug ) {
		$dashboard_page_name = $dashboard_page_slug . '/' . $sub_page_raw;
	}
}
$dashboard_page_name = apply_filters( 'tutor_dashboard_sub_page_template', $dashboard_page_name );

$user_id                   = get_current_user_id();
$user                      = $user_id ? get_user_by( 'ID', $user_id ) : null;
$display_name              = $user ? $user->display_name : __( 'Member', 'devnahian' );
$user_email                = $user ? $user->user_email : '';
$member_since              = ( $user && ! empty( $user->user_registered ) )
	? date_i18n( get_option( 'date_format' ), strtotime( (string) $user->user_registered ) )
	: '';
$enable_profile_completion = tutor_utils()->get_option( 'enable_profile_completion' );
$is_instructor             = tutor_utils()->is_instructor();
$role_label                = $is_instructor ? __( 'Instructor', 'devnahian' ) : __( 'Student', 'devnahian' );

$enrolled_courses_count = 0;
if ( function_exists( 'tutor_utils' ) && $user_id ) {
	$enrolled_obj = tutor_utils()->get_enrolled_courses_by_user( $user_id );
	if ( is_object( $enrolled_obj ) && isset( $enrolled_obj->found_posts ) ) {
		$enrolled_courses_count = (int) $enrolled_obj->found_posts;
	} elseif ( is_array( $enrolled_obj ) ) {
		$enrolled_courses_count = count( $enrolled_obj );
	}
}

$active_section_label = $dashboard_page_slug
	? ucwords( str_replace( array( '-', '_' ), ' ', $dashboard_page_slug ) )
	: __( 'Dashboard Overview', 'devnahian' );

// URLs.
$current_url  = trailingslashit( (string) ( tutor()->current_url ?? '' ) );
$footer_url_1 = trailingslashit( tutor_utils()->tutor_dashboard_url( $is_instructor ? 'my-courses' : '' ) );
$footer_url_2 = trailingslashit( tutor_utils()->tutor_dashboard_url( $is_instructor ? 'question-answer' : 'my-quiz-attempts' ) );

// Footer links.
$footer_links = array(
	array(
		'title'      => $is_instructor ? __( 'My Courses', 'tutor' ) : __( 'Dashboard', 'tutor' ),
		'url'        => $footer_url_1,
		'is_active'  => $footer_url_1 === $current_url,
		'icon_class' => 'ttr tutor-icon-dashboard',
	),
	array(
		'title'      => $is_instructor ? __( 'Q&A', 'tutor' ) : __( 'Quiz Attempts', 'tutor' ),
		'url'        => $footer_url_2,
		'is_active'  => $footer_url_2 === $current_url,
		'icon_class' => $is_instructor ? 'ttr tutor-icon-question' : 'ttr tutor-icon-quiz-attempt',
	),
	array(
		'title'      => __( 'Menu', 'tutor' ),
		'url'        => '#',
		'is_active'  => false,
		'icon_class' => 'ttr tutor-icon-hamburger-o tutor-dashboard-menu-toggler',
	),
);

do_action( 'tutor_dashboard/before/wrap' );
?>

<style>
	/* ==========================================================================
	   DNTH TUTOR LMS DASHBOARD STUDIO STYLES (LIGHT DEFAULT + DARK THEME)
	   ========================================================================== */
	.dnth-dash-hero {
		position: relative;
		background:
			radial-gradient(ellipse 65% 80% at 88% 15%, rgba(14, 165, 233, 0.16), transparent 60%),
			radial-gradient(ellipse 55% 70% at 10% 90%, rgba(99, 102, 241, 0.14), transparent 60%),
			linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
		padding: 50px 0 42px;
		overflow: hidden;
	}

	[data-dnth-theme="dark"] .dnth-dash-hero {
		background:
			radial-gradient(ellipse 65% 80% at 88% 15%, rgba(56, 189, 248, 0.18), transparent 60%),
			radial-gradient(ellipse 55% 70% at 10% 90%, rgba(129, 140, 248, 0.16), transparent 60%),
			linear-gradient(180deg, #0b1120 0%, #050811 100%);
	}

	.dnth-dash-hero::before {
		content: "";
		position: absolute;
		inset: 0;
		background-image: radial-gradient(rgba(15, 23, 42, 0.085) 1px, transparent 1px);
		background-size: 24px 24px;
		mask-image: linear-gradient(to bottom, #000 15%, transparent 95%);
		-webkit-mask-image: linear-gradient(to bottom, #000 15%, transparent 95%);
		pointer-events: none;
	}

	[data-dnth-theme="dark"] .dnth-dash-hero::before {
		background-image: radial-gradient(rgba(255, 255, 255, 0.065) 1px, transparent 1px);
	}

	.dnth-dash-hero::after {
		content: "";
		position: absolute;
		left: 0;
		right: 0;
		bottom: 0;
		height: 1px;
		background: linear-gradient(90deg, transparent, rgba(14, 165, 233, 0.4), rgba(99, 102, 241, 0.4), transparent);
		pointer-events: none;
	}

	.dnth-dash-hero-inner {
		position: relative;
		z-index: 2;
		max-width: 840px;
		margin: 0 auto;
		display: flex;
		flex-direction: column;
		align-items: center;
		text-align: center;
		gap: 12px;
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

	.dnth-dash-hero h1 {
		font-size: clamp(28px, 4vw, 40px);
		font-weight: 800;
		letter-spacing: -0.85px;
		line-height: 1.15;
		margin: 0;
		color: var(--dnth-text-heading, #0f172a);
	}

	.dnth-dash-hero-sub {
		margin: 0;
		max-width: 600px;
		font-size: 15px;
		line-height: 1.65;
		color: var(--dnth-text-body, #475569);
	}

	/* Dashboard Container & Layout */
	.dnth-dash-wrap {
		padding: 42px 0 88px;
	}

	.dnth-dash-container {
		width: 100%;
		max-width: 1240px;
		margin: 0 auto;
		padding: 0 22px;
	}

	/* Profile Banner Card */
	.dnth-dash-profile-card {
		position: relative;
		overflow: hidden;
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 22px;
		padding: 24px 28px;
		margin-bottom: 20px;
		display: flex;
		align-items: center;
		justify-content: space-between;
		flex-wrap: wrap;
		gap: 20px;
		box-shadow: 0 10px 28px -12px rgba(15, 23, 42, 0.07);
	}

	.dnth-dash-profile-card::before {
		content: "";
		position: absolute;
		top: 0;
		left: 0;
		right: 0;
		height: 3px;
		background: linear-gradient(90deg, #0ea5e9, #6366f1);
	}

	.dnth-dash-profile-left {
		display: flex;
		align-items: center;
		gap: 18px;
		min-width: 0;
		flex: 1 1 360px;
	}

	.dnth-dash-profile-card .tutor-dashboard-header-avatar {
		width: 72px;
		height: 72px;
		border-radius: 18px;
		overflow: hidden;
		border: 2px solid var(--dnth-primary, #0ea5e9);
		background: var(--dnth-bg-subtle, #f1f5f9);
		display: flex;
		align-items: center;
		justify-content: center;
		flex-shrink: 0;
	}

	.dnth-dash-profile-card .tutor-dashboard-header-avatar img,
	.dnth-dash-profile-card .tutor-avatar {
		width: 100%;
		height: 100%;
		max-width: none;
		border-radius: 0;
		object-fit: cover;
		display: block;
	}

	.dnth-dash-identity-row {
		display: flex;
		align-items: center;
		flex-wrap: wrap;
		gap: 8px;
		margin-bottom: 5px;
	}

	.dnth-dash-role-pill {
		font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		font-size: 11px;
		font-weight: 700;
		text-transform: uppercase;
		letter-spacing: 0.5px;
		padding: 3px 10px;
		border-radius: 999px;
		background: var(--dnth-primary-soft, #e0f2fe);
		border: 1px solid var(--dnth-primary-border, #bae6fd);
		color: var(--dnth-primary-dark, #0284c7);
	}

	.dnth-dash-mini-stat {
		font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		font-size: 11.5px;
		font-weight: 600;
		padding: 3px 10px;
		border-radius: 999px;
		background: var(--dnth-bg-subtle, #f1f5f9);
		border: 1px solid var(--dnth-border, #e2e8f0);
		color: var(--dnth-text-muted, #64748b);
	}

	.dnth-dash-submeta {
		margin-top: 4px;
		font-size: 12.5px;
		color: var(--dnth-text-muted, #64748b);
		display: flex;
		align-items: center;
		flex-wrap: wrap;
		gap: 10px;
	}

	.dnth-dash-profile-card .tutor-dashboard-header-username,
	.dnth-dash-profile-card .tutor-dashboard-header-greetings,
	.dnth-dash-profile-card .tutor-color-black {
		color: var(--dnth-text-heading, #0f172a) !important;
	}

	.dnth-dash-profile-right {
		display: flex;
		align-items: center;
		flex-wrap: wrap;
		gap: 10px;
	}

	.dnth-dash-profile-right .tutor-btn,
	.dnth-dash-profile-right a.tutor-btn {
		display: inline-flex;
		align-items: center;
		justify-content: center;
		gap: 8px;
		min-height: 42px;
		padding: 9px 18px;
		border-radius: 12px;
		background: linear-gradient(135deg, #0ea5e9, #3b82f6);
		color: #ffffff !important;
		border: 1px solid transparent;
		font-size: 13.5px;
		font-weight: 700;
		text-decoration: none;
		transition: all 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-dash-profile-right .tutor-btn:hover,
	.dnth-dash-profile-right a.tutor-btn:hover {
		background: linear-gradient(135deg, #0284c7, #2563eb);
		color: #ffffff !important;
		transform: translateY(-1px);
	}

	/* Quick Summary Strip */
	.dnth-dash-overview-strip {
		display: grid;
		grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
		gap: 14px;
		margin-bottom: 26px;
	}

	.dnth-dash-kpi-tile {
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 16px;
		padding: 15px 18px;
		display: flex;
		flex-direction: column;
		gap: 4px;
	}

	.dnth-dash-kpi-label {
		font-size: 11px;
		font-weight: 800;
		text-transform: uppercase;
		letter-spacing: 0.05em;
		color: var(--dnth-text-muted, #64748b);
	}

	.dnth-dash-kpi-value {
		font-size: 18px;
		font-weight: 800;
		color: var(--dnth-text-heading, #0f172a);
		font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
	}

	/* Main Two-Column Grid */
	.dnth-dash-grid {
		display: grid;
		grid-template-columns: 276px minmax(0, 1fr);
		gap: 28px;
		align-items: start;
	}

	/* Left Sidebar Navigation */
	.dnth-dash-wrap .tutor-dashboard-left-menu {
		position: sticky;
		top: 96px;
	}

	.dnth-dash-wrap .tutor-dashboard-permalinks {
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 18px;
		padding: 12px;
		list-style: none;
		margin: 0;
	}

	.dnth-dash-wrap .tutor-dashboard-menu-item {
		margin-bottom: 4px;
	}

	.dnth-dash-wrap .tutor-dashboard-menu-item:last-child {
		margin-bottom: 0;
	}

	.dnth-dash-wrap .tutor-dashboard-menu-item-link {
		display: flex;
		align-items: center;
		gap: 10px;
		padding: 11px 14px;
		border-radius: 12px;
		color: var(--dnth-text-body, #475569) !important;
		font-size: 14px;
		font-weight: 600;
		text-decoration: none;
		transition: all 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-dash-wrap .tutor-dashboard-menu-item-link:hover {
		background: var(--dnth-bg-subtle, #f1f5f9);
		color: var(--dnth-text-heading, #0f172a) !important;
		transform: translateX(2px);
	}

	.dnth-dash-wrap .tutor-dashboard-menu-item.active .tutor-dashboard-menu-item-link {
		background: linear-gradient(135deg, rgba(14, 165, 233, 0.14), rgba(99, 102, 241, 0.12));
		color: var(--dnth-primary-dark, #0284c7) !important;
		font-weight: 700;
	}

	.dnth-dash-wrap .tutor-dashboard-menu-item-text {
		margin-left: 0 !important;
	}

	.dnth-dash-wrap .tutor-dashboard-menu-divider-header {
		font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		font-size: 10.5px;
		font-weight: 700;
		text-transform: uppercase;
		letter-spacing: 0.7px;
		color: var(--dnth-text-muted, #64748b);
		padding: 14px 14px 6px;
	}

	/* Main Content Surface */
	.dnth-dash-wrap .tutor-dashboard-content {
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 22px;
		padding: 28px;
		color: var(--dnth-text-body, #475569);
		box-shadow: 0 8px 24px -10px rgba(15, 23, 42, 0.05);
	}

	.dnth-dash-wrap .tutor-dashboard-content h1,
	.dnth-dash-wrap .tutor-dashboard-content h2,
	.dnth-dash-wrap .tutor-dashboard-content h3,
	.dnth-dash-wrap .tutor-dashboard-content h4 {
		color: var(--dnth-text-heading, #0f172a);
	}

	[data-dnth-theme="dark"] .dnth-dash-wrap .tutor-card,
	[data-dnth-theme="dark"] .dnth-dash-wrap .tutor-table-wrapper,
	[data-dnth-theme="dark"] .dnth-dash-wrap .tutor-course-card {
		background: var(--dnth-bg-subtle, #111827);
		border-color: var(--dnth-border, rgba(255, 255, 255, 0.1));
	}

	/* Tutor Dashboard Mobile Footer Bar */
	#tutor-dashboard-footer-mobile {
		margin-top: 24px;
		padding: 12px 16px;
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 16px;
	}

	#tutor-dashboard-footer-mobile .dnth-dash-mobile-bar {
		display: flex;
		align-items: center;
		justify-content: space-around;
		gap: 8px;
	}

	#tutor-dashboard-footer-mobile a {
		display: inline-flex;
		align-items: center;
		gap: 6px;
		padding: 9px 14px;
		border-radius: 11px;
		color: var(--dnth-text-body, #475569);
		font-size: 13px;
		font-weight: 700;
		text-decoration: none;
		transition: all 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	#tutor-dashboard-footer-mobile a.active,
	#tutor-dashboard-footer-mobile a:hover {
		background: var(--dnth-primary-soft, #e0f2fe);
		color: var(--dnth-primary-dark, #0284c7);
	}

	@media (max-width: 960px) {
		.dnth-dash-grid {
			grid-template-columns: 1fr;
			gap: 22px;
		}
		.dnth-dash-wrap .tutor-dashboard-left-menu {
			position: static;
		}
	}

	@media (max-width: 768px) {
		.dnth-dash-hero {
			padding: 40px 0 34px;
		}
		.dnth-dash-wrap {
			padding: 32px 0 76px;
		}
		.dnth-dash-profile-card,
		.dnth-dash-wrap .tutor-dashboard-content {
			padding: 20px 18px;
		}
	}

	@media (max-width: 600px) {
		.dnth-dash-container {
			padding: 0 16px;
		}
		.dnth-dash-profile-right,
		.dnth-dash-profile-right .tutor-btn {
			width: 100%;
		}
	}
</style>

<?php if ( ! $is_by_short_code ) : ?>
<main id="primary" class="site-main">
<?php endif; ?>

<section class="dnth-dash-hero" aria-label="<?php esc_attr_e( 'Dashboard Header and Breadcrumb', 'devnahian' ); ?>">
	<div class="dnth-container dnth-dash-hero-inner">
		<nav class="dnth-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'devnahian' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
				<span><?php esc_html_e( 'Home', 'devnahian' ); ?></span>
			</a>
			<span aria-hidden="true">/</span>
			<a href="<?php echo esc_url( tutor_utils()->tutor_dashboard_url() ); ?>">
				<span><?php esc_html_e( 'Dashboard', 'devnahian' ); ?></span>
			</a>
			<?php if ( $dashboard_page_slug ) : ?>
				<span aria-hidden="true">/</span>
				<span><?php echo esc_html( $active_section_label ); ?></span>
			<?php endif; ?>
		</nav>
		<h1><?php echo esc_html( $active_section_label ); ?></h1>
		<p class="dnth-dash-hero-sub">
			<?php
			printf(
				/* translators: 1: User display name, 2: User role label. */
				esc_html__( 'Welcome back, %1$s — manage your learning progress, courses, and %2$s workspace.', 'devnahian' ),
				esc_html( $display_name ),
				esc_html( strtolower( $role_label ) )
			);
			?>
		</p>
	</div>
</section>

<div class="dnth-dash-wrap tutor-wrap tutor-wrap-parent tutor-dashboard tutor-frontend-dashboard tutor-dashboard-student">
	<div class="dnth-dash-container">
		<div class="dnth-dash-profile-card">
			<div class="dnth-dash-profile-left">
				<div class="tutor-dashboard-header-avatar">
					<?php tutor_utils()->get_tutor_avatar( $user_id, 'xl', true ); ?>
				</div>

				<div class="tutor-user-info">
					<div class="dnth-dash-identity-row">
						<span class="dnth-dash-role-pill"><?php echo esc_html( $role_label ); ?></span>
						<span class="dnth-dash-mini-stat">
							<?php
							printf(
								/* translators: %d: Number of enrolled courses. */
								esc_html( _n( '%d Course', '%d Courses', $enrolled_courses_count, 'devnahian' ) ),
								absint( $enrolled_courses_count )
							);
							?>
						</span>
					</div>

					<?php
					$instructor_rating = $user ? tutor_utils()->get_instructor_ratings( $user->ID ) : null;

					if ( current_user_can( tutor()->instructor_role ) && $instructor_rating ) {
						?>
						<div class="tutor-fs-4 tutor-fw-medium tutor-color-black tutor-dashboard-header-username">
							<?php echo esc_html( $display_name ); ?>
						</div>
						<div class="tutor-dashboard-header-stats">
							<div class="tutor-dashboard-header-ratings">
								<?php tutor_utils()->star_rating_generator_v2( $instructor_rating->rating_avg, $instructor_rating->rating_count, true ); ?>
							</div>
						</div>
						<?php
					} else {
						?>
						<div class="tutor-dashboard-header-display-name tutor-color-black">
							<div class="tutor-fs-4 tutor-fw-medium tutor-dashboard-header-username">
								<?php
								printf(
									/* translators: %s: User display name. */
									esc_html__( 'Hello, %s', 'devnahian' ),
									esc_html( $display_name )
								);
								?>
							</div>
						</div>
						<?php
					}
					?>

					<?php if ( $user_email || $member_since ) : ?>
						<div class="dnth-dash-submeta">
							<?php if ( $user_email ) : ?>
								<span><?php echo esc_html( $user_email ); ?></span>
							<?php endif; ?>
							<?php if ( $user_email && $member_since ) : ?>
								<span>•</span>
							<?php endif; ?>
							<?php if ( $member_since ) : ?>
								<span>
									<?php
									printf(
										/* translators: %s: Member registration date. */
										esc_html__( 'Member since %s', 'devnahian' ),
										esc_html( $member_since )
									);
									?>
								</span>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>

			<div class="dnth-dash-profile-right">
				<?php
				do_action( 'tutor_dashboard/before_header_button' );
				$instructor_status  = tutor_utils()->instructor_status( 0, false );
				$instructor_status  = is_string( $instructor_status ) ? strtolower( $instructor_status ) : '';
				$rejected_on        = $user ? get_user_meta( $user->ID, '_is_tutor_instructor_rejected', true ) : '';
				$info_style         = 'vertical-align: middle; margin-right: 7px;';
				$info_message_style = 'display:inline-block; color:#7A7A7A; font-size: 15px;';

				ob_start();
				if ( tutor_utils()->get_option( 'enable_become_instructor_btn' ) ) {
					?>
					<a id="tutor-become-instructor-button" class="tutor-btn tutor-btn-outline-primary" href="<?php echo esc_url( tutor_utils()->instructor_register_url() ); ?>">
						<i class="tutor-icon-user-bold" aria-hidden="true"></i> &nbsp; <?php esc_html_e( 'Become an instructor', 'tutor' ); ?>
					</a>
					<?php
				}
				$become_button = ob_get_clean();

				if ( current_user_can( tutor()->instructor_role ) ) {
					/**
					 * Render create course button based on free & pro.
					 *
					 * @since v2.0.7
					 */
					if ( function_exists( 'tutor_pro' ) ) :
						do_action( 'tutor_course_create_button' );
					else :
						?>
						<a href="#" class="tutor-btn tutor-btn-outline-primary tutor-create-new-course">
							<i class="tutor-icon-plus-square tutor-my-n4 tutor-mr-8" aria-hidden="true"></i>
							<?php esc_html_e( 'Create a New Course', 'tutor' ); ?>
						</a>
						<?php
					endif;
				} elseif ( 'pending' === $instructor_status && $user ) {
					$on = get_user_meta( $user->ID, '_is_tutor_instructor', true );
					$on = gmdate( 'd F, Y', (int) $on );
					echo '<span style="' . esc_attr( $info_message_style ) . '"><i class="dashicons dashicons-info tutor-color-warning" style="' . esc_attr( $info_style ) . '" aria-hidden="true"></i>' . esc_html__( 'Your Application is pending as of', 'tutor' ) . ' <b>' . esc_html( $on ) . '</b></span>';
				} elseif ( $rejected_on || 'blocked' !== $instructor_status ) {
					echo $become_button; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above.
				}
				?>
			</div>
		</div>

		<!-- Quick Summary Strip -->
		<div class="dnth-dash-overview-strip" aria-label="<?php esc_attr_e( 'Account Summary', 'devnahian' ); ?>">
			<div class="dnth-dash-kpi-tile">
				<span class="dnth-dash-kpi-label"><?php esc_html_e( 'Current View', 'devnahian' ); ?></span>
				<span class="dnth-dash-kpi-value"><?php echo esc_html( $active_section_label ); ?></span>
			</div>
			<div class="dnth-dash-kpi-tile">
				<span class="dnth-dash-kpi-label"><?php esc_html_e( 'Enrolled Courses', 'devnahian' ); ?></span>
				<span class="dnth-dash-kpi-value"><?php echo esc_html( number_format_i18n( $enrolled_courses_count ) ); ?></span>
			</div>
			<div class="dnth-dash-kpi-tile">
				<span class="dnth-dash-kpi-label"><?php esc_html_e( 'Account Role', 'devnahian' ); ?></span>
				<span class="dnth-dash-kpi-value"><?php echo esc_html( $role_label ); ?></span>
			</div>
			<div class="dnth-dash-kpi-tile">
				<span class="dnth-dash-kpi-label"><?php esc_html_e( 'Profile Completion', 'devnahian' ); ?></span>
				<span class="dnth-dash-kpi-value">
					<?php
					if ( $enable_profile_completion && function_exists( 'tutor_utils' ) && $user_id ) {
						$completion = (int) tutor_utils()->get_profile_completion_percentage( $user_id );
						echo esc_html( $completion . '%' );
					} else {
						esc_html_e( 'Active', 'devnahian' );
					}
					?>
				</span>
			</div>
		</div>

		<div class="dnth-dash-grid tutor-frontend-dashboard-maincontent">
			<div class="tutor-dashboard-left-menu">
				<ul class="tutor-dashboard-permalinks">
					<?php
					$dashboard_pages = tutor_utils()->tutor_dashboard_nav_ui_items();
					$disable         = ! get_tutor_option( 'enable_course_review' );

					foreach ( $dashboard_pages as $dashboard_key => $dashboard_page ) {
						/**
						 * If not enabled from settings then skip.
						 *
						 * @since v2.0.0
						 */
						if ( $disable && 'reviews' === $dashboard_key ) {
							continue;
						}

						$menu_title = $dashboard_page;
						$menu_link  = tutor_utils()->get_tutor_dashboard_page_permalink( $dashboard_key );
						$separator  = false;
						$menu_icon  = '';

						if ( is_array( $dashboard_page ) ) {
							$menu_title     = tutor_utils()->array_get( 'title', $dashboard_page );
							$menu_icon_name = tutor_utils()->array_get( 'icon', $dashboard_page, ( isset( $dashboard_page['icon'] ) ? $dashboard_page['icon'] : '' ) );
							if ( $menu_icon_name ) {
								$menu_icon = '<span class="' . esc_attr( $menu_icon_name ) . ' tutor-dashboard-menu-item-icon" aria-hidden="true"></span>';
							}
							if ( isset( $dashboard_page['url'] ) ) {
								$menu_link = $dashboard_page['url'];
							}
							if ( isset( $dashboard_page['type'] ) && 'separator' === $dashboard_page['type'] ) {
								$separator = true;
							}
						}

						if ( $separator ) {
							echo '<li class="tutor-dashboard-menu-divider"></li>';
							if ( $menu_title ) {
								?>
								<li class="tutor-dashboard-menu-divider-header">
									<?php echo esc_html( $menu_title ); ?>
								</li>
								<?php
							}
						} else {
							$li_class = 'tutor-dashboard-menu-' . sanitize_html_class( $dashboard_key );
							if ( 'index' === $dashboard_key ) {
								$dashboard_key = '';
							}
							$active_class = ( (string) $dashboard_key === (string) $dashboard_page_slug ) ? 'active' : '';
							$is_logout    = 'logout' === $dashboard_key;
							$menu_link    = apply_filters( 'tutor_dashboard_menu_link', $menu_link, $menu_title );
							?>
							<li class="tutor-dashboard-menu-item <?php echo esc_attr( trim( $li_class . ' ' . $active_class ) ); ?>">
								<a<?php echo $is_logout ? ' data-no-instant' : ''; ?> href="<?php echo esc_url( $menu_link ); ?>" class="tutor-dashboard-menu-item-link tutor-fs-6 tutor-color-black">
									<?php
									echo wp_kses(
										$menu_icon,
										tutor_utils()->allowed_icon_tags()
									);
									?>
									<span class="tutor-dashboard-menu-item-text tutor-ml-12">
										<?php echo esc_html( $menu_title ); ?>
									</span>
								</a>
							</li>
							<?php
						}
					}
					?>
				</ul>
			</div>

			<div class="tutor-dashboard-content">
				<?php
				if ( $dashboard_page_name ) {
					do_action( 'tutor_load_dashboard_template_before', $dashboard_page_name );

					/**
					 * Load dashboard template part from other location.
					 *
					 * @since 1.9.3
					 */
					$other_location      = '';
					$from_other_location = apply_filters( 'load_dashboard_template_part_from_other_location', $other_location );

					if ( '' === $from_other_location ) {
						tutor_load_template( 'dashboard.' . $dashboard_page_name );
					} else {
						include_once $from_other_location;
					}

					do_action( 'tutor_load_dashboard_template_after', $dashboard_page_name );
				} else {
					tutor_load_template( 'dashboard.dashboard' );
				}
				?>
			</div>
		</div>

		<div id="tutor-dashboard-footer-mobile">
			<div class="dnth-dash-mobile-bar">
				<?php foreach ( $footer_links as $link_item ) : ?>
					<a class="<?php echo $link_item['is_active'] ? 'active' : ''; ?>" href="<?php echo esc_url( $link_item['url'] ); ?>">
						<i class="<?php echo esc_attr( $link_item['icon_class'] ); ?>" aria-hidden="true"></i>
						<span><?php echo esc_html( $link_item['title'] ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</div>

<?php if ( ! $is_by_short_code ) : ?>
</main><!-- #main -->
<?php endif; ?>

<?php
do_action( 'tutor_dashboard/after/wrap' );

if ( ! $is_by_short_code && ! defined( 'OTLMS_VERSION' ) ) {
	tutor_utils()->tutor_custom_footer();
}
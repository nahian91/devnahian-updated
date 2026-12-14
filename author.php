<?php
/**
 * Author archive template displaying comprehensive author details, courses, and published posts.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

if ( ! function_exists( 'devnahian_author_svg_icon' ) ) {
	/**
	 * Helper to render crisp inline SVG icons.
	 *
	 * @param string $icon Icon key.
	 * @return string SVG markup.
	 */
	function devnahian_author_svg_icon( $icon ) {
		$icons = array(
			'user'     => '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21a8 8 0 0 0-16 0"/><circle cx="12" cy="7" r="4"/></svg>',
			'at'       => '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M16 8v5a3 3 0 0 0 6 0v-1a10 10 0 1 0-4 8"/></svg>',
			'calendar' => '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>',
			'mail'     => '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>',
			'globe'    => '<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>',
			'link'     => '<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>',
			'article'  => '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/></svg>',
			'eye'      => '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>',
			'book'     => '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>',
			'award'    => '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>',
			'arrow'    => '<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>',
		);

		return $icons[ $icon ] ?? $icons['link'];
	}
}

if ( ! function_exists( 'devnahian_get_author_enrolled_courses_detail' ) ) {
	/**
	 * Fetch enrolled courses (with course titles) for an author from Tutor LMS (cached 1 hour).
	 *
	 * @param int $user_id WordPress User ID.
	 * @return array<int,array{id:int,title:string,url:string,status:string}>
	 */
	function devnahian_get_author_enrolled_courses_detail( $user_id ) {
		$user_id = absint( $user_id );
		if ( $user_id <= 0 ) {
			return array();
		}

		$cache_key = 'dnth_author_enrolled_' . $user_id;
		$cached    = get_transient( $cache_key );
		if ( false !== $cached && is_array( $cached ) ) {
			return $cached;
		}

		global $wpdb;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
		$rows = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT ID, post_parent, post_status
				FROM {$wpdb->posts}
				WHERE post_type = %s
					AND post_author = %d
					AND post_status NOT IN ( 'trash', 'auto-draft', 'draft' )
				ORDER BY ID DESC",
				'tutor_enrolled',
				$user_id
			)
		);

		$courses = array();
		if ( is_array( $rows ) && ! empty( $rows ) ) {
			foreach ( $rows as $row ) {
				$course_id = absint( $row->post_parent );
				if ( $course_id <= 0 || isset( $courses[ $course_id ] ) ) {
					continue;
				}

				$course_post = get_post( $course_id );
				if ( ! ( $course_post instanceof WP_Post ) ) {
					continue;
				}

				$title = '' !== trim( (string) $course_post->post_title )
					? (string) $course_post->post_title
					: sprintf(
						/* translators: %d: Course ID. */
						__( 'Course #%d', 'devnahian' ),
						$course_id
					);

				$courses[ $course_id ] = array(
					'id'     => $course_id,
					'title'  => $title,
					'url'    => (string) get_permalink( $course_id ),
					'status' => ucfirst( (string) $row->post_status ),
				);
			}
		}

		$result = array_values( $courses );
		set_transient( $cache_key, $result, HOUR_IN_SECONDS );
		return $result;
	}
}

if ( ! function_exists( 'devnahian_get_author_created_courses_detail' ) ) {
	/**
	 * Fetch courses created/authored by this user if any exist.
	 *
	 * @param int $user_id WordPress User ID.
	 * @return array<int,array{id:int,title:string,url:string}>
	 */
	function devnahian_get_author_created_courses_detail( $user_id ) {
		$user_id = absint( $user_id );
		if ( $user_id <= 0 || ! post_type_exists( 'courses' ) ) {
			return array();
		}

		$posts = get_posts(
			array(
				'post_type'      => 'courses',
				'post_status'    => 'publish',
				'author'         => $user_id,
				'posts_per_page' => 20,
				'orderby'        => 'date',
				'order'          => 'DESC',
				'no_found_rows'  => true,
			)
		);

		$list = array();
		if ( is_array( $posts ) && ! empty( $posts ) ) {
			foreach ( $posts as $p ) {
				if ( ! ( $p instanceof WP_Post ) ) {
					continue;
				}
				$list[] = array(
					'id'    => (int) $p->ID,
					'title' => '' !== trim( (string) $p->post_title ) ? (string) $p->post_title : __( '(Untitled Course)', 'devnahian' ),
					'url'   => (string) get_permalink( $p->ID ),
				);
			}
		}

		return $list;
	}
}

$author = get_queried_object();
if ( ! ( $author instanceof WP_User ) ) {
	$author_id = (int) get_query_var( 'author' );
	$author    = $author_id > 0 ? get_userdata( $author_id ) : false;
}

$author_id = ( $author instanceof WP_User ) ? (int) $author->ID : 0;

if ( $author_id <= 0 ) {
	?>
	<main id="primary" class="site-main dnth-author-wrap">
		<div class="dnth-author-container">
			<div class="dnth-author-card">
				<h1><?php esc_html_e( 'Author Not Found', 'devnahian' ); ?></h1>
				<p><?php esc_html_e( 'Sorry, the requested author profile could not be found.', 'devnahian' ); ?></p>
				<a class="dnth-author-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php esc_html_e( 'Back to Home', 'devnahian' ); ?>
				</a>
			</div>
		</div>
	</main>
	<?php
	get_footer();
	return;
}

$display_name  = (string) $author->display_name;
$first_name    = (string) get_user_meta( $author_id, 'first_name', true );
$last_name     = (string) get_user_meta( $author_id, 'last_name', true );
$nickname      = (string) $author->nickname;
$user_login    = (string) $author->user_login;
$user_email    = (string) $author->user_email;
$user_url      = (string) $author->user_url;
$description   = (string) get_user_meta( $author_id, 'description', true );
$registered_at = (string) $author->user_registered;
$author_url    = get_author_posts_url( $author_id );
$avatar_url    = get_avatar_url( $author_id, array( 'size' => 256 ) );
$role_names    = array();

if ( ! empty( $author->roles ) && is_array( $author->roles ) ) {
	global $wp_roles;
	foreach ( $author->roles as $r_key ) {
		if ( isset( $wp_roles->role_names[ $r_key ] ) ) {
			$role_names[] = translate_user_role( $wp_roles->role_names[ $r_key ] );
		} else {
			$role_names[] = ucfirst( str_replace( '_', ' ', (string) $r_key ) );
		}
	}
}

$social_fields = array(
	'website'   => array(
		'label' => __( 'Website', 'devnahian' ),
		'url'   => $user_url,
		'icon'  => 'globe',
	),
	'twitter'   => array(
		'label' => 'X / Twitter',
		'url'   => (string) get_user_meta( $author_id, 'twitter', true ),
		'icon'  => 'link',
	),
	'facebook'  => array(
		'label' => 'Facebook',
		'url'   => (string) get_user_meta( $author_id, 'facebook', true ),
		'icon'  => 'link',
	),
	'instagram' => array(
		'label' => 'Instagram',
		'url'   => (string) get_user_meta( $author_id, 'instagram', true ),
		'icon'  => 'link',
	),
	'linkedin'  => array(
		'label' => 'LinkedIn',
		'url'   => (string) get_user_meta( $author_id, 'linkedin', true ),
		'icon'  => 'link',
	),
	'github'    => array(
		'label' => 'GitHub',
		'url'   => (string) get_user_meta( $author_id, 'github', true ),
		'icon'  => 'link',
	),
	'youtube'   => array(
		'label' => 'YouTube',
		'url'   => (string) get_user_meta( $author_id, 'youtube', true ),
		'icon'  => 'link',
	),
);

$same_as_urls = array();
foreach ( $social_fields as $s_key => $s_item ) {
	$s_url = trim( (string) $s_item['url'] );
	if ( '' === $s_url ) {
		continue;
	}
	if ( 'twitter' === $s_key && ! preg_match( '#^https?://#i', $s_url ) ) {
		$s_url = 'https://x.com/' . ltrim( $s_url, '@' );
	} elseif ( ! preg_match( '#^https?://#i', $s_url ) ) {
		$s_url = 'https://' . ltrim( $s_url, '/' );
	}
	$social_fields[ $s_key ]['resolved_url'] = $s_url;
	$same_as_urls[]                           = esc_url_raw( $s_url );
}

$post_count_total = (int) count_user_posts( $author_id, 'post', true );

$views_cache_key    = 'dnth_author_views_' . $author_id;
$author_total_views = get_transient( $views_cache_key );
if ( false === $author_total_views ) {
	global $wpdb;
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
	$author_total_views = (int) $wpdb->get_var(
		$wpdb->prepare(
			"SELECT COALESCE( SUM( CAST( pm.meta_value AS UNSIGNED ) ), 0 )
			FROM {$wpdb->posts} p
			INNER JOIN {$wpdb->postmeta} pm
				ON p.ID = pm.post_id
			WHERE p.post_author = %d
				AND p.post_type = 'post'
				AND p.post_status = 'publish'
				AND pm.meta_key IN ( '_dnth_post_views', 'post_views_count', 'views' )",
			$author_id
		)
	);
	set_transient( $views_cache_key, $author_total_views, HOUR_IN_SECONDS );
}

$enrolled_courses = devnahian_get_author_enrolled_courses_detail( $author_id );
$created_courses  = devnahian_get_author_created_courses_detail( $author_id );
$paged            = max( 1, (int) get_query_var( 'paged' ) );
$schema_posts     = array();
?>

<main id="primary" class="site-main dnth-author-wrap">
	<style>
		.dnth-author-wrap {
			background: radial-gradient(circle at top right, rgba(56, 189, 248, 0.12), transparent 36%), #070e1a;
			color: #f8fafc;
			padding: 48px 20px 84px;
			min-height: 75vh;
		}
		.dnth-author-container {
			max-width: 1140px;
			margin: 0 auto;
		}
		.dnth-author-breadcrumb {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
			font-size: 13px;
			font-weight: 600;
			color: #94a3b8;
			margin-bottom: 18px;
		}
		.dnth-author-breadcrumb a {
			color: #cbd5e1;
			text-decoration: none;
		}
		.dnth-author-breadcrumb a:hover {
			color: #38bdf8;
		}
		.dnth-author-card {
			background: linear-gradient(180deg, #101d34 0%, #0b1424 100%);
			border: 1px solid rgba(148, 163, 184, 0.2);
			border-radius: 22px;
			padding: 28px;
			margin-bottom: 24px;
			box-shadow: 0 18px 38px rgba(0, 0, 0, 0.34);
		}
		.dnth-author-hero {
			display: flex;
			align-items: flex-start;
			gap: 24px;
			flex-wrap: wrap;
		}
		.dnth-author-avatar {
			width: 108px;
			height: 108px;
			border-radius: 22px;
			overflow: hidden;
			border: 2px solid rgba(56, 189, 248, 0.5);
			flex-shrink: 0;
			background: #070e1a;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.2);
		}
		.dnth-author-avatar img {
			display: block;
			width: 100%;
			height: 100%;
			object-fit: cover;
		}
		.dnth-author-main {
			flex: 1;
			min-width: 260px;
		}
		.dnth-author-roles {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
			margin-bottom: 8px;
		}
		.dnth-role-badge {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			padding: 4px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: rgba(56, 189, 248, 0.14);
			color: #38bdf8;
			border: 1px solid rgba(56, 189, 248, 0.32);
		}
		.dnth-author-name {
			margin: 0 0 8px;
			font-size: clamp(1.75rem, 3.2vw, 2.4rem);
			font-weight: 800;
			line-height: 1.2;
			color: #ffffff;
		}
		.dnth-author-bio {
			margin: 0 0 16px;
			color: #cbd5e1;
			font-size: 0.98rem;
			line-height: 1.7;
			max-width: 780px;
		}
		.dnth-author-links {
			display: flex;
			align-items: center;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-social-link {
			display: inline-flex;
			align-items: center;
			gap: 7px;
			padding: 7px 14px;
			border-radius: 11px;
			font-size: 13px;
			font-weight: 600;
			color: #e2e8f0;
			background: #070e1a;
			border: 1px solid rgba(148, 163, 184, 0.22);
			text-decoration: none;
			transition: border-color 0.16s ease, color 0.16s ease, transform 0.15s ease;
		}
		.dnth-social-link:hover {
			border-color: #38bdf8;
			color: #38bdf8;
			transform: translateY(-1px);
		}
		.dnth-author-stats {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
			gap: 14px;
			margin-top: 22px;
			padding-top: 22px;
			border-top: 1px solid rgba(148, 163, 184, 0.16);
		}
		.dnth-stat-box {
			background: #070e1a;
			border: 1px solid rgba(148, 163, 184, 0.16);
			border-radius: 15px;
			padding: 15px 16px;
			display: flex;
			align-items: center;
			gap: 13px;
		}
		.dnth-stat-icon {
			width: 40px;
			height: 40px;
			border-radius: 11px;
			background: rgba(56, 189, 248, 0.12);
			border: 1px solid rgba(56, 189, 248, 0.28);
			color: #38bdf8;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}
		.dnth-stat-box strong {
			display: block;
			font-size: 1.45rem;
			font-weight: 800;
			color: #ffffff;
			line-height: 1.15;
		}
		.dnth-stat-box span {
			display: block;
			margin-top: 4px;
			font-size: 0.8rem;
			color: #94a3b8;
			font-weight: 600;
		}
		.dnth-author-meta-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
			gap: 12px 20px;
			margin-top: 18px;
			padding-top: 18px;
			border-top: 1px solid rgba(148, 163, 184, 0.14);
			font-size: 0.88rem;
			color: #94a3b8;
		}
		.dnth-meta-item {
			display: inline-flex;
			align-items: center;
			gap: 8px;
		}
		.dnth-meta-item svg {
			color: #38bdf8;
			flex-shrink: 0;
		}
		.dnth-meta-item strong {
			color: #e2e8f0;
		}

		/* Courses List Card */
		.dnth-courses-panel {
			background: #0e1a2e;
			border: 1px solid rgba(148, 163, 184, 0.2);
			border-radius: 20px;
			padding: 24px;
			margin-bottom: 28px;
		}
		.dnth-panel-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			margin-bottom: 16px;
		}
		.dnth-panel-title {
			display: inline-flex;
			align-items: center;
			gap: 10px;
			margin: 0;
			font-size: 1.22rem;
			font-weight: 800;
			color: #ffffff;
		}
		.dnth-panel-title svg {
			color: #38bdf8;
		}
		.dnth-courses-grid {
			display: grid;
			grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
			gap: 12px;
		}
		.dnth-course-item {
			background: #070e1a;
			border: 1px solid rgba(148, 163, 184, 0.18);
			border-radius: 14px;
			padding: 14px 16px;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			transition: border-color 0.16s ease, transform 0.15s ease;
		}
		.dnth-course-item:hover {
			border-color: rgba(56, 189, 248, 0.45);
			transform: translateY(-1px);
		}
		.dnth-course-item-main {
			display: flex;
			align-items: center;
			gap: 10px;
			min-width: 0;
		}
		.dnth-course-item-icon {
			width: 32px;
			height: 32px;
			border-radius: 9px;
			background: rgba(16, 185, 129, 0.14);
			border: 1px solid rgba(16, 185, 129, 0.32);
			color: #6ee7b7;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}
		.dnth-course-name {
			font-size: 0.94rem;
			font-weight: 700;
			color: #f8fafc;
			text-decoration: none;
			line-height: 1.35;
			word-break: break-word;
		}
		.dnth-course-name:hover {
			color: #38bdf8;
		}
		.dnth-course-status {
			padding: 3px 9px;
			border-radius: 999px;
			font-size: 11px;
			font-weight: 700;
			background: rgba(56, 189, 248, 0.14);
			color: #7dd3fc;
			white-space: nowrap;
		}

		/* Posts Section */
		.dnth-section-heading {
			display: inline-flex;
			align-items: center;
			gap: 10px;
			margin: 0 0 18px;
			font-size: 1.3rem;
			font-weight: 800;
			color: #ffffff;
		}
		.dnth-section-heading svg {
			color: #38bdf8;
		}
		.dnth-posts-grid {
			display: grid;
			grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
			gap: 18px;
		}
		.dnth-post-card {
			background: #0e1a2e;
			border: 1px solid rgba(148, 163, 184, 0.18);
			border-radius: 16px;
			overflow: hidden;
			display: flex;
			flex-direction: column;
			transition: transform 0.18s ease, border-color 0.18s ease;
		}
		.dnth-post-card:hover {
			transform: translateY(-2px);
			border-color: rgba(56, 189, 248, 0.45);
		}
		.dnth-post-thumb {
			display: block;
			aspect-ratio: 16 / 9;
			background: #070e1a;
			overflow: hidden;
		}
		.dnth-post-thumb img {
			width: 100%;
			height: 100%;
			object-fit: cover;
			display: block;
		}
		.dnth-post-body {
			padding: 18px;
			display: flex;
			flex-direction: column;
			flex: 1;
			gap: 10px;
		}
		.dnth-post-meta {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 8px;
			font-size: 0.78rem;
			color: #94a3b8;
			font-weight: 600;
		}
		.dnth-post-title {
			margin: 0;
			font-size: 1.08rem;
			font-weight: 700;
			line-height: 1.4;
		}
		.dnth-post-title a {
			color: #ffffff;
			text-decoration: none;
		}
		.dnth-post-title a:hover {
			color: #38bdf8;
		}
		.dnth-post-excerpt {
			margin: 0;
			font-size: 0.9rem;
			color: #94a3b8;
			line-height: 1.6;
			flex: 1;
		}
		.dnth-post-footer {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			padding-top: 12px;
			border-top: 1px solid rgba(148, 163, 184, 0.14);
			font-size: 0.82rem;
		}
		.dnth-post-views {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			color: #cbd5e1;
		}
		.dnth-post-readmore {
			display: inline-flex;
			align-items: center;
			gap: 5px;
			color: #38bdf8;
			font-weight: 700;
			text-decoration: none;
		}
		.dnth-author-btn {
			display: inline-block;
			margin-top: 12px;
			padding: 10px 18px;
			border-radius: 10px;
			background: #38bdf8;
			color: #04101c;
			font-weight: 700;
			text-decoration: none;
		}
		.dnth-pagination {
			margin-top: 28px;
			display: flex;
			justify-content: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-pagination .page-numbers {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			min-width: 38px;
			height: 38px;
			padding: 0 12px;
			border-radius: 10px;
			background: #0e1a2e;
			border: 1px solid rgba(148, 163, 184, 0.22);
			color: #e2e8f0;
			text-decoration: none;
			font-weight: 700;
			font-size: 0.88rem;
		}
		.dnth-pagination .page-numbers.current,
		.dnth-pagination .page-numbers:hover {
			background: #38bdf8;
			border-color: #38bdf8;
			color: #04101c;
		}
	</style>

	<div class="dnth-author-container">
		<nav class="dnth-author-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'devnahian' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'devnahian' ); ?></a>
			<span aria-hidden="true">/</span>
			<span><?php esc_html_e( 'Author', 'devnahian' ); ?></span>
			<span aria-hidden="true">/</span>
			<span aria-current="page"><?php echo esc_html( $display_name ); ?></span>
		</nav>

		<section class="dnth-author-card" aria-labelledby="dnth-author-heading">
			<div class="dnth-author-hero">
				<div class="dnth-author-avatar">
					<?php echo get_avatar( $author_id, 160, '', $display_name, array( 'decoding' => 'async' ) ); ?>
				</div>

				<div class="dnth-author-main">
					<?php if ( ! empty( $role_names ) ) : ?>
						<div class="dnth-author-roles">
							<?php foreach ( $role_names as $r_label ) : ?>
								<span class="dnth-role-badge">
									<?php echo devnahian_author_svg_icon( 'award' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<span><?php echo esc_html( $r_label ); ?></span>
								</span>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<h1 id="dnth-author-heading" class="dnth-author-name"><?php echo esc_html( $display_name ); ?></h1>

					<p class="dnth-author-bio">
						<?php
						if ( '' !== trim( $description ) ) {
							echo esc_html( $description );
						} else {
							printf(
								/* translators: %s: Author display name. */
								esc_html__( '%s is a contributor on %s sharing guides, articles, and insights.', 'devnahian' ),
								esc_html( $display_name ),
								esc_html( get_bloginfo( 'name' ) )
							);
						}
						?>
					</p>

					<div class="dnth-author-links">
						<?php foreach ( $social_fields as $s_key => $s_item ) : ?>
							<?php
							if ( empty( $s_item['resolved_url'] ) ) {
								continue;
							}
							?>
							<a
								href="<?php echo esc_url( (string) $s_item['resolved_url'] ); ?>"
								class="dnth-social-link"
								target="_blank"
								rel="noopener noreferrer me"
							>
								<?php echo devnahian_author_svg_icon( (string) $s_item['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span><?php echo esc_html( (string) $s_item['label'] ); ?></span>
							</a>
						<?php endforeach; ?>
					</div>
				</div>
			</div>

			<div class="dnth-author-stats">
				<div class="dnth-stat-box">
					<div class="dnth-stat-icon"><?php echo devnahian_author_svg_icon( 'article' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					<div>
						<strong><?php echo esc_html( number_format_i18n( $post_count_total ) ); ?></strong>
						<span><?php esc_html_e( 'Published Posts', 'devnahian' ); ?></span>
					</div>
				</div>
				<div class="dnth-stat-box">
					<div class="dnth-stat-icon"><?php echo devnahian_author_svg_icon( 'eye' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					<div>
						<strong><?php echo esc_html( number_format_i18n( $author_total_views ) ); ?></strong>
						<span><?php esc_html_e( 'Total Post Views', 'devnahian' ); ?></span>
					</div>
				</div>
				<div class="dnth-stat-box">
					<div class="dnth-stat-icon"><?php echo devnahian_author_svg_icon( 'book' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					<div>
						<strong><?php echo esc_html( number_format_i18n( count( $enrolled_courses ) ) ); ?></strong>
						<span><?php esc_html_e( 'Enrolled Courses', 'devnahian' ); ?></span>
					</div>
				</div>
				<?php if ( ! empty( $created_courses ) ) : ?>
					<div class="dnth-stat-box">
						<div class="dnth-stat-icon"><?php echo devnahian_author_svg_icon( 'award' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
						<div>
							<strong><?php echo esc_html( number_format_i18n( count( $created_courses ) ) ); ?></strong>
							<span><?php esc_html_e( 'Created Courses', 'devnahian' ); ?></span>
						</div>
					</div>
				<?php endif; ?>
			</div>

			<div class="dnth-author-meta-grid">
				<div class="dnth-meta-item">
					<?php echo devnahian_author_svg_icon( 'user' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span>
						<strong><?php esc_html_e( 'Full Name:', 'devnahian' ); ?></strong>
						<?php
						$full_name = trim( $first_name . ' ' . $last_name );
						echo esc_html( '' !== $full_name ? $full_name : $display_name );
						?>
					</span>
				</div>
				<div class="dnth-meta-item">
					<?php echo devnahian_author_svg_icon( 'at' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span>
						<strong><?php esc_html_e( 'Username:', 'devnahian' ); ?></strong>
						<?php echo esc_html( '@' . $user_login ); ?>
					</span>
				</div>
				<?php if ( '' !== $registered_at ) : ?>
					<div class="dnth-meta-item">
						<?php echo devnahian_author_svg_icon( 'calendar' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span>
							<strong><?php esc_html_e( 'Member Since:', 'devnahian' ); ?></strong>
							<?php echo esc_html( date_i18n( get_option( 'date_format' ), strtotime( $registered_at ) ) ); ?>
						</span>
					</div>
				<?php endif; ?>
				<?php if ( current_user_can( 'edit_users' ) && '' !== $user_email ) : ?>
					<div class="dnth-meta-item">
						<?php echo devnahian_author_svg_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span>
							<strong><?php esc_html_e( 'Email:', 'devnahian' ); ?></strong>
							<?php echo esc_html( $user_email ); ?>
						</span>
					</div>
				<?php endif; ?>
			</div>
		</section>

		<?php if ( ! empty( $enrolled_courses ) ) : ?>
			<section class="dnth-courses-panel" aria-labelledby="dnth-enrolled-courses-heading">
				<div class="dnth-panel-head">
					<h2 id="dnth-enrolled-courses-heading" class="dnth-panel-title">
						<?php echo devnahian_author_svg_icon( 'book' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php esc_html_e( 'Enrolled Courses', 'devnahian' ); ?></span>
					</h2>
				</div>

				<div class="dnth-courses-grid">
					<?php foreach ( $enrolled_courses as $course ) : ?>
						<div class="dnth-course-item">
							<div class="dnth-course-item-main">
								<span class="dnth-course-item-icon">
									<?php echo devnahian_author_svg_icon( 'award' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</span>
								<?php if ( '' !== $course['url'] ) : ?>
									<a href="<?php echo esc_url( $course['url'] ); ?>" class="dnth-course-name">
										<?php echo esc_html( $course['title'] ); ?>
									</a>
								<?php else : ?>
									<span class="dnth-course-name"><?php echo esc_html( $course['title'] ); ?></span>
								<?php endif; ?>
							</div>
							<?php if ( '' !== $course['status'] ) : ?>
								<span class="dnth-course-status"><?php echo esc_html( $course['status'] ); ?></span>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( ! empty( $created_courses ) ) : ?>
			<section class="dnth-courses-panel" aria-labelledby="dnth-created-courses-heading">
				<div class="dnth-panel-head">
					<h2 id="dnth-created-courses-heading" class="dnth-panel-title">
						<?php echo devnahian_author_svg_icon( 'award' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php esc_html_e( 'Courses Created', 'devnahian' ); ?></span>
					</h2>
				</div>

				<div class="dnth-courses-grid">
					<?php foreach ( $created_courses as $c_item ) : ?>
						<div class="dnth-course-item">
							<div class="dnth-course-item-main">
								<span class="dnth-course-item-icon">
									<?php echo devnahian_author_svg_icon( 'book' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</span>
								<?php if ( '' !== $c_item['url'] ) : ?>
									<a href="<?php echo esc_url( $c_item['url'] ); ?>" class="dnth-course-name">
										<?php echo esc_html( $c_item['title'] ); ?>
									</a>
								<?php else : ?>
									<span class="dnth-course-name"><?php echo esc_html( $c_item['title'] ); ?></span>
								<?php endif; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>

		<h2 class="dnth-section-heading">
			<?php echo devnahian_author_svg_icon( 'article' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span>
				<?php
				printf(
					/* translators: %s: Author display name. */
					esc_html__( 'Articles by %s', 'devnahian' ),
					esc_html( $display_name )
				);
				?>
			</span>
		</h2>

		<?php if ( have_posts() ) : ?>
			<div class="dnth-posts-grid">
				<?php
				$post_pos = 0;
				while ( have_posts() ) :
					the_post();
					$post_pos++;
					$pid         = get_the_ID();
					$p_title     = get_the_title( $pid );
					$p_permalink = get_permalink( $pid );
					$p_views     = (int) get_post_meta( $pid, '_dnth_post_views', true );
					$primary_cat = '';
					$cats        = get_the_category( $pid );
					if ( ! empty( $cats ) && ! is_wp_error( $cats ) ) {
						$primary_cat = (string) $cats[0]->name;
					}

					$schema_posts[] = array(
						'@type'    => 'ListItem',
						'position' => $post_pos,
						'item'     => array(
							'@type'         => 'BlogPosting',
							'headline'      => wp_strip_all_tags( $p_title ),
							'url'           => $p_permalink,
							'datePublished' => get_the_date( 'c', $pid ),
							'dateModified'  => get_the_modified_date( 'c', $pid ),
							'author'        => array(
								'@id' => $author_url . '#person',
							),
						),
					);
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'dnth-post-card' ); ?>>
						<?php if ( has_post_thumbnail( $pid ) ) : ?>
							<a class="dnth-post-thumb" href="<?php echo esc_url( $p_permalink ); ?>" aria-label="<?php echo esc_attr( $p_title ); ?>">
								<?php
								the_post_thumbnail(
									'medium_large',
									array(
										'loading'  => 'lazy',
										'decoding' => 'async',
										'alt'      => $p_title,
									)
								);
								?>
							</a>
						<?php endif; ?>

						<div class="dnth-post-body">
							<div class="dnth-post-meta">
								<time datetime="<?php echo esc_attr( get_the_date( 'c', $pid ) ); ?>"><?php echo esc_html( get_the_date( '', $pid ) ); ?></time>
								<?php if ( '' !== $primary_cat ) : ?>
									<span><?php echo esc_html( $primary_cat ); ?></span>
								<?php endif; ?>
							</div>

							<h3 class="dnth-post-title">
								<a href="<?php echo esc_url( $p_permalink ); ?>"><?php the_title(); ?></a>
							</h3>

							<p class="dnth-post-excerpt">
								<?php echo esc_html( wp_trim_words( get_the_excerpt(), 22, '&hellip;' ) ); ?>
							</p>

							<div class="dnth-post-footer">
								<span class="dnth-post-views">
									<?php echo devnahian_author_svg_icon( 'eye' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<span>
										<?php
										printf(
											/* translators: %s: Post view count. */
											esc_html__( '%s views', 'devnahian' ),
											esc_html( number_format_i18n( $p_views ) )
										);
										?>
									</span>
								</span>
								<a class="dnth-post-readmore" href="<?php echo esc_url( $p_permalink ); ?>">
									<span><?php esc_html_e( 'Read Article', 'devnahian' ); ?></span>
									<?php echo devnahian_author_svg_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</a>
							</div>
						</div>
					</article>
				<?php endwhile; ?>
			</div>

			<?php
			$pagination_links = paginate_links(
				array(
					'type'      => 'array',
					'prev_text' => '&laquo;',
					'next_text' => '&raquo;',
				)
			);
			if ( ! empty( $pagination_links ) && is_array( $pagination_links ) ) :
				?>
				<nav class="dnth-pagination" aria-label="<?php esc_attr_e( 'Author Posts Pagination', 'devnahian' ); ?>">
					<?php foreach ( $pagination_links as $p_link ) : ?>
						<?php echo wp_kses_post( $p_link ); ?>
					<?php endforeach; ?>
				</nav>
			<?php endif; ?>

		<?php else : ?>
			<div class="dnth-author-card">
				<p style="margin:0;color:#94a3b8;">
					<?php esc_html_e( 'This author has not published any posts yet.', 'devnahian' ); ?>
				</p>
			</div>
		<?php endif; ?>
	</div>

	<?php
	$current_author_canonical = $paged > 1 ? get_pagenum_link( $paged ) : $author_url;
	$author_bio_clean         = '' !== trim( $description )
		? wp_strip_all_tags( $description )
		: sprintf( '%s is a contributor on %s.', $display_name, get_bloginfo( 'name' ) );

	$person_node = array(
		'@type'       => 'Person',
		'@id'         => $author_url . '#person',
		'name'        => wp_strip_all_tags( $display_name ),
		'url'         => $author_url,
		'description' => $author_bio_clean,
	);

	if ( ! empty( $avatar_url ) ) {
		$person_node['image'] = esc_url_raw( $avatar_url );
	}
	if ( ! empty( $same_as_urls ) ) {
		$person_node['sameAs'] = array_values( array_unique( $same_as_urls ) );
	}

	$author_schema = array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			array(
				'@type'      => 'ProfilePage',
				'@id'        => $current_author_canonical . '#webpage',
				'url'        => $current_author_canonical,
				'name'       => wp_strip_all_tags( $display_name ),
				'inLanguage' => get_bloginfo( 'language' ),
				'mainEntity' => array(
					'@id' => $author_url . '#person',
				),
			),
			$person_node,
			array(
				'@type'           => 'BreadcrumbList',
				'@id'             => $current_author_canonical . '#breadcrumb',
				'itemListElement' => array(
					array(
						'@type'    => 'ListItem',
						'position' => 1,
						'name'     => __( 'Home', 'devnahian' ),
						'item'     => home_url( '/' ),
					),
					array(
						'@type'    => 'ListItem',
						'position' => 2,
						'name'     => wp_strip_all_tags( $display_name ),
						'item'     => $author_url,
					),
				),
			),
		),
	);

	if ( ! empty( $schema_posts ) ) {
		$author_schema['@graph'][] = array(
			'@type'           => 'ItemList',
			'@id'             => $current_author_canonical . '#itemlist',
			'numberOfItems'   => count( $schema_posts ),
			'itemListElement' => $schema_posts,
		);
	}
	?>
	<script type="application/ld+json"><?php echo wp_json_encode( $author_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>

</main>

<?php
get_footer();
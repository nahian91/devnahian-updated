<?php
/**
 * Author archive template displaying comprehensive author details and published posts.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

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
	),
	'twitter'   => array(
		'label' => 'X / Twitter',
		'url'   => (string) get_user_meta( $author_id, 'twitter', true ),
	),
	'facebook'  => array(
		'label' => 'Facebook',
		'url'   => (string) get_user_meta( $author_id, 'facebook', true ),
	),
	'instagram' => array(
		'label' => 'Instagram',
		'url'   => (string) get_user_meta( $author_id, 'instagram', true ),
	),
	'linkedin'  => array(
		'label' => 'LinkedIn',
		'url'   => (string) get_user_meta( $author_id, 'linkedin', true ),
	),
	'github'    => array(
		'label' => 'GitHub',
		'url'   => (string) get_user_meta( $author_id, 'github', true ),
	),
	'youtube'   => array(
		'label' => 'YouTube',
		'url'   => (string) get_user_meta( $author_id, 'youtube', true ),
	),
);

$post_count_total = (int) count_user_posts( $author_id, 'post', true );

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

// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
$authored_courses_count = (int) $wpdb->get_var(
	$wpdb->prepare(
		"SELECT COUNT(ID)
		FROM {$wpdb->posts}
		WHERE post_author = %d
			AND post_type = 'courses'
			AND post_status = 'publish'",
		$author_id
	)
);

$enrolled_courses_count = function_exists( 'devnahian_get_user_course_count' )
	? (int) devnahian_get_user_course_count( $author_id )
	: 0;
?>

<main id="primary" class="site-main dnth-author-wrap">
	<style>
		.dnth-author-wrap {
			background: #070e1a;
			color: #f8fafc;
			padding: 48px 20px 84px;
			min-height: 75vh;
		}
		.dnth-author-container {
			max-width: 1140px;
			margin: 0 auto;
		}
		.dnth-author-card {
			background: #0e1a2e;
			border: 1px solid rgba(148, 163, 184, 0.2);
			border-radius: 20px;
			padding: 28px;
			margin-bottom: 24px;
			box-shadow: 0 14px 32px rgba(0, 0, 0, 0.28);
		}
		.dnth-author-hero {
			display: flex;
			align-items: flex-start;
			gap: 24px;
			flex-wrap: wrap;
		}
		.dnth-author-avatar {
			width: 104px;
			height: 104px;
			border-radius: 20px;
			overflow: hidden;
			border: 2px solid rgba(56, 189, 248, 0.45);
			flex-shrink: 0;
			background: #070e1a;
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
			padding: 4px 11px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: rgba(56, 189, 248, 0.14);
			color: #38bdf8;
			border: 1px solid rgba(56, 189, 248, 0.32);
		}
		.dnth-author-name {
			margin: 0 0 8px;
			font-size: clamp(1.7rem, 3.2vw, 2.35rem);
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
			padding: 6px 13px;
			border-radius: 10px;
			font-size: 13px;
			font-weight: 600;
			color: #e2e8f0;
			background: #070e1a;
			border: 1px solid rgba(148, 163, 184, 0.22);
			text-decoration: none;
			transition: border-color 0.16s ease, color 0.16s ease;
		}
		.dnth-social-link:hover {
			border-color: #38bdf8;
			color: #38bdf8;
		}
		.dnth-author-stats {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
			gap: 14px;
			margin-top: 22px;
			padding-top: 22px;
			border-top: 1px solid rgba(148, 163, 184, 0.16);
		}
		.dnth-stat-box {
			background: #070e1a;
			border: 1px solid rgba(148, 163, 184, 0.16);
			border-radius: 14px;
			padding: 15px 16px;
		}
		.dnth-stat-box strong {
			display: block;
			font-size: 1.5rem;
			font-weight: 800;
			color: #38bdf8;
			line-height: 1.15;
		}
		.dnth-stat-box span {
			display: block;
			margin-top: 5px;
			font-size: 0.82rem;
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
		.dnth-author-meta-grid strong {
			color: #e2e8f0;
		}
		.dnth-section-heading {
			margin: 0 0 18px;
			font-size: 1.3rem;
			font-weight: 800;
			color: #ffffff;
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
		.dnth-post-readmore {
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
		<section class="dnth-author-card" aria-label="<?php esc_attr_e( 'Author Profile Details', 'devnahian' ); ?>">
			<div class="dnth-author-hero">
				<div class="dnth-author-avatar">
					<?php echo get_avatar( $author_id, 160, '', $display_name ); ?>
				</div>

				<div class="dnth-author-main">
					<?php if ( ! empty( $role_names ) ) : ?>
						<div class="dnth-author-roles">
							<?php foreach ( $role_names as $r_label ) : ?>
								<span class="dnth-role-badge"><?php echo esc_html( $r_label ); ?></span>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<h1 class="dnth-author-name"><?php echo esc_html( $display_name ); ?></h1>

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
							$s_url = trim( (string) $s_item['url'] );
							if ( '' === $s_url ) {
								continue;
							}
							if ( 'twitter' === $s_key && ! preg_match( '#^https?://#i', $s_url ) ) {
								$s_url = 'https://x.com/' . ltrim( $s_url, '@' );
							} elseif ( ! preg_match( '#^https?://#i', $s_url ) ) {
								$s_url = 'https://' . ltrim( $s_url, '/' );
							}
							?>
							<a
								href="<?php echo esc_url( $s_url ); ?>"
								class="dnth-social-link"
								target="_blank"
								rel="noopener noreferrer me"
							>
								<?php echo esc_html( (string) $s_item['label'] ); ?> &nearr;
							</a>
						<?php endforeach; ?>
					</div>
				</div>
			</div>

			<div class="dnth-author-stats">
				<div class="dnth-stat-box">
					<strong><?php echo esc_html( number_format_i18n( $post_count_total ) ); ?></strong>
					<span><?php esc_html_e( 'Published Posts', 'devnahian' ); ?></span>
				</div>
				<div class="dnth-stat-box">
					<strong><?php echo esc_html( number_format_i18n( $author_total_views ) ); ?></strong>
					<span><?php esc_html_e( 'Total Post Views', 'devnahian' ); ?></span>
				</div>
				<?php if ( $authored_courses_count > 0 ) : ?>
					<div class="dnth-stat-box">
						<strong><?php echo esc_html( number_format_i18n( $authored_courses_count ) ); ?></strong>
						<span><?php esc_html_e( 'Courses Created', 'devnahian' ); ?></span>
					</div>
				<?php endif; ?>
				<?php if ( $enrolled_courses_count > 0 ) : ?>
					<div class="dnth-stat-box">
						<strong><?php echo esc_html( number_format_i18n( $enrolled_courses_count ) ); ?></strong>
						<span><?php esc_html_e( 'Enrolled Courses', 'devnahian' ); ?></span>
					</div>
				<?php endif; ?>
			</div>

			<div class="dnth-author-meta-grid">
				<div>
					<strong><?php esc_html_e( 'Full Name:', 'devnahian' ); ?></strong>
					<?php
					$full_name = trim( $first_name . ' ' . $last_name );
					echo esc_html( '' !== $full_name ? $full_name : $display_name );
					?>
				</div>
				<div>
					<strong><?php esc_html_e( 'Username:', 'devnahian' ); ?></strong>
					<?php echo esc_html( '@' . $user_login ); ?>
				</div>
				<?php if ( '' !== trim( $nickname ) ) : ?>
					<div>
						<strong><?php esc_html_e( 'Nickname:', 'devnahian' ); ?></strong>
						<?php echo esc_html( $nickname ); ?>
					</div>
				<?php endif; ?>
				<?php if ( '' !== $registered_at ) : ?>
					<div>
						<strong><?php esc_html_e( 'Member Since:', 'devnahian' ); ?></strong>
						<?php echo esc_html( date_i18n( get_option( 'date_format' ), strtotime( $registered_at ) ) ); ?>
					</div>
				<?php endif; ?>
				<?php if ( current_user_can( 'edit_users' ) && '' !== $user_email ) : ?>
					<div>
						<strong><?php esc_html_e( 'Email:', 'devnahian' ); ?></strong>
						<?php echo esc_html( $user_email ); ?>
					</div>
				<?php endif; ?>
			</div>
		</section>

		<h2 class="dnth-section-heading">
			<?php
			printf(
				/* translators: %s: Author display name. */
				esc_html__( 'Articles by %s', 'devnahian' ),
				esc_html( $display_name )
			);
			?>
		</h2>

		<?php if ( have_posts() ) : ?>
			<div class="dnth-posts-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					$pid         = get_the_ID();
					$p_views     = (int) get_post_meta( $pid, '_dnth_post_views', true );
					$primary_cat = '';
					$cats        = get_the_category( $pid );
					if ( ! empty( $cats ) && ! is_wp_error( $cats ) ) {
						$primary_cat = (string) $cats[0]->name;
					}
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'dnth-post-card' ); ?>>
						<?php if ( has_post_thumbnail( $pid ) ) : ?>
							<a class="dnth-post-thumb" href="<?php the_permalink(); ?>">
								<?php the_post_thumbnail( 'medium_large' ); ?>
							</a>
						<?php endif; ?>

						<div class="dnth-post-body">
							<div class="dnth-post-meta">
								<span><?php echo esc_html( get_the_date() ); ?></span>
								<?php if ( '' !== $primary_cat ) : ?>
									<span><?php echo esc_html( $primary_cat ); ?></span>
								<?php endif; ?>
							</div>

							<h3 class="dnth-post-title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h3>

							<p class="dnth-post-excerpt">
								<?php echo esc_html( wp_trim_words( get_the_excerpt(), 22, '&hellip;' ) ); ?>
							</p>

							<div class="dnth-post-footer">
								<span>
									<?php
									printf(
										/* translators: %s: Post view count. */
										esc_html__( '%s views', 'devnahian' ),
										esc_html( number_format_i18n( $p_views ) )
									);
									?>
								</span>
								<a class="dnth-post-readmore" href="<?php the_permalink(); ?>">
									<?php esc_html_e( 'Read Article &rarr;', 'devnahian' ); ?>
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
</main>

<?php
get_footer();
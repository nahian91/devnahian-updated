<?php
/**
 * Tab: Post Milestones + Today Top 20 Cards
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

$milestones  = function_exists( 'devnahian_get_analytics_milestones' )
	? devnahian_get_analytics_milestones()
	: array();
$counts      = $bundle['counts'] ?? array();
$today_gains = $bundle['today_gains'] ?? array();
$leaderboard = $bundle['leaderboard'] ?? array();
$total_posts = isset( $total_posts ) ? (int) $total_posts : (int) ( $bundle['total_posts'] ?? 0 );
?>
<?php if ( ! empty( $milestones ) ) : ?>
	<div class="dnth-milestone-grid">
		<?php foreach ( $milestones as $ms ) : ?>
			<?php
			$ms_int     = (int) $ms;
			$is_zero    = ( 0 === $ms_int );
			$post_count = isset( $counts[ $ms_int ] ) ? (int) $counts[ $ms_int ] : 0;
			$gain_today = isset( $today_gains[ $ms_int ] ) ? (int) $today_gains[ $ms_int ] : 0;
			$raw_pct    = $total_posts > 0 ? ( ( $post_count / $total_posts ) * 100 ) : 0;
			$clamped    = max( 0, min( 100, $raw_pct ) );
			$pct_label  = number_format_i18n( $clamped, $clamped > 0 && $clamped < 10 ? 1 : 0 ) . '%';
			$tier_class = $is_zero ? 'is-zero' : ( $ms_int >= 500 ? 'is-high' : ( $ms_int >= 100 ? 'is-mid' : '' ) );
			$tier_badge = $is_zero ? __( '0 Views', 'devnahian' ) : ( number_format_i18n( $ms_int ) . '+' );
			?>
			<div class="dnth-milestone-card <?php echo esc_attr( $tier_class ); ?>">
				<div class="dnth-milestone-head">
					<span class="dnth-milestone-tier"><?php echo esc_html( $tier_badge ); ?></span>
					<span class="dnth-milestone-pct"><?php echo esc_html( $pct_label ); ?></span>
				</div>

				<div class="dnth-milestone-body">
					<div class="dnth-milestone-count-group">
						<span class="dnth-milestone-number"><?php echo esc_html( number_format_i18n( $post_count ) ); ?></span>
						<span class="dnth-milestone-of">/ <?php echo esc_html( number_format_i18n( $total_posts ) ); ?></span>
					</div>

					<?php if ( ! $is_zero && $gain_today > 0 ) : ?>
						<span class="dnth-milestone-gain-badge">+<?php echo esc_html( number_format_i18n( $gain_today ) ); ?> <?php esc_html_e( 'today', 'devnahian' ); ?></span>
					<?php elseif ( $is_zero && $gain_today < 0 ) : ?>
						<span class="dnth-milestone-gain-badge is-zero-drop"><?php echo esc_html( number_format_i18n( $gain_today ) ); ?> <?php esc_html_e( 'today', 'devnahian' ); ?></span>
					<?php endif; ?>
				</div>

				<div class="dnth-milestone-progress-wrap">
					<div class="dnth-milestone-track">
						<div class="dnth-milestone-fill" style="width:<?php echo esc_attr( number_format( $clamped, 2, '.', '' ) ); ?>%;"></div>
					</div>
					<span class="dnth-milestone-caption">
						<?php
						if ( $is_zero ) {
							/* translators: %s: Percentage of posts with zero views. */
							printf( esc_html__( '%s have 0 views', 'devnahian' ), esc_html( $pct_label ) );
						} else {
							/* translators: %s: Percentage of total published posts. */
							printf( esc_html__( '%s of total published posts', 'devnahian' ), esc_html( $pct_label ) );
						}
						?>
					</span>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
<?php else : ?>
	<p><?php echo esc_html( $allowed_tabs['milestones']['empty'] ?? __( 'No published posts found.', 'devnahian' ) ); ?></p>
<?php endif; ?>

<?php
if ( function_exists( 'devnahian_render_today_top20_cards' ) ) {
	echo devnahian_render_today_top20_cards( $leaderboard, $total_posts ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside devnahian_render_today_top20_cards().
}
?>
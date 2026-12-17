<?php
/**
 * Tab: Post Milestones + Today Top 20 Cards + Tools Usage Cards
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

$tools_summary = function_exists( 'devnahian_get_tools_usage_summary_list' )
	? devnahian_get_tools_usage_summary_list()
	: array(
		'rows'          => array(),
		'total_today'   => 0,
		'total_overall' => 0,
	);
$tools_rows    = is_array( $tools_summary['rows'] ?? null ) ? $tools_summary['rows'] : array();
$tools_today   = (int) ( $tools_summary['total_today'] ?? 0 );
$tools_overall = (int) ( $tools_summary['total_overall'] ?? 0 );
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

<style>
	.dnth-ms-tools-section {
		margin-top: 28px;
		padding-top: 24px;
		border-top: 1px solid #e2e8f0;
	}
	.dnth-ms-tools-header {
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 12px;
		flex-wrap: wrap;
		margin-bottom: 16px;
	}
	.dnth-ms-tools-header h3 {
		margin: 0;
		font-size: 16px;
		font-weight: 800;
		color: #0f172a;
	}
	.dnth-ms-tools-header p {
		margin: 3px 0 0;
		font-size: 12.5px;
		color: #64748b;
	}
	.dnth-ms-tools-totals {
		display: flex;
		align-items: center;
		gap: 8px;
		flex-wrap: wrap;
	}
	.dnth-ms-tools-pill {
		display: inline-flex;
		align-items: center;
		gap: 6px;
		padding: 5px 11px;
		border-radius: 999px;
		font-size: 12px;
		font-weight: 800;
		font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
	}
	.dnth-ms-tools-pill.is-today {
		background: #e0f2fe;
		color: #0369a1;
		border: 1px solid #bae6fd;
	}
	.dnth-ms-tools-pill.is-total {
		background: #f1f5f9;
		color: #0f172a;
		border: 1px solid #e2e8f0;
	}
	.dnth-ms-tools-grid {
		display: grid;
		grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
		gap: 14px;
	}
	.dnth-ms-tool-card {
		background: #ffffff;
		border: 1px solid #e2e8f0;
		border-radius: 14px;
		padding: 15px 16px;
		display: flex;
		flex-direction: column;
		justify-content: space-between;
		gap: 12px;
	}
	.dnth-ms-tool-title {
		margin: 0;
		font-size: 14px;
		font-weight: 800;
		color: #0f172a;
		line-height: 1.35;
	}
	.dnth-ms-tool-metrics {
		display: grid;
		grid-template-columns: 1fr 1fr;
		gap: 10px;
	}
	.dnth-ms-tool-metric {
		background: #f8fafc;
		border: 1px solid #f1f5f9;
		border-radius: 10px;
		padding: 9px 10px;
	}
	.dnth-ms-tool-metric small {
		display: block;
		font-size: 10.5px;
		font-weight: 800;
		text-transform: uppercase;
		color: #64748b;
		margin-bottom: 3px;
	}
	.dnth-ms-tool-metric strong {
		font-size: 18px;
		font-weight: 900;
		color: #0f172a;
		font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
	}
	.dnth-ms-tool-metric.is-today strong {
		color: #0284c7;
	}
	.dnth-ms-tool-foot {
		display: flex;
		align-items: center;
		justify-content: space-between;
		font-size: 12px;
		color: #64748b;
	}
	.dnth-ms-tool-foot a {
		color: #0284c7;
		font-weight: 700;
		text-decoration: none;
	}
	.dnth-ms-tool-foot a:hover {
		text-decoration: underline;
	}
</style>

<div class="dnth-ms-tools-section" aria-label="<?php esc_attr_e( 'Tools Usage Overview', 'devnahian' ); ?>">
	<div class="dnth-ms-tools-header">
		<div>
			<h3><?php esc_html_e( 'Tools Usage', 'devnahian' ); ?></h3>
			<p><?php esc_html_e( 'Individual tool usage for today and total overall usage.', 'devnahian' ); ?></p>
		</div>
		<div class="dnth-ms-tools-totals">
			<span class="dnth-ms-tools-pill is-today">
				<?php
				printf(
					/* translators: %s: Today total tool uses. */
					esc_html__( 'Today: %s', 'devnahian' ),
					esc_html( number_format_i18n( $tools_today ) )
				);
				?>
			</span>
			<span class="dnth-ms-tools-pill is-total">
				<?php
				printf(
					/* translators: %s: Overall total tool uses. */
					esc_html__( 'Total: %s', 'devnahian' ),
					esc_html( number_format_i18n( $tools_overall ) )
				);
				?>
			</span>
		</div>
	</div>

	<?php if ( ! empty( $tools_rows ) ) : ?>
		<div class="dnth-ms-tools-grid">
			<?php foreach ( $tools_rows as $tool_row ) : ?>
				<?php
				$t_name    = (string) ( $tool_row['tool_name'] ?? '' );
				$t_today   = (int) ( $tool_row['today'] ?? 0 );
				$t_overall = (int) ( $tool_row['overall'] ?? 0 );
				$t_url     = (string) ( $tool_row['url'] ?? '' );
				?>
				<div class="dnth-ms-tool-card">
					<h4 class="dnth-ms-tool-title"><?php echo esc_html( $t_name ); ?></h4>
					<div class="dnth-ms-tool-metrics">
						<div class="dnth-ms-tool-metric is-today">
							<small><?php esc_html_e( 'Today Used', 'devnahian' ); ?></small>
							<strong><?php echo esc_html( number_format_i18n( $t_today ) ); ?></strong>
						</div>
						<div class="dnth-ms-tool-metric">
							<small><?php esc_html_e( 'Total Used', 'devnahian' ); ?></small>
							<strong><?php echo esc_html( number_format_i18n( $t_overall ) ); ?></strong>
						</div>
					</div>
					<div class="dnth-ms-tool-foot">
						<span><?php esc_html_e( 'Browser Tool', 'devnahian' ); ?></span>
						<?php if ( '' !== $t_url ) : ?>
							<a href="<?php echo esc_url( $t_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Open ↗', 'devnahian' ); ?></a>
						<?php endif; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	<?php else : ?>
		<p style="color:#64748b;margin:0;"><?php esc_html_e( 'No tool usage data recorded yet.', 'devnahian' ); ?></p>
	<?php endif; ?>
</div>
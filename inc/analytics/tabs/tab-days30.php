<?php
/**
 * Tab: 30-Day Daily Views
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

$days30_rows = function_exists( 'devnahian_get_last_30_days_comparison_rows' )
	? devnahian_get_last_30_days_comparison_rows()
	: array();
$sum_30d_all = 0;
$sum_30d_pst = 0;
$sum_30d_pg  = 0;

foreach ( $days30_rows as $d_row ) {
	$sum_30d_all += (int) ( $d_row['total_views'] ?? 0 );
	$sum_30d_pst += (int) ( $d_row['post_views'] ?? 0 );
	$sum_30d_pg  += (int) ( $d_row['page_views'] ?? 0 );
}
?>
<div class="dnth-30d-summary">
	<div class="dnth-30d-sum-card">
		<span><?php esc_html_e( '30-Day Total Views (All)', 'devnahian' ); ?></span>
		<strong><?php echo esc_html( number_format_i18n( $sum_30d_all ) ); ?></strong>
	</div>
	<div class="dnth-30d-sum-card">
		<span><?php esc_html_e( '30-Day Post Views', 'devnahian' ); ?></span>
		<strong><?php echo esc_html( number_format_i18n( $sum_30d_pst ) ); ?></strong>
	</div>
	<div class="dnth-30d-sum-card">
		<span><?php esc_html_e( '30-Day Page & CPT Views', 'devnahian' ); ?></span>
		<strong><?php echo esc_html( number_format_i18n( $sum_30d_pg ) ); ?></strong>
	</div>
</div>

<?php if ( ! empty( $days30_rows ) ) : ?>
	<table class="wp-list-table widefat fixed striped">
		<thead>
			<tr>
				<th style="width:190px;"><?php esc_html_e( 'Date', 'devnahian' ); ?></th>
				<th><?php esc_html_e( 'Total Views (vs Prev Day)', 'devnahian' ); ?></th>
				<th><?php esc_html_e( 'Post Views (vs Prev Day)', 'devnahian' ); ?></th>
				<th><?php esc_html_e( 'Page & CPT Views (vs Prev Day)', 'devnahian' ); ?></th>
				<th style="width:140px;"><?php esc_html_e( 'Total % Change', 'devnahian' ); ?></th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ( $days30_rows as $d_item ) : ?>
				<?php
				$d_key    = (string) ( $d_item['date_key'] ?? '' );
				$d_ts     = strtotime( $d_key );
				$d_label  = false !== $d_ts ? date_i18n( get_option( 'date_format' ), $d_ts ) : $d_key;
				$is_today = ! empty( $d_item['is_today'] );
				$pct_val  = $d_item['pct_change'] ?? null;
				$t_diff   = (int) ( $d_item['total_diff'] ?? 0 );
				$pct_cls  = $t_diff > 0 ? 'is-up' : ( $t_diff < 0 ? 'is-down' : 'is-flat' );
				?>
				<tr>
					<td>
						<strong><?php echo esc_html( $d_label ); ?></strong>
						<?php if ( $is_today ) : ?>
							<span class="dnth-today-pill-tag"><?php esc_html_e( 'Today', 'devnahian' ); ?></span>
						<?php endif; ?>
						<div class="row-actions"><span class="description"><?php echo esc_html( $d_key ); ?></span></div>
					</td>
					<td>
						<div class="dnth-day-metric">
							<span class="dnth-day-num"><?php echo esc_html( number_format_i18n( (int) ( $d_item['total_views'] ?? 0 ) ) ); ?></span>
							<?php echo wp_kses_post( devnahian_render_day_diff_badge( (int) ( $d_item['total_diff'] ?? 0 ) ) ); ?>
						</div>
					</td>
					<td>
						<div class="dnth-day-metric">
							<span class="dnth-day-num"><?php echo esc_html( number_format_i18n( (int) ( $d_item['post_views'] ?? 0 ) ) ); ?></span>
							<?php echo wp_kses_post( devnahian_render_day_diff_badge( (int) ( $d_item['post_diff'] ?? 0 ) ) ); ?>
						</div>
					</td>
					<td>
						<div class="dnth-day-metric">
							<span class="dnth-day-num"><?php echo esc_html( number_format_i18n( (int) ( $d_item['page_views'] ?? 0 ) ) ); ?></span>
							<?php echo wp_kses_post( devnahian_render_day_diff_badge( (int) ( $d_item['page_diff'] ?? 0 ) ) ); ?>
						</div>
					</td>
					<td>
						<?php if ( null === $pct_val ) : ?>
							<span class="dnth-day-delta is-flat">&#8212;</span>
						<?php else : ?>
							<?php
							$pct_prefix = (float) $pct_val > 0 ? '+' : '';
							$pct_sign   = (float) $pct_val > 0 ? '&#9650; ' : ( (float) $pct_val < 0 ? '&#9660; ' : '' );
							?>
							<span class="dnth-day-delta <?php echo esc_attr( $pct_cls ); ?>">
								<?php echo wp_kses_post( $pct_sign ); ?><?php echo esc_html( $pct_prefix . number_format_i18n( (float) $pct_val, 1 ) . '%' ); ?>
							</span>
						<?php endif; ?>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
<?php else : ?>
	<p><?php echo esc_html( $allowed_tabs['days30']['empty'] ?? __( 'No daily view data recorded yet.', 'devnahian' ) ); ?></p>
<?php endif; ?>
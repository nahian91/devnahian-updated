<?php
/**
 * Tab: Custom Template Pages & CPT Views (Products & LMS Courses Excluded)
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

$pages_rows = function_exists( 'devnahian_get_page_views_rows' )
	? devnahian_get_page_views_rows()
	: array();

if ( ! function_exists( 'devnahian_extract_page_row_duration_seconds' ) ) {
	/**
	 * Extract average view duration in seconds from a page/CPT analytics row if available.
	 *
	 * @param array<string,mixed> $pg Page analytics row.
	 * @return int
	 */
	function devnahian_extract_page_row_duration_seconds( $pg ) {
		if ( ! is_array( $pg ) ) {
			return 0;
		}
		foreach ( array( 'avg_duration', 'avg_view_duration', 'duration_sec', 'duration' ) as $key ) {
			if ( isset( $pg[ $key ] ) && is_numeric( $pg[ $key ] ) ) {
				return max( 0, (int) $pg[ $key ] );
			}
		}
		return 0;
	}
}

if ( ! function_exists( 'devnahian_format_page_row_duration' ) ) {
	/**
	 * Format duration in seconds cleanly for the Pages & CPT table.
	 *
	 * @param int $seconds Duration in seconds.
	 * @return string
	 */
	function devnahian_format_page_row_duration( $seconds ) {
		$seconds = max( 0, (int) $seconds );
		if ( $seconds <= 0 ) {
			return '—';
		}
		if ( function_exists( 'devnahian_format_duration_seconds' ) ) {
			return (string) devnahian_format_duration_seconds( $seconds );
		}
		if ( $seconds < 60 ) {
			return $seconds . 's';
		}
		$mins = floor( $seconds / 60 );
		$rem  = $seconds % 60;
		return $rem > 0 ? ( $mins . 'm ' . $rem . 's' ) : ( $mins . 'm' );
	}
}
?>
<?php if ( ! empty( $pages_rows ) ) : ?>
	<table class="wp-list-table widefat fixed striped">
		<thead>
			<tr>
				<th style="width:165px;"><?php esc_html_e( 'Today Views', 'devnahian' ); ?></th>
				<th><?php esc_html_e( 'Template Page / CPT Title', 'devnahian' ); ?></th>
				<th style="width:160px;"><?php esc_html_e( 'Total Views', 'devnahian' ); ?></th>
				<th style="width:145px;"><?php esc_html_e( 'Avg. Duration', 'devnahian' ); ?></th>
				<th style="width:210px;"><?php esc_html_e( 'Last Updated', 'devnahian' ); ?></th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ( $pages_rows as $pg ) : ?>
				<?php
				$pg_today    = (int) ( $pg['today_views'] ?? 0 );
				$pg_edit     = (string) ( $pg['edit_url'] ?? '' );
				$pg_view     = (string) ( $pg['view_url'] ?? '' );
				$pg_dur_sec  = devnahian_extract_page_row_duration_seconds( $pg );
				$pg_dur_text = devnahian_format_page_row_duration( $pg_dur_sec );
				$pg_updated  = '' !== (string) ( $pg['updated_raw'] ?? '' )
					? mysql2date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), (string) $pg['updated_raw'] )
					: __( 'N/A', 'devnahian' );
				?>
				<tr>
					<td>
						<span class="dnth-today-hero-badge <?php echo $pg_today > 0 ? '' : 'is-zero'; ?>">
							<strong><?php echo esc_html( number_format_i18n( $pg_today ) ); ?></strong>
							<span><?php esc_html_e( 'today', 'devnahian' ); ?></span>
						</span>
					</td>
					<td>
						<strong>
							<?php if ( '' !== $pg_edit ) : ?>
								<a href="<?php echo esc_url( $pg_edit ); ?>"><?php echo esc_html( (string) ( $pg['title'] ?? '' ) ); ?></a>
							<?php else : ?>
								<?php echo esc_html( (string) ( $pg['title'] ?? '' ) ); ?>
							<?php endif; ?>
						</strong>
						<span class="dnth-type-pill"><?php echo esc_html( (string) ( $pg['type_label'] ?? '' ) ); ?></span>
						<?php if ( '' !== $pg_view ) : ?>
							<div class="row-actions">
								<span class="view">
									<a href="<?php echo esc_url( $pg_view ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'View Live', 'devnahian' ); ?></a>
								</span>
							</div>
						<?php endif; ?>
					</td>
					<td><strong class="dnth-lb-views-num"><?php echo esc_html( number_format_i18n( (int) ( $pg['views'] ?? 0 ) ) ); ?></strong></td>
					<td>
						<span class="dnth-today-hero-badge <?php echo $pg_dur_sec > 0 ? '' : 'is-zero'; ?>">
							<strong><?php echo esc_html( $pg_dur_text ); ?></strong>
						</span>
					</td>
					<td><?php echo esc_html( $pg_updated ); ?></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
<?php else : ?>
	<p><?php echo esc_html( $allowed_tabs['pages']['empty'] ?? __( 'No custom template pages or custom post types found.', 'devnahian' ) ); ?></p>
<?php endif; ?>
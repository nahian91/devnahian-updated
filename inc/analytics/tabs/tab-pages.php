<?php
/**
 * Tab: Page & CPT Views
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

$pages_rows = devnahian_get_page_views_rows();
?>
<?php if ( ! empty( $pages_rows ) ) : ?>
	<table class="wp-list-table widefat fixed striped">
		<thead>
			<tr>
				<th style="width:165px;"><?php esc_html_e( 'Today Views', 'devnahian' ); ?></th>
				<th><?php esc_html_e( 'Page / CPT Title', 'devnahian' ); ?></th>
				<th style="width:160px;"><?php esc_html_e( 'Total Views', 'devnahian' ); ?></th>
				<th style="width:210px;"><?php esc_html_e( 'Last Updated', 'devnahian' ); ?></th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ( $pages_rows as $pg ) : ?>
				<?php
				$pg_today   = (int) ( $pg['today_views'] ?? 0 );
				$pg_updated = '' !== (string) $pg['updated_raw']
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
							<?php if ( '' !== (string) $pg['edit_url'] ) : ?>
								<a href="<?php echo esc_url( (string) $pg['edit_url'] ); ?>"><?php echo esc_html( (string) $pg['title'] ); ?></a>
							<?php else : ?>
								<?php echo esc_html( (string) $pg['title'] ); ?>
							<?php endif; ?>
						</strong>
						<span class="dnth-type-pill"><?php echo esc_html( (string) $pg['type_label'] ); ?></span>
					</td>
					<td><strong class="dnth-lb-views-num"><?php echo esc_html( number_format_i18n( (int) $pg['views'] ) ); ?></strong></td>
					<td><?php echo esc_html( $pg_updated ); ?></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
<?php else : ?>
	<p><?php echo esc_html( $allowed_tabs['pages']['empty'] ); ?></p>
<?php endif; ?>
<?php
/**
 * Tab: Auto Index Status (Posts + Custom Template Pages + Allowed CPTs)
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

// phpcs:ignore WordPress.Security.NonceVerification.Recommended
$idx_filter = isset( $_GET['idx_state'] ) ? sanitize_key( wp_unslash( $_GET['idx_state'] ) ) : 'all';
if ( ! in_array( $idx_filter, array( 'all', 'indexed', 'crawled', 'ready', 'blocked' ), true ) ) {
	$idx_filter = 'all';
}

// phpcs:ignore WordPress.Security.NonceVerification.Recommended
$ptype_filter = isset( $_GET['idx_ptype'] ) ? sanitize_key( wp_unslash( $_GET['idx_ptype'] ) ) : 'all';

// phpcs:ignore WordPress.Security.NonceVerification.Recommended
$search_query = isset( $_GET['s'] ) ? trim( sanitize_text_field( wp_unslash( $_GET['s'] ) ) ) : '';
// phpcs:ignore WordPress.Security.NonceVerification.Recommended
$current_page = isset( $_GET['paged'] ) ? max( 1, absint( wp_unslash( $_GET['paged'] ) ) ) : 1;
$per_page     = 20;

$idx_bundle     = function_exists( 'devnahian_get_auto_index_status_bundle' )
	? devnahian_get_auto_index_status_bundle()
	: array(
		'total'   => 0,
		'summary' => array( 'indexed' => 0, 'crawled' => 0, 'ready' => 0, 'blocked' => 0 ),
		'rows'    => array(),
	);

$search_summary = $idx_bundle['summary'];
$all_idx_rows   = $idx_bundle['rows'];
$total_items    = (int) $idx_bundle['total'];

// Build dynamic content-type options from existing rows.
$available_types = array();
foreach ( $all_idx_rows as $r_item ) {
	$pt_k = (string) ( $r_item['post_type'] ?? '' );
	$pt_l = (string) ( $r_item['type_label'] ?? $pt_k );
	if ( '' !== $pt_k && ! isset( $available_types[ $pt_k ] ) ) {
		$available_types[ $pt_k ] = $pt_l;
	}
}

$filtered_rows = $all_idx_rows;

if ( 'all' !== $ptype_filter && '' !== $ptype_filter ) {
	$filtered_rows = array_values(
		array_filter(
			$filtered_rows,
			function ( $row ) use ( $ptype_filter ) {
				return (string) ( $row['post_type'] ?? '' ) === $ptype_filter;
			}
		)
	);
}

if ( 'all' !== $idx_filter ) {
	$filtered_rows = array_values(
		array_filter(
			$filtered_rows,
			function ( $row ) use ( $idx_filter ) {
				return (string) ( $row['index_state'] ?? 'ready' ) === $idx_filter;
			}
		)
	);
}

if ( '' !== $search_query ) {
	$needle_lower = function_exists( 'mb_strtolower' ) ? mb_strtolower( $search_query ) : strtolower( $search_query );
	$needle_id    = ctype_digit( $search_query ) ? absint( $search_query ) : 0;

	$filtered_rows = array_values(
		array_filter(
			$filtered_rows,
			function ( $row ) use ( $needle_lower, $needle_id ) {
				$title_hay = function_exists( 'mb_strtolower' )
					? mb_strtolower( (string) ( $row['title'] ?? '' ) )
					: strtolower( (string) ( $row['title'] ?? '' ) );
				$id_match  = ( $needle_id > 0 && (int) ( $row['id'] ?? 0 ) === $needle_id );

				return $id_match || ( false !== strpos( $title_hay, $needle_lower ) );
			}
		)
	);
}

$total_lb_items = count( $filtered_rows );
$total_pages    = max( 1, (int) ceil( $total_lb_items / $per_page ) );
if ( $current_page > $total_pages ) {
	$current_page = $total_pages;
}
$offset       = ( $current_page - 1 ) * $per_page;
$paged_leader = array_slice( $filtered_rows, $offset, $per_page );

$idx_filter_base = add_query_arg(
	array(
		'period'    => 'search_idx',
		'idx_state' => $idx_filter,
		'idx_ptype' => $ptype_filter,
		's'         => $search_query,
	),
	$base_url
);

$instant_audit_url = wp_nonce_url(
	add_query_arg(
		array(
			'period'              => 'search_idx',
			'idx_state'           => $idx_filter,
			'idx_ptype'           => $ptype_filter,
			's'                   => $search_query,
			'paged'               => $current_page,
			'dnth_run_auto_check' => 1,
		),
		$base_url
	),
	'dnth_run_auto_check'
);
$last_audit_run    = (string) get_option( 'dnth_auto_index_last_run', '' );
?>
<div class="dnth-30d-summary">
	<div class="dnth-30d-sum-card">
		<span><?php esc_html_e( 'Auto Indexed (Google Search Traffic)', 'devnahian' ); ?></span>
		<strong style="color:#15803d;"><?php echo esc_html( number_format_i18n( (int) ( $search_summary['indexed'] ?? 0 ) ) ); ?></strong>
	</div>
	<div class="dnth-30d-sum-card">
		<span><?php esc_html_e( 'Auto Crawled by Googlebot', 'devnahian' ); ?></span>
		<strong style="color:#0369a1;"><?php echo esc_html( number_format_i18n( (int) ( $search_summary['crawled'] ?? 0 ) ) ); ?></strong>
	</div>
	<div class="dnth-30d-sum-card">
		<span><?php esc_html_e( 'Not Yet Indexed / Pending Crawl', 'devnahian' ); ?></span>
		<strong style="color:#334155;"><?php echo esc_html( number_format_i18n( (int) ( $search_summary['ready'] ?? 0 ) ) ); ?></strong>
	</div>
	<div class="dnth-30d-sum-card">
		<span><?php esc_html_e( 'Blocked / Error (noindex / 4xx)', 'devnahian' ); ?></span>
		<strong style="color:#b91c1c;"><?php echo esc_html( number_format_i18n( (int) ( $search_summary['blocked'] ?? 0 ) ) ); ?></strong>
	</div>
</div>

<div class="dnth-lb-toolbar">
	<div class="dnth-lb-quick-filters">
		<?php
		$idx_tabs = array(
			/* translators: %s: Total tracked items count. */
			'all'     => sprintf( __( 'All (%s)', 'devnahian' ), number_format_i18n( $total_items ) ),
			/* translators: %s: Indexed items count. */
			'indexed' => sprintf( __( 'Indexed (%s)', 'devnahian' ), number_format_i18n( (int) ( $search_summary['indexed'] ?? 0 ) ) ),
			/* translators: %s: Crawled items count. */
			'crawled' => sprintf( __( 'Googlebot Crawled (%s)', 'devnahian' ), number_format_i18n( (int) ( $search_summary['crawled'] ?? 0 ) ) ),
			/* translators: %s: Pending items count. */
			'ready'   => sprintf( __( 'Not Indexed Yet (%s)', 'devnahian' ), number_format_i18n( (int) ( $search_summary['ready'] ?? 0 ) ) ),
			/* translators: %s: Blocked items count. */
			'blocked' => sprintf( __( 'Blocked (%s)', 'devnahian' ), number_format_i18n( (int) ( $search_summary['blocked'] ?? 0 ) ) ),
		);
		foreach ( $idx_tabs as $ik => $ilabel ) :
			$iurl = add_query_arg(
				array(
					'period'    => 'search_idx',
					'idx_state' => $ik,
					'idx_ptype' => $ptype_filter,
					's'         => $search_query,
					'paged'     => 1,
				),
				$base_url
			);
			?>
			<a href="<?php echo esc_url( $iurl ); ?>" class="dnth-lb-filter-chip <?php echo $idx_filter === $ik ? 'is-active' : ''; ?>">
				<?php echo esc_html( $ilabel ); ?>
			</a>
		<?php endforeach; ?>

		<form method="get" action="<?php echo esc_url( admin_url( 'edit.php' ) ); ?>" class="dnth-lb-cat-form">
			<input type="hidden" name="page" value="devnahian-post-analytics" />
			<input type="hidden" name="period" value="search_idx" />
			<input type="hidden" name="idx_state" value="<?php echo esc_attr( $idx_filter ); ?>" />

			<select name="idx_ptype" class="dnth-lb-cat-select" onchange="this.form.submit()">
				<option value="all"><?php esc_html_e( 'All Types (Posts, Pages, CPTs)', 'devnahian' ); ?></option>
				<?php foreach ( $available_types as $pt_slug => $pt_name ) : ?>
					<option value="<?php echo esc_attr( $pt_slug ); ?>" <?php selected( $ptype_filter, $pt_slug ); ?>>
						<?php echo esc_html( $pt_name ); ?>
					</option>
				<?php endforeach; ?>
			</select>

			<input
				type="search"
				name="s"
				class="dnth-lb-search-input"
				value="<?php echo esc_attr( $search_query ); ?>"
				placeholder="<?php esc_attr_e( 'Search title or ID...', 'devnahian' ); ?>"
			/>
			<button type="submit" class="button dnth-lb-search-btn"><?php esc_html_e( 'Search', 'devnahian' ); ?></button>
			<?php if ( '' !== $search_query || 'all' !== $ptype_filter ) : ?>
				<a href="<?php echo esc_url( add_query_arg( array( 'period' => 'search_idx', 'idx_state' => $idx_filter, 'idx_ptype' => 'all', 's' => '', 'paged' => 1 ), $base_url ) ); ?>" class="dnth-lb-clear-btn">
					<?php esc_html_e( 'Clear', 'devnahian' ); ?>
				</a>
			<?php endif; ?>
		</form>
	</div>

	<div style="display:inline-flex;align-items:center;gap:10px;flex-wrap:wrap;">
		<?php if ( '' !== $last_audit_run ) : ?>
			<span class="description">
				<?php
				printf(
					/* translators: %s: Last auto-audit run timestamp. */
					esc_html__( 'Last auto-audit: %s', 'devnahian' ),
					esc_html( $last_audit_run )
				);
				?>
			</span>
		<?php endif; ?>
		<a href="<?php echo esc_url( $instant_audit_url ); ?>" class="button button-secondary">
			<?php esc_html_e( 'Run Auto-Audit Batch Now', 'devnahian' ); ?>
		</a>
	</div>
</div>

<?php if ( ! empty( $paged_leader ) ) : ?>
	<table class="wp-list-table widefat fixed striped">
		<thead>
			<tr>
				<th><?php esc_html_e( 'Title & Content Type', 'devnahian' ); ?></th>
				<th style="width:225px;"><?php esc_html_e( 'Automatic Index Status', 'devnahian' ); ?></th>
				<th style="width:225px;"><?php esc_html_e( 'Auto Signals (Search / Bot / HTTP)', 'devnahian' ); ?></th>
				<th style="width:165px;"><?php esc_html_e( 'Live Google Preview', 'devnahian' ); ?></th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ( $paged_leader as $s_row ) : ?>
				<?php
				$spid         = (int) $s_row['id'];
				$s_state      = (string) ( $s_row['index_state'] ?? 'ready' );
				$type_label   = (string) ( $s_row['type_label'] ?? '' );
				$g_hits       = (int) ( $s_row['google_hits'] ?? 0 );
				$g_last       = (string) ( $s_row['google_visit_last'] ?? '' );
				$bot_crawls   = (int) ( $s_row['googlebot_crawls'] ?? 0 );
				$bot_last     = (string) ( $s_row['googlebot_last'] ?? '' );
				$http_code    = (int) ( $s_row['http_code'] ?? 0 );
				$last_checked = (string) ( $s_row['last_checked'] ?? '' );
				$edit_url     = (string) get_edit_post_link( $spid );
				$view_url     = (string) get_permalink( $spid );
				$google_url   = 'https://www.google.com/search?q=' . rawurlencode( 'site:' . $view_url );
				?>
				<tr>
					<td>
						<strong>
							<?php if ( '' !== $edit_url ) : ?>
								<a href="<?php echo esc_url( $edit_url ); ?>"><?php echo esc_html( (string) $s_row['title'] ); ?></a>
							<?php else : ?>
								<?php echo esc_html( (string) $s_row['title'] ); ?>
							<?php endif; ?>
						</strong>
						<?php if ( '' !== $type_label ) : ?>
							<span class="dnth-type-pill"><?php echo esc_html( $type_label ); ?></span>
						<?php endif; ?>
						<div class="row-actions">
							<span class="description"><?php echo esc_html( $view_url ); ?></span>
						</div>
					</td>
					<td>
						<?php if ( 'indexed' === $s_state ) : ?>
							<span class="dnth-idx-badge is-indexed">&#10003; <?php esc_html_e( 'Indexed (Auto Verified)', 'devnahian' ); ?></span>
						<?php elseif ( 'crawled' === $s_state ) : ?>
							<span class="dnth-idx-badge is-crawled">&#9679; <?php esc_html_e( 'Crawled by Googlebot', 'devnahian' ); ?></span>
						<?php elseif ( 'blocked' === $s_state ) : ?>
							<span class="dnth-idx-badge is-blocked">&#10005; <?php esc_html_e( 'Blocked / Error', 'devnahian' ); ?></span>
						<?php else : ?>
							<span class="dnth-idx-badge is-ready">&#9203; <?php esc_html_e( 'Not Indexed Yet', 'devnahian' ); ?></span>
						<?php endif; ?>
					</td>
					<td>
						<div>
							<strong><?php echo esc_html( number_format_i18n( $g_hits ) ); ?></strong>
							<span class="description"><?php esc_html_e( 'Google clicks', 'devnahian' ); ?><?php echo '' !== $g_last ? ' (' . esc_html( $g_last ) . ')' : ''; ?></span>
						</div>
						<div>
							<strong><?php echo esc_html( number_format_i18n( $bot_crawls ) ); ?></strong>
							<span class="description"><?php esc_html_e( 'Googlebot hits', 'devnahian' ); ?><?php echo '' !== $bot_last ? ' (' . esc_html( $bot_last ) . ')' : ''; ?></span>
						</div>
						<?php if ( $http_code > 0 ) : ?>
							<div>
								<span class="description">
									<?php
									printf(
										/* translators: 1: HTTP status code, 2: Last checked date. */
										esc_html__( 'HTTP %1$d • Checked %2$s', 'devnahian' ),
										esc_html( (string) $http_code ),
										esc_html( $last_checked )
									);
									?>
								</span>
							</div>
						<?php endif; ?>
					</td>
					<td>
						<a href="<?php echo esc_url( $google_url ); ?>" target="_blank" rel="noopener noreferrer" class="dnth-google-check-btn">
							<?php esc_html_e( 'Check in Google', 'devnahian' ); ?> &nearr;
						</a>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>

	<?php if ( $total_pages > 1 ) : ?>
		<?php
		$window_radius = 2;
		$start_page    = max( 1, $current_page - $window_radius );
		$end_page      = min( $total_pages, $current_page + $window_radius );
		?>
		<div class="dnth-lb-pagination">
			<span class="description">
				<?php
				$from_item = $offset + 1;
				$to_item   = min( $total_lb_items, $offset + $per_page );
				printf(
					/* translators: 1: First item number, 2: Last item number, 3: Total items. */
					esc_html__( 'Showing %1$s–%2$s of %3$s', 'devnahian' ),
					esc_html( number_format_i18n( $from_item ) ),
					esc_html( number_format_i18n( $to_item ) ),
					esc_html( number_format_i18n( $total_lb_items ) )
				);
				?>
			</span>
			<div class="dnth-lb-page-links">
				<?php for ( $p = $start_page; $p <= $end_page; $p++ ) : ?>
					<a href="<?php echo esc_url( add_query_arg( 'paged', $p, $idx_filter_base ) ); ?>" class="dnth-lb-page-btn <?php echo $p === $current_page ? 'is-current' : ''; ?>">
						<?php echo esc_html( number_format_i18n( $p ) ); ?>
					</a>
				<?php endfor; ?>
			</div>
		</div>
	<?php endif; ?>
<?php else : ?>
	<p><?php echo esc_html( $allowed_tabs['search_idx']['empty'] ?? __( 'No items match the current auto-index filter.', 'devnahian' ) ); ?></p>
<?php endif; ?>
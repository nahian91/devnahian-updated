<?php
/**
 * Admin Analytics Tab: Tools Usage (Individual Today & Overall Counts)
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

// phpcs:ignore WordPress.Security.NonceVerification.Recommended
$current_period_key = isset( $_GET['period'] ) ? sanitize_key( wp_unslash( $_GET['period'] ) ) : 'milestones';
if ( 'tools' !== $current_period_key ) {
	return;
}

$tools_data = function_exists( 'devnahian_get_tools_usage_summary_list' )
	? devnahian_get_tools_usage_summary_list()
	: array(
		'rows'          => array(),
		'total_today'   => 0,
		'total_overall' => 0,
	);

$tools_rows    = is_array( $tools_data['rows'] ?? null ) ? $tools_data['rows'] : array();
$total_today   = (int) ( $tools_data['total_today'] ?? 0 );
$total_overall = (int) ( $tools_data['total_overall'] ?? 0 );
?>

<div class="dnth-tools-tab-wrap">
	<style>
		.dnth-tools-tab-wrap {
			margin-top: 16px;
		}
		.dnth-tools-kpis {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
			gap: 14px;
			margin-bottom: 18px;
		}
		.dnth-tools-kpi {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 16px;
			padding: 16px 18px;
			box-shadow: 0 4px 14px -4px rgba(15, 23, 42, 0.06);
			transition: transform 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease;
		}
		.dnth-tools-kpi:hover {
			transform: translateY(-2px);
			border-color: #cbd5e1;
			box-shadow: 0 10px 22px -6px rgba(15, 23, 42, 0.1);
		}
		.dnth-tools-kpi small {
			display: block;
			font-size: 11px;
			font-weight: 800;
			text-transform: uppercase;
			letter-spacing: 0.05em;
			color: #64748b;
			margin-bottom: 6px;
		}
		.dnth-tools-kpi strong {
			display: block;
			font-size: 26px;
			line-height: 1.15;
			font-weight: 900;
			color: #0f172a;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-tools-kpi strong.is-today {
			color: #0284c7;
		}
		.dnth-tools-kpi strong.is-overall {
			color: #0f172a;
		}
		.dnth-tools-filter-bar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 10px 14px;
			margin-bottom: 14px;
		}
		.dnth-tools-search {
			height: 38px;
			min-width: 250px;
			padding: 0 13px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 13px;
			font-weight: 600;
		}
		.dnth-tools-search:focus {
			outline: none;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-tools-meta-right {
			display: flex;
			align-items: center;
			gap: 10px;
			flex-wrap: wrap;
			font-size: 12px;
			font-weight: 700;
			color: #64748b;
		}
		.dnth-tools-tbl-wrap {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 16px;
			overflow-x: auto;
			box-shadow: 0 8px 24px -8px rgba(15, 23, 42, 0.06);
		}
		.dnth-tools-tbl {
			width: 100%;
			border-collapse: collapse;
			font-size: 13.5px;
		}
		.dnth-tools-tbl th,
		.dnth-tools-tbl td {
			padding: 13px 16px;
			text-align: left;
			border-bottom: 1px solid #f1f5f9;
			color: #0f172a;
			vertical-align: middle;
		}
		.dnth-tools-tbl th {
			background: #f8fafc;
			font-size: 11.5px;
			font-weight: 800;
			text-transform: uppercase;
			letter-spacing: 0.04em;
			color: #475569;
		}
		.dnth-tools-tbl tbody tr:hover td {
			background: #f8fafc;
		}
		.dnth-tools-tbl tbody tr:last-child td {
			border-bottom: none;
		}
		.dnth-tool-title-main {
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-tbadge {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			min-width: 44px;
			padding: 4px 11px;
			border-radius: 999px;
			font-weight: 800;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.5px;
		}
		.dnth-tbadge.is-today {
			background: #e0f2fe;
			border: 1px solid #bae6fd;
			color: #0369a1;
		}
		.dnth-tbadge.is-overall {
			background: #f1f5f9;
			border: 1px solid #e2e8f0;
			color: #0f172a;
		}
		.dnth-tool-open-btn {
			display: inline-flex;
			align-items: center;
			gap: 4px;
			padding: 6px 12px;
			border-radius: 9px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0284c7;
			font-size: 12px;
			font-weight: 700;
			text-decoration: none;
			transition: all 0.15s ease;
		}
		.dnth-tool-open-btn:hover {
			background: #0284c7;
			border-color: #0284c7;
			color: #ffffff;
		}
	</style>

	<div class="dnth-tools-kpis">
		<div class="dnth-tools-kpi">
			<small><?php esc_html_e( 'Total Tools', 'devnahian' ); ?></small>
			<strong><?php echo esc_html( number_format_i18n( count( $tools_rows ) ) ); ?></strong>
		</div>
		<div class="dnth-tools-kpi">
			<small><?php esc_html_e( 'Today Used (All Tools)', 'devnahian' ); ?></small>
			<strong class="is-today"><?php echo esc_html( number_format_i18n( $total_today ) ); ?></strong>
		</div>
		<div class="dnth-tools-kpi">
			<small><?php esc_html_e( 'Overall Used (All Tools)', 'devnahian' ); ?></small>
			<strong class="is-overall"><?php echo esc_html( number_format_i18n( $total_overall ) ); ?></strong>
		</div>
	</div>

	<div class="dnth-tools-filter-bar">
		<input type="search" id="dnth-tools-tab-search" class="dnth-tools-search" placeholder="<?php esc_attr_e( 'Search tool by name...', 'devnahian' ); ?>" />
		<div class="dnth-tools-meta-right">
			<span id="dnth-tools-visible-count">
				<?php
				printf(
					/* translators: %s: Number of tools listed. */
					esc_html__( '%s tools', 'devnahian' ),
					esc_html( number_format_i18n( count( $tools_rows ) ) )
				);
				?>
			</span>
			<span>•</span>
			<span><?php echo esc_html( wp_date( get_option( 'date_format' ) ) ); ?></span>
		</div>
	</div>

	<div class="dnth-tools-tbl-wrap">
		<table class="dnth-tools-tbl" id="dnth-tools-tab-table">
			<thead>
				<tr>
					<th style="width:56px;"><?php esc_html_e( '#', 'devnahian' ); ?></th>
					<th><?php esc_html_e( 'Tool Name', 'devnahian' ); ?></th>
					<th><?php esc_html_e( 'Today Used', 'devnahian' ); ?></th>
					<th><?php esc_html_e( 'Overall Used', 'devnahian' ); ?></th>
					<th style="width:110px;"><?php esc_html_e( 'Action', 'devnahian' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $tools_rows ) ) : ?>
					<tr>
						<td colspan="5" style="text-align:center;color:#64748b;padding:24px;">
							<?php esc_html_e( 'No published tool pages found yet.', 'devnahian' ); ?>
						</td>
					</tr>
				<?php else : ?>
					<?php foreach ( $tools_rows as $i => $r ) : ?>
						<tr class="js-tools-tab-row" data-filter="<?php echo esc_attr( strtolower( (string) ( $r['tool_name'] ?? '' ) . ' ' . (string) ( $r['title'] ?? '' ) ) ); ?>">
							<td style="color:#64748b;font-weight:700;"><?php echo (int) ( $i + 1 ); ?></td>
							<td><span class="dnth-tool-title-main"><?php echo esc_html( (string) ( $r['tool_name'] ?? '' ) ); ?></span></td>
							<td><span class="dnth-tbadge is-today"><?php echo esc_html( number_format_i18n( (int) ( $r['today'] ?? 0 ) ) ); ?></span></td>
							<td><span class="dnth-tbadge is-overall"><?php echo esc_html( number_format_i18n( (int) ( $r['overall'] ?? 0 ) ) ); ?></span></td>
							<td>
								<?php if ( ! empty( $r['url'] ) ) : ?>
									<a href="<?php echo esc_url( (string) $r['url'] ); ?>" target="_blank" rel="noopener noreferrer" class="dnth-tool-open-btn"><?php esc_html_e( 'Open ↗', 'devnahian' ); ?></a>
								<?php else : ?>
									&#8212;
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>
	</div>

	<script>
		(function() {
			var inp = document.getElementById('dnth-tools-tab-search');
			var rows = document.querySelectorAll('#dnth-tools-tab-table .js-tools-tab-row');
			var countLbl = document.getElementById('dnth-tools-visible-count');
			if (!inp || !rows.length) return;
			inp.addEventListener('input', function() {
				var q = String(inp.value || '').trim().toLowerCase();
				var shown = 0;
				rows.forEach(function(tr) {
					var hay = tr.getAttribute('data-filter') || '';
					var match = (!q || hay.indexOf(q) !== -1);
					tr.style.display = match ? '' : 'none';
					if (match) shown++;
				});
				if (countLbl) {
					countLbl.textContent = shown + (shown === 1 ? ' tool' : ' tools');
				}
			});
		})();
	</script>
</div>
<?php
/**
 * Template Name: Tool - Meeting Agenda & Action-Item Note Builder
 * Description: Client-side meeting agenda and action-item note builder turning topics, attendees, key decisions, and owner/due-date action lines into a clean plain-text or Markdown summary with presets, local auto-save, one-click copy, .MD/.TXT download, live usage counter, and full SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'Meeting Agenda & Action-Item Note Builder', 'devnahian' );

$page_permalink = get_permalink( $current_page_id );
if ( ! is_string( $page_permalink ) || '' === $page_permalink ) {
	$page_permalink = home_url( '/' );
}

$tools_hub_page = get_page_by_path( 'free-tools' );
if ( ! ( $tools_hub_page instanceof WP_Post ) ) {
	$tools_hub_page = get_page_by_path( 'tools' );
}
$tools_hub_url = ( $tools_hub_page instanceof WP_Post && 'publish' === $tools_hub_page->post_status )
	? (string) get_permalink( $tools_hub_page->ID )
	: home_url( '/free-tools/' );

$contact_page_url = home_url( '/contact/' );
$default_date_str = wp_date( 'M j, Y' );
$usage_count      = function_exists( 'devnahian_get_tool_usage_count' )
	? devnahian_get_tool_usage_count( $current_page_id )
	: absint( get_post_meta( $current_page_id, '_dnth_tool_usage_count', true ) );
$usage_endpoint   = esc_url_raw( rest_url( 'dnth/v1/tool-use' ) );

$schema_data = array(
	'@context' => 'https://schema.org',
	'@graph'   => array(
		array(
			'@type'               => 'WebApplication',
			'name'                => $display_title,
			'url'                 => $page_permalink,
			'applicationCategory' => 'ProductivityApplication',
			'browserRequirements' => 'Requires JavaScript. Works in all modern desktop and mobile browsers.',
			'operatingSystem'     => 'Any (Web Browser)',
			'isAccessibleForFree' => true,
			'author'              => array(
				'@type' => 'Person',
				'name'  => 'Abdullah Nahian',
				'url'   => home_url( '/' ),
			),
			'offers'              => array(
				'@type'         => 'Offer',
				'price'         => '0',
				'priceCurrency' => 'USD',
			),
			'featureList'         => array(
				'Formats meeting title, date, attendees, agenda items, decisions, and action items',
				'Supports owner and due-date formatting using Task | Owner | Due syntax',
				'Plain Text and Markdown output formats with one-click copy, .MD/.TXT export, and local auto-save',
				'Zero server upload browser-only productivity utility for teams and freelancers',
			),
		),
		array(
			'@type'           => 'BreadcrumbList',
			'itemListElement' => array(
				array(
					'@type'    => 'ListItem',
					'position' => 1,
					'name'     => 'Home',
					'item'     => home_url( '/' ),
				),
				array(
					'@type'    => 'ListItem',
					'position' => 2,
					'name'     => 'Free Tools',
					'item'     => $tools_hub_url,
				),
				array(
					'@type'    => 'ListItem',
					'position' => 3,
					'name'     => $display_title,
					'item'     => $page_permalink,
				),
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'How should I enter action items so owners and due dates format cleanly?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Enter one action item per line using Task | Owner | Due (for example: Publish launch checklist | Nahian | Friday), or just enter plain task lines.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I use this tool both before a meeting for an agenda and after for notes?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Fill in agenda topics ahead of time to share a plan, or fill in decisions and action items afterward to send a recap.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Why separate decisions from action items in meeting notes?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Listing agreed decisions separately prevents re-opening settled choices and makes follow-up tasks easy to track.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my meeting notes or client details stored on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Formatting and local auto-save run locally inside your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom web tools or WordPress development?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom web tools, client portals, or WordPress development, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-mna-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(14, 165, 233, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.07), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) { .dnth-mna-wrap { padding: 20px 0 68px; } }
		.dnth-mna-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-mna-card { padding: 16px; border-radius: 20px; } }
		.dnth-mna-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-mna-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-mna-pill {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			padding: 6px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #f0f9ff;
			border: 1px solid #bae6fd;
			color: #0369a1;
			line-height: 1.2;
		}
		.dnth-mna-pill.is-green { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
		.dnth-mna-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-mna-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-mna-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

		/* Grid */
		.dnth-mna-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: stretch;
		}
		@media (max-width: 960px) { .dnth-mna-grid { grid-template-columns: 1fr; gap: 18px; } }
		.dnth-mna-panel {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 22px;
			display: flex;
			flex-direction: column;
			gap: 13px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-mna-panel { padding: 15px; border-radius: 16px; gap: 12px; } }
		.dnth-mna-panel-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-mna-panel h2 { margin: 0; font-size: 1.08rem; font-weight: 800; color: #0f172a; }
		.dnth-mna-presets { display: flex; gap: 6px; flex-wrap: wrap; }
		.dnth-mna-pchip {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			padding: 5px 10px;
			border-radius: 999px;
			font-size: 11.5px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.14s ease;
		}
		.dnth-mna-pchip:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }

		.dnth-mna-row-2 { display: grid; grid-template-columns: 1.4fr 1fr; gap: 12px; }
		@media (max-width: 560px) { .dnth-mna-row-2 { grid-template-columns: 1fr; } }

		.dnth-mna-field {
			display: flex;
			flex-direction: column;
			gap: 6px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 11px 13px;
			min-width: 0;
			box-shadow: 0 2px 6px rgba(15, 23, 42, 0.02);
		}
		.dnth-mna-field label { font-size: 12.5px; font-weight: 800; color: #0f172a; }
		.dnth-mna-hint { font-size: 11.5px; color: #64748b; font-weight: 600; }

		.dnth-mna-input,
		.dnth-mna-textarea {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #0f172a;
			font-size: 13px;
			font-weight: 600;
			font-family: inherit;
			transition: border-color 0.15s ease, background 0.15s ease, box-shadow 0.15s ease;
		}
		.dnth-mna-input { height: 40px; padding: 0 11px; }
		.dnth-mna-textarea { min-height: 78px; padding: 10px 12px; line-height: 1.55; resize: vertical; }
		.dnth-mna-input:focus, .dnth-mna-textarea:focus, .dnth-mna-out-area:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}

		.dnth-mna-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-mna-fmt-bar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-mna-fmt-group { display: flex; gap: 7px; flex-wrap: wrap; }
		.dnth-mna-fmt-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			padding: 6px 12px;
			min-height: 35px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-mna-fmt-btn:hover,
		.dnth-mna-fmt-btn.is-active {
			border-color: #0284c7;
			color: #ffffff;
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
		}
		.dnth-mna-stat-chip {
			font-size: 11.5px;
			font-weight: 700;
			color: #475569;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-mna-out-actions { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
		@media (max-width: 480px) { .dnth-mna-out-actions { width: 100%; } }
		.dnth-mna-reset {
			padding: 8px 12px;
			min-height: 38px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-mna-reset:hover { border-color: #0f172a; color: #0f172a; }
		.dnth-mna-copy {
			padding: 9px 14px;
			min-height: 38px;
			border-radius: 11px;
			border: none;
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
			color: #ffffff;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
			box-shadow: 0 6px 14px rgba(2, 132, 199, 0.22);
			transition: all 0.15s ease;
		}
		@media (max-width: 480px) { .dnth-mna-reset, .dnth-mna-copy { flex: 1 1 auto; } }
		.dnth-mna-copy:hover { background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%); transform: translateY(-1px); }
		.dnth-mna-copy.is-copied { background: #15803d; }

		.dnth-mna-out-area {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 390px;
			padding: 15px;
			border-radius: 14px;
			border: 1px solid #1e293b;
			background: #0f172a;
			color: #f8fafc;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.4px;
			line-height: 1.65;
			resize: vertical;
		}
		@media (max-width: 640px) { .dnth-mna-out-area { min-height: 300px; padding: 13px; font-size: 12px; } }
		.dnth-mna-out-area:focus { outline: none; border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2); }

		/* SEO & FAQ */
		.dnth-mna-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-mna-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-mna-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-mna-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-mna-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-mna-seo-card p, .dnth-mna-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-mna-seo-card p { margin: 0 0 12px; }
		.dnth-mna-seo-card ol, .dnth-mna-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-mna-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-mfaq-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-mfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-mfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-mfaq-item summary {
			list-style: none;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			padding: 15px 16px;
			min-height: 52px;
			font-size: 14.5px;
			font-weight: 800;
			color: #0f172a;
			cursor: pointer;
			user-select: none;
		}
		@media (max-width: 600px) { .dnth-mfaq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-mfaq-item summary::-webkit-details-marker { display: none; }
		.dnth-mfaq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
		.dnth-mfaq-q-icon {
			width: 32px;
			height: 32px;
			border-radius: 10px;
			background: #f0f9ff;
			color: #0369a1;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}
		.dnth-mfaq-item[open] .dnth-mfaq-q-icon { background: #0284c7; color: #ffffff; }
		.dnth-mfaq-chevron {
			width: 30px;
			height: 30px;
			border-radius: 9px;
			background: #ffffff;
			border: 1px solid #cbd5e1;
			color: #475569;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
			transition: transform 0.2s ease, background 0.16s ease, color 0.16s ease, border-color 0.16s ease;
		}
		.dnth-mfaq-item[open] .dnth-mfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-mfaq-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-mfaq-answer { padding: 0 15px 15px 15px; } }
		.dnth-mfaq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
		.dnth-mfaq-cta-box {
			margin-top: 14px;
			padding: 15px 18px;
			border-radius: 14px;
			background: linear-gradient(135deg, #f0f9ff 0%, #eff6ff 100%);
			border: 1px solid #bae6fd;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
		}
		.dnth-mfaq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-mfaq-cta-btn {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 7px;
			padding: 10px 16px;
			min-height: 40px;
			border-radius: 11px;
			background: #0284c7;
			color: #ffffff;
			font-size: 13px;
			font-weight: 700;
			text-decoration: none;
			transition: background 0.16s ease, transform 0.16s ease;
		}
		.dnth-mfaq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
	</style>

	<!-- Theme-Matched Hero & Breadcrumb -->
	<section class="dnth-projects-hero" aria-label="<?php esc_attr_e( 'Tool header and breadcrumb', 'devnahian' ); ?>">
		<div class="dnth-container dnth-projects-hero-inner">
			<nav class="dnth-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'devnahian' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
					<span><?php esc_html_e( 'Home', 'devnahian' ); ?></span>
				</a>
				<span class="dnth-breadcrumb-sep" aria-hidden="true">/</span>
				<a href="<?php echo esc_url( $tools_hub_url ); ?>"><?php esc_html_e( 'Free Tools', 'devnahian' ); ?></a>
				<span class="dnth-breadcrumb-sep" aria-hidden="true">/</span>
				<span class="dnth-breadcrumb-current"><?php echo esc_html( $display_title ); ?></span>
			</nav>
			<h1><?php echo esc_html( $display_title ); ?></h1>
			<p><?php esc_html_e( 'Organize meeting topics, decisions, and action items with owners and due dates locally in your browser without code.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-mna-wrap">
		<div class="dnth-container">
			<div class="dnth-mna-card">
				<div class="dnth-mna-topbar">
					<div class="dnth-mna-pills">
						<span class="dnth-mna-pill"><?php esc_html_e( 'Meeting Notes Builder Pro', 'devnahian' ); ?></span>
						<span class="dnth-mna-pill is-green"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-mna-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-mna-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-mna-note"><?php esc_html_e( 'Plain Text & Markdown • Presets, auto-save & export', 'devnahian' ); ?></span>
				</div>

				<!-- Workspace -->
				<div class="dnth-mna-grid">
					<div class="dnth-mna-panel">
						<div class="dnth-mna-panel-head">
							<h2><?php esc_html_e( 'Meeting Details & Items', 'devnahian' ); ?></h2>
							<div class="dnth-mna-presets" aria-label="<?php esc_attr_e( 'Meeting presets', 'devnahian' ); ?>">
								<button type="button" class="dnth-mna-pchip" data-mpreset="sync"><?php esc_html_e( 'Weekly Sync', 'devnahian' ); ?></button>
								<button type="button" class="dnth-mna-pchip" data-mpreset="kickoff"><?php esc_html_e( 'Project Kickoff', 'devnahian' ); ?></button>
								<button type="button" class="dnth-mna-pchip" data-mpreset="retro"><?php esc_html_e( 'Sprint Retro', 'devnahian' ); ?></button>
							</div>
						</div>

						<div class="dnth-mna-row-2">
							<div class="dnth-mna-field">
								<label for="dnth-a-title"><?php esc_html_e( 'Meeting Title', 'devnahian' ); ?></label>
								<input type="text" id="dnth-a-title" class="dnth-mna-input" value="Weekly Website & Content Sync" />
							</div>
							<div class="dnth-mna-field">
								<label for="dnth-a-date"><?php esc_html_e( 'Date', 'devnahian' ); ?></label>
								<input type="text" id="dnth-a-date" class="dnth-mna-input" value="<?php echo esc_attr( $default_date_str ); ?>" />
							</div>
						</div>

						<div class="dnth-mna-field">
							<label for="dnth-a-attendees"><?php esc_html_e( 'Attendees (Optional)', 'devnahian' ); ?></label>
							<input type="text" id="dnth-a-attendees" class="dnth-mna-input" value="Sarah, Nahian" placeholder="<?php esc_attr_e( 'Comma-separated names', 'devnahian' ); ?>" />
						</div>

						<div class="dnth-mna-field">
							<label for="dnth-a-agenda"><?php esc_html_e( 'Agenda Topics (One Per Line)', 'devnahian' ); ?></label>
							<textarea id="dnth-a-agenda" class="dnth-mna-textarea" aria-label="<?php esc_attr_e( 'Agenda topics', 'devnahian' ); ?>"><?php echo esc_textarea( "Review upcoming landing page launch\nCheck speed and mobile layout polish" ); ?></textarea>
						</div>

						<div class="dnth-mna-field">
							<label for="dnth-a-decisions"><?php esc_html_e( 'Key Decisions (One Per Line)', 'devnahian' ); ?></label>
							<textarea id="dnth-a-decisions" class="dnth-mna-textarea" aria-label="<?php esc_attr_e( 'Key decisions', 'devnahian' ); ?>"><?php echo esc_textarea( "Keep hero layout focused with a single clear call to action\nRun final mobile check before publishing" ); ?></textarea>
						</div>

						<div class="dnth-mna-field">
							<label for="dnth-a-actions"><?php esc_html_e( 'Action Items (Task | Owner | Due)', 'devnahian' ); ?></label>
							<span class="dnth-mna-hint"><?php esc_html_e( 'Optional | separates task, owner, and due date', 'devnahian' ); ?></span>
							<textarea id="dnth-a-actions" class="dnth-mna-textarea" aria-label="<?php esc_attr_e( 'Action items', 'devnahian' ); ?>"><?php echo esc_textarea( "Finalize landing page copy | Sarah | Tuesday\nCompress hero images and test mobile | Nahian | Wednesday" ); ?></textarea>
						</div>
					</div>

					<div class="dnth-mna-panel">
						<div class="dnth-mna-out-head">
							<h2><?php esc_html_e( 'Formatted Notes', 'devnahian' ); ?></h2>
							<div class="dnth-mna-out-actions">
								<button type="button" class="dnth-mna-copy" id="dnth-a-copy-btn">
									<span id="dnth-a-copy-label"><?php esc_html_e( 'Copy Notes', 'devnahian' ); ?></span>
								</button>
								<button type="button" class="dnth-mna-reset" id="dnth-a-dl-btn"><?php esc_html_e( 'Download', 'devnahian' ); ?></button>
								<button type="button" class="dnth-mna-reset" id="dnth-a-reset-btn"><?php esc_html_e( 'Rebuild', 'devnahian' ); ?></button>
							</div>
						</div>

						<div class="dnth-mna-fmt-bar">
							<div class="dnth-mna-fmt-group" role="group" aria-label="<?php esc_attr_e( 'Output format', 'devnahian' ); ?>">
								<button type="button" class="dnth-mna-fmt-btn is-active" data-afmt="plain"><?php esc_html_e( 'Plain Text', 'devnahian' ); ?></button>
								<button type="button" class="dnth-mna-fmt-btn" data-afmt="markdown"><?php esc_html_e( 'Markdown', 'devnahian' ); ?></button>
							</div>
							<span class="dnth-mna-stat-chip" id="dnth-a-stat-chip">0 items</span>
						</div>

						<textarea id="dnth-a-output" class="dnth-mna-out-area" aria-label="<?php esc_attr_e( 'Formatted meeting notes', 'devnahian' ); ?>"></textarea>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-mna-seo">
				<div class="dnth-mna-seo-grid">
					<div class="dnth-mna-seo-card">
						<h2><?php esc_html_e( 'How to Build Clear Meeting Notes', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Add Meeting Title, Date & Attendees:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Give the session a clear label, date, and attendee list—or pick a quick preset—so notes stay easy to search later.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'List Agenda, Decisions & Actions:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Enter one item per line, and optionally use Task | Owner | Due for action items.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Copy or Download:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Switch between Plain Text and Markdown, then copy or download a .TXT or .MD file.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-mna-seo-card">
						<h2><?php esc_html_e( 'Follow-Up Habits That Stick', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Assign One Clear Owner:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Action items move faster when each task has a single clear owner and target date.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Capture Decisions Explicitly:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Writing down what was decided prevents confusion about next steps.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Send Recaps Promptly:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Sharing a concise summary shortly after the call keeps momentum high.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-mna-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-mfaq-list" id="dnth-mna-faq">
						<details class="dnth-mfaq-item" open>
							<summary>
								<span class="dnth-mfaq-q-left">
									<span class="dnth-mfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
									</span>
									<span><?php esc_html_e( 'How should I enter action items so owners and due dates format cleanly?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-mfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-mfaq-answer">
								<p><?php esc_html_e( 'Use Task | Owner | Due on each line, or write plain task lines if owner and due date are not needed yet.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-mfaq-item">
							<summary>
								<span class="dnth-mfaq-q-left">
									<span class="dnth-mfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I use this tool both before a meeting for an agenda and after for notes?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-mfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-mfaq-answer">
								<p><?php esc_html_e( 'Yes. Start with agenda topics before the call, then add decisions and action items afterward.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-mfaq-item">
							<summary>
								<span class="dnth-mfaq-q-left">
									<span class="dnth-mfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/></svg>
									</span>
									<span><?php esc_html_e( 'Why separate decisions from action items in meeting notes?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-mfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-mfaq-answer">
								<p><?php esc_html_e( 'Separating decisions from tasks makes agreed direction clear and highlights who owns each follow-up.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-mfaq-item">
							<summary>
								<span class="dnth-mfaq-q-left">
									<span class="dnth-mfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my meeting notes or client details stored on this server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-mfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-mfaq-answer">
								<p><?php esc_html_e( 'No. Formatting and local auto-save run locally inside your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-mfaq-item">
							<summary>
								<span class="dnth-mfaq-q-left">
									<span class="dnth-mfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom web tools or WordPress development?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-mfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-mfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom web tools, client portals, or WordPress development, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-mfaq-cta-box">
									<span class="dnth-mfaq-cta-text"><?php esc_html_e( 'Need custom web tools or WordPress development?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-mfaq-cta-btn">
										<span><?php esc_html_e( 'Get in Touch', 'devnahian' ); ?></span>
										<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
									</a>
								</div>
							</div>
						</details>
					</div>
				</div>
			</div>
		</div>
	</section>

	<script type="application/ld+json"><?php echo wp_json_encode( $schema_data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>

	<script>
		(function() {
			var toolPostId = <?php echo (int) $current_page_id; ?>;
			var usageEndpoint = <?php echo wp_json_encode( $usage_endpoint ); ?>;
			var usageNumEl = document.getElementById('dnth-tool-usage-num');
			var usageTracked = false;

			// Sync latest usage count on page load to bypass full-page cache.
			if (toolPostId && usageEndpoint && usageNumEl) {
				fetch(usageEndpoint + '?post_id=' + encodeURIComponent(toolPostId), {
					method: 'GET',
					credentials: 'omit'
				})
				.then(function(r) { return r.json(); })
				.then(function(data) {
					if (data && data.ok && typeof data.count === 'number') {
						usageNumEl.textContent = data.count.toLocaleString();
					}
				})
				.catch(function() {});
			}

			function recordToolUsage() {
				if (usageTracked || !toolPostId || !usageEndpoint) return;
				usageTracked = true;
				fetch(usageEndpoint, {
					method: 'POST',
					headers: { 'Content-Type': 'application/json' },
					body: JSON.stringify({ post_id: toolPostId }),
					keepalive: true
				})
				.then(function(r) { return r.json(); })
				.then(function(data) {
					if (data && data.ok && typeof data.count === 'number' && usageNumEl) {
						usageNumEl.textContent = data.count.toLocaleString();
					}
				})
				.catch(function() {});
			}

			var presetChips = document.querySelectorAll('.dnth-mna-pchip');
			var titleEl = document.getElementById('dnth-a-title');
			var dateEl = document.getElementById('dnth-a-date');
			var attendeesEl = document.getElementById('dnth-a-attendees');
			var agendaEl = document.getElementById('dnth-a-agenda');
			var decisionsEl = document.getElementById('dnth-a-decisions');
			var actionsEl = document.getElementById('dnth-a-actions');

			var fmtBtns = document.querySelectorAll('.dnth-mna-fmt-btn');
			var statChip = document.getElementById('dnth-a-stat-chip');
			var resetBtn = document.getElementById('dnth-a-reset-btn');
			var dlBtn = document.getElementById('dnth-a-dl-btn');
			var outEl = document.getElementById('dnth-a-output');
			var copyBtn = document.getElementById('dnth-a-copy-btn');
			var copyLabel = document.getElementById('dnth-a-copy-label');
			var faqDetails = document.querySelectorAll('#dnth-mna-faq details.dnth-mfaq-item');

			var storageKey = 'dnth_meeting_notes_v1';
			var outFormat = 'plain';

			var meetingPresets = {
				sync: {
					title: 'Weekly Website & Content Sync',
					attendees: 'Sarah, Nahian',
					agenda: 'Review upcoming landing page launch\nCheck speed and mobile layout polish',
					decisions: 'Keep hero layout focused with a single clear call to action\nRun final mobile check before publishing',
					actions: 'Finalize landing page copy | Sarah | Tuesday\nCompress hero images and test mobile | Nahian | Wednesday'
				},
				kickoff: {
					title: 'Client Project Kickoff',
					attendees: 'Client Lead, Product Owner, Nahian',
					agenda: 'Align on project scope, milestones, and deliverables\nConfirm brand assets, hosting access, and communication cadence',
					decisions: 'Use weekly status check-ins and share staging builds before final sign-off',
					actions: 'Send brand guidelines and copy deck | Client Lead | Thursday\nSet up staging environment and starter structure | Nahian | Friday'
				},
				retro: {
					title: 'Sprint Retrospective',
					attendees: 'Design, Engineering, QA',
					agenda: 'What went well in the last sprint\nWhere bottlenecks or rework slowed us down',
					decisions: 'Add checklist review before moving tasks to QA',
					actions: 'Document reusable component patterns | Nahian | Next Monday\nUpdate QA regression checklist | QA | Next Tuesday'
				}
			};

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			function splitNonEmptyLines(txt) {
				return String(txt || '')
					.split(/\r?\n/)
					.map(function(l) { return l.trim(); })
					.filter(function(l) { return l.length > 0; });
			}

			function saveLocalState() {
				try {
					localStorage.setItem(storageKey, JSON.stringify({
						title: titleEl ? titleEl.value : '',
						date: dateEl ? dateEl.value : '',
						attendees: attendeesEl ? attendeesEl.value : '',
						agenda: agendaEl ? agendaEl.value : '',
						decisions: decisionsEl ? decisionsEl.value : '',
						actions: actionsEl ? actionsEl.value : '',
						outFormat: outFormat
					}));
				} catch (e) {}
			}

			function loadLocalState() {
				try {
					var raw = localStorage.getItem(storageKey);
					if (!raw) return;
					var st = JSON.parse(raw);
					if (!st || typeof st !== 'object') return;
					if (typeof st.title === 'string' && titleEl) titleEl.value = st.title;
					if (typeof st.date === 'string' && dateEl) dateEl.value = st.date;
					if (typeof st.attendees === 'string' && attendeesEl) attendeesEl.value = st.attendees;
					if (typeof st.agenda === 'string' && agendaEl) agendaEl.value = st.agenda;
					if (typeof st.decisions === 'string' && decisionsEl) decisionsEl.value = st.decisions;
					if (typeof st.actions === 'string' && actionsEl) actionsEl.value = st.actions;
					if (st.outFormat === 'markdown' || st.outFormat === 'plain') {
						outFormat = st.outFormat;
						fmtBtns.forEach(function(b) {
							b.classList.toggle('is-active', (b.getAttribute('data-afmt') || 'plain') === outFormat);
						});
					}
				} catch (e) {}
			}

			function buildMeetingNotes(isUserInteraction) {
				if (isUserInteraction) recordToolUsage();
				if (!outEl) return;

				var mTitle = (titleEl && titleEl.value.trim()) || 'Meeting Notes';
				var mDate = (dateEl && dateEl.value.trim()) || '';
				var mAttendees = (attendeesEl && attendeesEl.value.trim()) || '';
				var agendaLines = splitNonEmptyLines(agendaEl ? agendaEl.value : '');
				var decisionLines = splitNonEmptyLines(decisionsEl ? decisionsEl.value : '');
				var actionLines = splitNonEmptyLines(actionsEl ? actionsEl.value : '');

				if (statChip) {
					statChip.textContent = agendaLines.length + ' agenda • ' + decisionLines.length + ' decisions • ' + actionLines.length + ' actions';
				}

				var out = [];
				if (outFormat === 'markdown') {
					out.push('# ' + mTitle + (mDate ? ' (' + mDate + ')' : ''));
					if (mAttendees) out.push('**Attendees:** ' + mAttendees);

					if (agendaLines.length) {
						out.push('', '## Agenda');
						agendaLines.forEach(function(item, idx) {
							out.push((idx + 1) + '. ' + item);
						});
					}

					if (decisionLines.length) {
						out.push('', '## Key Decisions');
						decisionLines.forEach(function(item) {
							out.push('- ' + item);
						});
					}

					if (actionLines.length) {
						out.push('', '## Action Items');
						actionLines.forEach(function(line) {
							var parts = line.split('|').map(function(p) { return p.trim(); });
							var task = parts[0] || '';
							var owner = parts[1] || '';
							var due = parts[2] || '';
							var meta = [];
							if (owner) meta.push('@' + owner);
							if (due) meta.push('Due: ' + due);
							out.push('- [ ] ' + task + (meta.length ? ' _(' + meta.join(' | ') + ')_' : ''));
						});
					}
				} else {
					out.push(mTitle + (mDate ? ' — ' + mDate : ''));
					if (mAttendees) out.push('Attendees: ' + mAttendees);

					if (agendaLines.length) {
						out.push('', 'Agenda:');
						agendaLines.forEach(function(item, idx) {
							out.push((idx + 1) + '. ' + item);
						});
					}

					if (decisionLines.length) {
						out.push('', 'Decisions:');
						decisionLines.forEach(function(item) {
							out.push('• ' + item);
						});
					}

					if (actionLines.length) {
						out.push('', 'Action Items:');
						actionLines.forEach(function(line) {
							var parts = line.split('|').map(function(p) { return p.trim(); });
							var task = parts[0] || '';
							var owner = parts[1] || '';
							var due = parts[2] || '';
							var meta = [];
							if (owner) meta.push('Owner: ' + owner);
							if (due) meta.push('Due: ' + due);
							out.push('• ' + task + (meta.length ? ' (' + meta.join(', ') + ')' : ''));
						});
					}
				}

				outEl.value = out.join('\n');
				saveLocalState();
			}

			presetChips.forEach(function(chip) {
				chip.addEventListener('click', function() {
					var key = chip.getAttribute('data-mpreset') || 'sync';
					var pr = meetingPresets[key];
					if (!pr) return;
					if (titleEl) titleEl.value = pr.title;
					if (attendeesEl) attendeesEl.value = pr.attendees;
					if (agendaEl) agendaEl.value = pr.agenda;
					if (decisionsEl) decisionsEl.value = pr.decisions;
					if (actionsEl) actionsEl.value = pr.actions;
					buildMeetingNotes(true);
				});
			});

			fmtBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					outFormat = btn.getAttribute('data-afmt') || 'plain';
					fmtBtns.forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');
					buildMeetingNotes(true);
				});
			});

			[titleEl, dateEl, attendeesEl, agendaEl, decisionsEl, actionsEl].forEach(function(el) {
				if (el) el.addEventListener('input', function() { buildMeetingNotes(true); });
			});

			if (resetBtn) {
				resetBtn.addEventListener('click', function() { buildMeetingNotes(true); });
			}

			if (dlBtn && outEl) {
				dlBtn.addEventListener('click', function() {
					if (!outEl.value.trim()) return;
					recordToolUsage();
					var ext = outFormat === 'markdown' ? 'md' : 'txt';
					var blob = new Blob([outEl.value + '\n'], { type: 'text/plain;charset=utf-8' });
					var u = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = u;
					a.download = 'meeting-notes.' + ext;
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					URL.revokeObjectURL(u);
				});
			}

			if (copyBtn && outEl) {
				copyBtn.addEventListener('click', function() {
					if (!outEl.value) return;
					recordToolUsage();
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Notes';
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(outEl.value).then(done).catch(function() {
							outEl.select();
							try { document.execCommand('copy'); } catch (e) {}
							done();
						});
					} else {
						outEl.select();
						try { document.execCommand('copy'); } catch (e) {}
						done();
					}
				});
			}

			loadLocalState();
			buildMeetingNotes(false);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();
<?php
/**
 * Template Name: Free Tools Hub
 * Description: Light-mode Free Tools directory for devnahian with all 50 client-side tools, ordered listing, clean pagination, category filter tabs, live search, lightweight SVG symbol sprites, and CollectionPage + ItemList + BreadcrumbList schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

if ( ! function_exists( 'devnahian_get_tool_usage_count' ) ) {
	/**
	 * Resolve tool usage count with lightweight fallback.
	 *
	 * @param string $option_key Option name in wp_options.
	 * @param int    $fallback   Base count if option is not yet initialized.
	 * @return int
	 */
	function devnahian_get_tool_usage_count( $option_key, $fallback ) {
		if ( '' === $option_key ) {
			return (int) $fallback;
		}
		$val = (int) get_option( $option_key, 0 );
		return max( (int) $fallback, $val );
	}
}

if ( ! function_exists( 'devnahian_tools_hub_thumbnail_svg' ) ) {
	/**
	 * Lightweight SVG symbol references & icons to prevent duplicate IDs and reduce DOM size.
	 *
	 * @param string $key Visual key.
	 * @return string SVG markup.
	 */
	function devnahian_tools_hub_thumbnail_svg( $key ) {
		$icons = array(
			'search' => '<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>',
			'arrow'  => '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>',
		);

		if ( isset( $icons[ $key ] ) ) {
			return $icons[ $key ];
		}

		$valid_symbols = array( 'seo', 'ai', 'dev', 'wp', 'creator' );
		$symbol_key    = in_array( $key, $valid_symbols, true ) ? $key : 'seo';

		return '<svg viewBox="0 0 440 210" width="440" height="210" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><use href="#dnth-symbol-' . esc_attr( $symbol_key ) . '"/></svg>';
	}
}

$tools_list = array(
	// 1–15
	array(
		'slug'       => 'bulk-image-to-webp-converter',
		'title'      => __( 'Bulk Image to WebP Converter', 'devnahian' ),
		'desc'       => __( 'Convert and compress PNG/JPG images into fast WebP format inside your browser with batch export.', 'devnahian' ),
		'cat_name'   => __( 'SEO & Speed', 'devnahian' ),
		'cat_slug'   => 'seo',
		'badge'      => __( 'Popular', 'devnahian' ),
		'thumb'      => 'seo',
		'option_key' => 'dnth_lifetime_webp_converted_count',
		'base_count' => 14250,
	),
	array(
		'slug'       => 'ai-prompt-architect-enhancer',
		'title'      => __( 'AI Prompt Architect & Enhancer', 'devnahian' ),
		'desc'       => __( 'Structure rough ideas into clear prompts with role, context, and output instructions.', 'devnahian' ),
		'cat_name'   => __( 'AI & Writing', 'devnahian' ),
		'cat_slug'   => 'ai',
		'badge'      => __( 'Trending', 'devnahian' ),
		'thumb'      => 'ai',
		'option_key' => 'dnth_tool_usage_ai_prompt_architect',
		'base_count' => 1240,
	),
	array(
		'slug'       => 'json-ld-schema-markup-generator',
		'title'      => __( 'JSON-LD Schema Markup Generator', 'devnahian' ),
		'desc'       => __( 'Generate structured JSON-LD markup for FAQ, Article, Product, Local Business, and pages.', 'devnahian' ),
		'cat_name'   => __( 'SEO & Speed', 'devnahian' ),
		'cat_slug'   => 'seo',
		'badge'      => '',
		'thumb'      => 'seo',
		'option_key' => 'dnth_tool_usage_jsonld_schema_generator',
		'base_count' => 2940,
	),
	array(
		'slug'       => 'youtube-thumbnail-title-ctr-checker',
		'title'      => __( 'YouTube Thumbnail & Title CTR Checker', 'devnahian' ),
		'desc'       => __( 'Preview YouTube thumbnails and review video title clarity and length in your browser.', 'devnahian' ),
		'cat_name'   => __( 'Creator & Productivity', 'devnahian' ),
		'cat_slug'   => 'creator',
		'badge'      => '',
		'thumb'      => 'creator',
		'option_key' => 'dnth_tool_usage_youtube_thumbnail_ctr',
		'base_count' => 6240,
	),
	array(
		'slug'       => 'text-case-slug-line-cleaner',
		'title'      => __( 'Text Case, Slug & Line Cleaner', 'devnahian' ),
		'desc'       => __( 'Convert text cases, generate clean URL slugs, trim spaces, and clean duplicate lines.', 'devnahian' ),
		'cat_name'   => __( 'AI & Writing', 'devnahian' ),
		'cat_slug'   => 'ai',
		'badge'      => '',
		'thumb'      => 'ai',
		'option_key' => 'dnth_tool_usage_text_case_slug_cleaner',
		'base_count' => 3640,
	),
	array(
		'slug'       => 'custom-qr-code-utm-link-builder',
		'title'      => __( 'Custom QR Code & UTM Link Builder', 'devnahian' ),
		'desc'       => __( 'Build campaign UTM links and generate QR codes with instant copy and export.', 'devnahian' ),
		'cat_name'   => __( 'Creator & Productivity', 'devnahian' ),
		'cat_slug'   => 'creator',
		'badge'      => '',
		'thumb'      => 'creator',
		'option_key' => 'dnth_tool_usage_qr_utm_builder',
		'base_count' => 3180,
	),
	array(
		'slug'       => 'json-formatter-validator-minifier',
		'title'      => __( 'JSON Formatter, Validator & Minifier', 'devnahian' ),
		'desc'       => __( 'Format, validate, or minify JSON payloads in one click with zero server upload.', 'devnahian' ),
		'cat_name'   => __( 'Developer & UI', 'devnahian' ),
		'cat_slug'   => 'dev',
		'badge'      => '',
		'thumb'      => 'dev',
		'option_key' => 'dnth_tool_usage_json_formatter_studio',
		'base_count' => 3420,
	),
	array(
		'slug'       => 'css-glassmorphism-shadow-studio',
		'title'      => __( 'CSS Glassmorphism & Shadow Studio', 'devnahian' ),
		'desc'       => __( 'Create glassmorphic card styles and layered box shadows with live CSS copy.', 'devnahian' ),
		'cat_name'   => __( 'Developer & UI', 'devnahian' ),
		'cat_slug'   => 'dev',
		'badge'      => '',
		'thumb'      => 'dev',
		'option_key' => 'dnth_tool_usage_css_glass_studio',
		'base_count' => 1560,
	),
	array(
		'slug'       => 'wordpress-robots-txt-htaccess-builder',
		'title'      => __( 'WordPress robots.txt & .htaccess Builder', 'devnahian' ),
		'desc'       => __( 'Build robots.txt directives and .htaccess rules for WordPress sites.', 'devnahian' ),
		'cat_name'   => __( 'WordPress & Security', 'devnahian' ),
		'cat_slug'   => 'wp',
		'badge'      => '',
		'thumb'      => 'wp',
		'option_key' => 'dnth_tool_usage_wp_robots_htaccess_builder',
		'base_count' => 3890,
	),
	array(
		'slug'       => 'freelance-rate-website-roi-calculator',
		'title'      => __( 'Freelance Rate & Website ROI Calculator', 'devnahian' ),
		'desc'       => __( 'Estimate project pricing, hourly rates, and return on investment directly in your browser.', 'devnahian' ),
		'cat_name'   => __( 'Creator & Productivity', 'devnahian' ),
		'cat_slug'   => 'creator',
		'badge'      => '',
		'thumb'      => 'creator',
		'option_key' => 'dnth_tool_usage_freelance_roi_calculator',
		'base_count' => 2140,
	),
	array(
		'slug'       => 'strong-password-api-key-generator',
		'title'      => __( 'Strong Password & API Key Generator', 'devnahian' ),
		'desc'       => __( 'Generate random passwords, keys, and tokens locally using browser randomness.', 'devnahian' ),
		'cat_name'   => __( 'WordPress & Security', 'devnahian' ),
		'cat_slug'   => 'wp',
		'badge'      => '',
		'thumb'      => 'wp',
		'option_key' => 'dnth_tool_usage_crypto_password_keygen',
		'base_count' => 4150,
	),
	array(
		'slug'       => 'word-character-reading-time-counter',
		'title'      => __( 'Word, Character & Reading Time Counter', 'devnahian' ),
		'desc'       => __( 'Count words, characters, sentences, paragraphs, and reading or speaking time live.', 'devnahian' ),
		'cat_name'   => __( 'AI & Writing', 'devnahian' ),
		'cat_slug'   => 'ai',
		'badge'      => '',
		'thumb'      => 'ai',
		'option_key' => 'dnth_tool_usage_word_char_reading_time_cnt',
		'base_count' => 4490,
	),
	array(
		'slug'       => 'meta-tag-open-graph-social-card-previewer',
		'title'      => __( 'Meta Tag, Open Graph & Social Card Previewer', 'devnahian' ),
		'desc'       => __( 'Preview search and social cards and copy clean meta and Open Graph tags.', 'devnahian' ),
		'cat_name'   => __( 'SEO & Speed', 'devnahian' ),
		'cat_slug'   => 'seo',
		'badge'      => '',
		'thumb'      => 'seo',
		'option_key' => 'dnth_tool_usage_meta_og_previewer',
		'base_count' => 2780,
	),
	array(
		'slug'       => 'color-palette-contrast-checker',
		'title'      => __( 'Color Palette & Contrast Checker', 'devnahian' ),
		'desc'       => __( 'Check foreground and background contrast ratios for readable UI text and buttons.', 'devnahian' ),
		'cat_name'   => __( 'Developer & UI', 'devnahian' ),
		'cat_slug'   => 'dev',
		'badge'      => '',
		'thumb'      => 'dev',
		'option_key' => 'dnth_tool_usage_color_contrast_studio',
		'base_count' => 1890,
	),
	array(
		'slug'       => 'ai-text-humanizer-readability-polisher',
		'title'      => __( 'AI Text Humanizer & Readability Polisher', 'devnahian' ),
		'desc'       => __( 'Tighten stiff phrasing, break up long sentences, and improve readability in your browser.', 'devnahian' ),
		'cat_name'   => __( 'AI & Writing', 'devnahian' ),
		'cat_slug'   => 'ai',
		'badge'      => '',
		'thumb'      => 'ai',
		'option_key' => 'dnth_tool_usage_text_readability_polisher',
		'base_count' => 4820,
	),

	// 16–30
	array(
		'slug'       => 'lorem-ipsum-placeholder-text-generator',
		'title'      => __( 'Lorem Ipsum & Placeholder Text Generator', 'devnahian' ),
		'desc'       => __( 'Generate placeholder paragraphs, sentences, or list items for layouts and wireframes.', 'devnahian' ),
		'cat_name'   => __( 'AI & Writing', 'devnahian' ),
		'cat_slug'   => 'ai',
		'badge'      => '',
		'thumb'      => 'ai',
		'option_key' => 'dnth_tool_usage_lorem_placeholder_gen',
		'base_count' => 2350,
	),
	array(
		'slug'       => 'base64-url-encoder-decoder',
		'title'      => __( 'Base64 & URL Encoder / Decoder', 'devnahian' ),
		'desc'       => __( 'Encode or decode Base64 strings and URL-encoded text right inside your browser.', 'devnahian' ),
		'cat_name'   => __( 'Developer & UI', 'devnahian' ),
		'cat_slug'   => 'dev',
		'badge'      => '',
		'thumb'      => 'dev',
		'option_key' => 'dnth_tool_usage_base64_url_codec',
		'base_count' => 2610,
	),
	array(
		'slug'       => 'csv-to-json-table-formatter',
		'title'      => __( 'CSV to JSON & Markdown Table Formatter', 'devnahian' ),
		'desc'       => __( 'Convert comma-separated values into clean JSON or Markdown tables in one click.', 'devnahian' ),
		'cat_name'   => __( 'Developer & UI', 'devnahian' ),
		'cat_slug'   => 'dev',
		'badge'      => '',
		'thumb'      => 'dev',
		'option_key' => 'dnth_tool_usage_csv_json_md_table',
		'base_count' => 2190,
	),
	array(
		'slug'       => 'regex-tester-pattern-builder',
		'title'      => __( 'Regex Tester & Common Pattern Builder', 'devnahian' ),
		'desc'       => __( 'Test regular expressions against sample text and inspect matched segments live.', 'devnahian' ),
		'cat_name'   => __( 'Developer & UI', 'devnahian' ),
		'cat_slug'   => 'dev',
		'badge'      => '',
		'thumb'      => 'dev',
		'option_key' => 'dnth_tool_usage_regex_tester_builder',
		'base_count' => 1980,
	),
	array(
		'slug'       => 'aspect-ratio-image-resizer-calculator',
		'title'      => __( 'Aspect Ratio & Image Dimension Calculator', 'devnahian' ),
		'desc'       => __( 'Calculate proportional width or height from aspect ratios like 16:9, 4:3, or 1:1.', 'devnahian' ),
		'cat_name'   => __( 'SEO & Speed', 'devnahian' ),
		'cat_slug'   => 'seo',
		'badge'      => '',
		'thumb'      => 'seo',
		'option_key' => 'dnth_tool_usage_aspect_ratio_calc',
		'base_count' => 2740,
	),
	array(
		'slug'       => 'css-flexbox-grid-layout-generator',
		'title'      => __( 'CSS Flexbox & Grid Layout Generator', 'devnahian' ),
		'desc'       => __( 'Configure columns, gaps, and alignment to generate clean CSS Flexbox or Grid code.', 'devnahian' ),
		'cat_name'   => __( 'Developer & UI', 'devnahian' ),
		'cat_slug'   => 'dev',
		'badge'      => '',
		'thumb'      => 'dev',
		'option_key' => 'dnth_tool_usage_css_flex_grid_gen',
		'base_count' => 2430,
	),
	array(
		'slug'       => 'css-linear-gradient-generator',
		'title'      => __( 'CSS Linear Gradient Generator', 'devnahian' ),
		'desc'       => __( 'Pick two colors and an angle to generate smooth CSS linear-gradient background rules.', 'devnahian' ),
		'cat_name'   => __( 'Developer & UI', 'devnahian' ),
		'cat_slug'   => 'dev',
		'badge'      => '',
		'thumb'      => 'dev',
		'option_key' => 'dnth_tool_usage_css_gradient_gen',
		'base_count' => 2050,
	),
	array(
		'slug'       => 'px-rem-em-typography-converter',
		'title'      => __( 'PX to REM / EM Typography Converter', 'devnahian' ),
		'desc'       => __( 'Convert pixel sizes to rem and em values based on your root font size.', 'devnahian' ),
		'cat_name'   => __( 'Developer & UI', 'devnahian' ),
		'cat_slug'   => 'dev',
		'badge'      => '',
		'thumb'      => 'dev',
		'option_key' => 'dnth_tool_usage_px_rem_em_converter',
		'base_count' => 2870,
	),
	array(
		'slug'       => 'sitemap-xml-generator',
		'title'      => __( 'XML Sitemap Generator', 'devnahian' ),
		'desc'       => __( 'Turn a list of URLs into a formatted sitemap.xml document with copy and download.', 'devnahian' ),
		'cat_name'   => __( 'SEO & Speed', 'devnahian' ),
		'cat_slug'   => 'seo',
		'badge'      => '',
		'thumb'      => 'seo',
		'option_key' => 'dnth_tool_usage_xml_sitemap_gen',
		'base_count' => 2510,
	),
	array(
		'slug'       => 'canonical-redirect-rule-builder',
		'title'      => __( 'Canonical & Redirect Rule Builder', 'devnahian' ),
		'desc'       => __( 'Generate canonical link tags and 301 redirect rules for clean URL consolidation.', 'devnahian' ),
		'cat_name'   => __( 'SEO & Speed', 'devnahian' ),
		'cat_slug'   => 'seo',
		'badge'      => '',
		'thumb'      => 'seo',
		'option_key' => 'dnth_tool_usage_canonical_redirect_builder',
		'base_count' => 1940,
	),
	array(
		'slug'       => 'wordpress-wp-config-snippet-builder',
		'title'      => __( 'WordPress wp-config.php Snippet Builder', 'devnahian' ),
		'desc'       => __( 'Build common wp-config.php constants for debugging, memory limits, and revisions.', 'devnahian' ),
		'cat_name'   => __( 'WordPress & Security', 'devnahian' ),
		'cat_slug'   => 'wp',
		'badge'      => '',
		'thumb'      => 'wp',
		'option_key' => 'dnth_tool_usage_wp_config_snippet_builder',
		'base_count' => 3120,
	),
	array(
		'slug'       => 'wordpress-custom-post-type-taxonomy-builder',
		'title'      => __( 'WordPress CPT & Taxonomy Snippet Builder', 'devnahian' ),
		'desc'       => __( 'Generate register_post_type and register_taxonomy PHP snippets for WordPress.', 'devnahian' ),
		'cat_name'   => __( 'WordPress & Security', 'devnahian' ),
		'cat_slug'   => 'wp',
		'badge'      => '',
		'thumb'      => 'wp',
		'option_key' => 'dnth_tool_usage_wp_cpt_tax_builder',
		'base_count' => 2690,
	),
	array(
		'slug'       => 'wordpress-shortcode-admin-notice-builder',
		'title'      => __( 'WordPress Shortcode & Admin Notice Builder', 'devnahian' ),
		'desc'       => __( 'Generate clean WordPress shortcode and admin notice PHP snippets in one click.', 'devnahian' ),
		'cat_name'   => __( 'WordPress & Security', 'devnahian' ),
		'cat_slug'   => 'wp',
		'badge'      => '',
		'thumb'      => 'wp',
		'option_key' => 'dnth_tool_usage_wp_shortcode_notice_builder',
		'base_count' => 2280,
	),
	array(
		'slug'       => 'woocommerce-shipping-volumetric-weight-calculator',
		'title'      => __( 'WooCommerce Shipping & Volumetric Weight Calculator', 'devnahian' ),
		'desc'       => __( 'Estimate volumetric weight, billable weight, and free-shipping cart shortfall.', 'devnahian' ),
		'cat_name'   => __( 'WordPress & Security', 'devnahian' ),
		'cat_slug'   => 'wp',
		'badge'      => '',
		'thumb'      => 'wp',
		'option_key' => 'dnth_tool_usage_woo_shipping_vol_weight_calc',
		'base_count' => 2510,
	),
	array(
		'slug'       => 'woocommerce-cart-notice-sku-minimum-order-builder',
		'title'      => __( 'WooCommerce Cart Notice, SKU & Minimum Order Builder', 'devnahian' ),
		'desc'       => __( 'Build WooCommerce snippets for cart notices, SKU display, and minimum subtotals.', 'devnahian' ),
		'cat_name'   => __( 'WordPress & Security', 'devnahian' ),
		'cat_slug'   => 'wp',
		'badge'      => '',
		'thumb'      => 'wp',
		'option_key' => 'dnth_tool_usage_woo_notice_sku_min_order',
		'base_count' => 2290,
	),

	// 31–45
	array(
		'slug'       => 'elementor-breakpoint-fluid-heading-calculator',
		'title'      => __( 'Elementor Breakpoint & Fluid Heading Size Calculator', 'devnahian' ),
		'desc'       => __( 'Compute CSS clamp() heading sizes and responsive breakpoint values for layouts.', 'devnahian' ),
		'cat_name'   => __( 'Developer & UI', 'devnahian' ),
		'cat_slug'   => 'dev',
		'badge'      => '',
		'thumb'      => 'dev',
		'option_key' => 'dnth_tool_usage_elementor_breakpoint_fluid_calc',
		'base_count' => 2680,
	),
	array(
		'slug'       => 'elementor-custom-css-hover-snippet-builder',
		'title'      => __( 'Elementor Custom CSS & Hover Snippet Builder', 'devnahian' ),
		'desc'       => __( 'Generate scoped selector CSS for hover lift, image zoom, and accent borders.', 'devnahian' ),
		'cat_name'   => __( 'Developer & UI', 'devnahian' ),
		'cat_slug'   => 'dev',
		'badge'      => '',
		'thumb'      => 'dev',
		'option_key' => 'dnth_tool_usage_elementor_custom_css_hover',
		'base_count' => 2410,
	),
	array(
		'slug'       => 'elementor-page-bloat-widget-weight-estimator',
		'title'      => __( 'Elementor Page Bloat & Widget Weight Estimator', 'devnahian' ),
		'desc'       => __( 'Estimate widget and container weight on pages and review cleanup priorities.', 'devnahian' ),
		'cat_name'   => __( 'SEO & Speed', 'devnahian' ),
		'cat_slug'   => 'seo',
		'badge'      => '',
		'thumb'      => 'seo',
		'option_key' => 'dnth_tool_usage_elementor_page_bloat_estimator',
		'base_count' => 2140,
	),
	array(
		'slug'       => 'gutenberg-theme-json-block-style-generator',
		'title'      => __( 'Gutenberg theme.json & Block Style Generator', 'devnahian' ),
		'desc'       => __( 'Generate theme.json settings or register_block_style PHP snippets in one click.', 'devnahian' ),
		'cat_name'   => __( 'WordPress & Security', 'devnahian' ),
		'cat_slug'   => 'wp',
		'badge'      => '',
		'thumb'      => 'wp',
		'option_key' => 'dnth_tool_usage_gutenberg_theme_json_block_style',
		'base_count' => 2320,
	),
	array(
		'slug'       => 'ai-prompt-builder-text-image-video',
		'title'      => __( 'AI Prompt Builder (Text, Image & Video)', 'devnahian' ),
		'desc'       => __( 'Build clear prompts for text tasks, image scenes, and short video clips without code.', 'devnahian' ),
		'cat_name'   => __( 'AI & Writing', 'devnahian' ),
		'cat_slug'   => 'ai',
		'badge'      => '',
		'thumb'      => 'ai',
		'option_key' => 'dnth_tool_usage_ai_prompt_builder_tiv',
		'base_count' => 3690,
	),
	array(
		'slug'       => 'youtube-title-hook-description-checker',
		'title'      => __( 'YouTube Title, Hook & Description Checker', 'devnahian' ),
		'desc'       => __( 'Check video title length, opening hook clarity, and description summary locally.', 'devnahian' ),
		'cat_name'   => __( 'Creator & Productivity', 'devnahian' ),
		'cat_slug'   => 'creator',
		'badge'      => '',
		'thumb'      => 'creator',
		'option_key' => 'dnth_tool_usage_youtube_title_hook_checker',
		'base_count' => 3240,
	),
	array(
		'slug'       => 'social-media-caption-line-break-formatter',
		'title'      => __( 'Social Media Caption & Line-Break Formatter', 'devnahian' ),
		'desc'       => __( 'Clean messy line breaks, normalize spacing, and check caption length for posts.', 'devnahian' ),
		'cat_name'   => __( 'AI & Writing', 'devnahian' ),
		'cat_slug'   => 'ai',
		'badge'      => '',
		'thumb'      => 'ai',
		'option_key' => 'dnth_tool_usage_social_caption_linebreak_fmt',
		'base_count' => 3410,
	),
	array(
		'slug'       => 'qr-code-generator-url-wifi-email-text',
		'title'      => __( 'QR Code Generator (URL, Wi-Fi, Email & Text)', 'devnahian' ),
		'desc'       => __( 'Generate QR codes for links, Wi-Fi networks, email, and text and download PNGs.', 'devnahian' ),
		'cat_name'   => __( 'Creator & Productivity', 'devnahian' ),
		'cat_slug'   => 'creator',
		'badge'      => '',
		'thumb'      => 'creator',
		'option_key' => 'dnth_tool_usage_qr_code_gen_url_wifi_email',
		'base_count' => 3920,
	),
	array(
		'slug'       => 'invoice-quotation-generator-print-pdf',
		'title'      => __( 'Invoice & Quotation Generator (Print / PDF Ready)', 'devnahian' ),
		'desc'       => __( 'Create invoices or quotations with line items, discount/tax math, and PDF print.', 'devnahian' ),
		'cat_name'   => __( 'Creator & Productivity', 'devnahian' ),
		'cat_slug'   => 'creator',
		'badge'      => '',
		'thumb'      => 'creator',
		'option_key' => 'dnth_tool_usage_invoice_quotation_gen_pdf',
		'base_count' => 3780,
	),
	array(
		'slug'       => 'resume-bio-bullet-impact-polisher',
		'title'      => __( 'Resume & Bio Bullet Impact Polisher', 'devnahian' ),
		'desc'       => __( 'Turn rough task notes into clear, action-led resume or bio bullets locally.', 'devnahian' ),
		'cat_name'   => __( 'AI & Writing', 'devnahian' ),
		'cat_slug'   => 'ai',
		'badge'      => '',
		'thumb'      => 'ai',
		'option_key' => 'dnth_tool_usage_resume_bio_bullet_polisher',
		'base_count' => 2890,
	),
	array(
		'slug'       => 'meeting-agenda-action-item-note-builder',
		'title'      => __( 'Meeting Agenda & Action-Item Note Builder', 'devnahian' ),
		'desc'       => __( 'Organize meeting topics, decisions, and action items with owners and due dates.', 'devnahian' ),
		'cat_name'   => __( 'Creator & Productivity', 'devnahian' ),
		'cat_slug'   => 'creator',
		'badge'      => '',
		'thumb'      => 'creator',
		'option_key' => 'dnth_tool_usage_meeting_agenda_action_notes',
		'base_count' => 2670,
	),
	array(
		'slug'       => 'emi-loan-monthly-budget-split-calculator',
		'title'      => __( 'EMI, Loan & Monthly Budget Split Calculator', 'devnahian' ),
		'desc'       => __( 'Estimate monthly loan EMI, total interest, and a 50/30/20 monthly budget split.', 'devnahian' ),
		'cat_name'   => __( 'Creator & Productivity', 'devnahian' ),
		'cat_slug'   => 'creator',
		'badge'      => '',
		'thumb'      => 'creator',
		'option_key' => 'dnth_tool_usage_emi_loan_budget_split_calc',
		'base_count' => 4120,
	),
	array(
		'slug'       => 'age-date-difference-event-countdown-calculator',
		'title'      => __( 'Age, Date Difference & Event Countdown Calculator', 'devnahian' ),
		'desc'       => __( 'Calculate age, date differences, and event countdowns in years, months, and days.', 'devnahian' ),
		'cat_name'   => __( 'Creator & Productivity', 'devnahian' ),
		'cat_slug'   => 'creator',
		'badge'      => '',
		'thumb'      => 'creator',
		'option_key' => 'dnth_tool_usage_age_date_diff_countdown_calc',
		'base_count' => 3560,
	),
	array(
		'slug'       => 'unit-converter-length-weight-temperature-data',
		'title'      => __( 'Unit Converter (Length, Weight, Temperature & Data)', 'devnahian' ),
		'desc'       => __( 'Convert length, weight, temperature, and digital data units locally in your browser.', 'devnahian' ),
		'cat_name'   => __( 'Creator & Productivity', 'devnahian' ),
		'cat_slug'   => 'creator',
		'badge'      => '',
		'thumb'      => 'creator',
		'option_key' => 'dnth_tool_usage_unit_converter_lwtd',
		'base_count' => 4350,
	),
	array(
		'slug'       => 'stopwatch-countdown-timer-interval-tracker',
		'title'      => __( 'Stopwatch, Countdown Timer & Interval Tracker', 'devnahian' ),
		'desc'       => __( 'Use a stopwatch with lap splits, countdown timer, or interval tracker locally.', 'devnahian' ),
		'cat_name'   => __( 'Creator & Productivity', 'devnahian' ),
		'cat_slug'   => 'creator',
		'badge'      => '',
		'thumb'      => 'creator',
		'option_key' => 'dnth_tool_usage_stopwatch_countdown_interval_tr',
		'base_count' => 3890,
	),

	// 46–50
	array(
		'slug'       => 'random-picker-group-splitter',
		'title'      => __( 'Random Picker & Group Splitter', 'devnahian' ),
		'desc'       => __( 'Pick random items or split any list into balanced groups locally in your browser.', 'devnahian' ),
		'cat_name'   => __( 'Creator & Productivity', 'devnahian' ),
		'cat_slug'   => 'creator',
		'badge'      => '',
		'thumb'      => 'creator',
		'option_key' => 'dnth_tool_usage_random_picker_group_splitter',
		'base_count' => 3480,
	),
	array(
		'slug'       => 'word-character-reading-time-counter-pro',
		'title'      => __( 'Word, Character & Reading Time Counter Pro', 'devnahian' ),
		'desc'       => __( 'Count words, characters, sentences, paragraphs, and reading or speaking time with detailed breakdown.', 'devnahian' ),
		'cat_name'   => __( 'AI & Writing', 'devnahian' ),
		'cat_slug'   => 'ai',
		'badge'      => '',
		'thumb'      => 'ai',
		'option_key' => 'dnth_tool_usage_word_char_reading_time_cnt',
		'base_count' => 4490,
	),
	array(
		'slug'       => 'professional-cv-resume-builder',
		'title'      => __( 'Professional CV / Resume Builder', 'devnahian' ),
		'desc'       => __( 'Build a clean CV or resume with live preview, print-to-PDF support, and text copy.', 'devnahian' ),
		'cat_name'   => __( 'Creator & Productivity', 'devnahian' ),
		'cat_slug'   => 'creator',
		'badge'      => __( 'New', 'devnahian' ),
		'thumb'      => 'creator',
		'option_key' => 'dnth_tool_usage_professional_cv_resume_builder',
		'base_count' => 4620,
	),
	array(
		'slug'       => 'cover-letter-cold-outreach-email-builder',
		'title'      => __( 'Cover Letter & Cold Outreach Email Builder', 'devnahian' ),
		'desc'       => __( 'Draft clear, tailored cover letters and outreach emails locally in your browser.', 'devnahian' ),
		'cat_name'   => __( 'AI & Writing', 'devnahian' ),
		'cat_slug'   => 'ai',
		'badge'      => __( 'New', 'devnahian' ),
		'thumb'      => 'ai',
		'option_key' => 'dnth_tool_usage_cover_letter_outreach_builder',
		'base_count' => 2910,
	),
	array(
		'slug'       => 'daily-focus-pomodoro-task-planner',
		'title'      => __( 'Daily Focus & Task Priority Planner', 'devnahian' ),
		'desc'       => __( 'Plan top daily priorities, focus blocks, and quick notes with one-click copy.', 'devnahian' ),
		'cat_name'   => __( 'Creator & Productivity', 'devnahian' ),
		'cat_slug'   => 'creator',
		'badge'      => __( 'New', 'devnahian' ),
		'thumb'      => 'creator',
		'option_key' => 'dnth_tool_usage_daily_focus_task_planner',
		'base_count' => 3150,
	),
);

$total_hub_usage    = 0;
$schema_item_list   = array();
$category_counts    = array(
	'seo'     => 0,
	'ai'      => 0,
	'dev'     => 0,
	'wp'      => 0,
	'creator' => 0,
);

foreach ( $tools_list as $idx => $item ) {
	$cnt                                  = devnahian_get_tool_usage_count( $item['option_key'], $item['base_count'] );
	$tools_list[ $idx ]['resolved_count'] = $cnt;
	$total_hub_usage                     += $cnt;

	$cat_key = (string) $item['cat_slug'];
	if ( isset( $category_counts[ $cat_key ] ) ) {
		$category_counts[ $cat_key ]++;
	}

	$slug_clean         = sanitize_title( (string) $item['slug'] );
	$schema_item_list[] = array(
		'@type'    => 'ListItem',
		'position' => $idx + 1,
		'name'     => wp_strip_all_tags( (string) $item['title'] ),
		'url'      => home_url( '/' . trailingslashit( $slug_clean ) ),
	);
}

$current_hub_id = (int) get_queried_object_id();
$hub_title      = get_the_title( $current_hub_id ) ?: __( 'Free Tools', 'devnahian' );
$hub_permalink  = get_permalink( $current_hub_id );
if ( ! is_string( $hub_permalink ) || '' === $hub_permalink ) {
	$hub_permalink = home_url( '/free-tools/' );
}

$hub_structured_data = array(
	'@context' => 'https://schema.org',
	'@graph'   => array(
		array(
			'@type'       => 'CollectionPage',
			'@id'         => $hub_permalink . '#webpage',
			'name'        => wp_strip_all_tags( $hub_title ),
			'url'         => $hub_permalink,
			'description' => __( '50 free, privacy-first WordPress, SEO, AI, design, and developer tools running locally in your browser.', 'devnahian' ),
			'inLanguage'  => get_bloginfo( 'language' ),
			'mainEntity'  => array(
				'@id' => $hub_permalink . '#itemlist',
			),
		),
		array(
			'@type'           => 'ItemList',
			'@id'             => $hub_permalink . '#itemlist',
			'name'            => __( '50 Free Browser-Based Web & WordPress Tools', 'devnahian' ),
			'numberOfItems'   => count( $schema_item_list ),
			'itemListOrder'   => 'https://schema.org/ItemListOrderAscending',
			'itemListElement' => $schema_item_list,
		),
		array(
			'@type'           => 'BreadcrumbList',
			'@id'             => $hub_permalink . '#breadcrumb',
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
					'name'     => wp_strip_all_tags( $hub_title ),
					'item'     => $hub_permalink,
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<!-- Shared SVG Symbol Sprite (Defined once, reused 50x with zero duplicate IDs) -->
	<svg width="0" height="0" style="position:absolute;width:0;height:0;overflow:hidden;" aria-hidden="true" focusable="false">
		<defs>
			<linearGradient id="dnth-g-seo" x1="0" y1="0" x2="1" y2="1">
				<stop offset="0%" stop-color="#0f172a"/>
				<stop offset="100%" stop-color="#0369a1"/>
			</linearGradient>
			<linearGradient id="dnth-g-ai" x1="0" y1="0" x2="1" y2="1">
				<stop offset="0%" stop-color="#312e81"/>
				<stop offset="100%" stop-color="#6d28d9"/>
			</linearGradient>
			<linearGradient id="dnth-g-dev" x1="0" y1="0" x2="1" y2="1">
				<stop offset="0%" stop-color="#0f172a"/>
				<stop offset="100%" stop-color="#1e40af"/>
			</linearGradient>
			<linearGradient id="dnth-g-wp" x1="0" y1="0" x2="1" y2="1">
				<stop offset="0%" stop-color="#1e3a8a"/>
				<stop offset="100%" stop-color="#0284c7"/>
			</linearGradient>
			<linearGradient id="dnth-g-cr" x1="0" y1="0" x2="1" y2="1">
				<stop offset="0%" stop-color="#065f46"/>
				<stop offset="100%" stop-color="#0d9488"/>
			</linearGradient>

			<symbol id="dnth-symbol-seo" viewBox="0 0 440 210">
				<rect width="440" height="210" fill="url(#dnth-g-seo)"/>
				<rect x="36" y="28" width="368" height="154" rx="16" fill="#ffffff"/>
				<rect x="56" y="50" width="128" height="28" rx="8" fill="#e0f2fe"/>
				<text x="120" y="68" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11.5" font-weight="800" fill="#0369a1">SEO &amp; SPEED</text>
				<rect x="56" y="92" width="230" height="10" rx="5" fill="#e2e8f0"/>
				<rect x="56" y="112" width="180" height="10" rx="5" fill="#f1f5f9"/>
				<rect x="56" y="138" width="144" height="28" rx="8" fill="#ecfdf5"/>
				<text x="128" y="156" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11" font-weight="800" fill="#047857">100% Client-Side</text>
				<circle cx="348" cy="105" r="36" fill="#f0f9ff" stroke="#0284c7" stroke-width="3"/>
				<text x="348" y="110" text-anchor="middle" font-family="system-ui, sans-serif" font-size="13" font-weight="900" fill="#0f172a">PRO</text>
			</symbol>

			<symbol id="dnth-symbol-ai" viewBox="0 0 440 210">
				<rect width="440" height="210" fill="url(#dnth-g-ai)"/>
				<rect x="36" y="28" width="368" height="154" rx="16" fill="#ffffff"/>
				<rect x="56" y="50" width="136" height="28" rx="8" fill="#f3e8ff"/>
				<text x="124" y="68" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11.5" font-weight="800" fill="#6d28d9">AI &amp; WRITING</text>
				<rect x="56" y="92" width="240" height="10" rx="5" fill="#e2e8f0"/>
				<rect x="56" y="112" width="190" height="10" rx="5" fill="#f1f5f9"/>
				<rect x="56" y="138" width="160" height="28" rx="8" fill="#0f172a"/>
				<text x="136" y="156" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11" font-weight="800" fill="#ffffff">Instant Copy</text>
				<circle cx="348" cy="105" r="36" fill="#faf5ff" stroke="#7c3aed" stroke-width="3"/>
				<text x="348" y="110" text-anchor="middle" font-family="system-ui, sans-serif" font-size="13" font-weight="900" fill="#5b21b6">AI</text>
			</symbol>

			<symbol id="dnth-symbol-dev" viewBox="0 0 440 210">
				<rect width="440" height="210" fill="url(#dnth-g-dev)"/>
				<rect x="36" y="28" width="368" height="154" rx="16" fill="#0f172a" stroke="#334155" stroke-width="1.5"/>
				<text x="58" y="64" font-family="monospace" font-size="12.5" font-weight="800" fill="#38bdf8">&lt;tool /&gt;</text>
				<text x="58" y="94" font-family="monospace" font-size="12" fill="#e2e8f0">format: "clean",</text>
				<text x="58" y="116" font-family="monospace" font-size="12" fill="#34d399">zeroUpload: true,</text>
				<text x="58" y="138" font-family="monospace" font-size="12" fill="#fde047">fast: true</text>
				<rect x="280" y="76" width="102" height="56" rx="12" fill="#1e293b"/>
				<text x="331" y="109" text-anchor="middle" font-family="monospace" font-size="13" font-weight="800" fill="#38bdf8">DEV UI</text>
			</symbol>

			<symbol id="dnth-symbol-wp" viewBox="0 0 440 210">
				<rect width="440" height="210" fill="url(#dnth-g-wp)"/>
				<rect x="36" y="28" width="368" height="154" rx="16" fill="#ffffff"/>
				<rect x="56" y="50" width="176" height="28" rx="8" fill="#eff6ff"/>
				<text x="144" y="68" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11.5" font-weight="800" fill="#1d4ed8">WORDPRESS &amp; SECURITY</text>
				<rect x="56" y="92" width="225" height="10" rx="5" fill="#e2e8f0"/>
				<rect x="56" y="112" width="175" height="10" rx="5" fill="#f1f5f9"/>
				<rect x="56" y="138" width="150" height="28" rx="8" fill="#ecfdf5"/>
				<text x="131" y="156" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11" font-weight="800" fill="#047857">Ready to Use</text>
				<circle cx="348" cy="105" r="36" fill="#eff6ff" stroke="#2563eb" stroke-width="3"/>
				<text x="348" y="110" text-anchor="middle" font-family="system-ui, sans-serif" font-size="13" font-weight="900" fill="#1e3a8a">WP</text>
			</symbol>

			<symbol id="dnth-symbol-creator" viewBox="0 0 440 210">
				<rect width="440" height="210" fill="url(#dnth-g-cr)"/>
				<rect x="36" y="28" width="368" height="154" rx="16" fill="#ffffff"/>
				<rect x="56" y="50" width="174" height="28" rx="8" fill="#f0fdfa"/>
				<text x="143" y="68" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11.5" font-weight="800" fill="#0f766e">CREATOR &amp; PRODUCTIVITY</text>
				<rect x="56" y="92" width="225" height="10" rx="5" fill="#e2e8f0"/>
				<rect x="56" y="112" width="175" height="10" rx="5" fill="#f1f5f9"/>
				<rect x="56" y="138" width="150" height="28" rx="8" fill="#fef3c7"/>
				<text x="131" y="156" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11" font-weight="800" fill="#b45309">Export &amp; Copy</text>
				<circle cx="348" cy="105" r="36" fill="#f0fdfa" stroke="#0d9488" stroke-width="3"/>
				<text x="348" y="110" text-anchor="middle" font-family="system-ui, sans-serif" font-size="12.5" font-weight="900" fill="#0f766e">TOOL</text>
			</symbol>
		</defs>
	</svg>

	<style>
		.dnth-tools-toolbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 16px;
			flex-wrap: wrap;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 16px 20px;
			margin-bottom: 18px;
			box-shadow: 0 4px 16px rgba(15, 23, 42, 0.03);
		}
		.dnth-tools-toolbar-left {
			display: flex;
			align-items: center;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-tools-count-pill {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			padding: 6px 14px;
			border-radius: 999px;
			font-size: 13px;
			font-weight: 800;
			background: #f0f9ff;
			border: 1px solid #bae6fd;
			color: #0369a1;
		}
		.dnth-tools-count-pill.is-usage {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-tools-count-dot {
			width: 8px;
			height: 8px;
			border-radius: 999px;
			background: #10b981;
			box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
		}
		.dnth-tools-search {
			position: relative;
			width: 100%;
			max-width: 360px;
		}
		.dnth-tools-search svg {
			position: absolute;
			left: 14px;
			top: 50%;
			transform: translateY(-50%);
			color: #64748b;
			pointer-events: none;
		}
		.dnth-tools-search input {
			width: 100%;
			height: 44px;
			padding: 0 42px 0 40px;
			border-radius: 12px;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #0f172a;
			font-size: 14px;
			transition: border-color 0.16s ease, box-shadow 0.16s ease, background 0.16s ease;
		}
		.dnth-tools-search input:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-search-kbd {
			position: absolute;
			right: 12px;
			top: 50%;
			transform: translateY(-50%);
			padding: 2px 7px;
			border-radius: 6px;
			font-size: 11px;
			font-weight: 700;
			background: #ffffff;
			border: 1px solid #cbd5e1;
			color: #64748b;
			pointer-events: none;
		}
		.dnth-search-clear {
			display: none;
			position: absolute;
			right: 10px;
			top: 50%;
			transform: translateY(-50%);
			width: 24px;
			height: 24px;
			border-radius: 999px;
			border: none;
			background: #e2e8f0;
			color: #334155;
			font-size: 14px;
			font-weight: 700;
			cursor: pointer;
			align-items: center;
			justify-content: center;
			line-height: 1;
		}

		/* Category Filter Pills */
		.dnth-cat-filter-bar {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
			margin-bottom: 26px;
		}
		.dnth-cat-tab {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			padding: 7px 15px;
			border-radius: 999px;
			font-size: 12.8px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-cat-tab:hover {
			border-color: #0284c7;
			color: #0284c7;
		}
		.dnth-cat-tab.is-active {
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}

		/* Grid */
		.dnth-tools-grid {
			display: grid;
			grid-template-columns: repeat(auto-fill, minmax(330px, 1fr));
			gap: 24px;
		}
		.dnth-tool-card {
			position: relative;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			overflow: hidden;
			display: flex;
			flex-direction: column;
			justify-content: space-between;
			box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
			transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
		}
		.dnth-tool-card:hover {
			transform: translateY(-4px);
			border-color: #38bdf8;
			box-shadow: 0 18px 34px rgba(15, 23, 42, 0.09);
		}
		.dnth-tool-card.is-hidden {
			display: none;
		}
		.dnth-tool-thumb-wrap {
			position: relative;
			display: block;
			aspect-ratio: 440 / 210;
			background: #0f172a;
			border-bottom: 1px solid #e2e8f0;
			overflow: hidden;
		}
		.dnth-tool-thumb-wrap svg {
			display: block;
			width: 100%;
			height: 100%;
		}
		.dnth-tool-card-body {
			padding: 20px 22px 22px;
			display: flex;
			flex-direction: column;
			justify-content: space-between;
			flex: 1;
			gap: 16px;
		}
		.dnth-tool-tags {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 8px;
			flex-wrap: wrap;
			margin-bottom: 10px;
		}
		.dnth-tool-cat {
			padding: 4px 11px;
			border-radius: 999px;
			font-size: 11.5px;
			font-weight: 700;
			background: #f1f5f9;
			color: #334155;
		}
		.dnth-tool-badge {
			padding: 4px 10px;
			border-radius: 999px;
			font-size: 11px;
			font-weight: 800;
			background: #dcfce7;
			color: #15803d;
			border: 1px solid #bbf7d0;
		}
		.dnth-tool-content h2 {
			margin: 0 0 8px;
			font-size: 1.12rem;
			font-weight: 800;
			line-height: 1.38;
			color: #0f172a;
		}
		.dnth-tool-content h2 a {
			color: #0f172a;
			text-decoration: none;
		}
		.dnth-tool-content h2 a:hover {
			color: #0284c7;
		}
		.dnth-tool-content p {
			margin: 0;
			font-size: 0.92rem;
			line-height: 1.6;
			color: #475569;
		}
		.dnth-tool-footer {
			padding-top: 14px;
			border-top: 1px solid #f1f5f9;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
		}
		.dnth-tool-btn {
			display: inline-flex;
			align-items: center;
			gap: 7px;
			padding: 8px 16px;
			border-radius: 10px;
			font-size: 12.8px;
			font-weight: 700;
			background: #0f172a;
			color: #ffffff;
			text-decoration: none;
			transition: background 0.16s ease;
		}
		.dnth-tool-btn:hover {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-tool-hint {
			font-size: 12px;
			font-weight: 700;
			color: #475569;
		}

		/* Pagination */
		.dnth-pagination {
			margin-top: 34px;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 16px;
			padding: 14px 18px;
		}
		.dnth-page-info {
			font-size: 13px;
			font-weight: 700;
			color: #475569;
		}
		.dnth-page-btns {
			display: flex;
			align-items: center;
			gap: 6px;
			flex-wrap: wrap;
		}
		.dnth-page-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			min-width: 36px;
			height: 36px;
			padding: 0 11px;
			border-radius: 10px;
			font-size: 13px;
			font-weight: 800;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-page-btn:hover:not(:disabled) {
			border-color: #0284c7;
			color: #0284c7;
		}
		.dnth-page-btn.is-active {
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-page-btn:disabled {
			opacity: 0.45;
			cursor: not-allowed;
		}

		.dnth-empty-state {
			display: none;
			text-align: center;
			padding: 44px 20px;
			background: #ffffff;
			border: 1px dashed #cbd5e1;
			border-radius: 18px;
			color: #475569;
			margin-top: 20px;
		}
		.dnth-tools-cta {
			margin-top: 44px;
			background: linear-gradient(135deg, #ffffff 0%, #f0f9ff 100%);
			border: 1px solid #bae6fd;
			border-radius: 22px;
			padding: 30px 32px;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 20px;
			flex-wrap: wrap;
		}
		.dnth-tools-cta h2 {
			margin: 0 0 6px;
			font-size: 1.28rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-tools-cta p {
			margin: 0;
			font-size: 0.95rem;
			color: #475569;
		}
		.dnth-tools-cta-btn {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			padding: 12px 22px;
			border-radius: 12px;
			font-size: 14px;
			font-weight: 700;
			background: #0284c7;
			color: #ffffff;
			text-decoration: none;
		}
		.dnth-tools-cta-btn:hover {
			background: #0369a1;
			color: #ffffff;
		}
	</style>

	<!-- Matching Theme Page Header & Breadcrumb -->
	<section class="dnth-projects-hero" aria-labelledby="dnth-hub-page-title">
		<div class="dnth-container dnth-projects-hero-inner">
			<nav class="dnth-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'devnahian' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
					<span><?php esc_html_e( 'Home', 'devnahian' ); ?></span>
				</a>
				<span class="dnth-breadcrumb-sep" aria-hidden="true">/</span>
				<span class="dnth-breadcrumb-current" aria-current="page"><?php the_title(); ?></span>
			</nav>
			<h1 id="dnth-hub-page-title"><?php the_title(); ?></h1>
			<p><?php esc_html_e( 'Fast, privacy-first web, SEO, AI, WordPress, and productivity tools running locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<!-- 50 Tools Directory Section -->
	<section class="dnth-projects-section" aria-label="<?php esc_attr_e( 'Free Tools Directory', 'devnahian' ); ?>">
		<div class="dnth-container">
			<div class="dnth-tools-toolbar">
				<div class="dnth-tools-toolbar-left">
					<span class="dnth-tools-count-pill">
						<span class="dnth-tools-count-dot" aria-hidden="true"></span>
						<span id="dnth-visible-tools-count" aria-live="polite">
							<?php
							printf(
								/* translators: %s: Number of free tools. */
								esc_html__( '%s Free Tools Available', 'devnahian' ),
								esc_html( number_format_i18n( count( $tools_list ) ) )
							);
							?>
						</span>
					</span>
					<span class="dnth-tools-count-pill is-usage" title="<?php esc_attr_e( 'Combined usage across all tools', 'devnahian' ); ?>">
						<?php
						printf(
							/* translators: %s: Total usage count. */
							esc_html__( '%s+ Total Uses', 'devnahian' ),
							esc_html( number_format_i18n( $total_hub_usage ) )
						);
						?>
					</span>
				</div>

				<div class="dnth-tools-search">
					<?php echo devnahian_tools_hub_thumbnail_svg( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<input
						type="search"
						id="dnth-tool-search-input"
						placeholder="<?php esc_attr_e( 'Search all 50 tools...', 'devnahian' ); ?>"
						aria-label="<?php esc_attr_e( 'Search Free Tools', 'devnahian' ); ?>"
					/>
					<span class="dnth-search-kbd" id="dnth-search-kbd">/</span>
					<button type="button" class="dnth-search-clear" id="dnth-search-clear" aria-label="<?php esc_attr_e( 'Clear search', 'devnahian' ); ?>">&times;</button>
				</div>
			</div>

			<!-- Category Filter Tabs -->
			<div class="dnth-cat-filter-bar" role="group" aria-label="<?php esc_attr_e( 'Filter tools by category', 'devnahian' ); ?>">
				<button type="button" class="dnth-cat-tab is-active" data-cat="all" aria-pressed="true">
					<?php
					/* translators: %d: Total tools count. */
					printf( esc_html__( 'All Tools (%d)', 'devnahian' ), count( $tools_list ) );
					?>
				</button>
				<button type="button" class="dnth-cat-tab" data-cat="seo" aria-pressed="false">
					<?php
					/* translators: %d: Category tools count. */
					printf( esc_html__( 'SEO & Speed (%d)', 'devnahian' ), (int) $category_counts['seo'] );
					?>
				</button>
				<button type="button" class="dnth-cat-tab" data-cat="ai" aria-pressed="false">
					<?php
					/* translators: %d: Category tools count. */
					printf( esc_html__( 'AI & Writing (%d)', 'devnahian' ), (int) $category_counts['ai'] );
					?>
				</button>
				<button type="button" class="dnth-cat-tab" data-cat="dev" aria-pressed="false">
					<?php
					/* translators: %d: Category tools count. */
					printf( esc_html__( 'Developer & UI (%d)', 'devnahian' ), (int) $category_counts['dev'] );
					?>
				</button>
				<button type="button" class="dnth-cat-tab" data-cat="wp" aria-pressed="false">
					<?php
					/* translators: %d: Category tools count. */
					printf( esc_html__( 'WordPress & Security (%d)', 'devnahian' ), (int) $category_counts['wp'] );
					?>
				</button>
				<button type="button" class="dnth-cat-tab" data-cat="creator" aria-pressed="false">
					<?php
					/* translators: %d: Category tools count. */
					printf( esc_html__( 'Creator & Productivity (%d)', 'devnahian' ), (int) $category_counts['creator'] );
					?>
				</button>
			</div>

			<div class="dnth-tools-grid" id="dnth-hub-grid">
				<?php foreach ( $tools_list as $index => $tool ) : ?>
					<?php
					$num        = $index + 1;
					$slug       = sanitize_title( (string) $tool['slug'] );
					$tool_url   = home_url( '/' . trailingslashit( $slug ) );
					$search_hay = strtolower( $num . ' ' . $tool['title'] . ' ' . $tool['desc'] . ' ' . $tool['cat_name'] );
					?>
					<article class="dnth-tool-card" data-search="<?php echo esc_attr( $search_hay ); ?>" data-cat="<?php echo esc_attr( (string) $tool['cat_slug'] ); ?>">
						<div style="display:flex;flex-direction:column;flex:1;">
							<a href="<?php echo esc_url( $tool_url ); ?>" class="dnth-tool-thumb-wrap" aria-label="<?php echo esc_attr( (string) $tool['title'] ); ?>">
								<?php echo devnahian_tools_hub_thumbnail_svg( (string) $tool['thumb'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>

							<div class="dnth-tool-card-body">
								<div class="dnth-tool-content">
									<div class="dnth-tool-tags">
										<span class="dnth-tool-cat">#<?php echo esc_html( (string) $num ); ?> &bull; <?php echo esc_html( (string) $tool['cat_name'] ); ?></span>
										<?php if ( '' !== (string) $tool['badge'] ) : ?>
											<span class="dnth-tool-badge"><?php echo esc_html( (string) $tool['badge'] ); ?></span>
										<?php endif; ?>
									</div>

									<h2>
										<a href="<?php echo esc_url( $tool_url ); ?>"><?php echo esc_html( (string) $tool['title'] ); ?></a>
									</h2>
									<p><?php echo esc_html( (string) $tool['desc'] ); ?></p>
								</div>

								<div class="dnth-tool-footer">
									<a href="<?php echo esc_url( $tool_url ); ?>" class="dnth-tool-btn">
										<span><?php esc_html_e( 'Open Tool', 'devnahian' ); ?></span>
										<?php echo devnahian_tools_hub_thumbnail_svg( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</a>
									<span class="dnth-tool-hint">
										<?php
										printf(
											/* translators: %s: Usage count for this tool. */
											esc_html__( '%s+ uses', 'devnahian' ),
											esc_html( number_format_i18n( (int) $tool['resolved_count'] ) )
										);
										?>
									</span>
								</div>
							</div>
						</div>
					</article>
				<?php endforeach; ?>
			</div>

			<div class="dnth-empty-state" id="dnth-hub-empty" role="status">
				<?php esc_html_e( 'No matching tools found. Please try another keyword or category.', 'devnahian' ); ?>
			</div>

			<!-- Pagination Bar -->
			<nav class="dnth-pagination" id="dnth-pagination" aria-label="<?php esc_attr_e( 'Tools pagination', 'devnahian' ); ?>">
				<span class="dnth-page-info" id="dnth-page-info"></span>
				<div class="dnth-page-btns" id="dnth-page-btns"></div>
			</nav>

			<div class="dnth-tools-cta">
				<div>
					<h2><?php esc_html_e( 'Need a Custom Web App or WordPress Solution?', 'devnahian' ); ?></h2>
					<p><?php esc_html_e( 'Looking for tailored tools, high-speed WordPress development, or custom features for your business?', 'devnahian' ); ?></p>
				</div>
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="dnth-tools-cta-btn">
					<span><?php esc_html_e( 'Start a Project', 'devnahian' ); ?></span>
					<?php echo devnahian_tools_hub_thumbnail_svg( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			</div>
		</div>
	</section>

	<script type="application/ld+json"><?php echo wp_json_encode( $hub_structured_data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>

	<script>
		(function() {
			var grid = document.getElementById('dnth-hub-grid');
			var searchInput = document.getElementById('dnth-tool-search-input');
			var clearBtn = document.getElementById('dnth-search-clear');
			var kbdHint = document.getElementById('dnth-search-kbd');
			var emptyBox = document.getElementById('dnth-hub-empty');
			var countLabel = document.getElementById('dnth-visible-tools-count');
			var catTabs = document.querySelectorAll('.dnth-cat-tab');
			var paginationBar = document.getElementById('dnth-pagination');
			var pageInfoEl = document.getElementById('dnth-page-info');
			var pageBtnsEl = document.getElementById('dnth-page-btns');

			if (!grid || !searchInput) return;

			var perPage = 12;
			var currentPage = 1;
			var activeCat = 'all';
			var cards = Array.prototype.slice.call(grid.querySelectorAll('.dnth-tool-card'));

			// Read optional URL params (?cat=seo&q=webp)
			try {
				var params = new URLSearchParams(window.location.search);
				var paramCat = (params.get('cat') || '').toLowerCase();
				var paramQ = params.get('q') || '';
				if (paramCat && ['all', 'seo', 'ai', 'dev', 'wp', 'creator'].indexOf(paramCat) !== -1) {
					activeCat = paramCat;
					catTabs.forEach(function(t) {
						var isMatch = (t.getAttribute('data-cat') === activeCat);
						t.classList.toggle('is-active', isMatch);
						t.setAttribute('aria-pressed', isMatch ? 'true' : 'false');
					});
				}
				if (paramQ) {
					searchInput.value = paramQ;
				}
			} catch (err) {}

			function renderPagination(totalFiltered, totalPages) {
				if (!paginationBar || !pageInfoEl || !pageBtnsEl) return;
				if (totalFiltered === 0) {
					paginationBar.style.display = 'none';
					return;
				}
				paginationBar.style.display = 'flex';
				var startIdx = (currentPage - 1) * perPage + 1;
				var endIdx = Math.min(totalFiltered, currentPage * perPage);
				pageInfoEl.textContent = 'Showing ' + startIdx + '–' + endIdx + ' of ' + totalFiltered + ' tools (Page ' + currentPage + ' of ' + totalPages + ')';

				var html = '';
				html += '<button type="button" class="dnth-page-btn" data-page="' + (currentPage - 1) + '"' + (currentPage <= 1 ? ' disabled' : '') + '>Prev</button>';
				for (var p = 1; p <= totalPages; p++) {
					html += '<button type="button" class="dnth-page-btn' + (p === currentPage ? ' is-active' : '') + '" data-page="' + p + '"' + (p === currentPage ? ' aria-current="page"' : '') + '>' + p + '</button>';
				}
				html += '<button type="button" class="dnth-page-btn" data-page="' + (currentPage + 1) + '"' + (currentPage >= totalPages ? ' disabled' : '') + '>Next</button>';
				pageBtnsEl.innerHTML = html;

				pageBtnsEl.querySelectorAll('button.dnth-page-btn').forEach(function(b) {
					b.addEventListener('click', function() {
						if (b.disabled) return;
						var targetPage = parseInt(b.getAttribute('data-page'), 10);
						if (!isNaN(targetPage) && targetPage >= 1 && targetPage <= totalPages) {
							currentPage = targetPage;
							applyFilter(false);
							grid.scrollIntoView({ behavior: 'smooth', block: 'start' });
						}
					});
				});
			}

			function applyFilter(resetPage) {
				if (resetPage) currentPage = 1;

				var q = searchInput.value.toLowerCase().trim();
				if (clearBtn && kbdHint) {
					clearBtn.style.display = q ? 'inline-flex' : 'none';
					kbdHint.style.display = q ? 'none' : 'inline-block';
				}

				var matched = cards.filter(function(card) {
					var hay = card.getAttribute('data-search') || '';
					var cat = card.getAttribute('data-cat') || '';
					var matchQuery = !q || hay.indexOf(q) !== -1;
					var matchCat = activeCat === 'all' || cat === activeCat;
					return matchQuery && matchCat;
				});

				var totalFiltered = matched.length;
				var totalPages = Math.max(1, Math.ceil(totalFiltered / perPage));
				if (currentPage > totalPages) currentPage = totalPages;

				var start = (currentPage - 1) * perPage;
				var end = start + perPage;
				var matchedSet = new Set(matched.slice(start, end));

				cards.forEach(function(card) {
					if (matchedSet.has(card)) {
						card.classList.remove('is-hidden');
					} else {
						card.classList.add('is-hidden');
					}
				});

				if (countLabel) {
					countLabel.textContent = totalFiltered + (totalFiltered === 1 ? ' Free Tool Found' : ' Free Tools Available');
				}
				if (emptyBox) {
					emptyBox.style.display = (totalFiltered === 0) ? 'block' : 'none';
				}

				renderPagination(totalFiltered, totalPages);
			}

			catTabs.forEach(function(tab) {
				tab.addEventListener('click', function() {
					catTabs.forEach(function(t) {
						t.classList.remove('is-active');
						t.setAttribute('aria-pressed', 'false');
					});
					tab.classList.add('is-active');
					tab.setAttribute('aria-pressed', 'true');
					activeCat = tab.getAttribute('data-cat') || 'all';
					applyFilter(true);
				});
			});

			searchInput.addEventListener('input', function() {
				applyFilter(true);
			});

			if (clearBtn) {
				clearBtn.addEventListener('click', function() {
					searchInput.value = '';
					applyFilter(true);
					searchInput.focus();
				});
			}

			document.addEventListener('keydown', function(e) {
				if (e.key === '/' && document.activeElement !== searchInput && !['INPUT', 'TEXTAREA'].includes(document.activeElement.tagName)) {
					e.preventDefault();
					searchInput.focus();
				}
			});

			applyFilter(true);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();
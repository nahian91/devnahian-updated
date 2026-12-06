<?php
/**
 * Template Name: Free Tools Hub
 * Description: Light-mode Free Tools directory for devnahian with all 15 client-side tools, premium SaaS-style SVG thumbnails, live database usage counters, category filter tabs, automatic random order per refresh, live search, and CollectionPage schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

/**
 * Fetch real usage count for each tool from WordPress options (synced with individual tool templates).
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

/**
 * Render high-craft, SaaS-grade illustrated SVG thumbnails representing each tool visually.
 *
 * @param string $key Tool visual key.
 * @return string SVG markup.
 */
function devnahian_tools_hub_thumbnail_svg( $key ) {
	$thumbs = array(
		'webp' => '<svg viewBox="0 0 440 230" width="100%" height="100%" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
			<defs>
				<linearGradient id="dnth-g-webp" x1="0" y1="0" x2="1" y2="1">
					<stop offset="0%" stop-color="#0f172a"/>
					<stop offset="55%" stop-color="#1e293b"/>
					<stop offset="100%" stop-color="#0369a1"/>
				</linearGradient>
				<linearGradient id="dnth-card-webp" x1="0" y1="0" x2="0" y2="1">
					<stop offset="0%" stop-color="#ffffff"/>
					<stop offset="100%" stop-color="#f8fafc"/>
				</linearGradient>
				<filter id="dnth-sh-webp" x="-10%" y="-10%" width="120%" height="125%">
					<feDropShadow dx="0" dy="8" stdDeviation="8" flood-color="#020617" flood-opacity="0.35"/>
				</filter>
			</defs>
			<rect width="440" height="230" fill="url(#dnth-g-webp)"/>
			<circle cx="385" cy="30" r="95" fill="#38bdf8" opacity="0.18"/>
			<circle cx="45" cy="205" r="80" fill="#10b981" opacity="0.14"/>
			<!-- Left Before Card -->
			<g filter="url(#dnth-sh-webp)">
				<rect x="28" y="32" width="152" height="166" rx="16" fill="url(#dnth-card-webp)"/>
				<rect x="40" y="44" width="128" height="84" rx="10" fill="#e2e8f0"/>
				<circle cx="68" cy="68" r="10" fill="#f59e0b"/>
				<path d="M46 120 L82 84 L108 110 L132 90 L162 120 Z" fill="#0ea5e9"/>
				<rect x="40" y="138" width="74" height="9" rx="4.5" fill="#cbd5e1"/>
				<rect x="40" y="156" width="128" height="28" rx="8" fill="#fef2f2" stroke="#fecaca" stroke-width="1"/>
				<text x="104" y="174" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11" font-weight="800" fill="#dc2626">PNG • 2.48 MB</text>
			</g>
			<!-- Center Lightning Arrow -->
			<circle cx="220" cy="115" r="23" fill="#38bdf8"/>
			<circle cx="220" cy="115" r="29" fill="none" stroke="#38bdf8" stroke-width="1.5" opacity="0.4"/>
			<path d="M211 115 H229 M223 109 L230 115 L223 121" stroke="#0f172a" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
			<!-- Right After Card -->
			<g filter="url(#dnth-sh-webp)">
				<rect x="260" y="32" width="152" height="166" rx="16" fill="#0f172a" stroke="#38bdf8" stroke-width="1.6"/>
				<rect x="272" y="44" width="128" height="84" rx="10" fill="#1e293b"/>
				<circle cx="300" cy="68" r="10" fill="#38bdf8"/>
				<path d="M278 120 L314 84 L340 110 L364 90 L394 120 Z" fill="#10b981"/>
				<rect x="272" y="138" width="84" height="9" rx="4.5" fill="#334155"/>
				<rect x="272" y="156" width="128" height="28" rx="8" fill="#064e3b" stroke="#10b981" stroke-width="1"/>
				<text x="336" y="174" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11" font-weight="800" fill="#34d399">WEBP • -92% (190 KB)</text>
			</g>
		</svg>',

		'prompt' => '<svg viewBox="0 0 440 230" width="100%" height="100%" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
			<defs>
				<linearGradient id="dnth-g-prompt" x1="0" y1="0" x2="1" y2="1">
					<stop offset="0%" stop-color="#2e1065"/>
					<stop offset="50%" stop-color="#4c1d95"/>
					<stop offset="100%" stop-color="#6d28d9"/>
				</linearGradient>
				<filter id="dnth-sh-prompt" x="-10%" y="-10%" width="120%" height="125%">
					<feDropShadow dx="0" dy="10" stdDeviation="9" flood-color="#1e1b4b" flood-opacity="0.35"/>
				</filter>
			</defs>
			<rect width="440" height="230" fill="url(#dnth-g-prompt)"/>
			<circle cx="390" cy="40" r="85" fill="#c084fc" opacity="0.22"/>
			<circle cx="50" cy="200" r="70" fill="#38bdf8" opacity="0.16"/>
			<g filter="url(#dnth-sh-prompt)">
				<rect x="34" y="24" width="372" height="182" rx="18" fill="#ffffff"/>
				<rect x="52" y="42" width="90" height="25" rx="12.5" fill="#6d28d9"/>
				<text x="97" y="58" text-anchor="middle" font-family="system-ui, sans-serif" font-size="10.5" font-weight="800" fill="#ffffff">SYSTEM ROLE</text>
				<rect x="150" y="42" width="78" height="25" rx="12.5" fill="#f3e8ff" stroke="#d8b4fe" stroke-width="1"/>
				<text x="189" y="58" text-anchor="middle" font-family="system-ui, sans-serif" font-size="10.5" font-weight="800" fill="#6d28d9">CONTEXT</text>
				<rect x="236" y="42" width="76" height="25" rx="12.5" fill="#f3e8ff" stroke="#d8b4fe" stroke-width="1"/>
				<text x="274" y="58" text-anchor="middle" font-family="system-ui, sans-serif" font-size="10.5" font-weight="800" fill="#6d28d9">XML / MD</text>
				<rect x="320" y="42" width="68" height="25" rx="12.5" fill="#dcfce7"/>
				<text x="354" y="58" text-anchor="middle" font-family="system-ui, sans-serif" font-size="10.5" font-weight="800" fill="#15803d">100% Score</text>
				<rect x="52" y="80" width="336" height="11" rx="5.5" fill="#e2e8f0"/>
				<rect x="52" y="99" width="276" height="11" rx="5.5" fill="#e2e8f0"/>
				<rect x="52" y="118" width="215" height="11" rx="5.5" fill="#f1f5f9"/>
				<rect x="52" y="144" width="336" height="44" rx="12" fill="#0f172a"/>
				<path d="M74 159 L76 164 L81 166 L76 168 L74 173 L72 168 L67 166 L72 164 Z" fill="#c084fc"/>
				<text x="92" y="170" font-family="system-ui, sans-serif" font-size="12" font-weight="700" fill="#f8fafc">Launch in ChatGPT, Claude &amp; Perplexity &nearr;</text>
			</g>
		</svg>',

		'schema' => '<svg viewBox="0 0 440 230" width="100%" height="100%" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
			<defs>
				<linearGradient id="dnth-g-schema" x1="0" y1="0" x2="1" y2="1">
					<stop offset="0%" stop-color="#1e1b4b"/>
					<stop offset="100%" stop-color="#312e81"/>
				</linearGradient>
				<filter id="dnth-sh-schema" x="-10%" y="-10%" width="120%" height="125%">
					<feDropShadow dx="0" dy="10" stdDeviation="9" flood-color="#020617" flood-opacity="0.4"/>
				</filter>
			</defs>
			<rect width="440" height="230" fill="url(#dnth-g-schema)"/>
			<circle cx="380" cy="185" r="85" fill="#6366f1" opacity="0.25"/>
			<g filter="url(#dnth-sh-schema)">
				<rect x="34" y="24" width="372" height="182" rx="18" fill="#0f172a" stroke="#4f46e5" stroke-width="1.5"/>
				<circle cx="58" cy="44" r="5.5" fill="#f87171"/>
				<circle cx="76" cy="44" r="5.5" fill="#fbbf24"/>
				<circle cx="94" cy="44" r="5.5" fill="#34d399"/>
				<rect x="266" y="33" width="122" height="22" rx="11" fill="#1e293b" stroke="#38bdf8" stroke-width="1"/>
				<text x="327" y="48" text-anchor="middle" font-family="monospace" font-size="10.5" font-weight="800" fill="#38bdf8">application/ld+json</text>
				<line x1="34" y1="62" x2="406" y2="62" stroke="#1e293b" stroke-width="1.5"/>
				<text x="56" y="88" font-family="monospace" font-size="12.5" fill="#94a3b8">{</text>
				<text x="74" y="110" font-family="monospace" font-size="12.5" fill="#7dd3fc">"@context": <tspan fill="#fde047">"https://schema.org"</tspan>,</text>
				<text x="74" y="132" font-family="monospace" font-size="12.5" fill="#7dd3fc">"@type": <tspan fill="#34d399">"FAQPage | Product"</tspan>,</text>
				<text x="74" y="154" font-family="monospace" font-size="12.5" fill="#7dd3fc">"richResults": <tspan fill="#f472b6">"Google Validated"</tspan></text>
				<text x="56" y="176" font-family="monospace" font-size="12.5" fill="#94a3b8">}</text>
			</g>
		</svg>',

		'youtube' => '<svg viewBox="0 0 440 230" width="100%" height="100%" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
			<defs>
				<linearGradient id="dnth-g-yt" x1="0" y1="0" x2="1" y2="1">
					<stop offset="0%" stop-color="#881337"/>
					<stop offset="50%" stop-color="#be123c"/>
					<stop offset="100%" stop-color="#e11d48"/>
				</linearGradient>
				<filter id="dnth-sh-yt" x="-10%" y="-10%" width="120%" height="125%">
					<feDropShadow dx="0" dy="10" stdDeviation="9" flood-color="#4c0519" flood-opacity="0.38"/>
				</filter>
			</defs>
			<rect width="440" height="230" fill="url(#dnth-g-yt)"/>
			<circle cx="55" cy="35" r="75" fill="#fda4af" opacity="0.18"/>
			<g filter="url(#dnth-sh-yt)">
				<rect x="34" y="24" width="372" height="182" rx="18" fill="#ffffff"/>
				<rect x="52" y="42" width="202" height="114" rx="14" fill="#0f172a"/>
				<rect x="128" y="81" width="50" height="36" rx="10" fill="#e11d48"/>
				<polygon points="148,91 164,99 148,107" fill="#ffffff"/>
				<rect x="206" y="134" width="40" height="16" rx="4" fill="#000000" opacity="0.85"/>
				<text x="226" y="145" text-anchor="middle" font-family="monospace" font-size="9.5" font-weight="700" fill="#ffffff">12:40</text>
				<rect x="268" y="44" width="120" height="30" rx="9" fill="#dcfce7" stroke="#86efac" stroke-width="1.2"/>
				<text x="328" y="63" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11.5" font-weight="800" fill="#15803d">CTR Score: 96/100</text>
				<rect x="268" y="83" width="120" height="33" rx="9" fill="#0f172a"/>
				<text x="328" y="103" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11.5" font-weight="700" fill="#ffffff">Download MaxRes</text>
				<rect x="268" y="124" width="120" height="32" rx="9" fill="#f1f5f9"/>
				<text x="328" y="144" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11" font-weight="700" fill="#334155">Dark / Light Feed</text>
				<rect x="52" y="170" width="246" height="12" rx="6" fill="#cbd5e1"/>
				<rect x="310" y="170" width="78" height="12" rx="6" fill="#fecdd3"/>
			</g>
		</svg>',

		'text' => '<svg viewBox="0 0 440 230" width="100%" height="100%" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
			<defs>
				<linearGradient id="dnth-g-text" x1="0" y1="0" x2="1" y2="1">
					<stop offset="0%" stop-color="#064e3b"/>
					<stop offset="100%" stop-color="#059669"/>
				</linearGradient>
				<filter id="dnth-sh-text" x="-10%" y="-10%" width="120%" height="125%">
					<feDropShadow dx="0" dy="10" stdDeviation="9" flood-color="#022c22" flood-opacity="0.35"/>
				</filter>
			</defs>
			<rect width="440" height="230" fill="url(#dnth-g-text)"/>
			<circle cx="395" cy="190" r="80" fill="#34d399" opacity="0.2"/>
			<g filter="url(#dnth-sh-text)">
				<rect x="34" y="24" width="372" height="182" rx="18" fill="#ffffff"/>
				<rect x="52" y="42" width="104" height="30" rx="9" fill="#0f172a"/>
				<text x="104" y="61" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11.5" font-weight="800" fill="#ffffff">Bulk SEO Slug</text>
				<rect x="164" y="42" width="108" height="30" rx="9" fill="#dcfce7" stroke="#4ade80" stroke-width="1.2"/>
				<text x="218" y="61" text-anchor="middle" font-family="monospace" font-size="11.5" font-weight="800" fill="#15803d">camelCase</text>
				<rect x="280" y="42" width="108" height="30" rx="9" fill="#f1f5f9"/>
				<text x="334" y="61" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11.5" font-weight="700" fill="#334155">Dedup Lines</text>
				<rect x="52" y="88" width="336" height="98" rx="12" fill="#f8fafc" stroke="#e2e8f0" stroke-width="1.5"/>
				<text x="72" y="121" font-family="system-ui, sans-serif" font-size="15" font-weight="800" fill="#0f172a">Modern WordPress Speed Guide!</text>
				<line x1="72" y1="136" x2="368" y2="136" stroke="#e2e8f0" stroke-width="1"/>
				<text x="72" y="164" font-family="monospace" font-size="13.5" font-weight="800" fill="#059669">&rarr; modern-wordpress-speed-guide</text>
			</g>
		</svg>',

		'qr' => '<svg viewBox="0 0 440 230" width="100%" height="100%" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
			<defs>
				<linearGradient id="dnth-g-qr" x1="0" y1="0" x2="1" y2="1">
					<stop offset="0%" stop-color="#78350f"/>
					<stop offset="50%" stop-color="#b45309"/>
					<stop offset="100%" stop-color="#d97706"/>
				</linearGradient>
				<filter id="dnth-sh-qr" x="-10%" y="-10%" width="120%" height="125%">
					<feDropShadow dx="0" dy="10" stdDeviation="9" flood-color="#451a03" flood-opacity="0.35"/>
				</filter>
			</defs>
			<rect width="440" height="230" fill="url(#dnth-g-qr)"/>
			<circle cx="50" cy="40" r="75" fill="#fde68a" opacity="0.18"/>
			<g filter="url(#dnth-sh-qr)">
				<rect x="34" y="24" width="372" height="182" rx="18" fill="#ffffff"/>
				<rect x="54" y="42" width="146" height="146" rx="14" fill="#fffbeb" stroke="#f59e0b" stroke-width="2"/>
				<rect x="70" y="58" width="36" height="36" rx="6" fill="none" stroke="#0f172a" stroke-width="6"/>
				<rect x="82" y="70" width="12" height="12" fill="#0f172a"/>
				<rect x="148" y="58" width="36" height="36" rx="6" fill="none" stroke="#0f172a" stroke-width="6"/>
				<rect x="160" y="70" width="12" height="12" fill="#0f172a"/>
				<rect x="70" y="136" width="36" height="36" rx="6" fill="none" stroke="#0f172a" stroke-width="6"/>
				<rect x="82" y="148" width="12" height="12" fill="#0f172a"/>
				<rect x="118" y="106" width="18" height="18" rx="4" fill="#d97706"/>
				<rect x="148" y="136" width="14" height="14" fill="#0f172a"/>
				<rect x="168" y="156" width="16" height="16" fill="#0f172a"/>
				<rect x="218" y="46" width="168" height="34" rx="9" fill="#fef3c7"/>
				<text x="230" y="67" font-family="monospace" font-size="11.5" font-weight="800" fill="#b45309">?utm_source=linkedin</text>
				<rect x="218" y="88" width="168" height="34" rx="9" fill="#f1f5f9"/>
				<text x="230" y="109" font-family="monospace" font-size="11.5" font-weight="700" fill="#334155">&amp;utm_campaign=launch</text>
				<rect x="218" y="136" width="168" height="44" rx="11" fill="#0f172a"/>
				<text x="302" y="163" text-anchor="middle" font-family="system-ui, sans-serif" font-size="12" font-weight="800" fill="#ffffff">HD PNG &amp; Vector SVG</text>
			</g>
		</svg>',

		'json' => '<svg viewBox="0 0 440 230" width="100%" height="100%" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
			<defs>
				<linearGradient id="dnth-g-json" x1="0" y1="0" x2="1" y2="1">
					<stop offset="0%" stop-color="#0c4a6e"/>
					<stop offset="100%" stop-color="#0284c7"/>
				</linearGradient>
				<filter id="dnth-sh-json" x="-10%" y="-10%" width="120%" height="125%">
					<feDropShadow dx="0" dy="10" stdDeviation="9" flood-color="#082f49" flood-opacity="0.4"/>
				</filter>
			</defs>
			<rect width="440" height="230" fill="url(#dnth-g-json)"/>
			<g filter="url(#dnth-sh-json)">
				<rect x="34" y="24" width="372" height="182" rx="18" fill="#0f172a" stroke="#38bdf8" stroke-width="1.4"/>
				<rect x="54" y="42" width="82" height="26" rx="8" fill="#0284c7"/>
				<text x="95" y="59" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11.5" font-weight="800" fill="#ffffff">Beautify</text>
				<rect x="144" y="42" width="84" height="26" rx="8" fill="#1e293b"/>
				<text x="186" y="59" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11.5" font-weight="700" fill="#cbd5e1">Tree View</text>
				<rect x="278" y="42" width="108" height="26" rx="13" fill="#064e3b"/>
				<text x="332" y="59" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11" font-weight="800" fill="#34d399">&#10003; Auto-Repaired</text>
				<text x="58" y="100" font-family="monospace" font-size="13" fill="#38bdf8">{ "status": <tspan fill="#34d399">200</tspan>,</text>
				<text x="74" y="126" font-family="monospace" font-size="13" fill="#7dd3fc">"treeExplorer": <tspan fill="#fde047">true</tspan>,</text>
				<text x="74" y="152" font-family="monospace" font-size="13" fill="#7dd3fc">"syntaxErrors": <tspan fill="#f472b6">0</tspan> }</text>
			</g>
		</svg>',

		'css' => '<svg viewBox="0 0 440 230" width="100%" height="100%" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
			<defs>
				<linearGradient id="dnth-g-css" x1="0" y1="0" x2="1" y2="1">
					<stop offset="0%" stop-color="#3b0764"/>
					<stop offset="50%" stop-color="#4338ca"/>
					<stop offset="100%" stop-color="#0284c7"/>
				</linearGradient>
				<filter id="dnth-sh-css" x="-10%" y="-10%" width="120%" height="125%">
					<feDropShadow dx="0" dy="10" stdDeviation="10" flood-color="#1e1b4b" flood-opacity="0.35"/>
				</filter>
			</defs>
			<rect width="440" height="230" fill="url(#dnth-g-css)"/>
			<circle cx="95" cy="60" r="62" fill="#f472b6" opacity="0.65"/>
			<circle cx="345" cy="170" r="70" fill="#38bdf8" opacity="0.65"/>
			<g filter="url(#dnth-sh-css)">
				<rect x="68" y="32" width="304" height="166" rx="20" fill="#ffffff" fill-opacity="0.86" stroke="#ffffff" stroke-width="2.5"/>
				<text x="96" y="70" font-family="system-ui, sans-serif" font-size="15.5" font-weight="800" fill="#0f172a">Glassmorphism &amp; Shadow UI</text>
				<text x="96" y="96" font-family="monospace" font-size="12" font-weight="700" fill="#4f46e5">backdrop-filter: blur(16px);</text>
				<rect x="96" y="118" width="248" height="8" rx="4" fill="#cbd5e1"/>
				<circle cx="242" cy="122" r="9" fill="#6366f1"/>
				<rect x="96" y="144" width="156" height="32" rx="9" fill="#0f172a"/>
				<text x="174" y="164" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11.5" font-weight="800" fill="#ffffff">CSS &amp; Tailwind Code</text>
			</g>
		</svg>',

		'wp' => '<svg viewBox="0 0 440 230" width="100%" height="100%" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
			<defs>
				<linearGradient id="dnth-g-wp" x1="0" y1="0" x2="1" y2="1">
					<stop offset="0%" stop-color="#1e3a8a"/>
					<stop offset="100%" stop-color="#0369a1"/>
				</linearGradient>
				<filter id="dnth-sh-wp" x="-10%" y="-10%" width="120%" height="125%">
					<feDropShadow dx="0" dy="10" stdDeviation="9" flood-color="#0f172a" flood-opacity="0.38"/>
				</filter>
			</defs>
			<rect width="440" height="230" fill="url(#dnth-g-wp)"/>
			<g filter="url(#dnth-sh-wp)">
				<rect x="34" y="24" width="372" height="182" rx="18" fill="#ffffff"/>
				<path d="M106 54 L150 70 V114 C150 146 131 166 106 176 C81 166 62 146 62 114 V70 Z" fill="#0284c7"/>
				<path d="M91 115 L103 127 L125 102" stroke="#ffffff" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
				<text x="172" y="70" font-family="monospace" font-size="13.5" font-weight="800" fill="#0f172a">robots.txt &amp; .htaccess</text>
				<rect x="172" y="86" width="212" height="26" rx="7" fill="#f1f5f9"/>
				<text x="184" y="103" font-family="monospace" font-size="11.5" font-weight="700" fill="#0369a1">Disallow: /wp-admin/</text>
				<rect x="172" y="120" width="212" height="26" rx="7" fill="#fef2f2"/>
				<text x="184" y="137" font-family="monospace" font-size="11.5" font-weight="700" fill="#b91c1c">Block XML-RPC &amp; AI Bots</text>
				<rect x="172" y="154" width="212" height="26" rx="7" fill="#ecfdf5"/>
				<text x="184" y="171" font-family="monospace" font-size="11.5" font-weight="800" fill="#047857">GZIP + Security Headers</text>
			</g>
		</svg>',

		'roi' => '<svg viewBox="0 0 440 230" width="100%" height="100%" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
			<defs>
				<linearGradient id="dnth-g-roi" x1="0" y1="0" x2="1" y2="1">
					<stop offset="0%" stop-color="#065f46"/>
					<stop offset="100%" stop-color="#10b981"/>
				</linearGradient>
				<filter id="dnth-sh-roi" x="-10%" y="-10%" width="120%" height="125%">
					<feDropShadow dx="0" dy="10" stdDeviation="9" flood-color="#022c22" flood-opacity="0.35"/>
				</filter>
			</defs>
			<rect width="440" height="230" fill="url(#dnth-g-roi)"/>
			<g filter="url(#dnth-sh-roi)">
				<rect x="34" y="24" width="372" height="182" rx="18" fill="#ffffff"/>
				<text x="60" y="56" font-family="system-ui, sans-serif" font-size="12" font-weight="700" fill="#64748b">Hourly Rate, Project Quote &amp; Site ROI</text>
				<text x="60" y="88" font-family="system-ui, sans-serif" font-size="25" font-weight="800" fill="#0f172a">$95/hr <tspan font-size="14.5" fill="#10b981">+148% 1st-Yr ROI</tspan></text>
				<rect x="64" y="144" width="32" height="38" rx="7" fill="#bae6fd"/>
				<rect x="110" y="128" width="32" height="54" rx="7" fill="#38bdf8"/>
				<rect x="156" y="112" width="32" height="70" rx="7" fill="#0284c7"/>
				<rect x="202" y="96" width="32" height="86" rx="7" fill="#10b981"/>
				<rect x="258" y="110" width="124" height="72" rx="12" fill="#f0fdf4" stroke="#86efac" stroke-width="1.5"/>
				<text x="320" y="141" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11.5" font-weight="800" fill="#15803d">MULTI-CURRENCY</text>
				<text x="320" y="161" text-anchor="middle" font-family="system-ui, sans-serif" font-size="12.5" font-weight="800" fill="#0f172a">QUOTE &amp; ROI</text>
			</g>
		</svg>',

		'password' => '<svg viewBox="0 0 440 230" width="100%" height="100%" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
			<defs>
				<linearGradient id="dnth-g-pass" x1="0" y1="0" x2="1" y2="1">
					<stop offset="0%" stop-color="#4c0519"/>
					<stop offset="100%" stop-color="#9f1239"/>
				</linearGradient>
				<filter id="dnth-sh-pass" x="-10%" y="-10%" width="120%" height="125%">
					<feDropShadow dx="0" dy="10" stdDeviation="9" flood-color="#020617" flood-opacity="0.4"/>
				</filter>
			</defs>
			<rect width="440" height="230" fill="url(#dnth-g-pass)"/>
			<g filter="url(#dnth-sh-pass)">
				<rect x="34" y="24" width="372" height="182" rx="18" fill="#0f172a" stroke="#fb7185" stroke-width="1.4"/>
				<rect x="56" y="46" width="328" height="48" rx="12" fill="#1e293b" stroke="#334155" stroke-width="1.5"/>
				<text x="74" y="75" font-family="monospace" font-size="15" font-weight="800" fill="#38bdf8">xK9#mP2$vL8@qR4!zW7</text>
				<rect x="56" y="110" width="328" height="9" rx="4.5" fill="#334155"/>
				<rect x="56" y="110" width="296" height="9" rx="4.5" fill="#10b981"/>
				<text x="56" y="148" font-family="system-ui, sans-serif" font-size="12" font-weight="800" fill="#34d399">Web Crypto • WP Config Salts</text>
				<rect x="266" y="134" width="118" height="36" rx="9" fill="#e11d48"/>
				<text x="325" y="156" text-anchor="middle" font-family="system-ui, sans-serif" font-size="12" font-weight="800" fill="#ffffff">Generate Key</text>
			</g>
		</svg>',

		'counter' => '<svg viewBox="0 0 440 230" width="100%" height="100%" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
			<defs>
				<linearGradient id="dnth-g-cnt" x1="0" y1="0" x2="1" y2="1">
					<stop offset="0%" stop-color="#1e3a8a"/>
					<stop offset="100%" stop-color="#2563eb"/>
				</linearGradient>
				<filter id="dnth-sh-cnt" x="-10%" y="-10%" width="120%" height="125%">
					<feDropShadow dx="0" dy="10" stdDeviation="9" flood-color="#172554" flood-opacity="0.38"/>
				</filter>
			</defs>
			<rect width="440" height="230" fill="url(#dnth-g-cnt)"/>
			<g filter="url(#dnth-sh-cnt)">
				<rect x="34" y="24" width="372" height="182" rx="18" fill="#ffffff"/>
				<rect x="56" y="44" width="102" height="68" rx="12" fill="#eff6ff" stroke="#bfdbfe" stroke-width="1.5"/>
				<text x="107" y="76" text-anchor="middle" font-family="system-ui, sans-serif" font-size="20" font-weight="800" fill="#1d4ed8">1,250</text>
				<text x="107" y="96" text-anchor="middle" font-family="system-ui, sans-serif" font-size="10.5" font-weight="800" fill="#475569">WORDS</text>
				<rect x="169" y="44" width="102" height="68" rx="12" fill="#f0fdf4" stroke="#bbf7d0" stroke-width="1.5"/>
				<text x="220" y="76" text-anchor="middle" font-family="system-ui, sans-serif" font-size="20" font-weight="800" fill="#15803d">6 min</text>
				<text x="220" y="96" text-anchor="middle" font-family="system-ui, sans-serif" font-size="10.5" font-weight="800" fill="#475569">READ TIME</text>
				<rect x="282" y="44" width="102" height="68" rx="12" fill="#fffbeb" stroke="#fde68a" stroke-width="1.5"/>
				<text x="333" y="76" text-anchor="middle" font-family="system-ui, sans-serif" font-size="20" font-weight="800" fill="#b45309">4.2%</text>
				<text x="333" y="96" text-anchor="middle" font-family="system-ui, sans-serif" font-size="10.5" font-weight="800" fill="#475569">DENSITY</text>
				<rect x="56" y="128" width="328" height="11" rx="5.5" fill="#e2e8f0"/>
				<rect x="56" y="128" width="246" height="11" rx="5.5" fill="#0284c7"/>
				<text x="56" y="164" font-family="system-ui, sans-serif" font-size="12" font-weight="700" fill="#475569">Word Goal Progress &amp; SEO Char Limits</text>
			</g>
		</svg>',

		'meta_og' => '<svg viewBox="0 0 440 230" width="100%" height="100%" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
			<defs>
				<linearGradient id="dnth-g-og" x1="0" y1="0" x2="1" y2="1">
					<stop offset="0%" stop-color="#0369a1"/>
					<stop offset="100%" stop-color="#1d4ed8"/>
				</linearGradient>
				<filter id="dnth-sh-og" x="-10%" y="-10%" width="120%" height="125%">
					<feDropShadow dx="0" dy="10" stdDeviation="9" flood-color="#0f172a" flood-opacity="0.35"/>
				</filter>
			</defs>
			<rect width="440" height="230" fill="url(#dnth-g-og)"/>
			<g filter="url(#dnth-sh-og)">
				<rect x="34" y="24" width="372" height="182" rx="18" fill="#ffffff"/>
				<rect x="54" y="42" width="332" height="80" rx="12" fill="#f8fafc" stroke="#e2e8f0" stroke-width="1.2"/>
				<text x="70" y="64" font-family="monospace" font-size="11" font-weight="700" fill="#64748b">https://devnahian.com/free-tools/</text>
				<text x="70" y="86" font-family="system-ui, sans-serif" font-size="14" font-weight="800" fill="#1d4ed8">Meta Tag &amp; Open Graph Previewer</text>
				<text x="70" y="106" font-family="system-ui, sans-serif" font-size="11.5" fill="#475569">Live Google SERP &amp; FB / LinkedIn / X share card...</text>
				<rect x="54" y="134" width="158" height="52" rx="10" fill="#eff6ff"/>
				<text x="133" y="157" text-anchor="middle" font-family="monospace" font-size="11" font-weight="800" fill="#0369a1">og:image 1200×630</text>
				<text x="133" y="174" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11" font-weight="700" fill="#334155">60 / 160 Char Check</text>
				<rect x="224" y="134" width="162" height="52" rx="10" fill="#ecfdf5"/>
				<text x="305" y="157" text-anchor="middle" font-family="monospace" font-size="11" font-weight="800" fill="#047857">twitter:card</text>
				<text x="305" y="174" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11" font-weight="700" fill="#15803d">1-Click HTML Tags</text>
			</g>
		</svg>',

		'contrast' => '<svg viewBox="0 0 440 230" width="100%" height="100%" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
			<defs>
				<linearGradient id="dnth-g-cc" x1="0" y1="0" x2="1" y2="1">
					<stop offset="0%" stop-color="#0f172a"/>
					<stop offset="100%" stop-color="#334155"/>
				</linearGradient>
				<filter id="dnth-sh-cc" x="-10%" y="-10%" width="120%" height="125%">
					<feDropShadow dx="0" dy="10" stdDeviation="9" flood-color="#020617" flood-opacity="0.4"/>
				</filter>
			</defs>
			<rect width="440" height="230" fill="url(#dnth-g-cc)"/>
			<g filter="url(#dnth-sh-cc)">
				<rect x="34" y="24" width="372" height="182" rx="18" fill="#ffffff"/>
				<circle cx="94" cy="84" r="24" fill="#0f172a"/>
				<circle cx="130" cy="84" r="24" fill="#0284c7"/>
				<circle cx="166" cy="84" r="24" fill="#10b981"/>
				<rect x="210" y="54" width="174" height="60" rx="12" fill="#f8fafc" stroke="#e2e8f0" stroke-width="1.4"/>
				<text x="297" y="81" text-anchor="middle" font-family="system-ui, sans-serif" font-size="20" font-weight="800" fill="#0f172a">18.20:1</text>
				<text x="297" y="101" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11" font-weight="800" fill="#15803d">WCAG AA/AAA + Auto-Fix</text>
				<rect x="56" y="132" width="328" height="52" rx="12" fill="#0f172a"/>
				<text x="76" y="163" font-family="monospace" font-size="12.5" font-weight="700" fill="#38bdf8">:root { --color-primary: #0284c7; }</text>
			</g>
		</svg>',

		'humanizer' => '<svg viewBox="0 0 440 230" width="100%" height="100%" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
			<defs>
				<linearGradient id="dnth-g-th" x1="0" y1="0" x2="1" y2="1">
					<stop offset="0%" stop-color="#4c1d95"/>
					<stop offset="100%" stop-color="#059669"/>
				</linearGradient>
				<filter id="dnth-sh-th" x="-10%" y="-10%" width="120%" height="125%">
					<feDropShadow dx="0" dy="10" stdDeviation="9" flood-color="#0f172a" flood-opacity="0.35"/>
				</filter>
			</defs>
			<rect width="440" height="230" fill="url(#dnth-g-th)"/>
			<g filter="url(#dnth-sh-th)">
				<rect x="34" y="24" width="372" height="182" rx="18" fill="#ffffff"/>
				<rect x="56" y="44" width="148" height="28" rx="8" fill="#f1f5f9"/>
				<text x="130" y="62" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11.5" font-weight="800" fill="#475569">Wordy AI Draft</text>
				<rect x="218" y="44" width="166" height="28" rx="8" fill="#0f172a"/>
				<text x="301" y="62" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11.5" font-weight="800" fill="#ffffff">Clear &amp; Natural</text>
				<rect x="56" y="88" width="328" height="11" rx="5.5" fill="#e2e8f0"/>
				<rect x="56" y="109" width="278" height="11" rx="5.5" fill="#cbd5e1"/>
				<rect x="56" y="138" width="156" height="46" rx="10" fill="#f5f3ff"/>
				<text x="134" y="165" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11.5" font-weight="800" fill="#6d28d9">Split Long Sentences</text>
				<rect x="226" y="138" width="158" height="46" rx="10" fill="#dcfce7"/>
				<text x="305" y="165" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11.5" font-weight="800" fill="#15803d">Readability Grade</text>
			</g>
		</svg>',

		'search' => '<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>',
		'arrow'  => '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>',
	);

	return $thumbs[ $key ] ?? $thumbs['schema'];
}

$tools_list = array(
	array(
		'slug'       => 'bulk-image-to-webp-converter',
		'title'      => __( 'Bulk Image to WebP Converter', 'devnahian' ),
		'desc'       => __( 'Convert & compress PNG/JPG images into fast WebP & AVIF format right inside your browser with ZIP export.', 'devnahian' ),
		'cat_name'   => __( 'SEO & Speed', 'devnahian' ),
		'cat_slug'   => 'seo',
		'badge'      => __( 'Popular', 'devnahian' ),
		'thumb'      => 'webp',
		'option_key' => 'dnth_lifetime_webp_converted_count',
		'base_count' => 14250,
	),
	array(
		'slug'       => 'ai-prompt-architect-enhancer',
		'title'      => __( 'AI Prompt Architect & Enhancer', 'devnahian' ),
		'desc'       => __( 'Transform rough ideas into structured Role + Context + Format prompts for ChatGPT, Claude, and Perplexity.', 'devnahian' ),
		'cat_name'   => __( 'AI & Content', 'devnahian' ),
		'cat_slug'   => 'ai',
		'badge'      => __( 'Trending', 'devnahian' ),
		'thumb'      => 'prompt',
		'option_key' => 'dnth_tool_usage_ai_prompt_architect',
		'base_count' => 1240,
	),
	array(
		'slug'       => 'json-ld-schema-markup-generator',
		'title'      => __( 'JSON-LD Schema Markup Generator', 'devnahian' ),
		'desc'       => __( 'Generate valid Google Rich Snippet JSON-LD code for FAQ, Article, Local Business, Product, and HowTo pages.', 'devnahian' ),
		'cat_name'   => __( 'SEO & Schema', 'devnahian' ),
		'cat_slug'   => 'seo',
		'badge'      => '',
		'thumb'      => 'schema',
		'option_key' => 'dnth_tool_usage_jsonld_schema_generator',
		'base_count' => 2940,
	),
	array(
		'slug'       => 'youtube-thumbnail-title-ctr-checker',
		'title'      => __( 'YouTube Thumbnail & Title CTR Checker', 'devnahian' ),
		'desc'       => __( 'Download HD/4K YouTube thumbnails in 1 click and score your video title in Light & Dark feed modes.', 'devnahian' ),
		'cat_name'   => __( 'Creator Tools', 'devnahian' ),
		'cat_slug'   => 'creator',
		'badge'      => __( 'Hot', 'devnahian' ),
		'thumb'      => 'youtube',
		'option_key' => 'dnth_tool_usage_youtube_thumbnail_ctr',
		'base_count' => 6240,
	),
	array(
		'slug'       => 'text-case-slug-line-cleaner',
		'title'      => __( 'Text Case, Slug & Line Cleaner', 'devnahian' ),
		'desc'       => __( 'Convert Title Case, camelCase, bulk SEO URL slugs, strip HTML tags, and clean duplicate lines fast.', 'devnahian' ),
		'cat_name'   => __( 'Writing & SEO', 'devnahian' ),
		'cat_slug'   => 'ai',
		'badge'      => '',
		'thumb'      => 'text',
		'option_key' => 'dnth_tool_usage_text_case_slug_cleaner',
		'base_count' => 3640,
	),
	array(
		'slug'       => 'custom-qr-code-utm-link-builder',
		'title'      => __( 'Custom QR Code & UTM Link Builder', 'devnahian' ),
		'desc'       => __( 'Build campaign-ready Google Analytics UTM URLs and download crisp scannable PNG/SVG QR codes.', 'devnahian' ),
		'cat_name'   => __( 'Marketing', 'devnahian' ),
		'cat_slug'   => 'creator',
		'badge'      => '',
		'thumb'      => 'qr',
		'option_key' => 'dnth_tool_usage_qr_utm_builder',
		'base_count' => 3180,
	),
	array(
		'slug'       => 'json-formatter-validator-minifier',
		'title'      => __( 'JSON Formatter, Validator & Minifier', 'devnahian' ),
		'desc'       => __( 'Beautify raw API JSON payloads, auto-repair broken syntax, inspect tree view, and minify JSON in 1 click.', 'devnahian' ),
		'cat_name'   => __( 'Developer UI', 'devnahian' ),
		'cat_slug'   => 'dev',
		'badge'      => '',
		'thumb'      => 'json',
		'option_key' => 'dnth_tool_usage_json_formatter_studio',
		'base_count' => 3420,
	),
	array(
		'slug'       => 'css-glassmorphism-shadow-studio',
		'title'      => __( 'CSS Glassmorphism & Shadow Studio', 'devnahian' ),
		'desc'       => __( 'Visually craft light & dark frosted-glass cards, saturation, and soft CSS or Tailwind shadows live.', 'devnahian' ),
		'cat_name'   => __( 'UI Design', 'devnahian' ),
		'cat_slug'   => 'dev',
		'badge'      => '',
		'thumb'      => 'css',
		'option_key' => 'dnth_tool_usage_css_glass_studio',
		'base_count' => 1560,
	),
	array(
		'slug'       => 'wordpress-robots-txt-htaccess-builder',
		'title'      => __( 'WordPress robots.txt & .htaccess Builder', 'devnahian' ),
		'desc'       => __( 'Generate clean WordPress robots.txt rules, AI bot blockers, XML-RPC protection, and security headers.', 'devnahian' ),
		'cat_name'   => __( 'WordPress', 'devnahian' ),
		'cat_slug'   => 'wp',
		'badge'      => __( 'WP Special', 'devnahian' ),
		'thumb'      => 'wp',
		'option_key' => 'dnth_tool_usage_wp_robots_htaccess_builder',
		'base_count' => 3890,
	),
	array(
		'slug'       => 'freelance-rate-website-roi-calculator',
		'title'      => __( 'Freelance Rate & Website ROI Calculator', 'devnahian' ),
		'desc'       => __( 'Calculate your ideal freelance hourly rate, fixed project quote, or website conversion ROI in multiple currencies.', 'devnahian' ),
		'cat_name'   => __( 'Business Calc', 'devnahian' ),
		'cat_slug'   => 'creator',
		'badge'      => '',
		'thumb'      => 'roi',
		'option_key' => 'dnth_tool_usage_freelance_roi_calculator',
		'base_count' => 2140,
	),
	array(
		'slug'       => 'strong-password-api-key-generator',
		'title'      => __( 'Strong Password & API Key Generator', 'devnahian' ),
		'desc'       => __( 'Generate cryptographically secure passwords, passphrases, WordPress salts, and API tokens locally.', 'devnahian' ),
		'cat_name'   => __( 'Security', 'devnahian' ),
		'cat_slug'   => 'wp',
		'badge'      => __( 'New', 'devnahian' ),
		'thumb'      => 'password',
		'option_key' => 'dnth_tool_usage_crypto_password_keygen',
		'base_count' => 4150,
	),
	array(
		'slug'       => 'word-character-reading-time-counter',
		'title'      => __( 'Word, Character & Reading Time Counter', 'devnahian' ),
		'desc'       => __( 'Analyze exact word count, SEO/social character limits, keyword density, and estimated reading time.', 'devnahian' ),
		'cat_name'   => __( 'Writing & SEO', 'devnahian' ),
		'cat_slug'   => 'ai',
		'badge'      => __( 'New', 'devnahian' ),
		'thumb'      => 'counter',
		'option_key' => 'dnth_tool_usage_word_reading_counter',
		'base_count' => 5410,
	),
	array(
		'slug'       => 'meta-tag-open-graph-social-card-previewer',
		'title'      => __( 'Meta Tag, Open Graph & Social Card Previewer', 'devnahian' ),
		'desc'       => __( 'Preview Google SERP snippets and FB/LinkedIn/X social cards while generating copy-ready HTML meta tags.', 'devnahian' ),
		'cat_name'   => __( 'SEO & Schema', 'devnahian' ),
		'cat_slug'   => 'seo',
		'badge'      => __( 'New', 'devnahian' ),
		'thumb'      => 'meta_og',
		'option_key' => 'dnth_tool_usage_meta_og_previewer',
		'base_count' => 2780,
	),
	array(
		'slug'       => 'color-palette-contrast-checker',
		'title'      => __( 'Color Palette & Contrast Checker', 'devnahian' ),
		'desc'       => __( 'Check WCAG contrast ratios with 1-click Auto-Fix, preview color blindness modes, and export CSS/Tailwind tokens.', 'devnahian' ),
		'cat_name'   => __( 'UI Design', 'devnahian' ),
		'cat_slug'   => 'dev',
		'badge'      => __( 'New', 'devnahian' ),
		'thumb'      => 'contrast',
		'option_key' => 'dnth_tool_usage_color_contrast_studio',
		'base_count' => 1890,
	),
	array(
		'slug'       => 'ai-text-humanizer-readability-polisher',
		'title'      => __( 'AI Text Humanizer & Readability Polisher', 'devnahian' ),
		'desc'       => __( 'Tighten wordiness, remove AI clichés, split long sentences, and inspect readability metrics in your browser.', 'devnahian' ),
		'cat_name'   => __( 'AI & Content', 'devnahian' ),
		'cat_slug'   => 'ai',
		'badge'      => __( 'New', 'devnahian' ),
		'thumb'      => 'humanizer',
		'option_key' => 'dnth_tool_usage_text_readability_polisher',
		'base_count' => 4820,
	),
);

$total_hub_usage = 0;
foreach ( $tools_list as $idx => $item ) {
	$cnt                                  = devnahian_get_tool_usage_count( $item['option_key'], $item['base_count'] );
	$tools_list[ $idx ]['resolved_count'] = $cnt;
	$total_hub_usage                     += $cnt;
}

$current_hub_id = (int) get_queried_object_id();
$hub_permalink  = get_permalink( $current_hub_id );
if ( ! is_string( $hub_permalink ) || '' === $hub_permalink ) {
	$hub_permalink = home_url( '/free-tools/' );
}

$collection_schema = array(
	'@context'    => 'https://schema.org',
	'@type'       => 'CollectionPage',
	'name'        => get_the_title( $current_hub_id ) ?: __( 'Free Tools', 'devnahian' ),
	'url'         => $hub_permalink,
	'description' => __( 'Client-side WordPress, SEO, AI, design, and developer tools running locally in your browser.', 'devnahian' ),
);
?>

<main id="primary" class="site-main">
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

		/* Premium Cards Grid */
		.dnth-tools-grid {
			display: grid;
			grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
			gap: 26px;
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
			transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.22s ease, box-shadow 0.22s ease;
		}
		.dnth-tool-card:hover {
			transform: translateY(-5px);
			border-color: #38bdf8;
			box-shadow: 0 22px 42px rgba(15, 23, 42, 0.10);
		}
		.dnth-tool-card.is-hidden {
			display: none;
		}
		.dnth-tool-thumb-wrap {
			position: relative;
			display: block;
			aspect-ratio: 440 / 230;
			background: #0f172a;
			border-bottom: 1px solid #e2e8f0;
			overflow: hidden;
		}
		.dnth-tool-thumb-wrap svg {
			display: block;
			width: 100%;
			height: 100%;
			transition: transform 0.38s cubic-bezier(0.22, 1, 0.36, 1);
		}
		.dnth-tool-card:hover .dnth-tool-thumb-wrap svg {
			transform: scale(1.04);
		}
		.dnth-tool-card-body {
			padding: 22px 24px 24px;
			display: flex;
			flex-direction: column;
			justify-content: space-between;
			flex: 1;
			gap: 18px;
		}
		.dnth-tool-tags {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 8px;
			flex-wrap: wrap;
			margin-bottom: 11px;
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
			margin: 0 0 9px;
			font-size: 1.18rem;
			font-weight: 800;
			line-height: 1.38;
			color: #0f172a;
			letter-spacing: -0.2px;
		}
		.dnth-tool-content h2 a {
			color: #0f172a;
			text-decoration: none;
			transition: color 0.15s ease;
		}
		.dnth-tool-content h2 a:hover {
			color: #0284c7;
		}
		.dnth-tool-content p {
			margin: 0;
			font-size: 0.94rem;
			line-height: 1.64;
			color: #475569;
		}
		.dnth-tool-footer {
			padding-top: 15px;
			border-top: 1px solid #f1f5f9;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
		}
		.dnth-tool-btn {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			padding: 9px 18px;
			border-radius: 11px;
			font-size: 13px;
			font-weight: 700;
			background: #0f172a;
			color: #ffffff;
			text-decoration: none;
			transition: background 0.16s ease, transform 0.16s ease;
		}
		.dnth-tool-btn svg {
			transition: transform 0.16s ease;
		}
		.dnth-tool-btn:hover {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-tool-btn:hover svg {
			transform: translateX(3px);
		}
		.dnth-tool-hint {
			display: inline-flex;
			align-items: center;
			gap: 5px;
			font-size: 12px;
			font-weight: 700;
			color: #475569;
		}
		.dnth-tool-hint::before {
			content: "";
			width: 6px;
			height: 6px;
			border-radius: 999px;
			background: #10b981;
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
			margin-top: 48px;
			background: linear-gradient(135deg, #ffffff 0%, #f0f9ff 100%);
			border: 1px solid #bae6fd;
			border-radius: 22px;
			padding: 32px 34px;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 20px;
			flex-wrap: wrap;
			box-shadow: 0 8px 24px rgba(2, 132, 199, 0.06);
		}
		.dnth-tools-cta h3 {
			margin: 0 0 6px;
			font-size: 1.3rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-tools-cta p {
			margin: 0;
			font-size: 0.96rem;
			color: #475569;
		}
		.dnth-tools-cta-btn {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			padding: 12px 24px;
			border-radius: 12px;
			font-size: 14px;
			font-weight: 700;
			background: #0284c7;
			color: #ffffff;
			text-decoration: none;
			box-shadow: 0 4px 12px rgba(2, 132, 199, 0.25);
			transition: background 0.16s ease, transform 0.16s ease;
		}
		.dnth-tools-cta-btn:hover {
			background: #0369a1;
			color: #ffffff;
			transform: translateY(-1px);
		}
	</style>

	<!-- Matching Theme Page Header & Breadcrumb -->
	<section class="dnth-projects-hero" aria-label="<?php esc_attr_e( 'Free Tools page header and breadcrumb', 'devnahian' ); ?>">
		<div class="dnth-container dnth-projects-hero-inner">
			<nav class="dnth-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'devnahian' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
					<span><?php esc_html_e( 'Home', 'devnahian' ); ?></span>
				</a>
				<span class="dnth-breadcrumb-sep" aria-hidden="true">/</span>
				<span class="dnth-breadcrumb-current"><?php the_title(); ?></span>
			</nav>
			<h1><?php the_title(); ?></h1>
			<p><?php esc_html_e( 'Fast, privacy-first web, SEO, AI, and developer tools built for instant results directly in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<!-- 15 Tools Directory Section -->
	<section class="dnth-projects-section">
		<div class="dnth-container">
			<div class="dnth-tools-toolbar">
				<div class="dnth-tools-toolbar-left">
					<span class="dnth-tools-count-pill">
						<span class="dnth-tools-count-dot" aria-hidden="true"></span>
						<span id="dnth-visible-tools-count">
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
						placeholder="<?php esc_attr_e( 'Search tools (e.g. WebP, Schema, JSON)...', 'devnahian' ); ?>"
						aria-label="<?php esc_attr_e( 'Search Free Tools', 'devnahian' ); ?>"
					/>
					<span class="dnth-search-kbd" id="dnth-search-kbd">/</span>
					<button type="button" class="dnth-search-clear" id="dnth-search-clear" aria-label="<?php esc_attr_e( 'Clear search', 'devnahian' ); ?>">&times;</button>
				</div>
			</div>

			<!-- Category Filter Tabs -->
			<div class="dnth-cat-filter-bar" role="group" aria-label="<?php esc_attr_e( 'Filter tools by category', 'devnahian' ); ?>">
				<button type="button" class="dnth-cat-tab is-active" data-cat="all"><?php esc_html_e( 'All Tools (15)', 'devnahian' ); ?></button>
				<button type="button" class="dnth-cat-tab" data-cat="seo"><?php esc_html_e( 'SEO & Schema', 'devnahian' ); ?></button>
				<button type="button" class="dnth-cat-tab" data-cat="ai"><?php esc_html_e( 'AI & Writing', 'devnahian' ); ?></button>
				<button type="button" class="dnth-cat-tab" data-cat="dev"><?php esc_html_e( 'Developer & UI', 'devnahian' ); ?></button>
				<button type="button" class="dnth-cat-tab" data-cat="wp"><?php esc_html_e( 'WordPress & Security', 'devnahian' ); ?></button>
				<button type="button" class="dnth-cat-tab" data-cat="creator"><?php esc_html_e( 'Creator & Marketing', 'devnahian' ); ?></button>
			</div>

			<?php
			$page_intro_content = get_post_field( 'post_content', $current_hub_id );
			if ( '' !== trim( (string) $page_intro_content ) ) :
				?>
				<div class="entry-content" style="margin-bottom:28px;">
					<?php echo apply_filters( 'the_content', $page_intro_content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			<?php endif; ?>

			<div class="dnth-tools-grid" id="dnth-hub-grid">
				<?php foreach ( $tools_list as $tool ) : ?>
					<?php
					$slug       = sanitize_title( (string) $tool['slug'] );
					$found_page = get_page_by_path( $slug );
					if ( ! ( $found_page instanceof WP_Post ) ) {
						$found_page = get_page_by_path( 'free-tools/' . $slug );
					}
					if ( ! ( $found_page instanceof WP_Post ) ) {
						$found_page = get_page_by_path( 'tools/' . $slug );
					}

					$tool_url   = ( $found_page instanceof WP_Post && 'publish' === $found_page->post_status )
						? (string) get_permalink( $found_page->ID )
						: home_url( '/' . trailingslashit( $slug ) );
					$search_hay = strtolower( $tool['title'] . ' ' . $tool['desc'] . ' ' . $tool['cat_name'] );
					?>
					<article class="dnth-tool-card" data-search="<?php echo esc_attr( $search_hay ); ?>" data-cat="<?php echo esc_attr( (string) $tool['cat_slug'] ); ?>">
						<div style="display:flex;flex-direction:column;flex:1;">
							<a href="<?php echo esc_url( $tool_url ); ?>" class="dnth-tool-thumb-wrap" aria-label="<?php echo esc_attr( (string) $tool['title'] ); ?>">
								<?php echo devnahian_tools_hub_thumbnail_svg( (string) $tool['thumb'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>

							<div class="dnth-tool-card-body">
								<div class="dnth-tool-content">
									<div class="dnth-tool-tags">
										<span class="dnth-tool-cat"><?php echo esc_html( (string) $tool['cat_name'] ); ?></span>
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

			<div class="dnth-empty-state" id="dnth-hub-empty">
				<?php esc_html_e( 'No matching tools found. Please try another keyword or category.', 'devnahian' ); ?>
			</div>

			<div class="dnth-tools-cta">
				<div>
					<h3><?php esc_html_e( 'Need a Custom Web App or WordPress Solution?', 'devnahian' ); ?></h3>
					<p><?php esc_html_e( 'Looking for tailored tools, high-speed WordPress development, or custom features for your business?', 'devnahian' ); ?></p>
				</div>
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="dnth-tools-cta-btn">
					<span><?php esc_html_e( 'Start a Project', 'devnahian' ); ?></span>
					<?php echo devnahian_tools_hub_thumbnail_svg( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			</div>
		</div>
	</section>

	<script type="application/ld+json"><?php echo wp_json_encode( $collection_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>

	<script>
		(function() {
			var grid = document.getElementById('dnth-hub-grid');
			var searchInput = document.getElementById('dnth-tool-search-input');
			var clearBtn = document.getElementById('dnth-search-clear');
			var kbdHint = document.getElementById('dnth-search-kbd');
			var emptyBox = document.getElementById('dnth-hub-empty');
			var countLabel = document.getElementById('dnth-visible-tools-count');
			var catTabs = document.querySelectorAll('.dnth-cat-tab');

			if (!grid || !searchInput) return;

			var activeCat = 'all';
			var cards = Array.prototype.slice.call(grid.querySelectorAll('.dnth-tool-card'));

			// Shuffle card order automatically on every page refresh
			for (var i = cards.length - 1; i > 0; i--) {
				var j = Math.floor(Math.random() * (i + 1));
				var temp = cards[i];
				cards[i] = cards[j];
				cards[j] = temp;
			}
			cards.forEach(function(card) {
				grid.appendChild(card);
			});

			function applyFilter() {
				var q = searchInput.value.toLowerCase().trim();
				var visibleCount = 0;

				if (clearBtn && kbdHint) {
					clearBtn.style.display = q ? 'inline-flex' : 'none';
					kbdHint.style.display = q ? 'none' : 'inline-block';
				}

				cards.forEach(function(card) {
					var hay = card.getAttribute('data-search') || '';
					var cat = card.getAttribute('data-cat') || '';
					var matchQuery = !q || hay.indexOf(q) !== -1;
					var matchCat = activeCat === 'all' || cat === activeCat;

					if (matchQuery && matchCat) {
						card.classList.remove('is-hidden');
						visibleCount++;
					} else {
						card.classList.add('is-hidden');
					}
				});

				if (countLabel) {
					countLabel.textContent = visibleCount + (visibleCount === 1 ? ' Free Tool Found' : ' Free Tools Available');
				}

				if (emptyBox) {
					emptyBox.style.display = (visibleCount === 0) ? 'block' : 'none';
				}
			}

			catTabs.forEach(function(tab) {
				tab.addEventListener('click', function() {
					catTabs.forEach(function(t) { t.classList.remove('is-active'); });
					tab.classList.add('is-active');
					activeCat = tab.getAttribute('data-cat') || 'all';
					applyFilter();
				});
			});

			applyFilter();

			searchInput.addEventListener('input', applyFilter);

			if (clearBtn) {
				clearBtn.addEventListener('click', function() {
					searchInput.value = '';
					applyFilter();
					searchInput.focus();
				});
			}

			document.addEventListener('keydown', function(e) {
				if (e.key === '/' && document.activeElement !== searchInput && !['INPUT', 'TEXTAREA'].includes(document.activeElement.tagName)) {
					e.preventDefault();
					searchInput.focus();
				}
			});
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();
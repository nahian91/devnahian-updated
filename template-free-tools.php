<?php
/**
 * Template Name: Free Tools Hub
 * Description: Light-mode Free Tools directory for devnahian with all 15 client-side tools, illustrated SVG thumbnails, automatic random order per refresh, live search, and CollectionPage schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

/**
 * Render illustrated SVG thumbnails representing each tool visually.
 *
 * @param string $key Tool visual key.
 * @return string SVG markup.
 */
function devnahian_tools_hub_thumbnail_svg( $key ) {
	$thumbs = array(
		'webp' => '<svg viewBox="0 0 440 230" width="100%" height="100%" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
			<defs>
				<linearGradient id="dnth-g-webp" x1="0" y1="0" x2="1" y2="1">
					<stop offset="0%" stop-color="#f0f9ff"/>
					<stop offset="55%" stop-color="#e0f2fe"/>
					<stop offset="100%" stop-color="#bae6fd"/>
				</linearGradient>
				<pattern id="dnth-dots-webp" width="16" height="16" patternUnits="userSpaceOnUse">
					<circle cx="2" cy="2" r="1" fill="#0284c7" opacity="0.14"/>
				</pattern>
			</defs>
			<rect width="440" height="230" fill="url(#dnth-g-webp)"/>
			<rect width="440" height="230" fill="url(#dnth-dots-webp)"/>
			<circle cx="390" cy="28" r="68" fill="#38bdf8" opacity="0.16"/>
			<rect x="30" y="34" width="148" height="162" rx="16" fill="#ffffff" stroke="#bae6fd" stroke-width="1.8"/>
			<rect x="44" y="48" width="120" height="82" rx="10" fill="#f1f5f9"/>
			<circle cx="72" cy="72" r="10" fill="#f59e0b"/>
			<path d="M50 122 L84 88 L110 112 L132 94 L158 122 Z" fill="#0ea5e9"/>
			<rect x="44" y="142" width="66" height="10" rx="5" fill="#cbd5e1"/>
			<rect x="44" y="160" width="84" height="22" rx="7" fill="#fee2e2"/>
			<text x="86" y="175" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11" font-weight="800" fill="#b91c1c">PNG • 2.4 MB</text>
			<circle cx="220" cy="115" r="22" fill="#0284c7"/>
			<circle cx="220" cy="115" r="27" fill="none" stroke="#0284c7" stroke-width="1.5" opacity="0.35"/>
			<path d="M211 115 H229 M223 109 L230 115 L223 121" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
			<rect x="262" y="34" width="148" height="162" rx="16" fill="#0f172a" stroke="#38bdf8" stroke-width="1.8"/>
			<rect x="276" y="48" width="120" height="82" rx="10" fill="#1e293b"/>
			<circle cx="304" cy="72" r="10" fill="#38bdf8"/>
			<path d="M282 122 L316 88 L342 112 L364 94 L390 122 Z" fill="#10b981"/>
			<rect x="276" y="142" width="76" height="10" rx="5" fill="#334155"/>
			<rect x="276" y="160" width="108" height="22" rx="7" fill="#064e3b"/>
			<text x="330" y="175" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11" font-weight="800" fill="#34d399">WEBP • -92% SIZE</text>
		</svg>',

		'prompt' => '<svg viewBox="0 0 440 230" width="100%" height="100%" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
			<defs>
				<linearGradient id="dnth-g-prompt" x1="0" y1="0" x2="1" y2="1">
					<stop offset="0%" stop-color="#f5f3ff"/>
					<stop offset="55%" stop-color="#ede9fe"/>
					<stop offset="100%" stop-color="#ddd6fe"/>
				</linearGradient>
			</defs>
			<rect width="440" height="230" fill="url(#dnth-g-prompt)"/>
			<circle cx="395" cy="195" r="75" fill="#8b5cf6" opacity="0.16"/>
			<rect x="38" y="26" width="364" height="178" rx="18" fill="#ffffff" stroke="#c4b5fd" stroke-width="1.8"/>
			<rect x="58" y="44" width="88" height="24" rx="12" fill="#6d28d9"/>
			<text x="102" y="60" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11" font-weight="800" fill="#ffffff">SYSTEM ROLE</text>
			<rect x="154" y="44" width="84" height="24" rx="12" fill="#f3e8ff" stroke="#d8b4fe" stroke-width="1"/>
			<text x="196" y="60" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11" font-weight="700" fill="#6d28d9">CONTEXT</text>
			<rect x="246" y="44" width="82" height="24" rx="12" fill="#f3e8ff" stroke="#d8b4fe" stroke-width="1"/>
			<text x="287" y="60" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11" font-weight="700" fill="#6d28d9">FORMAT</text>
			<rect x="58" y="82" width="324" height="12" rx="6" fill="#e2e8f0"/>
			<rect x="58" y="102" width="268" height="12" rx="6" fill="#e2e8f0"/>
			<rect x="58" y="122" width="210" height="12" rx="6" fill="#f1f5f9"/>
			<rect x="58" y="148" width="324" height="40" rx="11" fill="#0f172a"/>
			<path d="M80 161 L82 166 L87 168 L82 170 L80 175 L78 170 L73 168 L78 166 Z" fill="#a78bfa"/>
			<text x="98" y="172" font-family="system-ui, sans-serif" font-size="12" font-weight="700" fill="#f8fafc">Optimized for ChatGPT, Claude &amp; Gemini</text>
		</svg>',

		'schema' => '<svg viewBox="0 0 440 230" width="100%" height="100%" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
			<defs>
				<linearGradient id="dnth-g-schema" x1="0" y1="0" x2="1" y2="1">
					<stop offset="0%" stop-color="#eef2ff"/>
					<stop offset="100%" stop-color="#c7d2fe"/>
				</linearGradient>
			</defs>
			<rect width="440" height="230" fill="url(#dnth-g-schema)"/>
			<rect x="36" y="24" width="368" height="182" rx="18" fill="#0f172a"/>
			<circle cx="60" cy="44" r="5.5" fill="#f87171"/>
			<circle cx="78" cy="44" r="5.5" fill="#fbbf24"/>
			<circle cx="96" cy="44" r="5.5" fill="#34d399"/>
			<rect x="274" y="33" width="110" height="22" rx="11" fill="#1e293b" stroke="#334155" stroke-width="1"/>
			<text x="329" y="48" text-anchor="middle" font-family="monospace" font-size="10.5" font-weight="800" fill="#38bdf8">application/ld+json</text>
			<line x1="36" y1="62" x2="404" y2="62" stroke="#1e293b" stroke-width="1.5"/>
			<text x="60" y="88" font-family="monospace" font-size="12.5" fill="#94a3b8">{</text>
			<text x="78" y="110" font-family="monospace" font-size="12.5" fill="#7dd3fc">"@context": <tspan fill="#fde047">"https://schema.org"</tspan>,</text>
			<text x="78" y="132" font-family="monospace" font-size="12.5" fill="#7dd3fc">"@type": <tspan fill="#34d399">"FAQPage"</tspan>,</text>
			<text x="78" y="154" font-family="monospace" font-size="12.5" fill="#7dd3fc">"richSnippet": <tspan fill="#f472b6">"Google Ready"</tspan></text>
			<text x="60" y="176" font-family="monospace" font-size="12.5" fill="#94a3b8">}</text>
		</svg>',

		'youtube' => '<svg viewBox="0 0 440 230" width="100%" height="100%" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
			<defs>
				<linearGradient id="dnth-g-yt" x1="0" y1="0" x2="1" y2="1">
					<stop offset="0%" stop-color="#fff1f2"/>
					<stop offset="100%" stop-color="#fecdd3"/>
				</linearGradient>
			</defs>
			<rect width="440" height="230" fill="url(#dnth-g-yt)"/>
			<rect x="38" y="26" width="364" height="178" rx="18" fill="#ffffff" stroke="#fda4af" stroke-width="1.8"/>
			<rect x="58" y="44" width="196" height="112" rx="14" fill="#0f172a"/>
			<rect x="131" y="82" width="50" height="36" rx="10" fill="#e11d48"/>
			<polygon points="151,92 167,100 151,108" fill="#ffffff"/>
			<rect x="268" y="46" width="114" height="28" rx="9" fill="#dcfce7" stroke="#86efac" stroke-width="1"/>
			<text x="325" y="64" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11.5" font-weight="800" fill="#15803d">CTR Score: 96%</text>
			<rect x="268" y="84" width="114" height="32" rx="9" fill="#0f172a"/>
			<text x="325" y="104" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11.5" font-weight="700" fill="#ffffff">Download 4K</text>
			<rect x="268" y="124" width="114" height="30" rx="9" fill="#f1f5f9"/>
			<text x="325" y="143" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11" font-weight="700" fill="#334155">HD 1280x720</text>
			<rect x="58" y="170" width="240" height="12" rx="6" fill="#cbd5e1"/>
			<rect x="310" y="170" width="72" height="12" rx="6" fill="#fecdd3"/>
		</svg>',

		'text' => '<svg viewBox="0 0 440 230" width="100%" height="100%" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
			<defs>
				<linearGradient id="dnth-g-text" x1="0" y1="0" x2="1" y2="1">
					<stop offset="0%" stop-color="#ecfdf5"/>
					<stop offset="100%" stop-color="#bbf7d0"/>
				</linearGradient>
			</defs>
			<rect width="440" height="230" fill="url(#dnth-g-text)"/>
			<rect x="38" y="26" width="364" height="178" rx="18" fill="#ffffff" stroke="#86efac" stroke-width="1.8"/>
			<rect x="58" y="44" width="96" height="30" rx="9" fill="#0f172a"/>
			<text x="106" y="63" text-anchor="middle" font-family="system-ui, sans-serif" font-size="12" font-weight="800" fill="#ffffff">Title Case</text>
			<rect x="164" y="44" width="104" height="30" rx="9" fill="#dcfce7" stroke="#4ade80" stroke-width="1.2"/>
			<text x="216" y="63" text-anchor="middle" font-family="monospace" font-size="12" font-weight="800" fill="#15803d">seo-url-slug</text>
			<rect x="278" y="44" width="104" height="30" rx="9" fill="#f1f5f9"/>
			<text x="330" y="63" text-anchor="middle" font-family="system-ui, sans-serif" font-size="12" font-weight="700" fill="#334155">Dedup Lines</text>
			<rect x="58" y="90" width="324" height="94" rx="12" fill="#f8fafc" stroke="#e2e8f0" stroke-width="1.5"/>
			<text x="76" y="122" font-family="system-ui, sans-serif" font-size="15" font-weight="800" fill="#0f172a">Modern WordPress Speed Guide</text>
			<line x1="76" y1="136" x2="364" y2="136" stroke="#e2e8f0" stroke-width="1"/>
			<text x="76" y="162" font-family="monospace" font-size="13.5" font-weight="800" fill="#059669">&rarr; modern-wordpress-speed-guide</text>
		</svg>',

		'qr' => '<svg viewBox="0 0 440 230" width="100%" height="100%" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
			<defs>
				<linearGradient id="dnth-g-qr" x1="0" y1="0" x2="1" y2="1">
					<stop offset="0%" stop-color="#fffbeb"/>
					<stop offset="100%" stop-color="#fde68a"/>
				</linearGradient>
			</defs>
			<rect width="440" height="230" fill="url(#dnth-g-qr)"/>
			<rect x="38" y="26" width="364" height="178" rx="18" fill="#ffffff" stroke="#fcd34d" stroke-width="1.8"/>
			<rect x="58" y="44" width="142" height="142" rx="14" fill="#fffbeb" stroke="#f59e0b" stroke-width="2"/>
			<rect x="74" y="60" width="34" height="34" rx="5" fill="none" stroke="#0f172a" stroke-width="5.5"/>
			<rect x="85" y="71" width="12" height="12" fill="#0f172a"/>
			<rect x="148" y="60" width="34" height="34" rx="5" fill="none" stroke="#0f172a" stroke-width="5.5"/>
			<rect x="159" y="71" width="12" height="12" fill="#0f172a"/>
			<rect x="74" y="134" width="34" height="34" rx="5" fill="none" stroke="#0f172a" stroke-width="5.5"/>
			<rect x="85" y="145" width="12" height="12" fill="#0f172a"/>
			<rect x="120" y="106" width="18" height="18" rx="4" fill="#d97706"/>
			<rect x="148" y="134" width="14" height="14" fill="#0f172a"/>
			<rect x="168" y="154" width="14" height="14" fill="#0f172a"/>
			<rect x="218" y="48" width="164" height="32" rx="9" fill="#fef3c7"/>
			<text x="230" y="68" font-family="monospace" font-size="11.5" font-weight="800" fill="#b45309">?utm_source=social</text>
			<rect x="218" y="90" width="164" height="32" rx="9" fill="#f1f5f9"/>
			<text x="230" y="110" font-family="monospace" font-size="11.5" font-weight="700" fill="#334155">&amp;utm_medium=cpc</text>
			<rect x="218" y="136" width="164" height="42" rx="11" fill="#0f172a"/>
			<text x="300" y="162" text-anchor="middle" font-family="system-ui, sans-serif" font-size="12.5" font-weight="800" fill="#ffffff">Download PNG / SVG</text>
		</svg>',

		'json' => '<svg viewBox="0 0 440 230" width="100%" height="100%" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
			<defs>
				<linearGradient id="dnth-g-json" x1="0" y1="0" x2="1" y2="1">
					<stop offset="0%" stop-color="#e0f2fe"/>
					<stop offset="100%" stop-color="#cbd5e1"/>
				</linearGradient>
			</defs>
			<rect width="440" height="230" fill="url(#dnth-g-json)"/>
			<rect x="36" y="24" width="368" height="182" rx="18" fill="#0f172a"/>
			<rect x="56" y="42" width="84" height="26" rx="8" fill="#0284c7"/>
			<text x="98" y="59" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11.5" font-weight="800" fill="#ffffff">Beautify</text>
			<rect x="148" y="42" width="76" height="26" rx="8" fill="#1e293b"/>
			<text x="186" y="59" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11.5" font-weight="700" fill="#cbd5e1">Minify</text>
			<rect x="284" y="42" width="100" height="26" rx="13" fill="#064e3b"/>
			<text x="334" y="59" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11" font-weight="800" fill="#34d399">&#10003; Valid JSON</text>
			<text x="60" y="100" font-family="monospace" font-size="13" fill="#38bdf8">{ "status": <tspan fill="#34d399">200</tspan>,</text>
			<text x="76" y="126" font-family="monospace" font-size="13" fill="#7dd3fc">"prettyPrint": <tspan fill="#fde047">true</tspan>,</text>
			<text x="76" y="152" font-family="monospace" font-size="13" fill="#7dd3fc">"syntaxErrors": <tspan fill="#f472b6">0</tspan> }</text>
		</svg>',

		'css' => '<svg viewBox="0 0 440 230" width="100%" height="100%" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
			<defs>
				<linearGradient id="dnth-g-css" x1="0" y1="0" x2="1" y2="1">
					<stop offset="0%" stop-color="#f3e8ff"/>
					<stop offset="50%" stop-color="#e0e7ff"/>
					<stop offset="100%" stop-color="#bae6fd"/>
				</linearGradient>
			</defs>
			<rect width="440" height="230" fill="url(#dnth-g-css)"/>
			<circle cx="110" cy="70" r="56" fill="#8b5cf6" opacity="0.45"/>
			<circle cx="330" cy="160" r="64" fill="#0ea5e9" opacity="0.42"/>
			<rect x="74" y="34" width="292" height="162" rx="20" fill="#ffffff" fill-opacity="0.78" stroke="#ffffff" stroke-width="2.5"/>
			<text x="102" y="72" font-family="system-ui, sans-serif" font-size="15" font-weight="800" fill="#0f172a">Glassmorphism &amp; Shadow UI</text>
			<text x="102" y="98" font-family="monospace" font-size="12" font-weight="700" fill="#4f46e5">backdrop-filter: blur(18px);</text>
			<rect x="102" y="120" width="236" height="8" rx="4" fill="#cbd5e1"/>
			<circle cx="242" cy="124" r="9" fill="#6366f1"/>
			<rect x="102" y="146" width="136" height="30" rx="9" fill="#0f172a"/>
			<text x="170" y="165" text-anchor="middle" font-family="system-ui, sans-serif" font-size="12" font-weight="800" fill="#ffffff">Copy CSS Code</text>
		</svg>',

		'wp' => '<svg viewBox="0 0 440 230" width="100%" height="100%" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
			<defs>
				<linearGradient id="dnth-g-wp" x1="0" y1="0" x2="1" y2="1">
					<stop offset="0%" stop-color="#dbeafe"/>
					<stop offset="100%" stop-color="#e0e7ff"/>
				</linearGradient>
			</defs>
			<rect width="440" height="230" fill="url(#dnth-g-wp)"/>
			<rect x="38" y="26" width="364" height="178" rx="18" fill="#ffffff" stroke="#93c5fd" stroke-width="1.8"/>
			<path d="M108 56 L150 72 V114 C150 144 132 164 108 174 C84 164 66 144 66 114 V72 Z" fill="#0284c7"/>
			<path d="M94 115 L105 126 L125 103" stroke="#ffffff" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
			<text x="174" y="72" font-family="monospace" font-size="13.5" font-weight="800" fill="#0f172a">robots.txt &amp; .htaccess</text>
			<rect x="174" y="88" width="204" height="26" rx="7" fill="#f1f5f9"/>
			<text x="186" y="105" font-family="monospace" font-size="11.5" font-weight="700" fill="#0369a1">Disallow: /wp-admin/</text>
			<rect x="174" y="122" width="204" height="26" rx="7" fill="#f1f5f9"/>
			<text x="186" y="139" font-family="monospace" font-size="11.5" font-weight="700" fill="#15803d">Allow: /wp-admin/admin-ajax</text>
			<rect x="174" y="156" width="204" height="26" rx="7" fill="#ecfdf5"/>
			<text x="186" y="173" font-family="monospace" font-size="11.5" font-weight="800" fill="#047857">GZIP + Security Headers</text>
		</svg>',

		'roi' => '<svg viewBox="0 0 440 230" width="100%" height="100%" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
			<defs>
				<linearGradient id="dnth-g-roi" x1="0" y1="0" x2="1" y2="1">
					<stop offset="0%" stop-color="#d1fae5"/>
					<stop offset="100%" stop-color="#a7f3d0"/>
				</linearGradient>
			</defs>
			<rect width="440" height="230" fill="url(#dnth-g-roi)"/>
			<rect x="38" y="26" width="364" height="178" rx="18" fill="#ffffff" stroke="#6ee7b7" stroke-width="1.8"/>
			<text x="64" y="58" font-family="system-ui, sans-serif" font-size="12" font-weight="700" fill="#64748b">Projected Rate &amp; Revenue Growth</text>
			<text x="64" y="90" font-family="system-ui, sans-serif" font-size="26" font-weight="800" fill="#0f172a">$95/hr <tspan font-size="15" fill="#10b981">+48% ROI</tspan></text>
			<rect x="68" y="144" width="32" height="38" rx="7" fill="#bae6fd"/>
			<rect x="114" y="128" width="32" height="54" rx="7" fill="#38bdf8"/>
			<rect x="160" y="112" width="32" height="70" rx="7" fill="#0284c7"/>
			<rect x="206" y="96" width="32" height="86" rx="7" fill="#10b981"/>
			<rect x="262" y="112" width="114" height="70" rx="12" fill="#f0fdf4" stroke="#86efac" stroke-width="1.5"/>
			<text x="319" y="142" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11.5" font-weight="800" fill="#15803d">INSTANT</text>
			<text x="319" y="162" text-anchor="middle" font-family="system-ui, sans-serif" font-size="12.5" font-weight="800" fill="#0f172a">ESTIMATOR</text>
		</svg>',

		'password' => '<svg viewBox="0 0 440 230" width="100%" height="100%" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
			<defs>
				<linearGradient id="dnth-g-pass" x1="0" y1="0" x2="1" y2="1">
					<stop offset="0%" stop-color="#ffe4e6"/>
					<stop offset="100%" stop-color="#fae8ff"/>
				</linearGradient>
			</defs>
			<rect width="440" height="230" fill="url(#dnth-g-pass)"/>
			<rect x="38" y="26" width="364" height="178" rx="18" fill="#0f172a"/>
			<rect x="60" y="48" width="320" height="48" rx="12" fill="#1e293b" stroke="#334155" stroke-width="1.5"/>
			<text x="78" y="77" font-family="monospace" font-size="15" font-weight="800" fill="#38bdf8">xK9#mP2$vL8@qR4!zW7</text>
			<rect x="60" y="112" width="320" height="9" rx="4.5" fill="#334155"/>
			<rect x="60" y="112" width="286" height="9" rx="4.5" fill="#10b981"/>
			<text x="60" y="152" font-family="system-ui, sans-serif" font-size="12" font-weight="800" fill="#34d399">256-Bit Cryptographic Entropy</text>
			<rect x="266" y="136" width="114" height="34" rx="9" fill="#e11d48"/>
			<text x="323" y="157" text-anchor="middle" font-family="system-ui, sans-serif" font-size="12" font-weight="800" fill="#ffffff">Generate Key</text>
		</svg>',

		'counter' => '<svg viewBox="0 0 440 230" width="100%" height="100%" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
			<defs>
				<linearGradient id="dnth-g-cnt" x1="0" y1="0" x2="1" y2="1">
					<stop offset="0%" stop-color="#fef3c7"/>
					<stop offset="100%" stop-color="#e0f2fe"/>
				</linearGradient>
			</defs>
			<rect width="440" height="230" fill="url(#dnth-g-cnt)"/>
			<rect x="38" y="26" width="364" height="178" rx="18" fill="#ffffff" stroke="#cbd5e1" stroke-width="1.8"/>
			<rect x="60" y="46" width="98" height="66" rx="12" fill="#eff6ff" stroke="#bfdbfe" stroke-width="1.5"/>
			<text x="109" y="78" text-anchor="middle" font-family="system-ui, sans-serif" font-size="20" font-weight="800" fill="#1d4ed8">1,250</text>
			<text x="109" y="98" text-anchor="middle" font-family="system-ui, sans-serif" font-size="10.5" font-weight="800" fill="#475569">WORDS</text>
			<rect x="171" y="46" width="98" height="66" rx="12" fill="#f0fdf4" stroke="#bbf7d0" stroke-width="1.5"/>
			<text x="220" y="78" text-anchor="middle" font-family="system-ui, sans-serif" font-size="20" font-weight="800" fill="#15803d">6 min</text>
			<text x="220" y="98" text-anchor="middle" font-family="system-ui, sans-serif" font-size="10.5" font-weight="800" fill="#475569">READ TIME</text>
			<rect x="282" y="46" width="98" height="66" rx="12" fill="#fffbeb" stroke="#fde68a" stroke-width="1.5"/>
			<text x="331" y="78" text-anchor="middle" font-family="system-ui, sans-serif" font-size="20" font-weight="800" fill="#b45309">7,840</text>
			<text x="331" y="98" text-anchor="middle" font-family="system-ui, sans-serif" font-size="10.5" font-weight="800" fill="#475569">CHARS</text>
			<rect x="60" y="130" width="320" height="11" rx="5.5" fill="#e2e8f0"/>
			<rect x="60" y="152" width="246" height="11" rx="5.5" fill="#cbd5e1"/>
		</svg>',

		'meta_og' => '<svg viewBox="0 0 440 230" width="100%" height="100%" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
			<defs>
				<linearGradient id="dnth-g-og" x1="0" y1="0" x2="1" y2="1">
					<stop offset="0%" stop-color="#e0f2fe"/>
					<stop offset="100%" stop-color="#dbeafe"/>
				</linearGradient>
			</defs>
			<rect width="440" height="230" fill="url(#dnth-g-og)"/>
			<rect x="38" y="26" width="364" height="178" rx="18" fill="#ffffff" stroke="#93c5fd" stroke-width="1.8"/>
			<rect x="58" y="44" width="324" height="78" rx="12" fill="#f8fafc" stroke="#e2e8f0" stroke-width="1.2"/>
			<text x="74" y="66" font-family="monospace" font-size="11" font-weight="700" fill="#64748b">https://devnahian.com/free-tools/</text>
			<text x="74" y="88" font-family="system-ui, sans-serif" font-size="14" font-weight="800" fill="#1d4ed8">Meta Tag &amp; Open Graph Previewer</text>
			<text x="74" y="108" font-family="system-ui, sans-serif" font-size="11.5" fill="#475569">Live Google snippet &amp; social card tags...</text>
			<rect x="58" y="134" width="154" height="52" rx="10" fill="#eff6ff"/>
			<text x="135" y="157" text-anchor="middle" font-family="monospace" font-size="11" font-weight="800" fill="#0369a1">og:title &amp; og:image</text>
			<text x="135" y="174" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11" font-weight="700" fill="#334155">60 / 160 Char Check</text>
			<rect x="224" y="134" width="158" height="52" rx="10" fill="#ecfdf5"/>
			<text x="303" y="157" text-anchor="middle" font-family="monospace" font-size="11" font-weight="800" fill="#047857">twitter:card</text>
			<text x="303" y="174" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11" font-weight="700" fill="#15803d">1-Click HTML Copy</text>
		</svg>',

		'contrast' => '<svg viewBox="0 0 440 230" width="100%" height="100%" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
			<defs>
				<linearGradient id="dnth-g-cc" x1="0" y1="0" x2="1" y2="1">
					<stop offset="0%" stop-color="#f0f9ff"/>
					<stop offset="100%" stop-color="#e0e7ff"/>
				</linearGradient>
			</defs>
			<rect width="440" height="230" fill="url(#dnth-g-cc)"/>
			<rect x="38" y="26" width="364" height="178" rx="18" fill="#ffffff" stroke="#cbd5e1" stroke-width="1.8"/>
			<circle cx="96" cy="84" r="24" fill="#0f172a"/>
			<circle cx="132" cy="84" r="24" fill="#0284c7"/>
			<circle cx="168" cy="84" r="24" fill="#10b981"/>
			<rect x="212" y="54" width="168" height="60" rx="12" fill="#f8fafc" stroke="#e2e8f0" stroke-width="1.4"/>
			<text x="296" y="81" text-anchor="middle" font-family="system-ui, sans-serif" font-size="20" font-weight="800" fill="#0f172a">18.2:1</text>
			<text x="296" y="101" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11" font-weight="800" fill="#15803d">WCAG AA &amp; AAA</text>
			<rect x="60" y="132" width="320" height="52" rx="12" fill="#0f172a"/>
			<text x="80" y="163" font-family="monospace" font-size="12.5" font-weight="700" fill="#38bdf8">:root { --color-primary: #0284c7; }</text>
		</svg>',

		'humanizer' => '<svg viewBox="0 0 440 230" width="100%" height="100%" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
			<defs>
				<linearGradient id="dnth-g-th" x1="0" y1="0" x2="1" y2="1">
					<stop offset="0%" stop-color="#f5f3ff"/>
					<stop offset="100%" stop-color="#dcfce7"/>
				</linearGradient>
			</defs>
			<rect width="440" height="230" fill="url(#dnth-g-th)"/>
			<rect x="38" y="26" width="364" height="178" rx="18" fill="#ffffff" stroke="#c4b5fd" stroke-width="1.8"/>
			<rect x="60" y="46" width="144" height="28" rx="8" fill="#f1f5f9"/>
			<text x="132" y="64" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11.5" font-weight="800" fill="#475569">Wordy Draft</text>
			<rect x="220" y="46" width="160" height="28" rx="8" fill="#0f172a"/>
			<text x="300" y="64" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11.5" font-weight="800" fill="#ffffff">Clear &amp; Natural</text>
			<rect x="60" y="88" width="320" height="12" rx="6" fill="#e2e8f0"/>
			<rect x="60" y="110" width="275" height="12" rx="6" fill="#cbd5e1"/>
			<rect x="60" y="138" width="152" height="44" rx="10" fill="#f5f3ff"/>
			<text x="136" y="164" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11.5" font-weight="800" fill="#6d28d9">Short Sentences</text>
			<rect x="224" y="138" width="156" height="44" rx="10" fill="#dcfce7"/>
			<text x="302" y="164" text-anchor="middle" font-family="system-ui, sans-serif" font-size="11.5" font-weight="800" fill="#15803d">Readability Check</text>
		</svg>',

		'search' => '<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>',
		'arrow'  => '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>',
	);

	return $thumbs[ $key ] ?? $thumbs['schema'];
}

$tools_list = array(
	array(
		'slug'     => 'bulk-image-to-webp-converter',
		'title'    => __( 'Bulk Image to WebP Converter', 'devnahian' ),
		'desc'     => __( 'Convert & compress PNG/JPG images into fast WebP format right inside your browser with zero server upload.', 'devnahian' ),
		'cat_name' => __( 'SEO & Speed', 'devnahian' ),
		'badge'    => __( 'Popular', 'devnahian' ),
		'thumb'    => 'webp',
	),
	array(
		'slug'     => 'ai-prompt-architect-enhancer',
		'title'    => __( 'AI Prompt Architect & Enhancer', 'devnahian' ),
		'desc'     => __( 'Transform rough ideas into structured Role + Context + Format prompts for ChatGPT, Claude, and Gemini.', 'devnahian' ),
		'cat_name' => __( 'AI & Content', 'devnahian' ),
		'badge'    => __( 'Trending', 'devnahian' ),
		'thumb'    => 'prompt',
	),
	array(
		'slug'     => 'json-ld-schema-markup-generator',
		'title'    => __( 'JSON-LD Schema Markup Generator', 'devnahian' ),
		'desc'     => __( 'Generate valid Google Rich Snippet JSON-LD code for FAQ, Article, Local Business, and Product pages.', 'devnahian' ),
		'cat_name' => __( 'SEO & Schema', 'devnahian' ),
		'badge'    => '',
		'thumb'    => 'schema',
	),
	array(
		'slug'     => 'youtube-thumbnail-title-ctr-checker',
		'title'    => __( 'YouTube Thumbnail & Title CTR Checker', 'devnahian' ),
		'desc'     => __( 'Download HD/4K YouTube thumbnails in 1 click and score your video title for click-through appeal.', 'devnahian' ),
		'cat_name' => __( 'Creator Tools', 'devnahian' ),
		'badge'    => __( 'Hot', 'devnahian' ),
		'thumb'    => 'youtube',
	),
	array(
		'slug'     => 'text-case-slug-line-cleaner',
		'title'    => __( 'Text Case, Slug & Line Cleaner', 'devnahian' ),
		'desc'     => __( 'Convert Title Case, camelCase, SEO URL slugs, strip duplicate lines, and clean messy formatting fast.', 'devnahian' ),
		'cat_name' => __( 'Writing & SEO', 'devnahian' ),
		'badge'    => '',
		'thumb'    => 'text',
	),
	array(
		'slug'     => 'custom-qr-code-utm-link-builder',
		'title'    => __( 'Custom QR Code & UTM Link Builder', 'devnahian' ),
		'desc'     => __( 'Build campaign-ready Google Analytics UTM URLs and download crisp custom-colored PNG/SVG QR codes.', 'devnahian' ),
		'cat_name' => __( 'Marketing', 'devnahian' ),
		'badge'    => '',
		'thumb'    => 'qr',
	),
	array(
		'slug'     => 'json-formatter-validator-minifier',
		'title'    => __( 'JSON Formatter, Validator & Minifier', 'devnahian' ),
		'desc'     => __( 'Beautify raw API JSON payloads, detect exact syntax errors, and minify JSON with one-click copy.', 'devnahian' ),
		'cat_name' => __( 'Developer UI', 'devnahian' ),
		'badge'    => '',
		'thumb'    => 'json',
	),
	array(
		'slug'     => 'css-glassmorphism-shadow-studio',
		'title'    => __( 'CSS Glassmorphism & Shadow Studio', 'devnahian' ),
		'desc'     => __( 'Visually craft modern frosted-glass cards, mesh gradients, and soft layered CSS box-shadows live.', 'devnahian' ),
		'cat_name' => __( 'UI Design', 'devnahian' ),
		'badge'    => '',
		'thumb'    => 'css',
	),
	array(
		'slug'     => 'wordpress-robots-txt-htaccess-builder',
		'title'    => __( 'WordPress robots.txt & .htaccess Builder', 'devnahian' ),
		'desc'     => __( 'Generate clean WordPress robots.txt rules, browser caching, and security headers in seconds.', 'devnahian' ),
		'cat_name' => __( 'WordPress', 'devnahian' ),
		'badge'    => __( 'WP Special', 'devnahian' ),
		'thumb'    => 'wp',
	),
	array(
		'slug'     => 'freelance-rate-website-roi-calculator',
		'title'    => __( 'Freelance Rate & Website ROI Calculator', 'devnahian' ),
		'desc'     => __( 'Calculate your ideal freelance hourly rate or estimate revenue gains from website speed & conversion upgrades.', 'devnahian' ),
		'cat_name' => __( 'Business Calc', 'devnahian' ),
		'badge'    => '',
		'thumb'    => 'roi',
	),
	array(
		'slug'     => 'strong-password-api-key-generator',
		'title'    => __( 'Strong Password & API Key Generator', 'devnahian' ),
		'desc'     => __( 'Generate cryptographically secure passwords, WordPress salts, and random API tokens locally in your browser.', 'devnahian' ),
		'cat_name' => __( 'Security', 'devnahian' ),
		'badge'    => __( 'New', 'devnahian' ),
		'thumb'    => 'password',
	),
	array(
		'slug'     => 'word-character-reading-time-counter',
		'title'    => __( 'Word, Character & Reading Time Counter', 'devnahian' ),
		'desc'     => __( 'Analyze exact word count, character limits, sentence density, keyword frequency, and estimated reading time.', 'devnahian' ),
		'cat_name' => __( 'Writing & SEO', 'devnahian' ),
		'badge'    => __( 'New', 'devnahian' ),
		'thumb'    => 'counter',
	),
	array(
		'slug'     => 'meta-tag-open-graph-social-card-previewer',
		'title'    => __( 'Meta Tag, Open Graph & Social Card Previewer', 'devnahian' ),
		'desc'     => __( 'Preview search snippets and Open Graph social cards while generating copy-ready HTML meta and Open Graph tags.', 'devnahian' ),
		'cat_name' => __( 'SEO & Schema', 'devnahian' ),
		'badge'    => __( 'New', 'devnahian' ),
		'thumb'    => 'meta_og',
	),
	array(
		'slug'     => 'color-palette-contrast-checker',
		'title'    => __( 'Color Palette & Contrast Checker', 'devnahian' ),
		'desc'     => __( 'Check text-to-background contrast ratios, preview UI cards, and copy harmonious CSS color variables.', 'devnahian' ),
		'cat_name' => __( 'UI Design', 'devnahian' ),
		'badge'    => __( 'New', 'devnahian' ),
		'thumb'    => 'contrast',
	),
	array(
		'slug'     => 'ai-text-humanizer-readability-polisher',
		'title'    => __( 'AI Text Humanizer & Readability Polisher', 'devnahian' ),
		'desc'     => __( 'Tighten wordiness, split long sentences, and inspect readability metrics right inside your browser.', 'devnahian' ),
		'cat_name' => __( 'AI & Content', 'devnahian' ),
		'badge'    => __( 'New', 'devnahian' ),
		'thumb'    => 'humanizer',
	),
);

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
			border-radius: 16px;
			padding: 14px 18px;
			margin-bottom: 28px;
			box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
		}
		.dnth-tools-toolbar-left {
			display: flex;
			align-items: center;
			gap: 12px;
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
		.dnth-tools-count-dot {
			width: 8px;
			height: 8px;
			border-radius: 999px;
			background: #10b981;
			box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
		}
		.dnth-tools-privacy-note {
			font-size: 13px;
			font-weight: 600;
			color: #64748b;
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
			border-color: #7dd3fc;
			box-shadow: 0 20px 38px rgba(15, 23, 42, 0.09);
		}
		.dnth-tool-card.is-hidden {
			display: none;
		}
		.dnth-tool-thumb-wrap {
			position: relative;
			display: block;
			aspect-ratio: 440 / 230;
			background: #f1f5f9;
			border-bottom: 1px solid #e2e8f0;
			overflow: hidden;
		}
		.dnth-tool-thumb-wrap svg {
			display: block;
			width: 100%;
			height: 100%;
			transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
		}
		.dnth-tool-card:hover .dnth-tool-thumb-wrap svg {
			transform: scale(1.035);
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
			font-weight: 600;
			color: #64748b;
		}
		.dnth-tool-hint::before {
			content: "";
			width: 6px;
			height: 6px;
			border-radius: 999px;
			background: #0ea5e9;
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
					<span class="dnth-tools-privacy-note">
						<?php esc_html_e( '100% Client-Side • Zero Uploads • No Login Required', 'devnahian' ); ?>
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
					<article class="dnth-tool-card" data-search="<?php echo esc_attr( $search_hay ); ?>">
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
									<span class="dnth-tool-hint"><?php esc_html_e( 'Instant Result', 'devnahian' ); ?></span>
								</div>
							</div>
						</div>
					</article>
				<?php endforeach; ?>
			</div>

			<div class="dnth-empty-state" id="dnth-hub-empty">
				<?php esc_html_e( 'No matching tools found. Please try another keyword.', 'devnahian' ); ?>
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

			if (!grid || !searchInput) return;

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
					if (!q || hay.indexOf(q) !== -1) {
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
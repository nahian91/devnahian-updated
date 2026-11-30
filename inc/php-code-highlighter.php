<?php
/**
 * Lightweight PHP code block syntax highlighter using PHP's built-in tokenizer.
 * Styled with a VS Code Dark+ inspired color palette.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

/**
 * Map a PHP token ID to a semantic CSS class suffix.
 *
 * @param int $token_id Token constant from token_get_all().
 * @return string
 */
function dnth_get_php_token_class( $token_id ) {
	switch ( $token_id ) {
		case T_OPEN_TAG:
		case T_OPEN_TAG_WITH_ECHO:
		case T_CLOSE_TAG:
			return 'tag';

		case T_COMMENT:
		case T_DOC_COMMENT:
			return 'comment';

		case T_CONSTANT_ENCAPSED_STRING:
		case T_ENCAPSED_AND_WHITESPACE:
		case T_START_HEREDOC:
		case T_END_HEREDOC:
			return 'string';

		case T_VARIABLE:
			return 'var';

		case T_LNUMBER:
		case T_DNUMBER:
			return 'number';

		case T_FUNCTION:
		case T_CLASS:
		case T_INTERFACE:
		case T_TRAIT:
		case T_EXTENDS:
		case T_IMPLEMENTS:
		case T_NAMESPACE:
		case T_USE:
		case T_RETURN:
		case T_IF:
		case T_ELSE:
		case T_ELSEIF:
		case T_FOREACH:
		case T_FOR:
		case T_WHILE:
		case T_DO:
		case T_SWITCH:
		case T_CASE:
		case T_DEFAULT:
		case T_BREAK:
		case T_CONTINUE:
		case T_NEW:
		case T_PUBLIC:
		case T_PROTECTED:
		case T_PRIVATE:
		case T_STATIC:
		case T_FINAL:
		case T_ABSTRACT:
		case T_CONST:
		case T_ECHO:
		case T_PRINT:
		case T_TRY:
		case T_CATCH:
		case T_FINALLY:
		case T_THROW:
		case T_GLOBAL:
			return 'keyword';

		case T_STRING:
			return 'ident';

		case T_OBJECT_OPERATOR:
		case T_DOUBLE_COLON:
		case T_PAAMAYIM_NEKUDOTAYIM:
		case T_NULLSAFE_OBJECT_OPERATOR:
			return 'operator';

		default:
			if ( defined( 'T_FN' ) && T_FN === $token_id ) {
				return 'keyword';
			}
			if ( defined( 'T_MATCH' ) && T_MATCH === $token_id ) {
				return 'keyword';
			}
			if ( defined( 'T_ENUM' ) && T_ENUM === $token_id ) {
				return 'keyword';
			}
			if ( defined( 'T_READONLY' ) && T_READONLY === $token_id ) {
				return 'keyword';
			}
			return '';
	}
}

/**
 * Highlight raw PHP code into safe HTML.
 *
 * @param string $code Raw PHP code (with or without <?php).
 * @return string Highlighted inner HTML for a <code> element.
 */
function dnth_highlight_php_code( $code ) {
	$code = (string) $code;
	$code = str_replace( array( "\r\n", "\r" ), "\n", $code );

	$trimmed = ltrim( $code );
	$has_tag = ( 0 === strpos( $trimmed, '<?php' ) || 0 === strpos( $trimmed, '<?=' ) || 0 === strpos( $trimmed, '<?' ) );
	$source  = $has_tag ? $code : "<?php\n" . $code;

	if ( ! function_exists( 'token_get_all' ) ) {
		return '<span class="dnth-php-ident">' . esc_html( $code ) . '</span>';
	}

	$tokens = token_get_all( $source );
	if ( ! is_array( $tokens ) ) {
		return '<span class="dnth-php-ident">' . esc_html( $code ) . '</span>';
	}

	$out      = '';
	$count    = count( $tokens );
	$skip_one = ( ! $has_tag && $count > 0 && is_array( $tokens[0] ) && T_OPEN_TAG === $tokens[0][0] );

	for ( $i = 0; $i < $count; $i++ ) {
		$token = $tokens[ $i ];

		if ( is_string( $token ) ) {
			$out .= '<span class="dnth-php-punct">' . esc_html( $token ) . '</span>';
			continue;
		}

		list( $id, $text ) = $token;

		if ( $skip_one && 0 === $i && preg_match( '/^<\?php\s*$/', $text ) ) {
			continue;
		}

		$cls = dnth_get_php_token_class( $id );

		if ( 'ident' === $cls ) {
			$peek = $i + 1;
			while ( $peek < $count && is_array( $tokens[ $peek ] ) && T_WHITESPACE === $tokens[ $peek ][0] ) {
				$peek++;
			}
			if ( $peek < $count && '(' === $tokens[ $peek ] ) {
				$cls = 'func';
			}
		}

		if ( '' !== $cls ) {
			$out .= '<span class="dnth-php-' . esc_attr( $cls ) . '">' . esc_html( $text ) . '</span>';
		} else {
			$out .= esc_html( $text );
		}
	}

	return $out;
}

/**
 * Extract plain code from shortcode or block inner HTML without stripping code comparisons.
 *
 * @param string $raw_html Raw HTML/text inside code block or shortcode.
 * @return string
 */
function dnth_normalize_php_source_text( $raw_html ) {
	$text = (string) $raw_html;
	$text = preg_replace( '/<br\s*\/?>/i', "\n", $text );
	// Strip only known HTML tags instead of wp_strip_all_tags() so "<" in PHP code stays intact.
	$text = preg_replace( '/<\/?(?:code|pre|span|p|div|b|strong|i|em|mark)\b[^>]*>/i', '', $text );
	$text = html_entity_decode( $text, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	return $text;
}

/**
 * Shortcode: [php]...[/php]
 *
 * @param array  $atts    Shortcode attributes.
 * @param string $content Enclosed code.
 * @return string
 */
function dnth_php_code_shortcode( $atts, $content = '' ) {
	$raw_code = dnth_normalize_php_source_text( $content );
	if ( '' === trim( $raw_code ) ) {
		return '';
	}

	$highlighted = dnth_highlight_php_code( $raw_code );

	return '<div class="dnth-php-block-wrap"><pre class="dnth-php-highlight"><code>' . $highlighted . '</code></pre></div>';
}
add_shortcode( 'php', 'dnth_php_code_shortcode' );

/**
 * Prevent wptexturize from mangling [php]...[/php] shortcode content.
 *
 * @param array $shortcodes Shortcodes to skip during wptexturize.
 * @return array
 */
function dnth_skip_wptexturize_for_php_shortcode( $shortcodes ) {
	$shortcodes[] = 'php';
	return $shortcodes;
}
add_filter( 'no_texturize_shortcodes', 'dnth_skip_wptexturize_for_php_shortcode' );

/**
 * Highlight Gutenberg code blocks marked with language-php.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block data.
 * @return string
 */
function dnth_highlight_gutenberg_php_block( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'core/code' !== $block['blockName'] ) {
		return $block_content;
	}

	$attr_class = isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '';
	$has_lang   = ( false !== stripos( $block_content, 'language-php' ) ) || ( false !== stripos( $attr_class, 'language-php' ) );

	if ( ! $has_lang ) {
		return $block_content;
	}

	if ( preg_match( '/<code[^>]*>(.*?)<\/code>/is', $block_content, $matches ) ) {
		$raw_code = dnth_normalize_php_source_text( $matches[1] );
		if ( '' === trim( $raw_code ) ) {
			return $block_content;
		}

		$highlighted = dnth_highlight_php_code( $raw_code );
		$replacement = '<pre class="dnth-php-highlight"><code>' . $highlighted . '</code></pre>';

		return '<div class="dnth-php-block-wrap">' . $replacement . '</div>';
	}

	return $block_content;
}
add_filter( 'render_block', 'dnth_highlight_gutenberg_php_block', 20, 2 );

/**
 * Return VS Code Dark+ inspired syntax highlighting CSS.
 *
 * @return string
 */
function dnth_get_php_highlighter_css() {
	return '
		.dnth-php-block-wrap {
			margin: 20px 0;
			border-radius: 10px;
			overflow: hidden;
			border: 1px solid #2d2d2d;
			background: #1e1e1e;
		}
		.dnth-php-block-wrap pre.dnth-php-highlight,
		.dnth-php-block-wrap pre.dnth-php-highlight code,
		.dnth-php-block-wrap pre.dnth-php-highlight code * {
			font-family: "Cascadia Code", "Fira Code", Consolas, "Courier New", monospace !important;
			line-height: 1.65 !important;
			box-sizing: border-box;
		}
		.dnth-php-block-wrap pre.dnth-php-highlight {
			margin: 0 !important;
			padding: 18px 20px !important;
			overflow-x: auto !important;
			background: #1e1e1e !important;
			color: #d4d4d4 !important;
			font-size: 13.5px !important;
			tab-size: 4;
		}
		.dnth-php-block-wrap pre.dnth-php-highlight code {
			display: block;
			background: transparent !important;
			color: #d4d4d4 !important;
			padding: 0 !important;
		}
		.dnth-php-block-wrap code .dnth-php-comment { color: #6a9955 !important; font-style: italic !important; }
		.dnth-php-block-wrap code .dnth-php-keyword { color: #c586c0 !important; }
		.dnth-php-block-wrap code .dnth-php-func { color: #dcdcaa !important; }
		.dnth-php-block-wrap code .dnth-php-string { color: #ce9178 !important; }
		.dnth-php-block-wrap code .dnth-php-var { color: #9cdcfe !important; }
		.dnth-php-block-wrap code .dnth-php-number { color: #b5cea8 !important; }
		.dnth-php-block-wrap code .dnth-php-tag { color: #569cd6 !important; }
		.dnth-php-block-wrap code .dnth-php-operator,
		.dnth-php-block-wrap code .dnth-php-punct { color: #d4d4d4 !important; }
		.dnth-php-block-wrap code .dnth-php-ident { color: #9cdcfe !important; }
	';
}

/**
 * Enqueue syntax highlighting styles on front-end views.
 */
function dnth_enqueue_php_highlighter_styles() {
	if ( is_admin() ) {
		return;
	}

	$handle = 'dnth-php-highlighter';
	wp_register_style( $handle, false, array(), '1.0.4' );
	wp_enqueue_style( $handle );
	wp_add_inline_style( $handle, dnth_get_php_highlighter_css() );
}
add_action( 'wp_enqueue_scripts', 'dnth_enqueue_php_highlighter_styles', 99 );
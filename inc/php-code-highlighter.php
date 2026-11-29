<?php
/**
 * Lightweight PHP code block syntax highlighter using PHP's built-in tokenizer.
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

	$tokens = @token_get_all( $source );
	if ( ! is_array( $tokens ) ) {
		return esc_html( $code );
	}

	$out      = '';
	$count    = count( $tokens );
	$skip_one = false;

	// If we prepended "<?php\n", skip that synthetic opening token.
	if ( ! $has_tag && $count > 0 && is_array( $tokens[0] ) && T_OPEN_TAG === $tokens[0][0] ) {
		$skip_one = true;
	}

	for ( $i = 0; $i < $count; $i++ ) {
		$token = $tokens[ $i ];

		if ( is_string( $token ) ) {
			$out .= '<span class="dnth-php-punct">' . esc_html( $token ) . '</span>';
			continue;
		}

		list( $id, $text ) = $token;

		if ( $skip_one && 0 === $i ) {
			if ( preg_match( '/^<\?php\s*$/', $text ) ) {
				continue;
			}
		}

		$cls = dnth_get_php_token_class( $id );

		// Distinguish function/method call names from plain identifiers.
		if ( 'ident' === $cls ) {
			$next = $tokens[ $i + 1 ] ?? null;
			while ( is_array( $next ) && T_WHITESPACE === $next[0] && isset( $tokens[ $i + 2 ] ) ) {
				$i++;
				$out .= '<span class="dnth-php-ws">' . esc_html( $next[1] ) . '</span>';
				$token = $tokens[ $i ];
				$next  = $tokens[ $i + 1 ] ?? null;
			}
			if ( '(' === $next ) {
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
 * Shortcode: [php]...[/php]
 *
 * @param array  $atts    Shortcode attributes.
 * @param string $content Enclosed code.
 * @return string
 */
function dnth_php_code_shortcode( $atts, $content = '' ) {
	if ( '' === trim( (string) $content ) ) {
		return '';
	}

	$decoded     = html_entity_decode( (string) $content, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	$highlighted = dnth_highlight_php_code( $decoded );

	return '<div class="dnth-php-block-wrap"><pre class="dnth-php-highlight"><code>' . $highlighted . '</code></pre></div>';
}
add_shortcode( 'php', 'dnth_php_code_shortcode' );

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

	if ( false === strpos( $block_content, 'language-php' ) ) {
		return $block_content;
	}

	if ( preg_match( '/<code[^>]*>(.*?)<\/code>/is', $block_content, $matches ) ) {
		$raw_code    = wp_strip_all_tags( html_entity_decode( $matches[1], ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
		$highlighted = dnth_highlight_php_code( $raw_code );
		$replacement = '<pre class="dnth-php-highlight"><code>' . $highlighted . '</code></pre>';
		return '<div class="dnth-php-block-wrap">' . $replacement . '</div>';
	}

	return $block_content;
}
add_filter( 'render_block', 'dnth_highlight_gutenberg_php_block', 10, 2 );

/**
 * Enqueue syntax highlighting styles on the front-end.
 */
function dnth_enqueue_php_highlighter_styles() {
	if ( is_admin() ) {
		return;
	}

	$handle = 'dnth-php-highlighter';
	wp_register_style( $handle, false, array(), '1.0.0' );

	$css = '
		.dnth-php-block-wrap {
			margin: 20px 0;
			border-radius: 14px;
			overflow: hidden;
			border: 1px solid rgba(148, 163, 184, 0.22);
			background: #060b16;
		}
		pre.dnth-php-highlight {
			margin: 0;
			padding: 18px 20px;
			overflow-x: auto;
			background: #060b16;
			color: #e2e8f0;
			font-family: "JetBrains Mono", ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 13px;
			line-height: 1.7;
			tab-size: 4;
		}
		pre.dnth-php-highlight code {
			font-family: inherit;
			font-size: inherit;
			background: transparent;
			color: inherit;
			padding: 0;
		}
		.dnth-php-comment { color: #64748b; font-style: italic; }
		.dnth-php-keyword { color: #c084fc; font-weight: 600; }
		.dnth-php-func { color: #38bdf8; }
		.dnth-php-string { color: #34d399; }
		.dnth-php-var { color: #fbbf24; }
		.dnth-php-number { color: #f472b6; }
		.dnth-php-tag { color: #f87171; font-weight: 600; }
		.dnth-php-operator,
		.dnth-php-punct { color: #94a3b8; }
		.dnth-php-ident { color: #e2e8f0; }
	';

	wp_add_inline_style( $handle, $css );
	wp_enqueue_style( $handle );
}
add_action( 'wp_enqueue_scripts', 'dnth_enqueue_php_highlighter_styles' );
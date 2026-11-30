/**
 * Devnahian main frontend script.
 *
 * @package devnahian
 */

( function ( $ ) {
	'use strict';

	var THEME_KEY = 'dnth_theme_preference';

	function getPreferredTheme() {
		try {
			var saved = window.localStorage.getItem( THEME_KEY );
			if ( 'dark' === saved || 'light' === saved ) {
				return saved;
			}
		} catch ( e ) {}

		if ( window.matchMedia && window.matchMedia( '(prefers-color-scheme: dark)' ).matches ) {
			return 'dark';
		}

		return 'light';
	}

	function applyTheme( theme ) {
		var nextTheme = ( 'dark' === theme ) ? 'dark' : 'light';
		document.documentElement.setAttribute( 'data-dnth-theme', nextTheme );

		if ( document.body ) {
			document.body.setAttribute( 'data-dnth-theme', nextTheme );
		}

		try {
			window.localStorage.setItem( THEME_KEY, nextTheme );
		} catch ( e ) {}

		var toggleBtns = document.querySelectorAll( '.dnth-theme-toggle' );
		toggleBtns.forEach( function ( btn ) {
			btn.setAttribute( 'aria-pressed', 'dark' === nextTheme ? 'true' : 'false' );
			var labelEl = btn.querySelector( '.dnth-theme-label' );
			if ( labelEl ) {
				labelEl.textContent = ( 'dark' === nextTheme ) ? 'Light Mode' : 'Dark Mode';
			}
		} );
	}

	function initThemeToggle() {
		applyTheme( getPreferredTheme() );

		document.addEventListener( 'click', function ( event ) {
			var btn = event.target.closest( '.dnth-theme-toggle' );
			if ( ! btn ) {
				return;
			}
			var current = document.documentElement.getAttribute( 'data-dnth-theme' ) || 'light';
			applyTheme( 'dark' === current ? 'light' : 'dark' );
		} );
	}

	function initMobileDrawer() {
		var toggle = document.querySelector( '.dnth-mobile-toggle' );
		var drawer = document.querySelector( '.dnth-drawer' );
		var backdrop = document.querySelector( '.dnth-drawer-backdrop' );
		var closeBtn = document.querySelector( '#dnth-drawer-close, .dnth-drawer-close' );

		if ( ! drawer || ! backdrop ) {
			return;
		}

		function openDrawer() {
			window.requestAnimationFrame( function () {
				drawer.classList.add( 'dnth-open' );
				backdrop.classList.add( 'dnth-open' );
				document.body.classList.add( 'dnth-no-scroll' );
				if ( toggle ) {
					toggle.setAttribute( 'aria-expanded', 'true' );
				}
			} );
		}

		function closeDrawer() {
			window.requestAnimationFrame( function () {
				drawer.classList.remove( 'dnth-open' );
				backdrop.classList.remove( 'dnth-open' );
				document.body.classList.remove( 'dnth-no-scroll' );
				if ( toggle ) {
					toggle.setAttribute( 'aria-expanded', 'false' );
				}
			} );
		}

		if ( toggle ) {
			toggle.addEventListener( 'click', function () {
				if ( drawer.classList.contains( 'dnth-open' ) ) {
					closeDrawer();
				} else {
					openDrawer();
				}
			} );
		}

		if ( closeBtn ) {
			closeBtn.addEventListener( 'click', closeDrawer );
		}

		backdrop.addEventListener( 'click', closeDrawer );

		document.addEventListener( 'keydown', function ( event ) {
			if ( 'Escape' === event.key && drawer.classList.contains( 'dnth-open' ) ) {
				closeDrawer();
			}
		} );
	}

	function initHireModal() {
		var modal = document.querySelector( '#dnth-hire-modal, .dnth-hire-modal-backdrop' );
		if ( ! modal ) {
			return;
		}

		function openModal() {
			window.requestAnimationFrame( function () {
				modal.classList.add( 'dnth-open', 'is-open' );
				document.body.classList.add( 'dnth-no-scroll' );
			} );
		}

		function closeModal() {
			window.requestAnimationFrame( function () {
				modal.classList.remove( 'dnth-open', 'is-open' );
				document.body.classList.remove( 'dnth-no-scroll' );
			} );
		}

		document.addEventListener( 'click', function ( event ) {
			if ( event.target.closest( '.dnth-hire-trigger, [data-dnth-open-hire]' ) ) {
				event.preventDefault();
				openModal();
			} else if (
				event.target.closest( '#dnth-hire-modal-close, .dnth-hire-modal-close' ) ||
				event.target === modal
			) {
				closeModal();
			}
		} );

		document.addEventListener( 'keydown', function ( event ) {
			if ( 'Escape' === event.key && ( modal.classList.contains( 'dnth-open' ) || modal.classList.contains( 'is-open' ) ) ) {
				closeModal();
			}
		} );
	}

	function initScrollProgress() {
		var bar = document.querySelector( '.dnth-scroll-progress' );
		if ( ! bar ) {
			return;
		}

		var ticking = false;

		function renderProgress() {
			ticking = false;
			var docEl = document.documentElement;
			var scrollTop = window.scrollY || docEl.scrollTop || 0;
			var scrollHeight = docEl.scrollHeight - docEl.clientHeight;
			var pct = scrollHeight > 0 ? Math.min( 100, Math.max( 0, ( scrollTop / scrollHeight ) * 100 ) ) : 0;
			bar.style.width = pct + '%';
		}

		function scheduleProgress() {
			if ( ! ticking ) {
				ticking = true;
				window.requestAnimationFrame( renderProgress );
			}
		}

		window.addEventListener( 'scroll', scheduleProgress, { passive: true } );
		scheduleProgress();
	}

	function copyToClipboard( text, onSuccess ) {
		if ( ! text ) {
			return;
		}

		if ( navigator.clipboard && navigator.clipboard.writeText ) {
			navigator.clipboard.writeText( text ).then( function () {
				if ( typeof onSuccess === 'function' ) {
					onSuccess();
				}
			} ).catch( function () {} );
			return;
		}

		var temp = document.createElement( 'textarea' );
		temp.value = text;
		temp.setAttribute( 'readonly', '' );
		temp.style.position = 'fixed';
		temp.style.opacity = '0';
		document.body.appendChild( temp );
		temp.select();

		try {
			document.execCommand( 'copy' );
			if ( typeof onSuccess === 'function' ) {
				onSuccess();
			}
		} catch ( e ) {}

		document.body.removeChild( temp );
	}

	function initCopyButtons() {
		document.addEventListener( 'click', function ( event ) {
			var btn = event.target.closest( '[data-copy-value], [data-email], [data-dnth-email], #dnth-modal-copy-email, #dnth-copy-email' );
			if ( ! btn ) {
				return;
			}
			var val = btn.getAttribute( 'data-copy-value' ) ||
				btn.getAttribute( 'data-email' ) ||
				btn.getAttribute( 'data-dnth-email' ) || '';
			if ( ! val ) {
				return;
			}
			var original = btn.textContent;
			copyToClipboard( val, function () {
				btn.textContent = 'Copied';
				setTimeout( function () {
					btn.textContent = original;
				}, 1800 );
			} );
		} );
	}

	function initCodeCopyButtons() {
		var codeBlocks = document.querySelectorAll( 'pre > code, pre.wp-block-code' );
		if ( ! codeBlocks.length ) {
			return;
		}

		codeBlocks.forEach( function ( target ) {
			var pre = ( 'PRE' === target.tagName ) ? target : target.parentElement;
			if ( ! pre || pre.querySelector( '.dnth-code-copy-btn' ) ) {
				return;
			}

			var codeEl = ( 'CODE' === target.tagName ) ? target : pre.querySelector( 'code' );
			var sourceText = codeEl ? codeEl.textContent : pre.textContent;
			if ( ! sourceText || ! sourceText.trim() ) {
				return;
			}

			var btn = document.createElement( 'button' );
			btn.type = 'button';
			btn.className = 'dnth-code-copy-btn';
			btn.setAttribute( 'aria-label', 'Copy code snippet' );
			btn.textContent = 'Copy';

			btn.addEventListener( 'click', function () {
				var currentCode = codeEl ? codeEl.textContent : pre.textContent;
				copyToClipboard( currentCode, function () {
					btn.textContent = 'Copied';
					btn.classList.add( 'is-copied' );
					setTimeout( function () {
						btn.textContent = 'Copy';
						btn.classList.remove( 'is-copied' );
					}, 1800 );
				} );
			} );

			pre.appendChild( btn );
		} );
	}

	function initPostEngagement() {
		var engagementBlocks = document.querySelectorAll( '.dnth-post-engagement' );
		if ( ! engagementBlocks.length ) {
			return;
		}

		var ajaxUrl = ( window.dnthRatingAjax && window.dnthRatingAjax.ajaxUrl ) ? window.dnthRatingAjax.ajaxUrl : '';
		var thanksText = ( window.dnthRatingAjax && window.dnthRatingAjax.thanks ) ? window.dnthRatingAjax.thanks : 'Thanks for rating!';
		var updatedText = ( window.dnthRatingAjax && window.dnthRatingAjax.updated ) ? window.dnthRatingAjax.updated : 'Rating updated!';
		var copiedText = ( window.dnthRatingAjax && window.dnthRatingAjax.copied ) ? window.dnthRatingAjax.copied : 'Link copied!';

		engagementBlocks.forEach( function ( box ) {
			var postId = box.getAttribute( 'data-post-id' );
			var nonce = box.getAttribute( 'data-nonce' );
			var feedback = box.querySelector( '.dnth-rating-feedback' );
			var buttons = box.querySelectorAll( '.dnth-emoji-btn' );
			var storageKey = 'dnth_post_reaction_' + postId;
			var currentSelection = '';

			try {
				currentSelection = window.localStorage.getItem( storageKey ) || '';
			} catch ( e ) {}

			function renderPercentagesFromCounts( countsMap ) {
				var total = 0;
				buttons.forEach( function ( b ) {
					var k = b.getAttribute( 'data-reaction' );
					var val = ( countsMap && typeof countsMap[ k ] !== 'undefined' )
						? Math.max( 0, parseInt( countsMap[ k ], 10 ) || 0 )
						: Math.max( 0, parseInt( b.getAttribute( 'data-count' ) || '0', 10 ) || 0 );
					b.setAttribute( 'data-count', String( val ) );
					total += val;
				} );

				buttons.forEach( function ( b ) {
					var val = Math.max( 0, parseInt( b.getAttribute( 'data-count' ) || '0', 10 ) || 0 );
					var pct = total > 0 ? Math.round( ( val / total ) * 100 ) : 0;
					var countEl = b.querySelector( '.dnth-emoji-count' );
					if ( countEl ) {
						countEl.textContent = pct + '%';
					}
				} );
			}

			function highlightSelection( key ) {
				buttons.forEach( function ( btn ) {
					var active = btn.getAttribute( 'data-reaction' ) === key;
					btn.classList.toggle( 'is-selected', active );
					btn.setAttribute( 'aria-pressed', active ? 'true' : 'false' );
				} );
			}

			if ( currentSelection ) {
				highlightSelection( currentSelection );
			}

			buttons.forEach( function ( btn ) {
				btn.addEventListener( 'click', function () {
					var reaction = btn.getAttribute( 'data-reaction' );
					if ( ! reaction || reaction === currentSelection || ! ajaxUrl ) {
						return;
					}

					var previous = currentSelection;
					currentSelection = reaction;
					highlightSelection( reaction );

					var optimisticCounts = {};
					buttons.forEach( function ( b ) {
						var k = b.getAttribute( 'data-reaction' );
						var c = Math.max( 0, parseInt( b.getAttribute( 'data-count' ) || '0', 10 ) || 0 );
						if ( k === previous && c > 0 ) {
							c -= 1;
						}
						if ( k === reaction ) {
							c += 1;
						}
						optimisticCounts[ k ] = c;
					} );
					renderPercentagesFromCounts( optimisticCounts );

					try {
						window.localStorage.setItem( storageKey, reaction );
					} catch ( e ) {}

					var formData = new FormData();
					formData.append( 'action', 'dnth_rate_post' );
					formData.append( 'post_id', postId );
					formData.append( 'reaction', reaction );
					formData.append( 'previous', previous );
					formData.append( 'nonce', nonce );

					fetch( ajaxUrl, {
						method: 'POST',
						credentials: 'same-origin',
						body: formData
					} )
						.then( function ( res ) { return res.json(); } )
						.then( function ( data ) {
							if ( data && data.success && data.data && data.data.counts ) {
								renderPercentagesFromCounts( data.data.counts );
								if ( feedback ) {
									feedback.textContent = previous ? updatedText : thanksText;
								}
							}
						} )
						.catch( function () {} );
				} );
			} );

			var copyBtn = box.querySelector( '.dnth-copy-link-btn' );
			if ( copyBtn ) {
				copyBtn.addEventListener( 'click', function () {
					var url = copyBtn.getAttribute( 'data-url' ) || window.location.href;
					var labelEl = copyBtn.querySelector( '.dnth-copy-link-label' );
					var originalLabel = labelEl ? labelEl.textContent : 'Copy Link';

					copyToClipboard( url, function () {
						copyBtn.classList.add( 'is-copied' );
						if ( labelEl ) {
							labelEl.textContent = copiedText;
						}
						setTimeout( function () {
							copyBtn.classList.remove( 'is-copied' );
							if ( labelEl ) {
								labelEl.textContent = originalLabel;
							}
						}, 2000 );
					} );
				} );
			}
		} );
	}

	$( function () {
		initThemeToggle();
		initMobileDrawer();
		initHireModal();
		initScrollProgress();
		initCopyButtons();
		initCodeCopyButtons();
		initPostEngagement();
	} );
} )( jQuery );
/**
 * Devnahian Theme Main Frontend Script
 *
 * Handles:
 * 1. Scroll reading progress bar
 * 2. Light / Dark theme switcher
 * 3. Mobile slide-over drawer & Hire Me modal
 * 4. Active section highlighting
 * 5. Hero code snippet & email copy buttons
 * 6. Video tutorial lightbox modal
 * 7. Single post code block toolbar & copy button
 *
 * @package devnahian
 */
(function () {
	'use strict';

	document.addEventListener('DOMContentLoaded', function () {
		const headerI18n = window.dnthHeaderData || {};
		const footerI18n = window.dnthFooterData || {};
		const homeI18n   = window.dnthHomeData || {};
		const singleI18n = window.dnthSingleData || {};
		const mainI18n   = window.dnthMainData || {};

		const i18n = {
			copyLabel:      mainI18n.copyLabel || headerI18n.copyLabel || homeI18n.copyLabel || singleI18n.copyLabel || 'Copy',
			copiedLabel:    mainI18n.copiedLabel || headerI18n.copiedLabel || homeI18n.copiedLabel || 'Copied!',
			codeCopied:     mainI18n.codeCopied || singleI18n.copiedLabel || 'Copied',
			copyAriaLabel:  mainI18n.copyAriaLabel || singleI18n.copyAriaLabel || 'Copy code to clipboard',
			lightModeLabel: mainI18n.lightModeLabel || footerI18n.lightModeLabel || 'Light Mode',
			darkModeLabel:  mainI18n.darkModeLabel || footerI18n.darkModeLabel || 'Dark Mode',
		};

		/**
		 * Copy text to clipboard with execCommand fallback.
		 *
		 * @param {string}   text      Text to copy.
		 * @param {Function} onSuccess Callback when copied.
		 */
		function copyText(text, onSuccess) {
			if (!text) return;

			if (navigator.clipboard && navigator.clipboard.writeText) {
				navigator.clipboard.writeText(text).then(onSuccess).catch(function () {
					fallbackCopy(text, onSuccess);
				});
			} else {
				fallbackCopy(text, onSuccess);
			}
		}

		function fallbackCopy(text, onSuccess) {
			const textarea = document.createElement('textarea');
			textarea.value = text;
			textarea.setAttribute('readonly', '');
			textarea.style.position = 'fixed';
			textarea.style.opacity = '0';
			document.body.appendChild(textarea);
			textarea.select();

			try {
				document.execCommand('copy');
				if (typeof onSuccess === 'function') {
					onSuccess();
				}
			} catch (err) {
				// Ignore clipboard errors in restricted contexts.
			}

			document.body.removeChild(textarea);
		}

		/* ======================================================================
		   1. SCROLL PROGRESS BAR
		   ====================================================================== */
		const progressBar = document.getElementById('dnth-scroll-progress');
		if (progressBar) {
			window.addEventListener(
				'scroll',
				function () {
					const scrollTop = window.scrollY;
					const docHeight = document.documentElement.scrollHeight - window.innerHeight;
					const pct = docHeight > 0 ? Math.min(100, (scrollTop / docHeight) * 100) : 0;
					progressBar.style.width = pct + '%';
				},
				{ passive: true }
			);
		}

		/* ======================================================================
		   2. LIGHT / DARK THEME SWITCHER (DEFAULT: LIGHT)
		   ====================================================================== */
		const rootEl     = document.documentElement;
		const themeBtn   = document.getElementById('dnth-theme-toggle');
		const themeIcon  = document.getElementById('dnth-theme-icon');
		const themeLabel = document.getElementById('dnth-theme-label');

		function applyTheme(theme) {
			rootEl.setAttribute('data-dnth-theme', theme);
			if (!themeIcon || !themeLabel) return;

			if (theme === 'dark') {
				themeIcon.innerHTML = '&#9728;';
				themeLabel.textContent = i18n.lightModeLabel;
			} else {
				themeIcon.innerHTML = '&#9790;';
				themeLabel.textContent = i18n.darkModeLabel;
			}
		}

		const savedTheme = localStorage.getItem('dnth_theme_preference') || 'light';
		applyTheme(savedTheme);

		if (themeBtn) {
			themeBtn.addEventListener('click', function () {
				const current = rootEl.getAttribute('data-dnth-theme');
				const next = current === 'dark' ? 'light' : 'dark';
				applyTheme(next);
				localStorage.setItem('dnth_theme_preference', next);
			});
		}

		/* ======================================================================
		   3. MOBILE SLIDE-OVER DRAWER & HIRE ME MODAL
		   ====================================================================== */
		const drawer         = document.getElementById('dnth-drawer');
		const drawerBackdrop = document.getElementById('dnth-drawer-backdrop');
		const drawerCloseBtn = document.getElementById('dnth-drawer-close');
		const drawerOpenBtns = [
			document.getElementById('dnth-mobile-toggle'),
			document.getElementById('dnth-dock-menu-btn'),
		].filter(Boolean);

		const hireModal      = document.getElementById('dnth-hire-modal');
		const hireCloseBtn   = document.getElementById('dnth-hire-modal-close');
		const modalCopyEmail = document.getElementById('dnth-modal-copy-email');

		function syncBodyScrollLock() {
			const isDrawerOpen = drawer && drawer.classList.contains('dnth-open');
			const isHireOpen   = hireModal && hireModal.classList.contains('dnth-open');
			document.body.classList.toggle('dnth-no-scroll', Boolean(isDrawerOpen || isHireOpen));
		}

		function setDrawer(open) {
			if (!drawer || !drawerBackdrop) return;
			drawer.classList.toggle('dnth-open', open);
			drawerBackdrop.classList.toggle('dnth-open', open);
			drawerOpenBtns.forEach(function (btn) {
				btn.setAttribute('aria-expanded', String(open));
			});
			syncBodyScrollLock();
		}

		function openHireModal() {
			if (!hireModal) return;
			setDrawer(false);
			hireModal.classList.add('dnth-open');
			syncBodyScrollLock();
		}

		function closeHireModal() {
			if (!hireModal) return;
			hireModal.classList.remove('dnth-open');
			syncBodyScrollLock();
		}

		drawerOpenBtns.forEach(function (btn) {
			btn.addEventListener('click', function () {
				setDrawer(true);
			});
		});

		if (drawerCloseBtn) {
			drawerCloseBtn.addEventListener('click', function () {
				setDrawer(false);
			});
		}

		if (drawerBackdrop) {
			drawerBackdrop.addEventListener('click', function () {
				setDrawer(false);
			});
		}

		if (drawer) {
			drawer.querySelectorAll('a').forEach(function (link) {
				link.addEventListener('click', function () {
					setDrawer(false);
				});
			});
		}

		document.querySelectorAll('.dnth-hire-trigger').forEach(function (trigger) {
			trigger.addEventListener('click', function (e) {
				e.preventDefault();
				openHireModal();
			});
		});

		if (hireCloseBtn) {
			hireCloseBtn.addEventListener('click', closeHireModal);
		}

		if (hireModal) {
			hireModal.addEventListener('click', function (e) {
				if (e.target === hireModal) {
					closeHireModal();
				}
			});
		}

		if (modalCopyEmail) {
			modalCopyEmail.addEventListener('click', function () {
				const emailVal = modalCopyEmail.getAttribute('data-email');
				copyText(emailVal, function () {
					modalCopyEmail.textContent = i18n.copiedLabel;
					setTimeout(function () {
						modalCopyEmail.textContent = i18n.copyLabel;
					}, 1800);
				});
			});
		}

		/* ======================================================================
		   4. ACTIVE SECTION HIGHLIGHTING FOR NAV
		   ====================================================================== */
		const sections = document.querySelectorAll('section[id]');
		const navLinks = document.querySelectorAll('.dnth-nav-pills a, .dnth-dock-item[href]');

		if ('IntersectionObserver' in window && sections.length && navLinks.length) {
			const observer = new IntersectionObserver(
				function (entries) {
					entries.forEach(function (entry) {
						if (entry.isIntersecting) {
							const hash = '#' + entry.target.id;
							navLinks.forEach(function (link) {
								const href = link.getAttribute('href') || '';
								link.classList.toggle('dnth-active', href === hash || href.endsWith('/' + hash));
							});
						}
					});
				},
				{ rootMargin: '-35% 0px -55% 0px' }
			);

			sections.forEach(function (sec) {
				observer.observe(sec);
			});
		}

		/* ======================================================================
		   5. HOME HERO CODE SNIPPET & CTA EMAIL COPY
		   ====================================================================== */
		const snippetBtn = document.getElementById('dnth-copy-snippet');
		const snippetEl  = document.getElementById('dnth-code-snippet-text');

		if (snippetBtn && snippetEl) {
			snippetBtn.addEventListener('click', function () {
				copyText(snippetEl.innerText.trim(), function () {
					snippetBtn.textContent = i18n.copiedLabel;
					setTimeout(function () {
						snippetBtn.textContent = i18n.copyLabel;
					}, 1800);
				});
			});
		}

		const ctaCopyEmail = document.getElementById('dnth-copy-email');
		if (ctaCopyEmail) {
			ctaCopyEmail.addEventListener('click', function () {
				const email = ctaCopyEmail.getAttribute('data-dnth-email');
				copyText(email, function () {
					ctaCopyEmail.textContent = i18n.copiedLabel;
					setTimeout(function () {
						ctaCopyEmail.textContent = i18n.copyLabel;
					}, 2000);
				});
			});
		}

		/* ======================================================================
		   6. VIDEO TUTORIAL PREVIEW LIGHTBOX
		   ====================================================================== */
		const videoModal        = document.getElementById('dnth-video-modal');
		const videoModalHeading = document.getElementById('dnth-modal-heading');
		const videoWatchLink    = document.getElementById('dnth-modal-watch-link');
		const videoCloseBtn     = document.getElementById('dnth-modal-close');

		function closeVideoModal() {
			if (videoModal) {
				videoModal.classList.remove('dnth-open');
			}
		}

		document.querySelectorAll('.dnth-video-tile').forEach(function (tile) {
			tile.addEventListener('click', function () {
				if (videoModalHeading) {
					videoModalHeading.textContent = tile.getAttribute('data-dnth-title');
				}
				const vidUrl = tile.getAttribute('data-dnth-url');
				if (videoWatchLink && vidUrl) {
					videoWatchLink.href = vidUrl;
				}
				if (videoModal) {
					videoModal.classList.add('dnth-open');
				}
			});
		});

		if (videoCloseBtn) {
			videoCloseBtn.addEventListener('click', closeVideoModal);
		}

		if (videoModal) {
			videoModal.addEventListener('click', function (e) {
				if (e.target === videoModal) {
					closeVideoModal();
				}
			});
		}

		/* ======================================================================
		   7. SINGLE POST CODE BLOCK TOOLBAR & COPY BUTTON
		   ====================================================================== */
		const articleBody = document.querySelector('.dnth-article-body');
		if (articleBody) {
			const copySvg =
				'<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>';
			const checkSvg =
				'<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>';

			function detectLang(preEl, codeEl) {
				const cls = ((codeEl ? codeEl.className : '') + ' ' + preEl.className).toLowerCase();
				const match = cls.match(/(?:language-|lang-)([a-z0-9_-]+)/);
				if (match && match[1]) return match[1];

				const text = (codeEl ? codeEl.textContent : preEl.textContent) || '';
				if (/<\?php/.test(text)) return 'php';
				if (/\b(const|let|var|function|=>|document\.|window\.)\b/.test(text)) return 'js';
				if (/^\s*[.#a-zA-Z0-9_-]+\s*\{[^}]*\}/m.test(text) && !/;\s*$/.test(text.trim().split('\n')[0])) return 'css';
				if (/<\/?[a-z][\s\S]*>/i.test(text)) return 'html';
				return 'code';
			}

			articleBody.querySelectorAll('pre').forEach(function (pre) {
				if (pre.closest('.dnth-code-wrapper')) return;

				const codeEl    = pre.querySelector('code');
				const langLabel = detectLang(pre, codeEl);

				const wrapper = document.createElement('div');
				wrapper.className = 'dnth-code-wrapper';

				const toolbar = document.createElement('div');
				toolbar.className = 'dnth-code-toolbar';

				const meta = document.createElement('div');
				meta.className = 'dnth-code-meta';
				meta.innerHTML =
					'<span class="dnth-code-dots" aria-hidden="true">' +
						'<span style="background:#ef4444;"></span>' +
						'<span style="background:#f59e0b;"></span>' +
						'<span style="background:#10b981;"></span>' +
					'</span>' +
					'<span class="dnth-code-lang"></span>';
				meta.querySelector('.dnth-code-lang').textContent = langLabel;

				const copyBtn = document.createElement('button');
				copyBtn.type = 'button';
				copyBtn.className = 'dnth-code-copy-btn';
				copyBtn.setAttribute('aria-label', i18n.copyAriaLabel);
				copyBtn.innerHTML = copySvg + '<span>' + i18n.copyLabel + '</span>';

				copyBtn.addEventListener('click', function () {
					const rawCode = (codeEl ? codeEl.textContent : pre.textContent) || '';
					copyText(rawCode, function () {
						copyBtn.classList.add('dnth-copied');
						copyBtn.innerHTML = checkSvg + '<span>' + i18n.codeCopied + '</span>';
						setTimeout(function () {
							copyBtn.classList.remove('dnth-copied');
							copyBtn.innerHTML = copySvg + '<span>' + i18n.copyLabel + '</span>';
						}, 2000);
					});
				});

				toolbar.appendChild(meta);
				toolbar.appendChild(copyBtn);

				pre.parentNode.insertBefore(wrapper, pre);
				wrapper.appendChild(toolbar);
				wrapper.appendChild(pre);
			});
		}

		/* ======================================================================
		   8. GLOBAL ESCAPE KEY HANDLER
		   ====================================================================== */
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape') {
				closeHireModal();
				setDrawer(false);
				closeVideoModal();
			}
		});
	});
})();
<?php
/**
 * Template Name: Home
 *
 * @package devnahian
 */

get_header();
?>

<style>
	/* ==========================================================================
	   DNTH HOME PAGE STYLES (HERO, SERVICES, PLUGINS, HIRE CTA, COURSES, VIDEOS, FAQ, BLOG)
	   ========================================================================== */
	.dnth-mono {
		font-family: 'JetBrains Mono', monospace;
	}

	/* Hero Section */
	.dnth-hero {
		position: relative;
		background: var(--dnth-bg-surface, #ffffff);
		color: var(--dnth-text-heading, #0f172a);
		padding: 68px 0 80px;
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
		overflow: hidden;
	}

	.dnth-hero-grid-bg {
		position: absolute;
		inset: 0;
		background-image: linear-gradient(rgba(15, 23, 42, 0.045) 1px, transparent 1px),
			linear-gradient(90deg, rgba(15, 23, 42, 0.045) 1px, transparent 1px);
		background-size: 44px 44px;
		mask-image: radial-gradient(ellipse at center, black 45%, transparent 85%);
		-webkit-mask-image: radial-gradient(ellipse at center, black 45%, transparent 85%);
		pointer-events: none;
	}

	[data-dnth-theme="dark"] .dnth-hero-grid-bg {
		background-image: linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
			linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
	}

	.dnth-hero-inner {
		position: relative;
		z-index: 2;
		display: grid;
		grid-template-columns: 1.15fr 0.85fr;
		align-items: center;
		gap: 48px;
	}

	.dnth-status-badge {
		display: inline-flex;
		align-items: center;
		gap: 8px;
		padding: 6px 14px;
		border-radius: 999px;
		background: var(--dnth-primary-soft, #e0f2fe);
		border: 1px solid var(--dnth-primary-border, #bae6fd);
		color: var(--dnth-primary-dark, #0284c7);
		font-size: 12.5px;
		font-weight: 700;
		margin-bottom: 18px;
	}

	.dnth-status-dot {
		width: 7px;
		height: 7px;
		border-radius: 50%;
		background: var(--dnth-primary, #0ea5e9);
	}

	.dnth-hero-heading {
		font-size: clamp(32px, 5vw, 56px);
		font-weight: 800;
		line-height: 1.14;
		letter-spacing: -1.1px;
		margin: 0 0 18px;
	}

	.dnth-gradient-text {
		background: linear-gradient(95deg, #0284c7 0%, #4f46e5 55%, #9333ea 100%);
		-webkit-background-clip: text;
		-webkit-text-fill-color: transparent;
	}

	[data-dnth-theme="dark"] .dnth-gradient-text {
		background: linear-gradient(95deg, #38bdf8 0%, #818cf8 55%, #c084fc 100%);
		-webkit-background-clip: text;
		-webkit-text-fill-color: transparent;
	}

	.dnth-hero-sub {
		color: var(--dnth-text-body, #475569);
		font-size: clamp(15.5px, 2vw, 17px);
		line-height: 1.72;
		max-width: 550px;
		margin: 0 0 30px;
	}

	.dnth-hero-buttons {
		display: flex;
		flex-wrap: wrap;
		gap: 12px;
		margin-bottom: 36px;
	}

	.dnth-hero-metrics {
		display: grid;
		grid-template-columns: repeat(3, 1fr);
		gap: 16px;
		padding-top: 24px;
		border-top: 1px solid var(--dnth-border, #e2e8f0);
	}

	.dnth-metric-item strong {
		display: block;
		font-size: clamp(21px, 3vw, 26px);
		font-weight: 800;
		color: var(--dnth-text-heading, #0f172a);
		line-height: 1.2;
	}

	.dnth-metric-item span {
		font-size: 12.5px;
		color: var(--dnth-text-muted, #64748b);
	}

	/* Hero Right: Developer Card */
	.dnth-hero-showcase {
		background: var(--dnth-bg-subtle, #f1f5f9);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 28px;
		padding: 24px;
	}

	.dnth-mentor-header {
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 12px;
		padding-bottom: 18px;
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
		margin-bottom: 18px;
	}

	.dnth-mentor-id {
		display: flex;
		align-items: center;
		gap: 14px;
	}

	.dnth-mentor-avatar {
		width: 54px;
		height: 54px;
		border-radius: 15px;
		object-fit: cover;
		border: 2px solid var(--dnth-primary, #0ea5e9);
		flex-shrink: 0;
	}

	.dnth-mentor-meta h3 {
		font-size: 16.5px;
		font-weight: 700;
		color: var(--dnth-text-heading, #0f172a);
		margin: 0;
	}

	.dnth-mentor-meta p {
		font-size: 13px;
		color: var(--dnth-primary-dark, #0284c7);
		font-weight: 600;
		margin: 2px 0 0;
	}

	.dnth-verified-tag {
		font-family: 'JetBrains Mono', monospace;
		font-size: 11px;
		font-weight: 600;
		padding: 4px 9px;
		border-radius: 999px;
		background: rgba(16, 185, 129, 0.12);
		border: 1px solid rgba(16, 185, 129, 0.28);
		color: #059669;
	}

	.dnth-code-window {
		background: #0b1120;
		border: 1px solid rgba(255, 255, 255, 0.1);
		border-radius: 14px;
		padding: 15px 16px;
		margin-bottom: 16px;
		font-size: 12px;
		line-height: 1.75;
		color: #cbd5e1;
		overflow-x: auto;
	}

	.dnth-code-dots {
		display: flex;
		gap: 6px;
		margin-bottom: 10px;
	}

	.dnth-code-dots span {
		width: 9px;
		height: 9px;
		border-radius: 50%;
	}

	.dnth-c-keyword { color: #c084fc; }
	.dnth-c-fn { color: #38bdf8; }
	.dnth-c-str { color: #34d399; }
	.dnth-c-comment { color: #64748b; }

	.dnth-eco-pills {
		display: grid;
		grid-template-columns: repeat(2, 1fr);
		gap: 10px;
	}

	.dnth-eco-pill {
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 11px;
		padding: 11px 13px;
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 6px;
		font-size: 12.5px;
		font-weight: 600;
		color: var(--dnth-text-heading, #0f172a);
	}

	.dnth-eco-pill span:last-child {
		color: var(--dnth-primary-dark, #0284c7);
		font-family: 'JetBrains Mono', monospace;
		font-size: 11px;
	}

	/* Section Layout & Headers */
	.dnth-section {
		padding: 80px 0;
	}

	.dnth-section-head {
		max-width: 640px;
		margin: 0 auto 44px;
		text-align: center;
	}

	.dnth-eyebrow {
		display: inline-block;
		font-family: 'JetBrains Mono', monospace;
		font-size: 11.5px;
		font-weight: 600;
		text-transform: uppercase;
		letter-spacing: 1px;
		color: var(--dnth-primary-dark, #0284c7);
		background: var(--dnth-primary-soft, #e0f2fe);
		border: 1px solid var(--dnth-primary-border, #bae6fd);
		padding: 5px 12px;
		border-radius: 999px;
		margin-bottom: 12px;
	}

	.dnth-section-head h2 {
		font-size: clamp(26px, 3.6vw, 36px);
		font-weight: 800;
		letter-spacing: -0.7px;
		line-height: 1.22;
		margin: 0 0 10px;
	}

	.dnth-section-head p {
		color: var(--dnth-text-body, #475569);
		font-size: 15.5px;
		margin: 0;
	}

	/* What I Do Bento Grid */
	.dnth-bento-grid {
		display: grid;
		grid-template-columns: repeat(12, 1fr);
		gap: 20px;
	}

	.dnth-bento-card {
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 20px;
		padding: 28px;
		display: flex;
		flex-direction: column;
		justify-content: space-between;
		transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.25s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-bento-card:hover {
		transform: translateY(-4px);
		border-color: var(--dnth-primary, #0ea5e9);
	}

	.dnth-span-7 { grid-column: span 7; }
	.dnth-span-5 { grid-column: span 5; }

	.dnth-bento-icon {
		width: 46px;
		height: 46px;
		border-radius: 12px;
		display: inline-flex;
		align-items: center;
		justify-content: center;
		font-size: 20px;
		margin-bottom: 16px;
		border: 1px solid var(--dnth-border, #e2e8f0);
	}

	.dnth-bento-card h3 {
		font-size: 19.5px;
		font-weight: 800;
		margin: 0 0 8px;
		letter-spacing: -0.3px;
	}

	.dnth-bento-card p {
		color: var(--dnth-text-body, #475569);
		font-size: 14.5px;
		margin: 0 0 20px;
	}

	.dnth-tag-row {
		display: flex;
		flex-wrap: wrap;
		gap: 7px;
	}

	.dnth-tech-tag {
		font-family: 'JetBrains Mono', monospace;
		font-size: 11px;
		padding: 4px 10px;
		border-radius: 6px;
		background: var(--dnth-bg-subtle, #f1f5f9);
		border: 1px solid var(--dnth-border, #e2e8f0);
		color: var(--dnth-text-body, #475569);
	}

	/* Plugins Section */
	.dnth-surface-section {
		background: var(--dnth-bg-surface, #ffffff);
		border-top: 1px solid var(--dnth-border, #e2e8f0);
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
	}

	.dnth-plugins-grid {
		display: grid;
		grid-template-columns: repeat(3, 1fr);
		gap: 22px;
	}

	.dnth-plugin-card {
		background: var(--dnth-bg-page, #f8fafc);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 14px;
		padding: 24px;
		display: flex;
		flex-direction: column;
		justify-content: space-between;
		transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.25s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-plugin-card:hover {
		transform: translateY(-4px);
		border-color: var(--dnth-primary, #0ea5e9);
	}

	.dnth-plugin-top {
		display: flex;
		align-items: flex-start;
		justify-content: space-between;
		gap: 12px;
		margin-bottom: 14px;
	}

	.dnth-plugin-icon {
		width: 44px;
		height: 44px;
		border-radius: 11px;
		background: linear-gradient(135deg, #0ea5e9, #6366f1);
		color: #fff;
		font-weight: 800;
		font-size: 14px;
		display: flex;
		align-items: center;
		justify-content: center;
		flex-shrink: 0;
	}

	.dnth-plugin-version {
		font-family: 'JetBrains Mono', monospace;
		font-size: 11.5px;
		padding: 3px 9px;
		border-radius: 6px;
		background: rgba(16, 185, 129, 0.12);
		border: 1px solid rgba(16, 185, 129, 0.3);
		color: #059669;
		font-weight: 600;
	}

	.dnth-plugin-card h3 {
		font-size: 17px;
		font-weight: 700;
		margin: 0 0 8px;
	}

	.dnth-plugin-card p {
		font-size: 14px;
		color: var(--dnth-text-body, #475569);
		margin: 0 0 18px;
	}

	.dnth-plugin-stats {
		display: flex;
		align-items: center;
		justify-content: space-between;
		padding-top: 14px;
		border-top: 1px solid var(--dnth-border, #e2e8f0);
		font-size: 13px;
		color: var(--dnth-text-muted, #64748b);
		font-weight: 600;
	}

	/* Direct Hiring CTA Section */
	.dnth-hire-section {
		padding: 0 0 80px;
		background: var(--dnth-bg-surface, #ffffff);
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
	}

	.dnth-hire-card {
		background: var(--dnth-bg-page, #f8fafc);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 28px;
		padding: 36px;
		display: grid;
		grid-template-columns: 1.05fr 0.95fr;
		align-items: center;
		gap: 32px;
	}

	.dnth-hire-status {
		display: inline-flex;
		align-items: center;
		gap: 8px;
		font-size: 12px;
		font-weight: 700;
		color: #059669;
		background: rgba(16, 185, 129, 0.12);
		border: 1px solid rgba(16, 185, 129, 0.28);
		padding: 5px 12px;
		border-radius: 999px;
		margin-bottom: 14px;
	}

	.dnth-hire-status-dot {
		width: 7px;
		height: 7px;
		border-radius: 50%;
		background: #10b981;
	}

	.dnth-hire-copy h3 {
		font-size: clamp(23px, 3.2vw, 30px);
		font-weight: 800;
		letter-spacing: -0.6px;
		line-height: 1.22;
		color: var(--dnth-text-heading, #0f172a);
		margin: 0 0 12px;
	}

	.dnth-hire-copy p {
		font-size: 15px;
		color: var(--dnth-text-body, #475569);
		line-height: 1.7;
		margin: 0 0 22px;
		max-width: 520px;
	}

	.dnth-hire-actions {
		display: flex;
		flex-wrap: wrap;
		gap: 10px;
	}

	.dnth-hire-methods {
		display: grid;
		grid-template-columns: repeat(2, 1fr);
		gap: 12px;
	}

	.dnth-hire-item {
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 14px;
		padding: 14px 16px;
		display: flex;
		align-items: flex-start;
		justify-content: space-between;
		gap: 10px;
		text-decoration: none;
		color: inherit;
		transition: border-color 0.2s cubic-bezier(0.22, 1, 0.36, 1), transform 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	a.dnth-hire-item:hover {
		border-color: var(--dnth-primary, #0ea5e9);
		transform: translateY(-2px);
	}

	.dnth-hire-item-main {
		display: flex;
		align-items: flex-start;
		gap: 12px;
		min-width: 0;
		text-decoration: none;
		color: inherit;
	}

	.dnth-hire-icon {
		width: 38px;
		height: 38px;
		border-radius: 10px;
		background: var(--dnth-primary-soft, #e0f2fe);
		border: 1px solid var(--dnth-primary-border, #bae6fd);
		color: var(--dnth-primary-dark, #0284c7);
		display: inline-flex;
		align-items: center;
		justify-content: center;
		flex-shrink: 0;
	}

	.dnth-hire-item small {
		display: block;
		font-size: 11px;
		font-weight: 700;
		text-transform: uppercase;
		letter-spacing: 0.4px;
		color: var(--dnth-text-muted, #64748b);
	}

	.dnth-hire-item strong {
		display: block;
		font-size: 13.5px;
		font-weight: 700;
		color: var(--dnth-text-heading, #0f172a);
		word-break: break-word;
		margin-top: 2px;
	}

	.dnth-copy-btn {
		min-height: 30px;
		padding: 4px 9px;
		border-radius: 7px;
		background: var(--dnth-bg-subtle, #f1f5f9);
		border: 1px solid var(--dnth-border, #e2e8f0);
		color: var(--dnth-text-body, #475569);
		font-family: 'JetBrains Mono', monospace;
		font-size: 11px;
		font-weight: 600;
		cursor: pointer;
		flex-shrink: 0;
		transition: all 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-copy-btn:hover {
		border-color: var(--dnth-primary, #0ea5e9);
		color: var(--dnth-primary-dark, #0284c7);
	}

	/* Free Courses Section */
	.dnth-filter-bar {
		display: flex;
		justify-content: center;
		margin-bottom: 34px;
	}

	.dnth-tabs-scroll {
		max-width: 100%;
		overflow-x: auto;
		-webkit-overflow-scrolling: touch;
		scrollbar-width: none;
	}

	.dnth-tabs-scroll::-webkit-scrollbar {
		display: none;
	}

	.dnth-tabs-group {
		display: inline-flex;
		gap: 6px;
		background: var(--dnth-bg-surface, #ffffff);
		padding: 6px;
		border-radius: 12px;
		border: 1px solid var(--dnth-border, #e2e8f0);
		white-space: nowrap;
	}

	.dnth-tab-btn {
		min-height: 40px;
		padding: 8px 16px;
		border-radius: 9px;
		border: 1px solid transparent;
		background: transparent;
		color: var(--dnth-text-body, #475569);
		font-family: inherit;
		font-size: 13.5px;
		font-weight: 600;
		cursor: pointer;
		transition: all 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-tab-btn:hover {
		color: var(--dnth-text-heading, #0f172a);
		background: var(--dnth-bg-subtle, #f1f5f9);
	}

	.dnth-tab-btn.dnth-active {
		background: #0f172a;
		color: #fff;
	}

	[data-dnth-theme="dark"] .dnth-tab-btn.dnth-active {
		background: #0ea5e9;
		color: #fff;
	}

	.dnth-courses-grid {
		display: grid;
		grid-template-columns: repeat(3, 1fr);
		gap: 24px;
	}

	.dnth-course-card {
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 14px;
		overflow: hidden;
		display: flex;
		flex-direction: column;
		transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.25s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-course-card:hover {
		transform: translateY(-5px);
		border-color: var(--dnth-primary, #0ea5e9);
	}

	.dnth-course-card[hidden] {
		display: none;
	}

	.dnth-course-banner {
		position: relative;
		aspect-ratio: 16 / 9;
		padding: 18px;
		display: flex;
		flex-direction: column;
		justify-content: space-between;
		color: #fff;
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
		overflow: hidden;
	}

	.dnth-course-banner img {
		position: absolute;
		inset: 0;
		width: 100%;
		height: 100%;
		object-fit: cover;
		z-index: 0;
	}

	.dnth-course-banner::after {
		content: "";
		position: absolute;
		inset: 0;
		background: linear-gradient(180deg, rgba(5, 8, 17, 0.25) 0%, rgba(5, 8, 17, 0.78) 100%);
		z-index: 1;
	}

	.dnth-banner-top,
	.dnth-banner-headline {
		position: relative;
		z-index: 2;
	}

	.dnth-banner-top {
		display: flex;
		justify-content: space-between;
		align-items: center;
		gap: 8px;
	}

	.dnth-pill-free {
		background: rgba(5, 8, 17, 0.78);
		border: 1px solid rgba(255, 255, 255, 0.16);
		color: #38bdf8;
		font-size: 11px;
		font-weight: 800;
		padding: 4px 10px;
		border-radius: 6px;
		text-transform: uppercase;
		letter-spacing: 0.5px;
	}

	.dnth-pill-level {
		background: rgba(255, 255, 255, 0.16);
		color: #fff;
		font-size: 11px;
		font-weight: 600;
		padding: 4px 10px;
		border-radius: 6px;
	}

	.dnth-banner-headline {
		font-size: 16px;
		font-weight: 800;
		line-height: 1.32;
	}

	.dnth-course-content {
		padding: 18px 20px 20px;
		display: flex;
		flex-direction: column;
		flex: 1;
	}

	.dnth-course-meta-top {
		display: flex;
		align-items: center;
		justify-content: space-between;
		font-size: 12.5px;
		color: var(--dnth-text-muted, #64748b);
		margin-bottom: 8px;
	}

	.dnth-stars {
		color: #f59e0b;
		font-weight: 700;
	}

	.dnth-course-name {
		font-size: 16px;
		font-weight: 700;
		line-height: 1.4;
		color: var(--dnth-text-heading, #0f172a);
		margin: 0 0 8px;
	}

	.dnth-course-name a {
		color: inherit;
		text-decoration: none;
	}

	.dnth-course-summary {
		font-size: 13.5px;
		color: var(--dnth-text-body, #475569);
		margin: 0 0 16px;
	}

	.dnth-course-bottom {
		margin-top: auto;
		padding-top: 14px;
		border-top: 1px solid var(--dnth-border, #e2e8f0);
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 12px;
	}

	.dnth-author-chip {
		display: flex;
		align-items: center;
		gap: 8px;
		font-size: 12.5px;
		font-weight: 600;
		color: var(--dnth-text-body, #475569);
	}

	.dnth-author-chip img {
		width: 24px;
		height: 24px;
		border-radius: 50%;
	}

	.dnth-enroll-link {
		display: inline-flex;
		align-items: center;
		min-height: 36px;
		font-size: 13px;
		font-weight: 700;
		color: var(--dnth-primary-dark, #0284c7);
		text-decoration: none;
		padding: 6px 13px;
		border-radius: 8px;
		background: var(--dnth-primary-soft, #e0f2fe);
		border: 1px solid var(--dnth-primary-border, #bae6fd);
		transition: all 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-course-card:hover .dnth-enroll-link {
		background: #0ea5e9;
		border-color: #0ea5e9;
		color: #fff;
	}

	/* Video Tutorials Section */
	.dnth-dark-section {
		background: #090d16;
		color: #fff;
		border-top: 1px solid var(--dnth-border, #e2e8f0);
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
	}

	.dnth-dark-section .dnth-section-head h2 {
		color: #fff;
	}

	.dnth-dark-section .dnth-section-head p {
		color: #94a3b8;
	}

	.dnth-videos-grid {
		display: grid;
		grid-template-columns: repeat(3, 1fr);
		gap: 22px;
	}

	.dnth-video-tile {
		position: relative;
		aspect-ratio: 16 / 9;
		border-radius: 14px;
		overflow: hidden;
		padding: 18px;
		display: flex;
		flex-direction: column;
		justify-content: space-between;
		text-align: left;
		color: #fff;
		border: 1px solid rgba(255, 255, 255, 0.14);
		font-family: inherit;
		cursor: pointer;
		transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.25s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-video-tile:hover {
		transform: translateY(-5px);
		border-color: #38bdf8;
	}

	.dnth-video-tile::before {
		content: "";
		position: absolute;
		inset: 0;
		background: linear-gradient(180deg, rgba(5, 8, 17, 0.1) 0%, rgba(5, 8, 17, 0.88) 100%);
	}

	.dnth-vid-time {
		position: relative;
		z-index: 2;
		align-self: flex-end;
		font-family: 'JetBrains Mono', monospace;
		font-size: 11px;
		padding: 3px 8px;
		border-radius: 6px;
		background: rgba(5, 8, 17, 0.82);
		border: 1px solid rgba(255, 255, 255, 0.12);
	}

	.dnth-play-circle {
		position: absolute;
		top: 50%;
		left: 50%;
		transform: translate(-50%, -50%);
		z-index: 2;
		width: 52px;
		height: 52px;
		border-radius: 50%;
		background: rgba(255, 255, 255, 0.16);
		backdrop-filter: blur(8px);
		border: 1px solid rgba(255, 255, 255, 0.35);
		display: flex;
		align-items: center;
		justify-content: center;
		font-size: 16px;
		transition: all 0.25s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-video-tile:hover .dnth-play-circle {
		background: #ef4444;
		border-color: #ef4444;
		transform: translate(-50%, -50%) scale(1.08);
	}

	.dnth-vid-meta {
		position: relative;
		z-index: 2;
	}

	.dnth-vid-meta span {
		font-size: 11px;
		font-weight: 700;
		color: #38bdf8;
		text-transform: uppercase;
		letter-spacing: 0.5px;
	}

	.dnth-vid-meta strong {
		display: block;
		font-size: 15px;
		line-height: 1.35;
		margin-top: 2px;
	}

	/* FAQ Section */
	.dnth-faq-list {
		max-width: 780px;
		margin: 0 auto;
		display: flex;
		flex-direction: column;
		gap: 12px;
	}

	.dnth-faq-box {
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 14px;
	}

	.dnth-faq-box[open] {
		border-color: var(--dnth-primary, #0ea5e9);
	}

	.dnth-faq-box summary {
		list-style: none;
		min-height: 56px;
		padding: 18px 20px;
		font-size: 15.5px;
		font-weight: 700;
		cursor: pointer;
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 14px;
	}

	.dnth-faq-box summary::-webkit-details-marker {
		display: none;
	}

	.dnth-faq-plus {
		width: 30px;
		height: 30px;
		border-radius: 8px;
		background: var(--dnth-bg-subtle, #f1f5f9);
		border: 1px solid var(--dnth-border, #e2e8f0);
		color: var(--dnth-primary-dark, #0284c7);
		display: inline-flex;
		align-items: center;
		justify-content: center;
		font-weight: 700;
		flex-shrink: 0;
		transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-faq-box[open] .dnth-faq-plus {
		transform: rotate(45deg);
		background: var(--dnth-primary-soft, #e0f2fe);
		border-color: var(--dnth-primary-border, #bae6fd);
	}

	.dnth-faq-body {
		padding: 0 20px 18px;
		font-size: 14.5px;
		color: var(--dnth-text-body, #475569);
		line-height: 1.72;
	}

	/* Blog Section & CTA Banner */
	.dnth-blog-section {
		background: var(--dnth-bg-surface, #ffffff);
		border-top: 1px solid var(--dnth-border, #e2e8f0);
	}

	.dnth-blog-header-row {
		display: flex;
		align-items: flex-end;
		justify-content: space-between;
		flex-wrap: wrap;
		gap: 16px;
		margin-bottom: 36px;
	}

	.dnth-blog-header-copy {
		max-width: 580px;
	}

	.dnth-blog-header-copy h2 {
		font-size: clamp(26px, 3.6vw, 36px);
		font-weight: 800;
		letter-spacing: -0.7px;
		line-height: 1.22;
		margin: 0 0 8px;
	}

	.dnth-blog-header-copy p {
		color: var(--dnth-text-body, #475569);
		font-size: 15.5px;
		margin: 0;
	}

	.dnth-blog-grid {
		display: grid;
		grid-template-columns: repeat(3, 1fr);
		gap: 24px;
		margin-bottom: 64px;
	}

	.dnth-blog-card {
		background: var(--dnth-bg-page, #f8fafc);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 14px;
		overflow: hidden;
		display: flex;
		flex-direction: column;
		transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.25s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-blog-card:hover {
		transform: translateY(-5px);
		border-color: var(--dnth-primary, #0ea5e9);
	}

	.dnth-blog-cover {
		position: relative;
		aspect-ratio: 16 / 9;
		padding: 18px;
		display: flex;
		flex-direction: column;
		justify-content: space-between;
		color: #fff;
		text-decoration: none;
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
		overflow: hidden;
	}

	.dnth-blog-cover img {
		position: absolute;
		inset: 0;
		width: 100%;
		height: 100%;
		object-fit: cover;
		z-index: 0;
	}

	.dnth-blog-cover::after {
		content: "";
		position: absolute;
		inset: 0;
		background: linear-gradient(180deg, rgba(5, 8, 17, 0.18) 0%, rgba(5, 8, 17, 0.78) 100%);
		z-index: 1;
	}

	.dnth-blog-cat,
	.dnth-blog-cover-title {
		position: relative;
		z-index: 2;
	}

	.dnth-blog-cat {
		align-self: flex-start;
		font-family: 'JetBrains Mono', monospace;
		font-size: 11px;
		font-weight: 600;
		padding: 4px 10px;
		border-radius: 6px;
		background: rgba(5, 8, 17, 0.76);
		border: 1px solid rgba(255, 255, 255, 0.16);
		color: #38bdf8;
	}

	.dnth-blog-cover-title {
		font-size: 15.5px;
		font-weight: 800;
		line-height: 1.32;
	}

	.dnth-blog-body {
		padding: 20px;
		display: flex;
		flex-direction: column;
		flex: 1;
	}

	.dnth-blog-meta {
		display: flex;
		align-items: center;
		gap: 8px;
		font-size: 12px;
		font-weight: 600;
		color: var(--dnth-text-muted, #64748b);
		margin-bottom: 10px;
	}

	.dnth-blog-meta img {
		width: 22px;
		height: 22px;
		border-radius: 50%;
	}

	.dnth-blog-title {
		font-size: 17px;
		font-weight: 700;
		line-height: 1.4;
		color: var(--dnth-text-heading, #0f172a);
		margin: 0 0 10px;
	}

	.dnth-blog-title a {
		color: inherit;
		text-decoration: none;
		transition: color 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-blog-card:hover .dnth-blog-title a {
		color: var(--dnth-primary-dark, #0284c7);
	}

	.dnth-blog-excerpt {
		font-size: 14px;
		color: var(--dnth-text-body, #475569);
		margin: 0 0 18px;
	}

	.dnth-blog-foot {
		margin-top: auto;
		padding-top: 14px;
		border-top: 1px solid var(--dnth-border, #e2e8f0);
		display: flex;
		align-items: center;
		justify-content: space-between;
		font-size: 13px;
		font-weight: 700;
		color: var(--dnth-primary-dark, #0284c7);
		text-decoration: none;
	}

	.dnth-cta-banner {
		background: linear-gradient(135deg, #0b1120 0%, #1e1b4b 100%);
		border: 1px solid rgba(255, 255, 255, 0.14);
		border-radius: 28px;
		padding: 42px;
		color: #fff;
		display: flex;
		align-items: center;
		justify-content: space-between;
		flex-wrap: wrap;
		gap: 24px;
	}

	.dnth-cta-banner h3 {
		font-size: clamp(22px, 3vw, 30px);
		font-weight: 800;
		letter-spacing: -0.5px;
		margin: 0 0 8px;
	}

	.dnth-cta-banner p {
		color: #cbd5e1;
		font-size: 15px;
		max-width: 520px;
		margin: 0;
	}

	.dnth-cta-actions {
		display: flex;
		flex-wrap: wrap;
		gap: 12px;
	}

	/* Video Modal */
	.dnth-modal {
		position: fixed;
		inset: 0;
		background: rgba(5, 8, 17, 0.86);
		backdrop-filter: blur(8px);
		z-index: 220;
		display: none;
		align-items: center;
		justify-content: center;
		padding: 16px;
	}

	.dnth-modal.dnth-open {
		display: flex;
	}

	.dnth-modal-dialog {
		background: #0b1120;
		border: 1px solid rgba(255, 255, 255, 0.16);
		border-radius: 20px;
		width: 100%;
		max-width: 600px;
		padding: 20px;
		color: #fff;
	}

	.dnth-modal-top {
		display: flex;
		justify-content: space-between;
		align-items: center;
		gap: 12px;
		margin-bottom: 14px;
	}

	.dnth-modal-close {
		background: rgba(255, 255, 255, 0.08);
		border: 1px solid rgba(255, 255, 255, 0.14);
		color: #fff;
		width: 38px;
		height: 38px;
		border-radius: 9px;
		font-size: 20px;
		cursor: pointer;
		flex-shrink: 0;
	}

	.dnth-modal-player {
		aspect-ratio: 16 / 9;
		border-radius: 14px;
		background: linear-gradient(135deg, #0284c7, #312e81);
		border: 1px solid rgba(255, 255, 255, 0.14);
		display: flex;
		flex-direction: column;
		align-items: center;
		justify-content: center;
		text-align: center;
		padding: 20px;
		gap: 14px;
	}

	/* Responsive Breakpoints */
	@media (max-width: 1024px) {
		.dnth-hero-inner,
		.dnth-hire-card {
			grid-template-columns: 1fr;
			gap: 28px;
		}
		.dnth-span-7,
		.dnth-span-5 {
			grid-column: span 12;
		}
		.dnth-courses-grid,
		.dnth-plugins-grid,
		.dnth-videos-grid,
		.dnth-blog-grid {
			grid-template-columns: repeat(2, 1fr);
		}
	}

	@media (max-width: 768px) {
		.dnth-hero {
			padding: 44px 0 56px;
		}
		.dnth-section {
			padding: 58px 0;
		}
		.dnth-hire-section {
			padding-bottom: 58px;
		}
		.dnth-hire-card {
			padding: 24px 18px;
		}
		.dnth-cta-banner {
			padding: 28px 20px;
		}
	}

	@media (max-width: 600px) {
		.dnth-hero-buttons,
		.dnth-hire-actions {
			flex-direction: column;
		}
		.dnth-hero-buttons .dnth-btn,
		.dnth-hire-actions .dnth-btn {
			width: 100%;
		}
		.dnth-hire-methods,
		.dnth-eco-pills,
		.dnth-courses-grid,
		.dnth-plugins-grid,
		.dnth-videos-grid,
		.dnth-blog-grid {
			grid-template-columns: 1fr;
		}
		.dnth-cta-actions {
			width: 100%;
			flex-direction: column;
		}
		.dnth-cta-actions .dnth-btn {
			width: 100%;
		}
	}
</style>

<main id="primary" class="site-main">

	<!-- Hero Section -->
	<section id="dnth-home" class="dnth-hero">
		<div class="dnth-hero-grid-bg"></div>

		<div class="dnth-container dnth-hero-inner">
			<div>
				<div class="dnth-status-badge">
					<span class="dnth-status-dot"></span>
					<span><?php esc_html_e( 'WordPress & Full-Stack Web Developer', 'devnahian' ); ?></span>
				</div>

				<h1 class="dnth-hero-heading">
					<?php esc_html_e( 'I Build Fast', 'devnahian' ); ?> <span class="dnth-gradient-text"><?php esc_html_e( 'WordPress Sites, Plugins', 'devnahian' ); ?></span> &amp; <?php esc_html_e( 'Web Apps.', 'devnahian' ); ?>
				</h1>

				<p class="dnth-hero-sub">
					<?php esc_html_e( 'Hi, I’m Abdullah Nahian. I create custom WordPress themes, plugins, and clean websites for businesses—and share free, step-by-step courses to help new developers grow.', 'devnahian' ); ?>
				</p>

				<div class="dnth-hero-buttons">
					<a href="#dnth-hire-cta" class="dnth-btn dnth-btn-primary"><?php esc_html_e( 'Hire Me for a Project', 'devnahian' ); ?> &rarr;</a>
					<a href="#dnth-courses" class="dnth-btn dnth-btn-outline"><?php esc_html_e( 'Browse Free Courses', 'devnahian' ); ?></a>
				</div>

				<div class="dnth-hero-metrics">
					<div class="dnth-metric-item">
						<strong>15+</strong>
						<span><?php esc_html_e( 'WP Plugins', 'devnahian' ); ?></span>
					</div>
					<div class="dnth-metric-item">
						<strong>80+</strong>
						<span><?php esc_html_e( 'Sites Built', 'devnahian' ); ?></span>
					</div>
					<div class="dnth-metric-item">
						<strong>500+</strong>
						<span><?php esc_html_e( 'Students', 'devnahian' ); ?></span>
					</div>
				</div>
			</div>

			<!-- Right Developer Profile Card -->
			<aside class="dnth-hero-showcase" aria-label="<?php esc_attr_e( 'Developer Summary', 'devnahian' ); ?>">
				<div class="dnth-mentor-header">
					<div class="dnth-mentor-id">
						<img class="dnth-mentor-avatar" src="https://ui-avatars.com/api/?name=Abdullah+Nahian&size=200&background=0ea5e9&color=fff" alt="<?php esc_attr_e( 'Abdullah Nahian', 'devnahian' ); ?>">
						<div class="dnth-mentor-meta">
							<h3><?php esc_html_e( 'Abdullah Nahian', 'devnahian' ); ?></h3>
							<p><?php esc_html_e( 'WordPress & Full-Stack Developer', 'devnahian' ); ?></p>
						</div>
					</div>
					<span class="dnth-verified-tag">@nahian91</span>
				</div>

				<div class="dnth-code-window dnth-mono">
					<div class="dnth-code-dots">
						<span style="background:#ef4444;"></span>
						<span style="background:#f59e0b;"></span>
						<span style="background:#10b981;"></span>
					</div>
					<div><span class="dnth-c-comment">// Clean, fast &amp; secure WordPress code</span></div>
					<div><span class="dnth-c-keyword">add_action</span>( <span class="dnth-c-str">'init'</span>, <span class="dnth-c-keyword">function</span>() {</div>
					<div>&nbsp;&nbsp;<span class="dnth-c-fn">dnth_build_custom_website</span>();</div>
					<div>&nbsp;&nbsp;<span class="dnth-c-fn">dnth_create_wp_plugins</span>();</div>
					<div>} );</div>
				</div>

				<div class="dnth-eco-pills">
					<div class="dnth-eco-pill"><span><?php esc_html_e( 'Custom Plugins', 'devnahian' ); ?></span><span>WordPress</span></div>
					<div class="dnth-eco-pill"><span><?php esc_html_e( 'Custom Blocks', 'devnahian' ); ?></span><span>Gutenberg</span></div>
					<div class="dnth-eco-pill"><span><?php esc_html_e( 'Fast Websites', 'devnahian' ); ?></span><span>HTML/CSS</span></div>
					<div class="dnth-eco-pill"><span><?php esc_html_e( 'Online Stores', 'devnahian' ); ?></span><span>WooCommerce</span></div>
				</div>
			</aside>
		</div>
	</section>

	<!-- What I Do -->
	<section id="dnth-services" class="dnth-section">
		<div class="dnth-container">
			<div class="dnth-section-head">
				<span class="dnth-eyebrow"><?php esc_html_e( 'What I Do', 'devnahian' ); ?></span>
				<h2><?php esc_html_e( 'Simple, Reliable Web Development', 'devnahian' ); ?></h2>
				<p><?php esc_html_e( 'Whether you need a custom WordPress plugin, a fast business website, or an online store, I build things that are easy to manage.', 'devnahian' ); ?></p>
			</div>

			<div class="dnth-bento-grid">
				<div class="dnth-bento-card dnth-span-7">
					<div>
						<div class="dnth-bento-icon" style="background:#e0f2fe;color:#0284c7;">&#9881;</div>
						<h3><?php esc_html_e( 'Custom WordPress Plugins', 'devnahian' ); ?></h3>
						<p><?php esc_html_e( 'Need a feature that existing plugins don’t offer? I build lightweight, secure plugins tailored to your exact workflow—from booking forms and payment gateways to custom dashboards.', 'devnahian' ); ?></p>
					</div>
					<div class="dnth-tag-row">
						<span class="dnth-tech-tag">PHP &amp; MySQL</span>
						<span class="dnth-tech-tag">Payment Gateways</span>
						<span class="dnth-tech-tag">Custom Dashboards</span>
						<span class="dnth-tech-tag">Fast &amp; Secure</span>
					</div>
				</div>

				<div class="dnth-bento-card dnth-span-5">
					<div>
						<div class="dnth-bento-icon" style="background:#eef2ff;color:#4f46e5;">&#9638;</div>
						<h3><?php esc_html_e( 'Custom Gutenberg Blocks', 'devnahian' ); ?></h3>
						<p><?php esc_html_e( 'I turn complex layouts into simple drag-and-drop WordPress blocks so you can edit pages visually without touching code.', 'devnahian' ); ?></p>
					</div>
					<div class="dnth-tag-row">
						<span class="dnth-tech-tag">Block Editor</span>
						<span class="dnth-tech-tag">React</span>
						<span class="dnth-tech-tag">Easy Editing</span>
					</div>
				</div>

				<div class="dnth-bento-card dnth-span-5">
					<div>
						<div class="dnth-bento-icon" style="background:#fef3c7;color:#d97706;">&#9998;</div>
						<h3><?php esc_html_e( 'Elementor Websites & Widgets', 'devnahian' ); ?></h3>
						<p><?php esc_html_e( 'Clean, mobile-friendly websites built with Elementor, plus custom widgets whenever your design needs something special.', 'devnahian' ); ?></p>
					</div>
					<div class="dnth-tag-row">
						<span class="dnth-tech-tag">Elementor</span>
						<span class="dnth-tech-tag">Custom Widgets</span>
						<span class="dnth-tech-tag">Mobile Ready</span>
					</div>
				</div>

				<div class="dnth-bento-card dnth-span-7">
					<div>
						<div class="dnth-bento-icon" style="background:#dcfce7;color:#15803d;">&#128187;</div>
						<h3><?php esc_html_e( 'Business Websites & Online Stores', 'devnahian' ); ?></h3>
						<p><?php esc_html_e( 'Complete websites and WooCommerce stores built from scratch—fast loading, SEO-ready, and easy for your team to update every day.', 'devnahian' ); ?></p>
					</div>
					<div class="dnth-tag-row">
						<span class="dnth-tech-tag">Custom Themes</span>
						<span class="dnth-tech-tag">WooCommerce</span>
						<span class="dnth-tech-tag">Fast Loading</span>
						<span class="dnth-tech-tag">SEO Friendly</span>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Open-Source WordPress.org Plugins -->
	<section id="dnth-plugins" class="dnth-section dnth-surface-section" style="border-bottom:none;padding-bottom:44px;">
		<div class="dnth-container">
			<div class="dnth-section-head">
				<span class="dnth-eyebrow"><?php esc_html_e( 'Free Plugins', 'devnahian' ); ?></span>
				<h2><?php esc_html_e( 'My WordPress.org Plugins', 'devnahian' ); ?></h2>
				<p><?php esc_html_e( 'Free plugins I built and maintain on the official WordPress directory for site owners and developers.', 'devnahian' ); ?></p>
			</div>

			<div class="dnth-plugins-grid">
				<div class="dnth-plugin-card">
					<div>
						<div class="dnth-plugin-top">
							<div class="dnth-plugin-icon">EL</div>
							<span class="dnth-plugin-version">v1.4.0</span>
						</div>
						<h3><?php esc_html_e( 'Awesome Team Widgets for Elementor', 'devnahian' ); ?></h3>
						<p><?php esc_html_e( 'Display your team members in clean grids or sliders with photos, roles, and social links in minutes.', 'devnahian' ); ?></p>
					</div>
					<div class="dnth-plugin-stats">
						<span>&#9733; 5.0 Rating</span>
						<a href="https://profiles.wordpress.org/nahian91/" target="_blank" rel="noopener noreferrer" style="color:var(--dnth-primary-dark,#0284c7);"><?php esc_html_e( 'Download Free', 'devnahian' ); ?> &nearr;</a>
					</div>
				</div>

				<div class="dnth-plugin-card">
					<div>
						<div class="dnth-plugin-top">
							<div class="dnth-plugin-icon">SEO</div>
							<span class="dnth-plugin-version">v2.1.0</span>
						</div>
						<h3><?php esc_html_e( 'Clean Schema & Meta Toolkit', 'devnahian' ); ?></h3>
						<p><?php esc_html_e( 'Helps Google and social networks understand your pages better with automatic meta tags and clean schema.', 'devnahian' ); ?></p>
					</div>
					<div class="dnth-plugin-stats">
						<span>&#9733; 5.0 Rating</span>
						<a href="https://profiles.wordpress.org/nahian91/" target="_blank" rel="noopener noreferrer" style="color:var(--dnth-primary-dark,#0284c7);"><?php esc_html_e( 'Download Free', 'devnahian' ); ?> &nearr;</a>
					</div>
				</div>

				<div class="dnth-plugin-card">
					<div>
						<div class="dnth-plugin-top">
							<div class="dnth-plugin-icon">UI</div>
							<span class="dnth-plugin-version">v1.2.5</span>
						</div>
						<h3><?php esc_html_e( 'Post Views & Read-Time Insights', 'devnahian' ); ?></h3>
						<p><?php esc_html_e( 'See how many real visitors read your posts each day and how long they stay—without slowing down your site.', 'devnahian' ); ?></p>
					</div>
					<div class="dnth-plugin-stats">
						<span>&#9733; 5.0 Rating</span>
						<a href="https://profiles.wordpress.org/nahian91/" target="_blank" rel="noopener noreferrer" style="color:var(--dnth-primary-dark,#0284c7);"><?php esc_html_e( 'Download Free', 'devnahian' ); ?> &nearr;</a>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Hiring CTA Section -->
	<section id="dnth-hire-cta" class="dnth-hire-section" aria-labelledby="dnth-hire-heading">
		<div class="dnth-container">
			<div class="dnth-hire-card">
				<div class="dnth-hire-copy">
					<span class="dnth-hire-status">
						<span class="dnth-hire-status-dot" aria-hidden="true"></span>
						<?php esc_html_e( 'Available for Freelance & Agency Work', 'devnahian' ); ?>
					</span>
					<h3 id="dnth-hire-heading"><?php esc_html_e( 'Want a Custom WordPress Plugin or Website Built?', 'devnahian' ); ?></h3>
					<p>
						<?php esc_html_e( 'I help businesses and agencies build custom WordPress plugins, Gutenberg blocks, WooCommerce stores, and fast websites. Reach out by phone, email, or WhatsApp to discuss your project.', 'devnahian' ); ?>
					</p>
					<div class="dnth-hire-actions">
						<a href="tel:+8801686195607" class="dnth-btn dnth-btn-primary">
							<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
							<span><?php echo esc_html( 'Call +880 1686-195607' ); ?></span>
						</a>
						<a href="mailto:nahiansylhet@gmail.com" class="dnth-btn dnth-btn-outline">
							<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
							<span><?php esc_html_e( 'Email Me', 'devnahian' ); ?></span>
						</a>
						<a href="https://wa.me/8801686195607" target="_blank" rel="noopener noreferrer" class="dnth-btn dnth-btn-wa">
							<span><?php esc_html_e( 'WhatsApp', 'devnahian' ); ?></span>
						</a>
					</div>
				</div>

				<div class="dnth-hire-methods">
					<a href="tel:+8801686195607" class="dnth-hire-item">
						<div class="dnth-hire-item-main">
							<span class="dnth-hire-icon" aria-hidden="true">
								<svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
							</span>
							<div>
								<small><?php esc_html_e( 'Direct Phone', 'devnahian' ); ?></small>
								<strong><?php echo esc_html( '+880 1686-195607' ); ?></strong>
							</div>
						</div>
					</a>

					<div class="dnth-hire-item">
						<a href="mailto:nahiansylhet@gmail.com" class="dnth-hire-item-main">
							<span class="dnth-hire-icon" aria-hidden="true">
								<svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
							</span>
							<div>
								<small><?php esc_html_e( 'Email', 'devnahian' ); ?></small>
								<strong><?php echo esc_html( 'nahiansylhet@gmail.com' ); ?></strong>
							</div>
						</a>
						<button type="button" class="dnth-copy-btn" id="dnth-copy-email" data-dnth-email="nahiansylhet@gmail.com" aria-label="<?php esc_attr_e( 'Copy email address', 'devnahian' ); ?>"><?php esc_html_e( 'Copy', 'devnahian' ); ?></button>
					</div>

					<a href="https://wa.me/8801686195607" target="_blank" rel="noopener noreferrer" class="dnth-hire-item">
						<div class="dnth-hire-item-main">
							<span class="dnth-hire-icon" aria-hidden="true">
								<svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
							</span>
							<div>
								<small><?php esc_html_e( 'WhatsApp', 'devnahian' ); ?></small>
								<strong><?php echo esc_html( '+880 1686-195607' ); ?></strong>
							</div>
						</div>
					</a>

					<a href="https://profiles.wordpress.org/nahian91/" target="_blank" rel="noopener noreferrer" class="dnth-hire-item">
						<div class="dnth-hire-item-main">
							<span class="dnth-hire-icon" aria-hidden="true">
								<svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
							</span>
							<div>
								<small><?php esc_html_e( 'Location & WP.org', 'devnahian' ); ?></small>
								<strong><?php esc_html_e( 'Sylhet, BD • @nahian91', 'devnahian' ); ?></strong>
							</div>
						</div>
					</a>
				</div>
			</div>
		</div>
	</section>

	<!-- Courses Section (Dynamic Tutor LMS Query + Fallback Static Courses) -->
	<section id="dnth-courses" class="dnth-section">
		<div class="dnth-container">
			<div class="dnth-section-head">
				<span class="dnth-eyebrow"><?php esc_html_e( 'Featured Courses', 'devnahian' ); ?></span>
				<h2><?php esc_html_e( 'Gain Knowledge That Matters', 'devnahian' ); ?></h2>
				<p><?php esc_html_e( 'Practical video courses in Bangla and English—start from the basics and build real projects at your own pace.', 'devnahian' ); ?></p>
			</div>

			<?php
			$course_post_type = post_type_exists( 'courses' ) ? 'courses' : '';
			$courses_query    = null;

			if ( $course_post_type ) {
				$courses_query = new WP_Query(
					array(
						'post_type'           => $course_post_type,
						'post_status'         => 'publish',
						'posts_per_page'      => 9,
						'ignore_sticky_posts' => true,
						'no_found_rows'       => true,
					)
				);
			}
			?>

			<div class="dnth-filter-bar">
				<div class="dnth-tabs-scroll">
					<div class="dnth-tabs-group" role="tablist" aria-label="<?php esc_attr_e( 'Filter courses by topic', 'devnahian' ); ?>">
						<button type="button" class="dnth-tab-btn dnth-active" data-dnth-cat="all"><?php esc_html_e( 'All Courses', 'devnahian' ); ?></button>
						<button type="button" class="dnth-tab-btn" data-dnth-cat="wordpress"><?php esc_html_e( 'WordPress', 'devnahian' ); ?></button>
						<button type="button" class="dnth-tab-btn" data-dnth-cat="elementor"><?php esc_html_e( 'Elementor', 'devnahian' ); ?></button>
						<button type="button" class="dnth-tab-btn" data-dnth-cat="frontend"><?php esc_html_e( 'Web Design & PHP', 'devnahian' ); ?></button>
					</div>
				</div>
			</div>

			<div class="dnth-courses-grid" id="dnth-courses-grid">
				<?php if ( $courses_query && $courses_query->have_posts() ) : ?>
					<?php
					$gradients = array(
						'linear-gradient(135deg,#1e293b,#2563eb)',
						'linear-gradient(135deg,#090d16,#0284c7)',
						'linear-gradient(135deg,#0d9488,#0369a1)',
						'linear-gradient(135deg,#312e81,#7c3aed)',
						'linear-gradient(135deg,#be185d,#7e22ce)',
						'linear-gradient(135deg,#0f172a,#059669)',
					);
					$idx       = 0;

					while ( $courses_query->have_posts() ) :
						$courses_query->the_post();
						$course_id   = get_the_ID();
						$bg_gradient = $gradients[ $idx % count( $gradients ) ];
						$idx++;

						// Determine filter category from course-category taxonomy
						$cat_slug = 'wordpress';
						$terms    = get_the_terms( $course_id, 'course-category' );
						if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
							$slug_lower = strtolower( $terms[0]->slug );
							if ( strpos( $slug_lower, 'elementor' ) !== false ) {
								$cat_slug = 'elementor';
							} elseif ( strpos( $slug_lower, 'html' ) !== false || strpos( $slug_lower, 'php' ) !== false || strpos( $slug_lower, 'design' ) !== false ) {
								$cat_slug = 'frontend';
							}
						}

						$lesson_count = function_exists( 'tutor_utils' ) ? tutor_utils()->get_lesson_count_by_course( $course_id ) : 0;
						$course_level = get_post_meta( $course_id, '_tutor_course_level', true );
						$level_label  = $course_level ? ucfirst( str_replace( '_', ' ', $course_level ) ) : __( 'All Levels', 'devnahian' );
						?>
						<article class="dnth-course-card" data-dnth-cat="<?php echo esc_attr( $cat_slug ); ?>">
							<a href="<?php the_permalink(); ?>" class="dnth-course-banner" style="background:<?php echo esc_attr( $bg_gradient ); ?>;">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) ); ?>
								<?php endif; ?>
								<div class="dnth-banner-top">
									<span class="dnth-pill-free"><?php esc_html_e( 'Free', 'devnahian' ); ?></span>
									<span class="dnth-pill-level"><?php echo esc_html( $level_label ); ?></span>
								</div>
								<div class="dnth-banner-headline"><?php the_title(); ?></div>
							</a>
							<div class="dnth-course-content">
								<div class="dnth-course-meta-top">
									<span>
										<?php
										if ( $lesson_count > 0 ) {
											/* translators: %d: Number of lessons. */
											printf( esc_html__( '%d Lessons', 'devnahian' ), absint( $lesson_count ) );
										} else {
											esc_html_e( 'Self-Paced', 'devnahian' );
										}
										?>
									</span>
									<span class="dnth-stars">&#9733; 5.0</span>
								</div>
								<h3 class="dnth-course-name">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h3>
								<p class="dnth-course-summary"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 16, '...' ) ); ?></p>
								<div class="dnth-course-bottom">
									<div class="dnth-author-chip">
										<img src="https://ui-avatars.com/api/?name=AN&background=0ea5e9&color=fff" alt="">
										<span><?php echo esc_html( get_the_author() ); ?></span>
									</div>
									<a href="<?php the_permalink(); ?>" class="dnth-enroll-link"><?php esc_html_e( 'Join Free', 'devnahian' ); ?> &rarr;</a>
								</div>
							</div>
						</article>
					<?php endwhile; ?>
					<?php wp_reset_postdata(); ?>
				<?php else : ?>
					<!-- Static Fallback Course Cards -->
					<article class="dnth-course-card" data-dnth-cat="wordpress">
						<div class="dnth-course-banner" style="background:linear-gradient(135deg,#1e293b,#2563eb);">
							<div class="dnth-banner-top"><span class="dnth-pill-free">Free</span><span class="dnth-pill-level">All Levels</span></div>
							<div class="dnth-banner-headline">WordPress Theme Development in Bangla</div>
						</div>
						<div class="dnth-course-content">
							<div class="dnth-course-meta-top"><span>36 Lessons</span><span class="dnth-stars">&#9733; 5.0</span></div>
							<h3 class="dnth-course-name">WordPress Theme Development in Bangla</h3>
							<p class="dnth-course-summary">Turn any HTML template into a complete, dynamic WordPress theme from scratch.</p>
							<div class="dnth-course-bottom">
								<div class="dnth-author-chip"><img src="https://ui-avatars.com/api/?name=AN&background=0ea5e9&color=fff" alt=""><span>Abdullah Nahian</span></div>
								<a href="<?php echo esc_url( home_url( '/courses/' ) ); ?>" class="dnth-enroll-link">Join Free &rarr;</a>
							</div>
						</div>
					</article>

					<article class="dnth-course-card" data-dnth-cat="wordpress">
						<div class="dnth-course-banner" style="background:linear-gradient(135deg,#090d16,#0284c7);">
							<div class="dnth-banner-top"><span class="dnth-pill-free">Free</span><span class="dnth-pill-level">Intermediate</span></div>
							<div class="dnth-banner-headline">WordPress Plugin Development in Bangla</div>
						</div>
						<div class="dnth-course-content">
							<div class="dnth-course-meta-top"><span>28 Lessons</span><span class="dnth-stars">&#9733; 5.0</span></div>
							<h3 class="dnth-course-name">WordPress Plugin Development in Bangla</h3>
							<p class="dnth-course-summary">Learn how to create your own WordPress plugins with custom settings, shortcodes, and forms.</p>
							<div class="dnth-course-bottom">
								<div class="dnth-author-chip"><img src="https://ui-avatars.com/api/?name=AN&background=0ea5e9&color=fff" alt=""><span>Abdullah Nahian</span></div>
								<a href="<?php echo esc_url( home_url( '/courses/' ) ); ?>" class="dnth-enroll-link">Join Free &rarr;</a>
							</div>
						</div>
					</article>

					<article class="dnth-course-card" data-dnth-cat="wordpress">
						<div class="dnth-course-banner" style="background:linear-gradient(135deg,#0d9488,#0369a1);">
							<div class="dnth-banner-top"><span class="dnth-pill-free">Free</span><span class="dnth-pill-level">Intermediate</span></div>
							<div class="dnth-banner-headline">Gutenberg Block Development with React</div>
						</div>
						<div class="dnth-course-content">
							<div class="dnth-course-meta-top"><span>22 Lessons</span><span class="dnth-stars">&#9733; 5.0</span></div>
							<h3 class="dnth-course-name">Gutenberg Block Development with React</h3>
							<p class="dnth-course-summary">Build custom blocks for the modern WordPress editor step by step.</p>
							<div class="dnth-course-bottom">
								<div class="dnth-author-chip"><img src="https://ui-avatars.com/api/?name=AN&background=0ea5e9&color=fff" alt=""><span>Abdullah Nahian</span></div>
								<a href="<?php echo esc_url( home_url( '/courses/' ) ); ?>" class="dnth-enroll-link">Join Free &rarr;</a>
							</div>
						</div>
					</article>

					<article class="dnth-course-card" data-dnth-cat="wordpress">
						<div class="dnth-course-banner" style="background:linear-gradient(135deg,#312e81,#7c3aed);">
							<div class="dnth-banner-top"><span class="dnth-pill-free">Free</span><span class="dnth-pill-level">Intermediate</span></div>
							<div class="dnth-banner-headline">Mastering WooCommerce Theme Development</div>
						</div>
						<div class="dnth-course-content">
							<div class="dnth-course-meta-top"><span>24 Lessons</span><span class="dnth-stars">&#9733; 5.0</span></div>
							<h3 class="dnth-course-name">Mastering WooCommerce Theme Development</h3>
							<p class="dnth-course-summary">Customize shop pages, product cards, cart, and checkout for online stores.</p>
							<div class="dnth-course-bottom">
								<div class="dnth-author-chip"><img src="https://ui-avatars.com/api/?name=AN&background=0ea5e9&color=fff" alt=""><span>Abdullah Nahian</span></div>
								<a href="<?php echo esc_url( home_url( '/courses/' ) ); ?>" class="dnth-enroll-link">Join Free &rarr;</a>
							</div>
						</div>
					</article>

					<article class="dnth-course-card" data-dnth-cat="elementor">
						<div class="dnth-course-banner" style="background:linear-gradient(135deg,#be185d,#7e22ce);">
							<div class="dnth-banner-top"><span class="dnth-pill-free">Free</span><span class="dnth-pill-level">Beginner</span></div>
							<div class="dnth-banner-headline">Elementor Page Builder Complete Guide</div>
						</div>
						<div class="dnth-course-content">
							<div class="dnth-course-meta-top"><span>32 Lessons</span><span class="dnth-stars">&#9733; 5.0</span></div>
							<h3 class="dnth-course-name">Elementor Page Builder Complete Guide</h3>
							<p class="dnth-course-summary">Design responsive pages visually with Elementor—no coding required.</p>
							<div class="dnth-course-bottom">
								<div class="dnth-author-chip"><img src="https://ui-avatars.com/api/?name=AN&background=0ea5e9&color=fff" alt=""><span>Abdullah Nahian</span></div>
								<a href="<?php echo esc_url( home_url( '/courses/' ) ); ?>" class="dnth-enroll-link">Join Free &rarr;</a>
							</div>
						</div>
					</article>

					<article class="dnth-course-card" data-dnth-cat="elementor">
						<div class="dnth-course-banner" style="background:linear-gradient(135deg,#18181b,#b91c1c);">
							<div class="dnth-banner-top"><span class="dnth-pill-free">Free</span><span class="dnth-pill-level">Intermediate</span></div>
							<div class="dnth-banner-headline">Elementor Widget Development in Bangla</div>
						</div>
						<div class="dnth-course-content">
							<div class="dnth-course-meta-top"><span>19 Lessons</span><span class="dnth-stars">&#9733; 5.0</span></div>
							<h3 class="dnth-course-name">Elementor Widget Development in Bangla</h3>
							<p class="dnth-course-summary">Code your own custom Elementor widgets and build your own addon plugin.</p>
							<div class="dnth-course-bottom">
								<div class="dnth-author-chip"><img src="https://ui-avatars.com/api/?name=AN&background=0ea5e9&color=fff" alt=""><span>Abdullah Nahian</span></div>
								<a href="<?php echo esc_url( home_url( '/courses/' ) ); ?>" class="dnth-enroll-link">Join Free &rarr;</a>
							</div>
						</div>
					</article>

					<article class="dnth-course-card" data-dnth-cat="frontend">
						<div class="dnth-course-banner" style="background:linear-gradient(135deg,#0f172a,#334155);">
							<div class="dnth-banner-top"><span class="dnth-pill-free">Free</span><span class="dnth-pill-level">Beginner</span></div>
							<div class="dnth-banner-headline">Complete Website Design (HTML, CSS &amp; JS)</div>
						</div>
						<div class="dnth-course-content">
							<div class="dnth-course-meta-top"><span>40 Lessons</span><span class="dnth-stars">&#9733; 5.0</span></div>
							<h3 class="dnth-course-name">Complete Website Design (HTML, CSS &amp; JS)</h3>
							<p class="dnth-course-summary">Start your web development journey by building a complete multi-page website.</p>
							<div class="dnth-course-bottom">
								<div class="dnth-author-chip"><img src="https://ui-avatars.com/api/?name=AN&background=0ea5e9&color=fff" alt=""><span>Abdullah Nahian</span></div>
								<a href="<?php echo esc_url( home_url( '/courses/' ) ); ?>" class="dnth-enroll-link">Join Free &rarr;</a>
							</div>
						</div>
					</article>

					<article class="dnth-course-card" data-dnth-cat="frontend">
						<div class="dnth-course-banner" style="background:linear-gradient(135deg,#0f172a,#059669);">
							<div class="dnth-banner-top"><span class="dnth-pill-free">Free</span><span class="dnth-pill-level">Beginner</span></div>
							<div class="dnth-banner-headline">PHP &amp; MySQL with Real Projects</div>
						</div>
						<div class="dnth-course-content">
							<div class="dnth-course-meta-top"><span>30 Lessons</span><span class="dnth-stars">&#9733; 5.0</span></div>
							<h3 class="dnth-course-name">PHP &amp; MySQL with Real Projects</h3>
							<p class="dnth-course-summary">Understand backend programming, databases, and login systems through hands-on projects.</p>
							<div class="dnth-course-bottom">
								<div class="dnth-author-chip"><img src="https://ui-avatars.com/api/?name=AN&background=0ea5e9&color=fff" alt=""><span>Abdullah Nahian</span></div>
								<a href="<?php echo esc_url( home_url( '/courses/' ) ); ?>" class="dnth-enroll-link">Join Free &rarr;</a>
							</div>
						</div>
					</article>

					<article class="dnth-course-card" data-dnth-cat="wordpress">
						<div class="dnth-course-banner" style="background:linear-gradient(135deg,#020617,#1d4ed8);">
							<div class="dnth-banner-top"><span class="dnth-pill-free">Free</span><span class="dnth-pill-level">All Levels</span></div>
							<div class="dnth-banner-headline">Mastering Advanced Custom Fields (ACF)</div>
						</div>
						<div class="dnth-course-content">
							<div class="dnth-course-meta-top"><span>20 Lessons</span><span class="dnth-stars">&#9733; 5.0</span></div>
							<h3 class="dnth-course-name">Mastering Advanced Custom Fields (ACF)</h3>
							<p class="dnth-course-summary">Add custom fields, repeaters, and flexible content blocks to any WordPress site.</p>
							<div class="dnth-course-bottom">
								<div class="dnth-author-chip"><img src="https://ui-avatars.com/api/?name=AN&background=0ea5e9&color=fff" alt=""><span>Abdullah Nahian</span></div>
								<a href="<?php echo esc_url( home_url( '/courses/' ) ); ?>" class="dnth-enroll-link">Join Free &rarr;</a>
							</div>
						</div>
					</article>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<!-- Video Tutorials Section -->
	<section id="dnth-videos" class="dnth-section dnth-dark-section">
		<div class="dnth-container">
			<div class="dnth-section-head">
				<span class="dnth-eyebrow" style="background:rgba(56,189,248,0.14);border-color:rgba(56,189,248,0.3);color:#7dd3fc;"><?php esc_html_e( 'Video Tutorials', 'devnahian' ); ?></span>
				<h2><?php esc_html_e( 'Watch Full Website Builds on YouTube', 'devnahian' ); ?></h2>
				<p><?php esc_html_e( 'Follow along as I build complete websites from start to finish—tap any video to preview.', 'devnahian' ); ?></p>
			</div>

			<div class="dnth-videos-grid">
				<button type="button" class="dnth-video-tile" data-dnth-title="<?php esc_attr_e( 'Build a Modern Personal Portfolio Website', 'devnahian' ); ?>" style="background:linear-gradient(135deg,#0f172a,#0284c7);">
					<span class="dnth-vid-time">1:45:20</span>
					<span class="dnth-play-circle" aria-hidden="true">&#9654;</span>
					<div class="dnth-vid-meta">
						<span><?php esc_html_e( 'Portfolio Website', 'devnahian' ); ?></span>
						<strong><?php esc_html_e( 'Build a Modern Personal Portfolio Website', 'devnahian' ); ?></strong>
					</div>
				</button>

				<button type="button" class="dnth-video-tile" data-dnth-title="<?php esc_attr_e( 'Hospital & Doctor Appointment Website', 'devnahian' ); ?>" style="background:linear-gradient(135deg,#1e293b,#0d9488);">
					<span class="dnth-vid-time">2:10:15</span>
					<span class="dnth-play-circle" aria-hidden="true">&#9654;</span>
					<div class="dnth-vid-meta">
						<span><?php esc_html_e( 'Healthcare Website', 'devnahian' ); ?></span>
						<strong><?php esc_html_e( 'Hospital & Doctor Appointment Website', 'devnahian' ); ?></strong>
					</div>
				</button>

				<button type="button" class="dnth-video-tile" data-dnth-title="<?php esc_attr_e( 'Complete Online Store with WooCommerce', 'devnahian' ); ?>" style="background:linear-gradient(135deg,#312e81,#4f46e5);">
					<span class="dnth-vid-time">2:35:00</span>
					<span class="dnth-play-circle" aria-hidden="true">&#9654;</span>
					<div class="dnth-vid-meta">
						<span><?php esc_html_e( 'Online Store', 'devnahian' ); ?></span>
						<strong><?php esc_html_e( 'Complete Online Store with WooCommerce', 'devnahian' ); ?></strong>
					</div>
				</button>
			</div>
		</div>
	</section>

	<!-- FAQ Section -->
	<section id="dnth-faq" class="dnth-section">
		<div class="dnth-container">
			<div class="dnth-section-head">
				<span class="dnth-eyebrow"><?php esc_html_e( 'Questions & Answers', 'devnahian' ); ?></span>
				<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
				<p><?php esc_html_e( 'Quick answers about hiring me for a project or joining my free courses.', 'devnahian' ); ?></p>
			</div>

			<div class="dnth-faq-list">
				<details class="dnth-faq-box" open>
					<summary>
						<span><?php esc_html_e( 'Can I hire you to build a custom website or WordPress plugin?', 'devnahian' ); ?></span>
						<span class="dnth-faq-plus">+</span>
					</summary>
					<div class="dnth-faq-body">
						<?php esc_html_e( 'Yes! I work with businesses and agencies to build custom WordPress themes, plugins, Elementor widgets, and online stores. Send me your idea at', 'devnahian' ); ?> <strong>nahiansylhet@gmail.com</strong> <?php esc_html_e( 'or call', 'devnahian' ); ?> <strong>+880 1686-195607</strong>.
					</div>
				</details>

				<details class="dnth-faq-box">
					<summary>
						<span><?php esc_html_e( 'Are the courses really free?', 'devnahian' ); ?></span>
						<span class="dnth-faq-plus">+</span>
					</summary>
					<div class="dnth-faq-body">
						<?php esc_html_e( 'Yes, all listed courses are free to join. Simply click Join Free on any course, create your account, and start watching all lessons right away.', 'devnahian' ); ?>
					</div>
				</details>

				<details class="dnth-faq-box">
					<summary>
						<span><?php esc_html_e( 'Where can I get help if I get stuck while learning?', 'devnahian' ); ?></span>
						<span class="dnth-faq-plus">+</span>
					</summary>
					<div class="dnth-faq-body">
						<?php esc_html_e( 'You can join our Facebook Support Group or WhatsApp community to ask questions and get help from me and other fellow developers.', 'devnahian' ); ?>
					</div>
				</details>

				<details class="dnth-faq-box">
					<summary>
						<span><?php esc_html_e( 'Do I need prior coding experience for beginner courses?', 'devnahian' ); ?></span>
						<span class="dnth-faq-plus">+</span>
					</summary>
					<div class="dnth-faq-body">
						<?php esc_html_e( 'Not at all. Beginner courses start from the very first step and explain everything clearly with real examples.', 'devnahian' ); ?>
					</div>
				</details>
			</div>
		</div>
	</section>

	<!-- Blog Section & CTA Banner (Dynamic WP_Query for 3 Latest Posts) -->
	<section id="dnth-blog" class="dnth-section dnth-blog-section">
		<div class="dnth-container">
			<div class="dnth-blog-header-row">
				<div class="dnth-blog-header-copy">
					<span class="dnth-eyebrow"><?php esc_html_e( 'Latest Insights', 'devnahian' ); ?></span>
					<h2><?php esc_html_e( 'Explore Our Recent Blog Posts', 'devnahian' ); ?></h2>
					<p><?php esc_html_e( 'Stay updated with fresh insights, practical tips, and in-depth guides crafted to help you grow your skills and stay ahead in the digital world.', 'devnahian' ); ?></p>
				</div>
				<a href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ); ?>" class="dnth-btn dnth-btn-outline dnth-btn-sm"><?php esc_html_e( 'View All Posts', 'devnahian' ); ?> &rarr;</a>
			</div>

			<div class="dnth-blog-grid">
				<?php
				$args = array(
					'post_type'           => 'post',
					'post_status'         => 'publish',
					'posts_per_page'      => 3,
					'ignore_sticky_posts' => true,
					'no_found_rows'       => true,
				);

				$latest_posts_query = new WP_Query( $args );

				if ( $latest_posts_query->have_posts() ) :
					$blog_gradients = array(
						'linear-gradient(135deg,#0f172a,#0284c7)',
						'linear-gradient(135deg,#064e3b,#059669)',
						'linear-gradient(135deg,#312e81,#6366f1)',
					);
					$b_idx          = 0;

					while ( $latest_posts_query->have_posts() ) :
						$latest_posts_query->the_post();
						$author_id     = get_the_author_meta( 'ID' );
						$categories    = get_the_category();
						$primary_cat   = ! empty( $categories ) ? $categories[0]->name : __( 'Article', 'devnahian' );
						$cover_bg      = $blog_gradients[ $b_idx % count( $blog_gradients ) ];
						$b_idx++;
						?>
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'dnth-blog-card' ); ?>>
							<a href="<?php the_permalink(); ?>" class="dnth-blog-cover" style="background:<?php echo esc_attr( $cover_bg ); ?>;">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) ); ?>
								<?php endif; ?>
								<span class="dnth-blog-cat"><?php echo esc_html( $primary_cat ); ?></span>
								<div class="dnth-blog-cover-title"><?php the_title(); ?></div>
							</a>
							<div class="dnth-blog-body">
								<div class="dnth-blog-meta">
									<?php echo wp_kses_post( get_avatar( $author_id, 44 ) ); ?>
									<span><?php echo esc_html( get_the_author() ); ?></span>
									<span>&bull;</span>
									<span><?php echo esc_html( get_the_date() ); ?></span>
								</div>
								<h3 class="dnth-blog-title">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h3>
								<p class="dnth-blog-excerpt">
									<?php echo esc_html( wp_trim_words( get_the_excerpt(), 20, '...' ) ); ?>
								</p>
								<a href="<?php the_permalink(); ?>" class="dnth-blog-foot">
									<span><?php esc_html_e( 'Read Article', 'devnahian' ); ?></span>
									<span>&rarr;</span>
								</a>
							</div>
						</article>
						<?php
					endwhile;
				else :
					get_template_part( 'template-parts/content', 'none' );
				endif;

				wp_reset_postdata();
				?>
			</div>

			<div id="dnth-contact" class="dnth-cta-banner">
				<div>
					<h3><?php esc_html_e( 'Let’s Build Your Next Project Together', 'devnahian' ); ?></h3>
					<p><?php esc_html_e( 'Need a custom WordPress site, plugin, or want to join our developer community? Reach out anytime.', 'devnahian' ); ?></p>
				</div>
				<div class="dnth-cta-actions">
					<a href="mailto:nahiansylhet@gmail.com" class="dnth-btn dnth-btn-primary"><?php echo esc_html( 'Email nahiansylhet@gmail.com' ); ?></a>
					<a href="https://wa.me/8801686195607" target="_blank" rel="noopener noreferrer" class="dnth-btn dnth-btn-wa"><?php esc_html_e( 'Message on WhatsApp', 'devnahian' ); ?></a>
				</div>
			</div>
		</div>
	</section>

</main><!-- #main -->

<!-- Video Modal -->
<div class="dnth-modal" id="dnth-video-modal" role="dialog" aria-modal="true" aria-labelledby="dnth-modal-heading">
	<div class="dnth-modal-dialog">
		<div class="dnth-modal-top">
			<h3 id="dnth-modal-heading" style="font-size:17px;margin:0;"><?php esc_html_e( 'Video Tutorial', 'devnahian' ); ?></h3>
			<button type="button" class="dnth-modal-close" id="dnth-modal-close" aria-label="<?php esc_attr_e( 'Close modal', 'devnahian' ); ?>">&times;</button>
		</div>
		<div class="dnth-modal-player">
			<p style="font-size:15px;color:#e0f2fe;max-width:440px;margin:0;"><?php esc_html_e( 'Watch the full step-by-step video tutorial on YouTube.', 'devnahian' ); ?></p>
			<a href="https://www.youtube.com/@CodewithAbdullahNahian" target="_blank" rel="noopener noreferrer" class="dnth-btn dnth-btn-primary"><?php esc_html_e( 'Watch on YouTube', 'devnahian' ); ?> &nearr;</a>
		</div>
	</div>
</div>

<script>
	document.addEventListener('DOMContentLoaded', function () {
		// 1. One-Click Copy Email in Hiring CTA
		const dnthCopyBtn = document.getElementById('dnth-copy-email');
		if (dnthCopyBtn && navigator.clipboard) {
			dnthCopyBtn.addEventListener('click', function () {
				const email = dnthCopyBtn.getAttribute('data-dnth-email');
				navigator.clipboard.writeText(email).then(function () {
					dnthCopyBtn.textContent = '<?php echo esc_js( __( 'Copied!', 'devnahian' ) ); ?>';
					setTimeout(function () {
						dnthCopyBtn.textContent = '<?php echo esc_js( __( 'Copy', 'devnahian' ) ); ?>';
					}, 2000);
				});
			});
		}

		// 2. Course Topic Filter
		const dnthTabBtns = document.querySelectorAll('.dnth-tab-btn');
		const dnthCourseCards = document.querySelectorAll('.dnth-course-card');

		dnthTabBtns.forEach(function (btn) {
			btn.addEventListener('click', function () {
				dnthTabBtns.forEach(function (b) { b.classList.remove('dnth-active'); });
				btn.classList.add('dnth-active');
				const selected = btn.getAttribute('data-dnth-cat');

				dnthCourseCards.forEach(function (card) {
					const cat = card.getAttribute('data-dnth-cat');
					card.hidden = !(selected === 'all' || cat === selected);
				});
			});
		});

		// 3. Video Preview Lightbox
		const dnthModal = document.getElementById('dnth-video-modal');
		const dnthModalHeading = document.getElementById('dnth-modal-heading');
		const dnthCloseBtn = document.getElementById('dnth-modal-close');

		document.querySelectorAll('.dnth-video-tile').forEach(function (tile) {
			tile.addEventListener('click', function () {
				dnthModalHeading.textContent = tile.getAttribute('data-dnth-title');
				dnthModal.classList.add('dnth-open');
			});
		});

		function dnthCloseModal() {
			if (dnthModal) dnthModal.classList.remove('dnth-open');
		}

		if (dnthCloseBtn) dnthCloseBtn.addEventListener('click', dnthCloseModal);
		if (dnthModal) {
			dnthModal.addEventListener('click', function (e) {
				if (e.target === dnthModal) dnthCloseModal();
			});
		}
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && dnthModal && dnthModal.classList.contains('dnth-open')) {
				dnthCloseModal();
			}
		});
	});
</script>

<?php
get_footer();
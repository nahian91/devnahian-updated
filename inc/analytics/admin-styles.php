<?php
/**
 * Admin Dashboard Styles for Post Analytics
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'devnahian_render_analytics_admin_styles' ) ) {
	/**
	 * Output scoped CSS only on the Post Analytics admin screen.
	 */
	function devnahian_render_analytics_admin_styles() {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen || 'posts_page_devnahian-post-analytics' !== $screen->id ) {
			return;
		}
		?>
		<style>
			.dnth-analytics-wrap { max-width: 1280px; }
			.dnth-today-card {
				position: relative;
				background: radial-gradient(ellipse 80% 90% at 92% 15%, rgba(56, 189, 248, 0.24), transparent 60%), linear-gradient(135deg, #0f172a 0%, #1e293b 58%, #0c4a6e 100%);
				color: #f8fafc;
				border-radius: 18px;
				padding: 26px 32px;
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 24px;
				flex-wrap: wrap;
				box-shadow: 0 12px 28px rgba(15, 23, 42, 0.16);
				overflow: hidden;
				margin: 14px 0 22px;
			}
			.dnth-today-eyebrow {
				display: inline-flex;
				align-items: center;
				gap: 7px;
				padding: 4px 12px;
				border-radius: 999px;
				background: rgba(56, 189, 248, 0.18);
				border: 1px solid rgba(56, 189, 248, 0.4);
				color: #7dd3fc;
				font-size: 12px;
				font-weight: 700;
				margin-bottom: 10px;
			}
			.dnth-today-eyebrow-dot { width: 7px; height: 7px; border-radius: 999px; background: #38bdf8; }
			.dnth-today-copy h2 { margin: 0 0 6px; font-size: 21px; font-weight: 800; color: #ffffff; }
			.dnth-today-copy p { margin: 0; font-size: 13.5px; color: #cbd5e1; }
			.dnth-today-stat {
				background: rgba(255, 255, 255, 0.08);
				border: 1px solid rgba(255, 255, 255, 0.15);
				border-radius: 14px;
				padding: 18px 26px;
				min-width: 190px;
				text-align: right;
			}
			.dnth-today-stat strong { display: block; font-size: 38px; font-weight: 800; line-height: 1.05; color: #38bdf8; letter-spacing: -0.6px; }
			.dnth-today-stat span { display: block; margin-top: 6px; font-size: 12.5px; color: #e2e8f0; font-weight: 600; }
			.dnth-analytics-topbar { display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin: 0 0 18px; }
			.dnth-analytics-topbar h1 { margin: 0 0 4px; font-size: 22px; font-weight: 800; color: #0f172a; letter-spacing: -0.3px; }

			/* Milestones */
			.dnth-milestone-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(210px, 1fr)); gap: 16px; }
			.dnth-milestone-card {
				position: relative;
				background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
				border: 1px solid #e2e8f0;
				border-radius: 16px;
				padding: 18px 18px 16px;
				box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
				display: flex;
				flex-direction: column;
				justify-content: space-between;
				gap: 12px;
				overflow: hidden;
				transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
			}
			.dnth-milestone-card:hover { transform: translateY(-2px); border-color: #93c5fd; box-shadow: 0 10px 22px rgba(15, 23, 42, 0.08); }
			.dnth-milestone-card::before { content: ""; position: absolute; top: 0; left: 0; right: 0; height: 4px; background: linear-gradient(90deg, #0ea5e9 0%, #3b82f6 100%); }
			.dnth-milestone-card.is-zero::before { background: linear-gradient(90deg, #ef4444 0%, #f97316 100%); }
			.dnth-milestone-card.is-mid::before { background: linear-gradient(90deg, #6366f1 0%, #8b5cf6 100%); }
			.dnth-milestone-card.is-high::before { background: linear-gradient(90deg, #10b981 0%, #059669 100%); }
			.dnth-milestone-head { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
			.dnth-milestone-tier { display: inline-flex; align-items: center; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 800; letter-spacing: 0.3px; background: #e0f2fe; color: #0369a1; }
			.dnth-milestone-card.is-zero .dnth-milestone-tier { background: #fee2e2; color: #b91c1c; }
			.dnth-milestone-card.is-mid .dnth-milestone-tier { background: #eef2ff; color: #4338ca; }
			.dnth-milestone-card.is-high .dnth-milestone-tier { background: #dcfce7; color: #15803d; }
			.dnth-milestone-pct { display: inline-flex; align-items: center; padding: 3px 9px; border-radius: 999px; font-size: 12px; font-weight: 700; background: #f1f5f9; color: #0f172a; border: 1px solid #e2e8f0; }
			.dnth-milestone-body { display: flex; align-items: baseline; justify-content: space-between; gap: 8px; flex-wrap: wrap; }
			.dnth-milestone-count-group { display: inline-flex; align-items: baseline; gap: 6px; }
			.dnth-milestone-number { font-size: 34px; font-weight: 800; line-height: 1; color: #0f172a; letter-spacing: -0.8px; }
			.dnth-milestone-of { font-size: 13px; font-weight: 600; color: #64748b; }
			.dnth-milestone-gain-badge { display: inline-flex; align-items: center; gap: 3px; padding: 3px 9px; border-radius: 999px; font-size: 11.5px; font-weight: 800; background: #dcfce7; color: #15803d; border: 1px solid #86efac; }
			.dnth-milestone-gain-badge.is-zero-drop { background: #e0f2fe; color: #0369a1; border-color: #7dd3fc; }
			.dnth-milestone-progress-wrap { display: flex; flex-direction: column; gap: 6px; }
			.dnth-milestone-track { width: 100%; height: 7px; border-radius: 999px; background: #e2e8f0; overflow: hidden; }
			.dnth-milestone-fill { height: 100%; border-radius: 999px; background: linear-gradient(90deg, #0ea5e9 0%, #3b82f6 100%); }
			.dnth-milestone-card.is-zero .dnth-milestone-fill { background: linear-gradient(90deg, #ef4444 0%, #f97316 100%); }
			.dnth-milestone-card.is-mid .dnth-milestone-fill { background: linear-gradient(90deg, #6366f1 0%, #8b5cf6 100%); }
			.dnth-milestone-card.is-high .dnth-milestone-fill { background: linear-gradient(90deg, #10b981 0%, #059669 100%); }
			.dnth-milestone-caption { font-size: 12px; color: #64748b; font-weight: 500; }

			/* Today Top 20 Cards */
			.dnth-today20-section { margin-top: 28px; padding-top: 24px; border-top: 1px solid #e2e8f0; }
			.dnth-today20-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-bottom: 18px; }
			.dnth-today20-header h3 { margin: 0 0 4px; font-size: 18px; font-weight: 800; color: #0f172a; }
			.dnth-today20-header p { margin: 0; font-size: 13px; color: #64748b; }
			.dnth-today20-pill { display: inline-flex; align-items: center; padding: 5px 13px; border-radius: 999px; font-size: 12px; font-weight: 800; background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; }
			.dnth-today20-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(265px, 1fr)); gap: 16px; }
			.dnth-today20-card { position: relative; background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%); border: 1px solid #e2e8f0; border-radius: 16px; padding: 16px 18px; display: flex; flex-direction: column; justify-content: space-between; gap: 12px; box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04); }
			.dnth-today20-card.is-podium { border-color: #bae6fd; background: linear-gradient(180deg, #f0f9ff 0%, #ffffff 100%); }
			.dnth-today20-card-top { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
			.dnth-today20-rank { display: inline-flex; align-items: center; justify-content: center; padding: 3px 10px; border-radius: 8px; font-size: 12px; font-weight: 800; background: #f1f5f9; color: #334155; }
			.dnth-today20-rank.is-podium { background: #0f172a; color: #38bdf8; }
			.dnth-today20-today-badge { display: inline-flex; align-items: baseline; gap: 4px; padding: 4px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 800; background: #dcfce7; color: #15803d; border: 1px solid #86efac; }
			.dnth-today20-today-badge strong { font-size: 14px; }
			.dnth-today20-rank-row { display: flex; align-items: center; justify-content: space-between; gap: 8px; flex-wrap: wrap; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 7px 10px; }
			.dnth-today20-overall { font-size: 12px; font-weight: 700; color: #0f172a; }
			.dnth-rank-sign { display: inline-flex; align-items: center; gap: 4px; padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: 800; }
			.dnth-rank-sign.is-up { background: #dcfce7; color: #15803d; border: 1px solid #86efac; }
			.dnth-rank-sign.is-down { background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; }
			.dnth-rank-sign.is-new { background: #e0f2fe; color: #0369a1; border: 1px solid #7dd3fc; }
			.dnth-rank-sign.is-flat { background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; }
			.dnth-today20-title { margin: 0; font-size: 14.5px; font-weight: 700; line-height: 1.42; color: #0f172a; }
			.dnth-today20-title a { color: #0f172a; text-decoration: none; }
			.dnth-today20-title a:hover { color: #0284c7; }
			.dnth-today20-meta { display: flex; align-items: center; justify-content: space-between; gap: 8px; font-size: 12px; color: #64748b; font-weight: 600; }
			.dnth-today20-score { display: inline-flex; align-items: center; padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: 800; }
			.dnth-today20-score.is-good { background: #dcfce7; color: #15803d; }
			.dnth-today20-score.is-mid { background: #e0f2fe; color: #0369a1; }
			.dnth-today20-score.is-low { background: #fef3c7; color: #92400e; }
			.dnth-today20-actions { display: flex; align-items: center; justify-content: space-between; gap: 8px; padding-top: 10px; border-top: 1px solid #f1f5f9; }
			.dnth-today20-link { font-size: 12px; font-weight: 700; color: #0284c7; text-decoration: none; }
			.dnth-today20-link.is-ghost { color: #475569; }
			.dnth-today20-empty { background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 14px; padding: 22px; text-align: center; font-size: 13.5px; color: #64748b; }

			/* Main Tabs Section */
			.dnth-top-section { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 18px; padding: 24px 26px; box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04); }
			.dnth-top-tabs-row { display: flex; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap; padding-bottom: 18px; margin-bottom: 22px; border-bottom: 1px solid #e2e8f0; }
			.dnth-top-tabs { display: flex; flex-wrap: wrap; gap: 10px; }
			.dnth-top-tab-btn { display: inline-flex; align-items: center; padding: 9px 18px; border-radius: 999px; font-size: 13.5px; font-weight: 700; text-decoration: none; border: 1px solid #cbd5e1; color: #334155; background: #f8fafc; transition: all 0.15s ease; }
			.dnth-top-tab-btn:hover { border-color: #0284c7; color: #0284c7; }
			.dnth-top-tab-btn.is-active { background: #0f172a; color: #ffffff; border-color: #0f172a; }
			.dnth-top-compare-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

			/* Toolbars, Filters, Trending List, Pagination & 30-Day Styles */
			.dnth-lb-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-bottom: 14px; }
			.dnth-lb-quick-filters { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
			.dnth-lb-filter-chip { display: inline-flex; align-items: center; gap: 6px; padding: 6px 13px; border-radius: 999px; font-size: 12.5px; font-weight: 700; text-decoration: none; border: 1px solid #cbd5e1; background: #f8fafc; color: #334155; }
			.dnth-lb-filter-chip.is-active { background: #0284c7; border-color: #0284c7; color: #ffffff; }
			.dnth-lb-filter-chip.is-stale.is-active { background: #dc2626; border-color: #dc2626; color: #ffffff; }
			.dnth-lb-filter-bar { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 10px 14px; margin-bottom: 16px; }
			.dnth-lb-range-pills { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
			.dnth-lb-range-pill { display: inline-flex; align-items: center; padding: 5px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; text-decoration: none; border: 1px solid #cbd5e1; background: #ffffff; color: #334155; }
			.dnth-lb-range-pill.is-active { background: #0f172a; border-color: #0f172a; color: #ffffff; }
			.dnth-lb-cat-form { display: inline-flex; align-items: center; gap: 8px; flex-wrap: wrap; }
			.dnth-lb-cat-select { height: 32px; padding: 0 10px; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; color: #0f172a; font-size: 12.5px; font-weight: 600; }
			.dnth-lb-search-input { height: 32px; min-width: 210px; padding: 0 11px; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; color: #0f172a; font-size: 12.5px; }
			.dnth-lb-search-btn { height: 32px !important; line-height: 30px !important; padding: 0 12px !important; border-radius: 8px !important; font-weight: 700 !important; font-size: 12.5px !important; }
			.dnth-lb-clear-btn { font-size: 12px; font-weight: 700; color: #dc2626; text-decoration: none; padding: 4px 6px; }
			.dnth-trend-list-card { background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%); border: 1px solid #e2e8f0; border-radius: 16px; padding: 18px 22px; margin-bottom: 20px; }
			.dnth-trend-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; padding-bottom: 12px; margin-bottom: 12px; border-bottom: 1px solid #e2e8f0; }
			.dnth-trend-header h3 { margin: 0 0 3px; font-size: 16px; font-weight: 800; color: #0f172a; }
			.dnth-trend-header p { margin: 0; font-size: 12.5px; color: #64748b; }
			.dnth-trend-pill { display: inline-flex; align-items: center; padding: 4px 12px; border-radius: 999px; font-size: 11.5px; font-weight: 800; background: #e0f2fe; color: #0369a1; }
			.dnth-trend-list { list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 8px; }
			.dnth-trend-item { display: flex; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 10px 14px; }
			.dnth-trend-item-left { display: flex; align-items: center; gap: 12px; min-width: 240px; flex: 1; }
			.dnth-trend-rank { display: inline-flex; align-items: center; justify-content: center; min-width: 34px; height: 28px; padding: 0 8px; border-radius: 8px; font-size: 12px; font-weight: 800; background: #f1f5f9; color: #334155; }
			.dnth-trend-rank.is-top3 { background: #0f172a; color: #38bdf8; }
			.dnth-trend-item-info { display: flex; flex-direction: column; gap: 2px; }
			.dnth-trend-item-title { font-size: 13.5px; font-weight: 700; color: #0f172a; text-decoration: none; }
			.dnth-trend-item-links { display: inline-flex; align-items: center; gap: 6px; font-size: 11.5px; color: #64748b; }
			.dnth-trend-item-links a { color: #64748b; text-decoration: none; }
			.dnth-trend-item-right { display: inline-flex; align-items: center; gap: 10px; flex-wrap: wrap; }
			.dnth-trend-delta { display: inline-flex; align-items: center; padding: 3px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 700; }
			.dnth-trend-delta.is-up { background: #dcfce7; color: #15803d; }
			.dnth-trend-delta.is-down { background: #fee2e2; color: #b91c1c; }
			.dnth-trend-delta.is-flat { background: #f1f5f9; color: #475569; }
			.dnth-trend-views-badge { display: inline-flex; align-items: baseline; gap: 4px; padding: 4px 11px; border-radius: 999px; background: #e0f2fe; color: #0369a1; font-size: 12px; }
			.dnth-trend-views-badge strong { font-size: 13.5px; font-weight: 800; }
			.dnth-sort-link { display: inline-flex; align-items: center; gap: 6px; color: #0f172a; text-decoration: none; font-weight: 700; }
			.dnth-sort-link.is-sorted { color: #0284c7; }
			.dnth-lb-views-cell { display: inline-flex; align-items: center; gap: 7px; flex-wrap: wrap; }
			.dnth-lb-views-num { font-size: 14px; font-weight: 800; color: #0f172a; }
			.dnth-move-badge { display: inline-flex; align-items: center; gap: 3px; padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: 800; }
			.dnth-move-badge.is-promo { background: #dcfce7; color: #15803d; border: 1px solid #86efac; }
			.dnth-move-badge.is-demo { background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; }
			.dnth-lb-rating-wrap { display: flex; flex-direction: column; gap: 4px; }
			.dnth-lb-score-badge { display: inline-flex; align-items: center; align-self: flex-start; padding: 3px 9px; border-radius: 999px; font-size: 12px; font-weight: 800; }
			.dnth-lb-score-badge.is-good { background: #dcfce7; color: #15803d; }
			.dnth-lb-score-badge.is-mid { background: #e0f2fe; color: #0369a1; }
			.dnth-lb-score-badge.is-low { background: #fef3c7; color: #92400e; }
			.dnth-lb-feedback { font-size: 12px; color: #475569; }
			.dnth-lb-updated-cell { display: flex; flex-direction: column; align-items: flex-start; gap: 6px; }
			.dnth-red-stale-badge { display: inline-flex; align-items: center; padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: 800; background: #dc2626; color: #ffffff; }
			.dnth-type-pill { display: inline-flex; align-items: center; padding: 2px 8px; border-radius: 999px; font-size: 10.5px; font-weight: 800; background: #f1f5f9; color: #334155; border: 1px solid #cbd5e1; margin-left: 6px; }
			.dnth-today-hero-badge { display: inline-flex; align-items: baseline; gap: 5px; padding: 5px 12px; border-radius: 999px; font-size: 12.5px; font-weight: 800; background: #dcfce7; color: #15803d; border: 1px solid #86efac; }
			.dnth-today-hero-badge strong { font-size: 15px; }
			.dnth-today-hero-badge.is-zero { background: #f1f5f9; color: #64748b; border-color: #cbd5e1; }
			.dnth-lb-pagination { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-top: 18px; padding-top: 16px; border-top: 1px solid #e2e8f0; }
			.dnth-lb-page-links { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
			.dnth-lb-page-btn { display: inline-flex; align-items: center; justify-content: center; min-width: 34px; height: 34px; padding: 0 10px; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; color: #0f172a; font-weight: 700; font-size: 12.5px; text-decoration: none; }
			.dnth-lb-page-btn.is-current { background: #0f172a; border-color: #0f172a; color: #ffffff; }
			.dnth-30d-summary { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 14px; margin-bottom: 20px; }
			.dnth-30d-sum-card { background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%); border: 1px solid #e2e8f0; border-radius: 14px; padding: 16px 18px; }
			.dnth-30d-sum-card span { display: block; font-size: 12px; font-weight: 700; color: #64748b; margin-bottom: 6px; }
			.dnth-30d-sum-card strong { display: block; font-size: 26px; font-weight: 800; color: #0f172a; line-height: 1.1; }
			.dnth-day-metric { display: inline-flex; align-items: center; gap: 7px; flex-wrap: wrap; }
			.dnth-day-num { font-size: 14px; font-weight: 800; color: #0f172a; }
			.dnth-day-delta { display: inline-flex; align-items: center; gap: 3px; padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: 800; }
			.dnth-day-delta.is-up { background: #dcfce7; color: #15803d; border: 1px solid #86efac; }
			.dnth-day-delta.is-down { background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; }
			.dnth-day-delta.is-flat { background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; }
			.dnth-today-pill-tag { display: inline-flex; align-items: center; padding: 2px 8px; border-radius: 999px; font-size: 10.5px; font-weight: 800; background: #e0f2fe; color: #0369a1; margin-left: 6px; }
			.dnth-idx-badge { display: inline-flex; align-items: center; gap: 5px; padding: 4px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 800; }
			.dnth-idx-badge.is-indexed { background: #dcfce7; color: #15803d; border: 1px solid #86efac; }
			.dnth-idx-badge.is-crawled { background: #e0f2fe; color: #0369a1; border: 1px solid #7dd3fc; }
			.dnth-idx-badge.is-ready { background: #f1f5f9; color: #334155; border: 1px solid #cbd5e1; }
			.dnth-idx-badge.is-blocked { background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; }
			.dnth-google-check-btn { display: inline-flex; align-items: center; gap: 4px; padding: 4px 10px; border-radius: 8px; font-size: 11.5px; font-weight: 700; background: #0f172a; color: #38bdf8; text-decoration: none; }
			.dnth-google-check-btn:hover { background: #1e293b; color: #7dd3fc; }
		</style>
		<?php
	}
}
add_action( 'admin_head', 'devnahian_render_analytics_admin_styles' );